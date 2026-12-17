<?php
include "config.php";
$pageTitle = "Sign Up";

if(session_status() === PHP_SESSION_NONE){ session_start(); }
$isLogin  = isset($_SESSION['user_id']);
$isAdmin  = isset($_SESSION['admin_id']);
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';

$msg = "";
$msg_type = "";

function validatePassword($pass){
    $errors = [];
    if(strlen($pass) < 8)           $errors[] = "At least 8 characters";
    if(!preg_match('/[A-Z]/', $pass)) $errors[] = "1 uppercase letter";
    if(!preg_match('/[a-z]/', $pass)) $errors[] = "1 lowercase letter";
    if(!preg_match('/[0-9]/', $pass)) $errors[] = "1 number";
    if(!preg_match('/[\W_]/', $pass)) $errors[] = "1 special character";
    return $errors;
}

if(isset($_POST['signup'])){
    $name  = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];
    $cpass = $_POST['cpassword'];
    $passErrors = validatePassword($pass);

    if(empty($name) || empty($email)){
        $msg = "Please fill in all fields."; $msg_type = "error";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $msg = "Please enter a valid email address."; $msg_type = "error";
    } elseif(!empty($passErrors)){
        $msg = "Password must include: " . implode(", ", $passErrors) . "."; $msg_type = "error";
    } elseif($pass != $cpass){
        $msg = "Passwords do not match."; $msg_type = "error";
    } else {
        $emailSafe = mysqli_real_escape_string($conn, $email);
        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$emailSafe'");
        if(mysqli_num_rows($check) > 0){
            $msg = "This email is already registered. Please login."; $msg_type = "error";
        } else {
            $nameSafe = mysqli_real_escape_string($conn, $name);
            $passSafe = mysqli_real_escape_string($conn, $pass);
            mysqli_query($conn,"INSERT INTO users(fullname,email,password) VALUES('$nameSafe','$emailSafe','$passSafe')");
            $msg = "Account created successfully! You can now login."; $msg_type = "success";
        }
    }
}

include "header.php";
?>
<style>
.signup-wrap{
    min-height:72vh;
    display:flex; align-items:center; justify-content:center;
    padding:40px 20px;
}
.signup-box{
    background:#fff7e6; padding:34px 32px;
    border-radius:16px;
    box-shadow:0 10px 35px rgba(0,0,0,.1);
    width:460px; max-width:100%;
}
.signup-box h2{ color:#4A2A1F; font-size:22px; margin-bottom:6px; }
.signup-box .sub{ color:#7a6a55; font-size:14px; margin-bottom:22px; }
.msg-box{ padding:12px 14px; border-radius:8px; margin-bottom:18px; font-size:14px; font-weight:600; }
.msg-box.error{ background:#fff0f0; border-left:4px solid #c0392b; color:#c0392b; }
.msg-box.success{ background:#e8fff0; border-left:4px solid #1a7a3a; color:#1a7a3a; }
.form-group{ margin-bottom:16px; }
.form-group label{ display:block; font-size:13px; font-weight:600; color:#4A2A1F; margin-bottom:7px; text-transform:uppercase; letter-spacing:.4px; }
.form-group input{ width:100%; padding:12px 16px; border:1.5px solid #e8c97a; border-radius:10px; font-size:15px; background:#fffdf8; outline:none; color:#4A2A1F; transition:border .2s; font-family:inherit; }
.form-group input:focus{ border-color:#d79a3e; }
.pw-rules{ font-size:12px; margin-top:-8px; margin-bottom:14px; padding:10px 14px; background:#f9f4ed; border-radius:8px; }
.pw-rule{ display:block; color:#9a8a77; line-height:1.9; }
.pw-rule.ok{ color:#1a7a3a; }
.pw-rule.fail{ color:#c0392b; }
.submit-btn{ width:100%; padding:14px; background:#d79a3e; color:#fff; border:none; border-radius:10px; font-size:16px; font-weight:700; cursor:pointer; transition:background .2s; }
.submit-btn:hover{ background:#c08830; }
.links{ text-align:center; margin-top:16px; font-size:14px; color:#7a6a55; }
.links a{ color:#C88A2C; font-weight:600; }
</style>

<div class="signup-wrap">
<div class="signup-box">
    <h2>Create Account</h2>
    <p class="sub">Join Shree Ram Flour Mill — fresh flour delivered to your door</p>

    <?php if($msg): ?><div class="msg-box <?php echo $msg_type; ?>"><?php echo $msg; ?></div><?php endif; ?>

    <?php if($msg_type !== 'success'): ?>
    <form method="POST" id="signupForm">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="fullname" placeholder="Enter your full name" required value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="your@email.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" id="pw" placeholder="Create a strong password" required oninput="checkPW(this.value)">
        </div>
        <div class="pw-rules">
            <span class="pw-rule" id="r-len">&#9679; At least 8 characters</span>
            <span class="pw-rule" id="r-up">&#9679; At least 1 uppercase letter</span>
            <span class="pw-rule" id="r-lo">&#9679; At least 1 lowercase letter</span>
            <span class="pw-rule" id="r-num">&#9679; At least 1 number</span>
            <span class="pw-rule" id="r-sp">&#9679; At least 1 special character (!@#$)</span>
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="cpassword" placeholder="Re-enter your password" required>
        </div>
        <button type="submit" name="signup" class="submit-btn">Create Account</button>
    </form>
    <?php else: ?>
    <div style="text-align:center;padding:16px 0;">
        <a href="login.php" style="display:inline-block;background:#d79a3e;color:#fff;padding:13px 28px;border-radius:10px;font-weight:700;text-decoration:none;">Login to Account</a>
    </div>
    <?php endif; ?>

    <div class="links">Already have an account? <a href="login.php">Login</a></div>
</div>
</div>

<script>
function checkPW(pw){
    function mark(id, ok){
        var el = document.getElementById(id);
        if(!el) return;
        var cls=el.className.replace(/\bok\b/,'').replace(/\bfail\b/,'').replace(/\s+/g,' ').replace(/^\s+|\s+$/g,'');
        if(pw.length===0){ el.className=cls; return; }
        el.className=cls+(ok?' ok':' fail');
    }
    mark('r-len',  pw.length >= 8);
    mark('r-up',   /[A-Z]/.test(pw));
    mark('r-lo',   /[a-z]/.test(pw));
    mark('r-num',  /[0-9]/.test(pw));
    mark('r-sp',   /[\W_]/.test(pw));
}
</script>

<?php include "footer.php"; ?>
