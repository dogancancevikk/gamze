<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

$configFile = __DIR__ . '/config.php';
if (!file_exists($configFile)) {
    die(json_encode(['error' => 'config.php bulunamadı. config.example.php dosyasını kopyalayın.']));
}
$config = require $configFile;
$apiKey = trim($config['gemini_api_key'] ?? '');

if (empty($apiKey)) {
    die(json_encode(['error' => 'API anahtarı yapılandırılmamış.']));
}

$input = json_decode(file_get_contents('php://input'), true);
$gamze_message = $input['message'] ?? ($_POST['message'] ?? '');

if (empty($gamze_message)) {
    die(json_encode(['error' => 'Mesaj alınamadı.']));
}

$prompt = "Sen sakinleştirici, şefkatli bir yapay zeka yaşam koçusun. Karşındaki kadının adı Gamze. O seninle konuşuyor. Ona çok kısa (1-2 cümle), doğal bir konuşma diliyle, rahatlatıcı ve güvende hissettirecek Türkçe bir cevap ver. Asla liste veya uzun paragraf yapma. Gamze dedi ki: " . $gamze_message;

$apiHost = 'generativelanguage.googleapis.com';
$googleIP = gethostbyname($apiHost);
$url = "https://" . $apiHost . "/v1beta/models/gemini-2.0-flash:generateContent?key=" . $apiKey;

$requestData = ["contents" => [["parts" => [["text" => $prompt]]]]];

$ch = curl_init();
$resolve = [sprintf("%s:443:%s", $apiHost, $googleIP)];
curl_setopt($ch, CURLOPT_RESOLVE, $resolve);
curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
curl_setopt($ch, CURLOPT_DNS_USE_GLOBAL_CACHE, false);
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

$resp = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    die(json_encode(['ai_response' => 'Bağlantı kurulamadı. Derin bir nefes al, yanındayım.', 'error' => $err]));
}

if ($http_code !== 200) {
    die(json_encode(['ai_response' => 'Servis geçici olarak yanıt vermiyor. Seni dinliyorum.', 'details' => json_decode($resp)]));
}

$json = json_decode($resp, true);
if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
    $text = $json['candidates'][0]['content']['parts'][0]['text'];
    $text = str_replace(['```json', '```html', '```'], '', $text);
    echo json_encode(['ai_response' => trim($text)]);
} else {
    echo json_encode(['ai_response' => 'Şu an cevap oluşturamıyorum ama buradayım, güvendesin.']);
}
