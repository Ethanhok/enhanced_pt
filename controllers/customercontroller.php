<?php
class CustomerController extends Controller {
    private $model;

    public function __construct() {
      
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['staff']) || $_SESSION['staff']['fld_staff_role'] !== 'Admin') {
            header("Location: " . BASE_URL . "index.php");
            exit();
        }


          $this->model = $this->model("customermodel");
    }
    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index() {
        $records = $this->model->readAll();
       $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("customers", ["customers" => $records, "flash" => $flash]);
    }

    public function save() {
        $data = $_POST;
        $this->model->create($data);
        $this->flash('Customer created successfully.', 'success');
        header("Location: " . BASE_URL . "customercontroller");
        exit();
    }

    public function update() {
        $data = $_POST;
        $this->model->update($data);
        $this->flash('Customer updated successfully.', 'success');
        header("Location: " . BASE_URL . "customercontroller");
        exit();
    }

    public function edit($id) {
    
        $single = $this->model->readOne($id);
        $records = $this->model->readAll();
        $this->view("customers", ["customers" => $records, "acustomer" => $single]);
    }

    

    public function delete($id) {   
        $this->model->delete($id);
        $this->flash('Customer deleted successfully.', 'danger');
        header("Location: " . BASE_URL . "customercontroller");
        exit();
    }
}
?>
