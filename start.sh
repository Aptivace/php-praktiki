#!/usr/bin/env bash
set -eu
cd "$(dirname "$0")"
# Локальная база для практик. Пароль остаётся в закрытом каталоге пользователя.
dir="${XDG_DATA_HOME:-$HOME/.local/share}/mdk25-426"
umask 077
mkdir -p "$dir"
if [ ! -f "$dir/password" ]; then
    php -r 'echo bin2hex(random_bytes(24));' > "$dir/password"
fi
export DB_PASS="$(cat "$dir/password")" DB_PORT=33426 DB_HOST=127.0.0.1 DB_USER=root
export MARIADB_ROOT_PASSWORD="$DB_PASS"
if docker container inspect mdk25-426 >/dev/null 2>&1; then
    docker start mdk25-426 >/dev/null
else
    docker run -d --name mdk25-426 -p 127.0.0.1:33426:3306 -e MARIADB_ROOT_PASSWORD -v mdk25-426-data:/var/lib/mysql mariadb:latest
fi
echo 'Ожидание MariaDB…'
for i in {1..60}; do
    if php -r 'require "db.php"; (new Database(""))->connect();' 2>/dev/null; then break; fi
    sleep 1
done
php setup.php
echo 'Открой http://127.0.0.1:8426/'
exec php -d post_max_size=44M -S 127.0.0.1:8426
