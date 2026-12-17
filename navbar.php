<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
?>
<div class="nav">
    <a href="home.php">Home</a>
    <a href="product.php">Products</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>

    <?php if(isset($_SESSION['user_id'])){ ?>
        <!-- Logged in: show cart and RED logout -->
        <a href="cart.php">My Cart</a>
        <a href="logout.php" style="color:red; font-weight:600;">Logout</a>
    <?php } else { ?>
        <!-- Not logged in: show Login -->
        <a href="login.php">Login</a>
    <?php } ?>
</div>
