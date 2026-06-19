<?php
class OrderModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Lấy đơn hàng theo user_id (cho user xem lịch sử)
    public function getOrdersByUserId($userId)
    {
        $query = "SELECT o.*, 
                    (SELECT SUM(od.price * od.quantity) FROM order_details od WHERE od.order_id = o.id) as total_amount,
                    (SELECT COUNT(*) FROM order_details od WHERE od.order_id = o.id) as item_count
                  FROM orders o 
                  WHERE o.user_id = :user_id 
                  ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy tất cả đơn hàng (cho admin)
    public function getAllOrders($status = null)
    {
        $query = "SELECT o.*, 
                    u.username, u.fullname as user_fullname,
                    (SELECT SUM(od.price * od.quantity) FROM order_details od WHERE od.order_id = o.id) as total_amount,
                    (SELECT COUNT(*) FROM order_details od WHERE od.order_id = o.id) as item_count
                  FROM orders o 
                  LEFT JOIN users u ON o.user_id = u.id";
        
        if ($status && $status !== 'all') {
            $query .= " WHERE o.status = :status";
        }
        
        $query .= " ORDER BY o.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        if ($status && $status !== 'all') {
            $stmt->bindParam(':status', $status);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy chi tiết đơn hàng
    public function getOrderDetails($orderId)
    {
        $query = "SELECT od.*, p.name as product_name, p.image as product_image 
                  FROM order_details od 
                  JOIN product p ON od.product_id = p.id 
                  WHERE od.order_id = :order_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin 1 đơn hàng
    public function getOrderById($orderId)
    {
        $query = "SELECT o.*, u.username, u.fullname as user_fullname
                  FROM orders o 
                  LEFT JOIN users u ON o.user_id = u.id
                  WHERE o.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $orderId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Admin cập nhật trạng thái đơn hàng
    public function updateOrderStatus($orderId, $status)
    {
        $validStatuses = ['pending', 'processing', 'shipped', 'completed', 'cancelled', 'returned'];
        if (!in_array($status, $validStatuses)) {
            return false;
        }

        // Kiểm tra nghiệp vụ trạng thái hiện tại
        $currentOrder = $this->getOrderById($orderId);
        if ($currentOrder) {
            $currentStatus = $currentOrder['status'] ?? 'pending';

            // Không cho phép đổi trạng thái nếu đơn hàng hiện tại đã hủy hoặc đã trả hàng
            if ($currentStatus === 'cancelled' || $currentStatus === 'returned') {
                return false;
            }

            // Kiểm tra chỉ đi tới, không đi lùi
            $currentIndex = array_search($currentStatus, $validStatuses);
            $newIndex = array_search($status, $validStatuses);
            if ($newIndex <= $currentIndex) {
                return false;
            }

            // Đơn hàng đang giao (shipped) không được phép chuyển sang đã hủy (cancelled)
            if ($currentStatus === 'shipped' && $status === 'cancelled') {
                return false;
            }

            // Đơn hàng đã hoàn thành (completed) không được phép chuyển sang đã hủy (cancelled)
            if ($currentStatus === 'completed' && $status === 'cancelled') {
                return false;
            }
        }

        $query = "UPDATE orders SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $orderId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Admin xóa đơn hàng
    public function deleteOrder($orderId)
    {
        // order_details sẽ tự xóa theo CASCADE
        $query = "DELETE FROM orders WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $orderId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Lấy thống kê tổng quan cho Dashboard
    public function getDashboardStats()
    {
        // 1. Tổng doanh thu (chỉ tính completed)
        $query = "SELECT SUM(od.price * od.quantity) as total_revenue
                  FROM order_details od
                  JOIN orders o ON od.order_id = o.id
                  WHERE o.status = 'completed'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'] ?? 0;

        // 2. Số đơn hàng theo trạng thái
        $query = "SELECT 
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_count,
                    SUM(CASE WHEN status = 'shipped' THEN 1 ELSE 0 END) as shipped_count,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count
                  FROM orders";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $statusCounts = $stmt->fetch(PDO::FETCH_ASSOC);

        // 3. Tổng sản phẩm đã bán (completed orders)
        $query = "SELECT SUM(od.quantity) as total_sold
                  FROM order_details od
                  JOIN orders o ON od.order_id = o.id
                  WHERE o.status = 'completed'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $totalSold = $stmt->fetch(PDO::FETCH_ASSOC)['total_sold'] ?? 0;

        return [
            'total_revenue' => $totalRevenue,
            'completed_orders' => $statusCounts['completed_count'] ?? 0,
            'pending_orders' => $statusCounts['pending_count'] ?? 0,
            'processing_orders' => $statusCounts['processing_count'] ?? 0,
            'shipped_orders' => $statusCounts['shipped_count'] ?? 0,
            'cancelled_orders' => $statusCounts['cancelled_count'] ?? 0,
            'total_products_sold' => $totalSold
        ];
    }

    // Doanh thu hàng ngày trong 30 ngày gần nhất
    public function getDailyRevenueLast30Days()
    {
        $query = "SELECT DATE(o.created_at) as date, SUM(od.price * od.quantity) as revenue
                  FROM orders o
                  JOIN order_details od ON o.id = od.order_id
                  WHERE o.status = 'completed' AND o.created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                  GROUP BY DATE(o.created_at)
                  ORDER BY date ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Doanh thu hàng tháng của năm hiện tại
    public function getMonthlyRevenueThisYear()
    {
        $query = "SELECT DATE_FORMAT(o.created_at, '%Y-%m') as month, SUM(od.price * od.quantity) as revenue
                  FROM orders o
                  JOIN order_details od ON o.id = od.order_id
                  WHERE o.status = 'completed' AND YEAR(o.created_at) = YEAR(CURDATE())
                  GROUP BY DATE_FORMAT(o.created_at, '%Y-%m')
                  ORDER BY month ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Top 5 sản phẩm bán chạy nhất
    public function getTopSellingProducts($limit = 5)
    {
        $query = "SELECT p.id, p.name, p.image, p.price, SUM(od.quantity) as total_sold, SUM(od.price * od.quantity) as total_revenue
                  FROM order_details od
                  JOIN product p ON od.product_id = p.id
                  JOIN orders o ON od.order_id = o.id
                  WHERE o.status = 'completed'
                  GROUP BY p.id, p.name, p.image, p.price
                  ORDER BY total_sold DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
