<?php
require_once __DIR__.'/../config/config.php';
header('Content-Type: application/json');

$message = trim($_POST['message']??'');
if(empty($message)) jsonResponse(false,'Please enter a message');

try {
    $response = sendAIMessage($message);
    jsonResponse(true,'', ['response'=>$response]);
} catch(Exception $e) {
    jsonResponse(false,'AI service error: '.$e->getMessage());
}
