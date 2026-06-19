<?php include 'app/views/shares/header.php'; ?>

<style>
    .order-history-wrapper {
        max-width: 1000px;
        margin: 0 auto;
        padding: 25px 15px 60px;
    }

    .order-history-header {
        background: linear-gradient(135deg, #e63946, #d62828);
        color: #fff;
        padding: 28px 30px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(230, 57, 70, 0.2);
    }

    .order-history-header h2 {
        margin: 0 0 5px;
        font-size: 22px;
        font-weight: 800;
    }

    .order-history-header p {
        margin: 0;
        font-size: 14px;
        opacity: 0.85;
    }

    .order-card {
        background: #fff;
        border-radius: 10px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
        overflow: hidden;
        transition: box-shadow 0.2s, transform 0.2s;
    }

    .order-card:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        transform: translateY(-2px);
    }

    .order-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 22px;
        background: #fafbfc;
        border-bottom: 1px solid #f0f0f0;
        cursor: pointer;
    }

    .order-id {
        font-weight: 700;
        font-size: 15px;
        color: #333;
    }

    .order-id i {
        color: #e63946;
        margin-right: 6px;
    }

    .order-date {
        font-size: 13px;
        color: #888;
    }

    .order-status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-pending { background: #fff3cd; color: #856404; }
    .status-processing { background: #cce5ff; color: #004085; }
    .status-shipped { background: #d4edda; color: #155724; }
    .status-completed { background: #d1ecf1; color: #0c5460; }
    .status-cancelled { background: #f8d7da; color: #721c24; }
    .status-returned { background: #e2e3e5; color: #383d41; }

    .order-card-body {
        padding: 0 22px;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease, padding 0.4s ease;
    }

    .order-card-body.expanded {
        max-height: 800px;
        padding: 18px 22px;
    }

    .order-items-list {
        width: 100%;
        border-collapse: collapse;
    }

    .order-items-list th {
        font-size: 12px;
        font-weight: 600;
        color: #999;
        text-transform: uppercase;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
        text-align: left;
    }

    .order-items-list td {
        padding: 10px 0;
        font-size: 14px;
        border-bottom: 1px solid #f8f8f8;
        vertical-align: middle;
    }

    .order-item-img {
        width: 45px;
        height: 45px;
        object-fit: contain;
        border-radius: 6px;
        background: #f8f9fa;
        margin-right: 10px;
        vertical-align: middle;
    }

    .order-item-name {
        font-weight: 500;
        color: #333;
    }

    .order-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 12px;
        margin-top: 5px;
        border-top: 2px solid #f0f0f0;
    }

    .order-total {
        font-size: 18px;
        font-weight: 800;
        color: #e63946;
    }

    .order-info-row {
        font-size: 13px;
        color: #666;
        margin-bottom: 5px;
    }

    .order-info-row i {
        width: 20px;
        color: #999;
    }

    .order-empty {
        text-align: center;
        padding: 60px 20px;
    }

    .order-empty i {
        font-size: 60px;
        color: #e63946;
        opacity: 0.25;
        margin-bottom: 15px;
        display: block;
    }

    .order-empty h4 {
        font-weight: 700;
        color: #555;
        margin-bottom: 10px;
    }

    .order-empty a {
        display: inline-block;
        margin-top: 15px;
        background: #e63946;
        color: #fff;
        padding: 10px 25px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
    }

    .order-expand-icon {
        transition: transform 0.3s;
        color: #ccc;
        font-size: 16px;
    }

    .order-expand-icon.rotated {
        transform: rotate(180deg);
    }
</style>

<div class="order-history-wrapper">

    <div class="order-history-header">
        <h2><i class="bi bi-clock-history"></i> Lịch sử đơn hàng</h2>
        <p>Xem lại tất cả đơn hàng bạn đã đặt tại Minh Triều PC</p>
    </div>

    <?php if (isset($_SESSION['order_success_msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 8px;">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php 
                echo $_SESSION['order_success_msg']; 
                unset($_SESSION['order_success_msg']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['order_error_msg'])): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 8px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php 
                echo $_SESSION['order_error_msg']; 
                unset($_SESSION['order_error_msg']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="order-card">
            <div class="order-empty">
                <i class="bi bi-bag-x"></i>
                <h4>Bạn chưa có đơn hàng nào</h4>
                <p>Hãy bắt đầu mua sắm ngay!</p>
                <a href="/webbanhang/Product/index"><i class="bi bi-cart-plus"></i> Mua sắm ngay</a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <?php
                $statusClass = 'status-' . ($order['status'] ?? 'pending');
                $statusLabels = [
                    'pending' => 'Chờ xử lý',
                    'processing' => 'Đang xử lý',
                    'shipped' => 'Đang giao',
                    'completed' => 'Hoàn thành',
                    'cancelled' => 'Đã hủy',
                    'returned' => 'Đã trả hàng',
                ];
                $statusLabel = $statusLabels[$order['status'] ?? 'pending'] ?? 'Chờ xử lý';

                $totalAmount = 0;
                if (!empty($order['details'])) {
                    foreach ($order['details'] as $detail) {
                        $totalAmount += $detail['price'] * $detail['quantity'];
                    }
                }
            ?>
            <div class="order-card">
                <div class="order-card-header" onclick="toggleOrder(this)">
                    <div>
                        <div class="order-id">
                            <i class="bi bi-receipt"></i> Đơn hàng #<?php echo $order['id']; ?>
                        </div>
                        <div class="order-date">
                            <i class="bi bi-calendar3"></i> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="order-status-badge <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
                        <span class="order-total"><?php echo number_format($totalAmount, 0, ',', '.'); ?>đ</span>
                        <i class="bi bi-chevron-down order-expand-icon"></i>
                    </div>
                </div>
                <div class="order-card-body">
                    <div class="order-info-row"><i class="bi bi-person"></i> <?php echo htmlspecialchars($order['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="order-info-row"><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="order-info-row"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($order['address'], ENT_QUOTES, 'UTF-8'); ?></div>

                    <?php if (!empty($order['details'])): ?>
                        <table class="order-items-list" style="margin-top: 12px;">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th style="text-align: center;">SL</th>
                                    <th style="text-align: right;">Giá</th>
                                    <th style="text-align: right;">Tổng</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['details'] as $detail): ?>
                                    <?php
                                        $dImg = $detail['product_image'] ?? '';
                                        $dImgPath = !empty($dImg) ? ((strpos($dImg, 'uploads/') === 0) ? '/webbanhang/' . $dImg : '/webbanhang/uploads/' . $dImg) : 'https://placehold.co/45x45/f8f9fa/a3a3a3?text=N/A';
                                    ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo htmlspecialchars($dImgPath, ENT_QUOTES, 'UTF-8'); ?>" class="order-item-img" alt="">
                                            <span class="order-item-name"><?php echo htmlspecialchars($detail['product_name'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></span>
                                        </td>
                                        <td style="text-align: center;">×<?php echo $detail['quantity']; ?></td>
                                        <td style="text-align: right;"><?php echo number_format($detail['price'], 0, ',', '.'); ?>đ</td>
                                        <td style="text-align: right; font-weight: 700; color: #e63946;"><?php echo number_format($detail['price'] * $detail['quantity'], 0, ',', '.'); ?>đ</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <div class="order-summary">
                            <div style="font-size: 14px; color: #666;">
                                <?php echo count($order['details']); ?> sản phẩm
                            </div>
                            <div class="order-total">
                                Tổng: <?php echo number_format($totalAmount, 0, ',', '.'); ?>đ
                            </div>
                        </div>

                        <?php if (($order['status'] ?? 'pending') === 'completed'): ?>
                            <div class="d-flex justify-content-end mt-3 border-top pt-3">
                                <a href="/webbanhang/Order/returnOrder/<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-danger px-3 fw-bold" onclick="return confirm('Bạn có chắc chắn muốn trả hàng cho đơn hàng #<?php echo $order['id']; ?>?')">
                                    <i class="bi bi-arrow-counterclockwise"></i> Trả hàng
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<script>
    function toggleOrder(header) {
        var body = header.nextElementSibling;
        var icon = header.querySelector('.order-expand-icon');
        body.classList.toggle('expanded');
        icon.classList.toggle('rotated');
    }
</script>

<?php include 'app/views/shares/footer.php'; ?>
