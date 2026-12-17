<?php
$pageTitle = "Customer Feedback";
include "admin_header.php";

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM feedback WHERE id=$id");
    header("Location: Admin_feedback.php?deleted=1"); exit();
}

$feedbacks = mysqli_query($conn,"SELECT * FROM feedback ORDER BY id DESC");
$total = mysqli_num_rows($feedbacks);
?>

<div class="adm-page-title">Customer Feedback</div>
<div class="adm-breadcrumb"><a href="AdminDashboard.php">Dashboard</a> &rsaquo; Feedback</div>

<?php if(isset($_GET['deleted'])): ?>
<div style="background:#ffe0e0;border-left:4px solid #c0392b;color:#c0392b;padding:12px 16px;border-radius:8px;margin-bottom:18px;font-weight:600;">Feedback deleted.</div>
<?php endif; ?>

<div class="adm-card">
    <div class="adm-card-header">All Feedback (<?php echo $total; ?>)</div>
    <div class="adm-card-body">
    <table class="adm-table">
        <thead><tr><th>Name</th><th>Email</th><th>Rating</th><th>Message</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
        <?php if($total==0): ?>
        <tr><td colspan="6" style="text-align:center;padding:40px;color:#9a7a55;">No feedback received yet.</td></tr>
        <?php else: ?>
        <?php while($r = mysqli_fetch_assoc($feedbacks)): ?>
        <tr>
            <td><strong><?php echo htmlspecialchars($r['name']); ?></strong></td>
            <td style="color:#9a7a55;font-size:13px;"><?php echo htmlspecialchars($r['email']); ?></td>
            <td>
                <span class="badge badge-delivered" style="font-size:13px;"><?php echo htmlspecialchars($r['rating']); ?></span>
            </td>
            <td style="max-width:280px;font-size:13px;"><?php echo htmlspecialchars($r['message']); ?></td>
            <td style="font-size:12px;color:#9a7a55;"><?php echo date('d M Y', strtotime($r['created_at'])); ?></td>
            <td>
                <a href="Admin_feedback.php?delete=<?php echo $r['id']; ?>"
                   class="adm-btn adm-btn-danger" style="padding:5px 10px;font-size:12px;"
                   onclick="return confirm('Delete this feedback?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include "admin_footer.php"; ?>
