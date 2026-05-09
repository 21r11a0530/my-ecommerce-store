<?php
require_once __DIR__.'/../config/config.php';
header('Content-Type: application/json');
$pid = (int)($_POST['product_id']??0);
if($pid<1) jsonResponse(false,'Invalid product');
echo json_encode(removeFromCart($pid));
