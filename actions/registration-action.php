<?php
require '../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../registration.php');
}

csrf_check();

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';
$role = $_POST['role'] ?? 'buyer';

if ($name === '' || $email === '' || $mobile === '' || $password === '') {
    set_flash('error', 'Please fill all required fields.');
    redirect('../registration.php');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Please enter a valid email.');
    redirect('../registration.php');
}
if ($password !== $confirm) {
    set_flash('error', 'Passwords do not match.');
    redirect('../registration.php');
}
if (!in_array($role, ['buyer', 'seller'], true)) {
    set_flash('error', 'Please choose buyer or seller.');
    redirect('../registration.php');
}
if ($role === 'seller' && (trim($_POST['shop_name'] ?? '') === '' || trim($_POST['shop_address'] ?? '') === '' || trim($_POST['city'] ?? '') === '' || trim($_POST['province'] ?? '') === '')) {
    set_flash('error', 'Please fill all seller shop details.');
    redirect('../registration.php');
}

$check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$check->execute([$email]);
if ($check->fetch()) {
    set_flash('error', 'This email is already registered.');
    redirect('../registration.php');
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$status = $role === 'seller' ? 'pending' : 'active';

$pdo->beginTransaction();
try {
    $insert = $pdo->prepare('INSERT INTO users (name, email, mobile, password, role, status) VALUES (?, ?, ?, ?, ?, ?)');
    $insert->execute([$name, $email, $mobile, $hash, $role, $status]);
    $userId = (int) $pdo->lastInsertId();

    if ($role === 'buyer') {
        $pdo->prepare('INSERT INTO buyer_profiles (user_id) VALUES (?)')->execute([$userId]);
        $pdo->prepare('INSERT INTO carts (buyer_id) VALUES (?)')->execute([$userId]);
    } else {
        $pdo->prepare('INSERT INTO carts (buyer_id) VALUES (?)')->execute([$userId]);
        $shop = $pdo->prepare('INSERT INTO seller_profiles (user_id, shop_name, shop_description, shop_address, city, province, approval_status) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $shop->execute([
            $userId,
            trim($_POST['shop_name']),
            trim($_POST['shop_description'] ?? ''),
            trim($_POST['shop_address']),
            trim($_POST['city']),
            trim($_POST['province']),
            'pending',
        ]);
    }

    $pdo->commit();
    set_flash('success', $role === 'seller' ? 'Seller account created. Please wait for approval.' : 'Account created. Please log in.');
    redirect('../loginpage.php');
} catch (Exception $e) {
    $pdo->rollBack();
    set_flash('error', 'Could not create the account. Please try again.');
    redirect('../registration.php');
}
