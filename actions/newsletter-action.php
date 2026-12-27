<?php
require '../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../index.php');
}

csrf_check();
$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Please enter a valid email.');
    redirect('../index.php');
}

try {
    $pdo->prepare('INSERT INTO newsletter_subscribers (email) VALUES (?)')->execute([$email]);
    set_flash('success', 'You are subscribed to Bookora updates.');
} catch (Exception $e) {
    set_flash('success', 'This email is already subscribed.');
}

redirect('../index.php');
