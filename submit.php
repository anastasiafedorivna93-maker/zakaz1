<?php
header('Content-Type: application/json');

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Read incoming JSON
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

// Create logs directory
$logDir = __DIR__ . '/logs';
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

$logFile = $logDir . '/leads.log';

// Log the incoming lead
$logEntry = str_repeat('=', 60) . "\n";
$logEntry .= "[" . date('Y-m-d H:i:s') . "] NEW LEAD\n";
$logEntry .= str_repeat('-', 60) . "\n";
$logEntry .= "full_name:    " . ($data['full_name'] ?? '') . "\n";
$logEntry .= "phone:        " . ($data['phone'] ?? '') . "\n";
$logEntry .= "email:        " . ($data['email'] ?? '') . "\n";
$logEntry .= "country:      " . ($data['country'] ?? '') . "\n";
$logEntry .= "landing:      " . ($data['landing'] ?? '') . "\n";
$logEntry .= "landing_name: " . ($data['landing_name'] ?? '') . "\n";
$logEntry .= "ip:           " . ($data['ip'] ?? '') . "\n";
$logEntry .= "user_id:      " . ($data['user_id'] ?? '') . "\n";
$logEntry .= "source:       " . ($data['source'] ?? '') . "\n";
$logEntry .= "description:  " . ($data['description'] ?? '') . "\n";
$logEntry .= str_repeat('-', 60) . "\n";
$logEntry .= "RAW JSON SENT:\n" . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";

// Forward to CRM API
$crmUrl = 'https://crm.xlr8crm.live/api/leads';

$ch = curl_init($crmUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

// Log API response
$logEntry .= str_repeat('-', 60) . "\n";
$logEntry .= "CRM API RESPONSE:\n";
$logEntry .= "HTTP Code: " . $httpCode . "\n";
if ($curlError) {
    $logEntry .= "CURL Error: " . $curlError . "\n";
}
$logEntry .= "Body: " . $response . "\n";
$logEntry .= str_repeat('=', 60) . "\n\n";

file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);

// Return response to frontend
http_response_code($httpCode ?: 500);
echo $response ?: json_encode(['error' => 'CRM request failed', 'curl_error' => $curlError]);
