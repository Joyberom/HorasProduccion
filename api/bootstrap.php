<?php

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

date_default_timezone_set('America/Bogota');

error_reporting(E_ALL);
ini_set('display_errors', '1'); // no mostrar errores crudos en respuesta JSON
ini_set('log_errors', '1');