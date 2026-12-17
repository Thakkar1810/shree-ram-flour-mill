<?php
/* AJAX endpoint to sync localStorage cart into DB on login */
if(session_status() === PHP_SESSION_NONE){ session_start(); }
include "config.php";

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(['status'=>'not_logged_in']);
    exit();
}

$user_id = intval($_SESSION['user_id']);
$action = isset($_POST['action']) ? $_POST['action'] : '';

if($action === 'sync'){
    /* Receive cart array from localStorage and save to DB */
    $items = json_decode(isset($_POST['items']) ? $_POST['items'] : '[]', true);
    if(!is_array($items)){ echo json_encode(['status'=>'bad_data']); exit(); }

    /* Clear existing cart for this user */
    mysqli_query($conn,"DELETE FROM cart WHERE user_id=$user_id");

    foreach($items as $item){
        $pid   = intval($item['id']);
        $qty   = intval($item['qty']);
        $pname = mysqli_real_escape_string($conn, $item['name']);
        $price = intval($item['price']);
        if($pid < 1 || $qty < 1) continue;
        mysqli_query($conn,"INSERT INTO cart(user_id,product_id,product_name,price,quantity)
            VALUES($user_id,$pid,'$pname',$price,$qty)");
    }
    echo json_encode(['status'=>'ok']);
    exit();
}

if($action === 'add'){
    $pid   = intval($_POST['product_id']);
    $qty = intval(isset($_POST['qty']) ? $_POST['qty'] : 1);
    $pname = mysqli_real_escape_string($conn, isset($_POST['name']) ? $_POST['name'] : '');
    $price = intval(isset($_POST['price']) ? $_POST['price'] : 0);
    /* Check if exists */
    $ex = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id,quantity FROM cart WHERE user_id=$user_id AND product_id=$pid"));
    if($ex){
        $newqty = $ex['quantity'] + $qty;
        mysqli_query($conn,"UPDATE cart SET quantity=$newqty WHERE id={$ex['id']}");
    } else {
        mysqli_query($conn,"INSERT INTO cart(user_id,product_id,product_name,price,quantity) VALUES($user_id,$pid,'$pname',$price,$qty)");
    }
    $count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM cart WHERE user_id=$user_id"))['n'];
    echo json_encode(['status'=>'ok','cart_count'=>$count]);
    exit();
}

if($action === 'remove'){
    $pid = intval($_POST['product_id']);
    mysqli_query($conn,"DELETE FROM cart WHERE user_id=$user_id AND product_id=$pid");
    echo json_encode(['status'=>'ok']);
    exit();
}

if($action === 'update_qty'){
    $pid = intval($_POST['product_id']);
    $qty = intval($_POST['qty']);
    if($qty < 1) $qty = 1;
    mysqli_query($conn,"UPDATE cart SET quantity=$qty WHERE user_id=$user_id AND product_id=$pid");
    echo json_encode(['status'=>'ok']);
    exit();
}

if($action === 'get'){
    $rows = mysqli_query($conn,"SELECT c.*, p.image FROM cart c LEFT JOIN products p ON c.product_id=p.id WHERE c.user_id=$user_id");
    $items = [];
    while($r = mysqli_fetch_assoc($rows)) $items[] = $r;
    echo json_encode(['status'=>'ok','items'=>$items]);
    exit();
}

if($action === 'clear'){
    mysqli_query($conn,"DELETE FROM cart WHERE user_id=$user_id");
    echo json_encode(['status'=>'ok']);
    exit();
}

if($action === 'count'){
    $count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM cart WHERE user_id=$user_id"))['n'];
    echo json_encode(['status'=>'ok','count'=>$count]);
    exit();
}

echo json_encode(['status'=>'unknown_action']);
