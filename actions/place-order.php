<?php
require '../includes/bootstrap.php';
require_shopper();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../checkout.php');
}

csrf_check();

$buyerId = (int) $_SESSION['user_id'];
$cartId = get_or_create_cart($pdo, $buyerId);
$addressId = (int) ($_POST['address_id'] ?? 0);

$receiverName = trim($_POST['receiver_name'] ?? '');
$receiverMobile = trim($_POST['receiver_mobile'] ?? '');
$deliveryAddress = trim($_POST['delivery_address'] ?? '');
$city = trim($_POST['city'] ?? '');
$province = trim($_POST['province'] ?? '');
$postalCode = trim($_POST['postal_code'] ?? '');
$deliveryInstructions = trim($_POST['delivery_instructions'] ?? '');

if ($addressId > 0) {
    $addrStmt = $pdo->prepare('SELECT * FROM buyer_addresses WHERE id = ? AND buyer_id = ?');
    $addrStmt->execute([$addressId, $buyerId]);
    $saved = $addrStmt->fetch();
    if ($saved) {
        $receiverName = $saved['full_name'];
        $receiverMobile = $saved['mobile'];
        $deliveryAddress = $saved['address'];
        $city = $saved['city'];
        $province = $saved['province'];
        $postalCode = $saved['postal_code'] ?? $postalCode;
    }
}

if ($receiverName === '' || $receiverMobile === '' || $deliveryAddress === '' || $city === '' || $province === '') {
    set_flash('error', 'Please fill the delivery details.');
    redirect('../checkout.php');
}

$deliveryCharge = (float) get_setting($pdo, 'delivery_charge', '100');
$commissionPercent = (float) get_setting($pdo, 'commission_percent', '10');

try {
    $pdo->beginTransaction();

    $itemsStmt = $pdo->prepare(
        "SELECT ci.quantity, b.*
         FROM cart_items ci
         JOIN books b ON b.id = ci.book_id
         WHERE ci.cart_id = ?
         FOR UPDATE"
    );
    $itemsStmt->execute([$cartId]);
    $items = $itemsStmt->fetchAll();

    if (!$items) {
        throw new Exception('Cart is empty.');
    }

    $groups = [];
    $subtotal = 0;

    foreach ($items as $item) {
        if ($item['approval_status'] !== 'approved' || $item['status'] !== 'active') {
            throw new Exception('A book in your cart is no longer available.');
        }
        if ((int) $item['quantity'] > (int) $item['stock_quantity']) {
            throw new Exception('Not enough stock for ' . $item['title']);
        }
        $groups[$item['seller_id']][] = $item;
        $subtotal += $item['price'] * $item['quantity'];
    }

    $deliveryTotal = count($groups) * $deliveryCharge;
    $grandTotal = $subtotal + $deliveryTotal;
    $orderNumber = 'ORD-' . date('Ymd') . '-' . random_int(1000, 9999);

    $orderInsert = $pdo->prepare(
        'INSERT INTO orders (order_number, buyer_id, subtotal, delivery_total, grand_total, payment_method, payment_status, order_status, receiver_name, receiver_mobile, delivery_address, city, province, postal_code, delivery_instructions)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $orderInsert->execute([
        $orderNumber, $buyerId, $subtotal, $deliveryTotal, $grandTotal,
        'cod', 'pending', 'pending', $receiverName, $receiverMobile, $deliveryAddress, $city, $province, $postalCode, $deliveryInstructions,
    ]);
    $orderId = (int) $pdo->lastInsertId();

    foreach ($groups as $sellerId => $sellerItems) {
        $sellerSubtotal = 0;
        foreach ($sellerItems as $sellerItem) {
            $sellerSubtotal += $sellerItem['price'] * $sellerItem['quantity'];
        }
        $commissionAmount = round($sellerSubtotal * $commissionPercent / 100, 2);
        $sellerEarning = $sellerSubtotal - $commissionAmount;

        $sellerOrderInsert = $pdo->prepare(
            'INSERT INTO seller_orders (order_id, seller_id, subtotal, delivery_charge, commission_percent, commission_amount, seller_earning, order_status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $sellerOrderInsert->execute([
            $orderId, $sellerId, $sellerSubtotal, $deliveryCharge, $commissionPercent, $commissionAmount, $sellerEarning, 'pending',
        ]);
        $sellerOrderId = (int) $pdo->lastInsertId();

        foreach ($sellerItems as $sellerItem) {
            $lineTotal = $sellerItem['price'] * $sellerItem['quantity'];
            $pdo->prepare(
                'INSERT INTO order_items (order_id, seller_order_id, book_id, book_title, seller_id, unit_price, quantity, total_price)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([
                $orderId, $sellerOrderId, $sellerItem['id'], $sellerItem['title'], $sellerId,
                $sellerItem['price'], $sellerItem['quantity'], $lineTotal,
            ]);

            $pdo->prepare('UPDATE books SET stock_quantity = stock_quantity - ? WHERE id = ?')
                ->execute([$sellerItem['quantity'], $sellerItem['id']]);
        }

        add_notification($pdo, $sellerId, 'New order', 'You received order ' . $orderNumber);
    }

    $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ?')->execute([$cartId]);
    add_notification($pdo, $buyerId, 'Order placed', 'Your order ' . $orderNumber . ' was placed.');
    $pdo->commit();

    redirect('../order-confirmation.php?order=' . urlencode($orderNumber));
} catch (Exception $e) {
    $pdo->rollBack();
    set_flash('error', $e->getMessage());
    redirect('../checkout.php');
}
