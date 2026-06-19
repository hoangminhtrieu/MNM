<?php
// Require SessionHelper and other necessary files
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // Helper: Lấy cart key riêng theo user (tách giỏ hàng mỗi user)
    private function getCartKey()
    {
        if (isset($_SESSION['user'])) {
            return 'cart_user_' . $_SESSION['user']['id'];
        }
        return 'cart_guest';
    }

    public function index()
    {
        // 1. Lấy toàn bộ sản phẩm
        $allProducts = $this->productModel->getProducts();

        // 2. Tính năng lọc danh mục
        if (isset($_GET['category_id']) && $_GET['category_id'] != '') {
            $categoryId = $_GET['category_id'];
            $products = [];

            foreach ($allProducts as $product) {
                // Trích xuất an toàn: Dùng ?? null để chặn lỗi Undefined property
                $p_cat_id = null;
                if (is_array($product)) {
                    $p_cat_id = $product['category_id'] ?? null;
                } elseif (is_object($product)) {
                    $p_cat_id = $product->category_id ?? null;
                }

                // Nếu ID danh mục của sản phẩm khớp với ID trên URL thì giữ lại
                if ($p_cat_id == $categoryId) {
                    $products[] = $product;
                }
            }
        } else {
            // Nếu không có bộ lọc, hiển thị tất cả
            $products = $allProducts;
        }

        include 'app/views/product/list.php';
    }

    public function warehouse()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /webbanhang/Product');
            exit;
        }
        $products = $this->productModel->getProducts();
        include 'app/views/product/warehouse.php';
    }

    public function updateStockAjax()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Bạn không có quyền truy cập.']);
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $stock = $_POST['stock'] ?? null;
            if ($id !== null && $stock !== null && is_numeric($stock) && $stock >= 0) {
                if ($this->productModel->updateStock($id, $stock)) {
                    header('Content-Type: application/json');
                    echo json_encode(['status' => 'success', 'message' => 'Cập nhật tồn kho thành công!']);
                    exit;
                }
            }
        }
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Yêu cầu không hợp lệ.']);
        exit;
    }

    public function show($id)
    {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            include 'app/views/product/show.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    public function add()
    {
        $categories = (new CategoryModel($this->db))->getCategories();
        include_once 'app/views/product/add.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;
            $stock = $_POST['stock'] ?? 10;
            $image = "";

            // Xử lý upload ảnh an toàn
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                try {
                    $image = $this->uploadImage($_FILES['image']);
                } catch (Exception $e) {
                    die("Lỗi tải ảnh: " . $e->getMessage());
                }
            }

            $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image, $stock);

            if (is_array($result)) {
                $errors = $result;
                $categories = (new CategoryModel($this->db))->getCategories();
                include 'app/views/product/add.php';
            } else {
                header('Location: /webbanhang/Product');
            }
        }
    }

    public function edit($id)
    {
        $product = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();
        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            $stock = $_POST['stock'] ?? 10;

            // Giữ lại ảnh cũ mặc định
            $image = $_POST['existing_image'] ?? '';

            // Chỉ gọi hàm upload khi có chọn file mới
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                try {
                    $uploadedImage = $this->uploadImage($_FILES['image']);
                    if ($uploadedImage !== null) {
                        $image = $uploadedImage; // Ghi đè ảnh mới
                    }
                } catch (Exception $e) {
                    die("Lỗi tải ảnh: " . $e->getMessage());
                }
            }

            $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image, $stock);

            if ($edit) {
                header('Location: /webbanhang/Product');
            } else {
                echo "Đã xảy ra lỗi khi lưu sản phẩm.";
            }
        }
    }

    public function delete($id)
    {
        // Kiểm tra xem sản phẩm có trong giỏ hàng hoặc có đơn hàng không
        if ($this->productModel->isInAnySessionCart($id)) {
            $_SESSION['error_msg'] = "Không thể xóa sản phẩm này vì đang nằm trong giỏ hàng của khách hàng!";
            header('Location: /webbanhang/Product');
            exit;
        }

        if ($this->productModel->isOrdered($id)) {
            $_SESSION['error_msg'] = "Không thể xóa sản phẩm này vì đã có trong đơn hàng của khách hàng!";
            header('Location: /webbanhang/Product');
            exit;
        }

        if ($this->productModel->deleteProduct($id)) {
            $_SESSION['success_msg'] = "Đã xóa sản phẩm thành công!";
            header('Location: /webbanhang/Product');
        } else {
            $_SESSION['error_msg'] = "Đã xảy ra lỗi khi xóa sản phẩm.";
            header('Location: /webbanhang/Product');
        }
        exit;
    }

    private function uploadImage($file)
    {
        // Chống lỗi mảng rỗng
        if (!isset($file['name']) || empty($file['name']) || $file['error'] == UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Đổi tên file (thêm thời gian) để chống ghi đè khi 2 ảnh trùng tên
        $newFileName = time() . '_' . basename($file["name"]);
        $target_file = $target_dir . $newFileName;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            throw new Exception("File không phải là hình ảnh hợp lệ.");
        }

        if ($file["size"] > 10 * 1024 * 1024) {
            throw new Exception("Hình ảnh có kích thước quá lớn (Tối đa 10MB).");
        }

        // Bổ sung thêm định dạng webp
        if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif", "webp"])) {
            throw new Exception("Chỉ cho phép các định dạng JPG, JPEG, PNG, WEBP và GIF.");
        }

        if (!move_uploaded_file($file["tmp_name"], $target_file)) {
            throw new Exception("Có lỗi hệ thống xảy ra khi lưu hình ảnh.");
        }

        return $target_file;
    }

    // --- CHỨC NĂNG GIỎ HÀNG VÀ THANH TOÁN ---

    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);

        if (!$product) {
            echo "Không tìm thấy sản phẩm.";
            return;
        }

        $cartKey = $this->getCartKey();

        if (!isset($_SESSION[$cartKey])) {
            $_SESSION[$cartKey] = [];
        }

        if (isset($_SESSION[$cartKey][$id])) {
            $_SESSION[$cartKey][$id]['quantity']++;
        } else {
            $p_name = is_array($product) ? $product['name'] : $product->name;
            $p_price = is_array($product) ? $product['price'] : $product->price;
            $p_image = is_array($product) ? $product['image'] : $product->image;

            $_SESSION[$cartKey][$id] = [
                'name' => $p_name,
                'price' => $p_price,
                'quantity' => 1,
                'image' => $p_image
            ];
        }

        header('Location: /webbanhang/Product/cart');
    }

    public function cart()
    {
        $cartKey = $this->getCartKey();
        $cart = isset($_SESSION[$cartKey]) ? $_SESSION[$cartKey] : [];
        include 'app/views/product/cart.php';
    }

    public function checkout()
    {
        $cartKey = $this->getCartKey();
        if (!isset($_SESSION[$cartKey]) || empty($_SESSION[$cartKey])) {
            header('Location: /webbanhang/Product/cart');
            exit;
        }

        // Lọc chỉ các sản phẩm được chọn (checkbox) từ giỏ hàng
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_items'])) {
            $selectedIds = $_POST['selected_items'];
            $checkoutCart = [];
            foreach ($selectedIds as $id) {
                if (isset($_SESSION[$cartKey][$id])) {
                    $checkoutCart[$id] = $_SESSION[$cartKey][$id];
                }
            }
            if (empty($checkoutCart)) {
                header('Location: /webbanhang/Product/cart');
                exit;
            }
            $_SESSION['checkout_cart'] = $checkoutCart;
        } elseif (!isset($_SESSION['checkout_cart'])) {
            // Nếu không có POST và chưa có checkout_cart, dùng toàn bộ giỏ
            $_SESSION['checkout_cart'] = $_SESSION[$cartKey];
        }

        include 'app/views/product/checkout.php';
    }

    public function payment()
    {
        if (!isset($_SESSION['checkout_cart']) || empty($_SESSION['checkout_cart'])) {
            header('Location: /webbanhang/Product/cart');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $gender = $_POST['gender'] ?? 'Anh';
            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            
            $delivery_method = $_POST['delivery_method'] ?? 'home';
            if ($delivery_method === 'store') {
                $address = "Nhận tại cửa hàng Minh Triều PC";
            } else {
                $street = $_POST['street'] ?? '';
                $ward = $_POST['ward'] ?? '';
                $district = $_POST['district'] ?? '';
                $province = $_POST['province'] ?? '';
                $address = $street . ', ' . $ward . ', ' . $district . ', ' . $province;
            }

            $note = $_POST['note'] ?? '';
            $request_invoice = isset($_POST['request_invoice']) ? 1 : 0;

            $_SESSION['checkout_info'] = [
                'gender' => $gender,
                'name' => $gender . ' ' . $name,
                'phone' => $phone,
                'address' => $address,
                'note' => $note,
                'request_invoice' => $request_invoice
            ];
        }

        if (!isset($_SESSION['checkout_info']) || empty($_SESSION['checkout_info']['name'])) {
            header('Location: /webbanhang/Product/checkout');
            exit;
        }

        $cart = $_SESSION['checkout_cart'];
        $checkoutInfo = $_SESSION['checkout_info'];

        include 'app/views/product/payment.php';
    }

    public function processCheckout()
    {
        if (!isset($_SESSION['checkout_cart']) || empty($_SESSION['checkout_cart'])) {
            header('Location: /webbanhang/Product/cart');
            exit;
        }

        if (!isset($_SESSION['checkout_info'])) {
            header('Location: /webbanhang/Product/checkout');
            exit;
        }

        $info = $_SESSION['checkout_info'];
        $name = $info['name'];
        $phone = $info['phone'];
        $address = $info['address'];
        $payment_method = $_POST['payment_method'] ?? 'COD';

        $user_id = isset($_SESSION['user']) ? $_SESSION['user']['id'] : null;

        $this->db->beginTransaction();

        try {
            $query = "INSERT INTO orders (name, phone, address, user_id, status) VALUES (:name, :phone, :address, :user_id, 'pending')";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->execute();

            $order_id = $this->db->lastInsertId();
            $cart = $_SESSION['checkout_cart']; // Chỉ lấy sản phẩm đã chọn

            foreach ($cart as $product_id => $item) {
                $query = "INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (:order_id, :product_id, :quantity, :price)";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':order_id', $order_id);
                $stmt->bindParam(':product_id', $product_id);
                $stmt->bindParam(':quantity', $item['quantity']);
                $stmt->bindParam(':price', $item['price']);
                $stmt->execute();

                $productInfo = $this->productModel->getProductById($product_id);
                $currentStock = is_array($productInfo) ? ($productInfo['stock'] ?? 0) : ($productInfo->stock ?? 0);
                $newStock = max(0, $currentStock - $item['quantity']);
                $this->productModel->updateStock($product_id, $newStock);
            }

            $_SESSION['last_order'] = [
                'order_id' => $order_id,
                'name' => $name,
                'phone' => $phone,
                'address' => $address,
                'payment_method' => $payment_method,
                'items' => $cart
            ];

            // Xóa sản phẩm đã checkout khỏi giỏ hàng gốc (giữ lại sản phẩm chưa chọn)
            $cartKey = $this->getCartKey();
            if (isset($_SESSION[$cartKey])) {
                foreach ($cart as $product_id => $item) {
                    unset($_SESSION[$cartKey][$product_id]);
                }
                if (empty($_SESSION[$cartKey])) {
                    unset($_SESSION[$cartKey]);
                }
            }
            unset($_SESSION['checkout_cart']);
            unset($_SESSION['checkout_info']);

            // Commit giao dịch
            $this->db->commit();

            // Chuyển hướng đến trang xác nhận đơn hàng
            header('Location: /webbanhang/Product/orderConfirmation');
            exit;

        } catch (Exception $e) {
            // Rollback giao dịch nếu có lỗi
            $this->db->rollBack();
            die("Đã xảy ra lỗi khi xử lý đơn hàng: " . $e->getMessage());
        }
    }
    public function addCartAjax($id)
    {
        $product = $this->productModel->getProductById($id);
        $cartKey = $this->getCartKey();

        if ($product) {
            if (!isset($_SESSION[$cartKey])) {
                $_SESSION[$cartKey] = [];
            }

            if (isset($_SESSION[$cartKey][$id])) {
                $_SESSION[$cartKey][$id]['quantity']++;
            } else {
                $_SESSION[$cartKey][$id] = [
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image,
                    'quantity' => 1
                ];
            }

            $totalItems = 0;
            foreach ($_SESSION[$cartKey] as $item) {
                $totalItems += $item['quantity'];
            }

            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'success', 
                'message' => 'Đã thêm sản phẩm vào giỏ hàng!',
                'totalItems' => $totalItems
            ]);
            exit;
        }

        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error', 
            'message' => 'Sản phẩm không tồn tại.'
        ]);
        exit;
    }

    // --- CHỨC NĂNG TÌM KIẾM ---

    public function search()
    {
        $keyword = trim($_GET['q'] ?? '');
        $products = [];
        if (!empty($keyword)) {
            $products = $this->productModel->searchProducts($keyword);
        }
        include 'app/views/product/search.php';
    }

    public function searchAjax()
    {
        $keyword = trim($_GET['q'] ?? '');
        header('Content-Type: application/json');
        
        if (empty($keyword) || mb_strlen($keyword) < 2) {
            echo json_encode([]);
            exit;
        }

        $results = $this->productModel->searchProductsAjax($keyword, 6);
        $data = [];
        foreach ($results as $p) {
            $imgPath = '';
            if (!empty($p->image)) {
                $imgPath = (strpos($p->image, 'uploads/') === 0) ? '/webbanhang/' . $p->image : '/webbanhang/uploads/' . $p->image;
            }
            $data[] = [
                'id' => $p->id,
                'name' => $p->name,
                'price' => number_format($p->price, 0, ',', '.') . 'đ',
                'image' => $imgPath,
                'url' => '/webbanhang/Product/show/' . $p->id
            ];
        }
        echo json_encode($data);
        exit;
    }

    // Xóa 1 sản phẩm khỏi giỏ hàng
    public function removeCart($id)
    {
        $cartKey = $this->getCartKey();
        if (isset($_SESSION[$cartKey][$id])) {
            unset($_SESSION[$cartKey][$id]);
        }
        header('Location: /webbanhang/Product/cart');
        exit;
    }

    // Cập nhật số lượng sản phẩm trong giỏ hàng
    public function updateCart($id)
    {
        $cartKey = $this->getCartKey();
        $qty = intval($_GET['qty'] ?? 1);
        if ($qty < 1) $qty = 1;
        if (isset($_SESSION[$cartKey][$id])) {
            $_SESSION[$cartKey][$id]['quantity'] = $qty;
        }
        header('Location: /webbanhang/Product/cart');
        exit;
    }

    public function orderConfirmation()
    {
        if (!isset($_SESSION['last_order'])) {
            header('Location: /webbanhang/Product/index');
            exit;
        }
        $order = $_SESSION['last_order'];
        include 'app/views/product/orderConfirmation.php';
    }

    public function lookupOrder()
    {
        $orders = [];
        $searchTerm = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $searchTerm = trim($_POST['search_term'] ?? '');
            
            if (!empty($searchTerm)) {
                $query = "SELECT * FROM orders WHERE id = :term OR phone = :term ORDER BY created_at DESC";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':term', $searchTerm);
                $stmt->execute();
                $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($orders as &$order) {
                    $q_details = "SELECT od.*, p.name as product_name, p.image as product_image 
                                  FROM order_details od 
                                  JOIN product p ON od.product_id = p.id 
                                  WHERE od.order_id = :order_id";
                    $stmt_details = $this->db->prepare($q_details);
                    $stmt_details->bindParam(':order_id', $order['id']);
                    $stmt_details->execute();
                    $order['details'] = $stmt_details->fetchAll(PDO::FETCH_ASSOC);
                }
            }
        }

        include 'app/views/product/lookup.php';
    }
}
?>