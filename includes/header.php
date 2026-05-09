<?php if(!defined('BASE_URL')) require_once __DIR__.'/../config/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="description" content="<?=sanitize($pageDescription ?? getSetting('site_tagline','AI-Powered Shopping Experience'))?>">
    <meta name="theme-color" content="#11999E">
    <meta name="base-url" content="<?=BASE_URL?>">
    <title><?=sanitize($pageTitle ?? 'Home')?> — <?=getSetting('site_name','ShopVibe')?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://img.icons8.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=BASE_URL?>/assets/css/style.css">
    <?php if(!empty($extraCSS)) echo $extraCSS; ?>
</head>
<body>
<?php include __DIR__.'/navbar.php'; ?>
<main class="main-content">
<?php
$flash = getFlash();
if ($flash): ?>
<div class="flash flash-<?=$flash['type']?>" id="flashMsg">
    <span><?=$flash['message']?></span>
    <button onclick="this.parentElement.remove()" class="flash-close">&times;</button>
</div>
<?php endif; ?>

