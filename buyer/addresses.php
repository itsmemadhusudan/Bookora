<?php
require '../includes/bootstrap.php';
require_role('buyer');

$buyerId = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $fullName = trim($_POST['full_name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $province = trim($_POST['province'] ?? '');

    if ($fullName && $mobile && $address && $city && $province) {
        $pdo->prepare('INSERT INTO buyer_addresses (buyer_id, full_name, mobile, address, city, province, postal_code, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, 0)')
            ->execute([$buyerId, $fullName, $mobile, $address, $city, $province, trim($_POST['postal_code'] ?? '')]);
        set_flash('success', 'Address saved.');
    } else {
        set_flash('error', 'Please fill all address fields.');
    }
    redirect('addresses.php');
}

$stmt = $pdo->prepare('SELECT * FROM buyer_addresses WHERE buyer_id = ? ORDER BY id DESC');
$stmt->execute([$buyerId]);
$addresses = $stmt->fetchAll();

$pageTitle = 'Addresses';
$pageCss = 'buyer/addresses.css';
require '../includes/dashboard-header.php';
?>
<div class="address-list">
    <?php foreach ($addresses as $address): ?>
        <div class="panel">
            <strong><?php echo e($address['full_name']); ?></strong>
            <p><?php echo e($address['address']); ?>, <?php echo e($address['city']); ?>, <?php echo e($address['province']); ?></p>
            <p><?php echo e($address['mobile']); ?></p>
        </div>
    <?php endforeach; ?>
</div>
<form class="panel" method="post">
    <?php csrf_field(); ?>
    <h2>Add address</h2>
    <div class="form-group"><label>Full name</label><input type="text" name="full_name" required></div>
    <div class="form-group"><label>Mobile</label><input type="text" name="mobile" required></div>
    <div class="form-group"><label>Address</label><textarea name="address" required></textarea></div>
    <div class="form-group"><label>City</label><input type="text" name="city" required></div>
    <div class="form-group"><label>Province</label><input type="text" name="province" required></div>
    <div class="form-group"><label>Postal code</label><input type="text" name="postal_code"></div>
    <button class="btn" type="submit">Save address</button>
</form>
<?php require '../includes/dashboard-footer.php'; ?>
