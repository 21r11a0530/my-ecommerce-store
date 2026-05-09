<?php
/**
 * Application Constants
 * Update BASE_URL for cPanel deployment
 */

// ── URL & Paths ──────────────────────────────────────────────
define('BASE_URL', (function() {
    // Detect base URL dynamically so it works on both localhost and cPanel
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    // Use the script path to auto-detect the subfolder depth
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    // Find the project root (2 levels up from current script at most)
    $parts = explode('/', trim($scriptDir, '/'));
    // The project root folder is the first path segment (e.g. "My e-comm")
    $root = isset($parts[0]) && $parts[0] !== '' ? '/' . $parts[0] : '';
    return $scheme . '://' . $host . $root;
})());
define('UPLOAD_DIR',         __DIR__ . '/../assets/uploads/');

// ── Product Image System ──────────────────────────────────────
// HOW IT WORKS:
//   1. Images are physically stored at:  assets/uploads/products/<filename>
//   2. The database stores ONLY the filename (e.g. "iphone15.jpg")
//   3. getProductImage() builds the full URL at render time
//   4. To add/change a product image:
//      a) Upload the file into:  assets/uploads/products/
//      b) Update the 'image' column in the products table with just the filename
//   5. If no image is found → falls back to assets/images/no-image.svg
define('PRODUCT_UPLOAD_DIR', __DIR__ . '/../assets/uploads/products/');
define('PRODUCT_UPLOAD_URL', 'assets/uploads/products'); // relative URL segment
define('PRODUCT_FALLBACK',   'assets/images/no-image.svg');
define('MAX_FILE_SIZE',      5 * 1024 * 1024); // 5MB

// ── Defaults (overridden by DB settings) ─────────────────────
define('DEFAULT_SITE_NAME', 'ShopVibe');
define('DEFAULT_CURRENCY', 'INR');
define('DEFAULT_CURRENCY_SYMBOL', '₹');

// ── Pagination ───────────────────────────────────────────────
define('PRODUCTS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 10);
define('USERS_PER_PAGE', 15);

// ── Session Config ───────────────────────────────────────────
define('SESSION_LIFETIME', 86400); // 24 hours
