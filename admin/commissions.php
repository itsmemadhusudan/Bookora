<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$rows = $pdo->query(
    'SELECT so.*, o.order_number, sp.shop_name
     FROM seller_orders so
     JOIN orders o ON o.id = so.order_id
     JOIN seller_profiles sp ON sp.user_id = so.seller_id
     ORDER BY so.created_at DESC'
)->fetchAll();
$total = (float) $pdo->query('SELECT COALESCE(SUM(commission_amount),0) FROM seller_orders')->fetchColumn();

$pageTitle = 'Commissions';
$pageCss = 'admin/commissions.css';
require '../includes/dashboard-header.php';
?>
<div class="panel">
    <p>Total commission: <strong><?php echo money($total); ?></strong></p>
    <p>Default rate: <?php echo e(get_setting($pdo, 'commission_percent', '10')); ?>%</p>
    <a href="settings.php">Change default commission</a>
</div>
<div class="panel">
    <table>
        <tr><th>Order</th><th>Seller</th><th>Commission</th><th>Earning</th></tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?php echo e($row['order_number']); ?></td>
                <td><?php echo e($row['shop_name']); ?></td>
                <td><?php echo money($row['commission_amount']); ?></td>
                <td><?php echo money($row['seller_earning']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
