<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
$url = 'https://192.168.1.23/HorasProduccion/API/auth/login';
$ca = 'C:/inetpub/Produccion/certs/produccion-api.pem';
$payload = json_encode([
    'usuario' => 'PRUEBA',
    'password' => 'PRUEBA'
]);
$options = [
    'http' => [
        'method' => 'POST',
        'header' => "Accept: application/json\r\nContent-Type: application/json",
        'content' => $payload,
        'ignore_errors' => true,
        'timeout' => 15,
    ],
    'ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'allow_self_signed' => false,
        'cafile' => $ca,
    ],
];
$context = stream_context_create($options);
set_error_handler(function ($severity, $message) {
    echo "PHP_WARNING=" . $message . PHP_EOL;
    return true;
});
$response = file_get_contents($url, false, $context);
restore_error_handler();
echo "RESPONSE=" . var_export($response, true) . PHP_EOL;
if (isset($http_response_header)) {
    echo "HEADERS=" . PHP_EOL;
    echo implode(PHP_EOL, $http_response_header) . PHP_EOL;
}
