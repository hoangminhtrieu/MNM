<?php include 'app/views/shares/header.php'; ?>

<style>
    body {
        background-color: #f4f4f4;
        font-family: 'Inter', 'Roboto', sans-serif;
    }

    /* Subheader links */
    .subheader-bar {
        background-color: #ffffff;
        border-bottom: 1px solid #e5e5e5;
        padding: 8px 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .subheader-link {
        color: #555555;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: color 0.2s;
    }

    .subheader-link:hover {
        color: #e63946;
    }

    .subheader-link i {
        font-size: 16px;
        color: #e63946;
    }

    /* Main Showcase: Sidebar + Banner + Sub-banners */
    .showcase-wrapper {
        margin-top: 20px;
        margin-bottom: 25px;
    }

    /* Sidebar category menu */
    .category-sidebar {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        padding: 10px 0;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .sidebar-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 20px;
        color: #333333;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        border-left: 3px solid transparent;
    }

    .sidebar-item-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sidebar-item-left i {
        font-size: 16px;
        color: #666666;
        transition: color 0.2s;
    }

    .sidebar-item:hover {
        background-color: #fff2f3;
        color: #e63946;
        border-left-color: #e63946;
        padding-left: 24px;
    }

    .sidebar-item:hover .sidebar-item-left i {
        color: #e63946;
    }

    .sidebar-item .chevron-icon {
        font-size: 12px;
        color: #cccccc;
        transition: transform 0.2s;
    }

    .sidebar-item:hover .chevron-icon {
        color: #e63946;
        transform: translateX(3px);
    }

    /* Main banner */
    .banner-main-container {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        height: 360px;
    }

    .banner-main-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .banner-main-container:hover .banner-main-img {
        transform: scale(1.02);
    }

    /* Sub banners */
    .sub-banners-column {
        display: flex;
        flex-direction: column;
        gap: 15px;
        height: 360px;
    }

    .sub-banner-item {
        flex: 1;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        position: relative;
    }

    .sub-banner-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .sub-banner-item:hover .sub-banner-img {
        transform: scale(1.03);
    }

    /* Premium Product Section */
    .store-container {
        max-width: 1200px;
        margin: 0 auto 50px;
        padding: 0 15px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        background: #fff;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .section-title {
        font-size: 18px;
        font-weight: 800;
        color: #e63946;
        text-transform: uppercase;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title::before {
        content: '';
        display: inline-block;
        width: 4px;
        height: 18px;
        background-color: #e63946;
        border-radius: 2px;
    }

    .btn-add-category, .btn-add-product {
        font-size: 13px;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .btn-add-category {
        background-color: #ffffff;
        color: #333;
        border: 1px solid #cccccc;
    }

    .btn-add-category:hover {
        border-color: #e63946;
        color: #e63946;
        background-color: #fffefb;
    }

    .btn-add-product {
        background-color: #e63946;
        color: #ffffff;
        border: none;
    }

    .btn-add-product:hover {
        background-color: #d62828;
    }

    /* Product Grid & Card */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 15px;
    }

    @media (max-width: 1200px) {
        .product-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }
    @media (max-width: 992px) {
        .product-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 576px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .product-card {
        background: #fff;
        border: 1px solid #eef2f5;
        border-radius: 8px;
        padding: 12px;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }

    .product-card:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        transform: translateY(-3px);
        border-color: #e63946;
    }

    /* Badges */
    .badge-discount {
        position: absolute;
        top: 10px;
        left: 10px;
        background-color: #e63946;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        z-index: 10;
    }

    .badge-installment {
        position: absolute;
        top: 10px;
        right: 10px;
        background-color: #f5a623;
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        z-index: 10;
    }

    .product-image-wrap {
        text-align: center;
        margin-bottom: 12px;
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background-color: #fff;
    }

    .product-image-wrap img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.4s ease;
    }

    .product-card:hover .product-image-wrap img {
        transform: scale(1.06);
    }

    .product-name {
        font-size: 13px;
        font-weight: 600;
        color: #333333;
        margin-bottom: 8px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-decoration: none;
        height: 36px;
        transition: color 0.2s;
    }

    .product-name:hover {
        color: #e63946;
    }

    .product-specs {
        background-color: #f8f9fa;
        border-radius: 6px;
        padding: 6px 10px;
        margin-bottom: 12px;
        font-size: 11px;
        color: #777777;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 32px;
    }

    /* Price tag */
    .price-block {
        margin-top: auto;
        margin-bottom: 12px;
    }

    .price-current {
        font-size: 16px;
        font-weight: 800;
        color: #e63946;
        display: block;
    }

    .price-original {
        font-size: 12px;
        color: #999999;
        text-decoration: line-through;
        margin-top: 1px;
    }

    .card-actions {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .btn-cart-add {
        background-color: #e63946;
        color: #ffffff;
        border: none;
        padding: 8px 0;
        border-radius: 6px;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: background-color 0.2s;
    }

    .btn-cart-add:hover {
        background-color: #d62828;
    }

    .btn-cart-add.adding {
        background-color: #28a745;
        pointer-events: none;
    }

    .admin-actions {
        display: flex;
        gap: 4px;
    }

    .btn-admin {
        flex: 1;
        text-align: center;
        padding: 5px 0;
        font-size: 11px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 600;
        border: 1px solid transparent;
    }

    .btn-edit {
        background-color: #fdf2f2;
        color: #d62828;
        border-color: #fad4d4;
    }

    .btn-edit:hover {
        background-color: #fad4d4;
    }

    .btn-delete {
        background-color: #f8f9fa;
        color: #6c757d;
        border-color: #dee2e6;
    }

    .btn-delete:hover {
        background-color: #e2e6ea;
    }

    /* Toast Notification */
    .toast-notification {
        position: fixed;
        top: 80px;
        right: 20px;
        background: linear-gradient(135deg, #28a745, #218838);
        color: #fff;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.25);
        z-index: 9999;
        display: none;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        font-size: 14px;
        animation: slideInRight 0.4s ease;
    }

    .toast-notification.show {
        display: flex;
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }

    .toast-notification.hiding {
        animation: slideOutRight 0.4s ease forwards;
    }

    /* Loading spinner */
    .loading-spinner {
        text-align: center;
        padding: 60px 0;
        grid-column: 1 / -1;
    }

    .loading-spinner .spinner-border {
        width: 3rem;
        height: 3rem;
        color: #e63946;
    }
</style>

<!-- Subheader links -->
<div class="subheader-bar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex gap-4">
            <a href="#" class="subheader-link" data-bs-toggle="modal" data-bs-target="#pcBuilderModal"><i class="bi bi-pc-display"></i> Tự xây dựng cấu hình</a>
            <a href="#" class="subheader-link"><i class="bi bi-tags"></i> Khuyến mãi hot nhất</a>
            <a href="#" class="subheader-link"><i class="bi bi-arrow-repeat"></i> Thu cũ đổi mới</a>
            <a href="#" class="subheader-link"><i class="bi bi-geo-alt"></i> Hệ thống cửa hàng</a>
            <a href="/webbanhang/Product/lookupOrder" class="subheader-link"><i class="bi bi-shield-check"></i> Tra cứu đơn hàng</a>
        </div>
        <div class="text-muted fs-8">Giao hàng miễn phí toàn quốc đơn hàng từ 1.000.000đ</div>
    </div>
</div>

<!-- Main Showcase Container -->
<div class="container showcase-wrapper">
    <div class="row g-3">
        <!-- Sidebar Menu (3/12) -->
        <div class="col-lg-3 d-none d-lg-block">
            <div class="category-sidebar">
                <a href="/webbanhang/Product/index" class="sidebar-item">
                    <span class="sidebar-item-left">
                        <i class="bi bi-grid-fill"></i> Tất cả sản phẩm
                    </span>
                    <i class="bi bi-chevron-right chevron-icon"></i>
                </a>
                <a href="/webbanhang/Product/index?category=1" class="sidebar-item">
                    <span class="sidebar-item-left">
                        <i class="bi bi-keyboard"></i> Bàn phím cơ
                    </span>
                    <i class="bi bi-chevron-right chevron-icon"></i>
                </a>
                <a href="/webbanhang/Product/index?category=2" class="sidebar-item">
                    <span class="sidebar-item-left">
                        <i class="bi bi-mouse3"></i> Chuột máy tính
                    </span>
                    <i class="bi bi-chevron-right chevron-icon"></i>
                </a>
                <a href="/webbanhang/Product/index?category=3" class="sidebar-item">
                    <span class="sidebar-item-left">
                        <i class="bi bi-headset"></i> Tai nghe
                    </span>
                    <i class="bi bi-chevron-right chevron-icon"></i>
                </a>
                <a href="/webbanhang/Product/index?category=4" class="sidebar-item">
                    <span class="sidebar-item-left">
                        <i class="bi bi-square"></i> Lót chuột
                    </span>
                    <i class="bi bi-chevron-right chevron-icon"></i>
                </a>
                <a href="/webbanhang/Product/index?category=5" class="sidebar-item">
                    <span class="sidebar-item-left">
                        <i class="bi bi-controller"></i> Ghế gaming
                    </span>
                    <i class="bi bi-chevron-right chevron-icon"></i>
                </a>
            </div>
        </div>

        <!-- Main Banner Slider (6/12) -->
        <div class="col-lg-6 col-md-8">
            <div class="banner-main-container">
                <img src="/webbanhang/uploads/main_banner.png" class="banner-main-img" alt="Main Promo Banner">
            </div>
        </div>

        <!-- Sub Banners Column (3/12) -->
        <div class="col-lg-3 col-md-4">
            <div class="sub-banners-column">
                <div class="sub-banner-item">
                    <img src="/webbanhang/uploads/sub_banner_build_pc.png" class="sub-banner-img" alt="Build PC Ad">
                </div>
                <div class="sub-banner-item">
                    <img src="/webbanhang/uploads/sub_banner_promo.png" class="sub-banner-img" alt="Gear Promo">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast notification -->
<div class="toast-notification" id="cart-toast">
    <i class="bi bi-check-circle-fill text-white fs-5"></i>
    <span id="toast-message">Đã thêm sản phẩm vào giỏ hàng!</span>
</div>

<div class="store-container">
    
    <div class="section-header">
        <h2 class="section-title">SẢN PHẨM KHUYẾN MÃI HOT</h2>
        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
        <div class="d-flex gap-2">
            <a href="/webbanhang/Category/add" class="btn btn-add-category d-flex align-items-center gap-1">
                <i class="bi bi-folder-plus"></i> Thêm danh mục
            </a>
            <a href="/webbanhang/Product/add" class="btn btn-add-product d-flex align-items-center gap-1">
                <i class="bi bi-plus-lg"></i> Thêm sản phẩm
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Product Grid - sẽ được load bằng jQuery AJAX -->
    <div class="product-grid" id="product-grid">
        <div class="loading-spinner">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Đang tải...</span>
            </div>
            <p class="mt-3 text-muted">Đang tải danh sách sản phẩm...</p>
        </div>
    </div>

</div>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    // Biến kiểm tra quyền admin (truyền từ PHP sang JS)
    var isAdmin = <?php echo (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') ? 'true' : 'false'; ?>;

    $(document).ready(function() {
        loadProducts();
    });

    // Gọi API GET /webbanhang/api/product để hiển thị danh sách sản phẩm
    function loadProducts() {
        const token = localStorage.getItem('jwt_token');
        if (!token) {
            Swal.fire({
                title: 'Yêu cầu đăng nhập',
                text: 'Vui lòng đăng nhập để xem danh sách sản phẩm!',
                icon: 'warning',
                confirmButtonText: 'Đăng nhập ngay',
                confirmButtonColor: '#e63946',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/webbanhang/Auth/login';
                }
            });
            return;
        }

        fetch('/webbanhang/api/product', {
            method: 'GET',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (response.status === 401) {
                Swal.fire({
                    title: 'Phiên hết hạn',
                    text: 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại!',
                    icon: 'info',
                    confirmButtonText: 'Đăng nhập lại',
                    confirmButtonColor: '#e63946',
                    allowOutsideClick: false
                }).then((result) => {
                    localStorage.removeItem('jwt_token');
                    window.location.href = '/webbanhang/Auth/login';
                });
                throw new Error('Unauthorized');
            }
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(products => {
            renderProducts(products);
        })
        .catch(error => {
            if (error.message !== 'Unauthorized') {
                $('#product-grid').html(
                    '<div class="empty-state w-100 py-5 text-center text-muted" style="grid-column: 1 / -1;">' +
                    '<i class="bi bi-exclamation-triangle fs-1 text-danger d-block mb-3"></i>' +
                    '<h5 class="fw-bold">Lỗi khi tải danh sách sản phẩm</h5>' +
                    '<p class="fs-7">Vui lòng thử lại sau.</p>' +
                    '</div>'
                );
            }
        });
    }

    // Render danh sách sản phẩm ra giao diện
    function renderProducts(products) {
        var grid = $('#product-grid');
        grid.empty();

        if (products.length === 0) {
            grid.html(
                '<div class="empty-state w-100 py-5 text-center text-muted" style="grid-column: 1 / -1;">' +
                '<i class="bi bi-box-seam fs-1 text-danger d-block mb-3"></i>' +
                '<h5 class="fw-bold">Chưa có sản phẩm nào</h5>' +
                '<p class="fs-7">Vui lòng quay lại sau hoặc liên hệ Admin.</p>' +
                '</div>'
            );
            return;
        }

        $.each(products, function(index, product) {
            var imgPath = '';
            if (product.image && product.image !== '') {
                imgPath = (product.image.indexOf('uploads/') === 0) ? '/webbanhang/' + product.image : '/webbanhang/uploads/' + product.image;
            } else {
                imgPath = 'https://placehold.co/500x500/f8f9fa/a3a3a3?text=Chua+Co+Anh';
            }

            var originalPrice = product.price * 1.2;
            var discountPct = 17;

            var escapedName = $('<div>').text(product.name).html();
            var escapedDesc = $('<div>').text(product.description).html();

            var card = '<div class="product-card">';
            card += '<span class="badge-discount">-' + discountPct + '%</span>';
            card += '<span class="badge-installment">Trả góp 0%</span>';
            card += '<a href="/webbanhang/Product/show/' + product.id + '" class="product-image-wrap">';
            card += '<img src="' + imgPath + '" alt="' + escapedName + '">';
            card += '</a>';
            card += '<a href="/webbanhang/Product/show/' + product.id + '" class="product-name">' + escapedName + '</a>';
            card += '<div class="product-specs">' + escapedDesc + '</div>';
            card += '<div class="price-block">';
            card += '<span class="price-current">' + formatCurrency(product.price) + 'đ</span>';
            card += '<span class="price-original">' + formatCurrency(originalPrice) + 'đ</span>';
            card += '</div>';
            card += '<div class="card-actions">';
            card += '<button class="btn-cart-add" onclick="addToCartAjax(' + product.id + ', this)">';
            card += '<i class="bi bi-cart-plus-fill"></i> THÊM VÀO GIỎ</button>';

            if (isAdmin) {
                card += '<div class="admin-actions">';
                card += '<a href="/webbanhang/Product/edit/' + product.id + '" class="btn-admin btn-edit">Sửa</a>';
                card += '<a href="javascript:void(0);" class="btn-admin btn-delete" onclick="deleteProduct(' + product.id + ')">Xóa</a>';
                card += '</div>';
            }

            card += '</div></div>';
            grid.append(card);
        });
    }

    // Format số tiền theo kiểu VN
    function formatCurrency(amount) {
        return Math.round(amount).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Gọi API DELETE /webbanhang/api/product/{id} để xóa sản phẩm
    function deleteProduct(id) {
        if (!confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
            return;
        }

        $.ajax({
            url: '/webbanhang/api/product/' + id,
            type: 'DELETE',
            dataType: 'json',
            success: function(data) {
                showToast(data.message || 'Đã xóa sản phẩm thành công!');
                loadProducts(); // Reload danh sách
            },
            error: function(xhr) {
                var msg = 'Xóa sản phẩm thất bại.';
                try {
                    var resp = JSON.parse(xhr.responseText);
                    if (resp.message) msg = resp.message;
                } catch (e) {}
                showToast(msg);
            }
        });
    }

    // Thêm sản phẩm vào giỏ hàng (giữ nguyên chức năng cũ qua MVC route)
    function addToCartAjax(productId, btn) {
        $(btn).prop('disabled', true);
        var originalHTML = $(btn).html();
        $(btn).html('<i class="bi bi-check-lg"></i> Đang thêm...');
        $(btn).addClass('adding');

        $.ajax({
            url: '/webbanhang/Product/addCartAjax/' + productId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.status === 'success') {
                    var cartCountEl = $('#cart-count');
                    if (cartCountEl.length) {
                        cartCountEl.text(data.totalItems);
                        cartCountEl.css('transform', 'scale(1.5)');
                        setTimeout(function() {
                            cartCountEl.css('transform', 'scale(1)');
                        }, 300);
                    }
                    showToast(data.message);
                } else {
                    showToast('Có lỗi xảy ra: ' + data.message);
                }

                setTimeout(function() {
                    $(btn).html(originalHTML);
                    $(btn).removeClass('adding');
                    $(btn).prop('disabled', false);
                }, 1200);
            },
            error: function() {
                $(btn).html(originalHTML);
                $(btn).removeClass('adding');
                $(btn).prop('disabled', false);
                showToast('Lỗi kết nối. Vui lòng thử lại.');
            }
        });
    }

    function showToast(message) {
        var toast = $('#cart-toast');
        var msgEl = $('#toast-message');
        msgEl.text(message);
        toast.removeClass('hiding').addClass('show');

        setTimeout(function() {
            toast.addClass('hiding');
            setTimeout(function() {
                toast.removeClass('show hiding');
            }, 400);
        }, 2200);
    }
</script>

<?php include 'app/views/shares/footer.php'; ?>