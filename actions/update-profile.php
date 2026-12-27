<?php
require '../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../profile.php');
}

csrf_check();

$userId = (int) $_SESSION['user_id'];
$name = trim($_POST['name'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($name === '' || $mobile === '') {
    set_flash('error', 'Name and mobile are required.');
    redirect('../profile.php');
}
if ($password !== '' && $password !== $confirm) {
    set_flash('error', 'Passwords do not match.');
    redirect('../profile.php');
}

$pdo->prepare('UPDATE users SET name = ?, mobile = ? WHERE id = ?')->execute([$name, $mobile, $userId]);
if ($password !== '') {
    $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $userId]);
}

if (!empty($_FILES['profile_image']['name']) && ($_SESSION['role'] ?? '') === 'buyer') {
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = mime_content_type($_FILES['profile_image']['tmp_name']);
    if (isset($allowed[$mime])) {
        $fileName = 'profile-' . $userId . '-' . time() . '.' . $allowed[$mime];
        move_uploaded_file($_FILES['profile_image']['tmp_name'], BOOKORA_UPLOAD_PROFILES . '/' . $fileName);
        $pdo->prepare('UPDATE buyer_profiles SET profile_image = ? WHERE user_id = ?')
            ->execute(['uploads/profile-images/' . $fileName, $userId]);
    }
}

$_SESSION['name'] = $name;
set_flash('success', 'Profile updated.');
redirect('../profile.php');
