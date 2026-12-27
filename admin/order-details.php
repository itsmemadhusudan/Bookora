<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT o.*, u.name AS buyer_name FROM orders o JOIN users u ON u.id = o.buyer_id WHERE o.id = ?');
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('error', 'Order not found.');
    redirect('orders.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $payment = $_POST['payment_status'] ?? 'pending';
    if (in_array($payment, ['pending', 'collected'], true)) {
        $pdo->prepare('UPDATE orders SET payment_status = ? WHERE id = ?')->execute([$payment, $id]);
        set_flash('success', 'COD status updated.');
    }
    redirect('order-details.php?id=' . $id);
}

$sellerOrders = $pdo->prepare(
    'SELECT so.*, sp.shop_name FROM seller_orders so
     JOIN seller_profiles sp ON sp.user_id = so.seller_id
     WHERE so.order_id = ?'
);
$sellerOrders->execute([$id]);

$pageTitle = 'Order Details';
$pageCss = 'admin/order-details.css';
require '../includes/dashboard-header.php';
?>
<div class="panel">
    <p><strong><?php echo e($order['order_number']); ?></strong></p>
    <p>Buyer: <?php echo e($order['buyer_name']); ?></p>
    <p>Total: <?php echo money($order['grand_total']); ?></p>
    <p>Status: <?php echo e($order['order_status']); ?></p>
    <form class="cod-form" method="post">
        <?php csrf_field(); ?>
        <label>COD status</label>
        <select name="payment_status">
            <option value="pending" <?php echo $order['payment_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="collected" <?php echo $order['payment_status'] === 'collected' ? 'selected' : ''; ?>>Collected</option>
        </select>
        <button class="btn" type="submit">Save COD status</button>
    </form>
</div>
<?php foreach ($sellerOrders->fetchAll() as $sellerOrder): ?>
    <div class="panel">
        <h2><?php echo e($sellerOrder['shop_name']); ?></h2>
        <p>Status: <?php echo e($sellerOrder['order_status']); ?></p>
        <p>Commission: <?php echo money($sellerOrder['commission_amount']); ?></p>
        <p>Seller earning: <?php echo money($sellerOrder['seller_earning']); ?></p>
    </div>
<?php endforeach; ?>
<?php require '../includes/dashboard-footer.php'; ?>
