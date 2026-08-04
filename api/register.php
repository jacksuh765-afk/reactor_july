<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_input();
$name = trim($data['name'] ?? '');
$email = trim(strtolower($data['email'] ?? ''));
$password = $data['password'] ?? '';

if ($name === '' || $email === '' || strlen($password) < 6) {
    http_response_code(422);
    echo json_encode(['error' => 'Name, email, and a password of at least 6 characters are required']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['error' => 'Invalid email address']);
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['error' => 'An account with that email already exists']);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$token = bin2hex(random_bytes(32));

$stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, api_token) VALUES (?, ?, ?, ?)');
$stmt->execute([$name, $email, $hash, $token]);

echo json_encode([
    'user' => ['id' => (int)$pdo->lastInsertId(), 'name' => $name, 'email' => $email],
    'token' => $token,
]);
