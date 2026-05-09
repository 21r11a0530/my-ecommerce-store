<?php
$pageTitle = 'Products';
$adminPage = 'products';
require_once __DIR__.'/../config/config.php';
requireAdmin();

if(isset($_GET['delete'])&&is_numeric($_GET['delete'])){
    deleteProduct((int)$_GET['delete']);
    setFlash('success','Product deleted');
    redirect('/admin/products.php');
}

$search = trim($_GET['search']??'');
$page = max(1,(int)($_GET['page']??1));
$result = getProducts(['search'=>$search,'page'=>$page,'per_page'=>15]);
$products = $result['products'];
$pagination = $result['pagination'];
require_once __DIR__.'/../includes/sidebar.php';
?>
<div class="admin-actions">
    <form action="" method="GET" class="d-flex gap-1 align-center">
        <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?=sanitize($search)?>" style="max-width:280px">
        <button type="submit" class="btn btn-secondary btn-sm">
            <img src="https://img.icons8.com/fluency-systems-regular/14/40514E/search.png" alt="">Search
        </button>
    </form>
    <a href="<?=BASE_URL?>/admin/add-product.php" class="btn btn-primary">
        <img src="https://img.icons8.com/fluency-systems-regular/16/ffffff/plus.png" alt="">Add Product
    </a>
</div>
<div class="section-card">
<div style="overflow-x:auto">
<table class="data-table">
    <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($products as $p):?>
    <tr>
        <td><img src="<?=getProductImage($p)?>" alt=""></td>
        <td><strong><?=sanitize($p['name'])?></strong><br><small class="text-muted"><?=sanitize($p['sku']??'')?></small></td>
        <td><?=sanitize($p['category_name']??'—')?></td>
        <td>
            <?php if($p['sale_price']&&$p['sale_price']<$p['price']):?>
            <span class="price-current"><?=formatPrice($p['sale_price'])?></span><br>
            <small class="price-original"><?=formatPrice($p['price'])?></small>
            <?php else:?><?=formatPrice($p['price'])?><?php endif;?>
        </td>
        <td>
            <?php if($p['stock']>10):?><span class="text-success"><?=$p['stock']?></span>
            <?php elseif($p['stock']>0):?><span style="color:var(--warning)"><?=$p['stock']?></span>
            <?php else:?><span class="text-danger">0</span><?php endif;?>
        </td>
        <td>
            <?php if($p['is_featured']):?>
            <img src="https://img.icons8.com/fluency-systems-regular/16/f5a623/star.png" alt="featured">
            <?php else:?><span class="text-muted">—</span><?php endif;?>
        </td>
        <td>
            <div class="table-actions">
                <a href="<?=BASE_URL?>/admin/edit-product.php?id=<?=$p['id']?>" class="btn btn-sm btn-secondary">
                    <img src="https://img.icons8.com/fluency-systems-regular/13/40514E/edit.png" alt="">Edit
                </a>
                <a href="<?=BASE_URL?>/admin/products.php?delete=<?=$p['id']?>" class="btn btn-sm btn-danger" onclick="return confirmDelete()">
                    <img src="https://img.icons8.com/fluency-systems-regular/13/ffffff/trash.png" alt="">Del
                </a>
            </div>
        </td>
    </tr>
    <?php endforeach;?>
    <?php if(empty($products)):?><tr><td colspan="7" class="text-center text-muted" style="padding:2rem">No products found</td></tr><?php endif;?>
    </tbody>
</table>
</div>
</div>
<?=renderPagination($pagination, BASE_URL.'/admin/products.php?'.($search?"search=$search&":''))?>
</div></div>
<script src="<?=BASE_URL?>/assets/js/app.js"></script>
</body></html>

