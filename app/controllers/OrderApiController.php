<?php
require_once('app/config/database.php');
require_once('app/models/OrderModel.php');

class OrderApiController
{
    private $orderModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->orderModel = new OrderModel($this->db);
    }

    // GET /api/order - Lấy danh sách tất cả đơn hàng (Hỗ trợ query ?status=...)
    public function index()
    {
        header('Content-Type: application/json');
        $status = $_GET['status'] ?? null;
        $orders = $this->orderModel->getAllOrders($status);
        echo json_encode($orders);
    }

    // GET /api/order/{id} - Trả về chi tiết một đơn hàng kèm các sản phẩm bên trong
    public function show($id)
    {
        header('Content-Type: application/json');
        $order = $this->orderModel->getOrderById($id);

        if ($order) {
            $details = $this->orderModel->getOrderDetails($id);
            $order['details'] = $details;
            echo json_encode($order);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy đơn hàng']);
        }
    }

    // POST /api/order - Tạo đơn hàng (Chưa hỗ trợ qua API)
    public function store()
    {
        http_response_code(405);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Tạo đơn hàng qua API chưa được hỗ trợ, vui lòng thao tác qua luồng Checkout.']);
    }

    // PUT /api/order/{id} - Cập nhật trạng thái đơn hàng
    public function update($id)
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents("php://input"), true);
        
        $status = $data['status'] ?? '';
        
        if (empty($status)) {
            http_response_code(400);
            echo json_encode(['message' => 'Vui lòng cung cấp trạng thái (status)']);
            return;
        }

        $result = $this->orderModel->updateOrderStatus($id, $status);

        if ($result) {
            http_response_code(200);
            echo json_encode(['message' => 'Cập nhật trạng thái đơn hàng thành công']);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Cập nhật trạng thái thất bại. Trạng thái không hợp lệ hoặc không thể đi lùi.']);
        }
    }

    // DELETE /api/order/{id} - Xóa đơn hàng
    public function destroy($id)
    {
        header('Content-Type: application/json');
        $result = $this->orderModel->deleteOrder($id);

        if ($result) {
            http_response_code(200);
            echo json_encode(['message' => 'Xóa đơn hàng thành công']);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Xóa đơn hàng thất bại']);
        }
    }
}
?>
