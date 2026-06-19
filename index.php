<?php
// Bắt đầu session ở đầu file index.php
session_start();

require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/models/OrderModel.php';

$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// ===== XỬ LÝ API ROUTING =====
// URL dạng: /webbanhang/api/product hoặc /webbanhang/api/product/{id}
// URL dạng: /webbanhang/api/category
if (isset($url[0]) && strtolower($url[0]) === 'api') {
    $resource = isset($url[1]) ? ucfirst(strtolower($url[1])) : '';
    $id = isset($url[2]) && $url[2] != '' ? $url[2] : null;
    $method = $_SERVER['REQUEST_METHOD'];

    // Xác định tên controller API
    $apiControllerName = $resource . 'ApiController';
    $apiControllerFile = 'app/controllers/' . $apiControllerName . '.php';

    if (!file_exists($apiControllerFile)) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'API không tồn tại']);
        exit;
    }

    require_once $apiControllerFile;
    $apiController = new $apiControllerName();

    // Điều hướng dựa trên HTTP Method
    switch ($method) {
        case 'GET':
            if ($id) {
                // GET /api/product/{id} -> show($id)
                if (method_exists($apiController, 'show')) {
                    $apiController->show($id);
                } else {
                    http_response_code(405);
                    header('Content-Type: application/json');
                    echo json_encode(['message' => 'Method Not Allowed']);
                }
            } else {
                // GET /api/product -> index()
                $apiController->index();
            }
            break;

        case 'POST':
            // POST /api/product -> store()
            if (method_exists($apiController, 'store')) {
                $apiController->store();
            } else {
                http_response_code(405);
                header('Content-Type: application/json');
                echo json_encode(['message' => 'Method Not Allowed']);
            }
            break;

        case 'PUT':
            // PUT /api/product/{id} -> update($id)
            if ($id && method_exists($apiController, 'update')) {
                $apiController->update($id);
            } else {
                http_response_code(405);
                header('Content-Type: application/json');
                echo json_encode(['message' => 'Method Not Allowed']);
            }
            break;

        case 'DELETE':
            // DELETE /api/product/{id} -> destroy($id)
            if ($id && method_exists($apiController, 'destroy')) {
                $apiController->destroy($id);
            } else {
                http_response_code(405);
                header('Content-Type: application/json');
                echo json_encode(['message' => 'Method Not Allowed']);
            }
            break;

        default:
            http_response_code(405);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Method Not Allowed']);
            break;
    }
    exit;
}

// ===== XỬ LÝ ROUTING TRUYỀN THỐNG (MVC) =====

// Kiểm tra phần đầu tiên của URL để xác định controller
$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst($url[0]) . 'Controller' : 'DefaultController';

// Kiểm tra phần thứ hai của URL để xác định action
$action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';

// die ("controller=$controllerName - action=$action");

// Kiểm tra xem controller và action có tồn tại không
if (!file_exists('app/controllers/' . $controllerName . '.php')) {
    // Xử lý không tìm thấy controller
    die('Controller not found');
}

require_once 'app/controllers/' . $controllerName . '.php';
$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    // Xử lý không tìm thấy action
    die('Action not found');
}

// Gọi action với các tham số còn lại (nếu có)
call_user_func_array([$controller, $action], array_slice($url, 2));
?>