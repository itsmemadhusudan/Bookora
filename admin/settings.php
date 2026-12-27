<?php
require '../includes/bootstrap.php';
require_role('superadmin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $commission = (float) ($_POST['commission_percent'] ?? 10);
    $delivery = (float) ($_POST['delivery_charge'] ?? 100);
    $pdo->prepare('UPDATE settings SET setting_value = ? WHERE setting_key = ?')->execute([(string) $commission, 'commission_percent']);
    $pdo->prepare('UPDATE settings SET setting_value = ? WHERE setting_key = ?')->execute([(string) $delivery, 'delivery_charge']);
    set_flash('success', 'Settings saved. Old orders stay unchanged.');
    redirect('settings.php');
}

$pageTitle = 'Settings';
$pageCss = 'admin/settings.css';
require '../includes/dashboard-header.php';
?>
<form class="panel settings-form" method="post">
    <?php csrf_field(); ?>
    <div class="form-group">
        <label>Commission percent</label>
        <input type="number" step="0.01" name="commission_percent" value="<?php echo e(get_setting($pdo, 'commission_percent', '10')); ?>">
    </div>
    <div class="form-group">
        <label>Delivery charge per seller</label>
        <input type="number" step="0.01" name="delivery_charge" value="<?php echo e(get_setting($pdo, 'delivery_charge', '100')); ?>">
    </div>
    <button class="btn" type="submit">Save settings</button>
</form>
<?php require '../includes/dashboard-footer.php'; ?>
