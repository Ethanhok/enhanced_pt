<?php

class ProductController extends Controller
{
    private $model;

    public function __construct()
    {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->model = $this->model("productmodel");
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success')
    {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }
    //only allow admin to edit, delete, or create products
    private function requireAdmin()
    {
        if (!isset($_SESSION['staff']) || $_SESSION['staff']['fld_staff_role'] !== 'Admin') {
            $this->flash('Access denied. You do not have permission to perform this action.', 'danger');
            header("Location: " . BASE_URL . "index.php?url=productcontroller");
            exit();
        }
    }

    public function index()
    {
        $records = $this->model->readAll();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("products", ["products" => $records, "flash" => $flash]);
    }

    public function save()
    {
        $this->requireAdmin();
        $data = $_POST;
        $isUpdate = isset($data['original_product_num']);
        $imageName = '';
        if ($isUpdate) {
            $existing = $this->model->readById($data['original_product_num']);
            $imageName = $existing['fld_product_image'] ?? '';
        }

        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['product_image'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $this->flash('Image upload failed. Please try again.', 'danger');
                $this->index();
                return;
            }

            $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $isRealImage = @getimagesize($file['tmp_name']) !== false;

            if (!in_array($ext, $allowedExt) || !$isRealImage) {
                $this->flash('Invalid file type. Only image files (JPG, JPEG, PNG, GIF, WEBP) are allowed.', 'danger');
                $this->index();
                return;
            }

            $uploadDir = 'images/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newFileName = basename($file['name']);
            $targetPath = $uploadDir . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $imageName = $newFileName;
            } else {
                $this->flash('Failed to save the uploaded image.', 'danger');
                $this->index();
                return;
            }
        }


        $data['product_image'] = $imageName;
        if (isset($data['original_product_num'])) {

            $this->model->update($data);
            $this->flash('Product updated successfully.', 'success');
        } else {
            $this->model->create($data);
            $this->flash('Product created successfully.', 'success');
        }
        $this->index();
    }

    public function edit($id)
    {
        $this->requireAdmin();
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }
    public function delete($id)
    {
        $this->requireAdmin();
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        $this->model->delete($id);
        $this->flash('Product deleted successfully.', 'danger');
        $this->index();
    }
}
