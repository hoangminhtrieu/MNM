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
        background-color: #e63946; /* Đường thẳng chuyển màu đỏ tới bước thanh toán */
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
        background-color: #ffffff;
        border: 3px solid #e0e0e0;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
        color: #999;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .step-title {
        margin-top: 12px;
        font-size: 14px;
        font-weight: 600;
        color: #999;
        transition: all 0.3s ease;
    }

    .step-item.completed .step-circle {
        border-color: #e63946;
        background-color: #e63946;
        color: #ffffff;
        box-shadow: 0 4px 15px rgba(230, 57, 70, 0.2);
    }
    
    .step-item.completed .step-title {
        color: #e63946;
    }

    .step-item.active .step-circle {
        border-color: #e63946;
        background-color: #ffffff;
        color: #e63946;
        box-shadow: 0 4px 15px rgba(230, 57, 70, 0.15);
    }

    .step-item.active .step-title {
        color: #e63946;
        font-weight: 700;
    }

    /* Checkout Layout */
    .checkout-card {
        background-color: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: none;
        margin-bottom: 30px;
    }

    .checkout-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #eeeeee;
        padding: 20px 25px;
    }

    .checkout-body {
        padding: 25px;
    }

    .payment-method-box {
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .payment-method-box:hover {
        border-color: #e63946;
        background-color: rgba(230, 57, 70, 0.02);
    }

    .payment-method-box.selected {
        border-color: #e63946;
        background-color: rgba(230, 57, 70, 0.04);
    }

    .qr-container {
        display: none;
        text-align: center;
        background-color: #f8f9fa;
        border-radius: 12px;
        padding: 25px;
        margin-top: 15px;
        border: 1px dashed #dee2e6;
    }

    .btn-checkout-confirm {
        background-color: #e63946;
        border-color: #e63946;
        color: #ffffff;
        padding: 12px 35px;
        font-weight: 600;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(230, 57, 70, 0.2);
        transition: all 0.2s;
    }

    .btn-checkout-confirm:hover {
        background-color: #d62828;
        border-color: #d62828;
        transform: translateY(-2px);
    }

    .btn-checkout-back {
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        color: #6c757d;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-checkout-back:hover {
        background-color: #f8f9fa;
        color: #333333;
    }
</style>

<div class="container my-5">
    <!-- Progress Stepper -->
    <div class="checkout-stepper">
        <div class="step-item completed">
            <div class="step-circle">
                <i class="bi bi-cart3"></i>
            </div>
            <div class="step-title">Giỏ hàng</div>
        </div>
        <div class="step-item completed">
            <div class="step-circle">
                <i class="bi bi-person-bounding-box"></i>
            </div>
            <div class="step-title">Thông tin</div>
        </div>
        <div class="step-item active">
            <div class="step-circle">
                <i class="bi bi-credit-card-2-front"></i>
            </div>
            <div class="step-title">Thanh toán</div>
        </div>
        <div class="step-item">
            <div class="step-circle">
                <i class="bi bi-shield-check"></i>
            </div>
            <div class="step-title">Hoàn tất</div>
        </div>
    </div>

    <?php 
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }
    ?>

    <div class="row">
        <!-- Cột trái: Phương thức thanh toán -->
        <div class="col-lg-7">
            <form method="POST" action="/webbanhang/Product/processCheckout" id="paymentForm">
                <div class="card checkout-card">
                    <div class="checkout-header">
                        <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-credit-card me-2 text-danger"></i> Chọn phương thức thanh toán</h4>
                    </div>
                    <div class="checkout-body">
                        <!-- COD Option -->
                        <div class="payment-method-box selected" onclick="selectPaymentMethod('COD')">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <input class="form-check-input text-danger" type="radio" name="payment_method" id="methodCOD" value="COD" checked style="transform: scale(1.2)">
                                    <div>
                                        <h5 class="mb-1 fw-bold text-dark">Thanh toán khi nhận hàng (COD)</h5>
                                        <p class="mb-0 text-muted fs-7">Quý khách thanh toán bằng tiền mặt trực tiếp cho nhân viên giao hàng.</p>
                                    </div>
                                </div>
                                <i class="bi bi-cash-stack text-success fs-2"></i>
                            </div>
                        </div>

                        <!-- Bank Transfer Option -->
                        <div class="payment-method-box" onclick="selectPaymentMethod('BANK')">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <input class="form-check-input text-danger" type="radio" name="payment_method" id="methodBANK" value="BANK" style="transform: scale(1.2)">
                                    <div>
                                        <h5 class="mb-1 fw-bold text-dark">Chuyển khoản Ngân hàng (VietQR)</h5>
                                        <p class="mb-0 text-muted fs-7">Quét mã QR chuyển khoản siêu nhanh qua bất kỳ ứng dụng ngân hàng nào.</p>
                                    </div>
                                </div>
                                <i class="bi bi-qr-code-scan text-danger fs-2"></i>
                            </div>
                        </div>

                        <!-- QR Code Container (VietQR Dynamic) -->
                        <div class="qr-container" id="qrContainer">
                            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-bank me-2 text-danger"></i> THÔNG TIN CHUYỂN KHOẢN</h6>
                            <div class="row align-items-center text-start">
                                <div class="col-md-7 mb-3 mb-md-0">
                                    <table class="table table-borderless fs-7 mb-0">
                                        <tr>
                                            <td class="text-muted py-1" style="width: 130px;">Ngân hàng:</td>
                                            <td class="fw-bold text-dark py-1">Techcombank</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted py-1">Số tài khoản:</td>
                                            <td class="fw-bold text-danger fs-6 py-1">19036668888999</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted py-1">Chủ tài khoản:</td>
                                            <td class="fw-bold text-dark py-1">MINH TRIEU PC</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted py-1">Số tiền:</td>
                                            <td class="fw-bold text-dark py-1 text-danger fs-6"><?php echo number_format($totalAmount, 0, ',', '.'); ?> VNĐ</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted py-1">Nội dung CK:</td>
                                            <td class="fw-bold text-dark py-1 bg-warning-subtle px-2 rounded"><?php echo htmlspecialchars(strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $checkoutInfo['name']))) . ' ' . htmlspecialchars($checkoutInfo['phone']); ?></td>
                                        </tr>
                                    </table>
                                    <div class="alert alert-info py-2 px-3 mt-3 fs-7 border-0 rounded-3">
                                        <i class="bi bi-info-circle me-1"></i> Sau khi chuyển khoản, vui lòng giữ lại hóa đơn và bấm nút "Xác nhận đặt hàng" phía dưới.
                                    </div>
                                </div>
                                <div class="col-md-5 text-center">
                                    <!-- VietQR Generator API URL -->
                                    <?php 
                                        $infoText = urlencode('MINHTRIEU PC ORDER ' . preg_replace('/[^a-zA-Z0-9]/', '', $checkoutInfo['name']) . ' ' . $checkoutInfo['phone']);
                                        $qrUrl = "https://img.vietqr.io/image/techcombank-19036668888999-compact2.png?amount={$totalAmount}&addInfo={$infoText}&accountName=MINH%20TRIEU%20PC";
                                    ?>
                                    <img src="<?php echo $qrUrl; ?>" alt="VietQR Transfer Code" class="img-fluid border rounded-3 p-2 shadow-sm" style="max-height: 220px; background: white;">
                                    <div class="mt-2 text-muted fs-8"><i class="bi bi-camera me-1"></i> Mở app ngân hàng để quét</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="/webbanhang/Product/checkout" class="btn btn-checkout-back">
                        <i class="bi/chevron-left me-2"></i> Quay lại
                    </a>
                    <button type="submit" class="btn btn-checkout-confirm">
                        Xác nhận đặt hàng <i class="bi bi-check2-circle ms-2"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Cột phải: Tóm tắt đơn hàng & Thông tin nhận hàng -->
        <div class="col-lg-5">
            <!-- Tóm tắt sản phẩm -->
            <div class="card checkout-card shadow-sm">
                <div class="checkout-header">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-cart-check me-2 text-danger"></i> Chi tiết đơn hàng</h5>
                </div>
                <div class="checkout-body p-0">
                    <div class="list-group list-group-flush">
                        <?php foreach ($cart as $product_id => $item): ?>
                            <?php 
                                $imgPath = '';
                                if (!empty($item['image'])) {
                                    $imgPath = (strpos($item['image'], 'uploads/') === 0) ? '/webbanhang/' . $item['image'] : '/webbanhang/uploads/' . $item['image'];
                                } else {
                                    $imgPath = 'https://placehold.co/80x80/f8f9fa/a3a3a3?text=No+Image';
                                }
                            ?>
                            <div class="list-group-item py-3 px-4 d-flex align-items-center gap-3">
                                <img src="<?php echo htmlspecialchars($imgPath); ?>" class="rounded border p-1" style="width: 50px; height: 50px; object-fit: contain; background: white;">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold text-dark fs-7 text-truncate" style="max-width: 200px;"><?php echo htmlspecialchars($item['name']); ?></h6>
                                    <span class="text-muted fs-8">SL: <?php echo htmlspecialchars($item['quantity']); ?> x <?php echo number_format($item['price'], 0, ',', '.'); ?>đ</span>
                                </div>
                                <span class="fw-bold text-dark fs-7 text-end"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>đ</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="p-4 bg-light rounded-bottom-4">
                        <div class="d-flex justify-content-between align-items-center mb-2 fs-7 text-muted">
                            <span>Tạm tính:</span>
                            <span><?php echo number_format($totalAmount, 0, ',', '.'); ?>đ</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 fs-7 text-muted">
                            <span>Phí vận chuyển:</span>
                            <span class="text-success fw-semibold">Miễn phí (Freeship)</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark fs-6">TỔNG THANH TOÁN:</span>
                            <span class="fw-extrabold text-danger fs-5"><?php echo number_format($totalAmount, 0, ',', '.'); ?>đ</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tóm tắt thông tin người nhận -->
            <div class="card checkout-card shadow-sm mt-3">
                <div class="checkout-header">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-geo-alt me-2 text-danger"></i> Thông tin giao hàng</h5>
                </div>
                <div class="checkout-body">
                    <div class="mb-2">
                        <span class="text-muted fs-7 d-block">Họ tên người nhận:</span>
                        <span class="fw-bold text-dark fs-6"><?php echo htmlspecialchars($checkoutInfo['name']); ?></span>
                    </div>
                    <div class="mb-2">
                        <span class="text-muted fs-7 d-block">Số điện thoại:</span>
                        <span class="fw-bold text-dark fs-6"><?php echo htmlspecialchars($checkoutInfo['phone']); ?></span>
                    </div>
                    <div class="mb-0">
                        <span class="text-muted fs-7 d-block">Địa chỉ nhận hàng:</span>
                        <span class="fw-bold text-dark fs-6"><?php echo htmlspecialchars($checkoutInfo['address']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectPaymentMethod(method) {
    const radioCOD = document.getElementById('methodCOD');
    const radioBANK = document.getElementById('methodBANK');
    const qrContainer = document.getElementById('qrContainer');
    const boxes = document.querySelectorAll('.payment-method-box');

    // Reset styles
    boxes.forEach(box => box.classList.remove('selected'));

    if (method === 'COD') {
        radioCOD.checked = true;
        qrContainer.style.display = 'none';
        boxes[0].classList.add('selected');
    } else if (method === 'BANK') {
        radioBANK.checked = true;
        qrContainer.style.display = 'block';
        boxes[1].classList.add('selected');
    }
}
</script>

<?php include 'app/views/shares/footer.php'; ?>
