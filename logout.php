<?php
$pageTitle = "Logout";
include "header.php";
?>
<style>
.confirm-wrap{
    display:flex; align-items:center; justify-content:center;
    min-height:70vh; padding:30px;
}
.confirm-box{
    background:#fff; border-radius:16px;
    box-shadow:0 8px 30px rgba(0,0,0,.1);
    padding:40px; text-align:center; width:400px;
    max-width:100%;
}
.confirm-box h2{ color:#4A2A1F; margin-bottom:10px; font-size:24px; }
.confirm-box p{ color:#7a6a55; margin-bottom:28px; }
.confirm-btns{ display:flex; gap:15px; }
.btn-logout{
    flex:1; padding:13px; background:#c0392b; color:#fff;
    border:none; border-radius:10px; font-size:15px; font-weight:700;
    cursor:pointer; transition:background .2s; text-decoration:none; display:block; text-align:center;
}
.btn-logout:hover{ background:#a93226; }
.btn-cancel{
    flex:1; padding:13px; background:#f3e6d1; color:#4A2A1F;
    border:none; border-radius:10px; font-size:15px; font-weight:700;
    cursor:pointer; transition:background .2s; text-decoration:none; display:block; text-align:center;
}
.btn-cancel:hover{ background:#e8c97a; }
</style>

<div class="confirm-wrap">
    <div class="confirm-box">
        <h2>Confirm Logout</h2>
        <p>Are you sure you want to logout from your account?</p>
        <div class="confirm-btns">
            <a href="logout_confirm.php" class="btn-logout">Yes, Logout</a>
            <a href="home.php" class="btn-cancel">Cancel</a>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
