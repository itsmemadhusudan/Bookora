<?php
$currentPage = $currentPage ?? basename($_SERVER['SCRIPT_NAME']);
function sidebar_link($href, $icon, $label, $currentPage)
{
    $active = basename($href) === $currentPage ? 'active' : '';
    echo '<a class="' . $active . '" href="' . e($href) . '"><i class="' . e($icon) . '"></i> ' . e($label) . '</a>';
}
?>
<aside class="sidebar" data-sidebar>
    <a class="logo" href="<?php echo e($base); ?>index.php"><i class="fa-solid fa-book-open"></i> Bookora</a>
    <p class="sidebar-role"><?php echo e(ucfirst($role === 'superadmin' ? 'Superadmin' : $role)); ?></p>
    <nav>
        <?php if ($role === 'buyer'): ?>
            <?php sidebar_link('dashboard.php', 'fa-solid fa-gauge', 'Dashboard', $currentPage); ?>
            <?php sidebar_link('my-orders.php', 'fa-solid fa-box', 'My Orders', $currentPage); ?>
            <?php sidebar_link('order-details.php', 'fa-solid fa-receipt', 'Order Details', $currentPage); ?>
            <?php sidebar_link('wishlist.php', 'fa-regular fa-heart', 'Wishlist', $currentPage); ?>
            <?php sidebar_link('addresses.php', 'fa-solid fa-location-dot', 'My Addresses', $currentPage); ?>
            <?php sidebar_link('../profile.php', 'fa-regular fa-user', 'My Profile', $currentPage); ?>
            <?php sidebar_link('notifications.php', 'fa-regular fa-bell', 'Notifications', $currentPage); ?>
        <?php elseif ($role === 'seller'): ?>
            <?php sidebar_link('dashboard.php', 'fa-solid fa-gauge', 'Dashboard', $currentPage); ?>
            <?php sidebar_link('shop.php', 'fa-solid fa-store', 'My Shop', $currentPage); ?>
            <?php sidebar_link('books.php', 'fa-solid fa-book', 'My Books', $currentPage); ?>
            <?php sidebar_link('add-book.php', 'fa-solid fa-plus', 'Add New Book', $currentPage); ?>
            <?php sidebar_link('pending-books.php', 'fa-solid fa-hourglass-half', 'Pending Approval', $currentPage); ?>
            <?php sidebar_link('orders.php', 'fa-solid fa-box', 'Orders', $currentPage); ?>
            <?php sidebar_link('earnings.php', 'fa-solid fa-wallet', 'Earnings', $currentPage); ?>
            <?php sidebar_link('commission-history.php', 'fa-solid fa-percent', 'Commission History', $currentPage); ?>
            <?php sidebar_link('reports.php', 'fa-solid fa-chart-line', 'Reports', $currentPage); ?>
            <?php sidebar_link('profile.php', 'fa-regular fa-user', 'Profile', $currentPage); ?>
            <?php sidebar_link('notifications.php', 'fa-regular fa-bell', 'Notifications', $currentPage); ?>
            <?php sidebar_link('wishlist.php', 'fa-regular fa-heart', 'Wishlist', $currentPage); ?>
            <?php sidebar_link('purchases.php', 'fa-solid fa-bag-shopping', 'My Purchases', $currentPage); ?>
            <?php sidebar_link('../cart.php', 'fa-solid fa-cart-shopping', 'Cart', $currentPage); ?>
        <?php elseif ($role === 'superadmin'): ?>
            <?php sidebar_link('dashboard.php', 'fa-solid fa-gauge', 'Dashboard', $currentPage); ?>
            <?php sidebar_link('users.php', 'fa-solid fa-users', 'User Management', $currentPage); ?>
            <?php sidebar_link('buyers.php', 'fa-solid fa-user', 'Buyer Management', $currentPage); ?>
            <?php sidebar_link('sellers.php', 'fa-solid fa-store', 'Seller Management', $currentPage); ?>
            <?php sidebar_link('seller-approval.php', 'fa-solid fa-user-check', 'Seller Approvals', $currentPage); ?>
            <?php sidebar_link('books.php', 'fa-solid fa-book', 'Book Management', $currentPage); ?>
            <?php sidebar_link('book-approval.php', 'fa-solid fa-clipboard-check', 'Book Approvals', $currentPage); ?>
            <?php sidebar_link('categories.php', 'fa-solid fa-layer-group', 'Categories', $currentPage); ?>
            <?php sidebar_link('orders.php', 'fa-solid fa-box', 'Orders', $currentPage); ?>
            <?php sidebar_link('commissions.php', 'fa-solid fa-percent', 'Commission Management', $currentPage); ?>
            <?php sidebar_link('cod-collections.php', 'fa-solid fa-money-bill', 'COD Collections', $currentPage); ?>
            <?php sidebar_link('reports.php', 'fa-solid fa-chart-line', 'Reports', $currentPage); ?>
            <?php sidebar_link('banners.php', 'fa-regular fa-image', 'Banners', $currentPage); ?>
            <?php sidebar_link('notifications.php', 'fa-regular fa-bell', 'Notifications', $currentPage); ?>
            <?php sidebar_link('settings.php', 'fa-solid fa-gear', 'Website Settings', $currentPage); ?>
            <?php sidebar_link('audit-logs.php', 'fa-solid fa-clipboard-list', 'Audit Logs', $currentPage); ?>
        <?php endif; ?>
        <a href="<?php echo e($base); ?>index.php"><i class="fa-solid fa-shop"></i> View shop</a>
        <a href="<?php echo e($base); ?>logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>
</aside>
