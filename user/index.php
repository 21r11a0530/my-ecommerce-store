<?php
$pageTitle = 'Home';
$activePage = 'home';
require_once __DIR__.'/../config/config.php';
$featured = getFeaturedProducts(8);
$latest = getLatestProducts(8);
$categories = getCategories();
$siteName = getSetting('site_name','ShopVibe');
$tagline = getSetting('site_tagline','AI-Powered Shopping Experience');
require_once __DIR__.'/../includes/header.php';
?>

<!-- Hero -->
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1><?=sanitize($siteName)?></h1>
            <p><?=sanitize($tagline)?></p>
            <div class="hero-actions">
                <a href="<?=BASE_URL?>/user/explore.php" class="btn btn-primary btn-lg">
                    <img src="https://img.icons8.com/fluency-systems-regular/18/ffffff/compass.png" alt="">Explore Products
                </a>
                <a href="<?=BASE_URL?>/user/ai-chat.php" class="btn btn-secondary btn-lg">
                    <span class="ai-badge">AI</span>Ask Assistant
                </a>
            </div>
        </div>
        <div class="hero-visual">
            <img src="https://img.icons8.com/fluency-systems-regular/80/11999E/shopping-bag.png" alt="shopping" style="opacity:.25">
        </div>
    </div>
</section>

<!-- Categories -->
<?php if($categories):?>
<section class="section" style="background:var(--surface);border-bottom:1px solid var(--border)">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">
                <img src="https://img.icons8.com/fluency-systems-regular/22/11999E/tags.png" alt="">Shop by Category
            </h2>
            <a href="<?=BASE_URL?>/user/explore.php" class="section-link">
                View all <img src="https://img.icons8.com/fluency-systems-regular/14/11999E/forward.png" alt="">
            </a>
        </div>
        <div class="category-grid">
            <?php
            $catIcons = ['shopping-bag','smartphone','home','book','football','beauty','gamepad','music'];
            foreach($categories as $i=>$cat):?>
            <a href="<?=BASE_URL?>/user/explore.php?category=<?=$cat['slug']?>" class="category-card animate-in" style="animation-delay:<?=$i*0.05?>s">
                <div class="category-card-icon">
                    <img src="https://img.icons8.com/fluency-systems-regular/28/11999E/<?=$catIcons[$i % count($catIcons)]?>.png" alt="<?=sanitize($cat['category_name'])?>">
                </div>
                <h3><?=sanitize($cat['category_name'])?></h3>
                <p><?=$cat['product_count']?> products</p>
            </a>
            <?php endforeach;?>
        </div>
    </div>
</section>
<?php endif;?>

<!-- Featured -->
<?php if($featured):?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">
                <img src="https://img.icons8.com/fluency-systems-regular/22/11999E/star.png" alt="">Featured Products
            </h2>
            <a href="<?=BASE_URL?>/user/explore.php?featured=1" class="section-link">
                View all <img src="https://img.icons8.com/fluency-systems-regular/14/11999E/forward.png" alt="">
            </a>
        </div>
        <div class="product-grid">
            <?php foreach($featured as $p): $img=getProductImage($p); $price=getProductPrice($p); $disc=getDiscountPercent($p['price'],$p['sale_price']); ?>
            <div class="product-card animate-in">
                <?php if($disc>0):?><span class="sale-badge"><?=$disc?>% OFF</span><?php endif;?>
                <div class="product-card-img-wrap">
                    <a href="<?=BASE_URL?>/user/product.php?slug=<?=$p['slug']?>">
                        <img src="<?=$img?>" alt="<?=sanitize($p['name'])?>" class="product-card-img" loading="lazy">
                    </a>
                </div>
                <div class="product-card-body">
                    <div class="product-card-category"><?=sanitize($p['category_name']??'')?></div>
                    <a href="<?=BASE_URL?>/user/product.php?slug=<?=$p['slug']?>" class="product-card-title"><?=sanitize($p['name'])?></a>
                    <div class="product-card-price">
                        <span class="price-current"><?=formatPrice($price)?></span>
                        <?php if($disc>0):?><span class="price-original"><?=formatPrice($p['price'])?></span><span class="price-discount"><?=$disc?>%</span><?php endif;?>
                    </div>
                    <?=renderStars($p['rating'])?>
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
</section>
<?php endif;?>

<!-- Latest -->
<?php if($latest):?>
<section class="section" style="background:var(--surface);border-top:1px solid var(--border)">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">
                <img src="https://img.icons8.com/fluency-systems-regular/22/11999E/new.png" alt="">Latest Arrivals
            </h2>
            <a href="<?=BASE_URL?>/user/explore.php" class="section-link">
                View all <img src="https://img.icons8.com/fluency-systems-regular/14/11999E/forward.png" alt="">
            </a>
        </div>
        <div class="product-grid">
            <?php foreach($latest as $p): $img=getProductImage($p); $price=getProductPrice($p); $disc=getDiscountPercent($p['price'],$p['sale_price']); ?>
            <div class="product-card animate-in">
                <?php if($disc>0):?><span class="sale-badge"><?=$disc?>% OFF</span><?php endif;?>
                <div class="product-card-img-wrap">
                    <a href="<?=BASE_URL?>/user/product.php?slug=<?=$p['slug']?>">
                        <img src="<?=$img?>" alt="<?=sanitize($p['name'])?>" class="product-card-img" loading="lazy">
                    </a>
                </div>
                <div class="product-card-body">
                    <div class="product-card-category"><?=sanitize($p['category_name']??'')?></div>
                    <a href="<?=BASE_URL?>/user/product.php?slug=<?=$p['slug']?>" class="product-card-title"><?=sanitize($p['name'])?></a>
                    <div class="product-card-price">
                        <span class="price-current"><?=formatPrice($price)?></span>
                        <?php if($disc>0):?><span class="price-original"><?=formatPrice($p['price'])?></span><span class="price-discount"><?=$disc?>%</span><?php endif;?>
                    </div>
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
</section>
<?php endif;?>
<?php require_once __DIR__.'/../includes/footer.php';?>

