<?php
require_once __DIR__.'/../config/config.php';
header('Content-Type: application/json');
if(!isLoggedIn()) jsonResponse(false,'Please login to checkout');
// Checkout is handled by user/checkout.php form POST
// This endpoint is for AJAX checkout if needed
jsonResponse(false,'Use the checkout page');
