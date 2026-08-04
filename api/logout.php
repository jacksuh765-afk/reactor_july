<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$user = require_user($pdo);
$stmt = $pdo->prepare('UPDATE users SET api_token = NULL WHERE id = ?');
$stmt->execute([$user['id']]);

echo json_encode(['ok' => true]);
