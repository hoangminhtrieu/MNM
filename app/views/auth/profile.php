<?php include 'app/views/shares/header.php'; ?>

<style>
    .profile-wrapper {
        max-width: 600px;
        margin: 40px auto 80px;
        padding: 0 15px;
    }

    .profile-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .profile-banner {
        background: linear-gradient(135deg, #e63946, #d62828);
        padding: 40px 30px;
        text-align: center;
        color: #fff;
        position: relative;
    }

    .profile-avatar {
        width: 90px;
        height: 90px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 40px;
        border: 3px solid rgba(255,255,255,0.3);
    }

    .profile-banner h2 {
        margin: 0 0 5px;
        font-size: 24px;
        font-weight: 700;
    }

    .profile-banner .role-tag {
        display: inline-block;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .role-tag.admin {
        background: rgba(255, 193, 7, 0.3);
        color: #ffc107;
    }

    .role-tag.user {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    .profile-info {
        padding: 30px;
    }

    .info-item {
        display: flex;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px solid #f0f0f0;
        gap: 15px;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-icon {
        width: 44px;
        height: 44px;
        background: #f8f9fa;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e63946;
        font-size: 20px;
        flex-shrink: 0;
    }

    .info-content {
        flex: 1;
    }

    .info-label {
        font-size: 12px;
        color: #adb5bd;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .info-value {
        font-size: 16px;
        color: #333;
        font-weight: 500;
        margin-top: 2px;
    }

    .profile-actions {
        padding: 0 30px 30px;
        display: flex;
        gap: 12px;
    }

    .btn-profile {
        flex: 1;
        padding: 14px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-family: 'Roboto', sans-serif;
    }

    .btn-shop {
        background: #f8f9fa;
        color: #333;
        border: 1px solid #dee2e6;
    }

    .btn-shop:hover {
        background: #e9ecef;
    }

    .btn-logout {
        background: linear-gradient(135deg, #e63946, #d62828);
        color: #fff;
        box-shadow: 0 4px 15px rgba(230, 57, 70, 0.3);
    }

    .btn-logout:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(230, 57, 70, 0.4);
    }
</style>

<div class="profile-wrapper">
    <div class="profile-card">
        <div class="profile-banner">
            <div class="profile-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <h2><?php echo htmlspecialchars($user['fullname'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <span class="role-tag <?php echo $user['role']; ?>">
                <?php echo $user['role'] === 'admin' ? '★ Quản trị viên' : '● Khách hàng'; ?>
            </span>
        </div>

        <div class="profile-info">
            <div class="info-item">
                <div class="info-icon"><i class="bi bi-person-fill"></i></div>
                <div class="info-content">
                    <div class="info-label">Tên đăng nhập</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="bi bi-envelope-fill"></i></div>
                <div class="info-content">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="bi bi-shield-check"></i></div>
                <div class="info-content">
                    <div class="info-label">Vai trò</div>
                    <div class="info-value"><?php echo $user['role'] === 'admin' ? 'Quản trị viên (Admin)' : 'Người dùng (User)'; ?></div>
                </div>
            </div>
        </div>

        <div class="profile-actions">
            <a href="/webbanhang/Product/index" class="btn-profile btn-shop">
                <i class="bi bi-shop"></i> Tiếp tục mua sắm
            </a>
            <a href="/webbanhang/Auth/logout" class="btn-profile btn-logout">
                <i class="bi bi-box-arrow-right"></i> Đăng xuất
            </a>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
