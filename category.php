<?php
require 'includes/bootstrap.php';

$slug = trim($_GET['slug'] ?? '');
$stmt = $pdo->prepare('SELECT * FROM categories WHERE slug = ? AND status = 1');
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    redirect('404.php');
}

redirect('bookingpage.php?category_id=' . (int) $category['id']);
