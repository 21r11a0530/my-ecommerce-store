<?php
$pageTitle = 'Checkout';
$activePage = 'cart';
require_once __DIR__.'/../config/config.php';

$cart = getCart();
if(empty($cart)){ setFlash('warning','Cart is empty'); redirect('/user/cart.php'); }
if(!isLoggedIn()){ setFlash('warning','Please login to checkout'); redirect('/user/login.php'); }

$user = getCurrentUser();
$subtotal = getCartTotal();
$coupon = $_SESSION['coupon']??null;
$discount = $coupon?$coupon['discount']:0;
$deliveryCharge = calculateDeliveryCharge($subtotal-$discount);
$total = $subtotal-$discount+$deliveryCharge;
$error = '';

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['place_order'])){
    if(!verifyCSRF($_POST['csrf_token']??'')){ $error='Invalid request'; }
    else {
        $result = createOrder([
            'payment_method'=>$_POST['payment_method']??'cod',
            'shipping_name'=>$_POST['shipping_name']??'',
            'shipping_phone'=>$_POST['shipping_phone']??'',
            'shipping_address'=>$_POST['shipping_address']??'',
            'shipping_city'=>$_POST['shipping_city']??'',
            'shipping_state'=>$_POST['shipping_state']??'',
            'shipping_pincode'=>$_POST['shipping_pincode']??'',
            'notes'=>$_POST['notes']??'',
        ]);
        if($result['success']){
            setFlash('success','🎉 Order placed successfully! Order #'.$result['order_number']);
            redirect('/user/orders.php');
        } else $error = $result['message'];
    }
}
require_once __DIR__.'/../includes/header.php';
?>
<section class="section">
<div class="container">
    <div class="checkout-steps">
        <div class="step done"><span class="step-num">✓</span>Cart</div>
        <div class="step active"><span class="step-num">2</span>Checkout</div>
        <div class="step"><span class="step-num">3</span>Confirmation</div>
    </div>
    <?php if($error):?><div class="flash flash-error"><span><?=$error?></span></div><?php endif;?>
    <form method="POST">
    <?=csrfField()?>
    <div class="cart-layout">
        <div>
            <div class="card">
                <h3 class="form-header">Shipping Address</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="shipping_name" class="form-control" required value="<?=sanitize($user['name']??'')?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone *</label>
                        <input type="tel" name="shipping_phone" class="form-control" required value="<?=sanitize($user['phone']??'')?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Address *</label>
                    <textarea name="shipping_address" class="form-control" required rows="2"><?=sanitize($user['address']??'')?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">City *</label>
                        <input type="text" name="shipping_city" class="form-control" required value="<?=sanitize($user['city']??'')?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">State</label>
                        <input type="text" name="shipping_state" class="form-control" value="<?=sanitize($user['state']??'')?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Pincode *</label>
                        <input type="text" name="shipping_pincode" class="form-control" required value="<?=sanitize($user['pincode']??'')?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Notes</label>
                        <input type="text" name="notes" class="form-control" placeholder="Any special instructions">
                    </div>
                </div>
            </div>
            <div class="card mt-2">
                <h3 class="form-header">Payment Method</h3>
                <div class="payment-methods">
                    <label class="payment-option selected" onclick="selectPayment(this)">
                        <input type="radio" name="payment_method" value="cod" checked> 💵 Cash on Delivery (COD)
                    </label>
                    <label class="payment-option" onclick="selectPayment(this)">
                        <input type="radio" name="payment_method" value="razorpay"> 💳 Razorpay (Cards, UPI, Wallets)
                    </label>
                    <label class="payment-option" onclick="selectPayment(this)">
                        <input type="radio" name="payment_method" value="stripe"> 💳 Stripe (International Cards)
                    </label>
                </div>
            </div>
        </div>
        <div>
            <div class="cart-summary">
                <h3 style="margin-bottom:1rem">Order Summary</h3>
                <?php foreach($cart as $item): $ip=getProductPrice($item); ?>
                <div class="summary-row" style="font-size:.85rem">
                    <span><?=sanitize($item['name'])?> × <?=$item['quantity']?></span>
                    <span><?=formatPrice($ip*$item['quantity'])?></span>
                </div>
                <?php endforeach;?>
                <hr style="border:none;border-top:1px solid var(--border);margin:.75rem 0">
                <div class="summary-row"><span>Subtotal</span><span><?=formatPrice($subtotal)?></span></div>
                <?php if($discount>0):?><div class="summary-row text-success"><span>Discount</span><span>-<?=formatPrice($discount)?></span></div><?php endif;?>
                <div class="summary-row"><span>Delivery</span><span><?=$deliveryCharge>0?formatPrice($deliveryCharge):'<span class="text-success">FREE</span>'?></span></div>
                <div class="summary-row summary-total"><span>Total</span><span><?=formatPrice($total)?></span></div>
                <button type="submit" name="place_order" class="btn btn-primary btn-block btn-lg mt-2">🛒 Place Order</button>
                <a href="<?=BASE_URL?>/user/cart.php" class="btn btn-secondary btn-block mt-1">← Back to Cart</a>
            </div>
        </div>
    </div>
    </form>
</div>
</section>
<?php require_once __DIR__.'/../includes/footer.php';?>


