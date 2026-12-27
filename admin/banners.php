<?php
require '../includes/bootstrap.php';
require_role('superadmin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title = trim($_POST['title'] ?? '');
    $link = trim($_POST['link'] ?? '');
    if ($title !== '') {
        $pdo->prepare('INSERT INTO banners (title, image, link, status, display_order) VALUES (?, ?, ?, 1, 0)')
            ->execute([$title, '', $link]);
        set_flash('success', 'Banner saved.');
    }
    redirect('banners.php');
}

$banners = $pdo->query('SELECT * FROM banners ORDER BY display_order, id DESC')->fetchAll();

$pageTitle = 'Banners';
$pageCss = 'admin/banners.css';
require '../includes/dashboard-header.php';
?>
<form class="panel" method="post">
    <?php csrf_field(); ?>
    <div class="form-group"><label>Title</label><input type="text" name="title" required></div>
    <div class="form-group"><label>Link</label><input type="text" name="link" placeholder="books.php"></div>
    <button class="btn" type="submit">Add banner</button>
</form>
<div class="panel">
    <?php foreach ($banners as $banner): ?>
        <p><strong><?php echo e($banner['title']); ?></strong> — <?php echo e($banner['link']); ?></p>
    <?php endforeach; ?>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
