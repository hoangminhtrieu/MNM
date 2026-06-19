<?php include 'app/views/shares/header.php'; ?>

<style>
    .revenue-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 25px 15px 60px;
    }

    .revenue-header {
        background: linear-gradient(135deg, #1a1a2e, #16213e);
        color: #fff;
        padding: 28px 30px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    .revenue-header h2 {
        margin: 0 0 5px;
        font-size: 22px;
        font-weight: 800;
    }

    .revenue-header p {
        margin: 0;
        font-size: 14px;
        opacity: 0.7;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #fff;
        border-radius: 10px;
        padding: 24px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: transform 0.2s, box-shadow 0.2s;
        border-left: 5px solid #e30019;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .stat-card.revenue {
        border-left-color: #28a745;
    }

    .stat-card.orders {
        border-left-color: #007bff;
    }

    .stat-card.products {
        border-left-color: #fd7e14;
    }

    .stat-card-info {
        display: flex;
        flex-direction: column;
    }

    .stat-card-title {
        font-size: 13px;
        color: #888;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .stat-card-value {
        font-size: 24px;
        font-weight: 800;
        color: #333;
    }

    .stat-card-icon {
        font-size: 36px;
        opacity: 0.25;
    }

    .stat-card.revenue .stat-card-icon { color: #28a745; opacity: 0.7; }
    .stat-card.orders .stat-card-icon { color: #007bff; opacity: 0.7; }
    .stat-card.products .stat-card-icon { color: #fd7e14; opacity: 0.7; }

    /* Other statuses bar */
    .status-summary {
        background: #fff;
        border-radius: 10px;
        padding: 18px 24px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        margin-bottom: 30px;
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        gap: 15px;
    }

    .status-sum-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .status-sum-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .status-sum-label {
        font-size: 13px;
        color: #555;
        font-weight: 500;
    }

    .status-sum-val {
        font-weight: 700;
        color: #333;
    }

    /* Charts Row */
    .charts-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }

    @media (max-width: 992px) {
        .charts-row {
            grid-template-columns: 1fr;
        }
    }

    .chart-container {
        background: #fff;
        border-radius: 10px;
        padding: 24px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .chart-header {
        font-size: 16px;
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Top Products Table */
    .top-products-wrap {
        background: #fff;
        border-radius: 10px;
        padding: 24px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .top-products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .top-products-table th {
        padding: 12px 15px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #999;
        border-bottom: 2px solid #f0f0f0;
        text-align: left;
    }

    .top-products-table td {
        padding: 14px 15px;
        font-size: 14px;
        border-bottom: 1px solid #f5f5f5;
        vertical-align: middle;
    }

    .top-products-table tr:hover {
        background-color: #fafafa;
    }

    .p-img {
        width: 45px;
        height: 45px;
        object-fit: contain;
        border-radius: 4px;
        background: #f0f0f0;
        margin-right: 12px;
    }

    .p-name {
        font-weight: 600;
        color: #333;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .p-sold {
        font-weight: 700;
        color: #333;
    }

    .p-revenue {
        font-weight: 700;
        color: #e63946;
    }
</style>

<div class="revenue-wrapper">
    <div class="revenue-header">
        <h2><i class="bi bi-graph-up-arrow"></i> Báo cáo doanh thu</h2>
        <p>Phân tích hiệu quả kinh doanh và thống kê sản lượng bán hàng</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card revenue">
            <div class="stat-card-info">
                <span class="stat-card-title">Doanh thu thực tế</span>
                <span class="stat-card-value"><?php echo number_format($stats['total_revenue'], 0, ',', '.'); ?>đ</span>
            </div>
            <i class="bi bi-cash-coin stat-card-icon"></i>
        </div>
        <div class="stat-card orders">
            <div class="stat-card-info">
                <span class="stat-card-title">Đơn hoàn thành</span>
                <span class="stat-card-value"><?php echo number_format($stats['completed_orders'], 0, ',', '.'); ?> đơn</span>
            </div>
            <i class="bi bi-bag-check-fill stat-card-icon"></i>
        </div>
        <div class="stat-card products">
            <div class="stat-card-info">
                <span class="stat-card-title">Sản phẩm đã bán</span>
                <span class="stat-card-value"><?php echo number_format($stats['total_products_sold'], 0, ',', '.'); ?> chiếc</span>
            </div>
            <i class="bi bi-box-seam-fill stat-card-icon"></i>
        </div>
    </div>

    <!-- Status Breakdown -->
    <div class="status-summary">
        <div class="status-sum-item">
            <span class="status-sum-dot" style="background-color: #ffc107;"></span>
            <span class="status-sum-label">Chờ xử lý:</span>
            <span class="status-sum-val"><?php echo $stats['pending_orders']; ?></span>
        </div>
        <div class="status-sum-item">
            <span class="status-sum-dot" style="background-color: #007bff;"></span>
            <span class="status-sum-label">Đang xử lý:</span>
            <span class="status-sum-val"><?php echo $stats['processing_orders']; ?></span>
        </div>
        <div class="status-sum-item">
            <span class="status-sum-dot" style="background-color: #17a2b8;"></span>
            <span class="status-sum-label">Đang giao:</span>
            <span class="status-sum-val"><?php echo $stats['shipped_orders']; ?></span>
        </div>
        <div class="status-sum-item">
            <span class="status-sum-dot" style="background-color: #dc3545;"></span>
            <span class="status-sum-label">Đã hủy:</span>
            <span class="status-sum-val"><?php echo $stats['cancelled_orders']; ?></span>
        </div>
    </div>

    <!-- Charts -->
    <div class="charts-row">
        <div class="chart-container">
            <div class="chart-header">
                <span>Doanh thu 30 ngày qua (đ)</span>
                <i class="bi bi-calendar3 text-muted"></i>
            </div>
            <div style="position: relative; height: 280px;">
                <canvas id="dailyRevenueChart"></canvas>
            </div>
        </div>
        <div class="chart-container">
            <div class="chart-header">
                <span>Doanh thu theo tháng trong năm (đ)</span>
                <i class="bi bi-bar-chart-line text-muted"></i>
            </div>
            <div style="position: relative; height: 280px;">
                <canvas id="monthlyRevenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="top-products-wrap">
        <h5 class="mb-4 fw-bold"><i class="bi bi-trophy text-warning"></i> Top 5 sản phẩm bán chạy nhất</h5>
        <div class="table-responsive">
            <table class="top-products-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th style="text-align: center;">Đã bán</th>
                        <th style="text-align: right;">Doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($topProducts)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #999; padding: 20px;">Chưa có sản phẩm hoàn thành giao dịch</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($topProducts as $p): ?>
                            <?php 
                                $pImg = $p['image'] ?? '';
                                $pImgPath = !empty($pImg) ? ((strpos($pImg, 'uploads/') === 0) ? '/webbanhang/' . $pImg : '/webbanhang/uploads/' . $pImg) : '';
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($pImgPath): ?>
                                            <img src="<?php echo htmlspecialchars($pImgPath, ENT_QUOTES, 'UTF-8'); ?>" class="p-img" alt="">
                                        <?php else: ?>
                                            <div class="p-img d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image"></i></div>
                                        <?php endif; ?>
                                        <span class="p-name"><?php echo htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                </td>
                                <td><?php echo number_format($p['price'], 0, ',', '.'); ?>đ</td>
                                <td style="text-align: center;" class="p-sold"><?php echo $p['total_sold']; ?></td>
                                <td style="text-align: right;" class="p-revenue"><?php echo number_format($p['total_revenue'], 0, ',', '.'); ?>đ</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Load Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // 1. Biểu đồ doanh thu 30 ngày qua
    <?php
        $dailyLabels = [];
        $dailyValues = [];
        foreach ($dailyData as $d) {
            $dailyLabels[] = date('d/m', strtotime($d['date']));
            $dailyValues[] = $d['revenue'];
        }
    ?>
    const dailyCtx = document.getElementById('dailyRevenueChart').getContext('2d');
    new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($dailyLabels); ?>,
            datasets: [{
                label: 'Doanh thu (đ)',
                data: <?php echo json_encode($dailyValues); ?>,
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return (value / 1000000).toFixed(1) + 'M';
                        }
                    }
                }
            }
        }
    });

    // 2. Biểu đồ doanh thu theo tháng
    <?php
        $monthlyLabels = [];
        $monthlyValues = [];
        // Điền đầy đủ 12 tháng
        $monthsMap = [];
        foreach ($monthlyData as $m) {
            $monthsMap[$m['month']] = $m['revenue'];
        }
        $year = date('Y');
        for ($i = 1; $i <= 12; $i++) {
            $mKey = $year . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
            $monthlyLabels[] = 'Tháng ' . $i;
            $monthlyValues[] = $monthsMap[$mKey] ?? 0;
        }
    ?>
    const monthlyCtx = document.getElementById('monthlyRevenueChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($monthlyLabels); ?>,
            datasets: [{
                label: 'Doanh thu (đ)',
                data: <?php echo json_encode($monthlyValues); ?>,
                backgroundColor: '#007bff',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return (value / 1000000).toFixed(1) + 'M';
                        }
                    }
                }
            }
        }
    });
</script>

<?php include 'app/views/shares/footer.php'; ?>
