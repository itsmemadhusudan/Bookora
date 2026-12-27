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
     WHERE ci.cart_id = ?
     ORDER BY sp.shop_name, b.title"
);
$itemsStmt->execute([$cartId]);
$items = $itemsStmt->fetchAll();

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

$pageTitle = 'Cart';
$pageCss = 'cart.css';
require 'includes/header.php';
?>
<div class="container">
    <h1>Shopping cart</h1>
    <?php if (!$items): ?>
        <div class="card empty">Your cart is empty. <a href="bookingpage.php">Continue shopping</a></div>
    <?php else: ?>
        <div class="cart-layout">
            <div>
                <?php foreach ($groups as $group): ?>
                    <div class="card seller-group">
                        <h2><?php echo e($group['shop_name']); ?></h2>
                        <?php foreach ($group['items'] as $item): ?>
                            <div class="cart-row">
                                <img src="<?php echo e(book_cover($item['image_path'] ?? '')); ?>" alt="">
                                <div>
                                    <strong><?php echo e($item['title']); ?></strong>
                                    <p class="muted small-text"><?php echo e($group['shop_name']); ?></p>
                                    <p class="price"><?php echo money($item['price']); ?></p>
                                </div>
                                <form action="actions/update-cart.php" method="post">
                                    <?php csrf_field(); ?>
                                    <input type="hidden" name="book_id" value="<?php echo (int) $item['id']; ?>">
                                    <input type="number" name="quantity" min="1" max="<?php echo (int) $item['stock_quantity']; ?>" value="<?php echo (int) $item['quantity']; ?>">
                                    <button class="btn btn-small" type="submit">Update</button>
                                </form>
                                <div>
                                    <p><?php echo money($item['price'] * $item['quantity']); ?></p>
                                    <form action="actions/remove-cart.php" method="post" data-confirm-remove>
                                        <?php csrf_field(); ?>
                                        <input type="hidden" name="book_id" value="<?php echo (int) $item['id']; ?>">
                                        <button class="btn btn-outline btn-small" type="submit">Remove</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <p>Seller subtotal: <?php echo money($group['subtotal']); ?></p>
                        <p>Delivery: <?php echo money($deliveryCharge); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <aside class="card summary-box">
                <h2>Order summary</h2>
                <p>Book subtotal: <?php echo money($subtotal); ?></p>
                <?php foreach ($groups as $group): ?>
                    <p class="muted"><?php echo e($group['shop_name']); ?> delivery: <?php echo money($deliveryCharge); ?></p>
                <?php endforeach; ?>
                <p>Delivery total: <?php echo money($deliveryTotal); ?></p>
                <p><strong>Grand total: <?php echo money($grandTotal); ?></strong></p>
                <a class="btn btn-outline" href="bookingpage.php">Continue Shopping</a>
                <a class="btn" href="checkout.php">Proceed to Checkout</a>
            </aside>
        </div>
    <?php endif; ?>
</div>
<script src="assets/js/cart.js"></script>
<?php require 'includes/footer.php'; ?>
