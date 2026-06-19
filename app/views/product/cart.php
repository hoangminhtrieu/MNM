<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ Hàng | Minh Triều PC</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #f1f4f7; margin: 0; padding: 0; }
        .cart-wrapper { max-width: 800px; margin: 30px auto 60px; padding: 0 15px; }
        .back-to-shop { display: inline-block; color: #2f80ed; text-decoration: none; font-size: 14px; margin-bottom: 15px; font-weight: 500; }
        .cart-box { background-color: #ffffff; border-radius: 4px; padding: 30px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        
        /* Thanh tiến trình */
        .checkout-steps { display: flex; justify-content: space-between; position: relative; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px dashed #e0e0e0; }
        .step { text-align: center; flex: 1; position: relative; z-index: 1; }
        .step::before { content: ''; position: absolute; top: 15px; left: -50%; width: 100%; height: 2px; background: #e0e0e0; z-index: -1; }
        .step:first-child::before { display: none; }
        .step-icon { width: 32px; height: 32px; border-radius: 50%; background: #fff; border: 2px solid #e0e0e0; line-height: 28px; margin: 0 auto 10px; color: #ccc; font-size: 14px; display: flex; align-items: center; justify-content: center; }
        .step.active .step-icon { border-color: #e63946; color: #e63946; }
        .step.active span { color: #e63946; font-weight: 500; }
        .step span { font-size: 13px; color: #999; }

        /* Danh sách sản phẩm */
        .cart-item { display: flex; align-items: center; padding: 20px 0; border-bottom: 1px solid #f0f0f0; gap: 15px; }
        .item-checkbox { width: 18px; height: 18px; cursor: pointer; }
        .item-image { width: 80px; height: 80px; object-fit: contain; }
        .item-info { flex: 1; }
        .item-name { font-size: 15px; font-weight: 500; color: #333; margin-bottom: 5px; }
        .btn-remove { color: #999; text-decoration: none; font-size: 13px; }
        .item-price-col { text-align: right; min-width: 120px; }
        .item-price { font-size: 16px; font-weight: 700; color: #e63946; }
        .qty-control { display: inline-flex; border: 1px solid #ddd; border-radius: 4px; overflow: hidden; margin-top: 5px; }
        .qty-btn { background: #f8f9fa; border: none; width: 30px; height: 30px; cursor: pointer; }
        .qty-input { width: 40px; border: none; border-left: 1px solid #ddd; border-right: 1px solid #ddd; text-align: center; }
        
        .total-row { display: flex; justify-content: space-between; align-items: center; margin-top: 25px; padding-top: 20px; border-top: 2px solid #f1f4f7; }
        .total-value { color: #e63946; font-size: 24px; font-weight: 700; }
        .btn-checkout-now { display: block; width: 100%; background-color: #e63946; color: #fff; text-align: center; padding: 15px 0; border-radius: 4px; font-weight: 700; text-decoration: none; border: none; cursor: pointer; }
    </style>
</head>

<body>
    <?php include 'app/views/shares/header.php'; ?>

    <div class="cart-wrapper">
        <a href="/webbanhang/Product" class="back-to-shop"><i class="bi bi-chevron-left"></i> Mua thêm sản phẩm khác</a>

        <div class="cart-box">
            <div class="checkout-steps">
                <div class="step active"><div class="step-icon"><i class="bi bi-bag-fill"></i></div><span>Giỏ hàng</span></div>
                <div class="step"><div class="step-icon"><i class="bi bi-person-lines-fill"></i></div><span>Thông tin</span></div>
                <div class="step"><div class="step-icon"><i class="bi bi-credit-card"></i></div><span>Thanh toán</span></div>
                <div class="step"><div class="step-icon"><i class="bi bi-shield-check"></i></div><span>Hoàn tất</span></div>
            </div>

            <?php if (!empty($cart)): ?>
                <form id="cart-form" method="POST" action="/webbanhang/Product/checkout">
                    <div class="cart-items-list">
                        <?php foreach ($cart as $id => $item): 
                            $imgName = !empty($item['image']) ? $item['image'] : '';
                            $imgPath = (!empty($imgName)) ? ((strpos($imgName, 'uploads/') === 0) ? '/webbanhang/' . $imgName : '/webbanhang/uploads/' . $imgName) : 'https://placehold.co/80x80/f8f9fa/a3a3a3?text=No+Img';
                        ?>
                            <div class="cart-item">
                                <input type="checkbox" name="selected_items[]" value="<?php echo $id; ?>" class="item-checkbox" checked onchange="calculateTotal()">
                                <img src="<?php echo htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8'); ?>" class="item-image">
                                <div class="item-info">
                                    <div class="item-name"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <a href="/webbanhang/Product/removeCart/<?php echo $id; ?>" class="btn-remove" onclick="return confirm('Xoá?');"><i class="bi bi-trash3"></i> Xoá</a>
                                </div>
                                <div class="item-price-col">
                                    <div class="item-price" data-price="<?php echo $item['price']; ?>">
                                        <?php echo number_format($item['price'], 0, ',', '.'); ?>đ
                                    </div>
                                    <div class="qty-control">
                                        <button class="qty-btn" type="button" onclick="updateQuantity('<?php echo $id; ?>', <?php echo $item['quantity']; ?>, -1)">-</button>
                                        <input type="text" class="qty-input" value="<?php echo $item['quantity']; ?>" readonly>
                                        <button class="qty-btn" type="button" onclick="updateQuantity('<?php echo $id; ?>', <?php echo $item['quantity']; ?>, 1)">+</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="total-row">
                        <span style="font-weight: 700; font-size: 18px;">Tổng tiền thanh toán:</span>
                        <span class="total-value" id="cart-total">0đ</span>
                    </div>

                    <button type="submit" class="btn-checkout-now">ĐẶT HÀNG NGAY</button>
                </form>
            <?php else: ?>
                <div style="text-align:center; padding: 40px;"><h3>Giỏ hàng trống</h3></div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function calculateTotal() {
            let total = 0;
            document.querySelectorAll('.cart-item').forEach(item => {
                let checkbox = item.querySelector('.item-checkbox');
                if (checkbox.checked) {
                    let price = parseFloat(item.querySelector('.item-price').getAttribute('data-price'));
                    let qty = parseInt(item.querySelector('.qty-input').value);
                    total += (price * qty);
                }
            });
            document.getElementById('cart-total').innerText = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
        }
        calculateTotal(); // Chạy khi load

        function updateQuantity(id, currentQty, change) {
            let newQty = currentQty + change;
            if (newQty < 1) {
                if(confirm('Xoá sản phẩm?')) window.location.href = '/webbanhang/Product/removeCart/' + id;
                return;
            }
            window.location.href = '/webbanhang/Product/updateCart/' + id + '?qty=' + newQty;
        }
    </script>
</body>
</html>