<?php
require '../includes/bootstrap.php';
require_role('seller');

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT b.*, c.name AS category_name, bi.image_path
     FROM books b
     JOIN categories c ON c.id = b.category_id
     LEFT JOIN book_images bi ON bi.book_id = b.id AND bi.is_primary = 1
     WHERE b.seller_id = ?';
$params = [$_SESSION['user_id']];
if ($q !== '') {
    $sql .= ' AND (b.title LIKE ? OR b.author LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
$sql .= ' ORDER BY b.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$pageTitle = 'My Books';
$pageCss = 'seller/books.css';
require '../includes/dashboard-header.php';
?>
<div class="toolbar-row">
    <form method="get">
        <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search books">
        <button class="btn btn-small" type="submit">Search</button>
    </form>
    <a class="btn" href="add-book.php">Add book</a>
</div>
<div class="panel book-admin-table">
    <?php if (!$books): ?>
        <p class="empty">You have not uploaded any books yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <tr><th>Cover</th><th>Title</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><img src="../<?php echo e(book_cover($book['image_path'] ?? '')); ?>" alt=""></td>
                        <td><?php echo e($book['title']); ?></td>
                        <td><?php echo money($book['price']); ?></td>
                        <td><?php echo (int) $book['stock_quantity']; ?></td>
                        <td><?php status_badge($book['approval_status']); ?></td>
                        <td><a href="edit-book.php?id=<?php echo (int) $book['id']; ?>">Edit</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
