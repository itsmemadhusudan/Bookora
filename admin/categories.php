<?php
require '../includes/bootstrap.php';
require_role('superadmin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    if ($name === '') {
        set_flash('error', 'Category name is required.');
    } elseif ($id > 0) {
        $pdo->prepare('UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?')
            ->execute([$name, make_slug($name), $description, $id]);
        set_flash('success', 'Category updated.');
    } else {
        $pdo->prepare('INSERT INTO categories (name, slug, description, status) VALUES (?, ?, ?, 1)')
            ->execute([$name, make_slug($name), $description]);
        set_flash('success', 'Category added.');
    }
    redirect('categories.php');
}

$edit = null;
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

$pageTitle = 'Categories';
$pageCss = 'admin/categories.css';
require '../includes/dashboard-header.php';
?>
<form class="panel category-form" method="post">
    <?php csrf_field(); ?>
    <h2><?php echo $edit ? 'Edit category' : 'Add category'; ?></h2>
    <input type="hidden" name="id" value="<?php echo (int) ($edit['id'] ?? 0); ?>">
    <div class="form-group"><label>Name</label><input type="text" name="name" value="<?php echo e($edit['name'] ?? ''); ?>" required></div>
    <div class="form-group"><label>Description</label><textarea name="description"><?php echo e($edit['description'] ?? ''); ?></textarea></div>
    <button class="btn" type="submit">Save category</button>
</form>
<div class="panel">
    <table>
        <tr><th>Name</th><th>Slug</th><th></th></tr>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?php echo e($category['name']); ?></td>
                <td><?php echo e($category['slug']); ?></td>
                <td><a href="categories.php?edit=<?php echo (int) $category['id']; ?>">Edit</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/dashboard-footer.php'; ?>
