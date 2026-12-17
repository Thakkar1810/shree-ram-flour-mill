<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit(); }
include "config.php";

/* Delete user */
if(isset($_GET['delete'])){
    $uid = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM users WHERE id=$uid");
    header("Location: Admin_user.php?deleted=1");
    exit();
}

$pageTitle = "Users";
include "admin_header.php";

$search = isset($_GET['q']) ? mysqli_real_escape_string($conn,$_GET['q']) : '';
$where  = $search ? "WHERE fullname LIKE '%$search%' OR email LIKE '%$search%'" : "";
$users  = mysqli_query($conn,"SELECT * FROM users $where ORDER BY id DESC");
$total  = mysqli_num_rows($users);
?>

<div class="adm-page-title">Registered Users</div>
<div class="adm-breadcrumb"><a href="AdminDashboard.php">Dashboard</a> &rsaquo; Users</div>

<?php if(isset($_GET['deleted'])): ?>
<div style="background:#ffe0e0;border-left:4px solid #c0392b;color:#c0392b;padding:12px 16px;border-radius:8px;margin-bottom:18px;font-weight:600;">User deleted successfully.</div>
<?php endif; ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:14px;">
    <form method="GET" style="display:flex;gap:10px;">
        <div class="adm-search">
            <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name or email...">
            <button type="submit">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
        </div>
        <?php if($search): ?><a href="Admin_user.php" class="adm-btn adm-btn-outline" style="padding:8px 12px;">Clear</a><?php endif; ?>
    </form>
    <div style="font-size:13px;color:#9a7a55;font-weight:600;"><?php echo $total; ?> users found</div>
</div>

<div class="adm-card">
    <div class="adm-card-header">All Users</div>
    <div class="adm-card-body">
    <table class="adm-table">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Orders</th><th>Registered</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php if($total == 0): ?>
        <tr><td colspan="6" style="text-align:center;padding:40px;color:#9a7a55;">No users found.</td></tr>
        <?php else: ?>
        <?php while($r = mysqli_fetch_assoc($users)):
            $orderCount = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM orders WHERE user_id={$r['id']}"))['n'];
        ?>
        <tr>
            <td><strong>#<?php echo $r['id']; ?></strong></td>
            <td>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:36px;height:36px;border-radius:50%;background:#f3e6d1;display:flex;align-items:center;justify-content:center;font-weight:700;color:#6b4b2a;font-size:15px;flex-shrink:0;">
                        <?php echo strtoupper(substr($r['fullname'],0,1)); ?>
                    </div>
                    <strong><?php echo htmlspecialchars($r['fullname']); ?></strong>
                </div>
            </td>
            <td style="color:#9a7a55;"><?php echo htmlspecialchars($r['email']); ?></td>
            <td>
                <span class="badge badge-<?php echo $orderCount>0?'delivered':'cancelled'; ?>">
                    <?php echo $orderCount; ?> order<?php echo $orderCount!=1?'s':''; ?>
                </span>
            </td>
            <td style="font-size:13px;color:#9a7a55;"><?php echo date('d M Y', strtotime($r['created_at'])); ?></td>
            <td>
                <a href="Admin_user.php?delete=<?php echo $r['id']; ?>"
                   class="adm-btn adm-btn-danger"
                   style="padding:5px 10px;font-size:12px;"
                   onclick="return confirm('Delete user <?php echo htmlspecialchars($r['fullname']); ?>?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include "admin_footer.php"; ?>
