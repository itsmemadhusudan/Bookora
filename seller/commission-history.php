<?php
require '../includes/bootstrap.php';
require_role('seller');

$stmt = $pdo->prepare(
    'SELECT so.*, o.order_number
     FROM seller_orders so
     JOIN orders o ON o.id = so.order_id
     WHERE so.seller_id = ?
     ORDER BY so.created_at DESC'
);
$stmt->execute([$_SESSION['user_id']]);
$rows = $stmt->fetchAll();

$pageTitle = 'Commission History';
$pageCss = 'seller/commission-history.css';
require '../includes/dashboard-header.php';
?>
<div class="panel">
    <table>
        <tr><th>Order</th><th>Subtotal</th><th>Rate</th><th>Commission</th><th>Earning</th></tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?php echo e($row['order_number']); ?></td>
                <td><?php echo money($row['subtotal']); ?></td>
                <td><?php echo e($row['commission_percent']); ?>%</td>
                <td><?php echo money($row['commission_amount']); ?></td>
                <td><?php echo money($row['seller_earning']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
