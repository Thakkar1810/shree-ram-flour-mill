<?php
$pageTitle = "About Us";
include "header.php";
?>
<style>
/* HERO */
.page-hero{
    background:linear-gradient(135deg,#4A2A1F,#6b4b2a);
    color:#fff; padding:70px 30px; text-align:center;
}
.page-hero h1{ font-size:42px; margin-bottom:12px; }
.page-hero h1 span{ color:#e8c97a; }
.page-hero p{ color:#c49a6c; font-size:17px; max-width:600px; margin:0 auto; }

/* SECTION */
.section{ max-width:1100px; margin:0 auto; padding:60px 30px; }
.section-title{ text-align:center; margin-bottom:45px; }
.section-title h2{ font-size:32px; color:#4A2A1F; margin-bottom:8px; }
.section-title p{ color:#9a8a77; font-size:15px; }
.title-line{ width:60px; height:3px; background:#d79a3e; margin:10px auto 0; border-radius:2px; }

/* STORY */
.story-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:50px;
    align-items:center;
}
.story-text h2{ font-size:28px; color:#4A2A1F; margin-bottom:16px; }
.story-text p{ color:#7a6a55; line-height:1.8; font-size:15px; margin-bottom:14px; }
.story-img img{
    width:100%; border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
}

/* JOURNEY STEPS */
.journey-bg{ background:#fff7e6; }
.steps-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:22px;
}
.step-card{
    background:#fff;
    border-radius:16px;
    padding:28px 20px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,.06);
    transition:transform .2s;
    position:relative;
}
.step-card:hover{ transform:translateY(-5px); }
.step-card::before{
    content:attr(data-num);
    position:absolute;
    top:-18px;
    left:50%;
    transform:translateX(-50%);
    width:36px; height:36px;
    background:#d79a3e;
    color:#fff;
    border-radius:50%;
    font-size:16px;
    font-weight:800;
    display:flex;
    align-items:center;
    justify-content:center;
    border:3px solid #fff7e6;
}
.step-icon{
    width:60px; height:60px;
    background:#fff7e6;
    border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    margin:10px auto 15px;
    border:2px solid #e8c97a;
}
.step-icon svg{ stroke:#d79a3e; }
.step-card h3{ font-size:16px; color:#4A2A1F; margin-bottom:8px; font-weight:700; }
.step-card p{ font-size:13px; color:#9a8a77; line-height:1.6; }

/* TIMELINE */
.timeline-grid{ max-width:700px; margin:auto; position:relative; }
.timeline-grid::before{
    content:'';
    position:absolute;
    left:50%;
    transform:translateX(-50%);
    top:0; bottom:0;
    width:3px;
    background:#e8c97a;
}
.tl-item{
    display:flex;
    justify-content:flex-end;
    padding-right:calc(50% + 30px);
    margin-bottom:35px;
    position:relative;
}
.tl-item.right{
    justify-content:flex-start;
    padding-right:0;
    padding-left:calc(50% + 30px);
}
.tl-dot{
    position:absolute;
    left:50%;
    transform:translateX(-50%);
    top:16px;
    width:14px; height:14px;
    background:#d79a3e;
    border-radius:50%;
    border:3px solid #fff7e6;
    box-shadow:0 0 0 3px #e8c97a;
}
.tl-card{
    background:#fff;
    border-radius:12px;
    padding:18px 20px;
    box-shadow:0 3px 15px rgba(0,0,0,.07);
    max-width:280px;
}
.tl-card h3{ font-size:15px; color:#d79a3e; margin-bottom:6px; font-weight:800; }
.tl-card p{ font-size:13px; color:#7a6a55; line-height:1.6; }

/* VALUES */
.values-bg{ background:#4A2A1F; }
.values-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:22px;
}
.val-card{
    border:1px solid rgba(255,255,255,.1);
    border-radius:16px;
    padding:28px 24px;
    transition:background .2s;
}
.val-card:hover{ background:rgba(255,255,255,.05); }
.val-card h3{ font-size:17px; color:#e8c97a; margin-bottom:10px; margin-top:12px; }
.val-card p{ font-size:14px; color:#c49a6c; line-height:1.7; }
.val-num{ font-size:40px; font-weight:800; color:rgba(232,201,122,.25); line-height:1; }

.cta-section{
    background:linear-gradient(135deg,#f3e0b8,#fff7e6);
    padding:70px 30px;
    text-align:center;
}
.cta-section h2{ font-size:32px; color:#4A2A1F; margin-bottom:12px; }
.cta-section p{ color:#7a6a55; font-size:16px; margin-bottom:28px; }
.btn-primary{
    display:inline-block;
    background:#d79a3e; color:#fff;
    padding:14px 30px; border-radius:10px;
    font-size:16px; font-weight:700;
    transition:background .2s;
    text-decoration:none;
}
.btn-primary:hover{ background:#c08830; }

@media(max-width:768px){
    .story-grid,.steps-grid,.values-grid{ grid-template-columns:1fr; }
    .timeline-grid::before{ left:20px; }
    .tl-item{ padding-right:0; padding-left:50px; justify-content:flex-start; }
    .tl-item.right{ padding-left:50px; }
    .tl-dot{ left:20px; }
}
</style>

<!-- HERO -->
<div class="page-hero">
    <h1>From <span>Grain</span> to Your <span>Home</span></h1>
    <p>Three decades of milling purity, tradition, and trust for Gujarat's families</p>
</div>

<!-- STORY -->
<div class="section">
<div class="story-grid">
    <div class="story-text">
        <h2>Our Story</h2>
        <p>
            Shree Ram Flour Mill was founded in 1991 with a simple yet powerful belief — 
            that every family deserves clean, natural, unadulterated flour to cook the meals 
            they love.
        </p>
        <p>
            Starting as a small neighbourhood mill in Anand, Gujarat, we have grown to serve 
            hundreds of families across V.V. Nagar and surrounding areas. 
            Through every decade, our commitment has remained the same: 
            source the best grains, mill them with care, and deliver with honesty.
        </p>
        <p>
            Today, we offer over 20 varieties of flour — from everyday wheat to specialty 
            ready-to-cook mixes like Thepla and Handvo — each ground fresh, without 
            a single preservative or artificial ingredient.
        </p>
    </div>
    <div class="story-img">
        <img src="imagess/logo.jpg.jpg" alt="Shree Ram Flour Mill">
    </div>
</div>
</div>

<!-- JOURNEY OF PURITY -->
<div class="journey-bg">
<div class="section">
<div class="section-title">
    <h2>Our Journey of Purity</h2>
    <p>From farm to your kitchen table — how we ensure quality at every step</p>
    <div class="title-line"></div>
</div>
<div class="steps-grid">
    <div class="step-card" data-num="1">
        <div class="step-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 2a10 10 0 0 1 10 10c0 5.52-4.48 10-10 10S2 17.52 2 12 6.48 2 12 2z"/></svg>
        </div>
        <h3>Grain Selection</h3>
        <p>We carefully select high-quality grains sourced directly from trusted farmers across Gujarat.</p>
    </div>
    <div class="step-card" data-num="2">
        <div class="step-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/></svg>
        </div>
        <h3>Hygienic Milling</h3>
        <p>Our mill combines traditional stone-milling methods with modern hygiene standards and regular cleaning.</p>
    </div>
    <div class="step-card" data-num="3">
        <div class="step-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <h3>Zero Chemicals</h3>
        <p>Absolutely no preservatives, artificial colours, or adulterants. 100% pure, natural flour every time.</p>
    </div>
    <div class="step-card" data-num="4">
        <div class="step-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        </div>
        <h3>Delivered Fresh</h3>
        <p>Flour packed fresh and delivered to your home with the same love we put into every batch.</p>
    </div>
</div>
</div>
</div>

<!-- TIMELINE -->
<div class="section">
<div class="section-title">
    <h2>Our Milestones</h2>
    <p>A journey built on trust, one year at a time</p>
    <div class="title-line"></div>
</div>
<div class="timeline-grid">

    <div class="tl-item">
        <div class="tl-dot"></div>
        <div class="tl-card">
            <h3>1991 — Foundation</h3>
            <p>Shree Ram Flour Mill opens its doors in Nana Bazar, Anand with a single grinding stone and big dreams.</p>
        </div>
    </div>

    <div class="tl-item right">
        <div class="tl-dot"></div>
        <div class="tl-card">
            <h3>2005 — Community Trust</h3>
            <p>Became a household name across V.V. Nagar and surrounding areas. 100+ regular families.</p>
        </div>
    </div>

    <div class="tl-item">
        <div class="tl-dot"></div>
        <div class="tl-card">
            <h3>2015 — Product Expansion</h3>
            <p>Introduced millet flours, pulse flours, and popular ready-to-cook mixes like Thepla and Handvo.</p>
        </div>
    </div>

    <div class="tl-item right">
        <div class="tl-dot"></div>
        <div class="tl-card">
            <h3>2026 — Digital Era</h3>
            <p>Launched online ordering to serve customers beyond the neighbourhood with the same honesty.</p>
        </div>
    </div>

</div>
</div>

<!-- VALUES -->
<div class="values-bg">
<div class="section">
<div class="section-title" style="color:#e8c97a;">
    <h2 style="color:#e8c97a;">Our Values</h2>
    <p style="color:#c49a6c;">The principles that guide everything we do</p>
    <div class="title-line"></div>
</div>
<div class="values-grid">
    <div class="val-card">
        <div class="val-num">01</div>
        <h3>Purity</h3>
        <p>No compromise on quality. Every grain we grind is tested for purity and cleaned before milling.</p>
    </div>
    <div class="val-card">
        <div class="val-num">02</div>
        <h3>Honesty</h3>
        <p>What you see is what you get. We never dilute, adulterate, or mislead our customers.</p>
    </div>
    <div class="val-card">
        <div class="val-num">03</div>
        <h3>Community</h3>
        <p>We are a part of Anand — we grow together with our customers and the farmers who supply us.</p>
    </div>
</div>
</div>
</div>

<!-- CTA -->
<div class="cta-section">
    <h2>Experience the Difference</h2>
    <p>Order fresh, natural flour from Shree Ram Flour Mill today</p>
    <a href="product.php" class="btn-primary">Shop Our Products</a>
</div>

<?php include "footer.php"; ?>
