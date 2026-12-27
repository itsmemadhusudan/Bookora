<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$users = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$buyers = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'buyer'")->fetchColumn();
$sellers = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'seller'")->fetchColumn();
$pendingSellers = (int) $pdo->query("SELECT COUNT(*) FROM seller_profiles WHERE approval_status = 'pending'")->fetchColumn();
$books = (int) $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$pendingBooks = (int) $pdo->query("SELECT COUNT(*) FROM books WHERE approval_status = 'pending'")->fetchColumn();
$orders = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$sales = (float) $pdo->query('SELECT COALESCE(SUM(grand_total),0) FROM orders')->fetchColumn();
$commission = (float) $pdo->query('SELECT COALESCE(SUM(commission_amount),0) FROM seller_orders')->fetchColumn();

$recentOrders = $pdo->query(
    'SELECT o.*, u.name AS buyer_name FROM orders o JOIN users u ON u.id = o.buyer_id ORDER BY o.created_at DESC LIMIT 6'
)->fetchAll();
$pendingSellerList = $pdo->query(
    "SELECT sp.shop_name, u.email FROM seller_profiles sp JOIN users u ON u.id = sp.user_id WHERE sp.approval_status = 'pending' LIMIT 5"
)->fetchAll();
$sellerPerformance = $pdo->query(
    'SELECT sp.shop_name, COALESCE(SUM(so.subtotal),0) AS sales
     FROM seller_profiles sp
     LEFT JOIN seller_orders so ON so.seller_id = sp.user_id
     GROUP BY sp.user_id, sp.shop_name
     ORDER BY sales DESC
     LIMIT 5'
)->fetchAll();

$months = $pdo->query(
    "SELECT DATE_FORMAT(created_at, '%b %Y') AS label, COALESCE(SUM(grand_total),0) AS total
     FROM orders
     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
     GROUP BY YEAR(created_at), MONTH(created_at)
     ORDER BY YEAR(created_at), MONTH(created_at)"
)->fetchAll();
$monthLabels = [];
$monthValues = [];
foreach ($months as $month) {
    $monthLabels[] = $month['label'];
    $monthValues[] = (float) $month['total'];
}

$statusRows = $pdo->query('SELECT order_status, COUNT(*) AS total FROM orders GROUP BY order_status')->fetchAll();
$statusLabels = [];
$statusValues = [];
foreach ($statusRows as $row) {
    $statusLabels[] = ucfirst($row['order_status']);
    $statusValues[] = (int) $row['total'];
}

$pageTitle = 'Admin Dashboard';
$pageCss = 'admin/dashboard.css';
require '../includes/dashboard-header.php';
?>
<div class="stats admin-stats">
    <div class="stat-card"><span>Total users</span><strong><?php echo $users; ?></strong></div>
    <div class="stat-card"><span>Total buyers</span><strong><?php echo $buyers; ?></strong></div>
    <div class="stat-card"><span>Total sellers</span><strong><?php echo $sellers; ?></strong></div>
    <div class="stat-card"><span>Pending sellers</span><strong><?php echo $pendingSellers; ?></strong></div>
    <div class="stat-card"><span>Total books</span><strong><?php echo $books; ?></strong></div>
    <div class="stat-card"><span>Pending books</span><strong><?php echo $pendingBooks; ?></strong></div>
    <div class="stat-card"><span>Total orders</span><strong><?php echo $orders; ?></strong></div>
    <div class="stat-card"><span>Total sales</span><strong><?php echo money($sales); ?></strong></div>
    <div class="stat-card"><span>Platform commission</span><strong><?php echo money($commission); ?></strong></div>
</div>
<div class="chart-grid">
    <div class="chart-card">
        <h2>Monthly sales</h2>
        <canvas id="salesChart" data-labels='<?php echo e(json_encode($monthLabels)); ?>' data-values='<?php echo e(json_encode($monthValues)); ?>'></canvas>
    </div>
    <div class="chart-card">
        <h2>Order status</h2>
        <canvas id="statusChart" data-labels='<?php echo e(json_encode($statusLabels)); ?>' data-values='<?php echo e(json_encode($statusValues)); ?>'></canvas>
    </div>
</div>
<div class="panel">
    <h2>Recent orders</h2>
    <div class="table-wrap">
        <table>
            <tr><th>Order</th><th>Buyer</th><th>Total</th><th>Status</th></tr>
            <?php foreach ($recentOrders as $order): ?>
                <tr>
                    <td><a href="order-details.php?id=<?php echo (int) $order['id']; ?>"><?php echo e($order['order_number']); ?></a></td>
                    <td><?php echo e($order['buyer_name']); ?></td>
                    <td><?php echo money($order['grand_total']); ?></td>
                    <td><?php status_badge($order['order_status']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<div class="panel">
    <h2>Pending seller approvals</h2>
    <?php if (!$pendingSellerList): ?>
        <p class="muted">No sellers are waiting.</p>
    <?php else: ?>
        <?php foreach ($pendingSellerList as $seller): ?>
            <p><?php echo e($seller['shop_name']); ?> · <?php echo e($seller['email']); ?></p>
        <?php endforeach; ?>
        <a class="btn btn-small" href="seller-approval.php">Review sellers</a>
    <?php endif; ?>
</div>
<div class="panel">
    <h2>Seller performance</h2>
    <div class="table-wrap">
        <table>
            <tr><th>Seller</th><th>Sales</th></tr>
            <?php foreach ($sellerPerformance as $row): ?>
                <tr>
                    <td><?php echo e($row['shop_name']); ?></td>
                    <td><?php echo money($row['sales']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
