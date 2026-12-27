<?php
require_once __DIR__ . '/bootstrap.php';
$base = base_path();
$pageTitle = $pageTitle ?? BOOKORA_NAME;
$pageCss = $pageCss ?? 'index.css';
$cartTotal = 0;
$wishTotal = 0;
if (isset($pdo)) {
    $cartTotal = cart_count($pdo);
    $wishTotal = wishlist_count($pdo);
}
$loadAuthCss = $loadAuthCss ?? false;
$wishlistHref = $base . 'loginpage.php';
if (can_shop()) {
    $wishlistHref = $base . ((($_SESSION['role'] ?? '') === 'seller') ? 'seller/wishlist.php' : 'buyer/wishlist.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> | Bookora</title>
    <?php require __DIR__ . '/head-assets.php'; ?>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <button class="nav-toggle" type="button" data-nav-toggle aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <a class="logo" href="<?php echo e($base); ?>index.php">
                <i class="fa-solid fa-book-open"></i>
                <span>Bookora<small>BOOKSTORE</small></span>
            </a>
            <?php require __DIR__ . '/navbar.php'; ?>
            <form class="header-search" action="<?php echo e($base); ?>search.php" method="get">
                <input type="search" name="q" placeholder="Search for books, authors, categories..." value="<?php echo e($_GET['q'] ?? ''); ?>">
                <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <button class="search-toggle" type="button" data-search-toggle aria-label="Search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            <div class="header-actions">
                <?php if (is_logged_in()): ?>
                    <a class="icon-link" href="<?php echo e($base . dashboard_url($_SESSION['role'], $_SESSION['status'] ?? 'active')); ?>">
                        <i class="fa-regular fa-user"></i>
                        <span class="label-text">Account</span>
                    </a>
                <?php else: ?>
                    <a class="icon-link" href="<?php echo e($base); ?>loginpage.php">
                        <i class="fa-regular fa-user"></i>
                        <span class="label-text">Account</span>
                    </a>
                <?php endif; ?>
                <a class="icon-link" href="<?php echo e($wishlistHref); ?>">
                    <i class="fa-regular fa-heart"></i>
                    <span class="label-text">Wishlist</span>
                    <?php if ($wishTotal > 0): ?><span class="icon-count"><?php echo (int) $wishTotal; ?></span><?php endif; ?>
                </a>
                <a class="icon-link" href="<?php echo e($base); ?>cart.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="label-text">Cart</span>
                    <span class="icon-count"><?php echo (int) $cartTotal; ?></span>
                </a>
            </div>
        </div>
        <nav class="category-nav" data-category-nav>
            <div class="container">
                <a href="<?php echo e($base); ?>index.php">Home</a>
                <a href="<?php echo e($base); ?>bookingpage.php">Categories</a>
                <a href="<?php echo e($base); ?>bookingpage.php?sort=title">Bestsellers</a>
                <a href="<?php echo e($base); ?>bookingpage.php?sort=newest">New Arrivals</a>
                <a href="<?php echo e($base); ?>bookingpage.php?book_type=used">Deals</a>
                <a href="<?php echo e($base); ?>about.php">About Us</a>
            </div>
        </nav>
    </header>
    <main class="page-main">
        <div class="container flash-wrap">
            <?php require __DIR__ . '/flash-message.php'; ?>
        </div>
