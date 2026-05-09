<?php
require_once __DIR__.'/../config/config.php';
header('Content-Type: application/json');

$action = $_POST['action']??$_GET['action']??'';

if($action==='razorpay_verify'){
    $paymentId = $_POST['razorpay_payment_id']??'';
    $orderId = $_POST['razorpay_order_id']??'';
    $signature = $_POST['razorpay_signature']??'';
    $dbOrderId = (int)($_POST['order_id']??0);
    if(verifyRazorpayPayment($paymentId,$orderId,$signature)){
        updatePaymentStatus($dbOrderId,'paid');
        jsonResponse(true,'Payment verified');
    } else {
        updatePaymentStatus($dbOrderId,'failed');
        jsonResponse(false,'Payment verification failed');
    }
}

jsonResponse(false,'Invalid action');
