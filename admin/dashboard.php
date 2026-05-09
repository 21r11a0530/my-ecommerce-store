<?php
$pageTitle = 'Dashboard';
$adminPage = 'dashboard';
require_once __DIR__.'/../config/config.php';
requireAdmin();
$stats = getOrderStats();
$recent = getRecentOrders(8);
$monthly = getMonthlySales(6);
$topProducts = getTopProducts(5);
require_once __DIR__.'/../includes/sidebar.php';
?>
<div class="stats-grid">
    <div class="stat-card animate-in">
        <div class="stat-icon-wrap">
            <img src="https://img.icons8.com/fluency-systems-regular/22/11999E/money.png" alt="">
        </div>
        <div class="stat-body">
            <div class="stat-value"><?=formatPrice($stats['total_revenue'])?></div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
    <div class="stat-card animate-in stagger-1">
        <div class="stat-icon-wrap">
            <img src="https://img.icons8.com/fluency-systems-regular/22/11999E/shopping-cart.png" alt="">
        </div>
        <div class="stat-body">
            <div class="stat-value"><?=$stats['total_orders']?></div>
            <div class="stat-label">Total Orders</div>
        </div>
    </div>
    <div class="stat-card animate-in stagger-2">
        <div class="stat-icon-wrap">
            <img src="https://img.icons8.com/fluency-systems-regular/22/11999E/user-group-man-man.png" alt="">
        </div>
        <div class="stat-body">
            <div class="stat-value"><?=$stats['total_users']?></div>
            <div class="stat-label">Total Users</div>
        </div>
    </div>
    <div class="stat-card animate-in stagger-3">
        <div class="stat-icon-wrap">
            <img src="https://img.icons8.com/fluency-systems-regular/22/11999E/box.png" alt="">
        </div>
        <div class="stat-body">
            <div class="stat-value"><?=$stats['total_products']?></div>
            <div class="stat-label">Active Products</div>
        </div>
    </div>
</div>

<!-- Monthly Sales Chart -->
<?php if($monthly):?>
<div class="chart-container">
    <div class="chart-title">Monthly Revenue</div>
    <div class="bar-chart">
        <?php
        $maxRev = max(array_column($monthly,'revenue'))?:1;
        foreach($monthly as $m):
            $h = max(4, ($m['revenue']/$maxRev)*180);
        ?>
        <div class="bar-group">
            <div class="bar-value"><?=formatPrice($m['revenue'])?></div>
            <div class="bar" style="height:<?=$h?>px" title="<?=date('M Y',strtotime($m['month'].'-01'))?>: <?=formatPrice($m['revenue'])?>"></div>
            <div class="bar-label"><?=date('M',strtotime($m['month'].'-01'))?></div>
        </div>
        <?php endforeach;?>
    </div>
</div>
<?php endif;?>

<div class="grid-2">
    <!-- Recent Orders -->
    <div class="section-card">
        <div class="section-card-head">
            <span style="font-weight:700;font-size:.95rem">Recent Orders</span>
            <a href="<?=BASE_URL?>/admin/orders.php" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div style="overflow-x:auto">
        <table class="data-table">
            <thead><tr><th>Order</th><th>Customer</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach($recent as $o):?>
            <tr>
                <td><a href="<?=BASE_URL?>/admin/orders.php?view=<?=$o['id']?>" style="color:var(--primary);font-weight:600"><?=$o['order_number']?></a></td>
                <td><?=sanitize($o['user_name'])?></td>
                <td style="font-weight:600"><?=formatPrice($o['total_amount'])?></td>
                <td><span class="badge badge-<?=$o['order_status']?>"><?=ucfirst($o['order_status'])?></span></td>
            </tr>
            <?php endforeach;?>
            <?php if(empty($recent)):?><tr><td colspan="4" class="text-muted text-center" style="padding:1.5rem">No orders yet</td></tr><?php endif;?>
            </tbody>
        </table>
        </div>
    </div>
    <!-- Top Products -->
    <div class="section-card">
        <div class="section-card-head">
            <span style="font-weight:700;font-size:.95rem">Top Selling</span>
            <a href="<?=BASE_URL?>/admin/products.php" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div style="overflow-x:auto">
        <table class="data-table">
            <thead><tr><th>Product</th><th>Sold</th><th>Revenue</th></tr></thead>
            <tbody>
            <?php foreach($topProducts as $tp):?>
            <tr>
                <td style="font-weight:500"><?=sanitize($tp['name'])?></td>
                <td><?=$tp['total_sold']?></td>
                <td style="font-weight:600"><?=formatPrice($tp['total_revenue'])?></td>
            </tr>
            <?php endforeach;?>
            <?php if(empty($topProducts)):?><tr><td colspan="3" class="text-muted text-center" style="padding:1.5rem">No sales data yet</td></tr><?php endif;?>
            </tbody>
        </table>
        </div>
    </div>
</div>
</div></div>
<script src="<?=BASE_URL?>/assets/js/app.js"></script>
</body></html>

