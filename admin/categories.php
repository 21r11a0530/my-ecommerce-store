<?php
$pageTitle = 'Categories';
$adminPage = 'categories';
require_once __DIR__.'/../config/config.php';
requireAdmin();
$db = getDB();

// Handle add/edit/delete
if($_SERVER['REQUEST_METHOD']==='POST' && verifyCSRF($_POST['csrf_token']??'')){
    if(isset($_POST['add_category'])){
        $name = trim($_POST['category_name']);
        $slug = generateSlug($name);
        $desc = trim($_POST['description']??'');
        $db->prepare("INSERT INTO categories (category_name,slug,description) VALUES(?,?,?)")->execute([$name,$slug,$desc]);
        setFlash('success','Category added');
    } elseif(isset($_POST['edit_category'])){
        $id = (int)$_POST['category_id'];
        $name = trim($_POST['category_name']);
        $slug = generateSlug($name);
        $desc = trim($_POST['description']??'');
        $db->prepare("UPDATE categories SET category_name=?,slug=?,description=? WHERE id=?")->execute([$name,$slug,$desc,$id]);
        setFlash('success','Category updated');
    }
    redirect('/admin/categories.php');
}
if(isset($_GET['delete'])&&is_numeric($_GET['delete'])){
    $db->prepare("UPDATE categories SET is_active=0 WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success','Category deleted');
    redirect('/admin/categories.php');
}

$categories = getCategories(false);
require_once __DIR__.'/../includes/sidebar.php';
?>
<div class="admin-actions">
    <h2>Manage Categories</h2>
    <button class="btn btn-primary" onclick="document.getElementById('addForm').style.display='block'">
        <img src="https://img.icons8.com/fluency-systems-regular/16/ffffff/plus.png" alt="">Add Category
    </button>
</div>

<!-- Add Form -->
<div id="addForm" class="card mb-2" style="display:none">
    <form method="POST">
        <?=csrfField()?>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Name *</label><input type="text" name="category_name" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Description</label><input type="text" name="description" class="form-control"></div>
        </div>
        <div class="d-flex gap-1"><button type="submit" name="add_category" class="btn btn-primary btn-sm">Add</button><button type="button" class="btn btn-secondary btn-sm" onclick="this.closest('#addForm').style.display='none'">Cancel</button></div>
    </form>
</div>

<table class="data-table">
    <thead><tr><th>ID</th><th>Name</th><th>Slug</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($categories as $c):?>
    <tr>
        <td><?=$c['id']?></td>
        <td><strong><?=sanitize($c['category_name'])?></strong></td>
        <td class="text-muted"><?=$c['slug']?></td>
        <td><?=$c['product_count']?></td>
        <td><?=$c['is_active']?'<span class="badge badge-delivered">Active</span>':'<span class="badge badge-cancelled">Inactive</span>'?></td>
        <td>
            <div class="table-actions">
                <button class="btn btn-sm btn-secondary" onclick="editCategory(<?=$c['id']?>,'<?=sanitize($c['category_name'])?>','<?=sanitize($c['description']??'')?>')">
                    <img src="https://img.icons8.com/fluency-systems-regular/13/40514E/edit.png" alt="">Edit
                </button>
                <a href="?delete=<?=$c['id']?>" class="btn btn-sm btn-danger" onclick="return confirmDelete()">
                    <img src="https://img.icons8.com/fluency-systems-regular/13/ffffff/trash.png" alt="">Del
                </a>
            </div>
        </td>
    </tr>
    <?php endforeach;?>
    </tbody>
</table>

<!-- Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(64,81,78,.4);z-index:1000;align-items:center;justify-content:center">
    <div class="card" style="width:500px;max-width:90vw">
        <h3 style="margin-bottom:1rem">Edit Category</h3>
        <form method="POST">
            <?=csrfField()?>
            <input type="hidden" name="category_id" id="editCatId">
            <div class="form-group"><label class="form-label">Name</label><input type="text" name="category_name" id="editCatName" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Description</label><input type="text" name="description" id="editCatDesc" class="form-control"></div>
            <div class="d-flex gap-1"><button type="submit" name="edit_category" class="btn btn-primary btn-sm">Save</button><button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('editModal').style.display='none'">Cancel</button></div>
        </form>
    </div>
</div>
<script>
function editCategory(id,name,desc){
    document.getElementById('editCatId').value=id;
    document.getElementById('editCatName').value=name;
    document.getElementById('editCatDesc').value=desc;
    document.getElementById('editModal').style.display='flex';
}
</script>
</div></div>
<script src="<?=BASE_URL?>/assets/js/app.js"></script>
</body></html>

