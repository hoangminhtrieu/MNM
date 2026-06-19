<?php include 'app/views/shares/header.php'; ?>

<style>
    /* Stepper Styling */
    .checkout-stepper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        max-width: 800px;
        margin: 40px auto;
        padding: 0 40px;
    }

    .checkout-stepper::before {
        content: '';
        position: absolute;
        top: 25px;
        left: 80px;
        right: 80px;
        height: 3px;
        background-color: #e63946; /* Toàn bộ vạch đã chuyển đỏ */
        z-index: 1;
    }

    .step-item {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
    }

    .step-circle {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background-color: #e63946;
        border: 3px solid #e63946;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
        color: #ffffff;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(230, 57, 70, 0.2);
    }

    .step-title {
        margin-top: 12px;
        font-size: 14px;
        font-weight: 600;
        color: #e63946;
    }

    .step-item.active .step-circle {
        background-color: #e63946;
        color: #ffffff;
        animation: pulse 1.5s infinite alternate;
    }

    @keyframes pulse {
        0% { transform: scale(1); box-shadow: 0 4px 15px rgba(230, 57, 70, 0.2); }
        100% { transform: scale(1.08); box-shadow: 0 6px 20px rgba(230, 57, 70, 0.4); }
    }

    /* Confirmation UI */
    .success-card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    .success-banner {
        background: linear-gradient(135deg, #e63946 0%, #d62828 100%);
        padding: 50px 30px;
        text-align: center;
        color: #ffffff;
    }

    .success-icon-wrapper {
        width: 80px;
        height: 80px;
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 20px;
        border: 2px solid rgba(255,255,255,0.4);
    }

    .bill-details {
        border: 1px solid #eeeeee;
        border-radius: 12px;
        background-color: #f8f9fa;
        padding: 25px;
        margin-top: 25px;
    }

    .btn-shopping {
        background-color: #e63946;
        border-color: #e63946;
        color: #ffffff;
        padding: 12px 35px;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-shopping:hover {
        background-color: #d62828;
        border-color: #d62828;
        color: #ffffff;
        box-shadow: 0 4px 15px rgba(230, 57, 70, 0.2);
    }
</style>

<div class="container my-5">
    <!-- Progress Stepper -->
    <div class="checkout-stepper">
        <div class="step-item">
            <div class="step-circle"><i class="bi bi-cart3"></i></div>
            <div class="step-title">Giỏ hàng</div>
        </div>
        <div class="step-item">
            <div class="step-circle"><i class="bi bi-person-bounding-box"></i></div>
            <div class="step-title">Thông tin</div>
        </div>
        <div class="step-item">
            <div class="step-circle"><i class="bi bi-credit-card-2-front"></i></div>
            <div class="step-title">Thanh toán</div>
        </div>
        <div class="step-item active">
            <div class="step-circle"><i class="bi bi-shield-check"></i></div>
            <div class="step-title">Hoàn tất</div>
        </div>
    </div>

    <!-- Success Message & Order Summary -->
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card success-card">
                <div class="success-banner">
                    <div class="success-icon-wrapper">
                        <i class="bi bi-check-lg fs-1 text-white animate__animated animate__bounceIn"></i>
                    </div>
                    <h3 class="fw-bold mb-2">ĐẶT HÀNG THÀNH CÔNG!</h3>
                    <p class="mb-0 fs-6 opacity-90">Cảm ơn bạn đã lựa chọn mua sắm tại Minh Triều PC.</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <h5 class="fw-bold text-dark mb-4 border-bottom pb-2"><i class="bi bi-receipt me-2 text-danger"></i> Chi tiết đơn hàng</h5>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <span class="text-muted fs-7 d-block">Mã đơn hàng:</span>
                            <span class="fw-bold text-danger fs-5">#<?php echo htmlspecialchars($order['order_id']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted fs-7 d-block">Phương thức thanh toán:</span>
                            <span class="fw-bold text-dark fs-6">
                                <?php echo ($order['payment_method'] === 'BANK') ? 'Chuyển khoản Ngân hàng (VietQR)' : 'Thanh toán khi nhận hàng (COD)'; ?>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <span class="text-muted fs-7 d-block">Thông tin nhận hàng:</span>
                            <div class="p-3 bg-light rounded-3 mt-2 fs-7">
                                <p class="mb-1 text-dark"><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['name']); ?></p>
                                <p class="mb-1 text-dark"><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                                <p class="mb-0 text-dark"><strong>Địa chỉ giao:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Danh sách sản phẩm mua -->
                    <div class="table-responsive">
                        <table class="table align-middle fs-7 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-2">Sản phẩm</th>
                                    <th class="py-2 text-center" style="width: 80px;">SL</th>
                                    <th class="py-2 text-end" style="width: 130px;">Đơn giá</th>
                                    <th class="py-2 text-end" style="width: 130px;">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $totalAmount = 0;
                                    foreach ($order['items'] as $item): 
                                        $subtotal = $item['price'] * $item['quantity'];
                                        $totalAmount += $subtotal;
                                ?>
                                    <tr>
                                        <td class="fw-semibold text-dark"><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td class="text-center text-muted"><?php echo htmlspecialchars($item['quantity']); ?></td>
                                        <td class="text-end"><?php echo number_format($item['price'], 0, ',', '.'); ?>đ</td>
                                        <td class="text-end fw-bold text-dark"><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="table-light">
                                    <td colspan="3" class="text-end fw-bold py-3">Tổng giá trị đơn hàng:</td>
                                    <td class="text-end fw-extrabold text-danger fs-6 py-3"><?php echo number_format($totalAmount, 0, ',', '.'); ?>đ</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-5">
                        <a href="/webbanhang/Product/index" class="btn btn-shopping">
                            <i class="bi bi-bag-check me-2"></i> Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>