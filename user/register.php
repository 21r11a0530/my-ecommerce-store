<?php
$pageTitle = 'Register';
$activePage = 'register';
require_once __DIR__.'/../config/config.php';
if(isLoggedIn()) redirect('/user/profile.php');

$error = '';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['register'])){
    if(!verifyCSRF($_POST['csrf_token']??'')){ $error='Invalid request'; }
    else {
        $result = registerUser($_POST['name']??'',$_POST['email']??'',$_POST['phone']??'',$_POST['password']??'',$_POST['confirm_password']??'');
        if($result['success']){
            setFlash('success','Account created! Welcome, '.$result['user']['name'].'!');
            redirect('/user/index.php');
        } else $error = $result['message'];
    }
}
require_once __DIR__.'/../includes/header.php';
?>
<div class="auth-container" style="max-width:460px">
    <div class="auth-card animate-in">
        <div class="auth-logo">
            <img src="https://img.icons8.com/fluency-systems-filled/40/11999E/shopping-bag.png" alt="logo">
        </div>
        <h1>Create Account</h1>
        <p class="subtitle">Join us for an amazing shopping experience</p>
        <?php if($error):?><div class="flash flash-error"><span><?=$error?></span></div><?php endif;?>
        <form method="POST">
            <?=csrfField()?>
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" id="regName" class="form-control" required placeholder="Your full name" value="<?=sanitize($_POST['name']??'')?>">
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="regEmail" class="form-control" required placeholder="you@example.com" value="<?=sanitize($_POST['email']??'')?>">
            </div>
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" id="regPhone" class="form-control" placeholder="+91 98765 43210" value="<?=sanitize($_POST['phone']??'')?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" id="regPass" class="form-control" required placeholder="Min 6 chars" minlength="6">
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" id="regConfirm" class="form-control" required placeholder="Repeat password">
                </div>
            </div>
            <button type="submit" name="register" class="btn btn-primary btn-block btn-lg">Create Account</button>
        </form>
        <div class="auth-footer">
            Already have an account? <a href="<?=BASE_URL?>/user/login.php">Sign in</a>
        </div>
    </div>
</div>
<?php require_once __DIR__.'/../includes/footer.php';?>

