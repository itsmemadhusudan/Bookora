<?php
require '../includes/bootstrap.php';
require_role('buyer');

$stmt = $pdo->prepare('SELECT * FROM orders WHERE buyer_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$pageTitle = 'My Orders';
$pageCss = 'buyer/my-orders.css';
require '../includes/dashboard-header.php';
?>
<div class="panel order-table">
    <?php if (!$orders): ?>
        <p class="empty">You have not placed any orders yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <tr><th>Order</th><th>Total</th><th>Status</th><th>Payment</th><th></th></tr>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo e($order['order_number']); ?></td>
                        <td><?php echo money($order['grand_total']); ?></td>
                        <td><?php status_badge($order['order_status']); ?></td>
                        <td><?php status_badge($order['payment_status']); ?></td>
                        <td><a href="order-details.php?id=<?php echo (int) $order['id']; ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
