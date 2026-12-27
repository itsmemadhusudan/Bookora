<?php
require '../includes/bootstrap.php';
require_role('superadmin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $userId = (int) ($_POST['user_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($userId > 0 && $title !== '' && $message !== '') {
        add_notification($pdo, $userId, $title, $message);
        set_flash('success', 'Notification sent.');
    }
    redirect('notifications.php');
}

$users = $pdo->query('SELECT id, name, role FROM users ORDER BY name')->fetchAll();
$notes = $pdo->query(
    'SELECT n.*, u.name FROM notifications n JOIN users u ON u.id = n.user_id ORDER BY n.created_at DESC LIMIT 30'
)->fetchAll();

$pageTitle = 'Notifications';
$pageCss = 'admin/notifications.css';
require '../includes/dashboard-header.php';
?>
<form class="panel" method="post">
    <?php csrf_field(); ?>
    <div class="form-group">
        <label>User</label>
        <select name="user_id">
            <?php foreach ($users as $user): ?>
                <option value="<?php echo (int) $user['id']; ?>"><?php echo e($user['name'] . ' (' . $user['role'] . ')'); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group"><label>Title</label><input type="text" name="title" required></div>
    <div class="form-group"><label>Message</label><textarea name="message" required></textarea></div>
    <button class="btn" type="submit">Send notification</button>
</form>
<div class="panel">
    <?php foreach ($notes as $note): ?>
        <p><strong><?php echo e($note['name']); ?></strong>: <?php echo e($note['title']); ?> — <?php echo e($note['message']); ?></p>
    <?php endforeach; ?>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
