<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
$isLogin  = isset($_SESSION['user_id']);
$isAdmin  = isset($_SESSION['admin_id']);
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
$curPage  = basename($_SERVER['PHP_SELF']);

/* Live cart count from DB for logged-in users */
$cartCount = 0;
if($isLogin){
    if(!isset($conn)){
        include_once "config.php";
    }
    $uid = intval($_SESSION['user_id']);
    $cartCount = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(quantity),0) AS n FROM cart WHERE user_id=$uid"))['n'];
}

/* Live order count for dropdown */
$orderCount = 0;
if($isLogin){
    $orderCount = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM orders WHERE user_id=$uid"))['n'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? $pageTitle.' | Shree Ram Flour Mill' : 'Shree Ram Flour Mill'; ?></title>

<style>
/* ===== GLOBAL RESET & BASE ===== */
*{ box-sizing:border-box; margin:0; padding:0; }
body{
    font-family:'Segoe UI', Arial, sans-serif;
    background:#F8EEDC;
    color:#4A2A1F;
    min-height:100vh;
    display:flex;
    flex-direction:column;
}
a{ text-decoration:none; }
img{ max-width:100%; }

/* ===== TOP BAR ===== */
.top-bar{
    background:#4A2A1F;
    color:#e8c97a;
    text-align:center;
    padding:7px 20px;
    font-size:13px;
    letter-spacing:.5px;
}

/* ===== HEADER / NAVBAR ===== */
.site-header{
    background:#fff7e6;
    border-bottom:2px solid #e8c97a;
    position:sticky;
    top:0;
    z-index:1000;
    box-shadow:0 2px 12px rgba(0,0,0,.1);
}
.nav-inner{
    max-width:1200px;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:14px 30px;
}
.nav-brand{
    display:flex;
    align-items:center;
    gap:12px;
}
.nav-brand img{
    width:52px;
    height:52px;
    border-radius:50%;
    border:2px solid #d79a3e;
    object-fit:cover;
}
.nav-brand-text h2{
    font-size:17px;
    color:#4A2A1F;
    font-weight:700;
    line-height:1.2;
}
.nav-brand-text span{
    font-size:12px;
    color:#9a7a55;
}
.nav-links{
    display:flex;
    align-items:center;
    gap:5px;
    list-style:none;
}
.nav-links > li > a{
    display:block;
    padding:8px 14px;
    color:#4A2A1F;
    font-weight:500;
    font-size:15px;
    border-radius:8px;
    transition:background .2s, color .2s;
}
.nav-links > li > a:hover{ background:#f3e6d1; color:#C88A2C; }
.nav-links > li > a.active{ background:#d79a3e; color:#fff; }

/* ===== USER DROPDOWN ===== */
.nav-user{ position:relative; }
.nav-user-btn{
    display:flex;
    align-items:center;
    gap:9px;
    background:#fff;
    border:1.5px solid #e8c97a;
    border-radius:30px;
    padding:7px 14px 7px 8px;
    cursor:pointer;
    transition:border .2s, box-shadow .2s;
    position:relative;
    z-index:2;
}
.nav-user-btn:hover, .nav-user.open .nav-user-btn{
    border-color:#d79a3e;
    box-shadow:0 0 0 3px rgba(215,154,62,.15);
}
.nav-user-avatar{
    width:32px; height:32px;
    border-radius:50%;
    background:linear-gradient(135deg,#d79a3e,#6b4b2a);
    color:#fff;
    font-size:14px;
    font-weight:700;
    display:flex; align-items:center; justify-content:center;
    flex-shrink:0;
}
.nav-user-name{
    font-size:14px;
    font-weight:600;
    color:#4A2A1F;
    max-width:120px;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}
.nav-user-arrow{
    font-size:9px;
    color:#9a7a55;
    transition:transform .2s;
    margin-left:2px;
}
.nav-user.open .nav-user-arrow{ transform:rotate(180deg); }

/* Cart pill inside button */
.nav-cart-pill{
    background:#d79a3e;
    color:#fff;
    font-size:11px;
    font-weight:700;
    padding:2px 8px;
    border-radius:20px;
    min-width:20px;
    text-align:center;
}

/* DROPDOWN PANEL */
.nav-dropdown-panel{
    display:none;
    position:absolute;
    right:0;
    top:calc(100% + 10px);
    width:240px;
    background:#fff;
    border-radius:14px;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
    border:1px solid #f0e0c8;
    overflow:hidden;
    z-index:999;
    animation:dropIn .18s ease;
}
@keyframes dropIn{
    from{ opacity:0; transform:translateY(-8px); }
    to{   opacity:1; transform:translateY(0); }
}
.nav-user.open .nav-dropdown-panel{ display:block; }

/* Dropdown header (profile summary) */
.ddp-profile{
    background:linear-gradient(135deg,#4A2A1F,#6b4b2a);
    padding:16px 18px;
    display:flex;
    align-items:center;
    gap:12px;
}
.ddp-avatar{
    width:40px; height:40px;
    border-radius:50%;
    background:rgba(232,201,122,.25);
    border:2px solid #e8c97a;
    color:#e8c97a;
    font-size:17px;
    font-weight:700;
    display:flex; align-items:center; justify-content:center;
    flex-shrink:0;
}
.ddp-profile-info h4{ font-size:14px; color:#fff; font-weight:700; margin-bottom:2px; }
.ddp-profile-info span{ font-size:12px; color:#c49a6c; }

/* Dropdown stats row */
.ddp-stats{
    display:flex;
    border-bottom:1px solid #f0e6d6;
}
.ddp-stat{
    flex:1;
    text-align:center;
    padding:12px 8px;
    border-right:1px solid #f0e6d6;
}
.ddp-stat:last-child{ border-right:none; }
.ddp-stat-val{ font-size:18px; font-weight:800; color:#d79a3e; line-height:1; }
.ddp-stat-label{ font-size:11px; color:#9a7a55; margin-top:3px; }

/* Dropdown links */
.ddp-links{ padding:6px 0; }
.ddp-link{
    display:flex;
    align-items:center;
    gap:12px;
    padding:11px 18px;
    color:#4A2A1F;
    font-size:14px;
    font-weight:500;
    transition:background .12s;
    border-bottom:1px solid #f9f0e3;
}
.ddp-link:last-child{ border-bottom:none; }
.ddp-link:hover{ background:#fdf3e3; color:#C88A2C; }
.ddp-link svg{ stroke:currentColor; flex-shrink:0; }
.ddp-link-badge{
    margin-left:auto;
    background:#d79a3e;
    color:#fff;
    font-size:10px;
    font-weight:700;
    padding:2px 7px;
    border-radius:10px;
}
.ddp-link.logout-lnk{ color:#c0392b; margin-top:2px; border-top:1px solid #f0e6d6; }
.ddp-link.logout-lnk:hover{ background:#fff0f0; }
</style>
</head>
<body>

<div class="top-bar">
    Quality Flour Since 1991 &nbsp;&bull;&nbsp; Shree Ram Flour Mill, Nana Bazar, V.V. Nagar, Anand &nbsp;&bull;&nbsp; +91 9824337400
</div>

<header class="site-header">
<div class="nav-inner">
    <a href="home.php" class="nav-brand">
        <img src="imagess/logo.jpg.jpg" alt="Logo">
        <div class="nav-brand-text">
            <h2>Shree Ram Flour Mill</h2>
            <span>Grinding Purity Since 1991</span>
        </div>
    </a>

    <ul class="nav-links">
        <li><a href="home.php"    class="<?php echo $curPage=='home.php'   ?'active':''; ?>">Home</a></li>
        <li><a href="product.php" class="<?php echo $curPage=='product.php'?'active':''; ?>">Products</a></li>
        <li><a href="about.php"   class="<?php echo $curPage=='about.php'  ?'active':''; ?>">About</a></li>
        <li><a href="contact.php" class="<?php echo $curPage=='contact.php'?'active':''; ?>">Contact</a></li>

        <?php if($isLogin): ?>
        <!-- LOGGED-IN USER DROPDOWN -->
        <li class="nav-user" id="navUserDrop">
            <div class="nav-user-btn" onclick="toggleDrop()">
                <div class="nav-user-avatar"><?php echo strtoupper(substr($userName,0,1)); ?></div>
                <span class="nav-user-name"><?php echo htmlspecialchars($userName); ?></span>
                <?php if($cartCount > 0): ?>
                <span class="nav-cart-pill"><?php echo $cartCount; ?></span>
                <?php endif; ?>
                <span class="nav-user-arrow">&#9660;</span>
            </div>

            <div class="nav-dropdown-panel" id="dropPanel">
                <!-- Profile header -->
                <div class="ddp-profile">
                    <div class="ddp-avatar"><?php echo strtoupper(substr($userName,0,1)); ?></div>
                    <div class="ddp-profile-info">
                        <h4><?php echo htmlspecialchars($userName); ?></h4>
                        <span>Customer Account</span>
                    </div>
                </div>
                <!-- Stats -->
                <div class="ddp-stats">
                    <div class="ddp-stat">
                        <div class="ddp-stat-val"><?php echo $cartCount; ?></div>
                        <div class="ddp-stat-label">In Cart</div>
                    </div>
                    <div class="ddp-stat">
                        <div class="ddp-stat-val"><?php echo $orderCount; ?></div>
                        <div class="ddp-stat-label">Orders</div>
                    </div>
                </div>
                <!-- Links -->
                <div class="ddp-links">
                    <a href="my_orders.php" class="ddp-link">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        My Orders
                        <?php if($orderCount > 0): ?>
                        <span class="ddp-link-badge"><?php echo $orderCount; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="cart.php" class="ddp-link">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        My Cart
                        <?php if($cartCount > 0): ?>
                        <span class="ddp-link-badge"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="product.php" class="ddp-link">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 3H8l-2 4h12l-2-4z"/></svg>
                        Browse Products
                    </a>
                    <a href="logout.php" class="ddp-link logout-lnk">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Logout
                    </a>
                </div>
            </div>
        </li>

        <?php else: ?>
        <li><a href="login.php" style="background:#d79a3e;color:#fff;padding:9px 18px;border-radius:8px;font-weight:600;">Login</a></li>
        <?php endif; ?>
    </ul>
</div>
</header>

<script>
/* IE-compatible class helpers */
function _hc(el,c){ return (' '+el.className+' ').indexOf(' '+c+' ')!==-1; }
function _ac(el,c){ if(!_hc(el,c)) el.className+=' '+c; }
function _rc(el,c){ el.className=(' '+el.className+' ').replace(' '+c+' ',' ').replace(/^\s+|\s+$/g,''); }
function _tc(el,c){ if(_hc(el,c)) _rc(el,c); else _ac(el,c); }

function toggleDrop(){
    var el = document.getElementById('navUserDrop');
    if(el) _tc(el,'open');
}
/* Close on outside click - IE compatible */
document.onclick = function(e){
    var tgt = e.target || e.srcElement;
    var el = document.getElementById('navUserDrop');
    if(!el) return;
    var node=tgt, inside=false;
    while(node){ if(node===el){inside=true;break;} node=node.parentNode; }
    if(!inside) _rc(el,'open');
};
</script>
