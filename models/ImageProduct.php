<?php
class ImageProduct extends Product
{
    public function findImages($id)
    {
        $sql = "SELECT url FROM images WHERE product_id = ? ORDER BY id";
        return $this->execute($sql, [$id])->fetchAll(PDO::FETCH_COLUMN);
    }

    public function allImages()
    {
        return $this->execute("SELECT * FROM images ORDER BY id")->fetchAll();
    }

    public function saveWithImages($id, $name, $price, $files)
    {
        // Если одно из фото не сохранилось, отменяем изменения целиком.
        $this->connect->beginTransaction();
        try {
            if ($id == 0) {
                $id = $this->create($name, $price);
            } else {
                $this->update($id, $name, $price);
            }

            foreach ($files as $tmp => $url) {
                if (!move_uploaded_file($tmp, dirname(__DIR__) . '/2/' . $url)) {
                    throw new RuntimeException('Не удалось сохранить файл.');
                }
                $sql = "INSERT INTO images (url, product_id) VALUES (?, ?)";
                $this->execute($sql, [$url, $id]);
            }
            $this->connect->commit();
            return $id;
        } catch (Throwable $error) {
            $this->connect->rollBack();
            removeFiles($files);
            throw $error;
        }
    }

    public function delete($id)
    {
        $images = $this->findImages($id);
        parent::delete($id);
        removeFiles($images);
    }
}
