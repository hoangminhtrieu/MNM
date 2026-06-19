<?php
// Script chạy 1 lần để thêm cột user_id và status vào bảng orders
require_once 'app/config/database.php';

$db = (new Database())->getConnection();

try {
    // Kiểm tra xem cột user_id đã tồn tại chưa
    $columns = $db->query("SHOW COLUMNS FROM orders LIKE 'user_id'")->fetchAll();
    if (empty($columns)) {
        $db->exec("ALTER TABLE orders ADD COLUMN user_id INT DEFAULT NULL");
        echo "✅ Đã thêm cột user_id vào bảng orders.\n";
    } else {
        echo "ℹ️ Cột user_id đã tồn tại.\n";
    }

    // Kiểm tra xem cột status đã tồn tại chưa
    $columns2 = $db->query("SHOW COLUMNS FROM orders LIKE 'status'")->fetchAll();
    if (empty($columns2)) {
        $db->exec("ALTER TABLE orders ADD COLUMN status ENUM('pending','processing','shipped','completed','cancelled') DEFAULT 'pending'");
        echo "✅ Đã thêm cột status vào bảng orders.\n";
    } else {
        echo "ℹ️ Cột status đã tồn tại.\n";
    }

    // Thêm foreign key (bọc try-catch riêng vì có thể đã tồn tại)
    try {
        $db->exec("ALTER TABLE orders ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL");
        echo "✅ Đã thêm foreign key user_id → users(id).\n";
    } catch (Exception $e) {
        echo "ℹ️ Foreign key có thể đã tồn tại.\n";
    }

    echo "\n🎉 Migration hoàn tất!\n";
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
?>
