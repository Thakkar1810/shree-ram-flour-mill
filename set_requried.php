<?php
session_start();
$_SESSION['redirect_after_login'] = isset($_GET['page']) ? $_GET['page'] : 'cart.php';
header("Location: login.php");
exit();
