<?php
require '../includes/bootstrap.php';
require_role('seller');

$categories = $pdo->query('SELECT * FROM categories WHERE status = 1 ORDER BY name')->fetchAll();

$pageTitle = 'Add Book';
$pageCss = 'seller/add-book.css';
require '../includes/dashboard-header.php';
?>
<form class="panel book-form" action="../actions/upload-book.php" method="post" enctype="multipart/form-data">
    <?php csrf_field(); ?>
    <div class="form-group"><label>Title</label><input type="text" name="title" required></div>
    <div class="form-group"><label>Author</label><input type="text" name="author" required></div>
    <div class="form-group">
        <label>Category</label>
        <select name="category_id" required>
            <option value="">Choose category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo (int) $category['id']; ?>"><?php echo e($category['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group"><label>Publisher</label><input type="text" name="publisher"></div>
    <div class="form-group"><label>ISBN</label><input type="text" name="isbn"></div>
    <div class="form-group"><label>Edition</label><input type="text" name="edition"></div>
    <div class="form-group">
        <label>Book type</label>
        <select name="book_type">
            <option value="new">New</option>
            <option value="used">Used</option>
        </select>
    </div>
    <div class="form-group">
        <label>Used book condition</label>
        <select name="condition_note">
            <option value="">Not used</option>
            <option>Excellent</option>
            <option>Good</option>
            <option>Fair</option>
            <option>Poor</option>
        </select>
    </div>
    <div class="form-group"><label>Price</label><input type="number" step="0.01" name="price" required></div>
    <div class="form-group"><label>Original price</label><input type="number" step="0.01" name="original_price"></div>
    <div class="form-group"><label>Stock</label><input type="number" name="stock_quantity" value="1" required></div>
    <div class="form-group"><label>Description</label><textarea name="description"></textarea></div>
    <div class="form-group"><label>Cover image</label><input type="file" name="cover" accept=".jpg,.jpeg,.png,.webp" required></div>
    <button class="btn" type="submit">Upload book</button>
</form>
<?php require '../includes/dashboard-footer.php'; ?>
