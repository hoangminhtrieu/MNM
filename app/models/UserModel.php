<?php
class UserModel
{
    private $conn;
    private $table_name = "users";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Đăng ký tài khoản mới
    public function register($username, $email, $password, $fullname, $role = 'user')
    {
        $errors = [];

        if (empty(trim($username))) {
            $errors[] = 'Tên đăng nhập không được để trống.';
        }
        if (empty(trim($email))) {
            $errors[] = 'Email không được để trống.';
        }
        if (empty(trim($fullname))) {
            $errors[] = 'Họ tên không được để trống.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
        }

        // Kiểm tra trùng username
        $check = $this->conn->prepare("SELECT id FROM " . $this->table_name . " WHERE username = :username");
        $check->bindParam(':username', $username);
        $check->execute();
        if ($check->rowCount() > 0) {
            $errors[] = 'Tên đăng nhập đã tồn tại.';
        }

        // Kiểm tra trùng email
        $check2 = $this->conn->prepare("SELECT id FROM " . $this->table_name . " WHERE email = :email");
        $check2->bindParam(':email', $email);
        $check2->execute();
        if ($check2->rowCount() > 0) {
            $errors[] = 'Email đã được sử dụng.';
        }

        if (count($errors) > 0) {
            return $errors;
        }

        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO " . $this->table_name . " (username, email, password, fullname, role) 
                      VALUES (:username, :email, :password, :fullname, :role)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':fullname', $fullname);
            $stmt->bindParam(':role', $role);
            
            if ($stmt->execute()) {
                return true;
            }
            return ['Có lỗi hệ thống xảy ra khi đăng ký.'];
        } catch (Exception $e) {
            return ['Lỗi cơ sở dữ liệu: ' . $e->getMessage()];
        }
    }

    // Đăng nhập
    public function login($username, $password)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_OBJ);

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }

    // Lấy thông tin user theo ID
    public function getUserById($id)
    {
        $query = "SELECT id, username, email, fullname, role, created_at FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}
?>
