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
        max-width: 440px;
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
        background: linear-gradient(135deg, #e63946, #d62828);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        box-shadow: 0 8px 25px rgba(230, 57, 70, 0.3);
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

    .alert-success {
        background: rgba(40, 167, 69, 0.08);
        border-left: 4px solid #28a745;
        color: #218838;
        padding: 14px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 500;
    }

    .form-group {
        margin-bottom: 20px;
        position: relative;
    }

    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: #495057;
        font-size: 14px;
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

    .form-input:focus + i,
    .form-input:focus ~ i {
        color: #e63946;
    }

    .input-wrapper:focus-within i {
        color: #e63946;
    }

    .form-input::placeholder {
        color: #c5c9ce;
    }

    .btn-auth {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #e63946, #d62828);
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
        box-shadow: 0 6px 20px rgba(230, 57, 70, 0.3);
        margin-top: 10px;
    }

    .btn-auth:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(230, 57, 70, 0.4);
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

    .divider {
        display: flex;
        align-items: center;
        margin: 25px 0;
        color: #adb5bd;
        font-size: 13px;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e9ecef;
    }

    .divider span {
        padding: 0 15px;
    }

    .btn-guest {
        display: block;
        width: 100%;
        padding: 14px;
        background: #f8f9fa;
        color: #495057;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        font-family: 'Roboto', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        text-decoration: none;
    }

    .btn-guest:hover {
        background: #e9ecef;
        border-color: #dee2e6;
        color: #333;
    }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon">
                <i class="bi bi-person-lock"></i>
            </div>
            <h2>Đăng Nhập</h2>
            <p>Chào mừng bạn quay trở lại MinhTriều PC</p>
        </div>

        <div class="auth-body">
            <?php if (!empty($errors)): ?>
                <div class="alert-error">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['register_success'])): ?>
                <div class="alert-success">
                    <?php echo htmlspecialchars($_SESSION['register_success'], ENT_QUOTES, 'UTF-8'); ?>
                    <?php unset($_SESSION['register_success']); ?>
                </div>
            <?php endif; ?>

            <form id="loginForm">
                <div class="form-group">
                    <label for="username" class="form-label">Tên đăng nhập</label>
                    <div class="input-wrapper">
                        <input type="text" class="form-input" id="username" name="username" placeholder="Nhập tên đăng nhập..." required autofocus>
                        <i class="bi bi-person-fill"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <div class="input-wrapper">
                        <input type="password" class="form-input" id="password" name="password" placeholder="Nhập mật khẩu..." required>
                        <i class="bi bi-lock-fill"></i>
                    </div>
                </div>

                <button type="submit" class="btn-auth">
                    <i class="bi bi-box-arrow-in-right"></i> Đăng Nhập
                </button>
            </form>

            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                document.getElementById('loginForm').addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const username = document.getElementById('username').value;
                    const password = document.getElementById('password').value;
                    
                    fetch('/webbanhang/Auth/checkLogin', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            username: username,
                            password: password
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.token) {
                            localStorage.setItem('jwt_token', data.token);
                            window.location.href = '/webbanhang/Product/index';
                        } else {
                            Swal.fire({
                                title: 'Lỗi đăng nhập',
                                text: data.message || 'Đăng nhập thất bại',
                                icon: 'error',
                                confirmButtonText: 'Đóng',
                                confirmButtonColor: '#e63946'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            title: 'Lỗi hệ thống',
                            text: 'Có lỗi xảy ra, vui lòng thử lại',
                            icon: 'error',
                            confirmButtonText: 'Đóng',
                            confirmButtonColor: '#e63946'
                        });
                    });
                });
            </script>

            <div class="divider"><span>hoặc</span></div>

            <a href="/webbanhang/Product/index" class="btn-guest">
                <i class="bi bi-eye"></i> Tiếp tục xem hàng không cần đăng nhập
            </a>
        </div>

        <div class="auth-footer">
            <p>Chưa có tài khoản? <a href="/webbanhang/Auth/register">Đăng ký ngay</a></p>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
