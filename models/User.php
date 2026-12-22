<?php
class User extends Model
{
    protected $table = 'users';

    public function create($email, $name, $password)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (email, name, password) VALUES (?, ?, ?)";
        $this->execute($sql, [$email, $name, $passwordHash]);
    }

    public function findByEmail($email)
    {
        return $this->execute("SELECT * FROM users WHERE email = ?", [$email])->fetch();
    }
}
