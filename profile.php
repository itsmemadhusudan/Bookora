<?php
require 'includes/bootstrap.php';
require_login();

$userId = (int) $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

$pageTitle = 'Profile';
$pageCss = 'profile.css';
require 'includes/header.php';
?>
<div class="container profile-grid">
    <form class="card panel" action="actions/update-profile.php" method="post" enctype="multipart/form-data" data-check-passwords>
        <?php csrf_field(); ?>
        <h1>My profile</h1>
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo e($user['name']); ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" value="<?php echo e($user['email']); ?>" disabled>
        </div>
        <div class="form-group">
            <label>Mobile</label>
            <input type="text" name="mobile" value="<?php echo e($user['mobile']); ?>" required>
        </div>
        <?php if ($user['role'] === 'buyer'): ?>
            <div class="form-group">
                <label>Profile image</label>
                <input type="file" name="profile_image" accept=".jpg,.jpeg,.png,.webp">
            </div>
        <?php endif; ?>
        <div class="form-group">
            <label>New password</label>
            <input type="password" name="password">
        </div>
        <div class="form-group">
            <label>Confirm password</label>
            <input type="password" name="confirm_password">
        </div>
        <button class="btn" type="submit">Save profile</button>
    </form>
    <div class="card panel">
        <h2>Account</h2>
        <p>Role: <?php echo e($user['role']); ?></p>
        <p>Status: <?php status_badge($user['status']); ?></p>
        <?php if ($user['role'] === 'buyer'): ?>
            <a href="buyer/addresses.php">Manage addresses</a>
        <?php endif; ?>
        <p><a href="<?php echo e(dashboard_url($user['role'], $user['status'])); ?>">Open dashboard</a></p>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
