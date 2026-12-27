<?php
require '../includes/bootstrap.php';
require_role('seller');

$sellerId = (int) $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM seller_profiles WHERE user_id = ?');
$stmt->execute([$sellerId]);
$profile = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pdo->prepare('UPDATE seller_profiles SET shop_name = ?, shop_description = ?, shop_address = ?, city = ?, province = ? WHERE user_id = ?')
        ->execute([
            trim($_POST['shop_name'] ?? ''),
            trim($_POST['shop_description'] ?? ''),
            trim($_POST['shop_address'] ?? ''),
            trim($_POST['city'] ?? ''),
            trim($_POST['province'] ?? ''),
            $sellerId,
        ]);
    set_flash('success', 'Shop profile updated.');
    redirect('profile.php');
}

$pageTitle = 'Shop Profile';
$pageCss = 'seller/profile.css';
require '../includes/dashboard-header.php';
?>
<form class="panel profile-form" method="post">
    <?php csrf_field(); ?>
    <p>Approval status: <span class="badge badge-<?php echo e($profile['approval_status'] === 'approved' ? 'approved' : ($profile['approval_status'] === 'rejected' ? 'rejected' : 'pending')); ?>"><?php echo e($profile['approval_status']); ?></span></p>
    <div class="form-group"><label>Shop name</label><input type="text" name="shop_name" value="<?php echo e($profile['shop_name']); ?>" required></div>
    <div class="form-group"><label>Shop address</label><textarea name="shop_address" required><?php echo e($profile['shop_address']); ?></textarea></div>
    <div class="form-group"><label>City</label><input type="text" name="city" value="<?php echo e($profile['city']); ?>" required></div>
    <div class="form-group"><label>Province</label><input type="text" name="province" value="<?php echo e($profile['province']); ?>" required></div>
    <div class="form-group"><label>Description</label><textarea name="shop_description"><?php echo e($profile['shop_description']); ?></textarea></div>
    <button class="btn" type="submit">Save profile</button>
</form>
<?php require '../includes/dashboard-footer.php'; ?>
