<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit(); }
include "config.php";

$pageTitle = "Dashboard";
include "admin_header.php";

$revenue_total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(total),0) AS n FROM orders"))['n'];
$delivered     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM orders WHERE status='Delivered'"))['n'];
$cancelled     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM orders WHERE status='Cancelled'"))['n'];

/* Recent 5 orders */
$recent = mysqli_query($conn,"SELECT orders.*,users.fullname FROM orders JOIN users ON orders.user_id=users.id ORDER BY orders.id DESC LIMIT 5");

/* Recent 5 users */
$new_users = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC LIMIT 5");
?>

<div class="adm-page-title">Dashboard</div>
<div class="adm-page-sub">Welcome back, <?php echo htmlspecialchars($adminName); ?>. Here is what is happening today.</div>

<!-- STATS -->
<div class="adm-stats">
    <div class="adm-stat">
        <div class="adm-stat-label">Total Orders</div>
        <div class="adm-stat-val"><?php echo $stat_orders; ?></div>
        <div class="adm-stat-sub">All time</div>
    </div>
    <div class="adm-stat red">
        <div class="adm-stat-label">Pending</div>
        <div class="adm-stat-val"><?php echo $stat_pending; ?></div>
        <div class="adm-stat-sub">Need attention</div>
    </div>
    <div class="adm-stat green">
        <div class="adm-stat-label">Delivered</div>
        <div class="adm-stat-val"><?php echo $delivered; ?></div>
        <div class="adm-stat-sub">Completed</div>
    </div>
    <div class="adm-stat blue">
        <div class="adm-stat-label">Total Users</div>
        <div class="adm-stat-val"><?php echo $stat_users; ?></div>
        <div class="adm-stat-sub">Registered</div>
    </div>
    <div class="adm-stat">
        <div class="adm-stat-label">Revenue</div>
        <div class="adm-stat-val" style="font-size:20px;">&#8377;<?php echo number_format($revenue_total); ?></div>
        <div class="adm-stat-sub">All orders</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1.6fr 1fr;gap:22px;">

<!-- RECENT ORDERS -->
<div class="adm-card">
    <div class="adm-card-header">
        Recent Orders
        <a href="Admin_Order.php">View All</a>
    </div>
    <div class="adm-card-body">
    <table class="adm-table">
        <thead><tr><th>Order ID</th><th>Customer</th><th>Amount</th><th>Payment</th><th>Status</th></tr></thead>
        <tbody>
        <?php while($r = mysqli_fetch_assoc($recent)): ?>
        <tr>
            <td><strong>#<?php echo $r['id']; ?></strong></td>
            <td><?php echo htmlspecialchars($r['fullname']); ?></td>
            <td>&#8377;<?php echo $r['total']; ?></td>
            <td><?php echo $r['payment_method']; ?></td>
            <td><span class="badge badge-<?php echo strtolower($r['status']); ?>"><?php echo $r['status']; ?></span></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>

<!-- NEW USERS -->
<div class="adm-card">
    <div class="adm-card-header">
        New Users
        <a href="Admin_user.php">View All</a>
    </div>
    <div class="adm-card-body">
    <table class="adm-table">
        <thead><tr><th>Name</th><th>Joined</th></tr></thead>
        <tbody>
        <?php while($r = mysqli_fetch_assoc($new_users)): ?>
        <tr>
            <td>
                <strong><?php echo htmlspecialchars($r['fullname']); ?></strong><br>
                <span style="font-size:12px;color:#9a7a55;"><?php echo htmlspecialchars($r['email']); ?></span>
            </td>
            <td style="font-size:12px;color:#9a7a55;"><?php echo date('d M Y', strtotime($r['created_at'])); ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>

</div>

<!-- QUICK ACTIONS -->
<div class="adm-card">
    <div class="adm-card-header">Quick Actions</div>
    <div style="padding:20px;display:flex;gap:14px;flex-wrap:wrap;">
        <a href="Admin_Order.php"   class="adm-btn adm-btn-primary">Manage Orders</a>
        <a href="Admin_product.php" class="adm-btn adm-btn-outline">Add Product</a>
        <a href="Admin_pending.php" class="adm-btn adm-btn-danger">View Pending</a>
        <a href="Admin_user.php"    class="adm-btn adm-btn-success">View Users</a>
        <a href="Admin_feedback.php" class="adm-btn adm-btn-outline">Feedback</a>
    </div>
</div>

<?php include "admin_footer.php"; ?>
