<?php
class Database
{
    private $dbname;

    public function __construct($dbname)
    {
        $this->dbname = $dbname;
    }

    public function connect()
    {
        // При запуске через start.sh настройки приходят из окружения.
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $username = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASS') ?: '';
        $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
        if ($this->dbname != '') {
            $dsn .= ";dbname=$this->dbname";
        }
        return new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }
}
