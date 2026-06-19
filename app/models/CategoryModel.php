<?php
class CategoryModel
{
    private $conn;
    private $table_name = "category";
    public function __construct($db)
    {
        $this->conn = $db;
    }
    public function getCategories()
    {
        $query = "SELECT id, name, description FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_OBJ);
        return $result;
    }
    // Hàm thêm danh mục mới vào Database
    public function addCategory($name, $description)
    {
        // 1. Kiểm tra nếu tên danh mục bị bỏ trống
        if (empty(trim($name))) {
            return ['Tên danh mục không được để trống!']; // Trả về mảng lỗi
        }

        try {
            // 2. Chuẩn bị câu lệnh SQL (Sử dụng $this->table_name và $this->conn cho đúng với file của bạn)
            $query = "INSERT INTO " . $this->table_name . " (name, description) VALUES (:name, :description)";
            
            // ĐÃ SỬA: Đổi $this->db thành $this->conn
            $stmt = $this->conn->prepare($query);
            
            // 3. Gắn dữ liệu
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            
            // 4. Thực thi
            if ($stmt->execute()) {
                return true; // Thành công
            }
            return ['Có lỗi hệ thống xảy ra khi lưu danh mục.'];
            
        } catch (Exception $e) {
            // Bắt lỗi trùng lặp hoặc lỗi cú pháp
            return ['Lỗi cơ sở dữ liệu: ' . $e->getMessage()];
        }
    }

    // Lấy chi tiết danh mục theo ID
    public function getCategoryById($id)
    {
        $query = "SELECT id, name, description FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Cập nhật danh mục
    public function updateCategory($id, $name, $description)
    {
        if (empty(trim($name))) {
            return ['Tên danh mục không được để trống!'];
        }

        try {
            $query = "UPDATE " . $this->table_name . " SET name = :name, description = :description WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                return true;
            }
            return ['Có lỗi hệ thống xảy ra khi cập nhật danh mục.'];
            
        } catch (Exception $e) {
            return ['Lỗi cơ sở dữ liệu: ' . $e->getMessage()];
        }
    }

    // Xóa danh mục
    public function deleteCategory($id)
    {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }
}
