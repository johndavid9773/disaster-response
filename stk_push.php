<?php
header('Content-Type: application/json');

// Include configuration file
require_once 'confi.php';

// Receive POST JSON data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['phone']) || !isset($data['amount'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters provided.']);
    exit;
}

$phone = $data['phone'];
$amount = $data['amount'];

// 1. Generate Access Token
$credentials = base64_encode(CONSUMER_KEY . ':' . CONSUMER_SECRET);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, OAUTH_URL);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$curl_response = curl_exec($ch);
if($curl_response === false) {
    echo json_encode(['success' => false, 'message' => 'Failed to connect to Daraja API for Auth.']);
    exit;
}
$auth_result = json_decode($curl_response);
$access_token = $auth_result->access_token ?? null;

if (!$access_token) {
    echo json_encode(['success' => false, 'message' => 'Failed to retrieve access token.']);
    exit;
}

// 2. STK Push Request
$timestamp = date('YmdHis');
$password = base64_encode(BUSINESS_SHORTCODE . PASSKEY . $timestamp);

$stk_request_data = [
    'BusinessShortCode' => BUSINESS_SHORTCODE,
    'Password' => $password,
    'Timestamp' => $timestamp,
    'TransactionType' => TRANSACTION_TYPE,
    'Amount' => $amount,
    'PartyA' => $phone,
    'PartyB' => PARTY_B,
    'PhoneNumber' => $phone,
    'CallBackURL' => CALLBACK_URL,
    'AccountReference' => 'INV-' . mt_rand(1000, 9999), // Unique reference
    'TransactionDesc' => 'Payment for services'
];

$stk_headers = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $access_token
];

curl_setopt($ch, CURLOPT_URL, STK_PUSH_URL);
curl_setopt($ch, CURLOPT_HTTPHEADER, $stk_headers);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($stk_request_data));

$stk_response = curl_exec($ch);
curl_close($ch);

$stk_result = json_decode($stk_response);

if (isset($stk_result->ResponseCode) && $stk_result->ResponseCode == "0") {
    // STK initiated successfully
    echo json_encode([
        'success' => true, 
        'message' => 'STK Push sent successfully.',
        'CheckoutRequestID' => $stk_result->CheckoutRequestID
    ]);
} else {
    // Failed
    $errorMessage = $stk_result->errorMessage ?? 'Failed to initiate STK Push.';
    echo json_encode([
        'success' => false,
        'message' => $errorMessage
    ]);
}
?>
