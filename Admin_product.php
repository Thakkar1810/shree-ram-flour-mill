<?php
/* All redirects BEFORE any output */
if(session_status() === PHP_SESSION_NONE){ session_start(); }
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit(); }
include "config.php";

/* ADD */
if(isset($_POST['add_product'])){
    $name     = mysqli_real_escape_string($conn, trim($_POST['name']));
    $price    = intval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $image    = mysqli_real_escape_string($conn, $_FILES['image']['name']);
    $tmp      = $_FILES['image']['tmp_name'];
    if($tmp){ move_uploaded_file($tmp, "uploads/".$_FILES['image']['name']); }
    mysqli_query($conn,"INSERT INTO products(name,price,image,category) VALUES('$name','$price','$image','$category')");
    header("Location: Admin_product.php?added=1"); exit();
}
/* UPDATE */
if(isset($_POST['update_product'])){
    $id       = intval($_POST['id']);
    $name     = mysqli_real_escape_string($conn, trim($_POST['name']));
    $price    = intval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    if(!empty($_FILES['image']['name'])){
        $image = mysqli_real_escape_string($conn, $_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$_FILES['image']['name']);
        mysqli_query($conn,"UPDATE products SET name='$name',price='$price',category='$category',image='$image' WHERE id=$id");
    } else {
        mysqli_query($conn,"UPDATE products SET name='$name',price='$price',category='$category' WHERE id=$id");
    }
    header("Location: Admin_product.php?updated=1"); exit();
}
/* DELETE */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM products WHERE id=$id");
    header("Location: Admin_product.php?deleted=1"); exit();
}

$editData = null;
if(isset($_GET['edit'])){
    $id = intval($_GET['edit']);
    $editData = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$id"));
}

$pageTitle = "Products";
include "admin_header.php";

$search = isset($_GET['q']) ? mysqli_real_escape_string($conn,$_GET['q']) : '';
$fcat   = isset($_GET['cat']) ? mysqli_real_escape_string($conn,$_GET['cat']) : '';
$where  = "WHERE 1=1";
if($search) $where .= " AND name LIKE '%$search%'";
if($fcat)   $where .= " AND category='$fcat'";
$products = mysqli_query($conn,"SELECT * FROM products $where ORDER BY category,name");
$pcount   = mysqli_num_rows($products);
?>

<div class="adm-page-title">Product Management</div>
<div class="adm-breadcrumb"><a href="AdminDashboard.php">Dashboard</a> &rsaquo; Products</div>

<?php foreach(['added'=>'Product added.','updated'=>'Product updated.','deleted'=>'Product deleted.'] as $k=>$m): ?>
<?php if(isset($_GET[$k])): ?>
<div style="background:#d1f7e0;border-left:4px solid #1a7a3a;color:#1a7a3a;padding:12px 16px;border-radius:8px;margin-bottom:18px;font-weight:600;"><?php echo $m; ?></div>
<?php endif; ?>
<?php endforeach; ?>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:22px;align-items:flex-start;">

<!-- ADD / EDIT FORM -->
<div class="adm-card" style="position:sticky;top:80px;">
    <div class="adm-card-header">
        <?php echo $editData ? 'Edit Product' : 'Add New Product'; ?>
        <?php if($editData): ?><a href="Admin_product.php">Cancel Edit</a><?php endif; ?>
    </div>
    <div style="padding:22px;">
        <form method="POST" enctype="multipart/form-data">
            <?php if($editData): ?><input type="hidden" name="id" value="<?php echo $editData['id']; ?>"><?php endif; ?>

            <div class="adm-form-group">
                <label>Product Name</label>
                <input type="text" name="name" placeholder="e.g. Sharbati Wheat Flour" required
                    value="<?php echo $editData ? htmlspecialchars($editData['name']) : ''; ?>">
            </div>
            <div class="adm-form-row">
                <div class="adm-form-group">
                    <label>Price (&#8377;/kg)</label>
                    <input type="number" name="price" placeholder="e.g. 50" min="1" required
                        value="<?php echo $editData ? $editData['price'] : ''; ?>">
                </div>
                <div class="adm-form-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="">Select</option>
                        <?php foreach(['wheat','millet','pulse','special'] as $c): ?>
                        <option value="<?php echo $c; ?>" <?php echo ($editData && $editData['category']==$c)?'selected':''; ?>>
                            <?php echo ucfirst($c); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="adm-form-group">
                <label>Product Image <?php echo $editData ? '(leave blank to keep current)' : ''; ?></label>
                <input type="file" name="image" accept="image/*" <?php echo $editData ? '' : 'required'; ?>>
                <?php if($editData): ?>
                <div style="margin-top:8px;font-size:12px;color:#9a7a55;">Current: <?php echo htmlspecialchars($editData['image']); ?></div>
                <?php endif; ?>
            </div>
            <button type="submit" name="<?php echo $editData ? 'update_product' : 'add_product'; ?>" class="adm-btn adm-btn-primary" style="width:100%;justify-content:center;padding:12px;">
                <?php echo $editData ? 'Update Product' : 'Add Product'; ?>
            </button>
        </form>
    </div>
</div>

<!-- PRODUCT LIST -->
<div>
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <div class="adm-search">
                <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search products...">
                <button type="submit"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></button>
            </div>
            <select name="cat" onchange="this.form.submit()" class="status-select">
                <option value="">All Categories</option>
                <?php foreach(['wheat','millet','pulse','special'] as $c): ?>
                <option value="<?php echo $c; ?>" <?php echo $fcat==$c?'selected':''; ?>><?php echo ucfirst($c); ?></option>
                <?php endforeach; ?>
            </select>
            <?php if($search||$fcat): ?><a href="Admin_product.php" class="adm-btn adm-btn-outline" style="padding:8px 12px;">Clear</a><?php endif; ?>
        </form>
        <div style="font-size:13px;color:#9a7a55;font-weight:600;"><?php echo $pcount; ?> products</div>
    </div>

    <div class="adm-card">
        <div class="adm-card-body">
        <table class="adm-table">
            <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if($pcount==0): ?>
            <tr><td colspan="5" style="text-align:center;padding:40px;color:#9a7a55;">No products found.</td></tr>
            <?php else: ?>
            <?php while($r = mysqli_fetch_assoc($products)): ?>
            <tr>
                <td>
                    <img src="imagess/<?php echo htmlspecialchars($r['image']); ?>" alt=""
                        style="width:54px;height:54px;object-fit:cover;border-radius:8px;border:2px solid #f0e6d6;"
                        onerror="this.src='imagess/logo.jpg.jpg'">
                </td>
                <td><strong><?php echo htmlspecialchars($r['name']); ?></strong></td>
                <td><span class="badge badge-delivered"><?php echo ucfirst($r['category']); ?></span></td>
                <td><strong>&#8377;<?php echo $r['price']; ?></strong></td>
                <td style="white-space:nowrap;">
                    <a href="Admin_product.php?edit=<?php echo $r['id']; ?>" class="adm-btn adm-btn-outline" style="padding:5px 12px;font-size:12px;">Edit</a>
                    <a href="Admin_product.php?delete=<?php echo $r['id']; ?>"
                       class="adm-btn adm-btn-danger" style="padding:5px 10px;font-size:12px;margin-left:5px;"
                       onclick="return confirm('Delete <?php echo addslashes($r['name']); ?>?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

</div>

<?php include "admin_footer.php"; ?>
