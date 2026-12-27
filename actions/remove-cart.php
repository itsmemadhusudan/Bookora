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

$pdo->prepare('DELETE FROM cart_items WHERE cart_id = ? AND book_id = ?')->execute([$cartId, $bookId]);
set_flash('success', 'Book removed from cart.');
redirect('../cart.php');
