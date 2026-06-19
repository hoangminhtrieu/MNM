<?php
require_once 'app/config/database.php';
$db = (new Database())->getConnection();

// Add Categories
$cats = [
    'CPU', 'Mainboard', 'RAM', 'VGA', 'Ổ cứng', 'Nguồn', 'Vỏ case'
];

$catIds = [];
foreach ($cats as $cat) {
    // Check if exists
    $stmt = $db->prepare("SELECT id FROM category WHERE name = ?");
    $stmt->execute([$cat]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $catIds[$cat] = $row['id'];
    } else {
        $stmt = $db->prepare("INSERT INTO category (name, description) VALUES (?, ?)");
        $stmt->execute([$cat, "Danh mục $cat"]);
        $catIds[$cat] = $db->lastInsertId();
    }
}

// Add Products
$products = [
    ['name' => 'Intel Core i5-12400F', 'price' => 3500000, 'cat' => 'CPU', 'desc' => 'CPU Intel Core i5 12400F 6 nhân 12 luồng'],
    ['name' => 'Intel Core i7-13700K', 'price' => 10500000, 'cat' => 'CPU', 'desc' => 'CPU Intel Core i7 13700K mạnh mẽ'],
    ['name' => 'Mainboard ASUS TUF GAMING B660M-PLUS', 'price' => 3200000, 'cat' => 'Mainboard', 'desc' => 'Mainboard B660M hỗ trợ Intel Gen 12'],
    ['name' => 'Mainboard GIGABYTE Z790 AORUS ELITE', 'price' => 6800000, 'cat' => 'Mainboard', 'desc' => 'Mainboard Z790 cao cấp'],
    ['name' => 'RAM Corsair Vengeance LPX 16GB (2x8GB) DDR4 3200MHz', 'price' => 1200000, 'cat' => 'RAM', 'desc' => 'RAM 16GB DDR4 bus 3200'],
    ['name' => 'RAM Kingston FURY Beast 32GB (2x16GB) DDR5 5600MHz', 'price' => 3500000, 'cat' => 'RAM', 'desc' => 'RAM 32GB DDR5 tốc độ cao'],
    ['name' => 'VGA MSI GeForce RTX 3060 VENTUS 2X 12G OC', 'price' => 7500000, 'cat' => 'VGA', 'desc' => 'Card đồ họa RTX 3060 12GB'],
    ['name' => 'VGA ASUS DUAL GeForce RTX 4070 12GB', 'price' => 16500000, 'cat' => 'VGA', 'desc' => 'Card màn hình cao cấp RTX 4070'],
    ['name' => 'Ổ cứng SSD Kingston NV2 500GB PCIe Gen4 x4 NVMe', 'price' => 1100000, 'cat' => 'Ổ cứng', 'desc' => 'SSD 500GB chuẩn NVMe'],
    ['name' => 'Ổ cứng SSD Samsung 980 PRO 1TB PCIe Gen4 NVMe', 'price' => 2500000, 'cat' => 'Ổ cứng', 'desc' => 'SSD 1TB siêu tốc độ'],
    ['name' => 'Nguồn Corsair CV650 - 650W - 80 Plus Bronze', 'price' => 1350000, 'cat' => 'Nguồn', 'desc' => 'Nguồn 650W công suất thực'],
    ['name' => 'Nguồn Cooler Master MWE Gold 850 V2 - 850W', 'price' => 2800000, 'cat' => 'Nguồn', 'desc' => 'Nguồn 850W 80 Plus Gold'],
    ['name' => 'Vỏ case Xigmatek NYX 3F (3 Fan RGB)', 'price' => 650000, 'cat' => 'Vỏ case', 'desc' => 'Case Xigmatek mặt kính kèm 3 fan'],
    ['name' => 'Vỏ case NZXT H510 Flow Matte Black', 'price' => 1950000, 'cat' => 'Vỏ case', 'desc' => 'Case NZXT cao cấp thoáng khí']
];

foreach ($products as $p) {
    // Check if exists
    $stmt = $db->prepare("SELECT id FROM product WHERE name = ?");
    $stmt->execute([$p['name']]);
    if (!$stmt->fetch()) {
        $stmt = $db->prepare("INSERT INTO product (name, price, description, category_id, stock) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$p['name'], $p['price'], $p['desc'], $catIds[$p['cat']], 100]);
    }
}

echo "Seeded database with components!";
