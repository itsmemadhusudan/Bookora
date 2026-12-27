<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$sales = (float) $pdo->query('SELECT COALESCE(SUM(grand_total),0) FROM orders')->fetchColumn();
$commission = (float) $pdo->query('SELECT COALESCE(SUM(commission_amount),0) FROM seller_orders')->fetchColumn();
$orders = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$collected = (float) $pdo->query("SELECT COALESCE(SUM(grand_total),0) FROM orders WHERE payment_status = 'collected'")->fetchColumn();

$sellerSales = $pdo->query(
    'SELECT sp.shop_name, COALESCE(SUM(so.subtotal),0) AS sales
     FROM seller_profiles sp
     LEFT JOIN seller_orders so ON so.seller_id = sp.user_id
     GROUP BY sp.user_id, sp.shop_name
     ORDER BY sales DESC'
)->fetchAll();

$pageTitle = 'Reports';
$pageCss = 'admin/reports.css';
require '../includes/dashboard-header.php';
?>
<div class="stats">
    <div class="stat-card"><span>Orders</span><strong><?php echo $orders; ?></strong></div>
    <div class="stat-card"><span>Sales</span><strong><?php echo money($sales); ?></strong></div>
    <div class="stat-card"><span>Commission</span><strong><?php echo money($commission); ?></strong></div>
    <div class="stat-card"><span>COD collected</span><strong><?php echo money($collected); ?></strong></div>
</div>
<div class="panel">
    <h2>Seller-wise sales</h2>
    <table>
        <tr><th>Seller</th><th>Sales</th></tr>
        <?php foreach ($sellerSales as $row): ?>
            <tr>
                <td><?php echo e($row['shop_name']); ?></td>
                <td><?php echo money($row['sales']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
