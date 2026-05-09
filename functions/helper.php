<?php
/**
 * Helper / Utility Functions
 */

// ── Icon Helper (icons8) ────────────────────────────────────

function icon($name, $size = 20, $color = '40514E', $style = 'ios') {
    $map = [
        'home'=>'home--v1','explore'=>'compass--v1','search'=>'search--v1',
        'cart'=>'shopping-cart--v1','user'=>'user--v1','login'=>'login-rounded-right--v1',
        'logout'=>'logout-rounded--v1','orders'=>'box--v1','profile'=>'user-male-circle--v1',
        'settings'=>'settings--v1','products'=>'box--v1','categories'=>'tag--v1',
        'analytics'=>'combo-chart--v1','dashboard'=>'dashboard-layout--v1',
        'users'=>'group--v1','add'=>'plus--v1','edit'=>'edit--v1',
        'delete'=>'trash--v1','close'=>'multiply--v1','menu'=>'menu--v1',
        'star'=>'star--v1','star-filled'=>'star-filled','heart'=>'heart--v1',
        'chat'=>'chat--v1','ai'=>'robot--v1','send'=>'sent--v1',
        'filter'=>'filter--v1','sort'=>'sort--v1','grid'=>'grid--v1',
        'chevron-left'=>'chevron-left--v1','chevron-right'=>'chevron-right--v1',
        'check'=>'checkmark--v1','warning'=>'error--v1','info'=>'info--v1',
        'truck'=>'delivery--v1','payment'=>'bank-card-back-side--v1',
        'money'=>'money--v1','calendar'=>'calendar--v1','clock'=>'clock--v1',
        'email'=>'email--v1','phone'=>'phone--v1','location'=>'location--v1',
        'eye'=>'eye--v1','lock'=>'lock--v1','unlock'=>'unlock--v1',
        'image'=>'image--v1','upload'=>'upload--v1','download'=>'download--v1',
        'expand'=>'expand--v1','coupon'=>'ticket--v1','gift'=>'gift--v1',
        'store'=>'shop--v1','globe'=>'globe--v1','arrow-right'=>'arrow-right--v1',
        'arrow-left'=>'arrow-left--v1','refresh'=>'refresh--v1',
        'facebook'=>'facebook--v1','twitter'=>'twitter--v1','instagram'=>'instagram-new--v1',
    ];
    $icon = $map[$name] ?? $name;
    return '<img src="https://img.icons8.com/'.$style.'/'.$size.'/'.$color.'/'.$icon.'.png" alt="'.$name.'" class="icon icon-'.$size.'" loading="lazy">';
}



// ── Sanitization & Security ─────────────────────────────────

function sanitize($str) {
    return htmlspecialchars(trim($str ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header('Location: ' . BASE_URL . $path);
    exit;
}

function redirectUrl($url) {
    header('Location: ' . $url);
    exit;
}

// ── CSRF Protection ─────────────────────────────────────────

function generateCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . generateCSRF() . '">';
}

// ── Flash Messages ──────────────────────────────────────────

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ── Formatting ──────────────────────────────────────────────

function formatPrice($amount) {
    $symbol = getSetting('currency_symbol', DEFAULT_CURRENCY_SYMBOL);
    return $symbol . number_format((float)$amount, 2);
}

function generateSlug($text) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text), '-'));
    return $slug;
}

function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

function timeAgo($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    if ($diff->y > 0) return $diff->y . 'y ago';
    if ($diff->m > 0) return $diff->m . 'mo ago';
    if ($diff->d > 0) return $diff->d . 'd ago';
    if ($diff->h > 0) return $diff->h . 'h ago';
    if ($diff->i > 0) return $diff->i . 'm ago';
    return 'Just now';
}

// ── Settings ────────────────────────────────────────────────

function getSetting($key, $default = '') {
    static $cache = [];
    if (empty($cache)) {
        try {
            $db = getDB();
            $rows = $db->query("SELECT setting_key, setting_value FROM settings")->fetchAll();
            foreach ($rows as $r) {
                $cache[$r['setting_key']] = $r['setting_value'];
            }
        } catch (Exception $e) {
            return $default;
        }
    }
    return $cache[$key] ?? $default;
}

function updateSetting($key, $value) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->execute([$key, $value, $value]);
}

