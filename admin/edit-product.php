<?php
$pageTitle = 'Edit Product';
$adminPage = 'products';
require_once __DIR__.'/../config/config.php';
requireAdmin();
$id = (int)($_GET['id']??0);
if(!$id) redirect('/admin/products.php');
$product = getProduct($id);
if(!$product){ setFlash('error','Product not found'); redirect('/admin/products.php'); }
$categories = getCategories(false);
$error = '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!verifyCSRF($_POST['csrf_token']??'')){ $error='Invalid request'; }
    else {
        $data = [
            'name'=>$_POST['name'],'description'=>$_POST['description']??'',
            'category_id'=>$_POST['category_id'],'price'=>$_POST['price'],
            'sale_price'=>$_POST['sale_price'],'stock'=>$_POST['stock']??0,
            'sku'=>$_POST['sku']??'','brand'=>$_POST['brand']??'',
            'is_featured'=>isset($_POST['is_featured'])?1:0,
        ];
        if(!empty($_FILES['image']['name'])){
            // uploadFile() saves to assets/uploads/products/ and returns only the filename
            $upload = uploadFile($_FILES['image'], 'products');
            if($upload['success']) {
                $data['image'] = $upload['filename']; // store filename only in DB
            } else {
                $error = $upload['message'];
            }
        }
        if(!$error){
            updateProduct($id, $data);
            setFlash('success','Product updated');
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
        <div class="form-group"><label class="form-label">Product Name *</label><input type="text" name="name" class="form-control" required value="<?=sanitize($product['name'])?>"></div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Category</label>
                <select name="category_id" class="form-control"><option value="">Select</option>
                <?php foreach($categories as $c):?><option value="<?=$c['id']?>" <?=$product['category_id']==$c['id']?'selected':''?>><?=sanitize($c['category_name'])?></option><?php endforeach;?>
                </select>
            </div>
            <div class="form-group"><label class="form-label">Brand</label><input type="text" name="brand" class="form-control" value="<?=sanitize($product['brand']??'')?>"></div>
        </div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4"><?=sanitize($product['description']??'')?></textarea></div>
    </div>
    <div class="card">
        <div class="form-header">Pricing & Inventory</div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Price (₹) *</label><input type="number" name="price" class="form-control" step="0.01" required value="<?=$product['price']?>"></div>
            <div class="form-group"><label class="form-label">Sale Price (₹)</label><input type="number" name="sale_price" class="form-control" step="0.01" value="<?=$product['sale_price']?>"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Stock *</label><input type="number" name="stock" class="form-control" value="<?=$product['stock']?>" required></div>
            <div class="form-group"><label class="form-label">SKU</label><input type="text" name="sku" class="form-control" value="<?=sanitize($product['sku']??'')?>"></div>
        </div>
    </div>
    <div class="card">
        <div class="form-header">Image & Options</div>
        <!-- Image preview — uses getProductImage() which builds full URL from stored filename -->
        <div class="form-group">
            <label class="form-label">Product Image
                <span class="text-muted" style="font-weight:400;font-size:.75rem">(JPG / PNG / WebP, max 5MB)</span>
            </label>
            <div class="img-preview" id="imgPreview" onclick="document.getElementById('imageInput').click()" style="cursor:pointer">
                <?php if($product['image']): ?>
                    <!-- Current image: built using getProductImage() from the stored filename -->
                    <img src="<?=getProductImage($product)?>" alt="Current product image" style="max-height:200px;object-fit:contain">
                    <p style="font-size:.75rem;color:var(--text3);text-align:center;margin:.3rem 0 0">Current: <?=sanitize(basename($product['image']))?></p>
                <?php else: ?>
                    <div class="img-preview-placeholder">
                        <img src="https://img.icons8.com/fluency-systems-regular/32/9ab5b2/upload.png" alt="">
                        <span>Click to upload image</span>
                        <span style="font-size:.75rem;color:var(--text3);display:block;margin-top:.25rem">No image set</span>
                    </div>
                <?php endif; ?>
            </div>
            <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/webp,image/gif"
                style="display:none" onchange="previewImage(this,'imgPreview')">
            <p class="form-text" style="margin-top:.4rem">
                Saved to: <code>assets/uploads/products/</code>
                &nbsp;&middot;&nbsp; Leave empty to keep current image
            </p>
        </div>
        <div class="form-group">
            <label style="display:flex;align-items:center;gap:.75rem;cursor:pointer">
                <label class="toggle"><input type="checkbox" name="is_featured" <?=$product['is_featured']?'checked':''?>><span class="toggle-slider"></span></label>
                Featured Product
            </label>
        </div>
    </div>
    <div class="d-flex gap-1">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="<?=BASE_URL?>/admin/products.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>
</div></div>
<script src="<?=BASE_URL?>/assets/js/app.js"></script>
</body></html>

