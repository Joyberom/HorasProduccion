<?php

class ConfigDb
{
    private static $host;
    private static $port;
    private static $database;
    private static $username;
    private static $password;
    private static ?PDO $pdo = null;

    public static function init()
    {
        self::$host     = $_ENV['DB_HOST'] ?? '127.0.0.1';
        self::$port     = $_ENV['DB_PORT'] ?? '3306';
        self::$database = $_ENV['DB_NAME'] ?? 'HorasProduccion';
        self::$username = $_ENV['DB_USER'] ?? 'root';
        self::$password = $_ENV['DB_PASSWORD'] ?? '';
    }

    public static function getConnection()
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        self::init();

        $dsn = "mysql:host=" . self::$host .
               ";port=" . self::$port .
               ";dbname=" . self::$database .
               ";charset=utf8mb4";

        try {

            self::$pdo = new PDO(
                $dsn,
                self::$username,
                self::$password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

            return self::$pdo;

        } catch (PDOException $e) {

            http_response_code(500);

            $debug = ($_ENV['APP_DEBUG'] ?? 'false') === 'true';

            echo json_encode([
                "success" => false,
                "message" => "Error de conexión con la base de datos",
                "debug"   => $debug ? $e->getMessage() : null
            ]);

            exit;
        }
    }
}