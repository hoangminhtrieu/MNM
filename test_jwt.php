<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'app/utils/JWTHandler.php';
$jwtHandler = new JWTHandler();
$token = $jwtHandler->encode([
    'id' => 1,
    'username' => 'admin'
]);
echo "Token: " . $token;
