<?php
require_once('app/config/database.php');
require_once('app/models/OrderModel.php');
require_once('app/models/ProductModel.php');

class OrderController
{
    private $orderModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->orderModel = new OrderModel($this->db);
    }

    // Trang mặc định - redirect đến lịch sử đơn hàng
    public function index()
    {
        $this->history();
    }

    // Lịch sử đơn hàng cho user đang đăng nhập
    public function history()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/Auth/login');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $orders = $this->orderModel->getOrdersByUserId($userId);

        // Lấy chi tiết cho mỗi đơn hàng
        foreach ($orders as &$order) {
            $order['details'] = $this->orderModel->getOrderDetails($order['id']);
        }

        include 'app/views/product/orderHistory.php';
    }

    // Trang quản lý đơn hàng cho admin
    public function adminOrders()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /webbanhang/Product');
            exit;
        }

        $statusFilter = $_GET['status'] ?? 'all';
        $orders = $this->orderModel->getAllOrders($statusFilter);

        // Lấy chi tiết cho mỗi đơn hàng
        foreach ($orders as &$order) {
            $order['details'] = $this->orderModel->getOrderDetails($order['id']);
        }

        include 'app/views/product/adminOrders.php';
    }

    // Admin cập nhật trạng thái đơn hàng (AJAX)
    public function updateStatus()
    {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            echo json_encode(['status' => 'error', 'message' => 'Không có quyền truy cập.']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderId = $_POST['order_id'] ?? null;
            $newStatus = $_POST['status'] ?? null;

            if ($orderId && $newStatus) {
                $currentOrder = $this->orderModel->getOrderById($orderId);
                if ($currentOrder) {
                    $currentStatus = $currentOrder['status'] ?? 'pending';

                    if ($currentStatus === 'cancelled') {
                        echo json_encode(['status' => 'error', 'message' => 'Đơn hàng đã hủy không thể đổi trạng thái!']);
                        exit;
                    }
                    if ($currentStatus === 'returned') {
                        echo json_encode(['status' => 'error', 'message' => 'Đơn hàng đã trả không thể đổi trạng thái!']);
                        exit;
                    }

                    // Kiểm tra chỉ đi tới, không đi lùi
                    $validStatuses = ['pending', 'processing', 'shipped', 'completed', 'cancelled', 'returned'];
                    $currentIndex = array_search($currentStatus, $validStatuses);
                    $newIndex = array_search($newStatus, $validStatuses);

                    if ($newIndex === false || $currentIndex === false || $newIndex <= $currentIndex) {
                        echo json_encode(['status' => 'error', 'message' => 'Không thể chuyển ngược trạng thái đơn hàng!']);
                        exit;
                    }

                    if ($currentStatus === 'shipped' && $newStatus === 'cancelled') {
                        echo json_encode(['status' => 'error', 'message' => 'Đơn hàng đang giao không thể hủy!']);
                        exit;
                    }

                    if ($currentStatus === 'completed' && $newStatus === 'cancelled') {
                        echo json_encode(['status' => 'error', 'message' => 'Đơn hàng đã hoàn thành không thể hủy!']);
                        exit;
                    }
                }

                if ($this->orderModel->updateOrderStatus($orderId, $newStatus)) {
                    echo json_encode(['status' => 'success', 'message' => 'Đã cập nhật trạng thái đơn hàng!']);
                    exit;
                }
            }
        }

        echo json_encode(['status' => 'error', 'message' => 'Yêu cầu không hợp lệ.']);
        exit;
    }

    // Admin xóa đơn hàng
    public function delete($id = null)
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /webbanhang/Product');
            exit;
        }

        if ($id && $this->orderModel->deleteOrder($id)) {
            header('Location: /webbanhang/Order/adminOrders');
        } else {
            echo "Lỗi khi xóa đơn hàng.";
        }
    }

    // Xem chi tiết đơn hàng
    public function detail($id = null)
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/Auth/login');
            exit;
        }

        if (!$id) {
            header('Location: /webbanhang/Order/history');
            exit;
        }

        $order = $this->orderModel->getOrderById($id);

        if (!$order) {
            echo "Đơn hàng không tồn tại.";
            return;
        }

        // User chỉ được xem đơn hàng của mình, admin xem tất cả
        if ($_SESSION['user']['role'] !== 'admin' && $order['user_id'] != $_SESSION['user']['id']) {
            echo "Bạn không có quyền xem đơn hàng này.";
            return;
        }

        $order['details'] = $this->orderModel->getOrderDetails($id);
        include 'app/views/product/orderDetail.php';
    }

    // Báo cáo doanh thu (Admin)
    public function revenue()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /webbanhang/Product');
            exit;
        }

        // Lấy thống kê tổng quan
        $stats = $this->orderModel->getDashboardStats();

        // Lấy doanh thu hàng ngày 30 ngày qua
        $dailyData = $this->orderModel->getDailyRevenueLast30Days();

        // Lấy doanh thu hàng tháng trong năm
        $monthlyData = $this->orderModel->getMonthlyRevenueThisYear();

        // Lấy danh sách sản phẩm bán chạy nhất
        $topProducts = $this->orderModel->getTopSellingProducts(5);

        include 'app/views/product/revenue.php';
    }

    // Người dùng yêu cầu trả hàng
    public function returnOrder($id = null)
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/Auth/login');
            exit;
        }

        if (!$id) {
            header('Location: /webbanhang/Order/history');
            exit;
        }

        $order = $this->orderModel->getOrderById($id);
        if (!$order) {
            echo "Đơn hàng không tồn tại.";
            exit;
        }

        // Kiểm tra quyền sở hữu đơn hàng
        if ($order['user_id'] != $_SESSION['user']['id']) {
            echo "Bạn không có quyền thực hiện thao tác này.";
            exit;
        }

        // Chỉ được trả hàng khi đơn hàng ở trạng thái completed (Hoàn thành)
        if ($order['status'] !== 'completed') {
            echo "Đơn hàng chưa hoàn thành nên không thể trả hàng.";
            exit;
        }

        if ($this->orderModel->updateOrderStatus($id, 'returned')) {
            $_SESSION['order_success_msg'] = 'Đã gửi yêu cầu trả hàng thành công!';
        } else {
            $_SESSION['order_error_msg'] = 'Có lỗi xảy ra khi thực hiện yêu cầu trả hàng.';
        }

        header('Location: /webbanhang/Order/history');
        exit;
    }
}
?>
