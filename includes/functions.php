<?php
// Start the session once for every page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Escape text before showing it in HTML
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Send the user to another page
function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

// Save a short message for the next page
function set_flash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

// Read and clear the saved message
function get_flash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

// Show Nepalese rupees in a simple way
function money($amount)
{
    return 'Rs. ' . number_format((float) $amount, 2);
}

// Make a URL-friendly slug from a title
function make_slug($text)
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'item';
}

// Read one setting value, or return a default
function get_setting($pdo, $key, $default = '')
{
    $stmt = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['setting_value'] : $default;
}

// Save a simple notification for one user
function add_notification($pdo, $userId, $title, $message)
{
    $stmt = $pdo->prepare('INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $title, $message]);
}

// Find the buyer cart, or create one if needed
function get_or_create_cart($pdo, $buyerId)
{
    $stmt = $pdo->prepare('SELECT id FROM carts WHERE buyer_id = ?');
    $stmt->execute([$buyerId]);
    $cart = $stmt->fetch();

    if ($cart) {
        return (int) $cart['id'];
    }

    $insert = $pdo->prepare('INSERT INTO carts (buyer_id) VALUES (?)');
    $insert->execute([$buyerId]);
    return (int) $pdo->lastInsertId();
}

// Count items in the current buyer cart
function cart_count($pdo)
{
    if (empty($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['buyer', 'seller'], true)) {
        return 0;
    }

    $stmt = $pdo->prepare(
        'SELECT COALESCE(SUM(ci.quantity), 0) AS total
         FROM carts c
         JOIN cart_items ci ON ci.cart_id = c.id
         WHERE c.buyer_id = ?'
    );
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch();
    return (int) $row['total'];
}

// Return the cover image path, or a simple fallback
function book_cover($path)
{
    if ($path) {
        return $path;
    }
    return 'assets/images/book-placeholder.svg';
}

// Show a discount percent when an original price is higher
function discount_percent($price, $original)
{
    $price = (float) $price;
    $original = (float) $original;
    if ($original <= 0 || $original <= $price) {
        return 0;
    }
    return (int) round((($original - $price) / $original) * 100);
}

// Print a colored status badge
function status_badge($status)
{
    $status = strtolower((string) $status);
    $class = 'badge-info';

    if (in_array($status, ['approved', 'active', 'delivered', 'collected', 'new'], true)) {
        $class = 'badge-approved';
    } elseif (in_array($status, ['pending', 'processing', 'used'], true)) {
        $class = 'badge-pending';
    } elseif (in_array($status, ['rejected', 'cancelled', 'suspended', 'inactive'], true)) {
        $class = 'badge-rejected';
    } elseif ($status === 'shipped') {
        $class = 'badge-shipped';
    }

    echo '<span class="badge ' . e($class) . '">' . e(ucfirst($status)) . '</span>';
}

// Count wishlist books for the current buyer
function wishlist_count($pdo)
{
    if (empty($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['buyer', 'seller'], true)) {
        return 0;
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM wishlists WHERE buyer_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return (int) $stmt->fetchColumn();
}

// Build a base path so pages in folders can find CSS and links
function base_path()
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
    if (
        strpos($script, '/buyer/') !== false
        || strpos($script, '/seller/') !== false
        || strpos($script, '/admin/') !== false
        || strpos($script, '/actions/') !== false
    ) {
        return '../';
    }
    return '';
}

// Save a simple admin activity log
function add_audit_log($pdo, $action, $description)
{
    $userId = $_SESSION['user_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $stmt = $pdo->prepare('INSERT INTO audit_logs (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)');
    $stmt->execute([$userId, $action, $description, $ip]);
}

// Update the parent order status from seller suborders
function refresh_parent_order_status($pdo, $orderId)
{
    $stmt = $pdo->prepare('SELECT order_status FROM seller_orders WHERE order_id = ?');
    $stmt->execute([$orderId]);
    $rows = $stmt->fetchAll();

    if (!$rows) {
        return;
    }

    $statuses = array_column($rows, 'order_status');
    $unique = array_unique($statuses);

    if (count($unique) === 1) {
        $status = $unique[0];
    } elseif (in_array('pending', $statuses, true) || in_array('processing', $statuses, true)) {
        $status = 'processing';
    } elseif (in_array('shipped', $statuses, true)) {
        $status = 'shipped';
    } else {
        $status = 'delivered';
    }

    $update = $pdo->prepare('UPDATE orders SET order_status = ? WHERE id = ?');
    $update->execute([$status, $orderId]);
}
