<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT a.*, u.name FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE a.action LIKE ? OR a.description LIKE ? OR u.name LIKE ?';
    $params = ['%' . $q . '%', '%' . $q . '%', '%' . $q . '%'];
}
$sql .= ' ORDER BY a.created_at DESC LIMIT 100';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

$pageTitle = 'Audit Logs';
$pageCss = 'admin/reports.css';
require '../includes/dashboard-header.php';
?>
<form class="toolbar-row" method="get">
    <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search logs">
    <button class="btn btn-small" type="submit">Search</button>
</form>
<div class="panel">
    <div class="table-wrap">
        <table>
            <tr><th>Time</th><th>User</th><th>Action</th><th>Description</th><th>IP</th></tr>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?php echo e($log['created_at']); ?></td>
                    <td><?php echo e($log['name'] ?: 'System'); ?></td>
                    <td><?php echo e($log['action']); ?></td>
                    <td><?php echo e($log['description']); ?></td>
                    <td><?php echo e($log['ip_address']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
