<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-danger text-white p-4 rounded-top-4 d-flex justify-content-between align-items-center">
            <h3 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2"></i> Quản lý Kho hàng</h3>
            <span class="badge bg-light text-danger fw-bold fs-6 px-3 py-2">Chế độ Admin</span>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3 px-4" style="width: 80px;">Mã SP</th>
                            <th class="py-3" style="width: 100px;">Hình ảnh</th>
                            <th class="py-3">Tên sản phẩm</th>
                            <th class="py-3">Danh mục</th>
                            <th class="py-3 text-end" style="width: 150px;">Đơn giá</th>
                            <th class="py-3 text-center" style="width: 180px;">Tồn kho</th>
                            <th class="py-3 text-center" style="width: 120px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                                <?php 
                                    $p_id = is_array($product) ? ($product['id'] ?? '') : ($product->id ?? '');
                                    $p_name = is_array($product) ? ($product['name'] ?? '') : ($product->name ?? '');
                                    $p_price = is_array($product) ? ($product['price'] ?? 0) : ($product->price ?? 0);
                                    $p_image = is_array($product) ? ($product['image'] ?? '') : ($product->image ?? '');
                                    $p_stock = is_array($product) ? ($product['stock'] ?? 0) : ($product->stock ?? 0);
                                    $p_category = is_array($product) ? ($product['category_name'] ?? '') : ($product->category_name ?? '');

                                    if (!empty($p_image)) {
                                        $imgPath = (strpos($p_image, 'uploads/') === 0) ? '/webbanhang/' . $p_image : '/webbanhang/uploads/' . $p_image;
                                    } else {
                                        $imgPath = 'https://placehold.co/100x100/f8f9fa/a3a3a3?text=No+Image';
                                    }
                                ?>
                                <tr id="row-<?php echo $p_id; ?>">
                                    <td class="px-4 fw-bold text-muted">#<?php echo htmlspecialchars($p_id); ?></td>
                                    <td>
                                        <img src="<?php echo htmlspecialchars($imgPath); ?>" alt="<?php echo htmlspecialchars($p_name); ?>" class="img-thumbnail rounded-3" style="width: 60px; height: 60px; object-fit: contain;">
                                    </td>
                                    <td class="fw-semibold text-dark"><?php echo htmlspecialchars($p_name); ?></td>
                                    <td><span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill"><?php echo htmlspecialchars($p_category); ?></span></td>
                                    <td class="text-end fw-bold text-danger"><?php echo number_format($p_price, 0, ',', '.'); ?>đ</td>
                                    <td class="text-center">
                                        <div class="input-group input-group-sm mx-auto" style="max-width: 130px;">
                                            <input type="number" class="form-control text-center fw-bold stock-input" id="stock-<?php echo $p_id; ?>" value="<?php echo htmlspecialchars($p_stock); ?>" min="0">
                                            <button class="btn btn-outline-danger btn-update-stock" type="button" onclick="updateStock(<?php echo $p_id; ?>)">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="/webbanhang/Product/edit/<?php echo $p_id; ?>" class="btn btn-outline-secondary" title="Sửa chi tiết"><i class="bi bi-pencil-fill"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-box-seam fs-1 d-block mb-3"></i>
                                    Không có sản phẩm nào trong kho.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Toast Thông báo Cập nhật -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
    <div id="updateToast" class="toast align-items-center text-white bg-success border-0 rounded-3 shadow" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span id="toastMsg">Cập nhật kho thành công!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
function updateStock(id) {
    const input = document.getElementById('stock-' + id);
    const newStock = input.value;
    
    if (newStock === '' || parseInt(newStock) < 0) {
        alert('Vui lòng nhập số lượng tồn kho hợp lệ.');
        return;
    }

    const formData = new FormData();
    formData.append('id', id);
    formData.append('stock', newStock);

    fetch('/webbanhang/Product/updateStockAjax', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const toastEl = document.getElementById('updateToast');
        const toastMsgEl = document.getElementById('toastMsg');
        
        if (data.status === 'success') {
            toastEl.classList.remove('bg-danger');
            toastEl.classList.add('bg-success');
            toastMsgEl.innerText = data.message;
        } else {
            toastEl.classList.remove('bg-success');
            toastEl.classList.add('bg-danger');
            toastMsgEl.innerText = data.message;
        }

        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Đã xảy ra lỗi kết nối.');
    });
}
</script>

<?php include 'app/views/shares/footer.php'; ?>
