<?php
require '../includes/bootstrap.php';
require_role('seller');

$stmt = $pdo->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$notes = $stmt->fetchAll();

$pageTitle = 'Notifications';
$pageCss = 'seller/notifications.css';
require '../includes/dashboard-header.php';
?>
<div class="panel">
    <?php if (!$notes): ?>
        <p class="empty">No notifications yet.</p>
    <?php else: ?>
        <?php foreach ($notes as $note): ?>
            <p><strong><?php echo e($note['title']); ?></strong> — <?php echo e($note['message']); ?></p>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
