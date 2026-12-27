<?php
require 'includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare(
    "SELECT b.*, c.name AS category_name, sp.shop_name, sp.city, sp.province, sp.shop_description, bi.image_path
     FROM books b
     JOIN categories c ON c.id = b.category_id
     JOIN seller_profiles sp ON sp.user_id = b.seller_id
     JOIN users u ON u.id = b.seller_id
     LEFT JOIN book_images bi ON bi.book_id = b.id AND bi.is_primary = 1
     WHERE b.id = ? AND b.approval_status = 'approved' AND b.status = 'active'
       AND u.status = 'active' AND sp.approval_status = 'approved'"
);
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    redirect('404.php');
}

$imageStmt = $pdo->prepare('SELECT image_path FROM book_images WHERE book_id = ? ORDER BY is_primary DESC, id ASC');
$imageStmt->execute([$id]);
$images = $imageStmt->fetchAll();

$relatedStmt = $pdo->prepare(
    "SELECT b.*, c.name AS category_name, sp.shop_name, bi.image_path
     FROM books b
     JOIN categories c ON c.id = b.category_id
     JOIN seller_profiles sp ON sp.user_id = b.seller_id
     JOIN users u ON u.id = b.seller_id
     LEFT JOIN book_images bi ON bi.book_id = b.id AND bi.is_primary = 1
     WHERE b.category_id = ? AND b.id <> ? AND b.approval_status = 'approved' AND b.status = 'active'
       AND u.status = 'active' AND sp.approval_status = 'approved'
     ORDER BY b.created_at DESC
     LIMIT 4"
);
$relatedStmt->execute([$book['category_id'], $id]);
$relatedBooks = $relatedStmt->fetchAll();

$reviews = [];
try {
    $reviewStmt = $pdo->prepare(
        'SELECT r.*, u.name FROM reviews r JOIN users u ON u.id = r.buyer_id WHERE r.book_id = ? ORDER BY r.created_at DESC'
    );
    $reviewStmt->execute([$id]);
    $reviews = $reviewStmt->fetchAll();
} catch (Exception $e) {
    $reviews = [];
}

$discount = discount_percent($book['price'], $book['original_price'] ?? 0);
$pageTitle = $book['title'];
$pageCss = 'book-details.css';
require 'includes/header.php';
$base = '';
?>
<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Home</a> /
        <a href="bookingpage.php">Books</a> /
        <span><?php echo e($book['title']); ?></span>
    </div>
    <div class="detail-layout">
        <div>
            <img class="detail-cover" data-zoom-cover src="<?php echo e(book_cover($book['image_path'] ?? '')); ?>" alt="<?php echo e($book['title']); ?>">
            <?php if ($images): ?>
                <div class="thumb-row">
                    <?php foreach ($images as $image): ?>
                        <img data-thumb src="<?php echo e(book_cover($image['image_path'])); ?>" alt="">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="card panel">
            <?php status_badge($book['book_type']); ?>
            <?php if ($discount > 0): ?>
                <span class="badge badge-rejected"><?php echo $discount; ?>% off</span>
            <?php endif; ?>
            <h1><?php echo e($book['title']); ?></h1>
            <p class="muted">by <?php echo e($book['author']); ?></p>
            <p class="price">
                <?php echo money($book['price']); ?>
                <?php if (!empty($book['original_price']) && (float) $book['original_price'] > (float) $book['price']): ?>
                    <span class="old-price"><?php echo money($book['original_price']); ?></span>
                <?php endif; ?>
            </p>
            <div class="meta-list">
                <span class="muted">Publisher</span><span><?php echo e($book['publisher'] ?: 'Not listed'); ?></span>
                <span class="muted">Edition</span><span><?php echo e($book['edition'] ?: 'Not listed'); ?></span>
                <span class="muted">ISBN</span><span><?php echo e($book['isbn'] ?: 'Not listed'); ?></span>
                <span class="muted">Category</span><span><?php echo e($book['category_name']); ?></span>
                <span class="muted">Stock</span><span><?php echo (int) $book['stock_quantity'] > 0 ? ((int) $book['stock_quantity'] . ' available') : 'Out of stock'; ?></span>
                <?php if ($book['book_type'] === 'used'): ?>
                    <span class="muted">Condition</span><span><?php echo e($book['condition_note']); ?></span>
                <?php endif; ?>
            </div>
            <p><?php echo nl2br(e($book['description'])); ?></p>

            <?php if (can_shop() && (int) $book['seller_id'] === (int) $_SESSION['user_id']): ?>
                <p class="muted">This is your listing. You can buy books from other sellers.</p>
            <?php elseif (can_shop() && (int) $book['stock_quantity'] > 0): ?>
                <form action="actions/add-to-cart.php" method="post">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="book_id" value="<?php echo (int) $book['id']; ?>">
                    <div class="qty-row">
                        <label for="quantity">Quantity</label>
                        <input id="quantity" type="number" name="quantity" min="1" max="<?php echo (int) $book['stock_quantity']; ?>" value="1">
                        <button class="btn" type="submit">Add to Cart</button>
                    </div>
                </form>
                <form action="actions/wishlist-action.php" method="post">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="book_id" value="<?php echo (int) $book['id']; ?>">
                    <button class="btn btn-outline" type="submit">Add to wishlist</button>
                </form>
            <?php else: ?>
                <a class="btn" href="loginpage.php">Login to add to cart</a>
            <?php endif; ?>
        </div>
    </div>

    <section class="section seller-box">
        <div class="card panel">
            <h2>Seller information</h2>
            <p><strong><?php echo e($book['shop_name']); ?></strong></p>
            <p class="muted"><?php echo e($book['city']); ?>, <?php echo e($book['province']); ?></p>
            <p><?php echo e($book['shop_description']); ?></p>
        </div>
    </section>

    <section class="section review-box">
        <div class="card panel">
            <h2>Reviews</h2>
            <?php if (!$reviews): ?>
                <p class="muted">No reviews yet.</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <p><strong><?php echo e($review['name']); ?></strong> · <?php echo (int) $review['rating']; ?>/5</p>
                    <p><?php echo e($review['comment']); ?></p>
                <?php endforeach; ?>
            <?php endif; ?>
            <?php if (can_shop()): ?>
                <form action="actions/review-action.php" method="post">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="book_id" value="<?php echo (int) $book['id']; ?>">
                    <div class="form-group">
                        <label>Rating</label>
                        <select name="rating">
                            <option value="5">5</option>
                            <option value="4">4</option>
                            <option value="3">3</option>
                            <option value="2">2</option>
                            <option value="1">1</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Comment</label>
                        <textarea name="comment" required></textarea>
                    </div>
                    <button class="btn" type="submit">Submit review</button>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <?php if ($relatedBooks): ?>
        <section class="section">
            <h2>Related books</h2>
            <div class="grid book-grid">
                <?php foreach ($relatedBooks as $book) { require 'includes/book-card.php'; } ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<div class="zoom-modal" data-zoom-modal>
    <img src="<?php echo e(book_cover($book['image_path'] ?? '')); ?>" alt="<?php echo e($book['title']); ?>">
</div>
<?php require 'includes/footer.php'; ?>