// ── JSON Response ───────────────────────────────────────────

function jsonResponse($success, $message = '', $data = []) {
    header('Content-Type: application/json');
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}

// ── File Upload ─────────────────────────────────────────────
//
// USAGE: $result = uploadFile($_FILES['image'], 'products');
//
// RETURN VALUES:
//   On success: ['success'=>true, 'filename'=>'img_abc123.jpg']
//   On failure: ['success'=>false, 'message'=>'...reason...']
//
// The caller is responsible for storing only $result['filename']
// in the database (NOT the full path). The full path is rebuilt
// at display time by getProductImage() in functions/product.php.
//
// TO CHANGE UPLOAD LOCATION: edit PRODUCT_UPLOAD_DIR in config/constants.php
//
function uploadFile($file, $subdir = 'products') {
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    // Validate MIME type
    if (!in_array($file['type'], $allowed)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed: JPG, PNG, WebP, GIF'];
    }

    // Validate file size (default 5MB, set in constants.php)
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File too large. Max: 5MB'];
    }

    // ── Resolve upload directory ──────────────────────────────
    // Product images always go into PRODUCT_UPLOAD_DIR (assets/uploads/products/)
    // regardless of the $subdir argument, for consistency.
    $dir = PRODUCT_UPLOAD_DIR; // defined in config/constants.php
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    // ── Generate unique filename ──────────────────────────────
    // Format: img_<uniqid>.<ext>  (e.g. img_6641abc.jpg)
    // TO USE A CUSTOM FILENAME: rename the file after upload or
    // manually set the 'image' DB column to any filename you want.
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = 'img_' . uniqid() . '.' . $ext;
    $fullPath = $dir . $filename;

    // ── Move uploaded file ────────────────────────────────────
    if (move_uploaded_file($file['tmp_name'], $fullPath)) {
        // Store ONLY the filename in DB — path is rebuilt by getProductImage()
        return ['success' => true, 'filename' => $filename];
    }

    return ['success' => false, 'message' => 'Upload failed. Check folder permissions on: ' . $dir];
}

// ── Pagination ──────────────────────────────────────────────

function paginate($total, $perPage, $currentPage) {
    $totalPages = max(1, ceil($total / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    return [
        'total'       => $total,
        'per_page'    => $perPage,
        'current'     => $currentPage,
        'total_pages' => $totalPages,
        'offset'      => $offset,
    ];
}

function renderPagination($pagination, $baseUrl) {
    if ($pagination['total_pages'] <= 1) return '';
    $html = '<div class="pagination">';
    if ($pagination['current'] > 1) {
        $html .= '<a href="' . $baseUrl . 'page=' . ($pagination['current'] - 1) . '" class="page-btn">‹</a>';
    }
    $start = max(1, $pagination['current'] - 2);
    $end = min($pagination['total_pages'], $pagination['current'] + 2);
    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $pagination['current'] ? ' active' : '';
        $html .= '<a href="' . $baseUrl . 'page=' . $i . '" class="page-btn' . $active . '">' . $i . '</a>';
    }
    if ($pagination['current'] < $pagination['total_pages']) {
        $html .= '<a href="' . $baseUrl . 'page=' . ($pagination['current'] + 1) . '" class="page-btn">›</a>';
    }
    $html .= '</div>';
    return $html;
}

// ── Delivery Charge Calculation ─────────────────────────────

function calculateDeliveryCharge($subtotal) {
    $charge = (float)getSetting('delivery_charge', 49);
    $freeAbove = (float)getSetting('free_delivery_above', 499);
    return $subtotal >= $freeAbove ? 0 : $charge;
}

// ── Discount Stars ──────────────────────────────────────────

function renderStars($rating) {
    $rating = (float)$rating;
    $html = '<div class="stars">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($rating)) {
            $html .= '<span class="star filled">★</span>';
        } elseif ($i - 0.5 <= $rating) {
            $html .= '<span class="star half">★</span>';
        } else {
            $html .= '<span class="star">☆</span>';
        }
    }
    $html .= '<span class="rating-text">' . number_format($rating, 1) . '</span></div>';
    return $html;
}

function getDiscountPercent($price, $salePrice) {
    if (!$salePrice || $salePrice >= $price) return 0;
    return round((($price - $salePrice) / $price) * 100);
}
