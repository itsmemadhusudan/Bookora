<?php
require '../includes/bootstrap.php';
require_role('buyer');

$id = (int) ($_GET['id'] ?? 0);
if ($id < 1) {
    redirect('my-orders.php');
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND buyer_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('error', 'Order not found.');
    redirect('my-orders.php');
}

$sellerStmt = $pdo->prepare(
    'SELECT so.*, sp.shop_name FROM seller_orders so
     JOIN seller_profiles sp ON sp.user_id = so.seller_id
     WHERE so.order_id = ?'
);
$sellerStmt->execute([$id]);
$sellerOrders = $sellerStmt->fetchAll();

$pageTitle = 'Order Details';
$pageCss = 'buyer/order-details.css';
require '../includes/dashboard-header.php';
?>
<div class="panel detail-panel">
    <p><strong><?php echo e($order['order_number']); ?></strong></p>
    <p>Status: <?php status_badge($order['order_status']); ?></p>
    <p>Payment: Cash on Delivery (<?php echo e($order['payment_status']); ?>)</p>
    <p>Deliver to: <?php echo e($order['receiver_name']); ?>, <?php echo e($order['delivery_address']); ?>, <?php echo e($order['city']); ?></p>
    <p>Grand total: <?php echo money($order['grand_total']); ?></p>
</div>
<?php foreach ($sellerOrders as $sellerOrder): ?>
    <div class="panel detail-panel">
        <h2><?php echo e($sellerOrder['shop_name']); ?></h2>
        <p>Status: <?php status_badge($sellerOrder['order_status']); ?></p>
        <?php
        $itemStmt = $pdo->prepare('SELECT * FROM order_items WHERE seller_order_id = ?');
        $itemStmt->execute([$sellerOrder['id']]);
        foreach ($itemStmt->fetchAll() as $item):
        ?>
            <p><?php echo e($item['book_title']); ?> x <?php echo (int) $item['quantity']; ?> — <?php echo money($item['total_price']); ?></p>
        <?php endforeach; ?>
        <p>Delivery: <?php echo money($sellerOrder['delivery_charge']); ?></p>
    </div>
<?php endforeach; ?>
<?php require '../includes/dashboard-footer.php'; ?>
