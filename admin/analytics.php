<?php
$pageTitle = 'Analytics';
$adminPage = 'analytics';
require_once __DIR__.'/../config/config.php';
requireAdmin();
$db = getDB();
$stats = getOrderStats();
$monthly = getMonthlySales(12);
$topProducts = getTopProducts(10);

// Revenue by category
$catRevenue = $db->query("SELECT c.category_name,SUM(oi.total) as revenue,COUNT(DISTINCT o.id) as orders FROM order_items oi JOIN products p ON oi.product_id=p.id JOIN categories c ON p.category_id=c.id JOIN orders o ON oi.order_id=o.id WHERE o.payment_status='paid' GROUP BY c.id ORDER BY revenue DESC")->fetchAll();

// New users per month
$newUsers = $db->query("SELECT DATE_FORMAT(created_at,'%Y-%m') as month,COUNT(*) as count FROM users WHERE role='user' AND created_at >= DATE_SUB(NOW(),INTERVAL 6 MONTH) GROUP BY month ORDER BY month")->fetchAll();

require_once __DIR__.'/../includes/sidebar.php';
?>
<div class="stats-grid">
    <div class="stat-card animate-in">
        <div class="stat-icon-wrap"><img src="https://img.icons8.com/fluency-systems-regular/22/11999E/money.png" alt=""></div>
        <div class="stat-body"><div class="stat-value"><?=formatPrice($stats['total_revenue'])?></div><div class="stat-label">Total Revenue</div></div>
    </div>
    <div class="stat-card animate-in stagger-1">
        <div class="stat-icon-wrap"><img src="https://img.icons8.com/fluency-systems-regular/22/11999E/shopping-cart.png" alt=""></div>
        <div class="stat-body"><div class="stat-value"><?=$stats['total_orders']?></div><div class="stat-label">Total Orders</div></div>
    </div>
    <div class="stat-card animate-in stagger-2">
        <div class="stat-icon-wrap"><img src="https://img.icons8.com/fluency-systems-regular/22/11999E/time.png" alt=""></div>
        <div class="stat-body"><div class="stat-value"><?=$stats['pending_orders']?></div><div class="stat-label">Pending Orders</div></div>
    </div>
    <div class="stat-card animate-in stagger-3">
        <div class="stat-icon-wrap"><img src="https://img.icons8.com/fluency-systems-regular/22/11999E/user-group-man-man.png" alt=""></div>
        <div class="stat-body"><div class="stat-value"><?=$stats['total_users']?></div><div class="stat-label">Total Customers</div></div>
    </div>
</div>

<!-- Monthly Revenue Chart -->
<?php if($monthly):?>
<div class="chart-container">
    <div class="chart-title">Monthly Revenue (Last 12 Months)</div>
    <div class="bar-chart">
    <?php $maxRev=max(array_column($monthly,'revenue'))?:1;
    foreach($monthly as $m): $h=max(4,($m['revenue']/$maxRev)*180); ?>
        <div class="bar-group">
            <div class="bar-value"><?=formatPrice($m['revenue'])?></div>
            <div class="bar" style="height:<?=$h?>px"></div>
            <div class="bar-label"><?=date('M\'y',strtotime($m['month'].'-01'))?></div>
        </div>
    <?php endforeach;?>
    </div>
</div>
<?php endif;?>

<div class="grid-2">
    <!-- Top Products -->
    <div class="card">
        <h3 class="form-header">Top Selling Products</h3>
        <table class="data-table">
            <thead><tr><th>#</th><th>Product</th><th>Units Sold</th><th>Revenue</th></tr></thead>
            <tbody>
            <?php foreach($topProducts as $i=>$tp):?>
            <tr>
                <td><?=$i+1?></td>
                <td><?=sanitize($tp['name'])?></td>
                <td><?=$tp['total_sold']?></td>
                <td><?=formatPrice($tp['total_revenue'])?></td>
            </tr>
            <?php endforeach;?>
            <?php if(empty($topProducts)):?><tr><td colspan="4" class="text-muted text-center">No sales data</td></tr><?php endif;?>
            </tbody>
        </table>
    </div>

    <!-- Revenue by Category -->
    <div class="card">
        <h3 class="form-header">Revenue by Category</h3>
        <table class="data-table">
            <thead><tr><th>Category</th><th>Orders</th><th>Revenue</th></tr></thead>
            <tbody>
            <?php foreach($catRevenue as $cr):?>
            <tr>
                <td><?=sanitize($cr['category_name'])?></td>
                <td><?=$cr['orders']?></td>
                <td><?=formatPrice($cr['revenue'])?></td>
            </tr>
            <?php endforeach;?>
            <?php if(empty($catRevenue)):?><tr><td colspan="3" class="text-muted text-center">No data</td></tr><?php endif;?>
            </tbody>
        </table>
    </div>
</div>
</div></div>
<script src="<?=BASE_URL?>/assets/js/app.js"></script>
</body></html>

