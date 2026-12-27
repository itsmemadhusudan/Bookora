<?php
require '../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../loginpage.php');
}

csrf_check();

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    set_flash('error', 'Please enter email and password.');
    redirect('../loginpage.php');
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    set_flash('error', 'Email or password is incorrect.');
    redirect('../loginpage.php');
}

if ($user['status'] === 'suspended') {
    set_flash('error', 'This account is suspended.');
    redirect('../loginpage.php');
}

session_regenerate_id(true);

if (!empty($_POST['remember'])) {
    setcookie(session_name(), session_id(), time() + (60 * 60 * 24 * 30), '/');
}
$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['name'] = $user['name'];
$_SESSION['status'] = $user['status'];

if ($user['role'] === 'seller' && $user['status'] !== 'active') {
    set_flash('error', 'Your seller account is waiting for approval or was rejected.');
    redirect('../index.php');
}

redirect('../' . dashboard_url($user['role'], $user['status']));
