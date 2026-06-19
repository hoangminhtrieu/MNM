<?php
require_once('app/config/database.php');
require_once('app/models/UserModel.php');

class AuthController
{
    private $userModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->userModel = new UserModel($this->db);
    }

    // Hiển thị trang đăng nhập
    public function login()
    {
        // Nếu đã đăng nhập rồi thì chuyển về trang chủ
        if (isset($_SESSION['user'])) {
            header('Location: /webbanhang/Product/index');
            exit;
        }
        include 'app/views/auth/login.php';
    }

    // Xử lý đăng nhập
    public function processLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                $errors = ['Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.'];
                include 'app/views/auth/login.php';
                return;
            }

            $user = $this->userModel->login($username, $password);

            if ($user) {
                // Lưu thông tin user vào session
                $_SESSION['user'] = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'fullname' => $user->fullname,
                    'email' => $user->email,
                    'role' => $user->role
                ];

                // Merge giỏ hàng khách vãng lai vào giỏ hàng user (nếu có)
                $guestCartKey = 'cart_guest';
                $userCartKey = 'cart_user_' . $user->id;
                if (isset($_SESSION[$guestCartKey]) && !empty($_SESSION[$guestCartKey])) {
                    if (!isset($_SESSION[$userCartKey])) {
                        $_SESSION[$userCartKey] = [];
                    }
                    foreach ($_SESSION[$guestCartKey] as $productId => $item) {
                        if (isset($_SESSION[$userCartKey][$productId])) {
                            $_SESSION[$userCartKey][$productId]['quantity'] += $item['quantity'];
                        } else {
                            $_SESSION[$userCartKey][$productId] = $item;
                        }
                    }
                    unset($_SESSION[$guestCartKey]);
                }

                header('Location: /webbanhang/Product/index');
                exit;
            } else {
                $errors = ['Tên đăng nhập hoặc mật khẩu không đúng.'];
                include 'app/views/auth/login.php';
            }
        }
    }

    // Hiển thị trang đăng ký
    public function register()
    {
        if (isset($_SESSION['user'])) {
            header('Location: /webbanhang/Product/index');
            exit;
        }
        include 'app/views/auth/register.php';
    }

    // Xử lý đăng ký
    public function processRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            $fullname = trim($_POST['fullname'] ?? '');

            // Kiểm tra mật khẩu xác nhận
            if ($password !== $confirm_password) {
                $errors = ['Mật khẩu xác nhận không khớp.'];
                include 'app/views/auth/register.php';
                return;
            }

            $result = $this->userModel->register($username, $email, $password, $fullname);

            if ($result === true) {
                // Đăng ký thành công -> chuyển sang trang đăng nhập
                $_SESSION['register_success'] = 'Đăng ký thành công! Vui lòng đăng nhập.';
                header('Location: /webbanhang/Auth/login');
                exit;
            } else {
                $errors = $result;
                include 'app/views/auth/register.php';
            }
        }
    }

    // API: Kiểm tra đăng nhập và trả về JWT token
    public function checkLogin()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = json_decode(file_get_contents("php://input"), true);
            $username = trim($data['username'] ?? ($_POST['username'] ?? ''));
            $password = $data['password'] ?? ($_POST['password'] ?? '');

            if (empty($username) || empty($password)) {
                http_response_code(400);
                echo json_encode(['message' => 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.']);
                return;
            }

            $user = $this->userModel->login($username, $password);

            if ($user) {
                // Khôi phục lại việc lưu Session để giữ nguyên giao diện PHP (menu người dùng, giỏ hàng, v.v.)
                $_SESSION['user'] = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'fullname' => $user->fullname,
                    'email' => $user->email,
                    'role' => $user->role
                ];

                // Merge giỏ hàng khách vãng lai vào giỏ hàng user (nếu có)
                $guestCartKey = 'cart_guest';
                $userCartKey = 'cart_user_' . $user->id;
                if (isset($_SESSION[$guestCartKey]) && !empty($_SESSION[$guestCartKey])) {
                    if (!isset($_SESSION[$userCartKey])) {
                        $_SESSION[$userCartKey] = [];
                    }
                    foreach ($_SESSION[$guestCartKey] as $productId => $item) {
                        if (isset($_SESSION[$userCartKey][$productId])) {
                            $_SESSION[$userCartKey][$productId]['quantity'] += $item['quantity'];
                        } else {
                            $_SESSION[$userCartKey][$productId] = $item;
                        }
                    }
                    unset($_SESSION[$guestCartKey]);
                }

                // Cấp phát JWT Token
                require_once 'app/utils/JWTHandler.php';
                $jwtHandler = new JWTHandler();
                $token = $jwtHandler->encode([
                    'id' => $user->id,
                    'username' => $user->username,
                    'role' => $user->role
                ]);
                
                echo json_encode(['token' => $token]);
            } else {
                http_response_code(401);
                echo json_encode(['message' => 'Tên đăng nhập hoặc mật khẩu không đúng.']);
            }
        } else {
            http_response_code(405);
            echo json_encode(['message' => 'Method Not Allowed']);
        }
    }

    // Đăng xuất
    public function logout()
    {
        unset($_SESSION['user']);
        session_destroy();
        session_start();
        header('Location: /webbanhang/Product/index');
        exit;
    }

    // Trang cá nhân
    public function profile()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/Auth/login');
            exit;
        }
        $user = $_SESSION['user'];
        include 'app/views/auth/profile.php';
    }

    // Helper: Kiểm tra quyền admin
    public static function isAdmin()
    {
        return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
    }

    // Helper: Kiểm tra đã đăng nhập
    public static function isLoggedIn()
    {
        return isset($_SESSION['user']);
    }
}
?>
