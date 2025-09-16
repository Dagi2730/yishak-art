<?php
// Simple script to POST admin credentials to the local API and print response
$ch = curl_init('http://127.0.0.1:8000/api/login');
$data = json_encode(['email' => 'yishak@gmail.com', 'password' => 'yishak12']);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Accept: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// follow redirects
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
// store cookies in a temp file
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'laravel_cookies.txt';
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
$response = curl_exec($ch);
$info = curl_getinfo($ch);
$err = curl_error($ch);
curl_close($ch);

echo "HTTP_INFO:\n";
print_r($info);

if ($err) {
    echo "CURL ERROR: $err\n";
}

echo "RESPONSE:\n";
echo $response . "\n";

// Show tail of log
$logFile = __DIR__ . '/../storage/logs/laravel.log';
if (file_exists($logFile)) {
    echo "\nLOG TAIL:\n";
    $lines = array_slice(file($logFile), -120);
    echo implode("", $lines);
}
