<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Khởi Tạo Sản Phẩm | Minh Triều Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-body: #f8f9fa; /* Màu nền xám thật nhạt (trắng sữa) */
            --card-bg: #ffffff; /* Thẻ màu trắng tinh */
            --primary-red: #e63946; /* Đỏ chủ đạo hiện đại */
            --primary-red-hover: #d62828; /* Đỏ đậm khi hover */
            --text-dark: #333333; /* Chữ màu xám đen đậm */
            --text-muted: #6c757d; /* Chữ xám nhạt */
            --border-color: #dee2e6; /* Viền xám sáng */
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
            max-width: 700px; /* Mở rộng form một chút cho thoáng */
            margin: 60px auto;
            padding: 0 15px;
        }

        .modern-card {
            background-color: var(--card-bg);
            border: none;
            border-radius: 16px; /* Bo góc mềm mại */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); /* Đổ bóng nhẹ nhàng */
            overflow: hidden;
        }

        .modern-card-header {
            background-color: var(--primary-red); /* Header màu đỏ */
            padding: 25px 30px;
            text-align: center;
        }

        h4.card-title {
            font-size: 24px;
            color: #ffffff; /* Chữ trắng trên nền đỏ */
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
            background-color: #f8f9fa; /* Nền input xám rất nhạt */
            border: 1px solid var(--border-color);
            color: var(--text-dark);
            padding: 14px 18px;
            font-size: 15px;
            border-radius: 8px; /* Bo góc input */
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        /* Hiệu ứng khi click vào ô nhập liệu */
        .modern-input:focus {
            outline: none;
            border-color: var(--primary-red);
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.1); 
        }

        /* Định dạng lại hàng chứa 2 nút bấm */
        .action-row {
            display: flex;
            justify-content: flex-end; /* Đẩy các nút sang bên phải */
            gap: 15px; /* Khoảng cách giữa 2 nút */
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
            border-radius: 8px; /* Bo tròn nút bấm */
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
            transform: translateY(-2px); /* Hiệu ứng nảy nhẹ khi hover */
            box-shadow: 0 6px 15px rgba(230, 57, 70, 0.4);
        }

        .btn-save:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
    </style>
</head>

<body>
    <?php include 'app/views/shares/header.php'; ?>

    <div class="modern-container">
        <div class="modern-card">
            <div class="modern-card-header">
                <h4 class="card-title">Thêm Sản Phẩm Mới</h4>
            </div>
            
            <div class="modern-card-body">
                <div class="alert-error" id="error-alert">
                    <ul id="error-list" style="margin: 0; padding-left: 20px;"></ul>
                </div>
                <div class="alert-success" id="success-alert"></div>

                <form id="addProductForm">
                    <div class="form-group">
                        <label for="name" class="modern-label">Tên sản phẩm <span style="color: var(--primary-red);">*</span></label>
                        <input type="text" class="modern-input" id="name" name="name" placeholder="Ví dụ: Giày thể thao nam cao cấp" required>
                    </div>

                    <div class="form-group">
                        <label for="description" class="modern-label">Mô tả chi tiết</label>
                        <textarea class="modern-input" id="description" name="description" rows="4" placeholder="Nhập thông tin mô tả chi tiết về sản phẩm..."></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="price" class="modern-label">Đơn giá (VNĐ) <span style="color: var(--primary-red);">*</span></label>
                            <input type="number" class="modern-input" id="price" name="price" placeholder="0" step="0.01" required>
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
                        <button type="submit" class="btn-modern btn-save" id="btn-submit">Lưu Sản Phẩm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include 'app/views/shares/footer.php'; ?>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        $(document).ready(function() {
            // Gọi API GET /webbanhang/api/category để load danh sách danh mục vào <select>
            loadCategories();

            // Bắt sự kiện submit form
            $('#addProductForm').on('submit', function(e) {
                e.preventDefault(); // Ngăn submit form truyền thống
                addProduct();
            });
        });

        // Load danh mục từ API
        function loadCategories() {
            $.ajax({
                url: '/webbanhang/api/category',
                type: 'GET',
                dataType: 'json',
                success: function(categories) {
                    var select = $('#category_id');
                    select.empty();
                    select.append('<option value="" disabled selected>-- Chọn danh mục --</option>');
                    
                    $.each(categories, function(index, cat) {
                        select.append('<option value="' + cat.id + '">' + $('<div>').text(cat.name).html() + '</option>');
                    });
                },
                error: function() {
                    $('#category_id').html('<option value="" disabled selected>-- Lỗi tải danh mục --</option>');
                }
            });
        }

        // Gọi API POST /webbanhang/api/product để thêm sản phẩm mới
        function addProduct() {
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
                url: '/webbanhang/api/product',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(data),
                dataType: 'json',
                success: function(response) {
                    $('#success-alert').text('✓ ' + (response.message || 'Thêm sản phẩm thành công!')).show();
                    $('#addProductForm')[0].reset();
                    loadCategories(); // Reload dropdown

                    // Chuyển về trang danh sách sau 1.5 giây
                    setTimeout(function() {
                        window.location.href = '/webbanhang/Product/index';
                    }, 1500);
                },
                error: function(xhr) {
                    var errors = ['Thêm sản phẩm thất bại.'];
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
                    $('#btn-submit').prop('disabled', false).text('Lưu Sản Phẩm');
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