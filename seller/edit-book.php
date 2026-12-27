<?php
require '../includes/bootstrap.php';
require_role('seller');

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM books WHERE id = ? AND seller_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
$book = $stmt->fetch();

if (!$book) {
    set_flash('error', 'Book not found.');
    redirect('books.php');
}

$imageStmt = $pdo->prepare('SELECT * FROM book_images WHERE book_id = ? AND is_primary = 1');
$imageStmt->execute([$id]);
$image = $imageStmt->fetch();
$categories = $pdo->query('SELECT * FROM categories WHERE status = 1 ORDER BY name')->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $stock = (int) ($_POST['stock_quantity'] ?? 0);
    $bookType = $_POST['book_type'] ?? 'new';
    $condition = trim($_POST['condition_note'] ?? '');
    $needsApproval = false;

    if ($title !== $book['title'] || $price != $book['price'] || $condition !== (string) $book['condition_note'] || !empty($_FILES['cover']['name'])) {
        $needsApproval = true;
    }

    $imagePath = $image['image_path'] ?? '';
    if (!empty($_FILES['cover']['name'])) {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = mime_content_type($_FILES['cover']['tmp_name']);
        if (!isset($allowed[$mime])) {
            $error = 'Cover must be a JPG, PNG, or WEBP image.';
        } else {
            $fileName = 'book-' . time() . '-' . random_int(1000, 9999) . '.' . $allowed[$mime];
            move_uploaded_file($_FILES['cover']['tmp_name'], dirname(__DIR__) . '/uploads/books/' . $fileName);
            $imagePath = 'uploads/books/' . $fileName;
        }
    }

    if ($error === '') {
        $approval = $needsApproval ? 'pending' : $book['approval_status'];
        $pdo->prepare(
            'UPDATE books SET category_id = ?, title = ?, slug = ?, author = ?, publisher = ?, isbn = ?, edition = ?, description = ?, book_type = ?, condition_note = ?, price = ?, original_price = ?, stock_quantity = ?, approval_status = ? WHERE id = ? AND seller_id = ?'
        )->execute([
            (int) $_POST['category_id'],
            $title,
            make_slug($title),
            $author,
            trim($_POST['publisher'] ?? ''),
            trim($_POST['isbn'] ?? ''),
            trim($_POST['edition'] ?? ''),
            trim($_POST['description'] ?? ''),
            $bookType,
            $bookType === 'used' ? $condition : null,
            $price,
            $_POST['original_price'] !== '' ? (float) $_POST['original_price'] : null,
            $stock,
            $approval,
            $id,
            $_SESSION['user_id'],
        ]);

        if ($image) {
            $pdo->prepare('UPDATE book_images SET image_path = ? WHERE id = ?')->execute([$imagePath, $image['id']]);
        } elseif ($imagePath) {
            $pdo->prepare('INSERT INTO book_images (book_id, image_path, is_primary) VALUES (?, ?, 1)')->execute([$id, $imagePath]);
        }

        set_flash('success', $needsApproval ? 'Book updated and sent for reapproval.' : 'Book updated.');
        redirect('books.php');
    }
}

$pageTitle = 'Edit Book';
$pageCss = 'seller/edit-book.css';
require '../includes/dashboard-header.php';
?>
<form class="panel book-form" method="post" enctype="multipart/form-data">
    <?php csrf_field(); ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>
    <?php if ($image): ?><img class="current-cover" src="../<?php echo e($image['image_path']); ?>" alt=""><?php endif; ?>
    <div class="form-group"><label>Title</label><input type="text" name="title" value="<?php echo e($book['title']); ?>" required></div>
    <div class="form-group"><label>Author</label><input type="text" name="author" value="<?php echo e($book['author']); ?>" required></div>
    <div class="form-group">
        <label>Category</label>
        <select name="category_id">
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo (int) $category['id']; ?>" <?php echo (int) $book['category_id'] === (int) $category['id'] ? 'selected' : ''; ?>><?php echo e($category['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group"><label>Publisher</label><input type="text" name="publisher" value="<?php echo e($book['publisher']); ?>"></div>
    <div class="form-group"><label>ISBN</label><input type="text" name="isbn" value="<?php echo e($book['isbn']); ?>"></div>
    <div class="form-group"><label>Edition</label><input type="text" name="edition" value="<?php echo e($book['edition']); ?>"></div>
    <div class="form-group">
        <label>Book type</label>
        <select name="book_type">
            <option value="new" <?php echo $book['book_type'] === 'new' ? 'selected' : ''; ?>>New</option>
            <option value="used" <?php echo $book['book_type'] === 'used' ? 'selected' : ''; ?>>Used</option>
        </select>
    </div>
    <div class="form-group">
        <label>Used book condition</label>
        <select name="condition_note">
            <option value="">Not used</option>
            <?php foreach (['Excellent', 'Good', 'Fair', 'Poor'] as $option): ?>
                <option <?php echo $book['condition_note'] === $option ? 'selected' : ''; ?>><?php echo $option; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group"><label>Price</label><input type="number" step="0.01" name="price" value="<?php echo e($book['price']); ?>" required></div>
    <div class="form-group"><label>Original price</label><input type="number" step="0.01" name="original_price" value="<?php echo e($book['original_price']); ?>"></div>
    <div class="form-group"><label>Stock</label><input type="number" name="stock_quantity" value="<?php echo (int) $book['stock_quantity']; ?>" required></div>
    <div class="form-group"><label>Description</label><textarea name="description"><?php echo e($book['description']); ?></textarea></div>
    <div class="form-group"><label>New cover image</label><input type="file" name="cover" accept=".jpg,.jpeg,.png,.webp"></div>
    <button class="btn" type="submit">Save book</button>
</form>
<?php require '../includes/dashboard-footer.php'; ?>
