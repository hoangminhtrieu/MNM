<?php
require_once 'app/config/database.php';
$db = (new Database())->getConnection();

// Lấy ID các danh mục đã có
$cats = ['CPU', 'Mainboard', 'RAM', 'VGA', 'Ổ cứng', 'Nguồn', 'Vỏ case'];
$catIds = [];
foreach ($cats as $cat) {
    $stmt = $db->prepare("SELECT id FROM category WHERE name = ?");
    $stmt->execute([$cat]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $catIds[$cat] = $row['id'];
    }
}

// Danh sách sản phẩm bổ sung (Đa dạng phân khúc từ 5 triệu đến cao cấp)
$products = [
    // --- PHÂN KHÚC GIÁ RẺ (Dành cho bộ 5-8 triệu) ---
    ['name' => 'Intel Core i3-10100F', 'price' => 1500000, 'cat' => 'CPU', 'desc' => 'CPU Intel Core i3 10100F giá rẻ'],
    ['name' => 'Intel Core i5-6500', 'price' => 800000, 'cat' => 'CPU', 'desc' => 'CPU Intel Core i5 thế hệ 6 cũ'],
    ['name' => 'AMD Ryzen 3 3200G', 'price' => 1300000, 'cat' => 'CPU', 'desc' => 'CPU AMD tích hợp card đồ họa'],
    
    ['name' => 'Mainboard ASUS H410M-K', 'price' => 1200000, 'cat' => 'Mainboard', 'desc' => 'Mainboard H410M giá rẻ'],
    ['name' => 'Mainboard Gigabyte H110M-DS2', 'price' => 600000, 'cat' => 'Mainboard', 'desc' => 'Mainboard H110M cho chip thế hệ 6'],
    ['name' => 'Mainboard MSI A320M-A PRO', 'price' => 950000, 'cat' => 'Mainboard', 'desc' => 'Mainboard AMD A320 giá rẻ'],
    
    ['name' => 'RAM Kingston 8GB DDR4 2666MHz', 'price' => 450000, 'cat' => 'RAM', 'desc' => 'RAM 8GB cơ bản'],
    ['name' => 'RAM Lexar 16GB (2x8GB) DDR4 2666MHz', 'price' => 900000, 'cat' => 'RAM', 'desc' => 'RAM 16GB giá rẻ'],
    
    ['name' => 'VGA NVIDIA GeForce GTX 1650 4GB', 'price' => 2800000, 'cat' => 'VGA', 'desc' => 'VGA quốc dân GTX 1650'],
    ['name' => 'VGA AMD Radeon RX 570 4GB (Cũ)', 'price' => 1000000, 'cat' => 'VGA', 'desc' => 'VGA RX 570 cũ chiến game tốt'],
    
    ['name' => 'Ổ cứng SSD Sata 3 128GB', 'price' => 250000, 'cat' => 'Ổ cứng', 'desc' => 'SSD Sata 128GB siêu rẻ'],
    ['name' => 'Ổ cứng SSD Lexar 256GB NVMe', 'price' => 550000, 'cat' => 'Ổ cứng', 'desc' => 'SSD 256GB NVMe'],
    
    ['name' => 'Nguồn Xigmatek X-Power III 350', 'price' => 400000, 'cat' => 'Nguồn', 'desc' => 'Nguồn 350W cho máy văn phòng'],
    ['name' => 'Nguồn Aerocool VX Plus 500W', 'price' => 600000, 'cat' => 'Nguồn', 'desc' => 'Nguồn 500W giá rẻ'],
    
    ['name' => 'Vỏ case VSP Văn Phòng (Đen)', 'price' => 200000, 'cat' => 'Vỏ case', 'desc' => 'Vỏ case cơ bản không fan'],

    // --- PHÂN KHÚC TẦM TRUNG ---
    ['name' => 'AMD Ryzen 5 5600X', 'price' => 3800000, 'cat' => 'CPU', 'desc' => 'CPU AMD Ryzen 5 5600X'],
    ['name' => 'Mainboard MSI B550M PRO-VDH WIFI', 'price' => 2500000, 'cat' => 'Mainboard', 'desc' => 'Mainboard B550M có Wifi'],
    ['name' => 'VGA GIGABYTE Radeon RX 6600 8GB', 'price' => 5200000, 'cat' => 'VGA', 'desc' => 'Card RX 6600 hiệu năng cao'],

    // --- PHÂN KHÚC CAO CẤP (Hi-End) ---
    ['name' => 'Intel Core i9-14900K', 'price' => 15500000, 'cat' => 'CPU', 'desc' => 'CPU Core i9 Gen 14 siêu khủng'],
    ['name' => 'Mainboard ASUS ROG MAXIMUS Z790 HERO', 'price' => 16000000, 'cat' => 'Mainboard', 'desc' => 'Mainboard cao cấp ROG'],
    ['name' => 'VGA ASUS ROG Strix GeForce RTX 4090 24GB', 'price' => 58000000, 'cat' => 'VGA', 'desc' => 'VGA RTX 4090 trùm cuối'],
    ['name' => 'Nguồn Corsair RM1000x 1000W 80 Plus Gold', 'price' => 4500000, 'cat' => 'Nguồn', 'desc' => 'Nguồn 1000W Gold'],
    ['name' => 'Vỏ case NZXT H9 Elite', 'price' => 6000000, 'cat' => 'Vỏ case', 'desc' => 'Vỏ case bể cá cao cấp']
];

$count = 0;
foreach ($products as $p) {
    if (!isset($catIds[$p['cat']])) continue;

    // Check if exists
    $stmt = $db->prepare("SELECT id FROM product WHERE name = ?");
    $stmt->execute([$p['name']]);
    if (!$stmt->fetch()) {
        $stmt = $db->prepare("INSERT INTO product (name, price, description, category_id, stock) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$p['name'], $p['price'], $p['desc'], $catIds[$p['cat']], 100]);
        $count++;
    }
}

echo "Đã thêm thành công $count sản phẩm mới vào Database!";
