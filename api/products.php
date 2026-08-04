<?php
require __DIR__ . '/config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query(
        'SELECT p.id, p.title, p.description, p.price, p.category, p.stock,
                p.image_url, p.created_at, u.name AS seller_name
         FROM products p
         JOIN users u ON u.id = p.user_id
         ORDER BY p.created_at DESC'
    );
    echo json_encode(['products' => $stmt->fetchAll()]);
    exit;
}

if ($method === 'POST') {
    $user = require_user($pdo);

    // multipart/form-data (file upload) or JSON body (image URL) are both supported.
    $isMultipart = str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data');
    $data = $isMultipart ? $_POST : json_input();

    $title = trim($data['title'] ?? '');
    $description = trim($data['description'] ?? '');
    $price = $data['price'] ?? null;
    $category = trim($data['category'] ?? '') ?: 'General';
    $stock = isset($data['stock']) && $data['stock'] !== '' ? (int)$data['stock'] : 1;
    $imageUrl = trim($data['image_url'] ?? '');

    if ($title === '' || !is_numeric($price) || (float)$price < 0) {
        http_response_code(422);
        echo json_encode(['error' => 'Title and a valid non-negative price are required']);
        exit;
    }

    if ($isMultipart && !empty($_FILES['image']['tmp_name'])) {
        $file = $_FILES['image'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            http_response_code(422);
            echo json_encode(['error' => 'Image upload failed']);
            exit;
        }
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $mime = mime_content_type($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            http_response_code(422);
            echo json_encode(['error' => 'Only JPG, PNG, WEBP, or GIF images are allowed']);
            exit;
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            http_response_code(422);
            echo json_encode(['error' => 'Image must be smaller than 5MB']);
            exit;
        }
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0777, true);
        }
        $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $filename);
        $imageUrl = UPLOAD_URL_BASE . $filename;
    }

    if ($imageUrl === '') {
        http_response_code(422);
        echo json_encode(['error' => 'Provide a product image (upload a file or paste an image URL)']);
        exit;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO products (user_id, title, description, price, category, stock, image_url)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$user['id'], $title, $description, $price, $category, $stock, $imageUrl]);

    http_response_code(201);
    echo json_encode(['id' => (int)$pdo->lastInsertId()]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
