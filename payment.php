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

if(isset($_POST['place_order'])){
    $payment_method = isset($_POST['payment_method']) ? mysqli_real_escape_string($conn, $_POST['payment_method']) : '';
    $cart_total     = isset($_POST['cart_total']) ? intval($_POST['cart_total']) : 0;

    if($payment_method == ''){
        $error = "Please select a payment method.";
    } else {
        $_SESSION['order_total']      = $cart_total;
        $_SESSION['payment_method']   = $payment_method;

        mysqli_query($conn,"INSERT INTO orders(user_id,total,payment_method)
            VALUES('$user_id','$cart_total','$payment_method')");
        $order_id = mysqli_insert_id($conn);
        $_SESSION['last_order_id'] = $order_id;

        /* Save cart items to session for invoice AND to order_items table BEFORE deleting */
        $inv_rows  = mysqli_query($conn,"SELECT product_id,product_name,price,quantity FROM cart WHERE user_id=$user_id");
        $inv_items = [];
        while($ir = mysqli_fetch_assoc($inv_rows)){
            $inv_items[] = $ir;
            /* Insert each item into order_items for My Orders history */
            $pid    = intval($ir['product_id']);
            $pname  = mysqli_real_escape_string($conn, $ir['product_name']);
            $pprice = intval($ir['price']);
            $pqty   = intval($ir['quantity']);
            mysqli_query($conn,"INSERT INTO order_items(order_id,product_id,product_name,quantity,price)
                VALUES($order_id,$pid,'$pname',$pqty,$pprice)");
        }
        $_SESSION['invoice_items'] = $inv_items;

        mysqli_query($conn,"DELETE FROM cart WHERE user_id=$user_id");

        header("Location: invoice.php?order_id=".$order_id);
        exit();
    }
}

/* ===== NOW include header (outputs HTML) ===== */
/* Get cart total from DB */
$cart_rows2 = mysqli_query($conn,"
    SELECT c.product_name, c.price, c.quantity
    FROM cart c WHERE c.user_id=$user_id
");
$db_cart_items = [];
$db_cart_total = 0;
while($cr = mysqli_fetch_assoc($cart_rows2)){
    $db_cart_items[] = $cr;
    $db_cart_total += $cr['price'] * $cr['quantity'];
}
if(empty($db_cart_items)){
    header("Location: cart.php");
    exit();
}
$cart_summary = implode(', ', array_map(function($i){ return $i['product_name'].' x'.$i['quantity']; }, $db_cart_items));

$pageTitle = "Payment";
include "header.php";
?>
<style>
.page-hero{
    background:linear-gradient(135deg,#4A2A1F,#6b4b2a);
    color:#fff; padding:40px 30px; text-align:center;
}
.page-hero h1{ font-size:34px; margin-bottom:6px; }
.page-hero p{ color:#e8c97a; font-size:15px; }

.pay-section{
    max-width:700px;
    margin:40px auto;
    padding:0 30px 60px;
}

.steps-bar{
    display:flex; align-items:center; justify-content:center; gap:0; margin-bottom:30px;
}
.step-item{
    display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; color:#9a8a77;
}
.step-num{
    width:28px; height:28px; border-radius:50%; background:#e8c97a;
    color:#4A2A1F; display:flex; align-items:center; justify-content:center;
    font-weight:800; font-size:13px;
}
.step-item.done .step-num{ background:#1a7a3a; color:#fff; }
.step-item.active .step-num{ background:#d79a3e; color:#fff; }
.step-item.active{ color:#4A2A1F; }
.step-sep{ width:50px; height:2px; background:#e8c97a; margin:0 5px; }

.pay-box{
    background:#fff; border-radius:16px; box-shadow:0 4px 20px rgba(0,0,0,.08); overflow:hidden; margin-bottom:20px;
}
.pay-header{
    background:#4A2A1F; color:#e8c97a; padding:18px 28px; font-size:16px; font-weight:700;
}
.pay-body{ padding:28px; }
.error-msg{
    background:#fff0f0; border-left:4px solid #c0392b; color:#c0392b;
    padding:12px 16px; border-radius:8px; margin-bottom:20px; font-size:14px; font-weight:600;
}

/* Order Summary */
.summary-table{ width:100%; border-collapse:collapse; margin-bottom:10px; }
.summary-table td{ padding:10px 0; border-bottom:1px solid #f0e6d6; font-size:15px; color:#4A2A1F; }
.summary-table td:last-child{ text-align:right; font-weight:700; }
.total-row td{ font-size:18px; font-weight:800; color:#d79a3e; border-bottom:none; padding-top:14px; border-top:2px solid #e8c97a; }

/* Payment options */
.pay-options{ display:flex; flex-direction:column; gap:12px; }
.pay-option{
    display:flex;
    align-items:flex-start;
    gap:14px;
    border:2px solid #e8c97a;
    border-radius:12px;
    padding:16px 18px;
    cursor:pointer;
    transition:border .2s, background .2s;
    position:relative;
}
.pay-option:has(input:checked){
    border-color:#d79a3e;
    background:#fffdf5;
}
.pay-option input[type=radio]{
    margin-top:2px;
    accent-color:#d79a3e;
    width:18px;
    height:18px;
    flex-shrink:0;
}
.pay-option-info h4{ font-size:15px; color:#4A2A1F; font-weight:700; margin-bottom:4px; }
.pay-option-info p{ font-size:13px; color:#9a8a77; line-height:1.5; }
.pay-option-icon{
    font-size:24px;
    margin-left:auto;
    display:flex;
    align-items:center;
}

/* Card fields */
.card-fields{
    display:none;
    margin-top:14px;
    border-top:1px solid #f0e6d6;
    padding-top:14px;
    grid-template-columns:1fr 1fr;
    gap:12px;
}
.card-fields.show{ display:grid; }
.card-fields input{
    padding:10px 14px;
    border:1.5px solid #e8c97a;
    border-radius:8px;
    font-size:14px;
    outline:none;
    color:#4A2A1F;
    background:#fffdf8;
    font-family:inherit;
}
.card-fields input:focus{ border-color:#d79a3e; }
.card-full{ grid-column:1 / -1; }

/* UPI */
.upi-field{
    display:none;
    margin-top:14px;
    border-top:1px solid #f0e6d6;
    padding-top:14px;
}
.upi-field.show{ display:block; }
.upi-field input{
    width:100%;
    padding:10px 14px;
    border:1.5px solid #e8c97a;
    border-radius:8px;
    font-size:14px;
    outline:none;
    color:#4A2A1F;
    background:#fffdf8;
    font-family:inherit;
}
.upi-field input:focus{ border-color:#d79a3e; }

.place-btn{
    width:100%; padding:15px; background:#d79a3e; color:#fff;
    border:none; border-radius:10px; font-size:17px; font-weight:700;
    cursor:pointer; transition:background .2s; margin-top:20px;
}
.place-btn:hover{ background:#c08830; }
.secure-note{
    text-align:center; font-size:12px; color:#9a8a77; margin-top:12px;
    display:flex; align-items:center; justify-content:center; gap:6px;
}
.secure-note svg{ stroke:#9a8a77; }
</style>

<div class="page-hero">
    <h1>Payment</h1>
    <p>Choose your preferred payment method</p>
</div>

<div class="pay-section">

    <div class="steps-bar">
        <div class="step-item done"><div class="step-num">&#10003;</div> Address</div>
        <div class="step-sep"></div>
        <div class="step-item active"><div class="step-num">2</div> Payment</div>
        <div class="step-sep"></div>
        <div class="step-item"><div class="step-num">3</div> Invoice</div>
    </div>

    <!-- ORDER SUMMARY -->
    <div class="pay-box">
        <div class="pay-header">Order Summary</div>
        <div class="pay-body">
            <table class="summary-table">
                <tr><td>Products</td><td><?php echo htmlspecialchars($cart_summary); ?></td></tr>
                <tr><td>Delivery</td><td style="color:#1a7a3a;">Free</td></tr>
                <tr class="total-row"><td>Total Amount</td><td>&#8377;<?php echo $db_cart_total; ?></td></tr>
            </table>
        </div>
    </div>

    <!-- PAYMENT OPTIONS -->
    <div class="pay-box">
        <div class="pay-header">Select Payment Method</div>
        <div class="pay-body">

            <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" id="payForm">
                <input type="hidden" name="cart_total" value="<?php echo $db_cart_total; ?>">

                <div class="pay-options">

                    <!-- COD -->
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="Cash on Delivery" onclick="showField('none')">
                        <div class="pay-option-info">
                            <h4>Cash on Delivery</h4>
                            <p>Pay with cash when your order arrives at your doorstep. No extra charges.</p>
                        </div>
                        <div class="pay-option-icon">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#d79a3e" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M6 12h.01M18 12h.01"/></svg>
                        </div>
                    </label>

                    <!-- UPI -->
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="UPI" onclick="showField('upi')">
                        <div class="pay-option-info">
                            <h4>UPI / GPay / PhonePe</h4>
                            <p>Pay instantly using any UPI app. Fast and secure.</p>
                            <div class="upi-field" id="upiField">
                                <input type="text" name="upi_id" placeholder="Enter UPI ID (e.g. name@upi)">
                            </div>
                        </div>
                        <div class="pay-option-icon">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#d79a3e" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                        </div>
                    </label>

                    <!-- CARD -->
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="Card" onclick="showField('card')">
                        <div class="pay-option-info">
                            <h4>Debit / Credit Card</h4>
                            <p>Visa, Mastercard, Rupay — all cards accepted.</p>
                            <div class="card-fields" id="cardFields">
                                <input class="card-full" type="text" name="card_number" placeholder="Card Number" maxlength="19">
                                <input class="card-full" type="text" name="card_name" placeholder="Cardholder Name">
                                <input type="text" name="card_expiry" placeholder="MM / YY" maxlength="5">
                                <input type="password" name="card_cvv" placeholder="CVV" maxlength="3">
                            </div>
                        </div>
                        <div class="pay-option-icon">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#d79a3e" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        </div>
                    </label>

                </div>

                <button type="submit" name="place_order" class="place-btn">Place Order</button>

                <div class="secure-note">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    Your payment information is secure
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function rmCls(el,cls){ el.className=(' '+el.className+' ').replace(' '+cls+' ',' ').replace(/^\s+|\s+$/g,''); }
function addCls(el,cls){ if((' '+el.className+' ').indexOf(' '+cls+' ')===-1) el.className+=' '+cls; }
function showField(type){
    rmCls(document.getElementById('upiField'),'show');
    rmCls(document.getElementById('cardFields'),'show');
    if(type==='upi')  addCls(document.getElementById('upiField'),'show');
    if(type==='card') addCls(document.getElementById('cardFields'),'show');
}
</script>

<?php include "footer.php"; ?>
