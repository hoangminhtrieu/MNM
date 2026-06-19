<?php
class ProductModel
{
    private $conn;
    private $table_name = "product";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getProducts()
    {
        // ĐÃ SỬA LỖI: Trả lại cột p.image để frontend có thể hiển thị ảnh (chỉ bỏ khỏi add/update)
        $query = "SELECT p.id, p.name, p.description, p.price, p.stock, p.category_id, p.image, c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN category c ON p.category_id = c.id
                  ORDER BY p.id DESC"; // Thêm Order By để sản phẩm mới thêm sẽ hiện lên đầu
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_OBJ);
        return $result;
    }

    public function getProductById($id)
    {
        // NÂNG CẤP: Kết nối với bảng category để trang show.php hiển thị được tên danh mục
        $query = "SELECT p.id, p.name, p.description, p.price, p.stock, p.category_id, p.image, c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN category c ON p.category_id = c.id 
                  WHERE p.id = :id";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_OBJ);
        return $result;
    }

    public function addProduct($name, $description, $price, $category_id)
    {
        $errors = [];
        if (empty($name)) {
            $errors['name'] = 'Tên sản phẩm không được để trống';
        }
        if (empty($description)) {
            $errors['description'] = 'Mô tả không được để trống';
        }
        if (!is_numeric($price) || $price < 0) {
            $errors['price'] = 'Giá sản phẩm không hợp lệ';
        }
        if (count($errors) > 0) {
            return $errors;
        }

        $query = "INSERT INTO " . $this->table_name . " (name, description, price, category_id) 
                  VALUES (:name, :description, :price, :category_id)";
                  
        $stmt = $this->conn->prepare($query);
        
        $name = htmlspecialchars(strip_tags($name));
        $description = htmlspecialchars(strip_tags($description));
        $price = htmlspecialchars(strip_tags($price));
        $category_id = htmlspecialchars(strip_tags($category_id));
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function updateProduct($id, $name, $description, $price, $category_id) 
    {
        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, description=:description, price=:price, category_id=:category_id 
                  WHERE id=:id";
                  
        $stmt = $this->conn->prepare($query);
        
        $name = htmlspecialchars(strip_tags($name));
        $description = htmlspecialchars(strip_tags($description));
        $price = htmlspecialchars(strip_tags($price));
        $category_id = htmlspecialchars(strip_tags($category_id));
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function updateStock($id, $newStock)
    {
        $query = "UPDATE " . $this->table_name . " SET stock = :stock WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $newStock = (int)$newStock;
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':stock', $newStock, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Tìm kiếm sản phẩm theo tên và mô tả
    public function searchProducts($keyword)
    {
        $query = "SELECT p.*, c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN category c ON p.category_id = c.id
                  WHERE p.name LIKE :keyword OR p.description LIKE :keyword2
                  ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($query);
        $searchTerm = '%' . $keyword . '%';
        $stmt->bindParam(':keyword', $searchTerm);
        $stmt->bindParam(':keyword2', $searchTerm);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Tìm kiếm AJAX (giới hạn kết quả cho autocomplete)
    public function searchProductsAjax($keyword, $limit = 6)
    {
        $query = "SELECT p.id, p.name, p.price, p.image
                  FROM " . $this->table_name . " p
                  WHERE p.name LIKE :keyword
                  ORDER BY p.id DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $searchTerm = '%' . $keyword . '%';
        $stmt->bindParam(':keyword', $searchTerm);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function deleteProduct($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function isOrdered($id)
    {
        $query = "SELECT COUNT(*) as count FROM order_details WHERE product_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return ($row['count'] ?? 0) > 0;
    }

    public function isInAnySessionCart($id)
    {
        $sessionPath = session_save_path();
        if (empty($sessionPath)) {
            $sessionPath = sys_get_temp_dir();
        }
        if (!is_dir($sessionPath)) {
            return false;
        }

        $files = scandir($sessionPath);
        foreach ($files as $file) {
            if (strpos($file, 'sess_') === 0) {
                $filePath = $sessionPath . '/' . $file;
                if (is_file($filePath) && is_readable($filePath) && filesize($filePath) < 1024 * 1024) {
                    $content = @file_get_contents($filePath);
                    if ($content !== false) {
                        if (strpos($content, 'cart_user_') !== false || strpos($content, 'cart_guest') !== false) {
                            $sessionData = $this->unserializeSession($content);
                            if ($sessionData) {
                                foreach ($sessionData as $key => $val) {
                                    if (strpos($key, 'cart_user_') === 0 || $key === 'cart_guest') {
                                        if (is_array($val) && isset($val[$id])) {
                                            return true;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        return false;
    }

    private function unserializeSession($content)
    {
        $data = [];
        preg_match_all('/(cart_user_\d+|cart_guest)\|/', $content, $matches, PREG_OFFSET_CAPTURE);
        if (!empty($matches[0])) {
            for ($i = 0; $i < count($matches[0]); $i++) {
                $key = $matches[1][$i][0];
                $startPos = $matches[0][$i][1] + strlen($matches[0][$i][0]);
                $subStr = substr($content, $startPos);
                $unserialized = null;
                $len = strlen($subStr);
                for ($l = $len; $l > 0; $l--) {
                    if ($subStr[$l - 1] === '}') {
                        $tryStr = substr($subStr, 0, $l);
                        $val = @unserialize($tryStr);
                        if ($val !== false || $tryStr === 'b:0;') {
                            $unserialized = $val;
                            break;
                        }
                    }
                }
                if ($unserialized !== null) {
                    $data[$key] = $unserialized;
                }
            }
        }
        return $data;
    }
}
?>