<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (!extension_loaded('curl')) {
    echo json_encode(['service_online' => false, 'model_loaded' => false]);
    exit;
}
$h = curl_init('http://127.0.0.1:5000/health');
curl_setopt_array($h, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 1, CURLOPT_TIMEOUT => 2]);
$text = curl_exec($h);
$code = (int) curl_getinfo($h, CURLINFO_HTTP_CODE);
curl_close($h);
$health = $text !== false && $code === 200 ? json_decode($text, true) : null;
echo json_encode([
    'service_online' => is_array($health),
    'model_loaded' => is_array($health) && ($health['model_loaded'] ?? false) === true,
    'model_version' => 'NeuroLink-CNN V3',
]);
