<?php
// Create demo sellers, a buyer, and approved books for local testing
require dirname(__DIR__) . '/config/db.php';

function upsert_user($pdo, $name, $email, $mobile, $password, $role, $status)
{
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $row = $stmt->fetch();
    $hash = password_hash($password, PASSWORD_DEFAULT);

    if ($row) {
        $pdo->prepare('UPDATE users SET name = ?, mobile = ?, password = ?, role = ?, status = ? WHERE id = ?')
            ->execute([$name, $mobile, $hash, $role, $status, $row['id']]);
        return (int) $row['id'];
    }

    $pdo->prepare('INSERT INTO users (name, email, mobile, password, role, status) VALUES (?, ?, ?, ?, ?, ?)')
        ->execute([$name, $email, $mobile, $hash, $role, $status]);
    return (int) $pdo->lastInsertId();
}

function make_cover($fileName, $label, $color)
{
    $path = dirname(__DIR__) . '/uploads/books/' . $fileName;
    $image = imagecreatetruecolor(400, 560);
    $bg = imagecolorallocate($image, $color[0], $color[1], $color[2]);
    $ink = imagecolorallocate($image, 246, 241, 231);
    imagefilledrectangle($image, 0, 0, 400, 560, $bg);
    imagestring($image, 5, 40, 250, $label, $ink);
    imagepng($image, $path);
    imagedestroy($image);
    return 'uploads/books/' . $fileName;
}

$sellerA = upsert_user($pdo, 'Asha Books', 'seller1@bookora.local', '9800000001', 'seller123', 'seller', 'active');
$sellerB = upsert_user($pdo, 'Himal Books', 'seller2@bookora.local', '9800000002', 'seller123', 'seller', 'active');
$buyer = upsert_user($pdo, 'Demo Buyer', 'buyer@bookora.local', '9800000003', 'buyer123', 'buyer', 'active');

$pdo->prepare('INSERT IGNORE INTO seller_profiles (user_id, shop_name, shop_description, shop_address, city, province, approval_status, approved_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())')
    ->execute([$sellerA, 'Asha Book House', 'Programming and college books', 'New Road', 'Kathmandu', 'Bagmati', 'approved']);
$pdo->prepare('INSERT IGNORE INTO seller_profiles (user_id, shop_name, shop_description, shop_address, city, province, approval_status, approved_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())')
    ->execute([$sellerB, 'Himalayan Reads', 'Novels and exam books', 'Lakeside', 'Pokhara', 'Gandaki', 'approved']);

$checkBuyer = $pdo->prepare('SELECT id FROM buyer_profiles WHERE user_id = ?');
$checkBuyer->execute([$buyer]);
if (!$checkBuyer->fetch()) {
    $pdo->prepare('INSERT INTO buyer_profiles (user_id) VALUES (?)')->execute([$buyer]);
}
$checkCart = $pdo->prepare('SELECT id FROM carts WHERE buyer_id = ?');
$checkCart->execute([$buyer]);
if (!$checkCart->fetch()) {
    $pdo->prepare('INSERT INTO carts (buyer_id) VALUES (?)')->execute([$buyer]);
}

$books = [
    [$sellerA, 1, 'PHP Basics', 'Hari Sharma', 'new', null, 500, 8, 'A friendly PHP starter book.', [196, 92, 38]],
    [$sellerA, 9, 'College Physics', 'Sita Rai', 'used', 'Good', 700, 3, 'Used college physics textbook.', [47, 111, 78]],
    [$sellerB, 7, 'Mountain Tales', 'Nabin Thapa', 'new', null, 450, 6, 'A collection of short novels.', [31, 36, 48]],
    [$sellerB, 10, 'Loksewa Guide', 'Mina KC', 'used', 'Fair', 900, 2, 'Used competitive exam guide.', [201, 162, 39]],
];

foreach ($books as $index => $book) {
    $stmt = $pdo->prepare('SELECT id FROM books WHERE title = ? AND seller_id = ?');
    $stmt->execute([$book[2], $book[0]]);
    if ($stmt->fetch()) {
        continue;
    }

    $pdo->prepare(
        'INSERT INTO books (seller_id, category_id, title, slug, author, description, book_type, condition_note, price, stock_quantity, approval_status, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    )->execute([$book[0], $book[1], $book[2], strtolower(str_replace(' ', '-', $book[2])), $book[3], $book[8], $book[4], $book[5], $book[6], $book[7], 'approved', 'active']);

    $bookId = (int) $pdo->lastInsertId();
    $cover = make_cover('demo-' . ($index + 1) . '.png', $book[2], $book[9]);
    $pdo->prepare('INSERT INTO book_images (book_id, image_path, is_primary) VALUES (?, ?, 1)')->execute([$bookId, $cover]);
}

echo "Demo data ready.\n";
echo "Seller 1: seller1@bookora.local / seller123\n";
echo "Seller 2: seller2@bookora.local / seller123\n";
echo "Buyer: buyer@bookora.local / buyer123\n";
