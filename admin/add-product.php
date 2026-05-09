<?php
$pageTitle = 'Add Product';
$adminPage = 'products';
require_once __DIR__.'/../config/config.php';
requireAdmin();
$categories = getCategories(false);
$error = '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!verifyCSRF($_POST['csrf_token']??'')){ $error='Invalid request'; }
    else {
        $imgFilename = null;
        if(!empty($_FILES['image']['name'])){
            // uploadFile() saves to assets/uploads/products/ and returns only the filename
            // The filename is what gets stored in the database products.image column
            $upload = uploadFile($_FILES['image'], 'products');
            if($upload['success']) {
                $imgFilename = $upload['filename']; // ONLY the filename, e.g. "img_abc123.jpg"
            } else {
                $error = $upload['message'];
            }
        }
        if(!$error){
            $id = addProduct([
                'name'        => $_POST['name'],
                'description' => $_POST['description'] ?? '',
                'category_id' => $_POST['category_id'],
                'price'       => $_POST['price'],
                'sale_price'  => $_POST['sale_price'],
                'stock'       => $_POST['stock'] ?? 0,
                'sku'         => $_POST['sku'] ?? '',
                'brand'       => $_POST['brand'] ?? '',
                'image'       => $imgFilename, // stored as filename only — path built by getProductImage()
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            ]);
            setFlash('success','Product added successfully');
            redirect('/admin/products.php');
        }
    }
}
require_once __DIR__.'/../includes/sidebar.php';
?>
<?php if($error):?><div class="flash flash-error"><span><?=$error?></span></div><?php endif;?>
<form method="POST" enctype="multipart/form-data" class="admin-form">
    <?=csrfField()?>
    <div class="card">
        <div class="form-header">Product Information</div>
        <div class="form-group"><label class="form-label">Product Name *</label><input type="text" name="name" class="form-control" required value="<?=sanitize($_POST['name']??'')?>"></div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Category</label>
                <select name="category_id" class="form-control"><option value="">Select Category</option>
                <?php foreach($categories as $c):?><option value="<?=$c['id']?>"><?=sanitize($c['category_name'])?></option><?php endforeach;?>
                </select>
            </div>
            <div class="form-group"><label class="form-label">Brand</label><input type="text" name="brand" class="form-control" value="<?=sanitize($_POST['brand']??'')?>"></div>
        </div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4"><?=sanitize($_POST['description']??'')?></textarea></div>
    </div>
    <div class="card">
        <div class="form-header">Pricing & Inventory</div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Price (₹) *</label><input type="number" name="price" class="form-control" step="0.01" required value="<?=$_POST['price']??''?>"></div>
            <div class="form-group"><label class="form-label">Sale Price (₹)</label><input type="number" name="sale_price" class="form-control" step="0.01" value="<?=$_POST['sale_price']??''?>"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Stock *</label><input type="number" name="stock" class="form-control" value="<?=$_POST['stock']??0?>" required></div>
            <div class="form-group"><label class="form-label">SKU</label><input type="text" name="sku" class="form-control" value="<?=sanitize($_POST['sku']??'')?>"></div>
        </div>
    </div>
    <div class="card">
        <div class="form-header">Image & Options</div>
        <!-- ── PRODUCT IMAGE UPLOAD ─────────────────────────────────
             Images are saved to:  assets/uploads/products/<filename>
             Database stores:      only the filename (e.g. img_abc.jpg)
             URL is built by:      getProductImage() in functions/product.php
             To manually add an image later:
               1. Copy image into:  assets/uploads/products/
               2. Set DB column:    UPDATE products SET image='yourfile.jpg' WHERE id=X
        ──────────────────────────────────────────────────────────── -->
        <div class="form-group">
            <label class="form-label">Product Image <span class="text-muted" style="font-weight:400;font-size:.75rem">(JPG / PNG / WebP, max 5MB)</span></label>
            <div class="img-preview" id="imgPreview" onclick="document.getElementById('imageInput').click()" style="cursor:pointer">
                <div class="img-preview-placeholder" id="imgPlaceholder">
                    <img src="https://img.icons8.com/fluency-systems-regular/32/9ab5b2/upload.png" alt="">
                    <span>Click to upload image</span>
                    <span style="font-size:.75rem;color:var(--text3);display:block;margin-top:.25rem">Or drop file here</span>
                </div>
            </div>
            <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/webp,image/gif"
                style="display:none" onchange="previewImage(this,'imgPreview')">
            <p class="form-text" style="margin-top:.4rem">
                Saved to: <code>assets/uploads/products/</code> &nbsp;·&nbsp; Filename stored in DB
            </p>
        </div>
        <div class="form-group">
            <label class="form-label" style="display:flex;align-items:center;gap:.75rem;cursor:pointer">
                <label class="toggle"><input type="checkbox" name="is_featured"><span class="toggle-slider"></span></label>
                Featured Product
            </label>
        </div>
    </div>
    <div class="d-flex gap-1">
        <button type="submit" class="btn btn-primary">Add Product</button>
        <a href="<?=BASE_URL?>/admin/products.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>
</div></div>
<script src="<?=BASE_URL?>/assets/js/app.js"></script>
</body></html>

