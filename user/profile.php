<?php
$pageTitle = 'My Profile';
$activePage = 'profile';
require_once __DIR__.'/../config/config.php';
requireLogin();
$user = getCurrentUser();
$error = ''; $success = '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!verifyCSRF($_POST['csrf_token']??'')){ $error='Invalid request'; }
    elseif(isset($_POST['update_profile'])){
        $r = updateProfile($user['id'], $_POST);
        if($r['success']){ $success=$r['message']; $user=getCurrentUser(); } else $error=$r['message'];
    } elseif(isset($_POST['change_password'])){
        $r = changePassword($user['id'],$_POST['current_password'],$_POST['new_password'],$_POST['confirm_password']);
        if($r['success']) $success=$r['message']; else $error=$r['message'];
    }
}
require_once __DIR__.'/../includes/header.php';
?>
<section class="section">
<div class="container" style="max-width:800px">
    <div class="profile-header">
        <div class="profile-avatar"><?=strtoupper(substr($user['name'],0,1))?></div>
        <div class="profile-info">
            <h1><?=sanitize($user['name'])?></h1>
            <p><?=sanitize($user['email'])?> • Member since <?=date('M Y',strtotime($user['created_at']))?></p>
        </div>
    </div>
    <?php if($error):?><div class="flash flash-error"><span><?=$error?></span></div><?php endif;?>
    <?php if($success):?><div class="flash flash-success"><span><?=$success?></span></div><?php endif;?>

    <div class="tabs">
        <button class="tab active" onclick="switchTab('tabProfile',this)">
            <img src="https://img.icons8.com/fluency-systems-regular/15/40514E/user.png" alt="" style="vertical-align:middle;margin-right:.3rem">Profile
        </button>
        <button class="tab" onclick="switchTab('tabPassword',this)">
            <img src="https://img.icons8.com/fluency-systems-regular/15/40514E/lock.png" alt="" style="vertical-align:middle;margin-right:.3rem">Password
        </button>
    </div>

    <div id="tabProfile" class="tab-content active">
        <form method="POST" class="card">
            <?=csrfField()?>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="<?=sanitize($user['name'])?>" required></div>
                <div class="form-group"><label class="form-label">Phone</label><input type="tel" name="phone" class="form-control" value="<?=sanitize($user['phone']??'')?>"></div>
            </div>
            <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"><?=sanitize($user['address']??'')?></textarea></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="<?=sanitize($user['city']??'')?>"></div>
                <div class="form-group"><label class="form-label">State</label><input type="text" name="state" class="form-control" value="<?=sanitize($user['state']??'')?>"></div>
            </div>
            <div class="form-group"><label class="form-label">Pincode</label><input type="text" name="pincode" class="form-control" value="<?=sanitize($user['pincode']??'')?>" style="max-width:200px"></div>
            <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
        </form>
    </div>

    <div id="tabPassword" class="tab-content">
        <form method="POST" class="card">
            <?=csrfField()?>
            <div class="form-group"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control" required minlength="6"></div>
                <div class="form-group"><label class="form-label">Confirm New Password</label><input type="password" name="confirm_password" class="form-control" required></div>
            </div>
            <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
        </form>
    </div>
</div>
</section>
<?php require_once __DIR__.'/../includes/footer.php';?>

