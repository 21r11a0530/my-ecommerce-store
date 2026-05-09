<?php
/**
 * Cart Functions — Session-based for guests, DB for logged-in users
 */

function getCart() {
    if (isLoggedIn()) {
        $db = getDB();
        $s = $db->prepare("SELECT c.*,p.name,p.price,p.sale_price,p.image,p.stock,p.slug FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=? AND p.is_active=1");
        $s->execute([$_SESSION['user_id']]);
        return $s->fetchAll();
    }
    // Guest cart from session
    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) return [];
    $db = getDB();
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $s = $db->prepare("SELECT * FROM products WHERE id IN ($placeholders) AND is_active=1");
    $s->execute($ids);
    $products = $s->fetchAll();
    $items = [];
    foreach ($products as $p) {
        $items[] = array_merge($p, [
            'product_id' => $p['id'],
            'quantity' => $cart[$p['id']],
        ]);
    }
    return $items;
}

function addToCart($productId, $qty = 1) {
    $db = getDB();
    $p = $db->prepare("SELECT id,stock FROM products WHERE id=? AND is_active=1");
    $p->execute([$productId]);
    $product = $p->fetch();
    if (!$product) return ['success' => false, 'message' => 'Product not found'];
    if ($product['stock'] < 1) return ['success' => false, 'message' => 'Out of stock'];

    if (isLoggedIn()) {
        $uid = $_SESSION['user_id'];
        $s = $db->prepare("SELECT id,quantity FROM cart WHERE user_id=? AND product_id=?");
        $s->execute([$uid, $productId]);
        $existing = $s->fetch();
        if ($existing) {
            $newQty = $existing['quantity'] + $qty;
            if ($newQty > $product['stock']) $newQty = $product['stock'];
            $db->prepare("UPDATE cart SET quantity=? WHERE id=?")->execute([$newQty, $existing['id']]);
        } else {
            $db->prepare("INSERT INTO cart (user_id,product_id,quantity) VALUES(?,?,?)")->execute([$uid, $productId, min($qty, $product['stock'])]);
        }
    } else {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $current = $_SESSION['cart'][$productId] ?? 0;
        $newQty = $current + $qty;
        if ($newQty > $product['stock']) $newQty = $product['stock'];
        $_SESSION['cart'][$productId] = $newQty;
    }
    return ['success' => true, 'message' => 'Added to cart', 'cartCount' => getCartCount()];
}

function updateCartQuantity($productId, $qty) {
    if ($qty < 1) return removeFromCart($productId);
    $db = getDB();
    $p = $db->prepare("SELECT stock FROM products WHERE id=? AND is_active=1");
    $p->execute([$productId]); $prod = $p->fetch();
    if (!$prod) return ['success'=>false,'message'=>'Product not found'];
    $qty = min($qty, $prod['stock']);

    if (isLoggedIn()) {
        $db->prepare("UPDATE cart SET quantity=? WHERE user_id=? AND product_id=?")->execute([$qty,$_SESSION['user_id'],$productId]);
    } else {
        $_SESSION['cart'][$productId] = $qty;
    }
    return ['success'=>true,'message'=>'Cart updated','cartCount'=>getCartCount()];
}

function removeFromCart($productId) {
    if (isLoggedIn()) {
        getDB()->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?")->execute([$_SESSION['user_id'],$productId]);
    } else {
        unset($_SESSION['cart'][$productId]);
    }
    return ['success'=>true,'message'=>'Removed from cart','cartCount'=>getCartCount()];
}

function getCartCount() {
    if (isLoggedIn()) {
        $s = getDB()->prepare("SELECT COALESCE(SUM(quantity),0) FROM cart WHERE user_id=?");
        $s->execute([$_SESSION['user_id']]); return (int)$s->fetchColumn();
    }
    $cart = $_SESSION['cart'] ?? [];
    return array_sum($cart);
}

function getCartTotal() {
    $items = getCart();
    $total = 0;
    foreach ($items as $item) {
        $price = ($item['sale_price'] && $item['sale_price'] < $item['price']) ? $item['sale_price'] : $item['price'];
        $total += $price * $item['quantity'];
    }
    return $total;
}

function clearCart() {
    if (isLoggedIn()) {
        getDB()->prepare("DELETE FROM cart WHERE user_id=?")->execute([$_SESSION['user_id']]);
    }
    unset($_SESSION['cart']);
}

function mergeGuestCartToUser($userId) {
    if (empty($_SESSION['cart'])) return;
    $db = getDB();
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $s = $db->prepare("SELECT id,quantity FROM cart WHERE user_id=? AND product_id=?");
        $s->execute([$userId, $pid]); $existing = $s->fetch();
        if ($existing) {
            $db->prepare("UPDATE cart SET quantity=? WHERE id=?")->execute([$existing['quantity']+$qty, $existing['id']]);
        } else {
            $db->prepare("INSERT INTO cart (user_id,product_id,quantity) VALUES(?,?,?)")->execute([$userId,$pid,$qty]);
        }
    }
    unset($_SESSION['cart']);
}

function applyCoupon($code) {
    $db = getDB();
    $s = $db->prepare("SELECT * FROM coupons WHERE code=? AND is_active=1");
    $s->execute([strtoupper(trim($code))]); $coupon = $s->fetch();
    if (!$coupon) return ['success'=>false,'message'=>'Invalid coupon code'];
    if ($coupon['expires_at'] && $coupon['expires_at'] < date('Y-m-d')) return ['success'=>false,'message'=>'Coupon expired'];
    if ($coupon['max_uses'] && $coupon['used_count'] >= $coupon['max_uses']) return ['success'=>false,'message'=>'Coupon usage limit reached'];
    $subtotal = getCartTotal();
    if ($subtotal < $coupon['min_order']) return ['success'=>false,'message'=>'Min order '.formatPrice($coupon['min_order']).' required'];
    $discount = $coupon['type'] === 'percent' ? ($subtotal * $coupon['value'] / 100) : $coupon['value'];
    $discount = min($discount, $subtotal);
    $_SESSION['coupon'] = ['code'=>$coupon['code'],'type'=>$coupon['type'],'value'=>$coupon['value'],'discount'=>$discount];
    return ['success'=>true,'message'=>'Coupon applied!','discount'=>$discount];
}

function removeCoupon() {
    unset($_SESSION['coupon']);
    return ['success'=>true,'message'=>'Coupon removed'];
}
