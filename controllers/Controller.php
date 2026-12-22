<?php
class Controller
{
    protected $model;
    protected $request;
    public function __construct($model, $request)
    {
        $this->model = $model;
        $this->request = $request;
    }
    protected function redirect($url)
    {
        header("Location: $url");
        exit;
    }
}
