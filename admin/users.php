<?php
$pageTitle = 'Users';
$adminPage = 'users';
require_once __DIR__.'/../config/config.php';
requireAdmin();
$db = getDB();

if(isset($_GET['toggle'])&&is_numeric($_GET['toggle'])){
    $uid = (int)$_GET['toggle'];
    $u = $db->prepare("SELECT is_active FROM users WHERE id=? AND id!=?")->execute([$uid,$_SESSION['user_id']]);
    $u = $db->prepare("SELECT is_active FROM users WHERE id=? AND id!=?");
    $u->execute([$uid,$_SESSION['user_id']]);
    $usr = $u->fetch();
    if($usr){
        $new = $usr['is_active']?0:1;
        $db->prepare("UPDATE users SET is_active=? WHERE id=?")->execute([$new,$uid]);
        setFlash('success','User '.($new?'activated':'blocked'));
    }
    redirect('/admin/users.php');
}

$search = trim($_GET['search']??'');
$page = max(1,(int)($_GET['page']??1));
$where = "role='user'"; $params = [];
if($search){ $where .= " AND (name LIKE ? OR email LIKE ?)"; $s="%$search%"; $params=[$s,$s]; }
$countStmt = $db->prepare("SELECT COUNT(*) FROM users WHERE $where");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pag = paginate($total, USERS_PER_PAGE, $page);
$stmt = $db->prepare("SELECT u.*,(SELECT COUNT(*) FROM orders WHERE user_id=u.id) as order_count,(SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE user_id=u.id AND payment_status='paid') as total_spent FROM users u WHERE $where ORDER BY u.created_at DESC LIMIT {$pag['per_page']} OFFSET {$pag['offset']}");
$stmt->execute($params);
$users = $stmt->fetchAll();
require_once __DIR__.'/../includes/sidebar.php';
?>
<div class="admin-actions">
    <form action="" method="GET" class="d-flex gap-1">
        <input type="text" name="search" class="form-control" placeholder="Search users..." value="<?=sanitize($search)?>" style="max-width:300px">
        <button type="submit" class="btn btn-secondary btn-sm">
            <img src="https://img.icons8.com/fluency-systems-regular/14/40514E/search.png" alt="">Search
        </button>
    </form>
</div>
<table class="data-table">
    <thead><tr><th>User</th><th>Email</th><th>Phone</th><th>Orders</th><th>Spent</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($users as $u):?>
    <tr>
        <td><strong><?=sanitize($u['name'])?></strong></td>
        <td><?=sanitize($u['email'])?></td>
        <td><?=sanitize($u['phone']??'—')?></td>
        <td><?=$u['order_count']?></td>
        <td><?=formatPrice($u['total_spent'])?></td>
        <td><?=$u['is_active']?'<span class="badge badge-delivered">Active</span>':'<span class="badge badge-cancelled">Blocked</span>'?></td>
        <td class="text-muted"><?=timeAgo($u['created_at'])?></td>
        <td><a href="?toggle=<?=$u['id']?>" class="btn btn-sm <?=$u['is_active']?'btn-danger':'btn-primary'?>"><?=$u['is_active']?'Block':'Activate'?></a></td>
    </tr>
    <?php endforeach;?>
    <?php if(empty($users)):?><tr><td colspan="8" class="text-center text-muted" style="padding:2rem">No users found</td></tr><?php endif;?>
    </tbody>
</table>
<?=renderPagination($pag, BASE_URL.'/admin/users.php?'.($search?"search=$search&":''))?>
</div></div>
<script src="<?=BASE_URL?>/assets/js/app.js"></script>
</body></html>

