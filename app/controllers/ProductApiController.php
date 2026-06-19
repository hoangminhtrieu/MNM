<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductApiController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    private function authenticate()
    {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['Authorization'] ?? '';
        
        if (function_exists('apache_request_headers') && empty($authHeader)) {
            $headers = apache_request_headers();
            $authHeader = $headers['Authorization'] ?? '';
        }

        if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $token = $matches[1];
            require_once 'app/utils/JWTHandler.php';
            $jwtHandler = new JWTHandler();
            $decoded = $jwtHandler->decode($token);

            if ($decoded) {
                return $decoded;
            }
        }

        http_response_code(401);
        echo json_encode(['message' => 'Unauthorized']);
        exit;
    }

    // GET /api/product - Trả về danh sách tất cả sản phẩm
    public function index()
    {
        header('Content-Type: application/json');
        $this->authenticate();
        $products = $this->productModel->getProducts();
        echo json_encode($products);
    }

    // GET /api/product/{id} - Trả về chi tiết sản phẩm theo ID
    public function show($id)
    {
        header('Content-Type: application/json');
        $product = $this->productModel->getProductById($id);

        if ($product) {
            echo json_encode($product);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy sản phẩm']);
        }
    }

    // POST /api/product - Thêm sản phẩm mới
    public function store()
    {
        header('Content-Type: application/json');
        $this->authenticate();
        $data = json_decode(file_get_contents("php://input"), true);

        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';
        $price = $data['price'] ?? 0;
        $category_id = $data['category_id'] ?? null;

        $result = $this->productModel->addProduct($name, $description, $price, $category_id);

        if ($result === true) {
            http_response_code(201);
            echo json_encode(['message' => 'Thêm sản phẩm thành công']);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Thêm sản phẩm thất bại', 'errors' => $result]);
        }
    }

    // PUT /api/product/{id} - Cập nhật sản phẩm
    public function update($id)
    {
        header('Content-Type: application/json');
        $this->authenticate();
        $data = json_decode(file_get_contents("php://input"), true);

        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';
        $price = $data['price'] ?? 0;
        $category_id = $data['category_id'] ?? null;

        $result = $this->productModel->updateProduct($id, $name, $description, $price, $category_id);

        if ($result === true) {
            http_response_code(200);
            echo json_encode(['message' => 'Cập nhật sản phẩm thành công']);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Cập nhật sản phẩm thất bại']);
        }
    }

    // DELETE /api/product/{id} - Xóa sản phẩm
    public function destroy($id)
    {
        header('Content-Type: application/json');
        $this->authenticate();

        // Kiểm tra ràng buộc: Không cho phép xóa nếu sản phẩm đang nằm trong giỏ hàng
        if ($this->productModel->isInAnySessionCart($id)) {
            http_response_code(400);
            echo json_encode(['message' => 'Không thể xóa sản phẩm vì đang có khách hàng thêm vào giỏ.']);
            return;
        }

        // Kiểm tra ràng buộc: Không cho phép xóa nếu sản phẩm đã từng được đặt hàng
        if ($this->productModel->isOrdered($id)) {
            http_response_code(400);
            echo json_encode(['message' => 'Không thể xóa vì sản phẩm này đã từng được đặt hàng.']);
            return;
        }

        $result = $this->productModel->deleteProduct($id);

        if ($result) {
            http_response_code(200);
            echo json_encode(['message' => 'Xóa sản phẩm thành công']);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Xóa sản phẩm thất bại']);
        }
    }
}
?>
