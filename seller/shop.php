<?php
require '../includes/bootstrap.php';
require_role('seller');

$sellerId = (int) $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM seller_profiles WHERE user_id = ?');
$stmt->execute([$sellerId]);
$shop = $stmt->fetch();

$bookCount = $pdo->prepare('SELECT COUNT(*) FROM books WHERE seller_id = ?');
$bookCount->execute([$sellerId]);
$books = (int) $bookCount->fetchColumn();

$pageTitle = 'My Shop';
$pageCss = 'seller/profile.css';
require '../includes/dashboard-header.php';
?>
<div class="panel">
    <h2><?php echo e($shop['shop_name']); ?></h2>
    <p><?php status_badge($shop['approval_status']); ?></p>
    <p><?php echo e($shop['shop_description']); ?></p>
    <p><?php echo e($shop['shop_address']); ?>, <?php echo e($shop['city']); ?>, <?php echo e($shop['province']); ?></p>
    <p>Books listed: <?php echo $books; ?></p>
    <a class="btn" href="profile.php">Edit shop profile</a>
    <a class="btn btn-outline" href="books.php">Manage books</a>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
