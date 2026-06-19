<?php
require_once 'vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTHandler {
    private $secretKey;

    public function __construct($secretKey = 'my_super_secret_key_for_jwt_auth_1234567890') {
        $this->secretKey = $secretKey;
    }

    public function encode($data) {
        $issuedAt = time();
        $expire = $issuedAt + 3600; // 1 hour expiration
        $payload = array(
            "iat" => $issuedAt,
            "exp" => $expire,
            "data" => $data
        );
        return JWT::encode($payload, $this->secretKey, 'HS256');
    }

    public function decode($jwt) {
        try {
            $decoded = JWT::decode($jwt, new Key($this->secretKey, 'HS256'));
            return (array) $decoded->data;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>
