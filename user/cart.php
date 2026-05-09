<?php
$pageTitle = 'Cart';
$activePage = 'cart';
require_once __DIR__.'/../config/config.php';
$cart = getCart();
$subtotal = getCartTotal();
$coupon = $_SESSION['coupon'] ?? null;
$discount = $coupon ? $coupon['discount'] : 0;
$deliveryCharge = calculateDeliveryCharge($subtotal - $discount);
$total = $subtotal - $discount + $deliveryCharge;
require_once __DIR__.'/../includes/header.php';
?>
<section class="section">
<div class="container">
    <div class="section-header" style="margin-bottom:1.25rem">
        <h1 class="section-title">
            <img src="https://img.icons8.com/fluency-systems-regular/22/11999E/shopping-cart.png" alt="">Shopping Cart
        </h1>
    </div>
    <?php if(empty($cart)):?>
    <div class="empty-state">
        <img src="https://img.icons8.com/fluency-systems-regular/64/9ab5b2/shopping-cart.png" alt="" class="empty-state-icon">
        <h2>Your cart is empty</h2>
        <p>Looks like you haven't added any products yet</p>
        <a href="<?=BASE_URL?>/user/explore.php" class="btn btn-primary btn-lg">Start Shopping</a>
    </div>
    <?php else:?>
    <div class="cart-layout">
        <div>
            <div class="section-card">
                <table class="cart-table">
                    <thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach($cart as $item):
                        $itemPrice = getProductPrice($item);
                        $lineTotal = $itemPrice * $item['quantity'];
                    ?>
                    <tr id="cart-item-<?=$item['product_id']?>" style="transition:all .3s ease">
                        <td>
                            <div class="cart-item-info">
                                <img src="<?=getProductImage($item)?>" alt="" class="cart-item-img">
                                <div>
                                    <div class="cart-item-name"><?=sanitize($item['name'])?></div>
                                    <div class="cart-item-cat text-muted"><?=sanitize($item['category_name']??'')?></div>
                                </div>
                            </div>
                        </td>
                        <td class="cart-item-price"><?=formatPrice($itemPrice)?></td>
                        <td>
                            <div class="quantity-selector">
                                <button class="qty-btn" onclick="updateCartQty(<?=$item['product_id']?>,<?=$item['quantity']-1?>)">&#8722;</button>
                                <input type="number" class="qty-input" value="<?=$item['quantity']?>" readonly>
                                <button class="qty-btn" onclick="updateCartQty(<?=$item['product_id']?>,<?=$item['quantity']+1?>)">&#43;</button>
                            </div>
                        </td>
                        <td class="cart-item-price"><?=formatPrice($lineTotal)?></td>
                        <td>
                            <button onclick="removeFromCart(<?=$item['product_id']?>)" class="cart-remove" title="Remove">
                                <img src="https://img.icons8.com/fluency-systems-regular/16/d64f3c/trash.png" alt="remove">
                            </button>
                        </td>
                    </tr>
                    <?php endforeach;?>
                    </tbody>
                </table>
            </div>
        </div>
        <div>
            <div class="cart-summary">
                <h3 style="margin-bottom:1rem;font-size:1rem;font-weight:700">Order Summary</h3>
                <div class="summary-row"><span>Subtotal</span><span><?=formatPrice($subtotal)?></span></div>
                <?php if($coupon):?>
                <div class="summary-row text-success">
                    <span>Discount (<?=$coupon['code']?>)</span>
                    <span>-<?=formatPrice($discount)?></span>
                </div>
                <div class="coupon-applied">
                    <span><?=$coupon['code']?></span>
                    <button onclick="removeCoupon()" style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:1rem">&times;</button>
                </div>
                <?php else:?>
                <div class="coupon-form">
                    <input type="text" id="couponCode" class="form-control" placeholder="Coupon code">
                    <button onclick="applyCoupon()" class="btn btn-secondary btn-sm">Apply</button>
                </div>
                <?php endif;?>
                <div class="summary-row"><span>Delivery</span><span><?=$deliveryCharge>0?formatPrice($deliveryCharge):'<span class="text-success">FREE</span>'?></span></div>
                <div class="summary-total"><span>Total</span><span><?=formatPrice($total)?></span></div>
                <a href="<?=BASE_URL?>/user/checkout.php" class="btn btn-primary btn-block btn-lg mt-3">Proceed to Checkout</a>
                <a href="<?=BASE_URL?>/user/explore.php" class="btn btn-secondary btn-block mt-1">Continue Shopping</a>
            </div>
        </div>
    </div>
    <?php endif;?>
</div>
</section>
<?php require_once __DIR__.'/../includes/footer.php';?>

