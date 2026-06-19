<?php include 'app/views/shares/header.php'; ?>

<style>
    .order-detail-wrapper {
        max-width: 800px;
        margin: 0 auto;
        padding: 25px 15px 60px;
    }

    .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #2f80ed;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 15px;
    }

    .detail-box {
        background: #fff;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .detail-title {
        font-size: 20px;
        font-weight: 800;
        color: #333;
        margin: 0 0 5px;
    }

    .detail-title span {
        color: #e63946;
    }

    .detail-meta {
        font-size: 13px;
        color: #888;
        margin-bottom: 20px;
    }

    .detail-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px dashed #eee;
    }

    .detail-info-item {
        font-size: 14px;
    }

    .detail-info-label {
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .detail-info-value {
        color: #333;
        font-weight: 500;
    }

    .order-status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-pending { background: #fff3cd; color: #856404; }
    .status-processing { background: #cce5ff; color: #004085; }
    .status-shipped { background: #d4edda; color: #155724; }
    .status-completed { background: #d1ecf1; color: #0c5460; }
    .status-cancelled { background: #f8d7da; color: #721c24; }

    .detail-items-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .detail-items-table th {
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
        font-weight: 600;
        padding: 10px 0;
        border-bottom: 2px solid #f0f0f0;
        text-align: left;
    }

    .detail-items-table td {
        padding: 12px 0;
        font-size: 14px;
        border-bottom: 1px solid #f5f5f5;
        vertical-align: middle;
    }

    .d-item-img {
        width: 50px;
        height: 50px;
        object-fit: contain;
        border-radius: 6px;
        background: #f8f9fa;
        margin-right: 12px;
        vertical-align: middle;
    }

    .detail-total-row {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 15px;
        padding-top: 15px;
        border-top: 2px solid #f0f0f0;
    }

    .detail-total-label {
        font-size: 16px;
        font-weight: 600;
        color: #555;
    }

    .detail-total-value {
        font-size: 22px;
        font-weight: 800;
        color: #e63946;
    }
</style>

<div class="order-detail-wrapper">

    <?php
        $backUrl = (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') 
            ? '/webbanhang/Order/adminOrders' 
            : '/webbanhang/Order/history';
    ?>
    <a href="<?php echo $backUrl; ?>" class="detail-back">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>

    <div class="detail-box">
        <div class="detail-title">Đơn hàng <span>#<?php echo $order['id']; ?></span></div>
        <div class="detail-meta">
            Đặt lúc <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
            <?php
                $statusClass = 'status-' . ($order['status'] ?? 'pending');
                $statusLabels = [
                    'pending' => 'Chờ xử lý', 'processing' => 'Đang xử lý',
                    'shipped' => 'Đang giao', 'completed' => 'Hoàn thành', 'cancelled' => 'Đã hủy',
                ];
                $statusLabel = $statusLabels[$order['status'] ?? 'pending'] ?? 'Chờ xử lý';
            ?>
            &nbsp;&nbsp;<span class="order-status-badge <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
        </div>

        <div class="detail-info-grid">
            <div class="detail-info-item">
                <div class="detail-info-label">Người nhận</div>
                <div class="detail-info-value"><?php echo htmlspecialchars($order['name'], ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
            <div class="detail-info-item">
                <div class="detail-info-label">Số điện thoại</div>
                <div class="detail-info-value"><?php echo htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
            <div class="detail-info-item" style="grid-column: 1 / -1;">
                <div class="detail-info-label">Địa chỉ giao hàng</div>
                <div class="detail-info-value"><?php echo htmlspecialchars($order['address'], ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
            <?php if (!empty($order['user_fullname'])): ?>
            <div class="detail-info-item">
                <div class="detail-info-label">Tài khoản</div>
                <div class="detail-info-value"><?php echo htmlspecialchars($order['user_fullname'], ENT_QUOTES, 'UTF-8'); ?> (@<?php echo htmlspecialchars($order['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>)</div>
            </div>
            <?php endif; ?>
        </div>

        <?php
            $grandTotal = 0;
        ?>
        <table class="detail-items-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th style="text-align:center;">Số lượng</th>
                    <th style="text-align:right;">Đơn giá</th>
                    <th style="text-align:right;">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order['details'] as $d): ?>
                    <?php
                        $dImg = $d['product_image'] ?? '';
                        $dImgPath = !empty($dImg) ? ((strpos($dImg, 'uploads/') === 0) ? '/webbanhang/' . $dImg : '/webbanhang/uploads/' . $dImg) : '';
                        $lineTotal = $d['price'] * $d['quantity'];
                        $grandTotal += $lineTotal;
                    ?>
                    <tr>
                        <td>
                            <?php if ($dImgPath): ?>
                                <img src="<?php echo htmlspecialchars($dImgPath, ENT_QUOTES, 'UTF-8'); ?>" class="d-item-img" alt="">
                            <?php endif; ?>
                            <strong><?php echo htmlspecialchars($d['product_name'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></strong>
                        </td>
                        <td style="text-align:center;">×<?php echo $d['quantity']; ?></td>
                        <td style="text-align:right;"><?php echo number_format($d['price'], 0, ',', '.'); ?>đ</td>
                        <td style="text-align:right; font-weight:700; color:#e63946;"><?php echo number_format($lineTotal, 0, ',', '.'); ?>đ</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="detail-total-row">
            <span class="detail-total-label">Tổng cộng:</span>
            <span class="detail-total-value"><?php echo number_format($grandTotal, 0, ',', '.'); ?>đ</span>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
