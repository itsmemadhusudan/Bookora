<?php
require '../includes/bootstrap.php';
require_role('seller');

$sellerId = (int) $_SESSION['user_id'];
$orders = $pdo->prepare('SELECT COUNT(*) FROM seller_orders WHERE seller_id = ?');
$orders->execute([$sellerId]);
$orderCount = (int) $orders->fetchColumn();

$sales = $pdo->prepare("SELECT COALESCE(SUM(subtotal),0) FROM seller_orders WHERE seller_id = ? AND order_status <> 'cancelled'");
$sales->execute([$sellerId]);
$salesTotal = (float) $sales->fetchColumn();

$commission = $pdo->prepare("SELECT COALESCE(SUM(commission_amount),0) FROM seller_orders WHERE seller_id = ? AND order_status <> 'cancelled'");
$commission->execute([$sellerId]);
$commissionTotal = (float) $commission->fetchColumn();

$pageTitle = 'Seller Reports';
$pageCss = 'seller/reports.css';
require '../includes/dashboard-header.php';
?>
<div class="stats">
    <div class="stat-card"><span>Orders</span><strong><?php echo $orderCount; ?></strong></div>
    <div class="stat-card"><span>Book sales</span><strong><?php echo money($salesTotal); ?></strong></div>
    <div class="stat-card"><span>Commission</span><strong><?php echo money($commissionTotal); ?></strong></div>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
