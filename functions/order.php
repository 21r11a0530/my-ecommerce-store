<?php
/**
 * Order Functions
 */

function createOrder($data) {
    $db = getDB();
    $cart = getCart();
    if (empty($cart)) return ['success'=>false,'message'=>'Cart is empty'];

    $subtotal = 0;
    foreach ($cart as $item) {
        $price = getProductPrice($item);
        $subtotal += $price * $item['quantity'];
    }

    $discount = 0;
    $couponCode = null;
    if (!empty($_SESSION['coupon'])) {
        $discount = $_SESSION['coupon']['discount'];
        $couponCode = $_SESSION['coupon']['code'];
    }

    $deliveryCharge = calculateDeliveryCharge($subtotal - $discount);
    $total = $subtotal - $discount + $deliveryCharge;
    $orderNumber = generateOrderNumber();

    $db->beginTransaction();
    try {
        // Insert order
        $s = $db->prepare("INSERT INTO orders (user_id,order_number,subtotal,discount,delivery_charge,total_amount,coupon_code,payment_method,payment_status,order_status,shipping_name,shipping_phone,shipping_address,shipping_city,shipping_state,shipping_pincode,notes) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $s->execute([
            $_SESSION['user_id'], $orderNumber, $subtotal, $discount, $deliveryCharge, $total,
            $couponCode, $data['payment_method'] ?? 'cod',
            ($data['payment_method'] ?? 'cod') === 'cod' ? 'paid' : 'pending',
            'pending',
            $data['shipping_name'], $data['shipping_phone'], $data['shipping_address'],
            $data['shipping_city'] ?? '', $data['shipping_state'] ?? '', $data['shipping_pincode'] ?? '',
            $data['notes'] ?? null
        ]);
        $orderId = $db->lastInsertId();

        // Insert items & decrement stock
        $itemStmt = $db->prepare("INSERT INTO order_items (order_id,product_id,quantity,price,total) VALUES(?,?,?,?,?)");
        $stockStmt = $db->prepare("UPDATE products SET stock=stock-? WHERE id=? AND stock>=?");
        foreach ($cart as $item) {
            $price = getProductPrice($item);
            $lineTotal = $price * $item['quantity'];
            $itemStmt->execute([$orderId, $item['product_id'], $item['quantity'], $price, $lineTotal]);
            $stockStmt->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
        }

        // Update coupon usage
        if ($couponCode) {
            $db->prepare("UPDATE coupons SET used_count=used_count+1 WHERE code=?")->execute([$couponCode]);
        }

        $db->commit();
        clearCart();
        removeCoupon();

        return ['success'=>true,'message'=>'Order placed!','order_id'=>$orderId,'order_number'=>$orderNumber];
    } catch (Exception $e) {
        $db->rollBack();
        return ['success'=>false,'message'=>'Order failed: '.$e->getMessage()];
    }
}

function getOrder($id) {
    $s = getDB()->prepare("SELECT o.*,u.name as user_name,u.email as user_email FROM orders o JOIN users u ON o.user_id=u.id WHERE o.id=?");
    $s->execute([$id]); return $s->fetch();
}

function getOrderByNumber($num) {
    $s = getDB()->prepare("SELECT * FROM orders WHERE order_number=?");
    $s->execute([$num]); return $s->fetch();
}

function getUserOrders($userId, $page = 1) {
    $db = getDB();
    $s = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id=?");
    $s->execute([$userId]); $total = (int)$s->fetchColumn();
    $pag = paginate($total, ORDERS_PER_PAGE, $page);
    $s = $db->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $s->execute([$userId, $pag['per_page'], $pag['offset']]);
    return ['orders'=>$s->fetchAll(),'pagination'=>$pag];
}

function getOrderItems($orderId) {
    $s = getDB()->prepare("SELECT oi.*,p.name,p.image,p.slug FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
    $s->execute([$orderId]); return $s->fetchAll();
}

function updateOrderStatus($orderId, $status) {
    $valid = ['pending','processing','shipped','delivered','cancelled'];
    if (!in_array($status, $valid)) return false;
    getDB()->prepare("UPDATE orders SET order_status=? WHERE id=?")->execute([$status, $orderId]);
    return true;
}

function updatePaymentStatus($orderId, $status) {
    $valid = ['pending','paid','failed','refunded'];
    if (!in_array($status, $valid)) return false;
    getDB()->prepare("UPDATE orders SET payment_status=? WHERE id=?")->execute([$status, $orderId]);
    return true;
}

function getOrderStats() {
    $db = getDB();
    return [
        'total_revenue' => (float)$db->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE payment_status='paid'")->fetchColumn(),
        'total_orders' => (int)$db->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
        'pending_orders' => (int)$db->query("SELECT COUNT(*) FROM orders WHERE order_status='pending'")->fetchColumn(),
        'total_users' => (int)$db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),
        'total_products' => (int)$db->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn(),
    ];
}

function getRecentOrders($limit = 10) {
    return getDB()->query("SELECT o.*,u.name as user_name FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC LIMIT $limit")->fetchAll();
}

function getMonthlySales($months = 6) {
    $s = getDB()->prepare("SELECT DATE_FORMAT(created_at,'%Y-%m') as month, SUM(total_amount) as revenue, COUNT(*) as orders FROM orders WHERE payment_status='paid' AND created_at >= DATE_SUB(NOW(), INTERVAL ? MONTH) GROUP BY month ORDER BY month");
    $s->execute([$months]); return $s->fetchAll();
}

function getTopProducts($limit = 5) {
    return getDB()->query("SELECT p.name,p.image,SUM(oi.quantity) as total_sold,SUM(oi.total) as total_revenue FROM order_items oi JOIN products p ON oi.product_id=p.id JOIN orders o ON oi.order_id=o.id WHERE o.payment_status='paid' GROUP BY p.id ORDER BY total_sold DESC LIMIT $limit")->fetchAll();
}
