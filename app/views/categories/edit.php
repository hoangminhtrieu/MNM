<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Cập Nhật Sản Phẩm | Minh Triều PC</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-body: #f8f9fa;
            --card-bg: #ffffff;
            --primary-red: #e63946;
            --primary-red-hover: #d62828;
            --text-dark: #333333;
            --text-muted: #6c757d;
            --border-color: #dee2e6;
            --font-modern: 'Roboto', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-dark);
            font-family: var(--font-modern);
            margin: 0;
            padding: 0;
        }

        .modern-container {
            max-width: 700px;
            margin: 60px auto;
            padding: 0 15px;
        }

        .modern-card {
            background-color: var(--card-bg);
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .modern-card-header {
            background-color: var(--primary-red);
            padding: 25px 30px;
            text-align: center;
        }

        h4.card-title {
            font-size: 24px;
            color: #ffffff;
            margin: 0;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .modern-card-body {
            padding: 40px 35px;
        }

        .alert-error {
            background-color: rgba(230, 57, 70, 0.1);
            border-left: 4px solid var(--primary-red);
            color: var(--primary-red);
            padding: 15px 20px;
            margin-bottom: 30px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .modern-label {
            display: block;
            font-size: 15px;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .modern-input {
            width: 100%;
            font-family: var(--font-modern);
            background-color: #f8f9fa;
            border: 1px solid var(--border-color);
            color: var(--text-dark);
            padding: 14px 18px;
            font-size: 15px;
            border-radius: 8px;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .modern-input:focus {
            outline: none;
            border-color: var(--primary-red);
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.1); 
        }

        input[type="file"].modern-input {
            padding: 10px 18px;
            cursor: pointer;
            background-color: #ffffff;
        }

        .action-row {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 40px;
            padding-top: 25px;
            border-top: 1px dashed var(--border-color);
        }

        .btn-modern {
            font-family: var(--font-modern);
            padding: 12px 28px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }

        .btn-back {
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            color: var(--text-muted);
        }

        .btn-back:hover {
            background-color: #f8f9fa;
            border-color: var(--text-muted);
            color: var(--text-dark);
        }

        .btn-save {
            background-color: var(--primary-red);
            border: 1px solid var(--primary-red);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(230, 57, 70, 0.3);
        }

        .btn-save:hover {
            background-color: var(--primary-red-hover);
            border-color: var(--primary-red-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(230, 57, 70, 0.4);
        }
        
        .current-image-box {
            margin-top: 15px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px dashed var(--border-color);
            border-radius: 8px;
            display: inline-block;
        }
    </style>
</head>

<body>
    <?php include 'app/views/shares/header.php'; ?>

    <div class="modern-container">
        <div class="modern-card">
            <div class="modern-card-header">
                <h4 class="card-title">Cập Nhật Thông Tin</h4>
            </div>

            <div class="modern-card-body">

                <?php
                // Logic lấy dữ liệu cũ giữ nguyên
                $p_id = '';
                $p_name = '';
                $p_desc = '';
                $p_price = '';
                $p_category_id = ''; 
                $p_image = ''; 

                if (isset($product)) {
                    if (is_array($product)) {
                        $p_id = $product['id'] ?? $product['ID'] ?? '';
                        $p_name = $product['name'] ?? $product['Name'] ?? '';
                        $p_desc = $product['description'] ?? $product['Description'] ?? '';
                        $p_price = $product['price'] ?? $product['Price'] ?? '';
                        $p_category_id = $product['category_id'] ?? '';
                        $p_image = $product['image'] ?? $product['image_url'] ?? '';
                    } elseif (is_object($product)) {
                        $p_id = method_exists($product, 'getID') ? $product->getID() : ($product->id ?? '');
                        $p_name = method_exists($product, 'getName') ? $product->getName() : ($product->name ?? '');
                        $p_desc = method_exists($product, 'getDescription') ? $product->getDescription() : ($product->description ?? '');
                        $p_price = method_exists($product, 'getPrice') ? $product->getPrice() : ($product->price ?? '');
                        $p_category_id = $product->category_id ?? '';
                        $p_image = $product->image ?? $product->image_url ?? '';
                    }
                }
                ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert-error">
                        <ul style="margin: 0; padding-left: 20px;">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/webbanhang/Product/update" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($p_id); ?>">

                    <div class="form-group">
                        <label for="name" class="modern-label">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" class="modern-input" id="name" name="name"
                            value="<?php echo htmlspecialchars($p_name, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description" class="modern-label">Mô tả chi tiết</label>
                        <textarea class="modern-input" id="description" name="description" rows="4" required><?php echo htmlspecialchars($p_desc, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="price" class="modern-label">Đơn giá (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" class="modern-input" id="price" name="price" step="0.01"
                                value="<?php echo htmlspecialchars($p_price, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="category_id" class="modern-label">Danh mục <span class="text-danger">*</span></label>
                            <select class="modern-input" id="category_id" name="category_id" required>
                                <option value="" disabled>-- Chọn danh mục --</option>
                                <?php
                                if (!empty($categories)):
                                    foreach ($categories as $cat):
                                        $c_id = is_array($cat) ? $cat['id'] : $cat->id;
                                        $c_name = is_array($cat) ? $cat['name'] : $cat->name;
                                        $selected = ($c_id == $p_category_id) ? 'selected' : '';
                                ?>
                                        <option value="<?php echo htmlspecialchars($c_id); ?>" <?php echo $selected; ?>>
                                            <?php echo htmlspecialchars($c_name, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                <?php
                                    endforeach;
                                endif;
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 25px;">
                        <label for="image" class="modern-label">Cập nhật hình ảnh (Tùy chọn)</label>
                        <input type="file" id="image" name="image" class="modern-input" accept="image/*">
                        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($p_image); ?>">

                        <?php if ($p_image): ?>
                            <div class="current-image-box">
                                <p style="font-size: 13px; font-weight: 600; color: var(--text-muted); margin-top: 0; margin-bottom: 8px;">Ảnh hiện hành:</p>
                                <img src="/webbanhang/<?php echo htmlspecialchars($p_image); ?>" alt="Ảnh sản phẩm" style="max-height: 120px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="action-row">
                        <a href="/webbanhang/Product/index" class="btn-modern btn-back">Hủy Bỏ</a>
                        <button type="submit" class="btn-modern btn-save">Lưu Thay Đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include 'app/views/shares/footer.php'; ?>
</body>

</html>