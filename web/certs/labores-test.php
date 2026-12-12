<?php
$url = 'https://192.168.1.23/HorasProduccion/API/labores';
$ca  = 'C:/inetpub/Produccion/certs/produccion-api.pem';
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER => true,
    CURLOPT_HTTPGET => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_CAINFO => $ca,
    CURLOPT_HTTPHEADER => [
        'Accept: application/json'
    ],
]);
$response = curl_exec($ch);
if ($response === false) {
    echo "CURL_ERRNO=" . curl_errno($ch) . PHP_EOL;
    echo "CURL_ERROR=" . curl_error($ch) . PHP_EOL;
} else {
    echo "HTTP_CODE=" . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;
    echo "PRIMARY_IP=" . curl_getinfo($ch, CURLINFO_PRIMARY_IP) . PHP_EOL;
    echo "RESPONSE:" . PHP_EOL;
    echo $response . PHP_EOL;
}
curl_close($ch);
