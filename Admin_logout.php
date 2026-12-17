<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit(); }
$pageTitle = "Admin Logout";
include "admin_header.php";
?>
<div style="display:flex;align-items:center;justify-content:center;padding:80px 20px;">
<div style="background:#fff;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,.1);padding:40px;text-align:center;width:400px;max-width:100%;">
    <h2 style="color:#2d1a0e;margin-bottom:10px;">Confirm Logout</h2>
    <p style="color:#7a6a55;margin-bottom:28px;">Are you sure you want to logout from the Admin Panel?</p>
    <div style="display:flex;gap:14px;">
        <a href="Admin_logout_confirm.php" class="adm-btn adm-btn-danger" style="flex:1;justify-content:center;padding:13px;">Yes, Logout</a>
        <a href="AdminDashboard.php" class="adm-btn adm-btn-outline" style="flex:1;justify-content:center;padding:13px;">Cancel</a>
    </div>
</div>
</div>
<?php include "admin_footer.php"; ?>
