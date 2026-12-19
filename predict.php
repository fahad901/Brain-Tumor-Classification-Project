<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function json_fail(int $code, string $message): never
{
    http_response_code($code);
    echo json_encode(['error' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_fail(405, 'Use POST for MRI prediction.');
}
if (!hash_equals(csrf(), $_SERVER['HTTP_X_CSRF'] ?? '')) {
    json_fail(419, 'Session expired. Refresh the scanner and try again.');
}
if (!isset($_FILES['image']) || !is_array($_FILES['image'])) {
    json_fail(400, 'Choose an MRI image first.');
}
$file = $_FILES['image'];
if ($file['error'] !== UPLOAD_ERR_OK || (int) $file['size'] <= 0 || (int) $file['size'] > 10 * 1048576) {
    json_fail(400, 'Choose a JPG or PNG image up to 10 MB. Check PHP upload limits.');
}
if (!is_uploaded_file($file['tmp_name'])) {
    json_fail(400, 'Invalid upload.');
}
$details = @getimagesize($file['tmp_name']);
if (!$details || !in_array($details['mime'] ?? '', ['image/jpeg', 'image/png'], true) || $details[0] * $details[1] > 20000000) {
    json_fail(400, 'Only JPG and PNG MRI images under 20 megapixels are supported.');
}

function request_prediction(string $path, string $mime): array
{
    if (!extension_loaded('curl')) {
        json_fail(503, 'PHP cURL is disabled. Enable it in XAMPP php.ini and restart Apache.');
    }
    $client = curl_init(getenv('NEURO_MODEL_URL') ?: 'http://127.0.0.1:5000/predict');
    curl_setopt_array($client, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => ['image' => new CURLFile($path, $mime, 'scan.jpg')],
    ]);
    $response = curl_exec($client);
    $status = (int) curl_getinfo($client, CURLINFO_HTTP_CODE);
    curl_close($client);
    if ($response === false) {
        json_fail(503, 'Python model service offline. Start start-model-api.bat, then refresh.');
    }
    $data = json_decode($response, true);
    if (!is_array($data)) {
        json_fail(502, 'Python returned an invalid response. Check the Python terminal.');
    }
    if ($status < 200 || $status >= 300) {
        json_fail($status === 503 ? 503 : 422, (string) ($data['error'] ?? 'Python model service error.'));
    }
    $labels = ['glioma', 'meningioma', 'notumor', 'pituitary'];
    if (($data['demo'] ?? null) !== false || !isset($data['label'], $data['confidence'], $data['probs'])
        || !in_array($data['label'], $labels, true) || !is_numeric($data['confidence'])
        || $data['confidence'] < 0 || $data['confidence'] > 1 || !is_array($data['probs'])) {
        json_fail(502, 'AI output failed validation. Check Python configuration.');
    }
    $sum = 0.0;
    foreach ($labels as $label) {
        if (!isset($data['probs'][$label]) || !is_numeric($data['probs'][$label])
            || $data['probs'][$label] < 0 || $data['probs'][$label] > 1) {
            json_fail(502, 'AI returned incomplete classification scores.');
        }
        $sum += (float) $data['probs'][$label];
    }
    if (abs($sum - 1.0) > 0.002) {
        json_fail(502, 'AI returned invalid classification probabilities.');
    }
    return $data;
}

$result = request_prediction($file['tmp_name'], $details['mime']);
if (user()) {
    try {
        // Only the filename and numeric scores are saved; never the uploaded MRI pixels.
        $safeFilename = substr(str_replace(['/', '\\'], '_', $file['name'] ?? 'scan.jpg'), 0, 120);
        db()->prepare('INSERT INTO model_results (user_id, filename, label, confidence, probs, model_version) VALUES (?, ?, ?, ?, ?, ?)')
          ->execute([
              (int) user()['id'], $safeFilename, $result['label'], (float) $result['confidence'],
              json_encode($result['probs'], JSON_THROW_ON_ERROR),
              substr((string) ($result['model_version'] ?? 'NeuroLink-CNN V3'), 0, 60),
          ]);
        $result['saved_to_history'] = true;
    } catch (Throwable $error) {
        error_log('History save failed: ' . $error->getMessage());
        $result['warning'] = 'Prediction worked, but MySQL history could not be saved. Visit setup.php.';
        $result['saved_to_history'] = false;
    }
} else {
    $result['saved_to_history'] = false;
}
echo json_encode($result);
