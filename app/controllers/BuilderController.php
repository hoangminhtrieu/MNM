<?php
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';

class BuilderController {
    private $db;
    private $productModel;

    // TODO: Thay thế bằng API KEY thật của bạn nếu muốn AI hoạt động thật
    private $geminiApiKey = 'YOUR_GEMINI_API_KEY'; 

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    public function suggestConfig() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => 'error', 'message' => 'Invalid method']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $usage = $input['usage'] ?? '';
        $budget = $input['budget'] ?? 0;

        if (empty($usage) || $budget < 1000000) {
            echo json_encode(['status' => 'error', 'message' => 'Vui lòng nhập nhu cầu và ngân sách hợp lệ.']);
            return;
        }

        // 1. Gọi AI để lấy danh sách linh kiện
        $aiResponse = $this->callGeminiAPI($usage, $budget);

        if (!$aiResponse || !isset($aiResponse['components'])) {
            // Fallback mock data nếu API lỗi hoặc chưa có API key
            $aiResponse = [
                'components' => [
                    ['type' => 'CPU', 'ai_suggestion' => 'Intel Core i5-12400F', 'estimated_price' => 3500000],
                    ['type' => 'Mainboard', 'ai_suggestion' => 'B660M', 'estimated_price' => 3000000],
                    ['type' => 'RAM', 'ai_suggestion' => '16GB DDR4 3200MHz', 'estimated_price' => 1200000],
                    ['type' => 'VGA', 'ai_suggestion' => 'RTX 3060 12GB', 'estimated_price' => 7500000],
                    ['type' => 'Ổ cứng', 'ai_suggestion' => '500GB NVMe SSD', 'estimated_price' => 1100000],
                    ['type' => 'Nguồn', 'ai_suggestion' => '650W 80 Plus Bronze', 'estimated_price' => 1300000],
                    ['type' => 'Vỏ case', 'ai_suggestion' => 'Case ATX Mid Tower', 'estimated_price' => 700000]
                ]
            ];
        }

        // 2. Đối chiếu DB
        $finalComponents = [];
        $totalPrice = 0;

        foreach ($aiResponse['components'] as $comp) {
            $matchedProduct = $this->findMatchingProduct($comp['type'], $comp['ai_suggestion'], $comp['estimated_price']);
            
            if ($matchedProduct) {
                $comp['shop_product'] = [
                    'id' => $matchedProduct['id'],
                    'name' => $matchedProduct['name'],
                    'price' => $matchedProduct['price'],
                    'image' => $matchedProduct['image']
                ];
                $totalPrice += $matchedProduct['price'];
            } else {
                $comp['shop_product'] = null;
                $totalPrice += $comp['estimated_price'];
            }
            $finalComponents[] = $comp;
        }

        echo json_encode([
            'status' => 'success',
            'components' => $finalComponents,
            'total_price' => $totalPrice
        ]);
    }

    private function findMatchingProduct($type, $suggestion, $budget) {
        // Tìm ID danh mục tương ứng
        $stmtCat = $this->db->prepare("SELECT id FROM category WHERE name LIKE ? LIMIT 1");
        $stmtCat->execute(["%$type%"]);
        $cat = $stmtCat->fetch(PDO::FETCH_ASSOC);
        
        if (!$cat) return null;

        // Tìm sản phẩm trong cùng danh mục, có giá gần nhất với ngân sách dự kiến của linh kiện
        $stmt2 = $this->db->prepare("SELECT id, name, price, image FROM product WHERE category_id = ? ORDER BY ABS(price - ?) ASC LIMIT 1");
        $stmt2->execute([$cat['id'], $budget]);
        $product = $stmt2->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            // Tính độ chênh lệch giá. 
            // Nếu sản phẩm của shop đắt hơn quá nhiều so với dự kiến của AI cho linh kiện này (chênh > 50% hoặc > 1 triệu) thì bỏ qua
            $diff = abs($product['price'] - $budget);
            $maxDiff = max(1500000, $budget * 0.6); 
            
            if ($diff <= $maxDiff) {
                return $product;
            }
            // Nếu AI ước tính linh kiện 500k nhưng shop chỉ có cái rẻ nhất 3 triệu -> Không chọn để tránh dội ngân sách
        }

        return null;
    }

    private function callGeminiAPI($usage, $budget) {
        if ($this->geminiApiKey === 'YOUR_GEMINI_API_KEY') {
            return null; // Bỏ qua nếu chưa có API KEY
        }

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . $this->geminiApiKey;

        $prompt = "Bạn là một chuyên gia tư vấn xây dựng cấu hình máy tính (PC Builder). Khách hàng có nhu cầu: '$usage'. Ngân sách tối đa: $budget VNĐ.
        Hãy đề xuất một cấu hình tối ưu nhất.
        Lưu ý TRẢ VỀ DUY NHẤT CHUỖI JSON ĐÚNG ĐỊNH DẠNG (không markdown, không giải thích thêm), cấu trúc như sau:
        {
          \"components\": [
            {\"type\": \"CPU\", \"ai_suggestion\": \"Tên CPU ngắn gọn\", \"estimated_price\": Giá tiền kiểu số nguyên},
            {\"type\": \"Mainboard\", \"ai_suggestion\": \"Tên Mainboard ngắn gọn\", \"estimated_price\": Giá tiền kiểu số nguyên},
            {\"type\": \"RAM\", \"ai_suggestion\": \"Tên RAM\", \"estimated_price\": Giá tiền kiểu số nguyên},
            {\"type\": \"VGA\", \"ai_suggestion\": \"Tên Card màn hình\", \"estimated_price\": Giá tiền kiểu số nguyên},
            {\"type\": \"Ổ cứng\", \"ai_suggestion\": \"Tên SSD/HDD\", \"estimated_price\": Giá tiền kiểu số nguyên},
            {\"type\": \"Nguồn\", \"ai_suggestion\": \"Tên Nguồn\", \"estimated_price\": Giá tiền kiểu số nguyên},
            {\"type\": \"Vỏ case\", \"ai_suggestion\": \"Tên Vỏ case\", \"estimated_price\": Giá tiền kiểu số nguyên}
          ]
        }";

        $data = [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode == 200 && $response) {
            $json = json_decode($response, true);
            if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
                $text = $json['candidates'][0]['content']['parts'][0]['text'];
                // Clean markdown code block if API returns them
                $text = str_replace(['```json', '```'], '', $text);
                return json_decode(trim($text), true);
            }
        }

        return null;
    }

    public function addBatchToCart() {
        session_start();
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => 'error', 'message' => 'Invalid method']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $productIds = $input['product_ids'] ?? [];

        if (empty($productIds)) {
            echo json_encode(['status' => 'error', 'message' => 'Không có sản phẩm nào để thêm']);
            return;
        }

        // Xác định session key
        if (isset($_SESSION['user'])) {
            $userId = $_SESSION['user']['id'];
            $cartKey = 'cart_user_' . $userId;
        } else {
            $cartKey = 'cart_guest';
        }

        if (!isset($_SESSION[$cartKey])) {
            $_SESSION[$cartKey] = [];
        }

        foreach ($productIds as $pid) {
            $pid = (int)$pid;
            $stmt = $this->db->prepare("SELECT price FROM product WHERE id = ?");
            $stmt->execute([$pid]);
            $prod = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($prod) {
                if (isset($_SESSION[$cartKey][$pid])) {
                    $_SESSION[$cartKey][$pid]['quantity'] += 1;
                } else {
                    $_SESSION[$cartKey][$pid] = [
                        'quantity' => 1,
                        'price' => $prod['price']
                    ];
                }
            }
        }

        echo json_encode(['status' => 'success']);
    }
}
