<?php
$activePage = 'explore';
require_once __DIR__.'/../config/config.php';
$slug = trim($_GET['slug']??'');
if(!$slug) redirect('/user/explore.php');
$product = getProductBySlug($slug);
if(!$product) { setFlash('error','Product not found'); redirect('/user/explore.php'); }
$pageTitle = $product['name'];
$price = getProductPrice($product);
$disc = getDiscountPercent($product['price'], $product['sale_price']);
$related = getRelatedProducts($product['id'], $product['category_id'], 4);
$reviews = getProductReviews($product['id']);
$delivery = getSetting('delivery_charge','49');
$freeAbove = getSetting('free_delivery_above','499');
require_once __DIR__.'/../includes/header.php';
?>
<section class="section">
<div class="container">
    <div class="product-detail">
        <div class="product-gallery">
            <img src="<?=getProductImage($product)?>" alt="<?=sanitize($product['name'])?>" class="product-main-img" id="mainProductImg">
        </div>
        <div class="product-info">
            <div class="product-card-category"><?=sanitize($product['category_name']??'')?></div>
            <h1><?=sanitize($product['name'])?></h1>
            <?php if($product['brand']):?><p class="text-muted">Brand: <strong><?=sanitize($product['brand'])?></strong></p><?php endif;?>
            <div class="product-meta">
                <?=renderStars($product['rating'])?>
                <?php if($product['sku']):?><span class="text-muted">SKU: <?=sanitize($product['sku'])?></span><?php endif;?>
            </div>
            <div class="product-price-large">
                <span class="price-current"><?=formatPrice($price)?></span>
                <?php if($disc>0):?>
                <span class="price-original"><?=formatPrice($product['price'])?></span>
                <span class="price-discount"><?=$disc?>% OFF</span>
                <?php endif;?>
            </div>
            <?php if($product['stock']>10):?><span class="stock-badge stock-in">In Stock</span>
            <?php elseif($product['stock']>0):?><span class="stock-badge stock-low">Only <?=$product['stock']?> left</span>
            <?php else:?><span class="stock-badge stock-out">Out of Stock</span><?php endif;?>

            <?php if($product['stock']>0):?>
            <div class="quantity-selector">
                <button class="qty-btn" onclick="changeQty('qtyInput',-1)">−</button>
                <input type="number" id="qtyInput" class="qty-input" value="1" min="1" max="<?=$product['stock']?>">
                <button class="qty-btn" onclick="changeQty('qtyInput',1)">+</button>
            </div>
            <div class="product-actions">
                <button onclick="addToCart(<?=$product['id']?>,parseInt(document.getElementById('qtyInput').value))" class="btn btn-primary btn-lg">
                    <img src="https://img.icons8.com/fluency-systems-regular/18/ffffff/shopping-cart.png" alt="">Add to Cart
                </button>
                <a href="<?=BASE_URL?>/user/cart.php" onclick="addToCart(<?=$product['id']?>,parseInt(document.getElementById('qtyInput').value))" class="btn btn-accent btn-lg">
                    <img src="https://img.icons8.com/fluency-systems-regular/18/40514E/lightning-bolt.png" alt="">Buy Now
                </a>
            </div>
            <?php endif;?>

            <div class="card mt-2" style="padding:.875rem 1rem;display:flex;align-items:center;gap:.5rem;font-size:.875rem">
                <img src="https://img.icons8.com/fluency-systems-regular/16/11999E/delivery.png" alt="">
                <span>Delivery: <?=$price>=$freeAbove?'<strong class="text-success">FREE</strong>':'₹'.$delivery?> &nbsp;|&nbsp; Free above ₹<?=$freeAbove?></span>
            </div>

            <?php if($product['description']):?>
            <div class="product-desc"><?=nl2br(sanitize($product['description']))?></div>
            <?php endif;?>
        </div>
    </div>

    <!-- Reviews -->
    <?php if($reviews):?>
    <div class="section">
        <h2 class="section-title">Customer Reviews</h2>
        <?php foreach($reviews as $r):?>
        <div class="card mb-2" style="padding:1rem">
            <div class="d-flex gap-1" style="align-items:center;margin-bottom:.5rem">
                <strong><?=sanitize($r['user_name'])?></strong>
                <?=renderStars($r['rating'])?>
                <span class="text-muted"><?=timeAgo($r['created_at'])?></span>
            </div>
            <p style="color:var(--text2)"><?=sanitize($r['comment'])?></p>
        </div>
        <?php endforeach;?>
    </div>
    <?php endif;?>

    <!-- Related -->
    <?php if($related):?>
    <div class="section">
        <h2 class="section-title">Related Products</h2>
        <div class="product-grid">
            <?php foreach($related as $p): $img=getProductImage($p); $rp=getProductPrice($p); $rd=getDiscountPercent($p['price'],$p['sale_price']); ?>
            <div class="product-card">
                <?php if($rd>0):?><span class="sale-badge"><?=$rd?>% OFF</span><?php endif;?>
                <a href="<?=BASE_URL?>/user/product.php?slug=<?=$p['slug']?>"><img src="<?=$img?>" alt="<?=sanitize($p['name'])?>" class="product-card-img" loading="lazy"></a>
                <div class="product-card-body">
                    <a href="<?=BASE_URL?>/user/product.php?slug=<?=$p['slug']?>" class="product-card-title"><?=sanitize($p['name'])?></a>
                    <div class="product-card-price"><span class="price-current"><?=formatPrice($rp)?></span></div>
                    <div class="product-card-actions">
                        <button onclick="addToCart(<?=$p['id']?>)" class="btn btn-primary btn-sm">
                            <img src="https://img.icons8.com/fluency-systems-regular/14/ffffff/shopping-cart.png" alt="">Add
                        </button>
                        <a href="<?=BASE_URL?>/user/product.php?slug=<?=$p['slug']?>" class="btn btn-secondary btn-sm">View</a>
                    </div>
                </div>
            </div>
            <?php endforeach;?>
        </div>
    </div>
    <?php endif;?>
</div>
</section>
<?php require_once __DIR__.'/../includes/footer.php';?>

