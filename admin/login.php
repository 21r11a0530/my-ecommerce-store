<?php
$pageTitle = 'Admin Login';
require_once __DIR__.'/../config/config.php';
if(isAdmin()) redirect('/admin/dashboard.php');

$error = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!verifyCSRF($_POST['csrf_token']??'')){ $error='Invalid request'; }
    else {
        $result = loginUser($_POST['email']??'',$_POST['password']??'');
        if($result['success'] && $result['user']['role']==='admin'){
            redirect('/admin/dashboard.php');
        } else $error = $result['success']?'Not an admin account':$result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="theme-color" content="#11999E">
    <title>Admin Login — <?=getSetting('site_name','ShopVibe')?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=BASE_URL?>/assets/css/style.css">
</head>
<body style="background:var(--bg)">
<div class="auth-container" style="margin-top:5rem">
    <div class="auth-card animate-in">
        <div class="auth-logo">
            <img src="https://img.icons8.com/fluency-systems-filled/40/11999E/settings.png" alt="admin">
        </div>
        <h1>Admin Panel</h1>
        <p class="subtitle">Sign in to manage your store</p>
        <?php if($error):?><div class="flash flash-error"><span><?=$error?></span></div><?php endif;?>
        <form method="POST">
            <?=csrfField()?>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="adminEmail" class="form-control" required placeholder="admin@example.com">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="adminPassword" class="form-control" required placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Sign In to Admin</button>
        </form>
        <div class="auth-footer">
            <a href="<?=BASE_URL?>/user/index.php" style="display:inline-flex;align-items:center;gap:.3rem">
                <img src="https://img.icons8.com/fluency-systems-regular/14/11999E/back.png" alt="">Back to Store
            </a>
        </div>
    </div>
</div>
</body></html>

