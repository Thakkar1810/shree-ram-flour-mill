<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <img src="imagess/logo.jpg.jpg" alt="Shree Ram Flour Mill">
            <div>
                <h3>Shree Ram Flour Mill</h3>
                <p>Grinding Purity Since 1991</p>
            </div>
        </div>

        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="home.php">Home</a>
            <a href="product.php">Products</a>
            <a href="about.php">About Us</a>
            <a href="contact.php">Contact</a>
        </div>

        <div class="footer-col">
            <h4>Our Products</h4>
            <a href="product.php?cat=wheat">Wheat Flour</a>
            <a href="product.php?cat=millet">Millet Flour</a>
            <a href="product.php?cat=pulse">Pulse Flour</a>
            <a href="product.php?cat=special">Special Mixes</a>
        </div>

        <div class="footer-col">
            <h4>Contact Us</h4>
            <p>Opp. Shree Ram Madhuli,<br>Nana Bazar, V.V. Nagar,<br>Anand, Gujarat 388001</p>
            <p style="margin-top:8px;">+91 9824337400</p>
            <p>shreeramflourmill.01@gmail.com</p>
            <a href="https://www.instagram.com/shree_ram_flourmill" target="_blank" class="insta-link">Instagram</a>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Shree Ram Flour Mill. All rights reserved.</p>
    </div>
</footer>

<style>
.site-footer{
    background:#4A2A1F;
    color:#e8c97a;
    margin-top:auto;
}
.footer-inner{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:2fr 1fr 1fr 2fr;
    gap:40px;
    padding:50px 30px 30px;
}
.footer-brand{
    display:flex;
    align-items:flex-start;
    gap:15px;
}
.footer-brand img{
    width:60px;
    height:60px;
    border-radius:50%;
    border:2px solid #e8c97a;
    object-fit:cover;
    flex-shrink:0;
}
.footer-brand h3{
    font-size:17px;
    color:#fff;
    margin-bottom:5px;
}
.footer-brand p{ font-size:13px; color:#c49a6c; }
.footer-col h4{
    font-size:14px;
    text-transform:uppercase;
    letter-spacing:1px;
    color:#e8c97a;
    margin-bottom:15px;
    padding-bottom:8px;
    border-bottom:1px solid rgba(255,255,255,.15);
}
.footer-col a, .footer-col p{
    display:block;
    color:#c49a6c;
    font-size:14px;
    margin-bottom:8px;
    transition:color .2s;
    line-height:1.6;
    text-decoration:none;
}
.footer-col a:hover{ color:#e8c97a; }
.insta-link{
    display:inline-block !important;
    margin-top:10px;
    background:#d62976;
    color:#fff !important;
    padding:7px 16px;
    border-radius:20px;
    font-size:13px !important;
    font-weight:600;
}
.footer-bottom{
    border-top:1px solid rgba(255,255,255,.1);
    text-align:center;
    padding:18px 30px;
    font-size:13px;
    color:#9a7755;
}
@media(max-width:768px){
    .footer-inner{ grid-template-columns:1fr 1fr; }
}
</style>
</body>
</html>
