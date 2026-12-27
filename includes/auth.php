<?php
require_once __DIR__ . '/functions.php';

// Check if someone is logged in
function is_logged_in()
{
    return !empty($_SESSION['user_id']);
}

// Send guests to the login page
function require_login()
{
    if (!is_logged_in()) {
        set_flash('error', 'Please log in first.');
        redirect(base_path() . 'loginpage.php');
    }
}

// Buyers and approved sellers can shop
function can_shop()
{
    $role = $_SESSION['role'] ?? '';
    return is_logged_in() && ($role === 'buyer' || $role === 'seller');
}

// Send guests and admins away from cart and checkout
function require_shopper()
{
    require_login();

    if (!can_shop()) {
        set_flash('error', 'Please log in with a buyer or seller account to shop.');
        redirect(base_path() . 'index.php');
    }

    if (($_SESSION['role'] ?? '') === 'seller') {
        global $pdo;
        $stmt = $pdo->prepare('SELECT status FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (!$user || $user['status'] !== 'active') {
            set_flash('error', 'Your seller account is not approved yet.');
            redirect(base_path() . 'loginpage.php');
        }
    }
}

// Open the correct orders page for the shopper
function shop_orders_url()
{
    if (($_SESSION['role'] ?? '') === 'seller') {
        return 'seller/purchases.php';
    }
    return 'buyer/my-orders.php';
}

// Allow only one role to open a page
function require_role($role)
{
    require_login();

    if (($_SESSION['role'] ?? '') !== $role) {
        set_flash('error', 'You cannot open that page.');
        redirect(base_path() . 'index.php');
    }

    // Pending or rejected sellers cannot use seller tools
    if ($role === 'seller') {
        global $pdo;
        $stmt = $pdo->prepare('SELECT status FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (!$user || $user['status'] !== 'active') {
            set_flash('error', 'Your seller account is not approved yet.');
            redirect(base_path() . 'loginpage.php');
        }
    }
}

// Send a logged-in user to the correct dashboard
function dashboard_url($role, $status = 'active')
{
    if ($role === 'superadmin') {
        return 'admin/dashboard.php';
    }
    if ($role === 'seller' && $status === 'active') {
        return 'seller/dashboard.php';
    }
    if ($role === 'buyer') {
        return 'buyer/dashboard.php';
    }
    return 'index.php';
}
