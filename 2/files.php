<?php
function validateImages(array $files): array
{
    $result = [];
    $types = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    foreach ($files['error'] ?? [] as $i => $error) {
        if ($error === UPLOAD_ERR_NO_FILE) continue;
        if ($error !== UPLOAD_ERR_OK || $files['size'][$i] > 2 * 1024 * 1024) {
            throw new InvalidArgumentException('Не удалось загрузить фото. Максимум 2 МБ на файл.');
        }
        $tmp = $files['tmp_name'][$i];
        $mime = mime_content_type($tmp);
        if (!isset($types[$mime]) || !@getimagesize($tmp)) {
            throw new InvalidArgumentException('Допустимы только изображения JPG, PNG или WEBP.');
        }
        $result[$tmp] = 'upload/'.bin2hex(random_bytes(16)).'.'.$types[$mime];
    }
    return $result;
}

function removeFiles(array $urls): void
{
    foreach ($urls as $url) {
        // SVG входят в комплект примеров. Удаляем с диска только загруженные файлы.
        if (preg_match('~^upload/[a-f0-9]{32}\.(jpg|png|webp)$~D', $url) && is_file(__DIR__.'/'.$url)) {
            unlink(__DIR__.'/'.$url);
        }
    }
}

function photo(?string $url, string $name): void
{
    if ($url) echo '<img src="'.h($url).'" alt="'.h($name).'">';
    else echo '<span>Нет фото</span>';
}
