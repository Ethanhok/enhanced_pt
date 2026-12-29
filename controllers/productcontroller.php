<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
       
         if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

         $this->model = $this->model("productmodel");
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }
//only allow admin to edit, delete, or create products
    private function requireAdmin() {
        if (!isset($_SESSION['staff']) || $_SESSION['staff']['fld_staff_role'] !== 'Admin') {
            $this->flash('Access denied. You do not have permission to perform this action.', 'danger');
            header("Location: " . BASE_URL . "index.php?url=productcontroller");
            exit();
        }
    }

    public function index() {
        $records = $this->model->readAll();
         $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("products", ["products" => $records, "flash" => $flash]);
    }

    public function save() {
        $this->requireAdmin();
        $data = $_POST;
        if (isset($data['original_product_num'])) {
            $this->model->update($data);
                $this->flash('Product updated successfully.', 'success');
            
        } else {
            $this->model->create($data);
             $this->flash('Product created successfully.', 'success');
        }
        $this->index();
    }

    public function edit($id) {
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
    public function delete($id) {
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
?>
