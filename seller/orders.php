<?php
require '../includes/bootstrap.php';
require_role('seller');

$stmt = $pdo->prepare(
    'SELECT so.*, o.order_number, o.created_at AS order_date
     FROM seller_orders so
     JOIN orders o ON o.id = so.order_id
     WHERE so.seller_id = ?
     ORDER BY so.created_at DESC'
);
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$pageTitle = 'Seller Orders';
$pageCss = 'seller/orders.css';
require '../includes/dashboard-header.php';
?>
<div class="panel orders-wrap">
    <?php if (!$orders): ?>
        <p class="empty">No orders yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <tr><th>Order</th><th>Subtotal</th><th>Earning</th><th>Status</th><th></th></tr>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo e($order['order_number']); ?></td>
                        <td><?php echo money($order['subtotal']); ?></td>
                        <td><?php echo money($order['seller_earning']); ?></td>
                        <td><?php status_badge($order['order_status']); ?></td>
                        <td><a href="order-details.php?id=<?php echo (int) $order['id']; ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
