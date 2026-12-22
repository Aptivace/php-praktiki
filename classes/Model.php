<?php
class Model
{
    protected $connect;
    protected $table;

    public function __construct($connect)
    {
        $this->connect = $connect;
    }

    protected function execute($sql, $params = [])
    {
        // Вопросительные знаки в запросе заполняются значениями по порядку.
        $query = $this->connect->prepare($sql);
        $query->execute($params);
        return $query;
    }

    public function all()
    {
        return $this->execute("SELECT * FROM $this->table ORDER BY id DESC")->fetchAll();
    }

    public function find($id)
    {
        return $this->execute("SELECT * FROM $this->table WHERE id = ?", [$id])->fetch();
    }

    public function delete($id)
    {
        $this->execute("DELETE FROM $this->table WHERE id = ?", [$id]);
    }
}
