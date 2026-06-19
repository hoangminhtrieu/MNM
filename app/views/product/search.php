<?php include 'app/views/shares/header.php'; ?>

<style>
    .search-results-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 25px 15px 60px;
    }

    .search-header {
        background: #fff;
        padding: 20px 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .search-title {
        font-size: 18px;
        font-weight: 700;
        color: #333;
        margin: 0;
    }

    .search-title span {
        color: #e63946;
    }

    .search-count {
        font-size: 14px;
        color: #888;
        font-weight: 500;
    }

    .search-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 15px;
    }

    @media (max-width: 1200px) { .search-grid { grid-template-columns: repeat(4, 1fr); } }
    @media (max-width: 992px) { .search-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 576px) { .search-grid { grid-template-columns: repeat(2, 1fr); } }

    .search-card {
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

    .search-card:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        transform: translateY(-3px);
        border-color: #e63946;
    }

    .search-card .card-img-wrap {
        text-align: center;
        margin-bottom: 12px;
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .search-card .card-img-wrap img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.4s ease;
    }

    .search-card:hover .card-img-wrap img {
        transform: scale(1.06);
    }

    .search-card .card-name {
        font-size: 13px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-decoration: none;
        height: 36px;
    }

    .search-card .card-name:hover { color: #e63946; }

    .search-card .card-desc {
        background-color: #f8f9fa;
        border-radius: 6px;
        padding: 6px 10px;
        margin-bottom: 12px;
        font-size: 11px;
        color: #777;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 32px;
    }

    .search-card .card-price {
        font-size: 16px;
        font-weight: 800;
        color: #e63946;
        margin-bottom: 12px;
        margin-top: auto;
    }

    .search-card .btn-add-cart {
        background-color: #e63946;
        color: #fff;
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
        width: 100%;
    }

    .search-card .btn-add-cart:hover { background-color: #d62828; }
    .search-card .btn-add-cart.adding { background-color: #28a745; pointer-events: none; }

    .search-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .search-empty i {
        font-size: 60px;
        color: #e63946;
        opacity: 0.3;
        margin-bottom: 15px;
        display: block;
    }

    .search-empty h4 {
        font-weight: 700;
        color: #555;
        margin-bottom: 10px;
    }

    .keyword-highlight {
        background-color: #fff3cd;
        padding: 0 2px;
        border-radius: 2px;
    }

    /* Badge */
    .search-badge-discount {
        position: absolute;
        top: 10px;
        left: 10px;
        background-color: #e63946;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        z-index: 10;
    }

    .search-badge-installment {
        position: absolute;
        top: 10px;
        right: 10px;
        background-color: #f5a623;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        z-index: 10;
    }
</style>

<!-- Toast notification -->
<div class="toast-notification" id="cart-toast" style="position:fixed;top:80px;right:20px;background:linear-gradient(135deg,#28a745,#218838);color:#fff;padding:15px 25px;border-radius:8px;box-shadow:0 4px 15px rgba(40,167,69,0.25);z-index:9999;display:none;align-items:center;gap:10px;font-weight:600;font-size:14px;">
    <i class="bi bi-check-circle-fill text-white fs-5"></i>
    <span id="toast-message">Đã thêm sản phẩm vào giỏ hàng!</span>
</div>

<div class="search-results-wrapper">

    <div class="search-header">
        <h2 class="search-title">
            <?php if (!empty($keyword)): ?>
                Kết quả tìm kiếm cho: <span>"<?php echo htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?>"</span>
            <?php else: ?>
                Tìm kiếm sản phẩm
            <?php endif; ?>
        </h2>
        <span class="search-count">
            <?php echo count($products); ?> sản phẩm
        </span>
    </div>

    <div class="search-grid">
        <?php if (empty($products)): ?>
            <div class="search-empty">
                <i class="bi bi-search"></i>
                <?php if (!empty($keyword)): ?>
                    <h4>Không tìm thấy sản phẩm nào</h4>
                    <p>Thử tìm kiếm với từ khóa khác hoặc kiểm tra chính tả.</p>
                <?php else: ?>
                    <h4>Nhập từ khóa để tìm kiếm</h4>
                    <p>Bạn có thể tìm theo tên sản phẩm, loại sản phẩm...</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <?php
                    $p_id = $product->id ?? '';
                    $p_name = $product->name ?? '';
                    $p_desc = $product->description ?? '';
                    $p_price = $product->price ?? 0;
                    $p_image = $product->image ?? '';

                    if (!empty($p_image)) {
                        $imgPath = (strpos($p_image, 'uploads/') === 0) ? '/webbanhang/' . $p_image : '/webbanhang/uploads/' . $p_image;
                    } else {
                        $imgPath = 'https://placehold.co/500x500/f8f9fa/a3a3a3?text=Chua+Co+Anh';
                    }

                    $p_original_price = $p_price * 1.2;

                    // Highlight keyword trong tên sản phẩm
                    $highlighted_name = $p_name;
                    if (!empty($keyword)) {
                        $highlighted_name = preg_replace('/(' . preg_quote($keyword, '/') . ')/iu', '<span class="keyword-highlight">$1</span>', htmlspecialchars($p_name, ENT_QUOTES, 'UTF-8'));
                    } else {
                        $highlighted_name = htmlspecialchars($p_name, ENT_QUOTES, 'UTF-8');
                    }
                ?>
                <div class="search-card">
                    <span class="search-badge-discount">-17%</span>
                    <span class="search-badge-installment">Trả góp 0%</span>

                    <a href="/webbanhang/Product/show/<?php echo htmlspecialchars($p_id, ENT_QUOTES, 'UTF-8'); ?>" class="card-img-wrap">
                        <img src="<?php echo htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($p_name, ENT_QUOTES, 'UTF-8'); ?>">
                    </a>

                    <a href="/webbanhang/Product/show/<?php echo htmlspecialchars($p_id, ENT_QUOTES, 'UTF-8'); ?>" class="card-name">
                        <?php echo $highlighted_name; ?>
                    </a>

                    <div class="card-desc"><?php echo htmlspecialchars($p_desc, ENT_QUOTES, 'UTF-8'); ?></div>

                    <div class="card-price">
                        <?php echo number_format($p_price, 0, ',', '.'); ?>đ
                        <div style="font-size: 12px; color: #999; text-decoration: line-through; font-weight: 400;">
                            <?php echo number_format($p_original_price, 0, ',', '.'); ?>đ
                        </div>
                    </div>

                    <button class="btn-add-cart" onclick="addToCartAjax(<?php echo htmlspecialchars($p_id, ENT_QUOTES, 'UTF-8'); ?>, this)">
                        <i class="bi bi-cart-plus-fill"></i> THÊM VÀO GIỎ
                    </button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<script>
    function addToCartAjax(productId, btn) {
        btn.disabled = true;
        var originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Đang thêm...';
        btn.classList.add('adding');

        fetch('/webbanhang/Product/addCartAjax/' + productId)
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.status === 'success') {
                    var cartCountEl = document.getElementById('cart-count');
                    if (cartCountEl) {
                        cartCountEl.textContent = data.totalItems;
                        cartCountEl.style.transform = 'scale(1.5)';
                        setTimeout(function() { cartCountEl.style.transform = 'scale(1)'; }, 300);
                    }
                    showToast(data.message);
                } else {
                    showToast('Có lỗi xảy ra: ' + data.message);
                }
                setTimeout(function() {
                    btn.innerHTML = originalHTML;
                    btn.classList.remove('adding');
                    btn.disabled = false;
                }, 1200);
            })
            .catch(function(err) {
                btn.innerHTML = originalHTML;
                btn.classList.remove('adding');
                btn.disabled = false;
                showToast('Lỗi kết nối. Vui lòng thử lại.');
            });
    }

    function showToast(message) {
        var toast = document.getElementById('cart-toast');
        var msgEl = document.getElementById('toast-message');
        msgEl.textContent = message;
        toast.style.display = 'flex';
        setTimeout(function() { toast.style.display = 'none'; }, 2500);
    }
</script>

<?php include 'app/views/shares/footer.php'; ?>
