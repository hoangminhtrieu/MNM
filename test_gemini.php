<?php
$geminiApiKey = 'YOUR_GEMINI_API_KEY';
$url = 'https://generativelanguage.googleapis.com/v1beta/models?key=' . $geminiApiKey;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
foreach ($data['models'] as $m) {
    if (strpos($m['name'], 'flash') !== false || strpos($m['name'], 'gemini') !== false) {
        if (in_array('generateContent', $m['supportedGenerationMethods'])) {
            echo $m['name'] . "\n";
        }
    }
}
