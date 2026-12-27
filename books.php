<?php
require 'includes/bootstrap.php';

$q = trim($_GET['q'] ?? '');
$categoryId = (int) ($_GET['category_id'] ?? 0);
$type = $_GET['book_type'] ?? '';
$author = trim($_GET['author'] ?? '');
$sellerId = (int) ($_GET['seller_id'] ?? 0);
$availability = $_GET['availability'] ?? '';
$minPrice = trim($_GET['min_price'] ?? '');
$maxPrice = trim($_GET['max_price'] ?? '');
$sort = $_GET['sort'] ?? 'newest';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$sql = "SELECT b.*, c.name AS category_name, sp.shop_name, bi.image_path
    FROM books b
    JOIN categories c ON c.id = b.category_id
    JOIN seller_profiles sp ON sp.user_id = b.seller_id
    JOIN users u ON u.id = b.seller_id
    LEFT JOIN book_images bi ON bi.book_id = b.id AND bi.is_primary = 1
    WHERE b.approval_status = 'approved' AND b.status = 'active'
      AND u.status = 'active' AND sp.approval_status = 'approved'";
$params = [];

if ($q !== '') {
    $sql .= ' AND (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
if ($categoryId > 0) {
    $sql .= ' AND b.category_id = ?';
    $params[] = $categoryId;
}
if ($type === 'new' || $type === 'used') {
    $sql .= ' AND b.book_type = ?';
    $params[] = $type;
}
if ($author !== '') {
    $sql .= ' AND b.author LIKE ?';
    $params[] = '%' . $author . '%';
}
if ($sellerId > 0) {
    $sql .= ' AND b.seller_id = ?';
    $params[] = $sellerId;
}
if ($availability === 'in_stock') {
    $sql .= ' AND b.stock_quantity > 0';
}
if ($minPrice !== '' && is_numeric($minPrice)) {
    $sql .= ' AND b.price >= ?';
    $params[] = $minPrice;
}
if ($maxPrice !== '' && is_numeric($maxPrice)) {
    $sql .= ' AND b.price <= ?';
    $params[] = $maxPrice;
}

$countSql = 'SELECT COUNT(*) FROM (' . $sql . ') AS book_count';
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalBooks = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalBooks / $perPage));

if ($sort === 'price_low') {
    $sql .= ' ORDER BY b.price ASC';
} elseif ($sort === 'price_high') {
    $sql .= ' ORDER BY b.price DESC';
} elseif ($sort === 'title') {
    $sql .= ' ORDER BY b.title ASC';
} else {
    $sql .= ' ORDER BY b.created_at DESC';
}

$sql .= ' LIMIT ' . (int) $perPage . ' OFFSET ' . (int) $offset;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
$categories = $pdo->query('SELECT * FROM categories WHERE status = 1 ORDER BY name')->fetchAll();
$sellers = $pdo->query("SELECT u.id, sp.shop_name FROM seller_profiles sp JOIN users u ON u.id = sp.user_id WHERE sp.approval_status = 'approved' ORDER BY sp.shop_name")->fetchAll();

$query = $_GET;
unset($query['page']);
$pageUrl = 'bookingpage.php?' . http_build_query($query) . (empty($query) ? 'page=' : '&page=');

$pageTitle = 'Books';
$pageCss = 'books.css';
require 'includes/header.php';
$base = '';
?>
<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Home</a> / <span>Books</span>
    </div>
    <div class="shop-layout">
        <aside class="card filters">
            <h2>Filters</h2>
            <form method="get">
                <div class="form-group">
                    <label>Search</label>
                    <input type="text" name="q" value="<?php echo e($q); ?>">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id">
                        <option value="0">All categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo (int) $category['id']; ?>" <?php echo $categoryId === (int) $category['id'] ? 'selected' : ''; ?>>
                                <?php echo e($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Minimum price</label>
                    <input type="number" name="min_price" min="0" value="<?php echo e($minPrice); ?>">
                </div>
                <div class="form-group">
                    <label>Maximum price</label>
                    <input type="number" name="max_price" min="0" value="<?php echo e($maxPrice); ?>">
                </div>
                <div class="form-group">
                    <label>Book condition</label>
                    <select name="book_type">
                        <option value="">All</option>
                        <option value="new" <?php echo $type === 'new' ? 'selected' : ''; ?>>New</option>
                        <option value="used" <?php echo $type === 'used' ? 'selected' : ''; ?>>Used</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Author</label>
                    <input type="text" name="author" value="<?php echo e($author); ?>">
                </div>
                <div class="form-group">
                    <label>Seller</label>
                    <select name="seller_id">
                        <option value="0">All sellers</option>
                        <?php foreach ($sellers as $seller): ?>
                            <option value="<?php echo (int) $seller['id']; ?>" <?php echo $sellerId === (int) $seller['id'] ? 'selected' : ''; ?>>
                                <?php echo e($seller['shop_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Availability</label>
                    <select name="availability">
                        <option value="">All books</option>
                        <option value="in_stock" <?php echo $availability === 'in_stock' ? 'selected' : ''; ?>>In stock</option>
                    </select>
                </div>
                <input type="hidden" name="sort" value="<?php echo e($sort); ?>">
                <button class="btn" type="submit">Apply filters</button>
            </form>
        </aside>
        <section>
            <div class="listing-toolbar">
                <div>
                    <h1>Books</h1>
                    <p class="muted"><?php echo $totalBooks; ?> books found</p>
                </div>
                <form method="get">
                    <?php foreach ($_GET as $key => $value): ?>
                        <?php if ($key !== 'sort' && $key !== 'page'): ?>
                            <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($value); ?>">
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <label>Sort</label>
                    <select name="sort" onchange="this.form.submit()">
                        <option value="newest">Newest</option>
                        <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price low to high</option>
                        <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price high to low</option>
                        <option value="title" <?php echo $sort === 'title' ? 'selected' : ''; ?>>Alphabetical</option>
                    </select>
                </form>
            </div>
            <?php if (!$books): ?>
                <div class="card empty">No books matched your search.</div>
            <?php else: ?>
                <div class="grid book-grid">
                    <?php foreach ($books as $book) { require 'includes/book-card.php'; } ?>
                </div>
                <?php pagination_links($page, $totalPages, $pageUrl); ?>
            <?php endif; ?>
        </section>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
