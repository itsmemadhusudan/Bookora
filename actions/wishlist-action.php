<?php
require '../includes/bootstrap.php';
require_shopper();

$wishlistPage = (($_SESSION['role'] ?? '') === 'seller') ? '../seller/wishlist.php' : '../buyer/wishlist.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($wishlistPage);
}

csrf_check();

$buyerId = (int) $_SESSION['user_id'];
$bookId = (int) ($_POST['book_id'] ?? 0);
$action = $_POST['action'] ?? 'add';

if ($action === 'remove') {
    $pdo->prepare('DELETE FROM wishlists WHERE buyer_id = ? AND book_id = ?')->execute([$buyerId, $bookId]);
    set_flash('success', 'Book removed from wishlist.');
    redirect($wishlistPage);
}

$check = $pdo->prepare('SELECT id FROM wishlists WHERE buyer_id = ? AND book_id = ?');
$check->execute([$buyerId, $bookId]);
if (!$check->fetch()) {
    $pdo->prepare('INSERT INTO wishlists (buyer_id, book_id) VALUES (?, ?)')->execute([$buyerId, $bookId]);
}

set_flash('success', 'Book saved to wishlist.');
redirect('../book-details.php?id=' . $bookId);
