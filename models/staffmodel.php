<?php
class StaffModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
       $sql = "SELECT * FROM tbl_staffs_a215521 ORDER BY fld_staff_status ASC, fld_staff_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne($id) {
        $sql = "SELECT * FROM tbl_staffs_a215521 WHERE fld_staff_num = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO tbl_staffs_a215521
        (fld_staff_num, fld_staff_name, fld_staff_phone, fld_staff_email, fld_staff_password, fld_staff_role)
        VALUES (:num, :name, :phone, :email, :password, :role)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":num", $data['fld_staff_num']);
        $stmt->bindParam(":name", $data['fld_staff_name']);
        $stmt->bindParam(":phone", $data['fld_staff_phone']);
        $stmt->bindParam(":email", $data['fld_staff_email']);

        $hashedPassword = md5($data['fld_staff_password']); // Hash the password using MD5
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":role", $data['fld_staff_role']);
        $stmt->execute();
    }

    public function update($data) {
      
            if(!empty($data['fld_staff_password'])) {
                $sql = "UPDATE tbl_staffs_a215521
                SET fld_staff_name = :name,
                    fld_staff_phone = :phone,
                    fld_staff_email = :email,
                    fld_staff_password = :password,
                    fld_staff_role = :role
                WHERE fld_staff_num = :num";
                $stmt = $this->db->prepare($sql);

                $stmt->bindParam(":num", $data['fld_staff_num']);
                $stmt->bindParam(":name", $data['fld_staff_name']);
                $stmt->bindParam(":phone", $data['fld_staff_phone']);
                $stmt->bindParam(":email", $data['fld_staff_email']);
                
                // Hash the password using MD5
                $hashedPassword = md5($data['fld_staff_password']);
                $stmt->bindParam(":password", $hashedPassword);
                $stmt->bindParam(":role", $data['fld_staff_role']);
                $stmt->execute();
            } else {
         $sql = "UPDATE tbl_staffs_a215521
                SET fld_staff_name = :name,
                    fld_staff_phone = :phone,
                    fld_staff_email = :email,
                    fld_staff_role = :role
                WHERE fld_staff_num = :num";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(":num", $data['fld_staff_num']);
                $stmt->bindParam(":name", $data['fld_staff_name']);
                $stmt->bindParam(":phone", $data['fld_staff_phone']);
                $stmt->bindParam(":email", $data['fld_staff_email']);
                $stmt->bindParam(":role", $data['fld_staff_role']);
                $stmt->execute();
            }
        }

    public function delete($id) {
       $sql = "UPDATE tbl_staffs_a215521 SET fld_staff_status = 'Inactive' WHERE fld_staff_num = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
    }

    public function getByEmail($email){
        $sql = "SELECT * FROM tbl_staffs_a215521 WHERE fld_staff_email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function restore($id) {
        $sql = "UPDATE tbl_staffs_a215521 SET fld_staff_status = 'Active' WHERE fld_staff_num = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
    }
}
