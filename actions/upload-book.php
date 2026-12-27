<?php
require '../includes/bootstrap.php';
require_role('seller');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../seller/add-book.php');
}

csrf_check();

$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$categoryId = (int) ($_POST['category_id'] ?? 0);
$price = (float) ($_POST['price'] ?? 0);
$stock = (int) ($_POST['stock_quantity'] ?? 0);
$bookType = $_POST['book_type'] ?? 'new';
$condition = trim($_POST['condition_note'] ?? '');

if ($title === '' || $author === '' || $categoryId < 1 || $price <= 0 || $stock < 1) {
    set_flash('error', 'Please fill title, author, category, price, and stock.');
    redirect('../seller/add-book.php');
}
if ($bookType === 'used' && !in_array($condition, ['Excellent', 'Good', 'Fair', 'Poor'], true)) {
    set_flash('error', 'Please choose a used book condition.');
    redirect('../seller/add-book.php');
}
if (empty($_FILES['cover']['name'])) {
    set_flash('error', 'Please upload a cover image.');
    redirect('../seller/add-book.php');
}

$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$mime = mime_content_type($_FILES['cover']['tmp_name']);
if (!isset($allowed[$mime])) {
    set_flash('error', 'Cover must be a JPG, PNG, or WEBP image.');
    redirect('../seller/add-book.php');
}

$fileName = 'book-' . time() . '-' . random_int(1000, 9999) . '.' . $allowed[$mime];
move_uploaded_file($_FILES['cover']['tmp_name'], BOOKORA_UPLOAD_BOOKS . '/' . $fileName);

$insert = $pdo->prepare(
    'INSERT INTO books (seller_id, category_id, title, slug, author, publisher, isbn, edition, description, book_type, condition_note, price, original_price, stock_quantity, approval_status, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$insert->execute([
    $_SESSION['user_id'],
    $categoryId,
    $title,
    make_slug($title),
    $author,
    trim($_POST['publisher'] ?? ''),
    trim($_POST['isbn'] ?? ''),
    trim($_POST['edition'] ?? ''),
    trim($_POST['description'] ?? ''),
    $bookType,
    $bookType === 'used' ? $condition : null,
    $price,
    $_POST['original_price'] !== '' ? (float) $_POST['original_price'] : null,
    $stock,
    'pending',
    'active',
]);
$bookId = (int) $pdo->lastInsertId();
$pdo->prepare('INSERT INTO book_images (book_id, image_path, is_primary) VALUES (?, ?, 1)')
    ->execute([$bookId, 'uploads/books/' . $fileName]);

set_flash('success', 'Book uploaded and sent for approval.');
redirect('../seller/books.php');
