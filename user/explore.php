<?php
$pageTitle = 'Explore';
$activePage = 'explore';
require_once __DIR__.'/../config/config.php';
$search = trim($_GET['search']??'');
$category = trim($_GET['category']??'');
$minPrice = $_GET['min_price']??'';
$maxPrice = $_GET['max_price']??'';
$sort = $_GET['sort']??'newest';
$page = max(1,(int)($_GET['page']??1));

// AJAX search results
if(isset($_GET['ajax'])){
    $result = getProducts(['search'=>$search,'per_page'=>5]);
    foreach($result['products'] as $p){
        $img = getProductImage($p);
        echo '<a href="'.BASE_URL.'/user/product.php?slug='.$p['slug'].'" class="search-result-item">';
        echo '<img src="'.$img.'" style="width:38px;height:38px;border-radius:6px;object-fit:cover;border:1px solid var(--border)">';
        echo '<div><div style="font-weight:500;font-size:.85rem;color:var(--text)">'.sanitize($p['name']).'</div><div style="font-size:.78rem;color:var(--primary)">'.formatPrice(getProductPrice($p)).'</div></div>';
        echo '</a>';
    }
    if(empty($result['products'])) echo '<div class="search-result-item" style="color:var(--text3)">No products found</div>';
    exit;
}

$result = getProducts(['search'=>$search,'category'=>$category,'min_price'=>$minPrice,'max_price'=>$maxPrice,'sort'=>$sort,'page'=>$page]);
$products = $result['products'];
$pagination = $result['pagination'];
$categories = getCategories();
$qp = $_GET; unset($qp['page']);
$baseUrl = BASE_URL.'/user/explore.php?'.http_build_query($qp).'&';

require_once __DIR__.'/../includes/header.php';
?>
<section class="section">
<div class="container">
    <div class="section-header" style="margin-bottom:1.25rem">
        <h1 class="section-title">
            <img src="https://img.icons8.com/fluency-systems-regular/22/11999E/compass.png" alt="">Explore Products
        </h1>
    </div>

    <!-- Filters -->
    <div class="filter-bar">
        <form action="" method="GET" style="display:contents">
            <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?=sanitize($search)?>" style="max-width:240px">
            <select name="category" class="form-control" onchange="this.form.submit()" style="max-width:180px">
                <option value="">All Categories</option>
                <?php foreach($categories as $c):?>
                <option value="<?=$c['slug']?>" <?=$category===$c['slug']?'selected':''?>><?=sanitize($c['category_name'])?></option>
                <?php endforeach;?>
            </select>
            <input type="number" name="min_price" class="form-control" placeholder="Min price" value="<?=sanitize($minPrice)?>" style="max-width:110px">
            <input type="number" name="max_price" class="form-control" placeholder="Max price" value="<?=sanitize($maxPrice)?>" style="max-width:110px">
            <select name="sort" class="form-control" onchange="this.form.submit()" style="max-width:160px">
                <option value="newest" <?=$sort==='newest'?'selected':''?>>Newest First</option>
                <option value="price_low" <?=$sort==='price_low'?'selected':''?>>Price: Low to High</option>
                <option value="price_high" <?=$sort==='price_high'?'selected':''?>>Price: High to Low</option>
                <option value="popular" <?=$sort==='popular'?'selected':''?>>Most Popular</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">
                <img src="https://img.icons8.com/fluency-systems-regular/14/ffffff/filter.png" alt="">Filter
            </button>
            <?php if($search||$category||$minPrice||$maxPrice):?>
            <a href="<?=BASE_URL?>/user/explore.php" class="btn btn-secondary btn-sm">Clear</a>
            <?php endif;?>
        </form>
    </div>

    <p class="text-muted mb-2" style="font-size:.85rem"><?=$pagination['total']?> product<?=$pagination['total']!=1?'s':''?> found</p>

    <?php if(empty($products)):?>
    <div class="empty-state">
        <img src="https://img.icons8.com/fluency-systems-regular/60/9ab5b2/search.png" alt="" class="empty-state-icon">
        <h2>No Products Found</h2>
        <p>Try adjusting your filters or search terms</p>
        <a href="<?=BASE_URL?>/user/explore.php" class="btn btn-primary">Clear Filters</a>
    </div>
    <?php else:?>
    <div class="product-grid">
        <?php foreach($products as $p): $img=getProductImage($p); $price=getProductPrice($p); $disc=getDiscountPercent($p['price'],$p['sale_price']); ?>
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
    <?=renderPagination($pagination, $baseUrl)?>
    <?php endif;?>
</div>
</section>
<?php require_once __DIR__.'/../includes/footer.php';?>

