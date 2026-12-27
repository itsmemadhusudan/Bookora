<?php
require '../includes/bootstrap.php';
require_shopper();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../cart.php');
}

csrf_check();

$buyerId = (int) $_SESSION['user_id'];
$cartId = get_or_create_cart($pdo, $buyerId);
$bookId = (int) ($_POST['book_id'] ?? 0);
$qty = max(1, (int) ($_POST['quantity'] ?? 1));

$bookStmt = $pdo->prepare('SELECT stock_quantity FROM books WHERE id = ?');
$bookStmt->execute([$bookId]);
$book = $bookStmt->fetch();

if ($book) {
    $qty = min($qty, (int) $book['stock_quantity']);
    $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE cart_id = ? AND book_id = ?')->execute([$qty, $cartId, $bookId]);
    set_flash('success', 'Cart updated.');
}

redirect('../cart.php');
