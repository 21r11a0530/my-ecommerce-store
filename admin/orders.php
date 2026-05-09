<?php
$pageTitle = 'Orders';
$adminPage = 'orders';
require_once __DIR__.'/../config/config.php';
requireAdmin();
$db = getDB();

// Update status
if(isset($_POST['update_status'])&&verifyCSRF($_POST['csrf_token']??'')){
    updateOrderStatus((int)$_POST['order_id'], $_POST['order_status']);
    updatePaymentStatus((int)$_POST['order_id'], $_POST['payment_status']);
    setFlash('success','Order updated');
    redirect('/admin/orders.php');
}

// View single order
$viewId = (int)($_GET['view']??0);
if($viewId){
    $order = getOrder($viewId);
    $items = getOrderItems($viewId);
}

$filter = $_GET['status']??'';
$page = max(1,(int)($_GET['page']??1));
$where = "1=1";
$params = [];
if($filter){ $where .= " AND o.order_status=?"; $params[] = $filter; }
$countStmt = $db->prepare("SELECT COUNT(*) FROM orders o WHERE $where");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pag = paginate($total, ORDERS_PER_PAGE, $page);
$stmt = $db->prepare("SELECT o.*,u.name as user_name,u.email as user_email FROM orders o JOIN users u ON o.user_id=u.id WHERE $where ORDER BY o.created_at DESC LIMIT {$pag['per_page']} OFFSET {$pag['offset']}");
$stmt->execute($params);
$orders = $stmt->fetchAll();
require_once __DIR__.'/../includes/sidebar.php';
?>

<?php if($viewId && $order):?>
<!-- Order Detail -->
<a href="<?=BASE_URL?>/admin/orders.php" class="btn btn-secondary btn-sm mb-2">
    <img src="https://img.icons8.com/fluency-systems-regular/14/40514E/back.png" alt=""> Back to Orders
</a>
<div class="grid-2">
    <div class="card">
        <h3 class="form-header">Order #<?=$order['order_number']?></h3>
        <p><strong>Customer:</strong> <?=sanitize($order['user_name'])?> (<?=sanitize($order['user_email'])?>)</p>
        <p><strong>Date:</strong> <?=date('d M Y, h:i A',strtotime($order['created_at']))?></p>
        <p><strong>Payment:</strong> <?=ucfirst($order['payment_method'])?> — <span class="badge badge-<?=$order['payment_status']==='paid'?'paid':'pending'?>"><?=ucfirst($order['payment_status'])?></span></p>
        <p><strong>Shipping:</strong> <?=sanitize($order['shipping_name'])?>, <?=sanitize($order['shipping_phone'])?><br><?=sanitize($order['shipping_address'])?>, <?=sanitize($order['shipping_city'])?> <?=sanitize($order['shipping_state'])?> - <?=sanitize($order['shipping_pincode'])?></p>
        <hr style="border:none;border-top:1px solid var(--border);margin:1rem 0">
        <form method="POST" class="d-flex gap-1" style="align-items:flex-end">
            <?=csrfField()?>
            <input type="hidden" name="order_id" value="<?=$order['id']?>">
            <div class="form-group" style="margin:0"><label class="form-label">Order Status</label>
                <select name="order_status" class="form-control">
                <?php foreach(['pending','processing','shipped','delivered','cancelled'] as $s):?>
                <option value="<?=$s?>" <?=$order['order_status']===$s?'selected':''?>><?=ucfirst($s)?></option>
                <?php endforeach;?></select>
            </div>
            <div class="form-group" style="margin:0"><label class="form-label">Payment</label>
                <select name="payment_status" class="form-control">
                <?php foreach(['pending','paid','failed','refunded'] as $s):?>
                <option value="<?=$s?>" <?=$order['payment_status']===$s?'selected':''?>><?=ucfirst($s)?></option>
                <?php endforeach;?></select>
            </div>
            <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
        </form>
    </div>
    <div class="card">
        <h3 class="form-header">Order Items</h3>
        <?php foreach($items as $item):?>
        <div class="order-item-row"><span><?=sanitize($item['name'])?> × <?=$item['quantity']?></span><span><?=formatPrice($item['total'])?></span></div>
        <?php endforeach;?>
        <hr style="border:none;border-top:1px solid var(--border);margin:.75rem 0">
        <div class="summary-row"><span>Subtotal</span><span><?=formatPrice($order['subtotal'])?></span></div>
        <?php if($order['discount']>0):?><div class="summary-row text-success"><span>Discount</span><span>-<?=formatPrice($order['discount'])?></span></div><?php endif;?>
        <div class="summary-row"><span>Delivery</span><span><?=formatPrice($order['delivery_charge'])?></span></div>
        <div class="summary-row summary-total"><span>Total</span><span><?=formatPrice($order['total_amount'])?></span></div>
    </div>
</div>
<?php else:?>
<!-- Orders List -->
<div class="tabs" style="margin-bottom:1.25rem">
    <a href="?status=" class="tab <?=!$filter?'active':''?>">All Orders</a>
    <a href="?status=pending" class="tab <?=$filter==='pending'?'active':''?>">Pending</a>
    <a href="?status=processing" class="tab <?=$filter==='processing'?'active':''?>">Processing</a>
    <a href="?status=shipped" class="tab <?=$filter==='shipped'?'active':''?>">Shipped</a>
    <a href="?status=delivered" class="tab <?=$filter==='delivered'?'active':''?>">Delivered</a>
    <a href="?status=cancelled" class="tab <?=$filter==='cancelled'?'active':''?>">Cancelled</a>
</div>
<table class="data-table">
    <thead><tr><th>Order #</th><th>Customer</th><th>Amount</th><th>Payment</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($orders as $o):?>
    <tr>
        <td><strong><?=$o['order_number']?></strong></td>
        <td><?=sanitize($o['user_name'])?></td>
        <td><?=formatPrice($o['total_amount'])?></td>
        <td><span class="badge badge-<?=$o['payment_status']==='paid'?'paid':'pending'?>"><?=ucfirst($o['payment_status'])?></span></td>
        <td><span class="badge badge-<?=$o['order_status']?>"><?=ucfirst($o['order_status'])?></span></td>
        <td class="text-muted"><?=timeAgo($o['created_at'])?></td>
        <td>
            <a href="?view=<?=$o['id']?>" class="btn btn-sm btn-secondary">
                <img src="https://img.icons8.com/fluency-systems-regular/13/40514E/visible.png" alt="">View
            </a>
        </td>
    </tr>
    <?php endforeach;?>
    <?php if(empty($orders)):?><tr><td colspan="7" class="text-center text-muted" style="padding:2rem">No orders found</td></tr><?php endif;?>
    </tbody>
</table>
<?=renderPagination($pag, BASE_URL.'/admin/orders.php?'.($filter?"status=$filter&":''))?>
<?php endif;?>
</div></div>
<script src="<?=BASE_URL?>/assets/js/app.js"></script>
</body></html>

