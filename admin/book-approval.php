<?php
require '../includes/bootstrap.php';
require_role('superadmin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $bookId = (int) ($_POST['book_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $bookStmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
    $bookStmt->execute([$bookId]);
    $book = $bookStmt->fetch();

    if ($book && $action === 'approve') {
        $pdo->prepare("UPDATE books SET approval_status = 'approved' WHERE id = ?")->execute([$bookId]);
        add_notification($pdo, $book['seller_id'], 'Book approved', $book['title'] . ' is now public.');
        set_flash('success', 'Book approved.');
    }
    if ($book && $action === 'reject') {
        $pdo->prepare("UPDATE books SET approval_status = 'rejected' WHERE id = ?")->execute([$bookId]);
        add_notification($pdo, $book['seller_id'], 'Book rejected', $book['title'] . ' was rejected.');
        set_flash('success', 'Book rejected.');
    }
    redirect('book-approval.php');
}

$books = $pdo->query(
    "SELECT b.*, sp.shop_name, bi.image_path
     FROM books b
     JOIN seller_profiles sp ON sp.user_id = b.seller_id
     LEFT JOIN book_images bi ON bi.book_id = b.id AND bi.is_primary = 1
     WHERE b.approval_status = 'pending'
     ORDER BY b.created_at DESC"
)->fetchAll();

$pageTitle = 'Book Approval';
$pageCss = 'admin/book-approval.css';
require '../includes/dashboard-header.php';
?>
<?php if (!$books): ?>
    <div class="panel empty">No books waiting for approval.</div>
<?php endif; ?>
<?php foreach ($books as $book): ?>
    <div class="panel approval-card">
        <h2><?php echo e($book['title']); ?></h2>
        <p><?php echo e($book['author']); ?> · <?php echo e($book['shop_name']); ?> · <?php echo money($book['price']); ?></p>
        <p><?php echo e(ucfirst($book['book_type'])); ?><?php echo $book['condition_note'] ? ' · ' . e($book['condition_note']) : ''; ?></p>
        <form method="post" style="display:inline;">
            <?php csrf_field(); ?>
            <input type="hidden" name="book_id" value="<?php echo (int) $book['id']; ?>">
            <input type="hidden" name="action" value="approve">
            <button class="btn" type="submit">Approve</button>
        </form>
        <form method="post" style="display:inline;">
            <?php csrf_field(); ?>
            <input type="hidden" name="book_id" value="<?php echo (int) $book['id']; ?>">
            <input type="hidden" name="action" value="reject">
            <button class="btn btn-outline" type="submit">Reject</button>
        </form>
    </div>
<?php endforeach; ?>
<?php require '../includes/dashboard-footer.php'; ?>
