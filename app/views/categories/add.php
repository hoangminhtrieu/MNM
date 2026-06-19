<?php include 'app/views/shares/header.php'; ?>

<style>
    .category-wrapper {
        max-width: 550px;
        margin: 40px auto 80px;
        padding: 0 15px;
    }

    .category-card {
        background-color: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .category-card-header {
        background: linear-gradient(135deg, #e63946, #d62828);
        padding: 25px 30px;
        text-align: center;
    }

    .category-card-header h2 {
        font-size: 22px;
        color: #ffffff;
        margin: 0;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .category-card-body {
        padding: 40px 35px;
    }

    .alert-error {
        background-color: rgba(230, 57, 70, 0.08);
        border-left: 4px solid #e63946;
        color: #d62828;
        padding: 15px 20px;
        margin-bottom: 25px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
    }

    .alert-error ul {
        margin: 0;
        padding-left: 20px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: #495057;
        font-size: 14px;
    }

    .form-label .required {
        color: #e63946;
    }

    .form-control {
        width: 100%;
        padding: 14px 18px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        font-size: 15px;
        font-family: 'Roboto', sans-serif;
        box-sizing: border-box;
        transition: all 0.3s ease;
        background-color: #f8f9fa;
    }

    .form-control:focus {
        outline: none;
        border-color: #e63946;
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.1);
    }

    .form-control::placeholder {
        color: #adb5bd;
    }

    .btn-group-actions {
        display: flex;
        gap: 15px;
        margin-top: 35px;
        padding-top: 25px;
        border-top: 1px dashed #dee2e6;
    }

    .btn-action {
        flex: 1;
        padding: 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        font-family: 'Roboto', sans-serif;
        display: inline-block;
    }

    .btn-cancel {
        background-color: #f8f9fa;
        color: #6c757d;
        border: 1px solid #dee2e6;
    }

    .btn-cancel:hover {
        background-color: #e2e6ea;
        color: #333;
    }

    .btn-submit {
        background: linear-gradient(135deg, #e63946, #d62828);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(230, 57, 70, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(230, 57, 70, 0.4);
    }

    /* Icon trang trí */
    .category-icon {
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 26px;
        color: #fff;
    }
</style>

<div class="category-wrapper">
    <div class="category-card">
        <div class="category-card-header">
            <div class="category-icon">
                <i class="bi bi-folder-plus"></i>
            </div>
            <h2>Thêm Danh Mục Mới</h2>
        </div>
        
        <div class="category-card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="/webbanhang/Category/save">
                <div class="form-group">
                    <label for="name" class="form-label">Tên danh mục <span class="required">*</span></label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Ví dụ: Laptop, PC Lắp ráp, Bàn phím..." required>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Mô tả chi tiết (Tùy chọn)</label>
                    <textarea id="description" name="description" class="form-control" rows="5" placeholder="Nhập ghi chú hoặc mô tả ngắn gọn về danh mục này..."></textarea>
                </div>

                <div class="btn-group-actions">
                    <a href="/webbanhang/Category/list" class="btn-action btn-cancel">
                        <i class="bi bi-arrow-left"></i> Quay lại
                    </a>
                    <button type="submit" class="btn-action btn-submit">
                        <i class="bi bi-check-lg"></i> Lưu Danh Mục
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>