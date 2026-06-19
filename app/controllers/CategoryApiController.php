<?php
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');

class CategoryApiController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    // GET /api/category - Trả về danh sách toàn bộ danh mục
    public function index()
    {
        header('Content-Type: application/json');
        $categories = $this->categoryModel->getCategories();
        echo json_encode($categories);
    }

    // GET /api/category/{id} - Trả về chi tiết danh mục
    public function show($id)
    {
        header('Content-Type: application/json');
        $category = $this->categoryModel->getCategoryById($id);

        if ($category) {
            echo json_encode($category);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy danh mục']);
        }
    }

    // POST /api/category - Thêm danh mục mới
    public function store()
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents("php://input"), true);

        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';

        $result = $this->categoryModel->addCategory($name, $description);

        if ($result === true) {
            http_response_code(201);
            echo json_encode(['message' => 'Thêm danh mục thành công']);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Thêm danh mục thất bại', 'errors' => is_array($result) ? $result : []]);
        }
    }

    // PUT /api/category/{id} - Cập nhật danh mục
    public function update($id)
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents("php://input"), true);

        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';

        $result = $this->categoryModel->updateCategory($id, $name, $description);

        if ($result === true) {
            http_response_code(200);
            echo json_encode(['message' => 'Cập nhật danh mục thành công']);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Cập nhật danh mục thất bại', 'errors' => is_array($result) ? $result : []]);
        }
    }

    // DELETE /api/category/{id} - Xóa danh mục
    public function destroy($id)
    {
        header('Content-Type: application/json');

        // Kiểm tra xem danh mục có sản phẩm nào đang nằm trong giỏ hàng hoặc đã đặt hàng không
        require_once 'app/models/ProductModel.php';
        $productModel = new ProductModel($this->db);
        
        $stmt = $this->db->prepare("SELECT id FROM product WHERE category_id = :category_id");
        $stmt->bindParam(':category_id', $id);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($products as $p) {
            $productId = $p['id'];
            if ($productModel->isInAnySessionCart($productId)) {
                http_response_code(400);
                echo json_encode(['message' => 'Không thể xóa danh mục này vì có sản phẩm thuộc danh mục đang nằm trong giỏ hàng.']);
                return;
            }
            if ($productModel->isOrdered($productId)) {
                http_response_code(400);
                echo json_encode(['message' => 'Không thể xóa danh mục này vì có sản phẩm thuộc danh mục đã từng được đặt hàng.']);
                return;
            }
        }

        $result = $this->categoryModel->deleteCategory($id);

        if ($result) {
            http_response_code(200);
            echo json_encode(['message' => 'Xóa danh mục thành công']);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Xóa danh mục thất bại. Có thể danh mục đang chứa sản phẩm.']);
        }
    }
}
?>
