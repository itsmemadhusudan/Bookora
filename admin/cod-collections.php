<?php
require '../includes/bootstrap.php';
require_role('superadmin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $orderId = (int) ($_POST['order_id'] ?? 0);
    $pdo->prepare("UPDATE orders SET payment_status = 'collected' WHERE id = ?")->execute([$orderId]);
    add_audit_log($pdo, 'cod_collected', 'Marked order ' . $orderId . ' as COD collected');
    set_flash('success', 'COD marked as collected.');
    redirect('cod-collections.php');
}

$orders = $pdo->query(
    'SELECT o.*, u.name AS buyer_name
     FROM orders o
     JOIN users u ON u.id = o.buyer_id
     ORDER BY o.created_at DESC'
)->fetchAll();

$pageTitle = 'COD Collections';
$pageCss = 'admin/cod-collections.css';
require '../includes/dashboard-header.php';
?>
<div class="panel">
    <table>
        <tr><th>Order</th><th>Buyer</th><th>Amount</th><th>Status</th><th></th></tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?php echo e($order['order_number']); ?></td>
                <td><?php echo e($order['buyer_name']); ?></td>
                <td><?php echo money($order['grand_total']); ?></td>
                <td><?php echo e($order['payment_status']); ?></td>
                <td>
                    <?php if ($order['payment_status'] !== 'collected'): ?>
                        <form method="post">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="order_id" value="<?php echo (int) $order['id']; ?>">
                            <button class="btn btn-small" type="submit">Mark collected</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
