<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_input();
$email = trim(strtolower($data['email'] ?? ''));
$password = $data['password'] ?? '';

$stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid email or password']);
    exit;
}

$token = bin2hex(random_bytes(32));
$stmt = $pdo->prepare('UPDATE users SET api_token = ? WHERE id = ?');
$stmt->execute([$token, $user['id']]);

echo json_encode([
    'user' => ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']],
    'token' => $token,
]);
