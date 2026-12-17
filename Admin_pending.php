<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit(); }
include "config.php";

if(isset($_POST['mark_delivered'])){
    $oid = intval($_POST['order_id']);
    mysqli_query($conn,"UPDATE orders SET status='Delivered' WHERE id=$oid");
    header("Location: Admin_pending.php?done=1");
    exit();
}

$pageTitle = "Pending Orders";
include "admin_header.php";

$orders = mysqli_query($conn,"
    SELECT orders.*, users.fullname, users.email
    FROM orders
    JOIN users ON orders.user_id = users.id
    WHERE orders.status='Pending'
    ORDER BY orders.id DESC
");
$count = mysqli_num_rows($orders);
?>

<div class="adm-page-title">Pending Orders</div>
<div class="adm-breadcrumb"><a href="AdminDashboard.php">Dashboard</a> &rsaquo; Pending Orders</div>

<?php if(isset($_GET['done'])): ?>
<div style="background:#d1f7e0;border-left:4px solid #1a7a3a;color:#1a7a3a;padding:12px 16px;border-radius:8px;margin-bottom:18px;font-weight:600;">Order marked as delivered.</div>
<?php endif; ?>

<?php if($count == 0): ?>
<div class="adm-card">
    <div style="padding:60px;text-align:center;color:#9a7a55;">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#d79a3e" stroke-width="1.5" style="margin-bottom:16px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <h3 style="color:#2d1a0e;margin-bottom:8px;">No Pending Orders</h3>
        <p>All orders have been processed.</p>
    </div>
</div>
<?php else: ?>
<div style="background:#fff3cd;border-left:4px solid #d79a3e;color:#856404;padding:12px 16px;border-radius:8px;margin-bottom:18px;font-weight:600;">
    <?php echo $count; ?> order(s) are pending and need attention.
</div>
<div class="adm-card">
    <div class="adm-card-header">Pending Orders (<?php echo $count; ?>)</div>
    <div class="adm-card-body">
    <table class="adm-table">
        <thead>
            <tr><th>Order ID</th><th>Customer</th><th>Amount</th><th>Payment</th><th>Order Date</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php while($r = mysqli_fetch_assoc($orders)): ?>
        <tr>
            <td><strong>#<?php echo $r['id']; ?></strong></td>
            <td>
                <strong><?php echo htmlspecialchars($r['fullname']); ?></strong><br>
                <span style="font-size:12px;color:#9a7a55;"><?php echo htmlspecialchars($r['email']); ?></span>
            </td>
            <td><strong>&#8377;<?php echo $r['total']; ?></strong></td>
            <td><?php echo htmlspecialchars($r['payment_method']); ?></td>
            <td style="font-size:13px;"><?php echo date('d M Y, h:i A', strtotime($r['order_date'])); ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="order_id" value="<?php echo $r['id']; ?>">
                    <button type="submit" name="mark_delivered" class="adm-btn adm-btn-success" style="padding:6px 14px;font-size:13px;">
                        Mark Delivered
                    </button>
                </form>
                <a href="Admin_Order.php" class="adm-btn adm-btn-outline" style="padding:6px 12px;font-size:13px;margin-left:6px;">Manage</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>
<?php endif; ?>

<?php include "admin_footer.php"; ?>
