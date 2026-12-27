<?php
$base = $base ?? '';
$discount = discount_percent($book['price'], $book['original_price'] ?? 0);
$inStock = (int) ($book['stock_quantity'] ?? 0) > 0;
$ownBook = can_shop() && (int) ($book['seller_id'] ?? 0) === (int) ($_SESSION['user_id'] ?? 0);
?>
<article class="book-card">
    <div class="book-cover-wrap">
        <a href="<?php echo e($base); ?>bookingdetailpage.php?id=<?php echo (int) $book['id']; ?>">
            <img src="<?php echo e($base . book_cover($book['image_path'] ?? '')); ?>" alt="<?php echo e($book['title']); ?>">
        </a>
        <?php if (can_shop()): ?>
            <form action="<?php echo e($base); ?>actions/wishlist-action.php" method="post">
                <?php csrf_field(); ?>
                <input type="hidden" name="book_id" value="<?php echo (int) $book['id']; ?>">
                <button class="wishlist-btn" type="submit" title="Add to wishlist">
                    <i class="fa-regular fa-heart"></i>
                </button>
            </form>
        <?php else: ?>
            <a class="wishlist-btn" href="<?php echo e($base); ?>loginpage.php" title="Login to save">
                <i class="fa-regular fa-heart"></i>
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div>
            <?php status_badge($book['book_type']); ?>
            <?php if ($discount > 0): ?>
                <span class="badge badge-rejected"><?php echo $discount; ?>% off</span>
            <?php endif; ?>
        </div>
        <h3><?php echo e($book['title']); ?></h3>
        <p class="muted small-text"><?php echo e($book['author']); ?></p>
        <p class="muted small-text"><?php echo e($book['shop_name']); ?></p>
        <p class="price">
            <?php echo money($book['price']); ?>
            <?php if (!empty($book['original_price']) && (float) $book['original_price'] > (float) $book['price']): ?>
                <span class="old-price"><?php echo money($book['original_price']); ?></span>
            <?php endif; ?>
        </p>
        <p class="small-text <?php echo $inStock ? 'muted' : ''; ?>">
            <?php echo $inStock ? ((int) $book['stock_quantity'] . ' in stock') : 'Out of stock'; ?>
        </p>
        <?php if ($inStock && can_shop() && !$ownBook): ?>
            <form action="<?php echo e($base); ?>actions/add-to-cart.php" method="post">
                <?php csrf_field(); ?>
                <input type="hidden" name="book_id" value="<?php echo (int) $book['id']; ?>">
                <button class="btn btn-small" type="submit">Add to Cart</button>
            </form>
        <?php elseif ($ownBook): ?>
            <a class="btn btn-small btn-outline" href="<?php echo e($base); ?>bookingdetailpage.php?id=<?php echo (int) $book['id']; ?>">Your listing</a>
        <?php elseif ($inStock): ?>
            <a class="btn btn-small" href="<?php echo e($base); ?>loginpage.php">Add to Cart</a>
        <?php else: ?>
            <a class="btn btn-small btn-outline" href="<?php echo e($base); ?>bookingdetailpage.php?id=<?php echo (int) $book['id']; ?>">View details</a>
        <?php endif; ?>
    </div>
</article>
