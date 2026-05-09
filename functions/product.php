<?php
/**
 * Product Functions
 */

function getProducts($filters = []) {
    $db = getDB();
    $where = ["p.is_active = 1"];
    $params = [];
    if (!empty($filters['search'])) {
        $where[] = "(p.name LIKE ? OR p.description LIKE ? OR p.brand LIKE ?)";
        $s = '%' . $filters['search'] . '%';
        array_push($params, $s, $s, $s);
    }
    if (!empty($filters['category'])) {
        $where[] = "c.slug = ?"; $params[] = $filters['category'];
    }
    if (!empty($filters['category_id'])) {
        $where[] = "p.category_id = ?"; $params[] = (int)$filters['category_id'];
    }
    if (isset($filters['min_price']) && $filters['min_price'] !== '') {
        $where[] = "COALESCE(p.sale_price,p.price) >= ?"; $params[] = (float)$filters['min_price'];
    }
    if (isset($filters['max_price']) && $filters['max_price'] !== '') {
        $where[] = "COALESCE(p.sale_price,p.price) <= ?"; $params[] = (float)$filters['max_price'];
    }
    if (isset($filters['featured'])) { $where[] = "p.is_featured = 1"; }
    $wc = implode(' AND ', $where);
    $sortMap = ['newest'=>'p.created_at DESC','price_low'=>'COALESCE(p.sale_price,p.price) ASC','price_high'=>'COALESCE(p.sale_price,p.price) DESC','popular'=>'p.rating DESC','name_asc'=>'p.name ASC'];
    $sort = $sortMap[$filters['sort'] ?? 'newest'] ?? 'p.created_at DESC';
    $stmt = $db->prepare("SELECT COUNT(*) FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE $wc");
    $stmt->execute($params);
    $total = (int)$stmt->fetchColumn();
    $page = max(1,(int)($filters['page'] ?? 1));
    $perPage = (int)($filters['per_page'] ?? PRODUCTS_PER_PAGE);
    $pag = paginate($total, $perPage, $page);
    $stmt = $db->prepare("SELECT p.*,c.category_name,c.slug as category_slug FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE $wc ORDER BY $sort LIMIT {$pag['per_page']} OFFSET {$pag['offset']}");
    $stmt->execute($params);
    return ['products' => $stmt->fetchAll(), 'pagination' => $pag];
}

function getProduct($id) {
    $db = getDB();
    $s = $db->prepare("SELECT p.*,c.category_name,c.slug as category_slug FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.id=?");
    $s->execute([$id]); return $s->fetch();
}

function getProductBySlug($slug) {
    $db = getDB();
    $s = $db->prepare("SELECT p.*,c.category_name,c.slug as category_slug FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.slug=? AND p.is_active=1");
    $s->execute([$slug]); return $s->fetch();
}

function getFeaturedProducts($limit = 8) {
    $db = getDB();
    $s = $db->prepare("SELECT p.*,c.category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.is_featured=1 AND p.is_active=1 ORDER BY p.created_at DESC LIMIT ?");
    $s->execute([$limit]); return $s->fetchAll();
}

function getLatestProducts($limit = 8) {
    $db = getDB();
    $s = $db->prepare("SELECT p.*,c.category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.is_active=1 ORDER BY p.created_at DESC LIMIT ?");
    $s->execute([$limit]); return $s->fetchAll();
}

function getRelatedProducts($pid, $catId, $limit = 4) {
    $db = getDB();
    $s = $db->prepare("SELECT p.*,c.category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.category_id=? AND p.id!=? AND p.is_active=1 ORDER BY RAND() LIMIT ?");
    $s->execute([$catId, $pid, $limit]); return $s->fetchAll();
}

function getCategories($activeOnly = true) {
    $db = getDB();
    $sql = "SELECT c.*,COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id=p.category_id AND p.is_active=1";
    if ($activeOnly) $sql .= " WHERE c.is_active=1";
    $sql .= " GROUP BY c.id ORDER BY c.category_name";
    return $db->query($sql)->fetchAll();
}

function getCategory($id) {
    $s = getDB()->prepare("SELECT * FROM categories WHERE id=?");
    $s->execute([$id]); return $s->fetch();
}

