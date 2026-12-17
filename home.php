<?php
$pageTitle = "Home";
include "header.php";
?>

<style>
/* HERO */
.hero{
    background:linear-gradient(135deg,#fff7e6 60%,#f3e0b8 100%);
    padding:70px 30px;
}
.hero-inner{
    max-width:1200px;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:40px;
}
.hero-left{ flex:1; }
.hero-badge{
    display:inline-block;
    background:#d79a3e;
    color:#fff;
    font-size:13px;
    font-weight:600;
    padding:6px 16px;
    border-radius:20px;
    margin-bottom:18px;
    letter-spacing:.5px;
    text-transform:uppercase;
}
.hero-left h1{
    font-size:46px;
    color:#4A2A1F;
    line-height:1.18;
    font-weight:800;
    margin-bottom:18px;
}
.hero-left h1 span{ color:#d79a3e; }
.hero-left p{
    color:#7a6a55;
    font-size:17px;
    line-height:1.7;
    max-width:520px;
    margin-bottom:30px;
}
.hero-btns{ display:flex; gap:15px; flex-wrap:wrap; }
.btn-primary{
    background:#d79a3e;
    color:#fff;
    padding:14px 28px;
    border-radius:10px;
    font-size:16px;
    font-weight:600;
    transition:background .2s, transform .15s;
    display:inline-block;
}
.btn-primary:hover{ background:#c08830; transform:translateY(-2px); }
.btn-secondary{
    background:#fff;
    color:#4A2A1F;
    padding:14px 28px;
    border-radius:10px;
    font-size:16px;
    font-weight:600;
    border:2px solid #d79a3e;
    transition:all .2s;
    display:inline-block;
}
.btn-secondary:hover{ background:#d79a3e; color:#fff; }
.hero-right{ flex:1; text-align:right; }
.hero-right img{
    width:100%;
    max-width:540px;
    border-radius:24px;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
}

/* STATS */
.stats-bar{
    background:#4A2A1F;
    color:#fff;
}
.stats-inner{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:0;
}
.stat-item{
    padding:30px 20px;
    text-align:center;
    border-right:1px solid rgba(255,255,255,.1);
}
.stat-item:last-child{ border-right:none; }
.stat-item h3{
    font-size:36px;
    font-weight:800;
    color:#e8c97a;
    margin-bottom:5px;
}
.stat-item p{ font-size:14px; color:#c49a6c; }

/* CATEGORIES */
.section{ max-width:1200px; margin:0 auto; padding:60px 30px; }
.section-title{ text-align:center; margin-bottom:40px; }
.section-title h2{ font-size:34px; color:#4A2A1F; margin-bottom:10px; }
.section-title p{ color:#9a8a77; font-size:16px; }
.title-line{
    width:60px; height:3px; background:#d79a3e;
    margin:12px auto 0; border-radius:2px;
}
.cat-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}
.cat-card{
    background:#fff;
    border-radius:16px;
    padding:30px 20px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,.06);
    transition:transform .2s, box-shadow .2s;
    text-decoration:none;
    color:#4A2A1F;
}
.cat-card:hover{
    transform:translateY(-6px);
    box-shadow:0 12px 30px rgba(0,0,0,.12);
}
.cat-icon{
    width:64px; height:64px;
    background:#fff7e6;
    border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    margin:0 auto 15px;
    border:2px solid #e8c97a;
}
.cat-icon svg{ width:30px; height:30px; stroke:#d79a3e; }
.cat-card h3{ font-size:16px; font-weight:700; margin-bottom:5px; }
.cat-card p{ font-size:13px; color:#9a8a77; }

/* FEATURES */
.features-bg{ background:#fff7e6; }
.feat-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}
.feat-card{
    background:#fff;
    border-radius:16px;
    padding:30px 25px;
    box-shadow:0 4px 15px rgba(0,0,0,.05);
    border-left:4px solid #d79a3e;
}
.feat-card h3{ font-size:18px; color:#4A2A1F; margin-bottom:10px; margin-top:15px; }
.feat-card p{ color:#9a8a77; line-height:1.7; font-size:14px; }
.feat-num{
    font-size:36px;
    font-weight:800;
    color:#e8c97a;
    line-height:1;
}

/* CTA */
.cta-section{
    background:linear-gradient(135deg,#4A2A1F,#6b4b2a);
    padding:70px 30px;
    text-align:center;
    color:#fff;
}
.cta-section h2{ font-size:36px; margin-bottom:15px; }
.cta-section p{ color:#e8c97a; font-size:17px; margin-bottom:30px; }
.cta-section .btn-primary{ background:#d79a3e; }
</style>

<!-- HERO -->
<section class="hero">
<div class="hero-inner">
    <div class="hero-left">
        <div class="hero-badge">Pure &amp; Natural</div>
        <h1>Flour From the <span>Heart</span> of <span>Gujarat</span></h1>
        <p>
            At Shree Ram Flour Mill, we grind the finest grains with tradition and purity.
            No chemicals, no preservatives — just honest flour for healthy families.
        </p>
        <div class="hero-btns">
            <a href="product.php" class="btn-primary">Shop Products</a>
            <a href="about.php"   class="btn-secondary">Our Story</a>
        </div>
    </div>
    <div class="hero-right">
        <img src="imagess/home.jpeg.jpeg" alt="Shree Ram Flour Mill">
    </div>
</div>
</section>

<!-- STATS -->
<div class="stats-bar">
<div class="stats-inner">
    <div class="stat-item"><h3>33+</h3><p>Years of Trust</p></div>
    <div class="stat-item"><h3>20+</h3><p>Product Varieties</p></div>
    <div class="stat-item"><h3>11000+</h3><p>Happy Families</p></div>
    <div class="stat-item"><h3>100%</h3><p>Natural &amp; Pure</p></div>
</div>
</div>

<!-- CATEGORIES -->
<div class="section">
<div class="section-title">
    <h2>Shop by Category</h2>
    <p>Discover our wide range of freshly milled flours</p>
    <div class="title-line"></div>
</div>
<div class="cat-grid">
    <a href="product.php?cat=wheat" class="cat-card">
        <div class="cat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/><path d="M8 12h8M12 8v8"/></svg>
        </div>
        <h3>Wheat Flour</h3>
        <p>Regular, Sharbati, Bhakhri &amp; more</p>
    </a>
    <a href="product.php?cat=millet" class="cat-card">
        <div class="cat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><ellipse cx="12" cy="12" rx="10" ry="5"/><path d="M2 12v5c0 2.76 4.48 5 10 5s10-2.24 10-5v-5"/></svg>
        </div>
        <h3>Millet Flour</h3>
        <p>Bajra, Ragi, Jowar, Jav</p>
    </a>
    <a href="product.php?cat=pulse" class="cat-card">
        <div class="cat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 12h8M12 8v8"/></svg>
        </div>
        <h3>Pulse Flour</h3>
        <p>Chana Dal, Mathiya, Chorafali</p>
    </a>
    <a href="product.php?cat=special" class="cat-card">
        <div class="cat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        </div>
        <h3>Special Mixes</h3>
        <p>Thepla, Handvo, Idli, Multigrain</p>
    </a>
</div>
</div>

<!-- WHY US -->
<div class="features-bg">
<div class="section">
<div class="section-title">
    <h2>Why Choose Us</h2>
    <p>The promise we make to every family</p>
    <div class="title-line"></div>
</div>
<div class="feat-grid">
    <div class="feat-card">
        <div class="feat-num">01</div>
        <h3>Direct from Farmers</h3>
        <p>We source our grains directly from trusted farmers ensuring freshness and fair pricing at every step.</p>
    </div>
    <div class="feat-card">
        <div class="feat-num">02</div>
        <h3>Zero Chemicals</h3>
        <p>No preservatives, no artificial colour. Every bag of flour we sell is 100% natural and safe for your family.</p>
    </div>
    <div class="feat-card">
        <div class="feat-num">03</div>
        <h3>Hygienic Milling</h3>
        <p>Our mill maintains the highest cleanliness standards combining traditional methods with modern hygiene.</p>
    </div>
    <div class="feat-card">
        <div class="feat-num">04</div>
        <h3>Wide Variety</h3>
        <p>From everyday wheat flour to specialty mixes for Thepla and Handvo — over 20 products to choose from.</p>
    </div>
    <div class="feat-card">
        <div class="feat-num">05</div>
        <h3>Trusted Since 1991</h3>
        <p>More than three decades of serving Anand and surrounding areas with the same love and dedication.</p>
    </div>
    <div class="feat-card">
        <div class="feat-num">06</div>
        <h3>Easy Online Order</h3>
        <p>Browse our full range online, add to cart and get your flour delivered — simple and convenient.</p>
    </div>
</div>
</div>
</div>

<!-- CTA -->
<div class="cta-section">
    <h2>Ready to Order Fresh Flour?</h2>
    <p>Browse our complete range of freshly milled products</p>
    <a href="product.php" class="btn-primary">View All Products</a>
</div>

<?php include "footer.php"; ?>
