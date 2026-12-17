<?php
include "config.php";
$pageTitle = "Login";

/* Must start session before include header.php */
if(session_status() === PHP_SESSION_NONE){ session_start(); }
$isLogin = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['admin_id']);
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';

$msg = "";
$tab = isset($_POST['tab']) ? $_POST['tab'] : 'user';

if($isLogin){ header("Location: home.php"); exit(); }
if($isAdmin){ header("Location: AdminDashboard.php"); exit(); }

if(isset($_POST['user_login'])){
    $tab = 'user';
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass  = mysqli_real_escape_string($conn, trim($_POST['password']));
    $query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($query) == 1){
        $row = mysqli_fetch_assoc($query);
        if($row['password'] == $pass){
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['user_name'] = $row['fullname'];
            $go = isset($_SESSION['redirect_after_login']) ? $_SESSION['redirect_after_login'] : 'home.php';
            unset($_SESSION['redirect_after_login']);
            header("Location: $go"); exit();
        } else { $msg = "Incorrect password. Please try again."; }
    } else { $msg = "No account found with that email."; }
}

if(isset($_POST['admin_login'])){
    $tab = 'admin';
    $uname = mysqli_real_escape_string($conn, trim($_POST['admin_username']));
    $pass  = mysqli_real_escape_string($conn, trim($_POST['admin_password']));
    $query = mysqli_query($conn,"SELECT * FROM admin WHERE username='$uname'");
    if(mysqli_num_rows($query) == 1){
        $row = mysqli_fetch_assoc($query);
        if($row['password'] == $pass){
            $_SESSION['admin_id']   = $row['id'];
            $_SESSION['admin_name'] = $row['username'];
            header("Location: AdminDashboard.php"); exit();
        } else { $msg = "Incorrect admin password."; }
    } else { $msg = "Admin account not found."; }
}

include "header.php";
?>
<style>
.login-wrap{
    min-height:72vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px 20px;
}
.login-outer{ width:440px; max-width:100%; }

.tab-bar{
    display:flex;
    background:#e8dcc7;
    border-radius:14px 14px 0 0;
    overflow:hidden;
}
.tab-btn{
    flex:1; padding:15px; border:none; background:transparent;
    font-size:15px; font-weight:700; color:#7a6a55; cursor:pointer;
    transition:background .2s, color .2s;
}
.tab-btn.active{
    background:#fff7e6; color:#C88A2C; border-bottom:3px solid #C88A2C;
}

.login-box{
    background:#fff7e6; padding:32px;
    border-radius:0 0 16px 16px;
    box-shadow:0 10px 35px rgba(0,0,0,.1);
}
.tab-pane{ display:none; }
.tab-pane.active{ display:block; }

.msg-box{
    background:#fff0f0; border-left:4px solid #c0392b; color:#c0392b;
    padding:12px 14px; border-radius:8px; margin-bottom:18px;
    font-size:14px; font-weight:600;
}
.form-group{ margin-bottom:18px; }
.form-group label{
    display:block; font-size:13px; font-weight:600; color:#4A2A1F;
    margin-bottom:7px; text-transform:uppercase; letter-spacing:.4px;
}
.form-group input{
    width:100%; padding:12px 16px; border:1.5px solid #e8c97a;
    border-radius:10px; font-size:15px; background:#fffdf8;
    outline:none; color:#4A2A1F; transition:border .2s; font-family:inherit;
}
.form-group input:focus{ border-color:#d79a3e; }
.submit-btn{
    width:100%; padding:14px; background:#d79a3e; color:#fff;
    border:none; border-radius:10px; font-size:16px; font-weight:700;
    cursor:pointer; transition:background .2s;
}
.submit-btn:hover{ background:#c08830; }
.links{
    text-align:center; margin-top:16px; font-size:14px; color:#7a6a55;
}
.links a{ color:#C88A2C; font-weight:600; }
.admin-note{ text-align:center; margin-top:14px; font-size:13px; color:#9a8a77; }
</style>

<div class="login-wrap">
<div class="login-outer">

    <div class="tab-bar">
        <button class="tab-btn <?php echo ($tab=='user') ? 'active' : ''; ?>" onclick="switchTab('user',this)">User Login</button>
        <button class="tab-btn <?php echo ($tab=='admin') ? 'active' : ''; ?>" onclick="switchTab('admin',this)">Admin Login</button>
    </div>

    <div class="login-box">

        <?php if($msg): ?><div class="msg-box"><?php echo $msg; ?></div><?php endif; ?>

        <!-- USER -->
        <div class="tab-pane <?php echo ($tab=='user') ? 'active' : ''; ?>" id="tab-user">
            <form method="POST">
                <input type="hidden" name="tab" value="user">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="pw_user" placeholder="Enter your password" required style="width:100%;padding-right:44px;">
                        <button type="button" onclick="togglePw('pw_user','eye_user')" tabindex="-1" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:0;line-height:0;color:#9a8a77;">
                            <svg id="eye_user" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>
                <button class="submit-btn" type="submit" name="user_login">Login to Account</button>
            </form>
            <div class="links">
                <a href="Forgot-password.php">Forgot Password?</a> &nbsp;&bull;&nbsp;
                Don't have an account? <a href="signup.php">Sign Up</a>
            </div>
        </div>

        <!-- ADMIN -->
        <div class="tab-pane <?php echo ($tab=='admin') ? 'active' : ''; ?>" id="tab-admin">
            <form method="POST">
                <input type="hidden" name="tab" value="admin">
                <div class="form-group">
                    <label>Admin Username</label>
                    <input type="text" name="admin_username" placeholder="Enter admin username" required>
                </div>
                <div class="form-group">
                    <label>Admin Password</label>
                    <div style="position:relative;">
                        <input type="password" name="admin_password" id="pw_admin" placeholder="Enter admin password" required style="width:100%;padding-right:44px;">
                        <button type="button" onclick="togglePw('pw_admin','eye_admin')" tabindex="-1" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:0;line-height:0;color:#9a8a77;">
                            <svg id="eye_admin" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>
                <button class="submit-btn" type="submit" name="admin_login">Login as Admin</button>
            </form>
            <div class="admin-note">Only authorized administrators can access the admin panel.</div>
        </div>

    </div>
</div>
</div>

<script>
function switchTab(tab, btn){
    var tbns=document.querySelectorAll('.tab-btn');
    var tpns=document.querySelectorAll('.tab-pane');
    for(var i=0;i<tbns.length;i++) tbns[i].className=tbns[i].className.replace(/\bactive\b/,'').replace(/^\s+|\s+$/g,'');
    for(var j=0;j<tpns.length;j++) tpns[j].className=tpns[j].className.replace(/\bactive\b/,'').replace(/^\s+|\s+$/g,'');
    var pane=document.getElementById('tab-'+tab);
    if(pane) pane.className+=' active';
    btn.className+=' active';
}
function togglePw(inputId, svgId){
    var inp = document.getElementById(inputId);
    var svg = document.getElementById(svgId);
    if(inp.type === 'password'){
        inp.type = 'text';
        svg.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
    } else {
        inp.type = 'password';
        svg.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
}
</script>

<?php include "footer.php"; ?>
