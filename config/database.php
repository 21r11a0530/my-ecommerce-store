<?php
/**
 * Database Configuration
 * Update these values for your environment (XAMPP / cPanel)
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'ai_ecommerce');
define('DB_USER', 'root');
define('DB_PASS', '');          // blank for XAMPP, update for cPanel
define('DB_CHARSET', 'utf8mb4');

/**
 * Get PDO database connection (singleton)
 */
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=3307;dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('<div style="padding:2rem;font-family:sans-serif;color:#ef4444"><h2>Database Error</h2><p>' . htmlspecialchars($e->getMessage()) . '</p><p>Make sure MySQL is running and the database <code>ai_ecommerce</code> exists.</p></div>');
        }
    }
    return $pdo;
}
