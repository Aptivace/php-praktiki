<?php
class ImageController extends ProductController
{
    public function save($id)
    {
        $name = $this->request->post('name');
        $price = $this->request->post('price');
        $errors = $this->validate($name, $price);

        if (empty($errors)) {
            try {
                $files = validateImages($_FILES['image'] ?? []);
                $id = $this->model->saveWithImages($id, $name, $price, $files);
                $this->redirect("?page=product&id=$id");
            } catch (InvalidArgumentException $error) {
                $errors['image'] = $error->getMessage();
            } catch (RuntimeException $error) {
                $errors['image'] = 'Не удалось сохранить товар. Проверьте права на папку upload.';
            }
        }
        return $errors;
    }
}
