<?php
// Script tạo bảng users và tài khoản admin mặc định
require_once 'app/config/database.php';

$db = (new Database())->getConnection();

// Tạo bảng users
$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
echo "Table 'users' created successfully.\n";

// Tạo tài khoản admin mặc định (mật khẩu: admin123)
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $db->prepare("INSERT IGNORE INTO users (username, email, password, fullname, role) VALUES (?, ?, ?, ?, ?)");
$stmt->execute(['admin', 'admin@minhtrieupc.com', $hash, 'Admin MinhTrieu', 'admin']);
echo "Admin account created (username: admin, password: admin123)\n";
echo "Hash: $hash\n";
echo "Done!\n";
?>
