<?php
require '../includes/bootstrap.php';
require_role('superadmin');

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT b.*, sp.shop_name, c.name AS category_name
     FROM books b
     JOIN seller_profiles sp ON sp.user_id = b.seller_id
     JOIN categories c ON c.id = b.category_id
     WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (b.title LIKE ? OR sp.shop_name LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
$sql .= ' ORDER BY b.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$pageTitle = 'All Books';
$pageCss = 'admin/books.css';
require '../includes/dashboard-header.php';
?>
<form class="toolbar-row" method="get">
    <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search books">
    <button class="btn btn-small" type="submit">Search</button>
</form>
<div class="panel admin-books">
    <div class="table-wrap">
        <table>
            <tr><th>Title</th><th>Seller</th><th>Category</th><th>Price</th><th>Approval</th></tr>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?php echo e($book['title']); ?></td>
                    <td><?php echo e($book['shop_name']); ?></td>
                    <td><?php echo e($book['category_name']); ?></td>
                    <td><?php echo money($book['price']); ?></td>
                    <td><?php status_badge($book['approval_status']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
