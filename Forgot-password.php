<?php
$pageTitle = "Forgot Password";
include "header.php";
include "config.php";

$msg = "";
$msg_type = "";

if(isset($_POST['submit'])){
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) == 1){
        $msg = "A password reset link has been sent to your email (demo).";
        $msg_type = "success";
    } else {
        $msg = "No account found with that email address.";
        $msg_type = "error";
    }
}
?>
<style>
.fp-wrap{
    display:flex; align-items:center; justify-content:center;
    min-height:70vh; padding:30px;
}
.fp-box{
    background:#fff; border-radius:16px;
    box-shadow:0 8px 30px rgba(0,0,0,.1);
    padding:36px 32px; width:420px; max-width:100%;
}
.fp-box h2{ color:#4A2A1F; margin-bottom:8px; font-size:22px; }
.fp-box p{ color:#7a6a55; font-size:14px; margin-bottom:22px; }
.form-group{ margin-bottom:18px; }
.form-group label{ display:block; font-size:13px; font-weight:600; color:#4A2A1F; margin-bottom:7px; text-transform:uppercase; letter-spacing:.4px; }
.form-group input{ width:100%; padding:12px 16px; border:1.5px solid #e8c97a; border-radius:10px; font-size:15px; background:#fffdf8; outline:none; color:#4A2A1F; transition:border .2s; font-family:inherit; }
.form-group input:focus{ border-color:#d79a3e; }
.submit-btn{ width:100%; padding:13px; background:#d79a3e; color:#fff; border:none; border-radius:10px; font-size:16px; font-weight:700; cursor:pointer; transition:background .2s; }
.submit-btn:hover{ background:#c08830; }
.msg-box{ padding:12px 16px; border-radius:10px; margin-bottom:18px; font-size:14px; font-weight:600; }
.msg-box.error{ background:#fff0f0; border-left:4px solid #c0392b; color:#c0392b; }
.msg-box.success{ background:#e8fff0; border-left:4px solid #1a7a3a; color:#1a7a3a; }
.back-link{ text-align:center; margin-top:16px; font-size:14px; }
.back-link a{ color:#d79a3e; font-weight:600; }
</style>

<div class="fp-wrap">
<div class="fp-box">
    <h2>Forgot Password</h2>
    <p>Enter your registered email address and we will send you a reset link.</p>

    <?php if($msg): ?>
    <div class="msg-box <?php echo $msg_type; ?>"><?php echo $msg; ?></div>
    <?php endif; ?>

    <?php if($msg_type !== 'success'): ?>
    <form method="POST">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="your@email.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
        <button type="submit" name="submit" class="submit-btn">Send Reset Link</button>
    </form>
    <?php endif; ?>

    <div class="back-link"><a href="login.php">Back to Login</a></div>
</div>
</div>

<?php include "footer.php"; ?>
