<?php
/* All logic before HTML */
if(session_status() === PHP_SESSION_NONE){ session_start(); }

if(!isset($_SESSION['user_id'])){
    $_SESSION['redirect_after_login'] = 'cart.php';
    header("Location: login.php");
    exit();
}

include "config.php";
$user_id = intval($_SESSION['user_id']);

/* Load cart from DB */
$cart_rows = mysqli_query($conn,"
    SELECT c.*, p.image
    FROM cart c
    LEFT JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $user_id
    ORDER BY c.id ASC
");
$cart_items = [];
$cart_total = 0;
while($r = mysqli_fetch_assoc($cart_rows)){
    $cart_items[] = $r;
    $cart_total += $r['price'] * $r['quantity'];
}
$cart_count = count($cart_items);

$pageTitle = "My Cart";
include "header.php";
?>

<style>
.page-hero{
    background:linear-gradient(135deg,#4A2A1F,#6b4b2a);
    color:#fff; padding:40px 30px; text-align:center;
}
.page-hero h1{ font-size:34px; margin-bottom:6px; }
.page-hero p{ color:#e8c97a; font-size:15px; }

.cart-section{
    max-width:1100px;
    margin:40px auto;
    padding:0 30px 60px;
    display:flex;
    gap:28px;
    align-items:flex-start;
}
.cart-left{ flex:1.5; }
.cart-right{ flex:1; position:sticky; top:90px; }

.cart-box{
    background:#fff;
    border-radius:16px;
    box-shadow:0 4px 20px rgba(0,0,0,.07);
    overflow:hidden;
}
.cart-box-header{
    background:#4A2A1F;
    color:#e8c97a;
    padding:18px 24px;
    font-size:16px;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:space-between;
}
.cart-empty{
    padding:60px 30px; text-align:center; color:#9a8a77;
}
.cart-empty p{ font-size:18px; margin-bottom:20px; }
.cart-empty a{
    display:inline-block; background:#d79a3e; color:#fff;
    padding:12px 25px; border-radius:10px; font-weight:600;
}

.cart-item{
    display:flex; align-items:center; gap:16px;
    padding:18px 24px; border-bottom:1px solid #f0e6d6;
    transition:background .15s;
}
.cart-item:last-child{ border-bottom:none; }
.cart-item:hover{ background:#fffdf8; }
.cart-item img{
    width:80px; height:80px; object-fit:cover;
    border-radius:10px; border:2px solid #f0e6d6; flex-shrink:0;
}
.item-info{ flex:1; }
.item-info h4{ font-size:15px; color:#4A2A1F; font-weight:700; margin-bottom:4px; }
.item-info .unit-price{ font-size:13px; color:#9a8a77; }
.item-line-total{ font-size:16px; font-weight:800; color:#d79a3e; margin-top:5px; }
.qty-ctrl{
    display:flex; align-items:center;
    background:#f3e6d1; border-radius:8px; overflow:hidden;
}
.qty-ctrl button{
    background:none; border:none; width:34px; height:34px;
    font-size:18px; cursor:pointer; color:#4A2A1F;
    transition:background .15s; font-weight:700;
}
.qty-ctrl button:hover{ background:#d79a3e; color:#fff; }
.qty-ctrl span{
    width:38px; text-align:center; font-weight:700;
    font-size:15px; color:#4A2A1F;
}
.remove-btn{
    background:none; border:none; cursor:pointer;
    color:#c0392b; padding:6px; border-radius:8px;
    transition:background .15s;
}
.remove-btn:hover{ background:#fff0f0; }

/* Summary */
.summary-box{
    background:#fff; border-radius:16px;
    box-shadow:0 4px 20px rgba(0,0,0,.07); overflow:hidden;
}
.summary-header{
    background:#4A2A1F; color:#e8c97a;
    padding:18px 24px; font-size:16px; font-weight:700;
}
.summary-body{ padding:22px 24px; }
.summary-row{
    display:flex; justify-content:space-between; align-items:center;
    padding:9px 0; border-bottom:1px solid #f0e6d6;
    font-size:14px; color:#7a6a55;
}
.summary-row:last-of-type{ border-bottom:none; }
.summary-row.total-row{
    font-size:18px; font-weight:800; color:#4A2A1F;
    margin-top:6px; border-top:2px solid #e8c97a;
    padding-top:14px; border-bottom:none;
}
.summary-row.total-row span:last-child{ color:#d79a3e; }
.checkout-btn{
    display:block; width:100%; margin-top:20px; padding:14px;
    background:#d79a3e; color:#fff; border:none; border-radius:10px;
    font-size:16px; font-weight:700; cursor:pointer; transition:background .2s;
    text-align:center; text-decoration:none;
}
.checkout-btn:hover{ background:#c08830; }
.continue-link{ display:block; text-align:center; margin-top:14px; color:#9a8a77; font-size:13px; }
.continue-link a{ color:#d79a3e; font-weight:600; }

/* Flash messages */
.flash-msg{
    margin:20px 30px 0; padding:12px 18px; border-radius:10px;
    font-size:14px; font-weight:600;
}
.flash-ok{ background:#d1f7e0; border-left:4px solid #1a7a3a; color:#1a7a3a; }
.flash-err{ background:#ffe0e0; border-left:4px solid #c0392b; color:#c0392b; }
</style>

<div class="page-hero">
    <h1>My Cart</h1>
    <p>Review your selected products before checkout</p>
</div>

<div class="cart-section">
    <!-- CART ITEMS -->
    <div class="cart-left">
        <div class="cart-box">
            <div class="cart-box-header">
                Cart Items
                <span style="font-size:14px;background:rgba(232,201,122,.2);padding:3px 12px;border-radius:20px;"><?php echo $cart_count; ?> item<?php echo $cart_count!=1?'s':''; ?></span>
            </div>

            <?php if($cart_count === 0): ?>
            <div class="cart-empty">
                <p>Your cart is empty</p>
                <a href="product.php">Browse Products</a>
            </div>
            <?php else: ?>
            <?php foreach($cart_items as $item): ?>
            <div class="cart-item" id="row-<?php echo $item['product_id']; ?>">
                <img src="imagess/<?php echo htmlspecialchars(isset($item['image']) && $item['image'] ? $item['image'] : $item['product_name']); ?>"
                     onerror="this.src='imagess/logo.jpg.jpg'"
                     alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                <div class="item-info">
                    <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                    <div class="unit-price">&#8377;<?php echo $item['price']; ?> per kg</div>
                    <div class="item-line-total" id="lt-<?php echo $item['product_id']; ?>">
                        &#8377;<?php echo $item['price'] * $item['quantity']; ?>
                    </div>
                </div>
                <div class="qty-ctrl">
                    <button onclick="changeQty(<?php echo $item['product_id']; ?>, <?php echo $item['price']; ?>, -1)">&#8722;</button>
                    <span id="qty-<?php echo $item['product_id']; ?>"><?php echo $item['quantity']; ?></span>
                    <button onclick="changeQty(<?php echo $item['product_id']; ?>, <?php echo $item['price']; ?>, 1)">&#43;</button>
                </div>
                <button class="remove-btn" onclick="removeItem(<?php echo $item['product_id']; ?>)" title="Remove">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                </button>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- ORDER SUMMARY -->
    <div class="cart-right">
        <div class="summary-box">
            <div class="summary-header">Order Summary</div>
            <div class="summary-body">
                <div class="summary-row"><span>Subtotal</span><span>&#8377;<span id="subtotalVal"><?php echo $cart_total; ?></span></span></div>
                <div class="summary-row"><span>Delivery</span><span style="color:#1a7a3a;font-weight:600;">Free</span></div>
                <div class="summary-row total-row"><span>Total</span><span>&#8377;<span id="totalVal"><?php echo $cart_total; ?></span></span></div>
                <a href="Adderes.php" class="checkout-btn" id="checkoutBtn" <?php echo $cart_count===0?'style="opacity:.5;pointer-events:none;"':''; ?>>
                    Proceed to Checkout
                </a>
                <div class="continue-link">or <a href="product.php">Continue Shopping</a></div>
            </div>
        </div>
    </div>
</div>

<script>
/* IE/WAMP 2.4 compatible - no fetch(), no forEach, no classList */
function ajaxPost(url, data){
    var xhr = new XMLHttpRequest();
    xhr.open('POST', url, true);
    xhr.send(data);
}

function changeQty(pid, price, delta){
    var qtyEl = document.getElementById('qty-'+pid);
    var cur = parseInt(qtyEl.innerHTML);
    var newQty = cur + delta;
    if(newQty < 1) newQty = 1;
    qtyEl.innerHTML = newQty;
    document.getElementById('lt-'+pid).innerHTML = '&#8377;' + (price * newQty);
    recalcTotal();
    var fd = new FormData();
    fd.append('action','update_qty');
    fd.append('product_id', pid);
    fd.append('qty', newQty);
    ajaxPost('cart_actions.php', fd);
}

function removeItem(pid){
    var row = document.getElementById('row-'+pid);
    if(row && row.parentNode) row.parentNode.removeChild(row);
    recalcTotal();
    if(document.querySelectorAll('.cart-item').length === 0){
        location.reload();
    }
    var fd = new FormData();
    fd.append('action','remove');
    fd.append('product_id', pid);
    ajaxPost('cart_actions.php', fd);
}

function recalcTotal(){
    var total = 0;
    var rows = document.querySelectorAll('.cart-item');
    for(var i=0; i<rows.length; i++){
        var pid = rows[i].id.replace('row-','');
        var ltEl = document.getElementById('lt-'+pid);
        if(ltEl){
            var txt = ltEl.innerHTML.replace(/[^0-9]/g,'');
            var lt = parseInt(txt);
            if(!isNaN(lt)) total += lt;
        }
    }
    document.getElementById('subtotalVal').innerHTML = total;
    document.getElementById('totalVal').innerHTML = total;
}
</script>

<?php include "footer.php"; ?>
