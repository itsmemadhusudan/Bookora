<?php
require 'includes/bootstrap.php';
require_shopper();

$orderNumber = trim($_GET['order'] ?? '');
$stmt = $pdo->prepare('SELECT * FROM orders WHERE order_number = ? AND buyer_id = ?');
$stmt->execute([$orderNumber, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect(shop_orders_url());
}

$pageTitle = 'Order confirmed';
$pageCss = 'order-confirmation.css';
require 'includes/header.php';
?>
<div class="container">
    <div class="card confirm-box">
        <h1>Order placed</h1>
        <p>Thank you. Your cash on delivery order is confirmed.</p>
        <p><strong><?php echo e($order['order_number']); ?></strong></p>
        <p>Grand total: <?php echo money($order['grand_total']); ?></p>
        <a class="btn" href="<?php echo e(shop_orders_url()); ?>">View my orders</a>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
