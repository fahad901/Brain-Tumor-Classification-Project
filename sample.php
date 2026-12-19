<?php
declare(strict_types=1);
header("Content-Type: application/json");
require __DIR__ . "/../src/database.php";
try {
    $pdo = db();
    $row = $pdo
        ->query("SELECT name, image FROM samples ORDER BY id LIMIT 1")
        ->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        http_response_code(404);
        echo '{"error":"no sample"}';
        exit();
    }
    echo json_encode($row);
} catch (Throwable $e) {
    http_response_code(500);
    echo '{"error":"database unavailable"}';
}
