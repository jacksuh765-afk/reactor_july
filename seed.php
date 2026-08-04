<?php
// Run with: php seed.php
// Seeds one demo account and 10 products using publicly hosted images.

$host = 'localhost';
$db   = 'market';
$user = 'root';
$pass = '';

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$sellerName = 'Market Demo Seller';
$sellerEmail = 'seller@market.test';
$sellerPassword = 'password123';

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$sellerEmail]);
$existing = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existing) {
    $userId = $existing['id'];
    echo "Seller account already exists (id=$userId), reusing it.\n";
} else {
    $hash = password_hash($sellerPassword, PASSWORD_DEFAULT);
    $token = bin2hex(random_bytes(32));
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, api_token) VALUES (?, ?, ?, ?)');
    $stmt->execute([$sellerName, $sellerEmail, $hash, $token]);
    $userId = (int)$pdo->lastInsertId();
    echo "Created seller account (id=$userId): $sellerEmail / $sellerPassword\n";
}

// tags: keywords passed to LoremFlickr (a free, keyword-aware image service)
// lock: fixes a specific cached photo per tag set so the image stays stable across reseeds
$products = [
    ['Floral Summer Sundress', 'Lightweight floral sundress, perfect for warm days out.', 39.99, 'Dresses', 25, 'dress,floral,summer', 1],
    ['Little Black Dress', 'Classic little black dress that suits any evening occasion.', 59.99, 'Dresses', 18, 'dress,black,elegant', 2],
    ['Bohemian Maxi Dress', 'Flowy bohemian maxi dress with a relaxed, breezy fit.', 48.50, 'Dresses', 20, 'dress,maxi,boho', 3],
    ['Red Cocktail Dress', 'Fitted red cocktail dress designed to turn heads.', 64.00, 'Dresses', 15, 'dress,cocktail', 4],
    ['Wrap Midi Dress', 'Flattering wrap midi dress in a soft, breathable fabric.', 45.00, 'Dresses', 22, 'dress,midi,wrap', 5],
    ['Denim Shirt Dress', 'Casual denim shirt dress with a button-front design.', 42.99, 'Dresses', 30, 'dress,denim,casual', 6],
    ['Floral Wrap Dress', 'V-neck floral wrap dress with a cinched waist.', 46.50, 'Dresses', 19, 'dress,floral', 15],
    ['Satin Evening Gown', 'Elegant satin evening gown for formal occasions.', 89.99, 'Dresses', 10, 'dress,evening,gown', 8],
    ['Polka Dot Dress', 'Retro-inspired polka dot dress with a flared skirt.', 41.00, 'Dresses', 24, 'dress,polkadot,retro', 9],
    ['Linen Shift Dress', 'Breathable linen shift dress for a relaxed everyday look.', 37.99, 'Dresses', 28, 'dress,linen,shift', 10],
];

// Reset this seller's catalog so it always matches the fixed list above.
$pdo->prepare('DELETE FROM products WHERE user_id = ?')->execute([$userId]);

$insert = $pdo->prepare(
    'INSERT INTO products (user_id, title, description, price, category, stock, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)'
);

$count = 0;
foreach ($products as [$title, $desc, $price, $category, $stock, $tags, $lock]) {
    $imageUrl = "https://loremflickr.com/600/400/$tags?lock=$lock";
    $insert->execute([$userId, $title, $desc, $price, $category, $stock, $imageUrl]);
    $count++;
    echo "Inserted: $title\n";
}

echo "Done. $count product(s) inserted for user_id=$userId.\n";
