<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$sellers = $pdo->query(
    "SELECT u.id, u.name, u.email, sp.shop_name, sp.city, sp.approval_status
     FROM users u
     JOIN seller_profiles sp ON sp.user_id = u.id
     WHERE sp.approval_status = 'pending'
     ORDER BY sp.created_at DESC"
)->fetchAll();

$pageTitle = 'Seller Approval';
$pageCss = 'admin/seller-approval.css';
require '../includes/dashboard-header.php';
?>
<?php if (!$sellers): ?>
    <div class="panel empty">No sellers waiting for approval.</div>
<?php endif; ?>
<?php foreach ($sellers as $seller): ?>
    <div class="panel">
        <h2><?php echo e($seller['shop_name']); ?></h2>
        <p><?php echo e($seller['name']); ?> · <?php echo e($seller['email']); ?> · <?php echo e($seller['city']); ?></p>
        <a class="btn" href="seller-details.php?id=<?php echo (int) $seller['id']; ?>">Review seller</a>
    </div>
<?php endforeach; ?>
<?php require '../includes/dashboard-footer.php'; ?>
