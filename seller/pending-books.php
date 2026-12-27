<?php
require '../includes/bootstrap.php';
require_role('seller');

$stmt = $pdo->prepare(
    "SELECT b.*, c.name AS category_name
     FROM books b
     JOIN categories c ON c.id = b.category_id
     WHERE b.seller_id = ? AND b.approval_status <> 'approved'
     ORDER BY b.created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$books = $stmt->fetchAll();

$pageTitle = 'Pending Approval';
$pageCss = 'seller/books.css';
require '../includes/dashboard-header.php';
?>
<div class="panel">
    <?php if (!$books): ?>
        <p class="empty">No books are waiting for approval.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <tr><th>Title</th><th>Category</th><th>Price</th><th>Status</th><th></th></tr>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?php echo e($book['title']); ?></td>
                        <td><?php echo e($book['category_name']); ?></td>
                        <td><?php echo money($book['price']); ?></td>
                        <td><?php status_badge($book['approval_status']); ?></td>
                        <td><a href="edit-book.php?id=<?php echo (int) $book['id']; ?>">Edit</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
