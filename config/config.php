<?php
/**
 * Application Bootstrap
 * Include this file at the top of every page
 */
// Load config files
require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/database.php';

// Start secure session
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_samesite', 'Lax');
    session_set_cookie_params(SESSION_LIFETIME ?? 86400);
    session_start();
}


// Load all function files
$funcDir = __DIR__ . '/../functions/';
require_once $funcDir . 'helper.php';
require_once $funcDir . 'auth.php';
require_once $funcDir . 'product.php';
require_once $funcDir . 'cart.php';
require_once $funcDir . 'order.php';
require_once $funcDir . 'payment.php';
require_once $funcDir . 'ai-chat.php';

// Set default timezone
date_default_timezone_set('Asia/Kolkata');

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');