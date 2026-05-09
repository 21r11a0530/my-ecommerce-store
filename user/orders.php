<?php
$pageTitle = 'My Orders';
$activePage = 'orders';
require_once __DIR__.'/../config/config.php';
requireLogin();
$page = max(1,(int)($_GET['page']??1));
$result = getUserOrders($_SESSION['user_id'], $page);
$orders = $result['orders'];
$pagination = $result['pagination'];
require_once __DIR__.'/../includes/header.php';
?>
<section class="section">
<div class="container" style="max-width:900px">
    <h1 class="section-title">
        <img src="https://img.icons8.com/fluency-systems-regular/22/11999E/box.png" alt="">My Orders
    </h1>
    <?php if(empty($orders)):?>
    <div class="empty-state">
        <img src="https://img.icons8.com/fluency-systems-regular/64/9ab5b2/box.png" alt="" class="empty-state-icon">
        <h2>No orders yet</h2>
        <p>Start shopping to see your orders here</p>
        <a href="<?=BASE_URL?>/user/explore.php" class="btn btn-primary">Shop Now</a>
    </div>
    <?php else:?>
    <?php foreach($orders as $o):
        $items = getOrderItems($o['id']);
    ?>
    <div class="order-card animate-in">
        <div class="order-header">
            <div>
                <span class="order-number"><?=$o['order_number']?></span>
                <span class="order-date"><?=date('d M Y, h:i A',strtotime($o['created_at']))?></span>
            </div>
            <div class="d-flex gap-1">
                <span class="badge badge-<?=$o['order_status']?>"><?=ucfirst($o['order_status'])?></span>
                <span class="badge badge-<?=$o['payment_status']==='paid'?'paid':'pending'?>"><?=ucfirst($o['payment_status'])?></span>
            </div>
        </div>
        <div class="order-items-list">
            <?php foreach($items as $item):?>
            <div class="order-item-row">
                <div class="d-flex gap-1" style="align-items:center">
                    <img src="<?=getProductImage($item)?>" style="width:40px;height:40px;border-radius:6px;object-fit:cover">
                    <div>
                        <div><?=sanitize($item['name'])?></div>
                        <span class="text-muted" style="font-size:.8rem">Qty: <?=$item['quantity']?> × <?=formatPrice($item['price'])?></span>
                    </div>
                </div>
                <span class="cart-item-price"><?=formatPrice($item['total'])?></span>
            </div>
            <?php endforeach;?>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:1rem;padding-top:.75rem;border-top:1px solid var(--border)">
            <span class="text-muted"><?=ucfirst($o['payment_method'])?></span>
            <strong style="font-size:1.1rem"><?=formatPrice($o['total_amount'])?></strong>
        </div>
    </div>
    <?php endforeach;?>
    <?=renderPagination($pagination, BASE_URL.'/user/orders.php?')?>
    <?php endif;?>
</div>
</section>
<?php require_once __DIR__.'/../includes/footer.php';?>

