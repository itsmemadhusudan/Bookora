<?php
require '../includes/bootstrap.php';
require_role('seller');

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare(
    'SELECT so.*, o.order_number, o.receiver_name, o.receiver_mobile, o.delivery_address, o.city, o.province
     FROM seller_orders so
     JOIN orders o ON o.id = so.order_id
     WHERE so.id = ? AND so.seller_id = ?'
);
$stmt->execute([$id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('error', 'Order not found.');
    redirect('orders.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $status = $_POST['order_status'] ?? '';
    $allowed = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    if (in_array($status, $allowed, true)) {
        $pdo->prepare('UPDATE seller_orders SET order_status = ? WHERE id = ? AND seller_id = ?')
            ->execute([$status, $id, $_SESSION['user_id']]);
        refresh_parent_order_status($pdo, $order['order_id']);
        set_flash('success', 'Order status updated.');
    }
    redirect('order-details.php?id=' . $id);
}

$items = $pdo->prepare('SELECT * FROM order_items WHERE seller_order_id = ?');
$items->execute([$id]);
$orderItems = $items->fetchAll();

$pageTitle = 'Seller Order Details';
$pageCss = 'seller/order-details.css';
require '../includes/dashboard-header.php';
?>
<div class="panel">
    <p><strong><?php echo e($order['order_number']); ?></strong></p>
    <p>Buyer: <?php echo e($order['receiver_name']); ?> (<?php echo e($order['receiver_mobile']); ?>)</p>
    <p><?php echo e($order['delivery_address']); ?>, <?php echo e($order['city']); ?>, <?php echo e($order['province']); ?></p>
    <?php foreach ($orderItems as $item): ?>
        <p><?php echo e($item['book_title']); ?> x <?php echo (int) $item['quantity']; ?> — <?php echo money($item['total_price']); ?></p>
    <?php endforeach; ?>
    <p>Commission: <?php echo money($order['commission_amount']); ?></p>
    <p>Your earning: <?php echo money($order['seller_earning']); ?></p>
    <form class="status-form" method="post">
        <?php csrf_field(); ?>
        <label>Update status</label>
        <select name="order_status">
            <?php foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status): ?>
                <option value="<?php echo $status; ?>" <?php echo $order['order_status'] === $status ? 'selected' : ''; ?>><?php echo ucfirst($status); ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Save status</button>
    </form>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
