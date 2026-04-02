<?php
// Retrieve the JSON raw POST payload sent by Safaricom
$stkCallbackResponse = file_get_contents('php://input');

$logFile = 'callbacks.log';
$timestamp = date("Y-m-d H:i:s");

// Read logic from Safaricom response
$data = json_decode($stkCallbackResponse, true);

if ($data) {
    $resultCode = $data['Body']['stkCallback']['ResultCode'] ?? -1;
    $resultDesc = $data['Body']['stkCallback']['ResultDesc'] ?? 'No description';
    
    $log_entry = "[$timestamp] Callback Received:\n";
    $log_entry .= "ResultCode: $resultCode\n";
    $log_entry .= "ResultDesc: $resultDesc\n";
    
    // Successful transaction
    if ($resultCode == 0) {
        $items = $data['Body']['stkCallback']['CallbackMetadata']['Item'] ?? [];
        $metadata = [];
        foreach ($items as $item) {
            if (isset($item['Name']) && isset($item['Value'])) {
                $metadata[$item['Name']] = $item['Value'];
            }
        }
        $log_entry .= "Amount: " . ($metadata['Amount'] ?? 'N/A') . "\n";
        $log_entry .= "Receipt: " . ($metadata['MpesaReceiptNumber'] ?? 'N/A') . "\n";
        $log_entry .= "Phone: " . ($metadata['PhoneNumber'] ?? 'N/A') . "\n";
    }
    
    $log_entry .= "--------------------------------------------------\n";
    file_put_contents($logFile, $log_entry, FILE_APPEND);
}

// Ensure Safaricom server gets a response acknowledging receipt
header("Content-type: application/json");
echo json_encode([
    "ResultCode" => 0,
    "ResultDesc" => "Confirmation Received Successfully"
]);
?>
