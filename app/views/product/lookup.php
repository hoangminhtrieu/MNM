<?php include 'app/views/shares/header.php'; ?>

<style>
    body {
        background-color: #f4f4f4;
    }

    .lookup-card {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        border: none;
    }

    .lookup-header {
        background: linear-gradient(135deg, #e63946 0%, #d62828 100%);
        color: #ffffff;
        padding: 30px;
        border-radius: 12px 12px 0 0;
        text-align: center;
    }

    .lookup-body {
        padding: 30px;
    }

    .search-group {
        max-width: 500px;
        margin: 0 auto 30px;
    }

    .btn-lookup-search {
        background-color: #e63946;
        color: #ffffff;
        border: none;
        padding: 10px 25px;
        font-weight: 600;
        border-radius: 0 6px 6px 0;
        transition: background-color 0.2s;
    }

    .btn-lookup-search:hover {
        background-color: #d62828;
    }

    .input-lookup-search {
        border: 2px solid #dee2e6;
        border-radius: 6px 0 0 6px;
        padding: 12px 20px;
        font-size: 15px;
        outline: none;
        transition: border-color 0.2s;
    }

    .input-lookup-search:focus {
        border-color: #e63946;
    }

    .order-item-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
        background-color: #ffffff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .order-item-header {
        background-color: #f8f9fa;
        padding: 15px 20px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .order-item-body {
        padding: 20px;
    }

    .product-img-mini {
        width: 50px;
        height: 50px;
        object-fit: contain;
        border-radius: 4px;
        border: 1px solid #dee2e6;
        background-color: white;
    }
</style>

<div class="container my-5">
    <div class="card lookup-card">
        <div class="lookup-header">
            <h3 class="fw-bold mb-2"><i class="bi bi-clock-history me-2"></i> TRA CỨU ĐƠN HÀNG</h3>
            <p class="mb-0 opacity-90 fs-7">Kiểm tra thông tin đơn hàng và trạng thái giao hàng của bạn nhanh chóng.</p>
        </div>
        
        <div class="lookup-body">
            <!-- Search Form -->
            <form method="POST" action="/webbanhang/Product/lookupOrder" class="search-group">
                <div class="input-group">
                    <input type="text" class="form-control input-lookup-search" name="search_term" placeholder="Nhập số điện thoại hoặc mã đơn hàng..." required value="<?php echo htmlspecialchars($searchTerm); ?>">
                    <button class="btn btn-lookup-search" type="submit">
                        <i class="bi bi-search me-1"></i> Tìm kiếm
                    </button>
                </div>
            </form>

            <!-- Results -->
            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <?php if (!empty($orders)): ?>
                    <h5 class="fw-bold text-dark mb-4"><i class="bi bi-search me-2 text-danger"></i> Tìm thấy <?php echo count($orders); ?> đơn hàng phù hợp</h5>
                    
                    <?php foreach ($orders as $order): ?>
                        <div class="order-item-card">
                            <div class="order-item-header">
                                <div>
                                    <span class="text-muted fs-7">Đơn hàng:</span>
                                    <span class="fw-bold text-danger fs-6">#<?php echo htmlspecialchars($order['id']); ?></span>
                                </div>
                                <div class="text-end text-muted fs-7">
                                    <i class="bi bi-calendar3 me-1"></i> Ngày đặt: <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                                </div>
                            </div>
                            
                            <div class="order-item-body">
                                <div class="row mb-4">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <h6 class="fw-bold text-dark border-bottom pb-2"><i class="bi bi-person-fill text-muted me-1"></i> Thông tin khách hàng</h6>
                                        <p class="mb-1 fs-7"><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['name']); ?></p>
                                        <p class="mb-1 fs-7"><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                                        <p class="mb-0 fs-7"><strong>Địa chỉ giao:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-dark border-bottom pb-2"><i class="bi bi-info-circle-fill text-muted me-1"></i> Trạng thái & Giao nhận</h6>
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="badge bg-warning text-dark px-3 py-2 fs-8"><i class="bi bi-hourglass-split"></i> Đang chuẩn bị hàng</span>
                                        </div>
                                        <p class="mb-0 fs-7 text-muted">Đơn hàng của bạn đang được nhân viên chuẩn bị và sẽ bàn giao cho đơn vị vận chuyển sớm nhất.</p>
                                    </div>
                                </div>

                                <!-- Danh sách sản phẩm -->
                                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-box-seam text-muted me-1"></i> Danh sách sản phẩm đã đặt</h6>
                                <div class="table-responsive">
                                    <table class="table align-middle fs-7 mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="py-2">Hình ảnh</th>
                                                <th class="py-2">Tên sản phẩm</th>
                                                <th class="py-2 text-center" style="width: 80px;">SL</th>
                                                <th class="py-2 text-end" style="width: 130px;">Đơn giá</th>
                                                <th class="py-2 text-end" style="width: 130px;">Thành tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $total = 0;
                                                foreach ($order['details'] as $detail): 
                                                    $sub = $detail['price'] * $detail['quantity'];
                                                    $total += $sub;
                                                    
                                                    $imgPath = '';
                                                    if (!empty($detail['product_image'])) {
                                                        $imgPath = (strpos($detail['product_image'], 'uploads/') === 0) ? '/webbanhang/' . $detail['product_image'] : '/webbanhang/uploads/' . $detail['product_image'];
                                                    } else {
                                                        $imgPath = 'https://placehold.co/80x80/f8f9fa/a3a3a3?text=No+Image';
                                                    }
                                            ?>
                                                <tr>
                                                    <td>
                                                        <img src="<?php echo htmlspecialchars($imgPath); ?>" class="product-img-mini" alt="<?php echo htmlspecialchars($detail['product_name']); ?>">
                                                    </td>
                                                    <td class="fw-semibold text-dark"><?php echo htmlspecialchars($detail['product_name']); ?></td>
                                                    <td class="text-center text-muted"><?php echo htmlspecialchars($detail['quantity']); ?></td>
                                                    <td class="text-end"><?php echo number_format($detail['price'], 0, ',', '.'); ?>đ</td>
                                                    <td class="text-end fw-bold text-dark"><?php echo number_format($sub, 0, ',', '.'); ?>đ</td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr class="table-light">
                                                <td colspan="4" class="text-end fw-bold py-3">Tổng cộng:</td>
                                                <td class="text-end fw-extrabold text-danger fs-6 py-3"><?php echo number_format($total, 0, ',', '.'); ?>đ</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-search-heart fs-1 text-danger d-block mb-3"></i>
                        <h5 class="fw-bold text-dark">Không tìm thấy đơn hàng</h5>
                        <p class="fs-7 mb-0">Vui lòng kiểm tra lại số điện thoại hoặc mã đơn hàng của bạn.</p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
