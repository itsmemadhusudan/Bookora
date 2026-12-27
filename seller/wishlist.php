<?php
require '../includes/bootstrap.php';
require_shopper();

if (($_SESSION['role'] ?? '') !== 'seller') {
    redirect('../buyer/wishlist.php');
}

$stmt = $pdo->prepare(
    "SELECT b.*, c.name AS category_name, sp.shop_name, bi.image_path
     FROM wishlists w
     JOIN books b ON b.id = w.book_id
     JOIN categories c ON c.id = b.category_id
     JOIN seller_profiles sp ON sp.user_id = b.seller_id
     LEFT JOIN book_images bi ON bi.book_id = b.id AND bi.is_primary = 1
     WHERE w.buyer_id = ?
     ORDER BY w.created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$books = $stmt->fetchAll();

$pageTitle = 'Wishlist';
$pageCss = 'buyer/wishlist.css';
require '../includes/dashboard-header.php';
$base = '../';
?>
<?php if (!$books): ?>
    <div class="panel empty">Your wishlist is empty.</div>
<?php else: ?>
    <div class="grid book-grid">
        <?php foreach ($books as $book): ?>
            <div>
                <?php require '../includes/book-card.php'; ?>
                <form action="../actions/wishlist-action.php" method="post">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="book_id" value="<?php echo (int) $book['id']; ?>">
                    <button class="btn btn-outline btn-small" type="submit">Remove</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require '../includes/dashboard-footer.php'; ?>
