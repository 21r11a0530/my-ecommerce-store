<?php
require_once __DIR__.'/../config/config.php';
header('Content-Type: application/json');

$pid = (int)($_POST['product_id']??0);
$qty = max(1,(int)($_POST['quantity']??1));
$action = $_POST['action']??'';

// Handle coupon actions
if($action==='apply_coupon'){
    $result = applyCoupon($_POST['code']??'');
    echo json_encode($result); exit;
}
if($action==='remove_coupon'){
    echo json_encode(removeCoupon()); exit;
}

if($pid<1) jsonResponse(false,'Invalid product');
$result = addToCart($pid, $qty);
echo json_encode($result);
