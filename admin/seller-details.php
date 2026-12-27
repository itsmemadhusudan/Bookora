<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare(
    'SELECT u.*, sp.shop_name, sp.shop_description, sp.shop_address, sp.city, sp.province, sp.approval_status
     FROM users u
     JOIN seller_profiles sp ON sp.user_id = u.id
     WHERE u.id = ? AND u.role = ?'
);
$stmt->execute([$id, 'seller']);
$seller = $stmt->fetch();

if (!$seller) {
    set_flash('error', 'Seller not found.');
    redirect('sellers.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'approve') {
        $pdo->prepare("UPDATE seller_profiles SET approval_status = 'approved', approved_by = ?, approved_at = NOW() WHERE user_id = ?")
            ->execute([$_SESSION['user_id'], $id]);
        $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?")->execute([$id]);
        add_notification($pdo, $id, 'Seller approved', 'Your seller account is approved. You can now upload books.');
        add_audit_log($pdo, 'seller_approved', 'Approved seller ID ' . $id);
        set_flash('success', 'Seller approved.');
    }
    if ($action === 'reject') {
        $pdo->prepare("UPDATE seller_profiles SET approval_status = 'rejected', approved_by = ?, approved_at = NOW() WHERE user_id = ?")
            ->execute([$_SESSION['user_id'], $id]);
        $pdo->prepare("UPDATE users SET status = 'rejected' WHERE id = ?")->execute([$id]);
        add_notification($pdo, $id, 'Seller rejected', 'Your seller account was rejected.');
        add_audit_log($pdo, 'seller_rejected', 'Rejected seller ID ' . $id);
        set_flash('success', 'Seller rejected.');
    }
    redirect('seller-details.php?id=' . $id);
}

$pageTitle = 'Seller Details';
$pageCss = 'admin/seller-details.css';
require '../includes/dashboard-header.php';
?>
<div class="panel">
    <h2><?php echo e($seller['shop_name']); ?></h2>
    <p>Owner: <?php echo e($seller['name']); ?></p>
    <p>Email: <?php echo e($seller['email']); ?></p>
    <p>Mobile: <?php echo e($seller['mobile']); ?></p>
    <p>Address: <?php echo e($seller['shop_address']); ?>, <?php echo e($seller['city']); ?>, <?php echo e($seller['province']); ?></p>
    <p><?php echo e($seller['shop_description']); ?></p>
    <p>Status: <?php echo e($seller['approval_status']); ?></p>
    <div class="action-row">
        <form method="post"><?php csrf_field(); ?><input type="hidden" name="action" value="approve"><button class="btn" type="submit">Approve</button></form>
        <form method="post"><?php csrf_field(); ?><input type="hidden" name="action" value="reject"><button class="btn btn-outline" type="submit">Reject</button></form>
    </div>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
