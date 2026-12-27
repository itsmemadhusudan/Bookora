<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$buyers = $pdo->query("SELECT id, name, email, mobile, status, created_at FROM users WHERE role = 'buyer' ORDER BY created_at DESC")->fetchAll();

$pageTitle = 'Buyers';
$pageCss = 'admin/buyers.css';
require '../includes/dashboard-header.php';
?>
<div class="panel">
    <table>
        <tr><th>Name</th><th>Email</th><th>Mobile</th><th>Status</th></tr>
        <?php foreach ($buyers as $buyer): ?>
            <tr>
                <td><?php echo e($buyer['name']); ?></td>
                <td><?php echo e($buyer['email']); ?></td>
                <td><?php echo e($buyer['mobile']); ?></td>
                <td><?php echo e($buyer['status']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
