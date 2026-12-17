<?php
$pageTitle = "Products";
include "header.php";
include "config.php";

$products = mysqli_query($conn,"SELECT * FROM products ORDER BY category, name");
?>

<style>
.page-hero{
    background:linear-gradient(135deg,#4A2A1F,#6b4b2a);
    color:#fff;
    padding:50px 30px;
    text-align:center;
}
.page-hero h1{ font-size:38px; margin-bottom:10px; }
.page-hero p{ color:#e8c97a; font-size:16px; }

.products-section{
    max-width:1200px;
    margin:0 auto;
    padding:40px 30px 60px;
}

/* FILTER BAR */
.filter-bar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:15px;
    margin-bottom:30px;
    background:#fff;
    padding:16px 20px;
    border-radius:14px;
    box-shadow:0 2px 12px rgba(0,0,0,.07);
}
.filter-cats{ display:flex; gap:10px; flex-wrap:wrap; }
.cat-btn{
    background:#f3e6d1;
    border:none;
    color:#4A2A1F;
    padding:8px 18px;
    border-radius:20px;
    cursor:pointer;
    font-size:14px;
    font-weight:600;
    transition:all .2s;
}
.cat-btn:hover, .cat-btn.active{
    background:#d79a3e;
    color:#fff;
}
.search-box{
    display:flex;
    align-items:center;
    background:#f3e6d1;
    border-radius:10px;
    overflow:hidden;
    border:1px solid #e8c97a;
}
.search-box input{
    border:none;
    background:transparent;
    padding:9px 14px;
    font-size:14px;
    outline:none;
    width:220px;
    color:#4A2A1F;
}
.search-box button{
    background:#d79a3e;
    border:none;
    padding:9px 14px;
    cursor:pointer;
    color:#fff;
}

/* PRODUCT GRID */
.prod-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
    gap:22px;
}
.prod-card{
    background:#fff;
    border-radius:16px;
    box-shadow:0 4px 15px rgba(0,0,0,.07);
    overflow:hidden;
    transition:transform .2s, box-shadow .2s;
    display:flex;
    flex-direction:column;
}
.prod-card:hover{
    transform:translateY(-5px);
    box-shadow:0 12px 30px rgba(0,0,0,.13);
}
.prod-img{
    position:relative;
    overflow:hidden;
    height:175px;
}
.prod-img img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:transform .3s;
}
.prod-card:hover .prod-img img{ transform:scale(1.06); }
.prod-badge{
    position:absolute;
    top:10px;
    left:10px;
    background:#d79a3e;
    color:#fff;
    font-size:11px;
    font-weight:700;
    padding:3px 10px;
    border-radius:20px;
    text-transform:uppercase;
    letter-spacing:.5px;
}
.prod-body{
    padding:16px;
    flex:1;
    display:flex;
    flex-direction:column;
}
.prod-body h3{ font-size:15px; color:#4A2A1F; margin-bottom:6px; font-weight:700; }
.prod-price{
    font-size:20px;
    font-weight:800;
    color:#d79a3e;
    margin-bottom:12px;
}
.prod-price span{ font-size:13px; color:#9a8a77; font-weight:400; }
.prod-actions{
    display:flex;
    gap:8px;
    margin-top:auto;
}
.btn-cart{
    flex:1;
    background:#fff7e6;
    border:2px solid #d79a3e;
    color:#d79a3e;
    padding:9px 8px;
    border-radius:8px;
    cursor:pointer;
    font-size:13px;
    font-weight:700;
    transition:all .2s;
}
.btn-cart:hover{ background:#d79a3e; color:#fff; }
.btn-buy{
    flex:1;
    background:#d79a3e;
    border:2px solid #d79a3e;
    color:#fff;
    padding:9px 8px;
    border-radius:8px;
    cursor:pointer;
    font-size:13px;
    font-weight:700;
    transition:all .2s;
}
.btn-buy:hover{ background:#c08830; border-color:#c08830; }

/* Toast */
.toast{
    position:fixed;
    bottom:25px;
    right:25px;
    background:#4A2A1F;
    color:#fff;
    padding:13px 16px;
    border-radius:12px;
    box-shadow:0 8px 28px rgba(0,0,0,.28);
    font-size:14px;
    font-weight:600;
    display:none;
    z-index:9999;
    border-left:4px solid #d79a3e;
    min-width:270px;
    align-items:center;
    gap:12px;
}
.toast.show{ display:flex; animation:slideIn .3s ease; }
@keyframes slideIn{ from{opacity:0;transform:translateX(30px)} to{opacity:1;transform:translateX(0)} }
.toast-icon{ flex-shrink:0; }
.toast-body{ flex:1; }
.toast-title{ font-size:13px; font-weight:700; margin-bottom:2px; }
.toast-sub{ font-size:12px; color:#c49a6c; font-weight:400; }
.toast-cart-btn{
    display:inline-block;
    background:#d79a3e;
    color:#fff !important;
    padding:7px 13px;
    border-radius:8px;
    font-size:12px;
    font-weight:700;
    text-decoration:none;
    white-space:nowrap;
    flex-shrink:0;
}
.toast-cart-btn:hover{ background:#c08830; }

.empty-msg{ text-align:center; padding:60px 20px; color:#9a8a77; font-size:18px; }
</style>

<!-- PAGE HERO -->
<div class="page-hero">
    <h1>Our Products</h1>
    <p>Freshly milled, 100% natural flour for every kitchen</p>
</div>

<div class="products-section">

<!-- FILTER BAR -->
<div class="filter-bar">
    <div class="filter-cats">
        <button class="cat-btn active" onclick="filterCat('all',this)">All</button>
        <button class="cat-btn" onclick="filterCat('wheat',this)">Wheat</button>
        <button class="cat-btn" onclick="filterCat('millet',this)">Millet</button>
        <button class="cat-btn" onclick="filterCat('pulse',this)">Pulse</button>
        <button class="cat-btn" onclick="filterCat('special',this)">Special</button>
    </div>
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Search products..." oninput="searchProd()">
        <button>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </button>
    </div>
</div>

<!-- PRODUCT GRID -->
<div class="prod-grid" id="prodGrid">
<?php while($row = mysqli_fetch_assoc($products)): ?>
<div class="prod-card"
     data-name="<?php echo strtolower($row['name']); ?>"
     data-cat="<?php echo $row['category']; ?>">
    <div class="prod-img">
        <img src="imagess/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" onerror="this.src='imagess/logo.jpg.jpg'">
        <span class="prod-badge"><?php echo htmlspecialchars($row['category']); ?></span>
    </div>
    <div class="prod-body">
        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        <div class="prod-price">&#8377;<?php echo $row['price']; ?> <span>/ kg</span></div>
        <div class="prod-actions">
            <button class="btn-cart" onclick="addToCart(<?php echo $row['id']; ?>,'<?php echo addslashes($row['name']); ?>',<?php echo $row['price']; ?>,'<?php echo addslashes($row['image']); ?>')">
                + Cart
            </button>
            <button class="btn-buy" onclick="buyNow(<?php echo $row['id']; ?>,'<?php echo addslashes($row['name']); ?>',<?php echo $row['price']; ?>,'<?php echo addslashes($row['image']); ?>')">
                Buy Now
            </button>
        </div>
    </div>
</div>
<?php endwhile; ?>
</div>

<div class="empty-msg" id="emptyMsg" style="display:none">No products found.</div>
</div>

<div class="toast" id="toast">
    <div class="toast-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d79a3e" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
    </div>
    <div class="toast-body">
        <div class="toast-title" id="toastTitle">Added to cart!</div>
        <div class="toast-sub" id="toastSub"></div>
    </div>
    <a href="cart.php" class="toast-cart-btn">View Cart</a>
</div>

<script>
/* WAMP 2.4 / IE compatible - no fetch(), no forEach, no classList, no dataset, no .includes() */
var isLogin = <?php echo $isLogin ? 'true' : 'false'; ?>;

function ajaxPost(url, data, cb){
    var xhr = new XMLHttpRequest();
    xhr.open('POST', url, true);
    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && cb){
            try{ cb(JSON.parse(xhr.responseText)); }catch(e){ cb(null); }
        }
    };
    xhr.send(data);
}

function addToCart(id, name, price, image){
    if(!isLogin){ window.location.href = 'login.php'; return; }
    var fd = new FormData();
    fd.append('action','add');
    fd.append('product_id', id);
    fd.append('name', name);
    fd.append('price', price);
    fd.append('qty', 1);
    ajaxPost('cart_actions.php', fd, function(data){
        if(data && data.status === 'ok'){
            showToast(name);
            if(data.cart_count !== undefined){
                var p = document.querySelector('.nav-cart-pill');
                if(p) p.innerHTML = data.cart_count;
                var sv = document.querySelector('.ddp-stat-val');
                if(sv) sv.innerHTML = data.cart_count;
            }
        } else {
            showToast('Could not add to cart');
        }
    });
}

function buyNow(id, name, price, image){
    if(!isLogin){ window.location.href = 'login.php'; return; }
    var fd = new FormData();
    fd.append('action','add');
    fd.append('product_id', id);
    fd.append('name', name);
    fd.append('price', price);
    fd.append('qty', 1);
    ajaxPost('cart_actions.php', fd, function(){
        window.location.href = 'cart.php';
    });
}

function showToast(name){
    document.getElementById('toastTitle').innerHTML = '\u2714 Added to Cart!';
    document.getElementById('toastSub').innerHTML = name;
    var t = document.getElementById('toast');
    t.className = t.className.replace(/\bshow\b/,'').replace(/^\s+|\s+$/g,'');
    void t.offsetWidth;
    t.className += ' show';
    setTimeout(function(){
        t.className = t.className.replace(/\bshow\b/,'').replace(/^\s+|\s+$/g,'');
    }, 3500);
}

function filterCat(cat, btn){
    /* Remove active from all cat buttons */
    var btns = document.querySelectorAll('.cat-btn');
    for(var i=0;i<btns.length;i++){
        btns[i].className = btns[i].className.replace(/\bactive\b/,'').replace(/^\s+|\s+$/g,'');
    }
    btn.className += ' active';
    /* Show/hide cards using getAttribute instead of dataset */
    var cards = document.querySelectorAll('.prod-card');
    var visible = 0;
    for(var j=0;j<cards.length;j++){
        var cardCat = cards[j].getAttribute('data-cat');
        var show = (cat === 'all' || cardCat === cat);
        cards[j].style.display = show ? 'flex' : 'none';
        if(show) visible++;
    }
    document.getElementById('emptyMsg').style.display = visible ? 'none' : 'block';
}

function searchProd(){
    var v = document.getElementById('searchInput').value.toLowerCase();
    var visible = 0;
    var cards = document.querySelectorAll('.prod-card');
    for(var i=0;i<cards.length;i++){
        /* Use getAttribute instead of dataset, indexOf instead of includes() */
        var cardName = cards[i].getAttribute('data-name');
        var show = (cardName && cardName.indexOf(v) !== -1);
        cards[i].style.display = show ? 'flex' : 'none';
        if(show) visible++;
    }
    document.getElementById('emptyMsg').style.display = visible ? 'none' : 'block';
}

/* Auto-apply category from URL ?cat=wheat etc. on page load */
(function(){
    var qs = window.location.search.substring(1);
    var pairs = qs.split('&');
    for(var i=0;i<pairs.length;i++){
        var kv = pairs[i].split('=');
        if(kv[0]==='cat' && kv[1]){
            var cat = decodeURIComponent(kv[1]);
            var btns = document.querySelectorAll('.cat-btn');
            for(var j=0;j<btns.length;j++){
                var fn = btns[j].getAttribute('onclick');
                if(fn && fn.indexOf("'"+cat+"'") !== -1){
                    filterCat(cat, btns[j]);
                    break;
                }
            }
            break;
        }
    }
})();
</script>

<?php include "footer.php"; ?>
