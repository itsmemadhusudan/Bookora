<?php
require 'includes/bootstrap.php';
require_shopper();

$buyerId = (int) $_SESSION['user_id'];
$cartId = get_or_create_cart($pdo, $buyerId);
$deliveryCharge = (float) get_setting($pdo, 'delivery_charge', '100');

$itemsStmt = $pdo->prepare(
    "SELECT ci.quantity, b.*, sp.shop_name, bi.image_path
     FROM cart_items ci
     JOIN books b ON b.id = ci.book_id
     JOIN seller_profiles sp ON sp.user_id = b.seller_id
     LEFT JOIN book_images bi ON bi.book_id = b.id AND bi.is_primary = 1
     WHERE ci.cart_id = ?"
);
$itemsStmt->execute([$cartId]);
$items = $itemsStmt->fetchAll();

if (!$items) {
    set_flash('error', 'Your cart is empty.');
    redirect('cart.php');
}

$addressStmt = $pdo->prepare('SELECT * FROM buyer_addresses WHERE buyer_id = ? ORDER BY is_default DESC, id DESC');
$addressStmt->execute([$buyerId]);
$addresses = $addressStmt->fetchAll();

$userStmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$userStmt->execute([$buyerId]);
$user = $userStmt->fetch();

$groups = [];
$subtotal = 0;
foreach ($items as $item) {
    $groups[$item['seller_id']]['shop_name'] = $item['shop_name'];
    $groups[$item['seller_id']]['items'][] = $item;
    $groups[$item['seller_id']]['subtotal'] = ($groups[$item['seller_id']]['subtotal'] ?? 0) + ($item['price'] * $item['quantity']);
    $subtotal += $item['price'] * $item['quantity'];
}
$deliveryTotal = count($groups) * $deliveryCharge;
$grandTotal = $subtotal + $deliveryTotal;

$pageTitle = 'Checkout';
$pageCss = 'checkout.css';
require 'includes/header.php';
?>
<div class="container">
    <h1>Checkout</h1>
    <div class="checkout-layout">
        <form class="card panel" action="actions/place-order.php" method="post">
            <?php csrf_field(); ?>
            <h2>Delivery details</h2>
            <?php if ($addresses): ?>
                <div class="form-group">
                    <label>Saved address</label>
                    <select name="address_id">
                        <option value="0">Type a new address</option>
                        <?php foreach ($addresses as $address): ?>
                            <option value="<?php echo (int) $address['id']; ?>">
                                <?php echo e($address['full_name'] . ' - ' . $address['city']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="form-group">
                <label>Buyer name</label>
                <input type="text" name="receiver_name" value="<?php echo e($user['name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Mobile number</label>
                <input type="text" name="receiver_mobile" value="<?php echo e($user['mobile']); ?>" required>
            </div>
            <div class="form-group">
                <label>Delivery address</label>
                <textarea name="delivery_address" required></textarea>
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" required>
            </div>
            <div class="form-group">
                <label>Province</label>
                <input type="text" name="province" required>
            </div>
            <div class="form-group">
                <label>Postal code</label>
                <input type="text" name="postal_code">
            </div>
            <div class="form-group">
                <label>Delivery instructions</label>
                <textarea name="delivery_instructions" placeholder="Optional notes for the seller or rider"></textarea>
            </div>
            <p><strong>Payment method:</strong> Cash on Delivery</p>
            <button class="btn" type="submit">Place COD order</button>
        </form>
        <aside class="card summary-box">
            <h2>Order summary</h2>
            <?php foreach ($groups as $group): ?>
                <h3><?php echo e($group['shop_name']); ?></h3>
                <?php foreach ($group['items'] as $item): ?>
                    <p><?php echo e($item['title']); ?> x <?php echo (int) $item['quantity']; ?> — <?php echo money($item['price'] * $item['quantity']); ?></p>
                <?php endforeach; ?>
                <p class="muted">Delivery: <?php echo money($deliveryCharge); ?></p>
            <?php endforeach; ?>
            <p>Book subtotal: <?php echo money($subtotal); ?></p>
            <p>Delivery total: <?php echo money($deliveryTotal); ?></p>
            <p><strong>Total payable: <?php echo money($grandTotal); ?></strong></p>
            <p class="muted">You will pay in cash when the books are delivered.</p>
        </aside>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
