<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$q = trim($_GET['q'] ?? '');
$role = $_GET['role'] ?? '';
$sql = 'SELECT id, name, email, role, status, created_at FROM users WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (name LIKE ? OR email LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
if (in_array($role, ['buyer', 'seller', 'superadmin'], true)) {
    $sql .= ' AND role = ?';
    $params[] = $role;
}
$sql .= ' ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

$pageTitle = 'Users';
$pageCss = 'admin/users.css';
require '../includes/dashboard-header.php';
?>
<form class="toolbar-row" method="get">
    <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search users">
    <select name="role">
        <option value="">All roles</option>
        <option value="buyer" <?php echo $role === 'buyer' ? 'selected' : ''; ?>>Buyer</option>
        <option value="seller" <?php echo $role === 'seller' ? 'selected' : ''; ?>>Seller</option>
        <option value="superadmin" <?php echo $role === 'superadmin' ? 'selected' : ''; ?>>Superadmin</option>
    </select>
    <button class="btn btn-small" type="submit">Filter</button>
</form>
<div class="panel">
    <div class="table-wrap">
        <table>
            <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo e($user['name']); ?></td>
                    <td><?php echo e($user['email']); ?></td>
                    <td><?php echo e($user['role']); ?></td>
                    <td><?php status_badge($user['status']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
