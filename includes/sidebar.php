<?php if(!defined('BASE_URL')) require_once __DIR__.'/../config/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="theme-color" content="#11999E">
    <meta name="base-url" content="<?=BASE_URL?>">
    <title><?=sanitize($pageTitle ?? 'Admin')?> — <?=getSetting('site_name','ShopVibe')?> Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=BASE_URL?>/assets/css/style.css">
    <link rel="stylesheet" href="<?=BASE_URL?>/assets/css/admin.css">
</head>
<body class="admin-body">
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <a href="<?=BASE_URL?>/admin/dashboard.php" class="sidebar-logo">
            <img src="https://img.icons8.com/fluency-systems-filled/22/11999E/shopping-bag.png" alt="logo">
            <span><?=getSetting('site_name','ShopVibe')?></span>
        </a>
        <button class="sidebar-close" onclick="document.getElementById('adminSidebar').classList.remove('open')" aria-label="Close">
            <img src="https://img.icons8.com/fluency-systems-regular/18/40514E/multiply.png" alt="close">
        </button>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Main</div>
        <a href="<?=BASE_URL?>/admin/dashboard.php" class="sidebar-link <?=($adminPage??'')==='dashboard'?'active':''?>">
            <img src="https://img.icons8.com/fluency-systems-regular/18/11999E/combo-chart.png" alt="">Dashboard
        </a>
        <a href="<?=BASE_URL?>/admin/products.php" class="sidebar-link <?=($adminPage??'')==='products'?'active':''?>">
            <img src="https://img.icons8.com/fluency-systems-regular/18/11999E/box.png" alt="">Products
        </a>
        <a href="<?=BASE_URL?>/admin/categories.php" class="sidebar-link <?=($adminPage??'')==='categories'?'active':''?>">
            <img src="https://img.icons8.com/fluency-systems-regular/18/11999E/tags.png" alt="">Categories
        </a>
        <a href="<?=BASE_URL?>/admin/orders.php" class="sidebar-link <?=($adminPage??'')==='orders'?'active':''?>">
            <img src="https://img.icons8.com/fluency-systems-regular/18/11999E/shopping-cart.png" alt="">Orders
        </a>
        <a href="<?=BASE_URL?>/admin/users.php" class="sidebar-link <?=($adminPage??'')==='users'?'active':''?>">
            <img src="https://img.icons8.com/fluency-systems-regular/18/11999E/user-group-man-man.png" alt="">Users
        </a>
        <div class="sidebar-section-label">Insights</div>
        <a href="<?=BASE_URL?>/admin/analytics.php" class="sidebar-link <?=($adminPage??'')==='analytics'?'active':''?>">
            <img src="https://img.icons8.com/fluency-systems-regular/18/11999E/graph.png" alt="">Analytics
        </a>
        <a href="<?=BASE_URL?>/admin/settings.php" class="sidebar-link <?=($adminPage??'')==='settings'?'active':''?>">
            <img src="https://img.icons8.com/fluency-systems-regular/18/11999E/settings.png" alt="">Settings
        </a>
        <hr class="sidebar-divider">
        <a href="<?=BASE_URL?>/user/index.php" class="sidebar-link">
            <img src="https://img.icons8.com/fluency-systems-regular/18/40514E/internet.png" alt="">View Store
        </a>
        <a href="<?=BASE_URL?>/user/logout.php" class="sidebar-link" style="color:var(--danger)">
            <img src="https://img.icons8.com/fluency-systems-regular/18/d64f3c/exit.png" alt="">Logout
        </a>
    </nav>
</aside>
<div class="admin-main">
    <header class="admin-header">
        <button class="admin-menu-btn" onclick="document.getElementById('adminSidebar').classList.toggle('open')" aria-label="Menu">
            <img src="https://img.icons8.com/fluency-systems-regular/20/40514E/menu.png" alt="menu">
        </button>
        <h1 class="admin-page-title"><?=sanitize($pageTitle ?? 'Dashboard')?></h1>
        <div class="admin-header-right">
            <div class="admin-user">
                <div class="admin-user-avatar"><?=strtoupper(substr($_SESSION['user_name']??'A',0,1))?></div>
                <?=sanitize($_SESSION['user_name'] ?? 'Admin')?>
            </div>
        </div>
    </header>
    <div class="admin-content">
    <?php $flash = getFlash(); if($flash): ?>
    <div class="flash flash-<?=$flash['type']?>" id="flashMsg">
        <span><?=$flash['message']?></span>
        <button onclick="this.parentElement.remove()" class="flash-close">&times;</button>
    </div>
    <?php endif; ?>

