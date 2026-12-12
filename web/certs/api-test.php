<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
$url = 'https://192.168.1.23/HorasProduccion/API';
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER => true,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_CAINFO => 'C:/inetpub/Produccion/certs/produccion-api.pem',
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 20,
]);
$response = curl_exec($ch);
echo 'CURL_RESULT=' . var_export($response, true) . PHP_EOL;
echo 'CURL_ERRNO=' . curl_errno($ch) . PHP_EOL;
echo 'CURL_ERROR=' . curl_error($ch) . PHP_EOL;
echo 'HTTP_CODE=' . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;
echo 'SSL_VERIFYRESULT=' . curl_getinfo($ch, CURLINFO_SSL_VERIFYRESULT) . PHP_EOL;
echo 'PRIMARY_IP=' . curl_getinfo($ch, CURLINFO_PRIMARY_IP) . PHP_EOL;
echo 'CONTENT_TYPE=' . var_export(curl_getinfo($ch, CURLINFO_CONTENT_TYPE), true) . PHP_EOL;
curl_close($ch);
