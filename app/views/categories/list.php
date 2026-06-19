<?php include 'app/views/shares/header.php'; ?>

<style>
    .cat-container {
        max-width: 900px;
        margin: 30px auto 80px;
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
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .section-title {
        font-size: 22px;
        font-weight: 700;
        color: #333;
        text-transform: uppercase;
        margin: 0;
        border-left: 4px solid #e63946;
        padding-left: 10px;
    }

    .btn-add {
        background: linear-gradient(135deg, #e63946, #d62828);
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(230, 57, 70, 0.3);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(230, 57, 70, 0.4);
        color: #fff;
    }

    .cat-table-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    .cat-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cat-table thead {
        background: linear-gradient(135deg, #2b2d42, #1a1b2e);
    }

    .cat-table th {
        padding: 14px 20px;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: left;
    }

    .cat-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
        color: #333;
    }

    .cat-table tbody tr {
        transition: background 0.2s;
    }

    .cat-table tbody tr:hover {
        background: #fafbfc;
    }

    .cat-table tbody tr:last-child td {
        border-bottom: none;
    }

    .cat-id {
        font-weight: 700;
        color: #e63946;
        font-size: 16px;
    }

    .cat-name {
        font-weight: 600;
        color: #2b2d42;
    }

    .cat-desc {
        color: #6c757d;
        font-size: 13px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 48px;
        color: #ddd;
        display: block;
        margin-bottom: 15px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #6c757d;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 15px;
        transition: color 0.2s;
    }

    .btn-back:hover {
        color: #e63946;
    }
</style>

<div class="cat-container">
    <a href="/webbanhang/Product/index" class="btn-back">
        <i class="bi bi-arrow-left"></i> Quay lại cửa hàng
    </a>

    <div class="section-header">
        <h2 class="section-title">Quản Lý Danh Mục</h2>
        <a href="/webbanhang/Category/add" class="btn-add">
            <i class="bi bi-folder-plus"></i> Thêm danh mục
        </a>
    </div>

    <div class="cat-table-card">
        <?php if (empty($categories)): ?>
            <div class="empty-state">
                <i class="bi bi-folder2-open"></i>
                <h3>Chưa có danh mục nào</h3>
                <p>Hãy tạo danh mục đầu tiên cho cửa hàng.</p>
            </div>
        <?php else: ?>
            <table class="cat-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Tên danh mục</th>
                        <th>Mô tả</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <?php
                            $cId = is_array($cat) ? ($cat['id'] ?? '') : ($cat->id ?? '');
                            $cName = is_array($cat) ? ($cat['name'] ?? '') : ($cat->name ?? '');
                            $cDesc = is_array($cat) ? ($cat['description'] ?? '') : ($cat->description ?? '');
                        ?>
                        <tr>
                            <td><span class="cat-id"><?php echo htmlspecialchars($cId, ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td><span class="cat-name"><?php echo htmlspecialchars($cName, ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td><span class="cat-desc"><?php echo htmlspecialchars($cDesc, ENT_QUOTES, 'UTF-8'); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>