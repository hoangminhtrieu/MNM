<?php
// Router cho PHP built-in server (thay thế .htaccess)
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Loại bỏ prefix /webbanhang/ nếu có để tìm file thực tế
$checkPath = $uri;
if (strpos($checkPath, '/webbanhang/') === 0) {
    $checkPath = substr($checkPath, strlen('/webbanhang'));
}

$filePath = __DIR__ . $checkPath;

// Nếu file tồn tại thật (CSS, JS, hình ảnh...) thì tự phục vụ nó
if ($checkPath !== '/' && is_file($filePath)) {
    // Xác định Content-Type
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    $mimeTypes = [
        'css'   => 'text/css',
        'js'    => 'application/javascript',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'ico'   => 'image/x-icon',
    ];
    if (isset($mimeTypes[$ext])) {
        header("Content-Type: " . $mimeTypes[$ext]);
    }
    readfile($filePath);
    exit;
}

// Loại bỏ prefix /webbanhang/ nếu có để chuyển hướng MVC
$url = $uri;
if (strpos($url, '/webbanhang/') === 0) {
    $url = substr($url, strlen('/webbanhang/'));
} elseif ($url === '/webbanhang') {
    $url = '';
} elseif ($url === '/') {
    $url = '';
} else {
    // Bỏ dấu / đầu tiên
    $url = ltrim($url, '/');
}

$_GET['url'] = $url;
require __DIR__ . '/index.php';
