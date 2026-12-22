<?php
class Request
{
    public function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] == 'POST';
    }

    public function get($name)
    {
        $value = $_GET[$name] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    public function post($name)
    {
        $value = $_POST[$name] ?? '';
        return is_string($value) ? trim($value) : '';
    }
}
