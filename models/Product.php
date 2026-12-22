<?php
class Product extends Model
{
    protected $table = 'products';

    public function create($name, $price)
    {
        $sql = "INSERT INTO products (name, price) VALUES (?, ?)";
        $this->execute($sql, [$name, $price]);
        return $this->connect->lastInsertId();
    }

    public function update($id, $name, $price)
    {
        $sql = "UPDATE products SET name = ?, price = ? WHERE id = ?";
        $this->execute($sql, [$name, $price, $id]);
    }
}
