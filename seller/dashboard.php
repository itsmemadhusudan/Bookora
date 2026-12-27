<?php
require '../includes/bootstrap.php';
require_role('seller');

$sellerId = (int) $_SESSION['user_id'];

function seller_count($pdo, $sql, $sellerId)
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$sellerId]);
    return $stmt->fetchColumn();
}

$totalBooks = seller_count($pdo, 'SELECT COUNT(*) FROM books WHERE seller_id = ?', $sellerId);
$approvedBooks = seller_count($pdo, "SELECT COUNT(*) FROM books WHERE seller_id = ? AND approval_status = 'approved'", $sellerId);
$pendingBooks = seller_count($pdo, "SELECT COUNT(*) FROM books WHERE seller_id = ? AND approval_status = 'pending'", $sellerId);
$totalOrders = seller_count($pdo, 'SELECT COUNT(*) FROM seller_orders WHERE seller_id = ?', $sellerId);
$pendingOrders = seller_count($pdo, "SELECT COUNT(*) FROM seller_orders WHERE seller_id = ? AND order_status IN ('pending', 'processing')", $sellerId);
$purchases = seller_count($pdo, 'SELECT COUNT(*) FROM orders WHERE buyer_id = ?', $sellerId);
$earnings = seller_count($pdo, "SELECT COALESCE(SUM(seller_earning),0) FROM seller_orders WHERE seller_id = ? AND order_status <> 'cancelled'", $sellerId);

$postedStmt = $pdo->prepare(
    'SELECT b.*, c.name AS category_name, bi.image_path
     FROM books b
     JOIN categories c ON c.id = b.category_id
     LEFT JOIN book_images bi ON bi.book_id = b.id AND bi.is_primary = 1
     WHERE b.seller_id = ?
     ORDER BY b.created_at DESC
     LIMIT 8'
);
$postedStmt->execute([$sellerId]);
$postedBooks = $postedStmt->fetchAll();

$shopBooks = $pdo->prepare(
    "SELECT b.*, c.name AS category_name, sp.shop_name, bi.image_path
     FROM books b
     JOIN categories c ON c.id = b.category_id
     JOIN seller_profiles sp ON sp.user_id = b.seller_id
     JOIN users u ON u.id = b.seller_id
     LEFT JOIN book_images bi ON bi.book_id = b.id AND bi.is_primary = 1
     WHERE b.approval_status = 'approved' AND b.status = 'active'
       AND u.status = 'active' AND sp.approval_status = 'approved'
       AND b.seller_id <> ?
     ORDER BY b.created_at DESC
     LIMIT 8"
);
$shopBooks->execute([$sellerId]);
$buyBooks = $shopBooks->fetchAll();

$pageTitle = 'Seller Dashboard';
$pageCss = 'index.css';
require '../includes/header.php';
$base = '../';
?>
<section class="home-hero">
    <div class="container home-hero-inner">
        <div>
            <p class="hero-kicker">WELCOME TO BOOKORA</p>
            <h1>Your Next Chapter<br>Starts Here</h1>
            <p>Hello <?php echo e($_SESSION['name'] ?? 'Seller'); ?>. Manage the books you posted, and buy books from other Bookora sellers.</p>
            <div class="hero-actions">
                <a class="btn btn-gold" href="books.php">YOUR POSTED BOOKS →</a>
                <a class="btn btn-hero-outline" href="../bookingpage.php">SHOP BOOKS</a>
            </div>
        </div>
    </div>
</section>

<section class="trust-bar">
    <div class="container trust-grid">
        <div><i class="fa-solid fa-book"></i><strong><?php echo (int) $totalBooks; ?> posted books</strong><span><?php echo (int) $approvedBooks; ?> approved, <?php echo (int) $pendingBooks; ?> pending</span></div>
        <div><i class="fa-solid fa-box"></i><strong><?php echo (int) $totalOrders; ?> sales orders</strong><span><?php echo (int) $pendingOrders; ?> still pending</span></div>
        <div><i class="fa-solid fa-wallet"></i><strong><?php echo money($earnings); ?></strong><span>Seller earnings</span></div>
        <div><i class="fa-solid fa-bag-shopping"></i><strong><?php echo (int) $purchases; ?> purchases</strong><span><a href="purchases.php">Open books you bought</a></span></div>
    </div>
</section>

<div class="container">
    <section class="section">
        <div class="account-links">
            <a class="btn btn-dark" href="books.php">My Books</a>
            <a class="btn btn-outline" href="add-book.php">Add New Book</a>
            <a class="btn btn-outline" href="orders.php">Sales Orders</a>
            <a class="btn btn-outline" href="earnings.php">Earnings</a>
            <a class="btn btn-outline" href="shop.php">My Shop</a>
            <a class="btn btn-outline" href="wishlist.php">Wishlist</a>
            <a class="btn btn-outline" href="purchases.php">My Purchases</a>
            <a class="btn btn-outline" href="../cart.php">Cart</a>
            <a class="btn btn-outline" href="profile.php">Profile</a>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Your posted books</h2>
                <p class="muted">These are the books you listed on Bookora.</p>
            </div>
            <a class="btn btn-dark" href="add-book.php">ADD A BOOK →</a>
        </div>
        <?php if (!$postedBooks): ?>
            <div class="card empty">You have not posted any books yet. <a href="add-book.php">Add a book</a></div>
        <?php else: ?>
            <div class="card panel">
                <div class="table-wrap">
                    <table>
                        <tr><th>Cover</th><th>Title</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr>
                        <?php foreach ($postedBooks as $book): ?>
                            <tr>
                                <td><img src="../<?php echo e(book_cover($book['image_path'] ?? '')); ?>" alt="" style="width:42px;height:56px;object-fit:cover;border-radius:6px;"></td>
                                <td><?php echo e($book['title']); ?></td>
                                <td><?php echo e($book['category_name']); ?></td>
                                <td><?php echo money($book['price']); ?></td>
                                <td><?php echo (int) $book['stock_quantity']; ?></td>
                                <td><?php status_badge($book['approval_status']); ?></td>
                                <td><a href="edit-book.php?id=<?php echo (int) $book['id']; ?>">Edit</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Buy books from other sellers</h2>
                <p class="muted">Sellers can shop on Bookora too.</p>
            </div>
            <a class="btn btn-dark" href="../bookingpage.php">BROWSE SHOP →</a>
        </div>
        <?php if (!$buyBooks): ?>
            <div class="card empty">No books from other sellers are available yet.</div>
        <?php else: ?>
            <div class="grid book-grid">
                <?php foreach ($buyBooks as $book) { require '../includes/book-card.php'; } ?>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php require '../includes/footer.php'; ?>
