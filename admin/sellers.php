<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$status = $_GET['status'] ?? '';
$sql = 'SELECT u.id, u.name, u.email, u.status, sp.shop_name, sp.approval_status, sp.city
        FROM users u
        JOIN seller_profiles sp ON sp.user_id = u.id';
$params = [];
if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
    $sql .= ' WHERE sp.approval_status = ?';
    $params[] = $status;
}
$sql .= ' ORDER BY sp.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$sellers = $stmt->fetchAll();

$pageTitle = 'Sellers';
$pageCss = 'admin/sellers.css';
require '../includes/dashboard-header.php';
?>
<div class="filter-row">
    <a class="btn btn-small" href="sellers.php">All</a>
    <a class="btn btn-small" href="sellers.php?status=pending">Pending</a>
    <a class="btn btn-small" href="sellers.php?status=approved">Approved</a>
    <a class="btn btn-small" href="sellers.php?status=rejected">Rejected</a>
</div>
<div class="panel">
    <table>
        <tr><th>Shop</th><th>Owner</th><th>City</th><th>Status</th><th></th></tr>
        <?php foreach ($sellers as $seller): ?>
            <tr>
                <td><?php echo e($seller['shop_name']); ?></td>
                <td><?php echo e($seller['name']); ?></td>
                <td><?php echo e($seller['city']); ?></td>
                <td><?php echo e($seller['approval_status']); ?></td>
                <td><a href="seller-details.php?id=<?php echo (int) $seller['id']; ?>">View</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
