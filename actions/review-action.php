<?php
require '../includes/bootstrap.php';
require_shopper();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../bookingpage.php');
}

csrf_check();

$bookId = (int) ($_POST['book_id'] ?? 0);
$rating = (int) ($_POST['rating'] ?? 0);
$comment = trim($_POST['comment'] ?? '');

if ($bookId < 1 || $rating < 1 || $rating > 5 || $comment === '') {
    set_flash('error', 'Please add a rating and comment.');
    redirect('../bookingdetailpage.php?id=' . $bookId);
}

$pdo->prepare('INSERT INTO reviews (book_id, buyer_id, rating, comment) VALUES (?, ?, ?, ?)')
    ->execute([$bookId, $_SESSION['user_id'], $rating, $comment]);

set_flash('success', 'Thank you for your review.');
redirect('../bookingdetailpage.php?id=' . $bookId);
