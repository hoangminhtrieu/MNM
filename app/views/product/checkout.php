<?php include 'app/views/shares/header.php'; ?>

<style>
    /* GEARVN style checkout layout */
    body {
        background-color: #f4f4f4;
    }
    
    .checkout-stepper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        max-width: 600px;
        margin: 30px auto;
        padding: 0 20px;
    }

    .checkout-stepper::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 60px;
        right: 60px;
        height: 2px;
        background-color: #e0e0e0;
        z-index: 1;
    }

    .step-item {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
    }

    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #ffffff;
        border: 2px solid #e0e0e0;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 16px;
        color: #999;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .step-title {
        margin-top: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #999;
    }

    .step-item.completed .step-circle {
        border-color: #e63946;
        background-color: #e63946;
        color: #ffffff;
    }
    
    .step-item.completed .step-title {
        color: #e63946;
    }

    .step-item.active .step-circle {
        border-color: #e63946;
        background-color: #ffffff;
        color: #e63946;
    }

    .step-item.active .step-title {
        color: #e63946;
        font-weight: 700;
    }

    /* GEARVN Form Layout */
    .gearvn-container {
        max-width: 620px;
        margin: 0 auto 50px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        padding: 30px 25px;
    }

    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #333333;
        margin-bottom: 15px;
        text-transform: none;
    }

    /* Floating Labels like GEARVN */
    .form-group-custom {
        position: relative;
        margin-bottom: 15px;
    }

    .form-input-custom {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #cccccc;
        border-radius: 4px;
        font-size: 14px;
        outline: none;
        transition: all 0.2s ease;
        background-color: #ffffff;
    }

    .form-input-custom:focus {
        border-color: #2bba2b; /* Viền xanh lá giống GEARVN */
        box-shadow: 0 0 0 1px #2bba2b;
    }

    /* Grid layout */
    .form-row-custom {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 15px;
    }

    /* Select styling */
    .select-custom {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #cccccc;
        border-radius: 4px;
        font-size: 14px;
        background-color: #ffffff;
        outline: none;
    }

    .select-custom:focus {
        border-color: #2bba2b;
        box-shadow: 0 0 0 1px #2bba2b;
    }

    /* Radio buttons */
    .radio-group {
        display: flex;
        gap: 20px;
        margin-bottom: 15px;
    }

    .radio-label {
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .radio-input {
        transform: scale(1.1);
        accent-color: #e63946;
    }

    /* Shipping service */
    .shipping-box {
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        padding: 15px;
        margin-bottom: 20px;
        background-color: #fafafa;
    }

    .shipping-option {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    
    .shipping-option:last-child {
        margin-bottom: 0;
    }

    /* Red submit button */
    .btn-submit-gearvn {
        width: 100%;
        background-color: #e63946;
        color: #ffffff;
        border: none;
        border-radius: 4px;
        padding: 15px;
        font-size: 16px;
        font-weight: 700;
        text-transform: uppercase;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .btn-submit-gearvn:hover {
        background-color: #d62828;
    }

    .btn-back-link {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #007bff;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-back-link:hover {
        text-decoration: underline;
    }

    /* Validation highlights and error text */
    .form-input-custom:invalid:focus {
        border-color: #e63946;
        box-shadow: 0 0 0 1px #e63946;
    }

    .form-input-custom:focus:invalid ~ .validation-hint {
        display: block;
    }

    .validation-hint {
        font-size: 11px;
        color: #e63946;
        margin-top: 4px;
        margin-bottom: 0;
        display: none;
        font-weight: 500;
    }
</style>

<div class="container my-4">
    <!-- Stepper -->
    <div class="checkout-stepper">
        <div class="step-item completed">
            <div class="step-circle"><i class="bi bi-cart3"></i></div>
            <div class="step-title">Giỏ hàng</div>
        </div>
        <div class="step-item active">
            <div class="step-circle"><i class="bi bi-person"></i></div>
            <div class="step-title">Thông tin đặt hàng</div>
        </div>
        <div class="step-item">
            <div class="step-circle"><i class="bi bi-credit-card"></i></div>
            <div class="step-title">Thanh toán</div>
        </div>
        <div class="step-item">
            <div class="step-circle"><i class="bi bi-shield-check"></i></div>
            <div class="step-title">Hoàn tất</div>
        </div>
    </div>

    <?php 
        $totalAmount = 0;
        if (isset($_SESSION['checkout_cart']) && !empty($_SESSION['checkout_cart'])) {
            foreach ($_SESSION['checkout_cart'] as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }
        }
    ?>

    <div class="gearvn-container">
        <form method="POST" action="/webbanhang/Product/payment">
            <a href="/webbanhang/Product/cart" class="text-decoration-none text-primary fs-7 mb-3 d-inline-block"><i class="bi bi-chevron-left"></i> Trở về</a>
            
            <!-- SECTION 1: Thông tin khách mua hàng -->
            <div class="mb-4">
                <h5 class="section-title">Thông tin khách mua hàng</h5>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Anh" class="radio-input" checked> Anh
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Chị" class="radio-input"> Chị
                    </label>
                </div>
                
                <div class="form-row-custom">
                    <div class="form-group-custom">
                        <input type="text" class="form-input-custom" id="name" name="name" placeholder="Nhập họ tên" required value="<?php echo htmlspecialchars($_SESSION['checkout_info']['name'] ?? ($_SESSION['user']['fullname'] ?? '')); ?>" pattern="^[a-zA-ZÀ-ỹ\s]+$" title="Họ tên chỉ được chứa chữ cái và khoảng trắng" oninput="this.value = this.value.replace(/[^a-zA-ZÀ-ỹ\s]/g, '')">
                        <div class="validation-hint"><i class="bi bi-exclamation-circle"></i> Chỉ được điền chữ cái</div>
                    </div>
                    <div class="form-group-custom">
                        <input type="tel" class="form-input-custom" id="phone" name="phone" placeholder="Nhập số điện thoại" required value="<?php echo htmlspecialchars($_SESSION['checkout_info']['phone'] ?? ''); ?>" pattern="[0-9]{10,11}" title="Số điện thoại phải từ 10 đến 11 chữ số" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        <div class="validation-hint"><i class="bi bi-exclamation-circle"></i> Chỉ được điền 10-11 số</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Chọn cách nhận hàng -->
            <div class="mb-4">
                <h5 class="section-title">Chọn cách nhận hàng</h5>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="delivery_method" value="home" class="radio-input" checked onchange="toggleDeliveryMethod('home')"> Giao hàng tận nơi
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="delivery_method" value="store" class="radio-input" onchange="toggleDeliveryMethod('store')"> Nhận tại cửa hàng
                    </label>
                </div>

                <div id="addressSection">
                    <div class="form-row-custom">
                        <select class="select-custom" id="province" name="province" required onchange="onProvinceChange()">
                            <option value="" disabled selected>Chọn Tỉnh, Thành phố</option>
                        </select>
                        <select class="select-custom" id="district" name="district" required onchange="onDistrictChange()">
                            <option value="" disabled selected>Chọn Quận, Huyện</option>
                        </select>
                    </div>

                    <div class="form-row-custom">
                        <select class="select-custom" id="ward" name="ward" required>
                            <option value="" disabled selected>Chọn Phường, Xã</option>
                        </select>
                        <input type="text" class="form-input-custom" id="street" name="street" placeholder="Số nhà, tên đường" required>
                    </div>
                </div>

                <div class="form-group-custom mt-3">
                    <input type="text" class="form-input-custom" id="note" name="note" placeholder="Lưu ý, yêu cầu khác (Không bắt buộc)">
                </div>

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" name="request_invoice" value="1" id="requestInvoice" style="accent-color: #e63946;">
                    <label class="form-check-label text-muted fs-7" for="requestInvoice">
                        Xuất hóa đơn cho đơn hàng
                    </label>
                </div>
            </div>

            <!-- SECTION 3: Dịch vụ giao hàng -->
            <div class="mb-4">
                <h5 class="section-title">Dịch vụ giao hàng</h5>
                <div class="shipping-box">
                    <div class="shipping-option">
                        <label class="radio-label">
                            <input type="radio" name="shipping_service" value="standard" class="radio-input" checked> Miễn phí vận chuyển (Giao hàng tiêu chuẩn)
                        </label>
                        <span class="fw-bold text-dark fs-7">0đ</span>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: Tóm tắt & Đặt hàng -->
            <div class="border-top pt-4">
                <div class="d-flex justify-content-between align-items-center mb-2 fs-7 text-muted">
                    <span>Phí vận chuyển:</span>
                    <span class="text-success fw-bold">Miễn phí</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold text-dark fs-6">Tổng tiền:</span>
                    <span class="fw-extrabold text-danger fs-4"><?php echo number_format($totalAmount, 0, ',', '.'); ?>đ</span>
                </div>
                
                <button type="submit" class="btn-submit-gearvn">ĐẶT HÀNG NGAY</button>
                <div class="text-center text-muted fs-8 mt-2">Bạn có thể chọn hình thức thanh toán sau khi đặt hàng</div>
            </div>
        </form>
    </div>
</div>

<script>
    // Dữ liệu địa phương tĩnh làm Fallback khi API lỗi
    const fallbackAddressData = {
        "Thành phố Hồ Chí Minh": {
            "Quận 1": ["Phường Bến Nghé", "Phường Bến Thành", "Phường Nguyễn Thái Bình", "Phường Đa Kao"],
            "Quận 3": ["Phường Võ Thị Sáu", "Phường 11", "Phường 14", "Phường 1"],
            "Quận Gò Vấp": ["Phường 1", "Phường 3", "Phường 5", "Phường 10"]
        },
        "Thành phố Hà Nội": {
            "Quận Hoàn Kiếm": ["Phường Hàng Bạc", "Phường Hàng Đào", "Phường Tràng Tiền", "Phường Đồng Xuân"],
            "Quận Ba Đình": ["Phường Điện Biên", "Phường Kim Mã", "Phường Liễu Giai", "Phường Trúc Bạch"],
            "Quận Cầu Giấy": ["Phường Dịch Vọng", "Phường Quan Hoa", "Phường Nghĩa Đô", "Phường Yên Hòa"]
        },
        "Thành phố Đà Nẵng": {
            "Quận Hải Châu": ["Phường Thạch Thang", "Phường Hải Châu I", "Phường Hải Châu II", "Phường Hòa Thuận Đông"],
            "Quận Thanh Khê": ["Phường Vĩnh Trung", "Phường Tân Chính", "Phường Thạc Gián", "Phường Chính Gián"]
        }
    };

    let useApi = true;

    // Khởi tạo select Tỉnh/Thành phố
    window.onload = function() {
        const provinceSelect = document.getElementById('province');
        
        // Cố gắng fetch từ API
        fetch('https://provinces.open-api.vn/api/p/')
            .then(r => {
                if (!r.ok) throw new Error('API Error');
                return r.json();
            })
            .then(provinces => {
                useApi = true;
                // Sắp xếp theo tên cho đẹp
                provinces.sort((a, b) => a.name.localeCompare(b.name));
                provinces.forEach(p => {
                    let option = document.createElement('option');
                    option.value = p.name;
                    option.text = p.name;
                    option.dataset.code = p.code; // Lưu code để gọi API huyện
                    provinceSelect.appendChild(option);
                });
            })
            .catch(err => {
                console.warn('API provinces load failed, using fallback:', err);
                useApi = false;
                loadFallbackProvinces();
            });
    };

    function loadFallbackProvinces() {
        const provinceSelect = document.getElementById('province');
        provinceSelect.innerHTML = '<option value="" disabled selected>Chọn Tỉnh, Thành phố</option>';
        for (let province in fallbackAddressData) {
            let option = document.createElement('option');
            option.value = province;
            option.text = province;
            provinceSelect.appendChild(option);
        }
    }

    function onProvinceChange() {
        const provinceSelect = document.getElementById('province');
        const districtSelect = document.getElementById('district');
        const wardSelect = document.getElementById('ward');
        
        // Reset quận & phường
        districtSelect.innerHTML = '<option value="" disabled selected>Chọn Quận, Huyện</option>';
        wardSelect.innerHTML = '<option value="" disabled selected>Chọn Phường, Xã</option>';
        
        const selectedOption = provinceSelect.options[provinceSelect.selectedIndex];
        
        if (useApi && selectedOption && selectedOption.dataset.code) {
            const pCode = selectedOption.dataset.code;
            fetch(`https://provinces.open-api.vn/api/p/${pCode}?depth=2`)
                .then(r => r.json())
                .then(data => {
                    const districts = data.districts || [];
                    districts.sort((a, b) => a.name.localeCompare(b.name));
                    districts.forEach(d => {
                        let option = document.createElement('option');
                        option.value = d.name;
                        option.text = d.name;
                        option.dataset.code = d.code; // Lưu code để gọi API xã
                        districtSelect.appendChild(option);
                    });
                })
                .catch(err => {
                    console.error('Failed to fetch districts:', err);
                    fallbackDistricts(provinceSelect.value);
                });
        } else {
            fallbackDistricts(provinceSelect.value);
        }
    }

    function fallbackDistricts(provinceName) {
        const districtSelect = document.getElementById('district');
        if (provinceName && fallbackAddressData[provinceName]) {
            for (let district in fallbackAddressData[provinceName]) {
                let option = document.createElement('option');
                option.value = district;
                option.text = district;
                districtSelect.appendChild(option);
            }
        }
    }

    function onDistrictChange() {
        const provinceSelect = document.getElementById('province');
        const districtSelect = document.getElementById('district');
        const wardSelect = document.getElementById('ward');
        
        // Reset phường
        wardSelect.innerHTML = '<option value="" disabled selected>Chọn Phường, Xã</option>';
        
        const selectedOption = districtSelect.options[districtSelect.selectedIndex];
        const provinceName = provinceSelect.value;
        const districtName = districtSelect.value;
        
        if (useApi && selectedOption && selectedOption.dataset.code) {
            const dCode = selectedOption.dataset.code;
            fetch(`https://provinces.open-api.vn/api/d/${dCode}?depth=2`)
                .then(r => r.json())
                .then(data => {
                    const wards = data.wards || [];
                    wards.sort((a, b) => a.name.localeCompare(b.name));
                    wards.forEach(w => {
                        let option = document.createElement('option');
                        option.value = w.name;
                        option.text = w.name;
                        wardSelect.appendChild(option);
                    });
                })
                .catch(err => {
                    console.error('Failed to fetch wards:', err);
                    fallbackWards(provinceName, districtName);
                });
        } else {
            fallbackWards(provinceName, districtName);
        }
    }

    function fallbackWards(provinceName, districtName) {
        const wardSelect = document.getElementById('ward');
        if (provinceName && districtName && fallbackAddressData[provinceName] && fallbackAddressData[provinceName][districtName]) {
            fallbackAddressData[provinceName][districtName].forEach(ward => {
                let option = document.createElement('option');
                option.value = ward;
                option.text = ward;
                wardSelect.appendChild(option);
            });
        }
    }

    function toggleDeliveryMethod(method) {
        const addressSection = document.getElementById('addressSection');
        const provinceSelect = document.getElementById('province');
        const districtSelect = document.getElementById('district');
        const wardSelect = document.getElementById('ward');
        const streetInput = document.getElementById('street');

        if (method === 'store') {
            addressSection.style.display = 'none';
            // Không bắt buộc khi nhận tại cửa hàng
            provinceSelect.required = false;
            districtSelect.required = false;
            wardSelect.required = false;
            streetInput.required = false;
        } else {
            addressSection.style.display = 'block';
            provinceSelect.required = true;
            districtSelect.required = true;
            wardSelect.required = true;
            streetInput.required = true;
        }
    }
</script>

<?php include 'app/views/shares/footer.php'; ?>
