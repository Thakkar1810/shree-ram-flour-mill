<?php
/* ===== ALL LOGIC FIRST — before any HTML output ===== */
if(session_status() === PHP_SESSION_NONE){ session_start(); }
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error   = "";

if(isset($_POST['save_address'])){
    $fullname = trim(mysqli_real_escape_string($conn,$_POST['fullname']));
    $mobile   = trim(mysqli_real_escape_string($conn,$_POST['mobile']));
    $address  = trim(mysqli_real_escape_string($conn,$_POST['address']));
    $city     = trim(mysqli_real_escape_string($conn,$_POST['city']));
    $pincode  = trim(mysqli_real_escape_string($conn,$_POST['pincode']));

    if($fullname=='' || $mobile=='' || $address=='' || $city=='' || $pincode==''){
        $error = "Please fill in all required fields.";
    } elseif(!preg_match('/^[0-9]{10}$/', $_POST['mobile'])){
        $error = "Please enter a valid 10-digit mobile number.";
    } else {
        $_SESSION['delivery_address'] = [
            'name'    => $fullname,
            'mobile'  => $mobile,
            'address' => $address,
            'city'    => $city,
            'pincode' => $pincode,
        ];
        mysqli_query($conn,"INSERT INTO address(user_id,full_name,mobile,address,city,pincode)
            VALUES('$user_id','$fullname','$mobile','$address','$city','$pincode')");
        header("Location: payment.php");
        exit();
    }
}

/* ===== NOW include header (outputs HTML) ===== */
$pageTitle = "Delivery Address";
include "header.php";
?>
<style>
.page-hero{
    background:linear-gradient(135deg,#4A2A1F,#6b4b2a);
    color:#fff; padding:40px 30px; text-align:center;
}
.page-hero h1{ font-size:34px; margin-bottom:6px; }
.page-hero p{ color:#e8c97a; font-size:15px; }

.addr-section{
    max-width:700px;
    margin:40px auto;
    padding:0 30px 60px;
}

/* Steps */
.steps-bar{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:0;
    margin-bottom:30px;
}
.step-item{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:13px;
    font-weight:600;
    color:#9a8a77;
}
.step-num{
    width:28px; height:28px;
    border-radius:50%;
    background:#e8c97a;
    color:#4A2A1F;
    display:flex; align-items:center; justify-content:center;
    font-weight:800; font-size:13px;
}
.step-item.active .step-num{ background:#d79a3e; color:#fff; }
.step-item.active{ color:#4A2A1F; }
.step-sep{ width:50px; height:2px; background:#e8c97a; margin:0 5px; }

.addr-box{
    background:#fff;
    border-radius:16px;
    box-shadow:0 4px 20px rgba(0,0,0,.08);
    overflow:hidden;
}
.addr-header{
    background:#4A2A1F;
    color:#e8c97a;
    padding:18px 28px;
    font-size:16px;
    font-weight:700;
}
.addr-form{ padding:28px; }
.form-row{ display:flex; gap:16px; }
.form-group{ margin-bottom:18px; flex:1; }
.form-group label{
    display:block;
    font-size:13px;
    font-weight:600;
    color:#4A2A1F;
    margin-bottom:7px;
    text-transform:uppercase;
    letter-spacing:.4px;
}
.form-group input,
.form-group textarea{
    width:100%;
    padding:12px 16px;
    border:1.5px solid #e8c97a;
    border-radius:10px;
    font-size:15px;
    background:#fffdf8;
    outline:none;
    color:#4A2A1F;
    transition:border .2s;
    font-family:inherit;
}
.form-group input:focus,
.form-group textarea:focus{ border-color:#d79a3e; }
.form-group textarea{ height:90px; resize:none; }
.required-star{ color:#c0392b; }
.error-msg{
    background:#fff0f0;
    border-left:4px solid #c0392b;
    color:#c0392b;
    padding:12px 16px;
    border-radius:8px;
    margin-bottom:20px;
    font-size:14px;
    font-weight:600;
}
.submit-btn{
    width:100%;
    padding:14px;
    background:#d79a3e;
    color:#fff;
    border:none;
    border-radius:10px;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
    transition:background .2s;
}
.submit-btn:hover{ background:#c08830; }
.back-link{
    display:block;
    text-align:center;
    margin-top:16px;
    color:#9a8a77;
    font-size:13px;
}
.back-link a{ color:#d79a3e; font-weight:600; }
</style>

<div class="page-hero">
    <h1>Delivery Address</h1>
    <p>Tell us where to deliver your order</p>
</div>

<div class="addr-section">

    <div class="steps-bar">
        <div class="step-item active"><div class="step-num">1</div> Address</div>
        <div class="step-sep"></div>
        <div class="step-item"><div class="step-num">2</div> Payment</div>
        <div class="step-sep"></div>
        <div class="step-item"><div class="step-num">3</div> Invoice</div>
    </div>

    <div class="addr-box">
        <div class="addr-header">Enter Delivery Details</div>
        <div class="addr-form">

            <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name <span class="required-star">*</span></label>
                        <input type="text" name="fullname" placeholder="Enter full name" required value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Mobile <span class="required-star">*</span></label>
                        <input type="tel" name="mobile" placeholder="10-digit mobile" maxlength="10" required value="<?php echo isset($_POST['mobile']) ? htmlspecialchars($_POST['mobile']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Full Address <span class="required-star">*</span></label>
                    <textarea name="address" placeholder="House No., Street, Landmark..." required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>City <span class="required-star">*</span></label>
                        <input type="text" name="city" placeholder="City" required value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Pincode <span class="required-star">*</span></label>
                        <input type="text" name="pincode" placeholder="6-digit pincode" maxlength="6" required value="<?php echo isset($_POST['pincode']) ? htmlspecialchars($_POST['pincode']) : ''; ?>">
                    </div>
                </div>

                <button type="submit" name="save_address" class="submit-btn">Continue to Payment</button>
            </form>

            <div class="back-link">Changed your mind? <a href="cart.php">Back to Cart</a></div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
