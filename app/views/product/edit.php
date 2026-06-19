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
            display: none;
        }

        .alert-success {
            background-color: rgba(40, 167, 69, 0.1);
            border-left: 4px solid #28a745;
            color: #28a745;
            padding: 15px 20px;
            margin-bottom: 30px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            display: none;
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

        .btn-save:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        /* Loading state */
        .loading-form {
            text-align: center;
            padding: 60px 0;
            color: var(--text-muted);
        }

        .loading-form .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary-red);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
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
                <!-- Loading state -->
                <div class="loading-form" id="loading-form">
                    <div class="spinner"></div>
                    <p>Đang tải thông tin sản phẩm...</p>
                </div>

                <!-- Form (hidden until data loaded) -->
                <div id="edit-form-wrapper" style="display: none;">
                    <div class="alert-error" id="error-alert">
                        <ul id="error-list" style="margin: 0; padding-left: 20px;"></ul>
                    </div>
                    <div class="alert-success" id="success-alert"></div>

                    <form id="editProductForm">
                        <input type="hidden" id="product-id" name="id" value="">

                        <div class="form-group">
                            <label for="name" class="modern-label">Tên sản phẩm <span style="color: var(--primary-red);">*</span></label>
                            <input type="text" class="modern-input" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="description" class="modern-label">Mô tả chi tiết</label>
                            <textarea class="modern-input" id="description" name="description" rows="4" required></textarea>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="price" class="modern-label">Đơn giá (VNĐ) <span style="color: var(--primary-red);">*</span></label>
                                <input type="number" class="modern-input" id="price" name="price" step="0.01" required>
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="category_id" class="modern-label">Danh mục <span style="color: var(--primary-red);">*</span></label>
                                <select class="modern-input" id="category_id" name="category_id" required>
                                    <option value="" disabled selected>-- Đang tải danh mục... --</option>
                                </select>
                            </div>
                        </div>

                        <div class="action-row">
                            <a href="/webbanhang/Product/index" class="btn-modern btn-back">Hủy Bỏ</a>
                            <button type="submit" class="btn-modern btn-save" id="btn-submit">Lưu Thay Đổi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'app/views/shares/footer.php'; ?>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // Lấy ID sản phẩm từ URL (dạng /webbanhang/Product/edit/{id})
        var pathParts = window.location.pathname.split('/');
        var productId = pathParts[pathParts.length - 1];

        $(document).ready(function() {
            // Load danh mục và thông tin sản phẩm
            loadCategoriesAndProduct();

            // Bắt sự kiện submit form
            $('#editProductForm').on('submit', function(e) {
                e.preventDefault();
                updateProduct();
            });
        });

        // Load danh mục trước, sau đó load sản phẩm để set selected option
        function loadCategoriesAndProduct() {
            // Gọi API GET /webbanhang/api/category
            $.ajax({
                url: '/webbanhang/api/category',
                type: 'GET',
                dataType: 'json',
                success: function(categories) {
                    var select = $('#category_id');
                    select.empty();
                    select.append('<option value="" disabled>-- Chọn danh mục --</option>');
                    
                    $.each(categories, function(index, cat) {
                        select.append('<option value="' + cat.id + '">' + $('<div>').text(cat.name).html() + '</option>');
                    });

                    // Sau khi load danh mục xong, load sản phẩm
                    loadProduct();
                },
                error: function() {
                    $('#category_id').html('<option value="" disabled selected>-- Lỗi tải danh mục --</option>');
                    loadProduct();
                }
            });
        }

        // Gọi API GET /webbanhang/api/product/{id} để đổ dữ liệu cũ vào form
        function loadProduct() {
            $.ajax({
                url: '/webbanhang/api/product/' + productId,
                type: 'GET',
                dataType: 'json',
                success: function(product) {
                    $('#product-id').val(product.id);
                    $('#name').val(product.name);
                    $('#description').val(product.description);
                    $('#price').val(product.price);
                    $('#category_id').val(product.category_id);

                    // Ẩn loading, hiện form
                    $('#loading-form').hide();
                    $('#edit-form-wrapper').show();
                },
                error: function(xhr) {
                    $('#loading-form').html(
                        '<p style="color: #e63946; font-weight: 600;">Không tìm thấy sản phẩm hoặc có lỗi xảy ra.</p>' +
                        '<a href="/webbanhang/Product/index" class="btn-modern btn-back" style="display: inline-block; margin-top: 15px;">Quay lại</a>'
                    );
                }
            });
        }

        // Gọi API PUT /webbanhang/api/product/{id} để cập nhật sản phẩm
        function updateProduct() {
            // Ẩn thông báo cũ
            $('#error-alert').hide();
            $('#success-alert').hide();

            var data = {
                name: $('#name').val().trim(),
                description: $('#description').val().trim(),
                price: parseFloat($('#price').val()),
                category_id: $('#category_id').val()
            };

            // Kiểm tra client-side
            if (!data.name || !data.price || !data.category_id) {
                showError(['Vui lòng điền đầy đủ các trường bắt buộc.']);
                return;
            }

            $('#btn-submit').prop('disabled', true).text('Đang lưu...');

            $.ajax({
                url: '/webbanhang/api/product/' + productId,
                type: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify(data),
                dataType: 'json',
                success: function(response) {
                    $('#success-alert').text('✓ ' + (response.message || 'Cập nhật sản phẩm thành công!')).show();

                    // Chuyển về trang danh sách sau 1.5 giây
                    setTimeout(function() {
                        window.location.href = '/webbanhang/Product/index';
                    }, 1500);
                },
                error: function(xhr) {
                    var errors = ['Cập nhật sản phẩm thất bại.'];
                    try {
                        var resp = JSON.parse(xhr.responseText);
                        if (resp.errors) {
                            errors = [];
                            $.each(resp.errors, function(key, val) {
                                errors.push(val);
                            });
                        } else if (resp.message) {
                            errors = [resp.message];
                        }
                    } catch (e) {}
                    showError(errors);
                },
                complete: function() {
                    $('#btn-submit').prop('disabled', false).text('Lưu Thay Đổi');
                }
            });
        }

        // Hiển thị lỗi
        function showError(errors) {
            var list = $('#error-list');
            list.empty();
            $.each(errors, function(index, err) {
                list.append('<li>' + $('<span>').text(err).html() + '</li>');
            });
            $('#error-alert').show();
        }
    </script>
</body>

</html>