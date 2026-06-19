<?php include 'app/views/shares/header.php'; ?>

<style>
    .admin-orders-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 25px 15px 60px;
    }

    .admin-orders-header {
        background: linear-gradient(135deg, #1a1a2e, #16213e);
        color: #fff;
        padding: 28px 30px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .admin-orders-header h2 {
        margin: 0 0 5px;
        font-size: 22px;
        font-weight: 800;
    }

    .admin-orders-header p {
        margin: 0;
        font-size: 14px;
        opacity: 0.7;
    }

    .stats-badges {
        display: flex;
        gap: 10px;
    }

    .stat-badge {
        background: rgba(255,255,255,0.1);
        padding: 8px 16px;
        border-radius: 8px;
        text-align: center;
        min-width: 70px;
    }

    .stat-badge .stat-number {
        font-size: 20px;
        font-weight: 800;
        display: block;
    }

    .stat-badge .stat-label {
        font-size: 11px;
        opacity: 0.7;
        text-transform: uppercase;
    }

    /* Filter tabs */
    .filter-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .filter-tab {
        padding: 8px 18px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #e0e0e0;
        color: #666;
        background: #fff;
        transition: all 0.2s;
    }

    .filter-tab:hover {
        border-color: #e63946;
        color: #e63946;
    }

    .filter-tab.active {
        background: #e63946;
        color: #fff;
        border-color: #e63946;
    }

    .filter-tab .filter-count {
        background: rgba(0,0,0,0.1);
        padding: 1px 7px;
        border-radius: 10px;
        font-size: 11px;
        margin-left: 4px;
    }

    .filter-tab.active .filter-count {
        background: rgba(255,255,255,0.25);
    }

    /* Order table */
    .orders-table-wrap {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .orders-table thead th {
        padding: 14px 18px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #999;
        background: #fafbfc;
        border-bottom: 2px solid #f0f0f0;
        text-align: left;
    }

    .orders-table tbody tr {
        transition: background 0.15s;
        border-bottom: 1px solid #f5f5f5;
    }

    .orders-table tbody tr:hover {
        background: #fef9f9;
    }

    .orders-table tbody td {
        padding: 14px 18px;
        font-size: 14px;
        vertical-align: middle;
    }

    .order-id-cell {
        font-weight: 700;
        color: #333;
    }

    .order-customer-info {
        line-height: 1.5;
    }

    .order-customer-name {
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    .order-customer-phone {
        font-size: 12px;
        color: #888;
    }

    .order-customer-user {
        font-size: 11px;
        color: #aaa;
        font-style: italic;
    }

    .order-total-cell {
        font-weight: 800;
        color: #e63946;
        font-size: 15px;
    }

    .order-date-cell {
        font-size: 13px;
        color: #666;
    }

    /* Status dropdown */
    .status-select {
        padding: 6px 12px;
        border-radius: 6px;
        border: 1px solid #ddd;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        appearance: auto;
        transition: border-color 0.2s;
    }

    .status-select:focus {
        border-color: #e63946;
        outline: none;
    }

    .status-select option { font-weight: 500; }

    /* Status badges */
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

    /* Action buttons */
    .btn-action {
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-view-detail {
        background: #f0f0f0;
        color: #555;
    }

    .btn-view-detail:hover {
        background: #e0e0e0;
        color: #333;
    }

    .btn-delete-order {
        background: #fff5f5;
        color: #dc3545;
        border: 1px solid #fad4d4;
    }

    .btn-delete-order:hover {
        background: #fad4d4;
    }

    /* Expandable detail */
    .order-detail-row {
        display: none;
    }

    .order-detail-row.show {
        display: table-row;
    }

    .order-detail-cell {
        padding: 0 18px 18px !important;
        background: #fafbfc;
    }

    .detail-items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .detail-items-table th {
        font-size: 11px;
        color: #999;
        text-transform: uppercase;
        padding: 6px 10px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    .detail-items-table td {
        padding: 8px 10px;
        font-size: 13px;
        border-bottom: 1px solid #f5f5f5;
        vertical-align: middle;
    }

    .detail-item-img {
        width: 38px;
        height: 38px;
        object-fit: contain;
        border-radius: 4px;
        background: #f0f0f0;
        margin-right: 8px;
    }

    .order-empty-admin {
        text-align: center;
        padding: 50px 20px;
    }

    .order-empty-admin i {
        font-size: 50px;
        color: #ccc;
        margin-bottom: 10px;
        display: block;
    }

    /* Toast */
    .admin-toast {
        position: fixed;
        top: 80px;
        right: 20px;
        background: linear-gradient(135deg, #28a745, #218838);
        color: #fff;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(40,167,69,0.25);
        z-index: 9999;
        display: none;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        font-size: 14px;
    }

    .admin-toast.show { display: flex; }
</style>

<?php
    // Đếm số đơn theo trạng thái
    $countDb = (new Database())->getConnection();
    $countModel = new OrderModel($countDb);
    $allOrdersForCount = $countModel->getAllOrders('all');
    $countByStatus = ['all' => count($allOrdersForCount), 'pending' => 0, 'processing' => 0, 'shipped' => 0, 'completed' => 0, 'cancelled' => 0, 'returned' => 0];
    foreach ($allOrdersForCount as $o) {
        $s = $o['status'] ?? 'pending';
        if (isset($countByStatus[$s])) $countByStatus[$s]++;
    }
    $currentFilter = $statusFilter ?? 'all';
?>

<div class="admin-toast" id="adminToast">
    <i class="bi bi-check-circle-fill"></i>
    <span id="adminToastMsg"></span>
</div>

<div class="admin-orders-wrapper">

    <div class="admin-orders-header">
        <div>
            <h2><i class="bi bi-clipboard-data"></i> Quản lý đơn hàng</h2>
            <p>Theo dõi và quản lý tất cả đơn hàng của khách hàng</p>
        </div>
        <div class="stats-badges d-none d-md-flex">
            <div class="stat-badge">
                <span class="stat-number"><?php echo $countByStatus['all']; ?></span>
                <span class="stat-label">Tổng</span>
            </div>
            <div class="stat-badge" style="border-left: 2px solid #ffc107;">
                <span class="stat-number"><?php echo $countByStatus['pending']; ?></span>
                <span class="stat-label">Chờ</span>
            </div>
            <div class="stat-badge" style="border-left: 2px solid #28a745;">
                <span class="stat-number"><?php echo $countByStatus['completed']; ?></span>
                <span class="stat-label">Xong</span>
            </div>
        </div>
    </div>

    <div class="filter-tabs">
        <a href="/webbanhang/Order/adminOrders?status=all" class="filter-tab <?php echo $currentFilter === 'all' ? 'active' : ''; ?>">
            Tất cả <span class="filter-count"><?php echo $countByStatus['all']; ?></span>
        </a>
        <a href="/webbanhang/Order/adminOrders?status=pending" class="filter-tab <?php echo $currentFilter === 'pending' ? 'active' : ''; ?>">
            Chờ xử lý <span class="filter-count"><?php echo $countByStatus['pending']; ?></span>
        </a>
        <a href="/webbanhang/Order/adminOrders?status=processing" class="filter-tab <?php echo $currentFilter === 'processing' ? 'active' : ''; ?>">
            Đang xử lý <span class="filter-count"><?php echo $countByStatus['processing']; ?></span>
        </a>
        <a href="/webbanhang/Order/adminOrders?status=shipped" class="filter-tab <?php echo $currentFilter === 'shipped' ? 'active' : ''; ?>">
            Đang giao <span class="filter-count"><?php echo $countByStatus['shipped']; ?></span>
        </a>
        <a href="/webbanhang/Order/adminOrders?status=completed" class="filter-tab <?php echo $currentFilter === 'completed' ? 'active' : ''; ?>">
            Hoàn thành <span class="filter-count"><?php echo $countByStatus['completed']; ?></span>
        </a>
        <a href="/webbanhang/Order/adminOrders?status=cancelled" class="filter-tab <?php echo $currentFilter === 'cancelled' ? 'active' : ''; ?>">
            Đã hủy <span class="filter-count"><?php echo $countByStatus['cancelled']; ?></span>
        </a>
        <a href="/webbanhang/Order/adminOrders?status=returned" class="filter-tab <?php echo $currentFilter === 'returned' ? 'active' : ''; ?>">
            Đã trả hàng <span class="filter-count"><?php echo $countByStatus['returned']; ?></span>
        </a>
    </div>

    <div class="orders-table-wrap">
        <?php if (empty($orders)): ?>
            <div class="order-empty-admin">
                <i class="bi bi-inbox"></i>
                <h5 style="color: #999;">Không có đơn hàng nào</h5>
            </div>
        <?php else: ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Mã ĐH</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Ngày đặt</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $index => $order): ?>
                        <?php
                            $totalAmount = $order['total_amount'] ?? 0;
                            $statusLabels = [
                                'pending' => 'Chờ xử lý',
                                'processing' => 'Đang xử lý',
                                'shipped' => 'Đang giao',
                                'completed' => 'Hoàn thành',
                                'cancelled' => 'Đã hủy',
                                'returned' => 'Đã trả hàng',
                            ];
                        ?>
                        <tr>
                            <td class="order-id-cell">#<?php echo $order['id']; ?></td>
                            <td>
                                <div class="order-customer-info">
                                    <div class="order-customer-name"><?php echo htmlspecialchars($order['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <div class="order-customer-phone"><?php echo htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php if (!empty($order['username'])): ?>
                                        <div class="order-customer-user">@<?php echo htmlspecialchars($order['username'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php else: ?>
                                        <div class="order-customer-user">Khách vãng lai</div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="order-total-cell"><?php echo number_format($totalAmount, 0, ',', '.'); ?>đ</td>
                            <td class="order-date-cell"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            <td>
                                <?php
                                    $statusOrderKeys = ['pending', 'processing', 'shipped', 'completed', 'cancelled', 'returned'];
                                ?>
                                <select class="status-select" data-order-id="<?php echo $order['id']; ?>" onchange="updateOrderStatus(this)" <?php echo in_array(($order['status'] ?? 'pending'), ['cancelled', 'returned']) ? 'disabled' : ''; ?>>
                                    <?php foreach ($statusLabels as $val => $label): ?>
                                        <?php
                                            $optionDisabled = '';
                                            $currentStatus = $order['status'] ?? 'pending';
                                            $currentIndex = array_search($currentStatus, $statusOrderKeys);
                                            $optionIndex = array_search($val, $statusOrderKeys);

                                            if ($optionIndex < $currentIndex) {
                                                $optionDisabled = 'disabled';
                                            }
                                            // Đơn hàng đang giao hoặc đã hoàn thành không được hủy
                                            if (($currentStatus === 'shipped' || $currentStatus === 'completed') && $val === 'cancelled') {
                                                $optionDisabled = 'disabled';
                                            }
                                        ?>
                                        <option value="<?php echo $val; ?>" <?php echo $currentStatus === $val ? 'selected' : ''; ?> <?php echo $optionDisabled; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn-action btn-view-detail" onclick="toggleDetail('detail-<?php echo $order['id']; ?>')">
                                        <i class="bi bi-eye"></i> Chi tiết
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <!-- Expandable detail row -->
                        <tr class="order-detail-row" id="detail-<?php echo $order['id']; ?>">
                            <td colspan="6" class="order-detail-cell">
                                <div style="margin-bottom: 8px;">
                                    <strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['address'], ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                                <?php if (!empty($order['details'])): ?>
                                    <table class="detail-items-table">
                                        <thead>
                                            <tr>
                                                <th>Sản phẩm</th>
                                                <th style="text-align:center;">SL</th>
                                                <th style="text-align:right;">Đơn giá</th>
                                                <th style="text-align:right;">Thành tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($order['details'] as $d): ?>
                                                <?php
                                                    $dImg = $d['product_image'] ?? '';
                                                    $dImgPath = !empty($dImg) ? ((strpos($dImg, 'uploads/') === 0) ? '/webbanhang/' . $dImg : '/webbanhang/uploads/' . $dImg) : '';
                                                ?>
                                                <tr>
                                                    <td>
                                                        <?php if ($dImgPath): ?>
                                                            <img src="<?php echo htmlspecialchars($dImgPath, ENT_QUOTES, 'UTF-8'); ?>" class="detail-item-img" alt="">
                                                        <?php endif; ?>
                                                        <?php echo htmlspecialchars($d['product_name'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?>
                                                    </td>
                                                    <td style="text-align:center;"><?php echo $d['quantity']; ?></td>
                                                    <td style="text-align:right;"><?php echo number_format($d['price'], 0, ',', '.'); ?>đ</td>
                                                    <td style="text-align:right; font-weight:700; color:#e63946;"><?php echo number_format($d['price'] * $d['quantity'], 0, ',', '.'); ?>đ</td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</div>

<script>
    function toggleDetail(id) {
        var row = document.getElementById(id);
        row.classList.toggle('show');
    }

    function updateOrderStatus(selectEl) {
        var orderId = selectEl.getAttribute('data-order-id');
        var newStatus = selectEl.value;

        var formData = new FormData();
        formData.append('order_id', orderId);
        formData.append('status', newStatus);

        fetch('/webbanhang/Order/updateStatus', {
            method: 'POST',
            body: formData
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status === 'success') {
                showAdminToast(data.message);
                // Chuyển hướng tới tab của trạng thái mới sau 1 giây
                setTimeout(function() {
                    window.location.href = '/webbanhang/Order/adminOrders?status=' + newStatus;
                }, 1000);
            } else {
                showAdminToast(data.message);
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            }
        })
        .catch(function() {
            showAdminToast('Lỗi kết nối.');
            setTimeout(function() {
                window.location.reload();
            }, 1500);
        });
    }

    function showAdminToast(msg) {
        var toast = document.getElementById('adminToast');
        document.getElementById('adminToastMsg').textContent = msg;
        toast.classList.add('show');
        setTimeout(function() { toast.classList.remove('show'); }, 2500);
    }
</script>

<?php include 'app/views/shares/footer.php'; ?>
