<?php
require '../includes/bootstrap.php';
require_role('buyer');

$buyerId = (int) $_SESSION['user_id'];

function buyer_status_count($pdo, $buyerId, $status)
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE buyer_id = ? AND order_status = ?');
    $stmt->execute([$buyerId, $status]);
    return (int) $stmt->fetchColumn();
}

$totalOrders = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE buyer_id = ?');
$totalOrders->execute([$buyerId]);
$orders = (int) $totalOrders->fetchColumn();
$pending = buyer_status_count($pdo, $buyerId, 'pending') + buyer_status_count($pdo, $buyerId, 'processing');
$delivered = buyer_status_count($pdo, $buyerId, 'delivered');
$cancelled = buyer_status_count($pdo, $buyerId, 'cancelled');

$recentStmt = $pdo->prepare('SELECT * FROM orders WHERE buyer_id = ? ORDER BY created_at DESC LIMIT 5');
$recentStmt->execute([$buyerId]);
$recentOrders = $recentStmt->fetchAll();

$categories = $pdo->query('SELECT * FROM categories WHERE status = 1 ORDER BY name LIMIT 8')->fetchAll();

$books = $pdo->query(
    "SELECT b.*, c.name AS category_name, sp.shop_name, bi.image_path
     FROM books b
     JOIN categories c ON c.id = b.category_id
     JOIN seller_profiles sp ON sp.user_id = b.seller_id
     JOIN users u ON u.id = b.seller_id
     LEFT JOIN book_images bi ON bi.book_id = b.id AND bi.is_primary = 1
     WHERE b.approval_status = 'approved' AND b.status = 'active'
       AND u.status = 'active' AND sp.approval_status = 'approved'
     ORDER BY b.created_at DESC
     LIMIT 8"
)->fetchAll();

$pageTitle = 'Buyer Dashboard';
$pageCss = 'index.css';
require '../includes/header.php';
$base = '../';

$categoryIcons = [
    'programming' => 'fa-solid fa-code',
    'science' => 'fa-solid fa-flask',
    'business' => 'fa-solid fa-briefcase',
    'management' => 'fa-solid fa-sitemap',
    'literature' => 'fa-solid fa-feather',
    'novels' => 'fa-solid fa-book-open',
    'school-books' => 'fa-solid fa-school',
    'competitive-exam-books' => 'fa-solid fa-graduation-cap',
    'computer-science' => 'fa-solid fa-microchip',
    'mathematics' => 'fa-solid fa-square-root-variable',
    'college-books' => 'fa-solid fa-building-columns',
];
?>
<section class="home-hero">
    <div class="container home-hero-inner">
        <div>
            <p class="hero-kicker">WELCOME TO BOOKORA</p>
            <h1>Your Next Chapter<br>Starts Here</h1>
            <p>Hello <?php echo e($_SESSION['name'] ?? 'Reader'); ?>. Browse books, track orders, and keep your wishlist in one place.</p>
            <div class="hero-actions">
                <a class="btn btn-gold" href="../bookingpage.php">EXPLORE COLLECTIONS →</a>
                <a class="btn btn-hero-outline" href="my-orders.php">MY ORDERS</a>
            </div>
        </div>
    </div>
</section>

<section class="trust-bar">
    <div class="container trust-grid">
        <div><i class="fa-solid fa-box"></i><strong><?php echo $orders; ?> orders</strong><span>All your Bookora purchases</span></div>
        <div><i class="fa-solid fa-clock"></i><strong><?php echo $pending; ?> pending</strong><span>Waiting to be delivered</span></div>
        <div><i class="fa-solid fa-circle-check"></i><strong><?php echo $delivered; ?> delivered</strong><span>Completed orders</span></div>
        <div><i class="fa-solid fa-heart"></i><strong>Wishlist</strong><span><a href="wishlist.php">Open saved books</a></span></div>
    </div>
</section>

<div class="container">
    <section class="section">
        <div class="buyer-links">
            <a class="btn btn-dark" href="my-orders.php">My Orders</a>
            <a class="btn btn-outline" href="wishlist.php">Wishlist</a>
            <a class="btn btn-outline" href="addresses.php">My Addresses</a>
            <a class="btn btn-outline" href="../profile.php">My Profile</a>
            <a class="btn btn-outline" href="../cart.php">Cart</a>
            <a class="btn btn-outline" href="notifications.php">Notifications</a>
        </div>
    </section>

    <section class="section shop-category-row">
        <div class="shop-category-intro">
            <h2>Shop By Category</h2>
            <p>Find your next great read from our curated collections.</p>
            <a class="btn btn-dark" href="../bookingpage.php">VIEW ALL CATEGORIES →</a>
        </div>
        <div class="shop-category-list">
            <?php foreach ($categories as $category): ?>
                <a class="shop-category-item" href="../category.php?slug=<?php echo e($category['slug']); ?>">
                    <i class="<?php echo e($categoryIcons[$category['slug']] ?? 'fa-solid fa-book'); ?>"></i>
                    <strong><?php echo e($category['name']); ?></strong>
                    <span>Explore Now →</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Bestsellers</h2>
                <p class="muted">Books our readers keep coming back to.</p>
            </div>
            <a class="btn btn-dark" href="../bookingpage.php">VIEW ALL BESTSELLERS →</a>
        </div>
        <div class="grid book-grid">
            <?php foreach ($books as $book) { require '../includes/book-card.php'; } ?>
        </div>
    </section>

    <section class="section">
        <div class="panel">
            <h2>Recent orders</h2>
            <?php if (!$recentOrders): ?>
                <p class="muted">You have not placed any orders yet.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <tr><th>Order</th><th>Total</th><th>Status</th><th></th></tr>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><?php echo e($order['order_number']); ?></td>
                                <td><?php echo money($order['grand_total']); ?></td>
                                <td><?php status_badge($order['order_status']); ?></td>
                                <td><a href="order-details.php?id=<?php echo (int) $order['id']; ?>">View</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>
<?php require '../includes/footer.php'; ?>
