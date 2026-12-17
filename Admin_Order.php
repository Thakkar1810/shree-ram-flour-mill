<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit(); }
include "config.php";

/* Update status */
if(isset($_POST['update_status'])){
    $oid    = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn,"UPDATE orders SET status='$status' WHERE id=$oid");
    header("Location: Admin_Order.php?updated=1");
    exit();
}

/* Delete order */
if(isset($_GET['delete'])){
    $oid = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM orders WHERE id=$oid");
    header("Location: Admin_Order.php?deleted=1");
    exit();
}

$pageTitle = "All Orders";
include "admin_header.php";

/* Search/filter */
$search     = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

$where = "WHERE 1=1";
if($search)        $where .= " AND (users.fullname LIKE '%$search%' OR orders.id LIKE '%$search%')";
if($filter_status) $where .= " AND orders.status='$filter_status'";

$orders = mysqli_query($conn,"
    SELECT orders.*, users.fullname, users.email
    FROM orders
    JOIN users ON orders.user_id = users.id
    $where
    ORDER BY orders.id DESC
");
$total_count = mysqli_num_rows($orders);
?>

<div class="adm-page-title">All Orders</div>
<div class="adm-breadcrumb"><a href="AdminDashboard.php">Dashboard</a> &rsaquo; All Orders</div>

<?php if(isset($_GET['updated'])): ?>
<div style="background:#d1f7e0;border-left:4px solid #1a7a3a;color:#1a7a3a;padding:12px 16px;border-radius:8px;margin-bottom:18px;font-weight:600;">Order status updated successfully.</div>
<?php endif; ?>
<?php if(isset($_GET['deleted'])): ?>
<div style="background:#ffe0e0;border-left:4px solid #c0392b;color:#c0392b;padding:12px 16px;border-radius:8px;margin-bottom:18px;font-weight:600;">Order deleted.</div>
<?php endif; ?>

<!-- FILTERS -->
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;margin-bottom:20px;">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <div class="adm-search">
            <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search order or customer...">
            <button type="submit">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
        </div>
        <select name="status" onchange="this.form.submit()" class="status-select">
            <option value="">All Statuses</option>
            <option value="Pending"   <?php echo $filter_status=='Pending'  ?'selected':''; ?>>Pending</option>
            <option value="Delivered" <?php echo $filter_status=='Delivered'?'selected':''; ?>>Delivered</option>
            <option value="Cancelled" <?php echo $filter_status=='Cancelled'?'selected':''; ?>>Cancelled</option>
        </select>
        <?php if($search || $filter_status): ?>
        <a href="Admin_Order.php" class="adm-btn adm-btn-outline" style="padding:8px 12px;font-size:13px;">Clear</a>
        <?php endif; ?>
    </form>
    <div style="font-size:13px;color:#9a7a55;font-weight:600;"><?php echo $total_count; ?> orders found</div>
</div>

<div class="adm-card">
    <div class="adm-card-header">Order Management</div>
    <div class="adm-card-body">
    <table class="adm-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Date</th>
                <th>Status</th>
                <th>Update</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if(mysqli_num_rows($orders) == 0): ?>
        <tr><td colspan="8" style="text-align:center;padding:40px;color:#9a7a55;">No orders found.</td></tr>
        <?php else: ?>
        <?php while($r = mysqli_fetch_assoc($orders)): ?>
        <tr>
            <td><strong>#<?php echo $r['id']; ?></strong></td>
            <td>
                <strong><?php echo htmlspecialchars($r['fullname']); ?></strong><br>
                <span style="font-size:12px;color:#9a7a55;"><?php echo htmlspecialchars($r['email']); ?></span>
            </td>
            <td><strong>&#8377;<?php echo $r['total']; ?></strong></td>
            <td><?php echo htmlspecialchars($r['payment_method']); ?></td>
            <td style="font-size:12px;color:#9a7a55;"><?php echo date('d M Y', strtotime($r['order_date'])); ?></td>
            <td><span class="badge badge-<?php echo strtolower($r['status']); ?>"><?php echo $r['status']; ?></span></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="order_id" value="<?php echo $r['id']; ?>">
                    <input type="hidden" name="update_status" value="1">
                    <select name="status" class="status-select" onchange="this.form.submit()">
                        <option <?php echo $r['status']=='Pending'  ?'selected':''; ?>>Pending</option>
                        <option <?php echo $r['status']=='Delivered'?'selected':''; ?>>Delivered</option>
                        <option <?php echo $r['status']=='Cancelled'?'selected':''; ?>>Cancelled</option>
                    </select>
                </form>
            </td>
            <td>
                <a href="Admin_Order.php?delete=<?php echo $r['id']; ?>"
                   class="adm-btn adm-btn-danger"
                   style="padding:5px 10px;font-size:12px;"
                   onclick="return confirm('Delete order #<?php echo $r['id']; ?>?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include "admin_footer.php"; ?>
