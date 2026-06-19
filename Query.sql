CREATE DATABASE IF NOT EXISTS webbanhang;
USE webbanhang;

-- TÙY CHỌN: Nếu bạn muốn xóa sạch làm lại từ đầu để tránh lỗi "Table exists", 
-- hãy bôi đen 4 dòng DROP dưới đây, nhấp chuột phải chọn "Run selected" trước, 
-- sau đó mới chạy phần CREATE bên dưới.
-- DROP TABLE IF EXISTS order_details;
-- DROP TABLE IF EXISTS orders;
-- DROP TABLE IF EXISTS product;
-- DROP TABLE IF EXISTS category;
-- DROP TABLE IF EXISTS users;

-- 1. Tạo bảng danh mục (category)
CREATE TABLE IF NOT EXISTS category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

-- 2. Tạo bảng sản phẩm (product)
CREATE TABLE IF NOT EXISTS product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    stock INT DEFAULT 10,
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE SET NULL
);

-- 3. Tạo bảng đơn hàng (orders)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Tạo bảng chi tiết đơn hàng (order_details)
CREATE TABLE IF NOT EXISTS order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES product(id)
);

-- 5. Tạo bảng người dùng (users) - HỆ THỐNG ĐĂNG NHẬP & PHÂN QUYỀN
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Thêm dữ liệu mẫu vào bảng danh mục
INSERT INTO category (name, description) VALUES 
('Bàn phím cơ', 'Các loại bàn phím cơ gaming và văn phòng'),
('Chuột máy tính', 'Chuột gaming có dây và không dây'),
('Tai nghe', 'Tai nghe chuyên dụng cho game thủ'),
('Lót chuột', 'Pad chuột các kích cỡ'),
('Ghế gaming', 'Ghế chơi game công thái học và thể thao');

-- 7. Thêm dữ liệu mẫu vào bảng sản phẩm
INSERT INTO product (name, description, price, category_id, image, stock) VALUES 
('Bàn phím Logitech G Pro X', 'Thiết kế TKL nhỏ gọn, switch thay thế được', 2500000.00, 1, 'uploads/vn-11134258-81ztc-moi0meghm2o9a9.png', 15),
('Chuột Razer DeathAdder V3 Pro', 'Cảm biến quang học siêu nhạy, trọng lượng nhẹ', 3500000.00, 2, 'uploads/chuotrazer.png', 10),
('Tai nghe HyperX Cloud II', 'Âm thanh vòm giả lập 7.1, nghe rõ tiếng bước chân cực chuẩn khi leo rank PUBG', 1800000.00, 3, 'uploads/tainghe.png', 8),
('Lót chuột SteelSeries QcK', 'Bề mặt vải trơn láng, viền bo chống tưa', 450000.00, 4, 'uploads/vn-11134201-7ras8-m55v9uethuwo03 (1).png', 20),
('Bàn phím Akko 3098B', 'Kết nối 3 mode, keycap PBT in hoa văn đẹp mắt', 1900000.00, 1, 'uploads/ban-phim-co-akko-3098b-plus-black-gold-cream-yellow-pro-switch_1.png', 12),
('Bàn phím cơ ASUS ROG Strix Scope RX', 'Bàn phím chơi game cơ học ROG Strix Scope RX với switch RX Red, chống bụi nước IP57', 3200000.00, 1, 'uploads/asus_rog_keyboard.png', 15),
('Bàn phím cơ Corsair K70 RGB PRO', 'Bàn phím cơ chơi game cao cấp với khung nhôm, switch Cherry MX, đèn LED RGB', 4500000.00, 1, 'uploads/corsair_k70_keyboard.png', 10),
('Chuột Logitech G502 X Plus Wireless', 'Chuột chơi game không dây huyền thoại phiên bản mới nhất, cảm biến HERO 25K', 3800000.00, 2, 'uploads/logitech_g502_mouse.png', 12),
('Chuột SteelSeries Rival 3', 'Chuột gaming có dây thiết kế công thái học, cảm biến TrueMove Core siêu chính xác', 950000.00, 2, 'uploads/steelseries_rival3_mouse.png', 25),
('Tai nghe Corsair HS80 RGB Wireless', 'Tai nghe chơi game không dây cao cấp, âm thanh Dolby Atmos siêu thực, mic lọc âm chuẩn phát thanh', 3600000.00, 3, 'uploads/corsair_hs80_headset.png', 8),
('Tai nghe Razer BlackShark V2 Pro', 'Tai nghe chơi game không dây chuyên nghiệp cho esports, âm thanh vòm THX Spatial Audio', 4200000.00, 3, 'uploads/razer_blackshark_headset.png', 14),
('Lót chuột Razer Strider Large', 'Tấm lót chuột lai bề mặt cứng/mềm, chống nước, đế chống trượt, kích thước lớn', 990000.00, 4, 'uploads/razer_strider_mousepad.png', 30),
('Lót chuột Corsair MM300 Pro', 'Bàn di chuột gaming chống nước, viền bo dày dặn, tối ưu hóa cho mắt đọc laser và quang học', 650000.00, 4, 'uploads/corsair_mm300_mousepad.png', 20),
('Ghế gaming Anda Seat Kaiser 3 XL', 'Ghế chơi game công thái học cao cấp, đệm mút foam mật độ cao, da PVC DuraX cao cấp', 9500000.00, 5, 'uploads/andaseat_kaiser3_chair.png', 5),
('Ghế gaming Warrior Raider Series WGC206', 'Ghế gaming đệm đúc nguyên khối, da PU chống xước, góc ngả 135 độ chịu lực tốt', 3290000.00, 5, 'uploads/warrior_wgc206_chair.png', 8);

-- 8. Thêm tài khoản Admin mặc định (mật khẩu: admin123)
-- Password hash cho "admin123" được tạo bởi PHP password_hash()
INSERT INTO users (username, email, password, fullname, role) VALUES 
('admin', 'admin@minhtrieupc.com', '$2y$10$jb.orc5J2hWXeMqfqKMF9uBGqHdFAybwx0bpd8H1iIrXgxVhRTY4i', 'Admin MinhTriều', 'admin');
-- Mật khẩu mặc định: admin123