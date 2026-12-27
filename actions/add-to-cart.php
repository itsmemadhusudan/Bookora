<?php
require '../includes/bootstrap.php';
require_shopper();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../books.php');
}

csrf_check();

$buyerId = (int) $_SESSION['user_id'];
$cartId = get_or_create_cart($pdo, $buyerId);
$bookId = (int) ($_POST['book_id'] ?? 0);
$quantity = max(1, (int) ($_POST['quantity'] ?? 1));

$bookStmt = $pdo->prepare(
    "SELECT b.* FROM books b
     JOIN users u ON u.id = b.seller_id
     JOIN seller_profiles sp ON sp.user_id = b.seller_id
     WHERE b.id = ? AND b.approval_status = 'approved' AND b.status = 'active'
       AND u.status = 'active' AND sp.approval_status = 'approved'"
);
$bookStmt->execute([$bookId]);
$book = $bookStmt->fetch();

if ($book && (int) $book['seller_id'] === $buyerId) {
    set_flash('error', 'You cannot buy your own book.');
} elseif ($book && (int) $book['stock_quantity'] > 0) {
    $itemStmt = $pdo->prepare('SELECT * FROM cart_items WHERE cart_id = ? AND book_id = ?');
    $itemStmt->execute([$cartId, $bookId]);
    $item = $itemStmt->fetch();

    if ($item) {
        $newQty = min((int) $item['quantity'] + $quantity, (int) $book['stock_quantity']);
        $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ?')->execute([$newQty, $item['id']]);
    } else {
        $newQty = min($quantity, (int) $book['stock_quantity']);
        $pdo->prepare('INSERT INTO cart_items (cart_id, book_id, quantity) VALUES (?, ?, ?)')->execute([$cartId, $bookId, $newQty]);
    }
    set_flash('success', 'Book added to cart.');
} else {
    set_flash('error', 'This book cannot be added to the cart.');
}

redirect('../cart.php');
