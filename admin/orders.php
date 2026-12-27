<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$sql = 'SELECT o.*, u.name AS buyer_name
     FROM orders o
     JOIN users u ON u.id = o.buyer_id
     WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (o.order_number LIKE ? OR u.name LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
if (in_array($status, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'], true)) {
    $sql .= ' AND o.order_status = ?';
    $params[] = $status;
}
$sql .= ' ORDER BY o.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$pageTitle = 'Orders';
$pageCss = 'admin/orders.css';
require '../includes/dashboard-header.php';
?>
<form class="toolbar-row" method="get">
    <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search orders">
    <select name="status">
        <option value="">All statuses</option>
        <?php foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $item): ?>
            <option value="<?php echo $item; ?>" <?php echo $status === $item ? 'selected' : ''; ?>><?php echo ucfirst($item); ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-small" type="submit">Filter</button>
</form>
<div class="panel admin-orders">
    <div class="table-wrap">
        <table>
            <tr><th>Order</th><th>Buyer</th><th>Total</th><th>Status</th><th>COD</th><th></th></tr>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?php echo e($order['order_number']); ?></td>
                    <td><?php echo e($order['buyer_name']); ?></td>
                    <td><?php echo money($order['grand_total']); ?></td>
                    <td><?php status_badge($order['order_status']); ?></td>
                    <td><?php status_badge($order['payment_status']); ?></td>
                    <td><a href="order-details.php?id=<?php echo (int) $order['id']; ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
