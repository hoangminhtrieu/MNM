<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chi Tiết Sản Phẩm | Minh Triều PC</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --bg-body: #f1f4f7;
            --card-bg: #ffffff;
            --primary-red: #e63946;
            --primary-red-hover: #d62828;
            --text-dark: #333333;
            --text-muted: #666666;
            --border-color: #eeeeee;
            --font-modern: 'Roboto', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-dark);
            font-family: var(--font-modern);
            margin: 0;
            padding: 0;
        }

        .breadcrumb {
            max-width: 1100px;
            margin: 20px auto 10px;
            padding: 0 15px;
            font-size: 14px;
            color: var(--text-muted);
        }

        .breadcrumb a {
            color: #2f80ed;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .modern-container {
            max-width: 1100px;
            margin: 0 auto 60px;
            padding: 0 15px;
        }

        .modern-card {
            background-color: var(--card-bg);
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-wrap: wrap;
            overflow: hidden;
        }

        /* Phần hình ảnh (Trái) */
        .product-image-section {
            flex: 1;
            min-width: 300px;
            padding: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-right: 1px solid var(--border-color);
            background: #fff;
        }

        .product-image-section img {
            max-width: 100%;
            max-height: 450px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .product-image-section:hover img {
            transform: scale(1.05);
        }

        /* Phần thông tin (Phải) */
        .product-info-section {
            flex: 1;
            min-width: 350px;
            padding: 40px;
        }

        .product-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 15px 0;
            line-height: 1.4;
        }

        .product-price-wrap {
            display: flex;
            align-items: baseline;
            gap: 15px;
            margin-bottom: 20px;
        }

        .product-price {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary-red);
        }

        /* Hộp quà tặng khuyến mãi */
        .promo-box {
            border: 1px solid #ffd0d3;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .promo-header {
            background-color: #fff1f2;
            color: #d62828;
            padding: 10px 15px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid #ffd0d3;
        }

        .promo-content {
            padding: 15px;
            background: #fff;
        }

        .promo-item {
            font-size: 14px;
            color: var(--text-dark);
            margin-bottom: 8px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .promo-item i {
            color: #28a745;
            margin-top: 2px;
        }

        .promo-item:last-child {
            margin-bottom: 0;
        }

        /* Nút Mua Hàng */
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .btn-add-cart {
            flex: 2;
            background-color: var(--primary-red);
            color: #ffffff;
            padding: 15px 20px;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            line-height: 1.2;
        }

        .btn-add-cart span {
            font-size: 12px;
            font-weight: 400;
            text-transform: none;
            margin-top: 3px;
        }

        .btn-add-cart:hover {
            background-color: var(--primary-red-hover);
            color: #fff;
        }

        .btn-back {
            flex: 1;
            background-color: #ffffff;
            color: #2f80ed;
            border: 1px solid #2f80ed;
            padding: 15px;
            border-radius: 4px;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background-color: #f0f7ff;
        }

        /* Bảng thông số (Mô tả) */
        .specs-table-title {
            background-color: #e63946;
            color: #fff;
            padding: 10px 15px;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            border-radius: 4px 4px 0 0;
            margin: 0;
        }

        .specs-content {
            border: 1px solid var(--border-color);
            border-top: none;
            padding: 20px;
            font-size: 14px;
            line-height: 1.8;
            color: var(--text-dark);
            border-radius: 0 0 4px 4px;
            background: #fffafb;
        }
    </style>
</head>

<body>
    <?php include 'app/views/shares/header.php'; ?>

    <?php
    // Trích xuất dữ liệu
    $p_id = '';
    $p_name = 'Đang cập nhật tên...';
    $p_desc = 'Chưa có mô tả cho sản phẩm này.';
    $p_price = 0;
    $p_image = '';
    $p_category = 'Phụ kiện PC';

    if (isset($product)) {
        if (is_array($product)) {
            $p_id = $product['id'] ?? '';
            $p_name = $product['name'] ?? $p_name;
            $p_desc = $product['description'] ?? $p_desc;
            $p_price = $product['price'] ?? 0;
            $p_image = $product['image'] ?? '';
            $p_category = $product['category_name'] ?? $p_category;
        } elseif (is_object($product)) {
            $p_id = method_exists($product, 'getId') ? $product->getId() : ($product->id ?? '');
            $p_name = method_exists($product, 'getName') ? $product->getName() : ($product->name ?? $p_name);
            $p_desc = method_exists($product, 'getDescription') ? $product->getDescription() : ($product->description ?? $p_desc);
            $p_price = method_exists($product, 'getPrice') ? $product->getPrice() : ($product->price ?? 0);
            $p_image = $product->image ?? '';
            $p_category = $product->category_name ?? $p_category;
        }
    }
    
    // ĐÃ FIX: XỬ LÝ ĐƯỜNG DẪN ẢNH THÔNG MINH BẰNG PLACEHOLDER ONLINE
    if (!empty($p_image)) {
        if (strpos($p_image, 'uploads/') === 0) {
            $imagePath = '/webbanhang/' . $p_image;
        } else {
            $imagePath = '/webbanhang/uploads/' . $p_image;
        }
    } else {
        // Dùng ảnh dự phòng online nếu Database không có ảnh (Tránh lỗi mất ảnh default.jpg cục bộ)
        $imagePath = 'https://placehold.co/500x500/f8f9fa/a3a3a3?text=Chua+Co+Anh';
    }
    ?>

    <div class="breadcrumb">
        <a href="/webbanhang/Product">Trang chủ</a> / <?php echo htmlspecialchars($p_category, ENT_QUOTES, 'UTF-8'); ?> / 
        <span style="color: var(--text-dark);"><?php echo htmlspecialchars($p_name, ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <div class="modern-container">
        <div class="modern-card">
            
            <div class="product-image-section">
                <img src="<?php echo (strpos($imagePath, 'http') === 0) ? $imagePath : htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8'); ?>" 
                     alt="<?php echo htmlspecialchars($p_name, ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            
            <div class="product-info-section">
                <h1 class="product-title">
                    <?php echo htmlspecialchars($p_name, ENT_QUOTES, 'UTF-8'); ?>
                </h1>
                
                <div class="product-price-wrap">
                    <div class="product-price"><?php echo number_format($p_price, 0, ',', '.'); ?>đ</div>
                </div>
                
                <div class="promo-box">
                    <div class="promo-header">
                        <i class="bi bi-gift-fill"></i> Quà tặng khuyến mãi
                    </div>
                    <div class="promo-content">
                        <div class="promo-item">
                            <i class="bi bi-check-circle-fill"></i> Tặng ngay Voucher giảm giá 10% cho lần mua tiếp theo.
                        </div>
                        <div class="promo-item">
                            <i class="bi bi-check-circle-fill"></i> Miễn phí giao hàng & Lắp đặt tận nơi toàn quốc.
                        </div>
                    </div>
                </div>

                <div class="action-buttons">
                    <a href="/webbanhang/Product/addToCart/<?php echo $p_id; ?>" class="btn-add-cart btn-cart">
                        <div>THÊM VÀO GIỎ HÀNG</div>
                        <span>(Giao tận nơi hoặc nhận tại cửa hàng)</span>
                    </a>
                    
                    <a href="/webbanhang/Product" class="btn-back">
                        Xem thêm SP
                    </a>
                </div>

                <div class="specs-box">
                    <h3 class="specs-table-title">Điểm nổi bật / Thông số kỹ thuật</h3>
                    <div class="specs-content">
                        <?php echo nl2br(htmlspecialchars($p_desc, ENT_QUOTES, 'UTF-8')); ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php include 'app/views/shares/footer.php'; ?>
</body>
</html> 