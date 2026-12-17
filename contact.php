<?php
$pageTitle = "Contact Us";
include "header.php";
include "config.php";

$msg = "";
$msg_type = "";

if(isset($_POST['submit_feedback'])){
    $name    = trim(mysqli_real_escape_string($conn, $_POST['fname']));
    $email   = trim(mysqli_real_escape_string($conn, $_POST['femail']));
    $rating  = trim(mysqli_real_escape_string($conn, $_POST['rating']));
    $message = trim(mysqli_real_escape_string($conn, $_POST['message']));

    if($name=='' || $email=='' || $rating=='' || $message==''){
        $msg = "Please fill in all fields.";
        $msg_type = "error";
    } elseif(!filter_var($_POST['femail'], FILTER_VALIDATE_EMAIL)){
        $msg = "Please enter a valid email address.";
        $msg_type = "error";
    } else {
        mysqli_query($conn,"INSERT INTO feedback(name,email,rating,message) VALUES('$name','$email','$rating','$message')");
        $msg = "Thank you, $name! Your feedback has been submitted successfully.";
        $msg_type = "success";
    }
}
?>
<style>
.page-hero{
    background:linear-gradient(135deg,#4A2A1F,#6b4b2a);
    color:#fff; padding:50px 30px; text-align:center;
}
.page-hero h1{ font-size:38px; margin-bottom:10px; }
.page-hero p{ color:#e8c97a; font-size:16px; }

.contact-section{
    max-width:1200px;
    margin:0 auto;
    padding:50px 30px 60px;
}
.contact-grid{
    display:grid;
    grid-template-columns:1fr 1.6fr;
    gap:35px;
    margin-bottom:50px;
}

/* INFO CARDS */
.info-col{}
.info-col h2{ font-size:24px; color:#4A2A1F; margin-bottom:20px; }
.info-card{
    background:#fff;
    border-radius:14px;
    padding:20px;
    margin-bottom:14px;
    box-shadow:0 3px 12px rgba(0,0,0,.06);
    display:flex;
    align-items:flex-start;
    gap:16px;
    transition:transform .2s;
}
.info-card:hover{ transform:translateX(4px); }
.info-icon{
    width:46px; height:46px;
    background:#fff7e6;
    border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    border:2px solid #e8c97a;
    flex-shrink:0;
}
.info-icon svg{ stroke:#d79a3e; }
.info-text h4{ font-size:14px; font-weight:700; color:#4A2A1F; margin-bottom:4px; }
.info-text p{ font-size:13px; color:#7a6a55; line-height:1.6; }
.info-text a{ color:#d79a3e; font-weight:600; font-size:13px; }

.insta-card{
    background:linear-gradient(135deg,#d62976,#fa7e1e);
    border-radius:14px;
    padding:20px;
    color:#fff;
    text-align:center;
}
.insta-card h4{ font-size:16px; margin-bottom:8px; }
.insta-card a{
    display:inline-block;
    background:rgba(255,255,255,.2);
    color:#fff;
    padding:8px 20px;
    border-radius:20px;
    font-weight:600;
    font-size:14px;
    margin-top:5px;
}
.insta-card a:hover{ background:rgba(255,255,255,.35); }

/* MAP placeholder */
.map-box{
    background:#f0e8d8;
    border-radius:14px;
    height:160px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-top:14px;
    color:#9a8a77;
    font-size:14px;
    border:2px dashed #e8c97a;
    flex-direction:column;
    gap:8px;
}
.map-box svg{ stroke:#d79a3e; }

/* FORM */
.form-col h2{ font-size:24px; color:#4A2A1F; margin-bottom:20px; }
.feedback-form{
    background:#fff;
    border-radius:16px;
    box-shadow:0 4px 20px rgba(0,0,0,.08);
    overflow:hidden;
}
.form-header{
    background:#4A2A1F;
    color:#e8c97a;
    padding:18px 28px;
    font-size:16px;
    font-weight:700;
}
.form-body{ padding:28px; }
.form-row{ display:flex; gap:16px; }
.form-group{ margin-bottom:18px; flex:1; }
.form-group label{
    display:block; font-size:13px; font-weight:600; color:#4A2A1F;
    margin-bottom:7px; text-transform:uppercase; letter-spacing:.4px;
}
.form-group input,
.form-group select,
.form-group textarea{
    width:100%; padding:12px 16px;
    border:1.5px solid #e8c97a; border-radius:10px;
    font-size:15px; background:#fffdf8; outline:none;
    color:#4A2A1F; transition:border .2s; font-family:inherit;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{ border-color:#d79a3e; }
.form-group textarea{ height:110px; resize:none; }

/* Star rating */
.star-rating{
    display:flex;
    flex-direction:row-reverse;
    gap:5px;
    padding:5px 0;
}
.star-rating input{ display:none; }
.star-rating label{
    font-size:28px;
    color:#ddd;
    cursor:pointer;
    transition:color .15s;
    padding:0 2px;
}
.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label{ color:#f0a500; }

.msg-box{
    padding:12px 16px; border-radius:10px;
    margin-bottom:18px; font-size:14px; font-weight:600;
}
.msg-box.error{ background:#fff0f0; border-left:4px solid #c0392b; color:#c0392b; }
.msg-box.success{ background:#e8fff0; border-left:4px solid #1a7a3a; color:#1a7a3a; }

.submit-btn{
    width:100%; padding:14px; background:#d79a3e; color:#fff;
    border:none; border-radius:10px; font-size:16px; font-weight:700;
    cursor:pointer; transition:background .2s;
}
.submit-btn:hover{ background:#c08830; }

/* Section title */
.section-title{ text-align:center; margin-bottom:35px; }
.section-title h2{ font-size:30px; color:#4A2A1F; margin-bottom:8px; }
.title-line{ width:60px; height:3px; background:#d79a3e; margin:10px auto 0; border-radius:2px; }

@media(max-width:768px){
    .contact-grid{ grid-template-columns:1fr; }
}
</style>

<div class="page-hero">
    <h1>Contact Us</h1>
    <p>We are always happy to hear from you</p>
</div>

<div class="contact-section">
    <div class="contact-grid">

        <!-- INFO COLUMN -->
        <div class="info-col">
            <h2>Get in Touch</h2>

            <div class="info-card">
                <div class="info-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <div class="info-text">
                    <h4>Our Address</h4>
                    <p>Opp. Shree Ram Madhuli, Nana Bazar,<br>V.V. Nagar, Anand, Gujarat 388001</p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.37 2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.37a16 16 0 0 0 6.29 6.29l.87-.87a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </div>
                <div class="info-text">
                    <h4>Phone</h4>
                    <p><a href="tel:+919824337400">+91 9824337400</a></p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </div>
                <div class="info-text">
                    <h4>Email</h4>
                    <p><a href="mailto:shreeramflourmill.01@gmail.com">shreeramflourmill.01@gmail.com</a></p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="info-text">
                    <h4>Working Hours</h4>
                    <p>Monday – Sunday<br>8:00 AM – 1:00 PM &amp; 3:30 PM – 9:00 PM</p>
                </div>
            </div>

            <div class="insta-card">
                <h4>Follow Us on Instagram</h4>
                <p style="font-size:13px;opacity:.9;margin-bottom:8px;">Stay updated with new products and offers</p>
                <a href="https://www.instagram.com/shree_ram_flourmill?igsh=MTF6NjJta254OHpuNQ==" target="_blank">@shree_ram_flourmill</a>
            </div>
        </div>

        <!-- FEEDBACK FORM -->
        <div class="form-col">
            <h2>Customer Feedback</h2>

            <div class="feedback-form">
                <div class="form-header">Share Your Experience</div>
                <div class="form-body">

                    <?php if($msg): ?>
                    <div class="msg-box <?php echo $msg_type; ?>"><?php echo $msg; ?></div>
                    <?php endif; ?>

                    <?php if($msg_type !== 'success'): ?>
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Your Name</label>
                                <input type="text" name="fname" placeholder="Full name" required value="<?php echo isset($_POST['fname']) ? htmlspecialchars($_POST['fname']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="femail" placeholder="your@email.com" required value="<?php echo isset($_POST['femail']) ? htmlspecialchars($_POST['femail']) : ''; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Rating</label>
                            <div class="star-rating">
                                <input type="radio" id="s5" name="rating" value="5 Star"><label for="s5">&#9733;</label>
                                <input type="radio" id="s4" name="rating" value="4 Star"><label for="s4">&#9733;</label>
                                <input type="radio" id="s3" name="rating" value="3 Star"><label for="s3">&#9733;</label>
                                <input type="radio" id="s2" name="rating" value="2 Star"><label for="s2">&#9733;</label>
                                <input type="radio" id="s1" name="rating" value="1 Star"><label for="s1">&#9733;</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Your Feedback</label>
                            <textarea name="message" placeholder="Share your experience with our products and service..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>

                        <button type="submit" name="submit_feedback" class="submit-btn">Submit Feedback</button>
                    </form>
                    <?php else: ?>
                    <div style="text-align:center;padding:30px 0;">
                        <p style="font-size:16px;color:#4A2A1F;margin-bottom:18px;">Your feedback helps us serve you better.</p>
                        <a href="product.php" style="display:inline-block;background:#d79a3e;color:#fff;padding:12px 25px;border-radius:10px;font-weight:600;text-decoration:none;">Browse Our Products</a>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</div>

<?php include "footer.php"; ?>
