<?php
require 'includes/bootstrap.php';

$publicSql = "SELECT b.*, c.name AS category_name, sp.shop_name, bi.image_path
    FROM books b
    JOIN categories c ON c.id = b.category_id
    JOIN seller_profiles sp ON sp.user_id = b.seller_id
    JOIN users u ON u.id = b.seller_id
    LEFT JOIN book_images bi ON bi.book_id = b.id AND bi.is_primary = 1
    WHERE b.approval_status = 'approved' AND b.status = 'active'
      AND u.status = 'active' AND sp.approval_status = 'approved'";

$categories = $pdo->query('SELECT * FROM categories WHERE status = 1 ORDER BY name LIMIT 8')->fetchAll();
$bestsellers = $pdo->query($publicSql . ' ORDER BY b.stock_quantity DESC, b.created_at DESC LIMIT 8')->fetchAll();
$latestBooks = $pdo->query($publicSql . ' ORDER BY b.created_at DESC LIMIT 8')->fetchAll();

$pageTitle = 'Home';
$pageCss = 'index.css';
require 'includes/header.php';
$base = '';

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
            <p>Explore books from trusted sellers across every genre. Find stories and study books that inspire, entertain, and stay with you.</p>
            <div class="hero-actions">
                <a class="btn btn-gold" href="bookingpage.php">EXPLORE COLLECTIONS →</a>
                <a class="btn btn-hero-outline" href="bookingpage.php">BROWSE CATEGORIES</a>
            </div>
        </div>
    </div>
</section>

<section class="trust-bar">
    <div class="container trust-grid">
        <div><i class="fa-solid fa-truck"></i><strong>Cash on Delivery</strong><span>Pay when your books arrive</span></div>
        <div><i class="fa-solid fa-shield-halved"></i><strong>Trusted Sellers</strong><span>Approved shops only</span></div>
        <div><i class="fa-solid fa-rotate-left"></i><strong>Easy Ordering</strong><span>Simple checkout in a few steps</span></div>
        <div><i class="fa-solid fa-headset"></i><strong>24/7 Support</strong><span>We're here to help</span></div>
    </div>
</section>

<div class="container">
    <section class="section shop-category-row">
        <div class="shop-category-intro">
            <h2>Shop By Category</h2>
            <p>Find your next great read from our curated collections.</p>
            <a class="btn btn-dark" href="bookingpage.php">VIEW ALL CATEGORIES →</a>
        </div>
        <div class="shop-category-list">
            <?php foreach ($categories as $category): ?>
                <a class="shop-category-item" href="category.php?slug=<?php echo e($category['slug']); ?>">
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
            <a class="btn btn-dark" href="bookingpage.php">VIEW ALL BESTSELLERS →</a>
        </div>
        <?php if (!$bestsellers): ?>
            <div class="card empty">No books are available yet.</div>
        <?php else: ?>
            <div class="grid book-grid">
                <?php foreach ($bestsellers as $book) { require 'includes/book-card.php'; } ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="section promo-grid">
        <a class="promo-card" href="registration.php">
            <i class="fa-solid fa-gift"></i>
            <h3>Sell on Bookora</h3>
            <p>Open a shop, post your books, and reach more readers.</p>
            <span>JOIN NOW →</span>
        </a>
        <a class="promo-card promo-photo" href="bookingpage.php?book_type=used" style="background-image:url('assets/images/promo-open-book.jpg')">
            <h3>Weekend Deals</h3>
            <p>Save on used books and special offers.</p>
            <span>SHOP DEALS →</span>
        </a>
        <a class="promo-card promo-photo" href="bookingpage.php?sort=newest" style="background-image:url('assets/images/promo-books.jpg')">
            <h3>New Arrivals</h3>
            <p>Be the first to discover the latest releases.</p>
            <span>EXPLORE NEW BOOKS →</span>
        </a>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>New Arrivals</h2>
                <p class="muted">Fresh titles just added by Bookora sellers.</p>
            </div>
        </div>
        <div class="grid book-grid">
            <?php foreach ($latestBooks as $book) { require 'includes/book-card.php'; } ?>
        </div>
    </section>
</div>
<?php require 'includes/footer.php'; ?>
