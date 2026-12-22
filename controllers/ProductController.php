<?php
class ProductController extends Controller
{
    protected function validate($name, $price)
    {
        $errors = [];
        if ($name == '' || mb_strlen($name) > 150) {
            $errors['name'] = 'Введите название длиной до 150 символов.';
        }
        if ($price === '' || !is_numeric($price)) {
            $errors['price'] = 'Введите цену числом.';
        } elseif ($price < 0 || !preg_match('/^[0-9]{1,8}([.][0-9]{1,2})?$/D', $price)) {
            $errors['price'] = 'Укажите цену от 0 до 99 999 999,99 ₽ с точностью до копеек.';
        }
        return $errors;
    }

    public function create()
    {
        $name = $this->request->post('name');
        $price = $this->request->post('price');
        $errors = $this->validate($name, $price);

        if (empty($errors)) {
            $this->model->create($name, $price);
            $this->redirect('?page=products');
        }
        return $errors;
    }

    public function update($id)
    {
        $name = $this->request->post('name');
        $price = $this->request->post('price');
        $errors = $this->validate($name, $price);

        if (empty($errors)) {
            $this->model->update($id, $name, $price);
            $this->redirect('?page=products');
        }
        return $errors;
    }

    public function delete($id)
    {
        $this->model->delete($id);
        $this->redirect('?page=products');
    }
}
