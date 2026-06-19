<?php
// Kiểm tra đơn hàng trả hàng cho Admin
$returnedCount = 0;
if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
    try {
        if (class_exists('Database')) {
            $headerDbForNotif = (new Database())->getConnection();
            if ($headerDbForNotif) {
                $notifStmt = $headerDbForNotif->prepare("SELECT COUNT(*) as returned_count FROM orders WHERE status = 'returned'");
                $notifStmt->execute();
                $returnedCount = $notifStmt->fetch(PDO::FETCH_ASSOC)['returned_count'] ?? 0;
            }
        }
    } catch (Exception $e) {}
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minh Triều PC - Kho Hàng</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">



    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f6f9;
        }
        
        .premium-header {
            background-color: #e30019;
            color: #ffffff;
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .premium-header > .container > a,
        .premium-header .header-actions a,
        .premium-header .header-logo {
            color: #ffffff;
            text-decoration: none;
        }

        .header-logo {
            font-size: 26px;
            font-weight: 900;
            font-style: italic;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Nút Danh mục */
        .btn-category {
            background-color: rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 18px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-category:hover, .btn-category[aria-expanded="true"] {
            background-color: rgba(0, 0, 0, 0.3);
        }

        /* Tùy chỉnh Menu Dropdown */
        .dropdown-menu-custom {
            border-radius: 8px;
            margin-top: 0 !important;
            padding: 10px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .dropdown-item {
            padding: 10px 20px;
            font-weight: 500;
            font-size: 15px;
            color: #333 !important;
            transition: all 0.2s;
        }
        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #e30019;
            padding-left: 25px; /* Hiệu ứng lùi chữ nhẹ khi hover */
        }

        .search-wrapper {
            flex-grow: 1;
            max-width: 550px;
            position: relative;
        }
        
        .search-form {
            display: flex;
            align-items: center;
            position: relative;
        }

        .search-input {
            width: 100%;
            border: none;
            border-radius: 4px;
            padding: 12px 45px 12px 15px;
            font-size: 14px;
            outline: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .search-btn {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #555;
            font-size: 18px;
            padding: 5px 10px;
            cursor: pointer;
        }

        /* Autocomplete dropdown */
        .search-autocomplete {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #fff;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            z-index: 3000;
            max-height: 400px;
            overflow-y: auto;
        }

        .search-autocomplete.show {
            display: block;
        }

        .autocomplete-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 15px;
            text-decoration: none;
            color: #333;
            transition: background 0.15s;
            border-bottom: 1px solid #f5f5f5;
        }

        .autocomplete-item:hover {
            background-color: #fff5f5;
        }

        .autocomplete-item:last-child {
            border-bottom: none;
        }

        .autocomplete-img {
            width: 45px;
            height: 45px;
            object-fit: contain;
            border-radius: 4px;
            background: #f8f9fa;
            flex-shrink: 0;
        }

        .autocomplete-info {
            flex: 1;
            min-width: 0;
        }

        .autocomplete-name {
            font-size: 13px;
            font-weight: 500;
            color: #333;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .autocomplete-price {
            font-size: 13px;
            font-weight: 700;
            color: #e63946;
        }

        .autocomplete-viewall {
            display: block;
            text-align: center;
            padding: 12px;
            color: #e63946;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            background: #fff8f8;
            border-radius: 0 0 8px 8px;
        }

        .autocomplete-viewall:hover {
            background: #ffecec;
        }

        .autocomplete-empty {
            padding: 20px;
            text-align: center;
            color: #999;
            font-size: 13px;
        }

        .header-actions {
            display: flex;
            gap: 25px;
            align-items: center;
        }
        
        .action-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            line-height: 1.3;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        
        .action-item i {
            font-size: 26px;
        }
        
        .action-item:hover {
            opacity: 0.8;
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -8px;
            background-color: #ffc107;
            color: #000;
            font-size: 11px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 50%;
            transition: transform 0.3s ease;
            min-width: 18px;
            text-align: center;
        }

        /* User dropdown menu */
        .user-dropdown {
            position: relative;
        }

        .user-dropdown > .action-item {
            user-select: none;
        }

        .user-dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            padding-top: 8px;
            background: transparent;
            min-width: 220px;
            z-index: 2000;
        }

        .user-dropdown-menu.show {
            display: block;
        }

        .user-dropdown-menu-inner {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        .user-dropdown-header {
            padding: 16px 18px;
            background: linear-gradient(135deg, #e63946, #d62828);
            color: #fff;
        }

        .user-dropdown-header .user-name {
            font-weight: 700;
            font-size: 15px;
        }

        .user-dropdown-header .user-role {
            font-size: 12px;
            opacity: 0.8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .user-dropdown-menu-inner a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            color: #333 !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .user-dropdown-menu-inner a:hover {
            background-color: #f8f9fa;
            color: #e63946 !important;
            padding-left: 22px;
        }

        .user-dropdown-menu-inner a.logout-link {
            border-top: 1px solid #f0f0f0;
            color: #dc3545 !important;
        }

        .user-dropdown-menu-inner a.logout-link:hover {
            background-color: #fff5f5;
            color: #dc3545 !important;
        }

        .role-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .role-admin {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }

        .role-user {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
        }
    </style>
</head>
<body>

    <header class="premium-header shadow">
        <div class="container d-flex align-items-center justify-content-between gap-3">
            
            <a href="/webbanhang/Product/index" class="header-logo">
                <i class="bi bi-motherboard"></i>
                MINHTRIỀU<span style="font-weight: 400;">PC</span>
            </a>

            <div class="dropdown d-none d-lg-block">
                <button class="btn-category" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-list fs-4"></i> Danh mục
                </button>
                <ul class="dropdown-menu dropdown-menu-custom border-0" style="width: 250px;">
                    <?php
                        // Load danh mục từ DB
                        $headerCategories = [];
                        try {
                            $headerDb = (new Database())->getConnection();
                            $headerCatModel = new CategoryModel($headerDb);
                            $headerCategories = $headerCatModel->getCategories();
                        } catch (Exception $e) {}

                        $catIcons = ['bi-keyboard', 'bi-mouse2', 'bi-headset', 'bi-layers', 'bi-cpu', 'bi-display', 'bi-hdd', 'bi-memory'];
                        $iconIndex = 0;
                        foreach ($headerCategories as $hCat):
                            $catId = is_array($hCat) ? $hCat['id'] : $hCat->id;
                            $catName = is_array($hCat) ? $hCat['name'] : $hCat->name;
                            $icon = $catIcons[$iconIndex % count($catIcons)];
                            $iconIndex++;
                    ?>
                    <li><a class="dropdown-item" href="/webbanhang/Product/index?category_id=<?php echo $catId; ?>"><i class="bi <?php echo $icon; ?> text-muted me-2"></i> <?php echo htmlspecialchars($catName, ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger fw-bold" href="/webbanhang/Product/index"><i class="bi bi-grid-fill me-2"></i> Tất cả sản phẩm</a></li>
                </ul>
            </div>

            <div class="search-wrapper d-none d-md-block mx-2">
                <form class="search-form" action="/webbanhang/Product/search" method="GET" autocomplete="off">
                    <input type="text" name="q" id="searchInput" class="search-input" placeholder="Bạn cần tìm linh kiện, PC, Laptop...?" value="<?php echo htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" class="search-btn"><i class="bi bi-search"></i></button>
                </form>
                <div class="search-autocomplete" id="searchAutocomplete"></div>
            </div>

            <div class="header-actions">
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                <a href="/webbanhang/Product/warehouse" class="action-item d-none d-xl-flex">
                    <i class="bi bi-box-seam"></i>
                    <div>Quản lý<br>Kho hàng</div>
                </a>
                <?php endif; ?>

                <a href="/webbanhang/Product/lookupOrder" class="action-item d-none d-md-flex text-decoration-none text-white">
                    <i class="bi bi-clipboard-check"></i>
                    <div>Tra cứu<br>đơn hàng</div>
                </a>

                <div class="action-item d-none d-sm-flex">
                    <i class="bi bi-headset"></i>
                    <div>Hotline<br><strong style="font-size: 15px;">1900.xxxx</strong></div>
                </div>

                <a href="/webbanhang/Product/cart" class="action-item" style="position: relative;">
                    <i class="bi bi-cart3"></i>
                    <span id="cart-count" class="cart-badge">
                        <?php 
                            $cart_count = 0;
                            // Tính cart count theo user-specific key
                            $header_cart_key = isset($_SESSION['user']) ? 'cart_user_' . $_SESSION['user']['id'] : 'cart_guest';
                            if (isset($_SESSION[$header_cart_key]) && !empty($_SESSION[$header_cart_key])) {
                                foreach ($_SESSION[$header_cart_key] as $item) {
                                    $cart_count += $item['quantity'];
                                }
                            }
                            echo $cart_count; 
                        ?>
                    </span>
                    <div class="d-none d-sm-block">Giỏ<br>hàng</div>
                </a>

                <?php if (isset($_SESSION['user'])): ?>
                    <!-- Đã đăng nhập -->
                    <div class="user-dropdown" id="userDropdown">
                        <div class="action-item" onclick="toggleUserDropdown(event)">
                            <i class="bi bi-person-check-fill"></i>
                            <div class="d-none d-sm-block">
                                <?php echo htmlspecialchars($_SESSION['user']['fullname'], ENT_QUOTES, 'UTF-8'); ?>
                                <br>
                                <span class="role-badge <?php echo $_SESSION['user']['role'] === 'admin' ? 'role-admin' : 'role-user'; ?>">
                                    <?php echo $_SESSION['user']['role'] === 'admin' ? '★ Admin' : 'User'; ?>
                                </span>
                            </div>
                        </div>
                        <div class="user-dropdown-menu" id="userDropdownMenu">
                            <div class="user-dropdown-menu-inner">
                                <div class="user-dropdown-header">
                                    <div class="user-name"><?php echo htmlspecialchars($_SESSION['user']['fullname'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <div class="user-role"><?php echo $_SESSION['user']['role']; ?></div>
                                </div>
                                <a href="/webbanhang/Auth/profile"><i class="bi bi-person-circle"></i> Tài khoản của tôi</a>
                                <a href="/webbanhang/Order/history"><i class="bi bi-clock-history"></i> Lịch sử đơn hàng</a>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="/webbanhang/Order/adminOrders"><i class="bi bi-clipboard-data"></i> Quản lý đơn hàng 
                                        <?php if ($returnedCount > 0): ?>
                                            <span class="badge bg-warning text-dark ms-1"><?php echo $returnedCount; ?></span>
                                        <?php endif; ?>
                                    </a>
                                    <a href="/webbanhang/Order/revenue"><i class="bi bi-graph-up-arrow"></i> Báo cáo doanh thu</a>
                                    <a href="/webbanhang/Category/list"><i class="bi bi-folder2-open"></i> Quản lý danh mục</a>
                                    <a href="/webbanhang/Product/add"><i class="bi bi-plus-circle"></i> Thêm sản phẩm</a>
                                <?php endif; ?>
                                <a href="/webbanhang/Auth/logout" class="logout-link"><i class="bi bi-box-arrow-right"></i> Đăng xuất</a>
                            </div>
                        </div>
                    </div>

                    <script>
                        function toggleUserDropdown(e) {
                            e.stopPropagation();
                            var menu = document.getElementById('userDropdownMenu');
                            menu.classList.toggle('show');
                        }
                        document.addEventListener('click', function(e) {
                            var dropdown = document.getElementById('userDropdown');
                            var menu = document.getElementById('userDropdownMenu');
                            if (dropdown && menu && !dropdown.contains(e.target)) {
                                menu.classList.remove('show');
                            }
                        });
                    </script>
                <?php else: ?>
                    <!-- Chưa đăng nhập -->
                    <a href="/webbanhang/Auth/login" class="action-item">
                        <i class="bi bi-person-circle"></i>
                        <div class="d-none d-sm-block">Đăng<br>nhập</div>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Search Autocomplete Script -->
    <script>
    (function() {
        var searchInput = document.getElementById('searchInput');
        var autocompleteBox = document.getElementById('searchAutocomplete');
        var debounceTimer = null;

        if (!searchInput || !autocompleteBox) return;

        searchInput.addEventListener('input', function() {
            var query = this.value.trim();
            clearTimeout(debounceTimer);

            if (query.length < 2) {
                autocompleteBox.classList.remove('show');
                autocompleteBox.innerHTML = '';
                return;
            }

            debounceTimer = setTimeout(function() {
                fetch('/webbanhang/Product/searchAjax?q=' + encodeURIComponent(query))
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        if (data.length === 0) {
                            autocompleteBox.innerHTML = '<div class="autocomplete-empty"><i class="bi bi-search"></i> Không tìm thấy sản phẩm nào</div>';
                            autocompleteBox.classList.add('show');
                            return;
                        }
                        var html = '';
                        data.forEach(function(item) {
                            var imgSrc = item.image || 'https://placehold.co/45x45/f8f9fa/a3a3a3?text=N/A';
                            html += '<a href="' + item.url + '" class="autocomplete-item">';
                            html += '<img src="' + imgSrc + '" class="autocomplete-img" alt="">';
                            html += '<div class="autocomplete-info">';
                            html += '<div class="autocomplete-name">' + item.name + '</div>';
                            html += '<div class="autocomplete-price">' + item.price + '</div>';
                            html += '</div></a>';
                        });
                        html += '<a href="/webbanhang/Product/search?q=' + encodeURIComponent(query) + '" class="autocomplete-viewall">Xem tất cả kết quả <i class="bi bi-arrow-right"></i></a>';
                        autocompleteBox.innerHTML = html;
                        autocompleteBox.classList.add('show');
                    })
                    .catch(function() {
                        autocompleteBox.classList.remove('show');
                    });
            }, 300);
        });

        // Đóng autocomplete khi click ra ngoài
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !autocompleteBox.contains(e.target)) {
                autocompleteBox.classList.remove('show');
            }
        });

        // Mở lại khi focus
        searchInput.addEventListener('focus', function() {
            if (autocompleteBox.innerHTML.trim() !== '' && this.value.trim().length >= 2) {
                autocompleteBox.classList.add('show');
            }
        });
    })();
    </script>
    
    <div>
    
    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin' && $returnedCount > 0): ?>
        <div class="container mt-3">
            <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm" role="alert" style="background-color: #fff3cd; color: #856404;">
                <i class="bi bi-exclamation-triangle-fill fs-5 text-warning"></i>
                <div>
                    Có <strong><?php echo $returnedCount; ?></strong> đơn hàng đang ở trạng thái <strong>Trả hàng</strong>. 
                    <a href="/webbanhang/Order/adminOrders?status=returned" class="alert-link text-decoration-underline" style="color: #664d03;">Xem chi tiết các đơn hàng này</a>.
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_msg'])): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-octagon-fill fs-5 text-danger"></i>
                <div>
                    <?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success_msg'])): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                <div>
                    <?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Modal PC Builder -->
    <div class="modal fade" id="pcBuilderModal" tabindex="-1" aria-labelledby="pcBuilderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="pcBuilderModalLabel"><i class="bi bi-magic"></i> AI Gợi Ý Cấu Hình Máy Tính</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="pcBuilderForm">
                        <div class="mb-3">
                            <label for="usageNeed" class="form-label fw-bold">Nhu cầu sử dụng của bạn là gì?</label>
                            <input type="text" class="form-control" id="usageNeed" placeholder="VD: Chơi game AAA, dựng phim 4K, văn phòng cơ bản..." required>
                        </div>
                        <div class="mb-3">
                            <label for="budget" class="form-label fw-bold">Ngân sách dự kiến (VNĐ)</label>
                            <input type="number" class="form-control" id="budget" placeholder="VD: 20000000" min="5000000" step="500000" required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-danger px-4 py-2 fw-bold" id="btnSuggestAI">
                                <i class="bi bi-robot"></i> AI Gợi ý cấu hình
                            </button>
                        </div>
                    </form>

                    <!-- Loading State -->
                    <div id="aiLoading" class="text-center my-4" style="display: none;">
                        <div class="spinner-border text-danger" role="status" style="width: 3rem; height: 3rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 fw-bold text-danger animate__animated animate__pulse animate__infinite">AI đang tính toán cấu hình tối ưu nhất cho bạn...</p>
                    </div>

                    <!-- Result Area -->
                    <div id="aiResult" class="mt-4" style="display: none;">
                        <h5 class="fw-bold text-success mb-3"><i class="bi bi-check-circle-fill"></i> Cấu hình đề xuất</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Linh kiện</th>
                                        <th>Gợi ý từ AI</th>
                                        <th>Sản phẩm tại Shop</th>
                                        <th>Giá (VNĐ)</th>
                                    </tr>
                                </thead>
                                <tbody id="builderResultBody">
                                    <!-- Rows will be rendered here -->
                                </tbody>
                                <tfoot>
                                    <tr class="table-danger fw-bold">
                                        <td colspan="3" class="text-end">Tổng tiền dự kiến:</td>
                                        <td id="builderTotalPrice" class="text-danger">0 đ</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="text-end mt-3">
                            <button type="button" class="btn btn-success fw-bold" id="btnAddToCartAll" style="display: none;">
                                <i class="bi bi-cart-plus-fill"></i> Thêm toàn bộ vào giỏ hàng
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script xử lý AI Builder -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('pcBuilderForm');
        const btnSuggest = document.getElementById('btnSuggestAI');
        const aiLoading = document.getElementById('aiLoading');
        const aiResult = document.getElementById('aiResult');
        const tbody = document.getElementById('builderResultBody');
        const totalPriceEl = document.getElementById('builderTotalPrice');
        const btnAddToCartAll = document.getElementById('btnAddToCartAll');
        let currentSuggestedProducts = [];

        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const usage = document.getElementById('usageNeed').value;
                const budget = document.getElementById('budget').value;

                // UI Update
                btnSuggest.disabled = true;
                aiResult.style.display = 'none';
                aiLoading.style.display = 'block';

                fetch('/webbanhang/Builder/suggestConfig', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ usage: usage, budget: budget })
                })
                .then(response => response.json())
                .then(data => {
                    aiLoading.style.display = 'none';
                    btnSuggest.disabled = false;
                    
                    if (data.status === 'success') {
                        renderResult(data.components, data.total_price);
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Lỗi', data.message || 'Không thể lấy gợi ý lúc này.', 'error');
                        } else {
                            alert(data.message || 'Không thể lấy gợi ý lúc này.');
                        }
                    }
                })
                .catch(err => {
                    console.error(err);
                    aiLoading.style.display = 'none';
                    btnSuggest.disabled = false;
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Lỗi', 'Đã xảy ra lỗi kết nối.', 'error');
                    } else {
                        alert('Đã xảy ra lỗi kết nối.');
                    }
                });
            });
        }

        function renderResult(components, totalPrice) {
            tbody.innerHTML = '';
            currentSuggestedProducts = [];
            
            let total = 0;

            components.forEach(comp => {
                const tr = document.createElement('tr');
                
                // Cột Loại linh kiện
                const tdType = document.createElement('td');
                tdType.className = 'fw-bold';
                tdType.textContent = comp.type;
                tr.appendChild(tdType);

                // Cột Gợi ý AI
                const tdAi = document.createElement('td');
                tdAi.textContent = comp.ai_suggestion;
                tr.appendChild(tdAi);

                // Cột Shop Matching
                const tdShop = document.createElement('td');
                const tdPrice = document.createElement('td');

                if (comp.shop_product) {
                    tdShop.innerHTML = `<span class="text-success"><i class="bi bi-check-circle"></i> ${comp.shop_product.name}</span>`;
                    tdPrice.textContent = new Intl.NumberFormat('vi-VN').format(comp.shop_product.price) + ' đ';
                    total += parseInt(comp.shop_product.price);
                    currentSuggestedProducts.push(comp.shop_product.id);
                } else {
                    tdShop.innerHTML = `<span class="text-muted fst-italic">Hết hàng / Chờ cập nhật</span>`;
                    // Dùng giá dự kiến của AI nếu không có hàng shop
                    tdPrice.innerHTML = `<span class="text-muted">~ ${new Intl.NumberFormat('vi-VN').format(comp.estimated_price)} đ</span>`;
                    total += parseInt(comp.estimated_price);
                }

                tr.appendChild(tdShop);
                tr.appendChild(tdPrice);
                tbody.appendChild(tr);
            });

            totalPriceEl.textContent = new Intl.NumberFormat('vi-VN').format(total) + ' đ';
            aiResult.style.display = 'block';

            if (currentSuggestedProducts.length > 0) {
                btnAddToCartAll.style.display = 'inline-block';
            } else {
                btnAddToCartAll.style.display = 'none';
            }
        }

        if (btnAddToCartAll) {
            btnAddToCartAll.addEventListener('click', function() {
                if (currentSuggestedProducts.length === 0) return;
                
                this.disabled = true;
                const originalHtml = this.innerHTML;
                this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Đang thêm...';

                // Gửi request thêm hàng loạt
                fetch('/webbanhang/Builder/addBatchToCart', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ product_ids: currentSuggestedProducts })
                })
                .then(res => res.json())
                .then(data => {
                    this.disabled = false;
                    this.innerHTML = originalHtml;
                    if (data.status === 'success') {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Thành công', 'Đã thêm các linh kiện có sẵn vào giỏ hàng!', 'success')
                            .then(() => {
                                window.location.href = '/webbanhang/Order/cart';
                            });
                        } else {
                            alert('Đã thêm thành công!');
                            window.location.href = '/webbanhang/Order/cart';
                        }
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Lỗi', data.message || 'Có lỗi xảy ra', 'error');
                        }
                    }
                })
                .catch(err => {
                    this.disabled = false;
                    this.innerHTML = originalHtml;
                    console.error(err);
                });
            });
        }
    });
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        const token = localStorage.getItem('jwt_token');
        const loginBtn = document.querySelector('a[href="/webbanhang/Auth/login"]');
        const userDropdown = document.getElementById('userDropdown');
        const headerActions = document.querySelector('.header-actions');

        // Ẩn/hiện linh hoạt nút Login và Logout
        if (token) {
            if (loginBtn && !loginBtn.closest('.user-dropdown')) {
                loginBtn.style.display = 'none';
            }
            if (!userDropdown && headerActions) {
                // Thêm nút Logout đơn giản nếu không có menu PHP render ra
                const logoutHtml = `
                    <a href="#" class="action-item text-white text-decoration-none" data-bs-toggle="modal" data-bs-target="#pcBuilderModal">
                        <i class="bi bi-pc-display"></i>
                        <div class="d-none d-sm-block">Tự xây dựng<br>cấu hình</div>
                    </a>
                    <a href="#" id="js-logout-btn" class="action-item text-white text-decoration-none">
                        <i class="bi bi-box-arrow-right"></i>
                        <div class="d-none d-sm-block">Đăng<br>xuất</div>
                    </a>
                `;
                headerActions.insertAdjacentHTML('beforeend', logoutHtml);
            }
        } else {
            if (loginBtn) {
                loginBtn.style.display = 'flex';
            }
            if (userDropdown) {
                userDropdown.style.display = 'none';
            }
        }

        // Bắt sự kiện bấm Logout
        document.body.addEventListener('click', function(e) {
            const logoutTarget = e.target.closest('a[href="/webbanhang/Auth/logout"]') || e.target.closest('#js-logout-btn');
            if (logoutTarget) {
                e.preventDefault();
                localStorage.removeItem('jwt_token');
                
                // Fetch logout API để xóa cả session PHP nếu có
                fetch('/webbanhang/Auth/logout').then(() => {
                    window.location.href = '/webbanhang/Auth/login';
                }).catch(() => {
                    window.location.href = '/webbanhang/Auth/login';
                });
            }
        });
    });
    </script>
</body>
</html>