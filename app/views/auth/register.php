<?php include 'app/views/shares/header.php'; ?>

<style>
    .auth-wrapper {
        min-height: calc(100vh - 80px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 15px;
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
    }

    .auth-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        width: 100%;
        max-width: 480px;
        position: relative;
    }

    .auth-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #e63946, #d62828, #e63946);
    }

    .auth-header {
        text-align: center;
        padding: 40px 35px 10px;
    }

    .auth-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #28a745, #218838);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
    }

    .auth-icon i {
        font-size: 36px;
        color: #fff;
    }

    .auth-header h2 {
        font-size: 26px;
        font-weight: 700;
        color: #2b2d42;
        margin: 0 0 8px;
    }

    .auth-header p {
        font-size: 14px;
        color: #6c757d;
        margin: 0;
    }

    .auth-body {
        padding: 30px 35px 40px;
    }

    .alert-error {
        background: rgba(230, 57, 70, 0.08);
        border-left: 4px solid #e63946;
        color: #d62828;
        padding: 14px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 500;
    }

    .form-group {
        margin-bottom: 18px;
        position: relative;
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

    .input-wrapper {
        position: relative;
    }

    .input-wrapper i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #adb5bd;
        font-size: 18px;
        transition: color 0.3s;
    }

    .input-wrapper:focus-within i {
        color: #e63946;
    }

    .form-input {
        width: 100%;
        padding: 14px 18px 14px 48px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 15px;
        font-family: 'Roboto', sans-serif;
        box-sizing: border-box;
        transition: all 0.3s ease;
        background-color: #fafafa;
    }

    .form-input:focus {
        outline: none;
        border-color: #e63946;
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.08);
    }

    .form-input::placeholder {
        color: #c5c9ce;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .btn-auth {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #28a745, #218838);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        font-family: 'Roboto', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
        margin-top: 10px;
    }

    .btn-auth:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(40, 167, 69, 0.4);
    }

    .btn-auth:active {
        transform: translateY(0);
    }

    .auth-footer {
        text-align: center;
        padding: 20px 35px 30px;
        border-top: 1px solid #f0f0f0;
    }

    .auth-footer p {
        margin: 0;
        font-size: 14px;
        color: #6c757d;
    }

    .auth-footer a {
        color: #e63946;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s;
    }

    .auth-footer a:hover {
        color: #d62828;
        text-decoration: underline;
    }

    .password-hint {
        font-size: 12px;
        color: #adb5bd;
        margin-top: 5px;
    }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <h2>Tạo Tài Khoản</h2>
            <p>Đăng ký để trải nghiệm mua sắm tại MinhTriều PC</p>
        </div>

        <div class="auth-body">
            <?php if (!empty($errors)): ?>
                <div class="alert-error">
                    <ul style="margin: 0; padding-left: 18px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="/webbanhang/Auth/processRegister">
                <div class="form-group">
                    <label for="fullname" class="form-label">Họ và tên <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <input type="text" class="form-input" id="fullname" name="fullname" placeholder="Nguyễn Văn A" required>
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <input type="email" class="form-input" id="email" name="email" placeholder="email@example.com" required>
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="username" class="form-label">Tên đăng nhập <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <input type="text" class="form-input" id="username" name="username" placeholder="Tên đăng nhập..." required>
                        <i class="bi bi-person-fill"></i>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label">Mật khẩu <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <input type="password" class="form-input" id="password" name="password" placeholder="••••••" required minlength="6">
                            <i class="bi bi-lock-fill"></i>
                        </div>
                        <div class="password-hint">Tối thiểu 6 ký tự</div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password" class="form-label">Xác nhận <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <input type="password" class="form-input" id="confirm_password" name="confirm_password" placeholder="••••••" required minlength="6">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-auth">
                    <i class="bi bi-person-plus"></i> Tạo Tài Khoản
                </button>
            </form>
        </div>

        <div class="auth-footer">
            <p>Đã có tài khoản? <a href="/webbanhang/Auth/login">Đăng nhập</a></p>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