function addProduct($d) {
    $db = getDB();
    $slug = generateSlug($d['name']);
    $chk = $db->prepare("SELECT id FROM products WHERE slug=?"); $chk->execute([$slug]);
    if ($chk->fetch()) $slug .= '-' . uniqid();
    $s = $db->prepare("INSERT INTO products (category_id,name,slug,description,price,sale_price,stock,sku,brand,image,images,is_featured) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");
    $s->execute([$d['category_id']?:null,$d['name'],$slug,$d['description']??'',$d['price'],$d['sale_price']?:null,$d['stock']??0,$d['sku']??null,$d['brand']??null,$d['image']??null,$d['images']??null,$d['is_featured']??0]);
    return $db->lastInsertId();
}

function updateProduct($id, $d) {
    $db = getDB(); $f = []; $p = [];
    foreach (['name','description','price','sale_price','stock','sku','brand','category_id','image','images','is_featured'] as $k) {
        if (array_key_exists($k,$d)) { $f[] = "$k=?"; $p[] = $d[$k]===''?null:$d[$k]; }
    }
    if (isset($d['name'])) { $f[] = "slug=?"; $p[] = generateSlug($d['name']); }
    $p[] = $id;
    $db->prepare("UPDATE products SET ".implode(',',$f)." WHERE id=?")->execute($p);
}

function deleteProduct($id) { getDB()->prepare("UPDATE products SET is_active=0 WHERE id=?")->execute([$id]); }

// ════════════════════════════════════════════════════════════
// PRODUCT IMAGE SYSTEM — getProductImage()
// ════════════════════════════════════════════════════════════
//
// This is the SINGLE place where product image URLs are built.
// All product templates (index.php, explore.php, product.php,
// cart.php, admin pages, etc.) call this function.
//
// DATABASE FORMAT:
//   The 'image' column in the products table stores ONLY
//   the filename — e.g.  "iphone15.jpg"  or  "img_abc123.png"
//   Never store a full path or URL in the database.
//
// FILE LOCATION:
//   Physical file → assets/uploads/products/<filename>
//   Web URL       → BASE_URL/assets/uploads/products/<filename>
//   (BASE_URL and PRODUCT_UPLOAD_URL are set in config/constants.php)
//
// HOW TO ADD/CHANGE A PRODUCT IMAGE:
//   Option A (Admin Panel):
//     1. Go to Admin → Products → Edit
//     2. Upload a new image using the file picker
//     3. Save — the filename is auto-stored in the DB
//
//   Option B (Manual / FTP):
//     1. Copy your image into:  assets/uploads/products/
//     2. In the database, set the products.image column to the filename only
//        Example:  UPDATE products SET image='iphone15.jpg' WHERE id=1;
//
// FALLBACK:
//   If image column is NULL/empty OR the file doesn't physically exist
//   → falls back to:  assets/images/no-image.svg
//   To change the fallback, edit PRODUCT_FALLBACK in config/constants.php
//
function getProductImage($p) {
    // ── Check if DB has an image filename ────────────────────
    // Edit this block if you change how filenames are stored
    if (!empty($p['image'])) {
        $filename = basename($p['image']); // strip any old paths — keep only filename

        // ── Build the full URL ────────────────────────────────
        // Format: http://yourdomain.com/assets/uploads/products/filename.jpg
        // PRODUCT_UPLOAD_URL = 'assets/uploads/products' (set in constants.php)
        return BASE_URL . '/' . PRODUCT_UPLOAD_URL . '/' . $filename;
    }

    // ── Fallback: no image in DB ──────────────────────────────
    // Returns the light-mode "No Image" SVG placeholder
    // File: assets/images/no-image.svg
    // To replace the placeholder: swap that SVG file or change PRODUCT_FALLBACK
    return BASE_URL . '/' . PRODUCT_FALLBACK;
}

function getProductPrice($p) {
    return $p['sale_price'] && $p['sale_price'] < $p['price'] ? (float)$p['sale_price'] : (float)$p['price'];
}

function getProductReviews($pid) {
    $s = getDB()->prepare("SELECT r.*,u.name as user_name FROM reviews r JOIN users u ON r.user_id=u.id WHERE r.product_id=? AND r.is_active=1 ORDER BY r.created_at DESC");
    $s->execute([$pid]); return $s->fetchAll();
}
