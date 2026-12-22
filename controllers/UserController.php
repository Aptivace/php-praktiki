<?php
class UserController extends Controller
{
    public function register()
    {
        $errors = [];
        $name = $this->request->post('name');
        $email = $this->request->post('email');
        // Пробелы в пароле могут быть частью пароля, поэтому не вызываем trim.
        $password = $_POST['password'] ?? '';

        if ($name == '' || mb_strlen($name) > 100) {
            $errors['name'] = 'Введите имя до 100 символов.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            $errors['email'] = 'Проверьте адрес почты.';
        } elseif ($this->model->findByEmail($email)) {
            $errors['email'] = 'Эта почта уже зарегистрирована.';
        }
        if (!is_string($password) || $password === '' || strlen($password) > 72 || str_contains($password, chr(0))) {
            $errors['password'] = 'Введите пароль длиной до 72 байт.';
        } elseif ($password !== ($_POST['password_confirm'] ?? '')) {
            $errors['password'] = 'Пароли не совпадают.';
        }

        if (empty($errors)) {
            $this->model->create($email, $name, $password);
            $this->redirect('?page=login');
        }
        return $errors;
    }

    public function login()
    {
        $email = $this->request->post('email');
        $password = $_POST['password'] ?? '';
        $user = $this->model->findByEmail($email);

        if ($user && is_string($password) && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = $user['id'];
            $this->redirect('?page=products');
        }
        return ['login' => 'Неверная почта или пароль.'];
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('?page=login');
    }
}
