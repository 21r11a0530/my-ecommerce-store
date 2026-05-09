<?php
/**
 * Payment Functions — Razorpay & Stripe Integration
 */

function createRazorpayOrder($amount, $orderId) {
    $keyId = getSetting('razorpay_key_id');
    $keySecret = getSetting('razorpay_key_secret');
    if (empty($keyId) || empty($keySecret)) return ['success'=>false,'message'=>'Razorpay not configured'];

    $data = ['amount'=>$amount*100,'currency'=>getSetting('currency','INR'),'receipt'=>'order_'.$orderId];
    $ch = curl_init('https://api.razorpay.com/v1/orders');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_USERPWD => $keyId.':'.$keySecret,
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $result = json_decode($response, true);
        return ['success'=>true,'razorpay_order_id'=>$result['id'],'key_id'=>$keyId,'amount'=>$amount];
    }
    return ['success'=>false,'message'=>'Failed to create payment order'];
}

function verifyRazorpayPayment($paymentId, $razorpayOrderId, $signature) {
    $keySecret = getSetting('razorpay_key_secret');
    $expected = hash_hmac('sha256', $razorpayOrderId.'|'.$paymentId, $keySecret);
    return hash_equals($expected, $signature);
}

function createStripeSession($amount, $orderNumber, $items) {
    $secretKey = getSetting('stripe_secret_key');
    if (empty($secretKey)) return ['success'=>false,'message'=>'Stripe not configured'];

    $lineItems = [];
    foreach ($items as $item) {
        $lineItems[] = [
            'price_data' => [
                'currency' => strtolower(getSetting('currency','inr')),
                'product_data' => ['name' => $item['name']],
                'unit_amount' => (int)($item['price'] * 100),
            ],
            'quantity' => $item['quantity'],
        ];
    }

    $ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => BASE_URL.'/user/orders.php?payment=success&order='.$orderNumber,
            'cancel_url' => BASE_URL.'/user/cart.php?payment=cancelled',
            'metadata' => ['order_number' => $orderNumber],
        ]),
        CURLOPT_HTTPHEADER => ['Authorization: Bearer '.$secretKey],
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    $result = json_decode($response, true);

    if (!empty($result['url'])) {
        return ['success'=>true,'checkout_url'=>$result['url']];
    }
    return ['success'=>false,'message'=>'Failed to create Stripe session'];
}

function processPayment($orderId, $method, $paymentData = []) {
    switch ($method) {
        case 'cod':
            updatePaymentStatus($orderId, 'paid');
            updateOrderStatus($orderId, 'pending');
            return ['success'=>true,'message'=>'Order placed with COD'];

        case 'razorpay':
            $order = getOrder($orderId);
            $result = createRazorpayOrder($order['total_amount'], $orderId);
            if ($result['success']) {
                return ['success'=>true,'method'=>'razorpay','data'=>$result];
            }
            return $result;

        case 'stripe':
            $order = getOrder($orderId);
            $items = getOrderItems($orderId);
            $result = createStripeSession($order['total_amount'], $order['order_number'], $items);
            if ($result['success']) {
                return ['success'=>true,'method'=>'stripe','redirect'=>$result['checkout_url']];
            }
            return $result;

        default:
            return ['success'=>false,'message'=>'Invalid payment method'];
    }
}
