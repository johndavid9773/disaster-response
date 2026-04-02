<?php
// Daraja API Configuration
define('CONSUMER_KEY', 'JIIY53RjaepdcImAuuDq1oRH035L85SeGlvdjBKioMm9CVP3'); // Replace with your Sandbox/Production Consumer Key
define('CONSUMER_SECRET', 'Dwuq9HnpwzGhVFACxnfX2tlR3k67rGGM5e9lOJislet6LAwQ4jQ0JlWLFT3G4zlG'); // Replace with your Sandbox/Production Consumer Secret
define('BUSINESS_SHORTCODE', '174379'); // This is the default Sandbox Paybill number
define('PASSKEY', 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919'); // Default Sandbox Passkey

// Transaction details
define('PARTY_B', BUSINESS_SHORTCODE);
define('TRANSACTION_TYPE', 'CustomerPayBillOnline');

// API URLs (Sandbox)
define('OAUTH_URL', 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');
define('STK_PUSH_URL', 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest');

// Callback URL
// IMPORTANT: This must be a publicly accessible URL.
// When testing locally, use ngrok (e.g., https://<your-ngrok-id>.ngrok-free.app/mpesa_prompt/callback.php)
define('CALLBACK_URL', 'https://your-public-domain.com/mpesa_prompt/callback.php'); 
?>
