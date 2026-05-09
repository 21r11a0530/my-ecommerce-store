<?php
$pageTitle = 'Login';
$activePage = 'login';
require_once __DIR__.'/../config/config.php';
if(isLoggedIn()) redirect('/user/profile.php');

$error = '';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['login'])){
    if(!verifyCSRF($_POST['csrf_token']??'')){ $error='Invalid request'; }
    else {
        $result = loginUser($_POST['email']??'', $_POST['password']??'');
        if($result['success']){
            setFlash('success','Welcome back, '.$result['user']['name'].'!');
            redirect(isAdmin()?'/admin/dashboard.php':'/user/index.php');
        } else $error = $result['message'];
    }
}
require_once __DIR__.'/../includes/header.php';
?>
<div class="auth-container">
    <div class="auth-card animate-in">
        <div class="auth-logo">
            <img src="https://img.icons8.com/fluency-systems-filled/40/11999E/shopping-bag.png" alt="logo">
        </div>
        <h1>Welcome Back</h1>
        <p class="subtitle">Sign in to your account</p>
        <?php if($error):?><div class="flash flash-error"><span><?=$error?></span></div><?php endif;?>
        <form method="POST">
            <?=csrfField()?>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="loginEmail" class="form-control" required placeholder="you@example.com" value="<?=sanitize($_POST['email']??'')?>">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="loginPassword" class="form-control" required placeholder="Enter your password">
            </div>
            <button type="submit" name="login" class="btn btn-primary btn-block btn-lg">Sign In</button>
        </form>
        <div class="auth-footer">
            Don't have an account? <a href="<?=BASE_URL?>/user/register.php">Create one</a>
        </div>
    </div>
</div>
<?php require_once __DIR__.'/../includes/footer.php';?>

