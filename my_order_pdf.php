<?php
/*
 * my_order_pdf.php
 * Generates a downloadable PDF invoice for a past order by loading it from the DB.
 * Delegates all PDF drawing to generate_invoice_pdf.php (DRY - no duplicate code).
 * Works 100% offline on WAMP 2.4 - no external libraries.
 */
if(session_status() === PHP_SESSION_NONE){ session_start(); }
include "config.php";

/* Must be logged in */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$uid      = intval($_SESSION['user_id']);
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if($order_id <= 0){
    header("Location: my_orders.php");
    exit();
}

/* Security: verify order belongs to this user */
$orow = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM orders WHERE id=$order_id AND user_id=$uid LIMIT 1")
);
if(!$orow){
    header("Location: my_orders.php");
    exit();
}

/* Fetch order items */
$items_res = mysqli_query($conn,
    "SELECT product_name, quantity, price FROM order_items WHERE order_id=$order_id"
);
$inv_items = [];
while($it = mysqli_fetch_assoc($items_res)){
    $inv_items[] = $it;
}

/* Fetch user full name */
$urow      = mysqli_fetch_assoc(mysqli_query($conn,"SELECT fullname FROM users WHERE id=$uid LIMIT 1"));
$user_name = $urow ? $urow['fullname'] : (isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '');

/* Fetch latest delivery address for this user */
$arow = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT full_name,mobile,address,city,pincode FROM address WHERE user_id=$uid ORDER BY id DESC LIMIT 1")
);

/* Build delivery address array matching the session format */
$delivery_address = [];
if($arow){
    $delivery_address = [
        'name'    => $arow['full_name'],
        'mobile'  => $arow['mobile'],
        'address' => $arow['address'],
        'city'    => $arow['city'],
        'pincode' => $arow['pincode'],
    ];
}

/* Populate session variables that generate_invoice_pdf.php reads */
$_SESSION['last_order_id']    = $order_id;
$_SESSION['order_total']      = intval($orow['total']);
$_SESSION['payment_method']   = $orow['payment_method'];
$_SESSION['invoice_items']    = $inv_items;
$_SESSION['user_name']        = $user_name;
$_SESSION['delivery_address'] = $delivery_address;

/* Delegate to the shared PDF generator - no code duplication */
include "generate_invoice_pdf.php";
