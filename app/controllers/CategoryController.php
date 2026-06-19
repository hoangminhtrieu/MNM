<?php
// Require SessionHelper and other necessary files
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');

class CategoryController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    // 1. Hiển thị danh sách danh mục
    public function list()
    {
        $categories = $this->categoryModel->getCategories();
        
        // ĐÃ SỬA: Thêm chữ 's' vào categories
        include 'app/views/categories/list.php';
    }

    // 2. Hiển thị form Thêm danh mục
    public function add()
    {
        // Gọi đúng file view của Category
        include 'app/views/categories/add.php'; 
    }

    // 3. Xử lý lưu dữ liệu khi nhấn Submit
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';

            // Gọi model để lưu dữ liệu vào Database
            $result = $this->categoryModel->addCategory($name, $description);

            // Nếu $result trả về mảng (nghĩa là có lỗi báo về từ Model, ví dụ: tên bị trống)
            if (is_array($result)) {
                $errors = $result;
                
                // Hiển thị lại form add và kèm theo biến $errors
                include 'app/views/categories/add.php'; 
            } else {
                // FIX LỖI Ở ĐÂY: Lưu thành công thì phải đá về trang Danh sách DANH MỤC
                // Thay vì '/webbanhang/Product/index' -> Chuyển thành '/webbanhang/Category/list'
                header('Location: /webbanhang/Category/list');
                exit; // Bắt buộc phải có exit sau lệnh header chuyển trang
            }
        }
    }
}
?>