<?php

require_once __DIR__ . '/TokenManager.php';

class AuthMiddleware
{
    public static function autenticar(): array
    {
        $token = self::obtenerToken();

        if (!$token) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Token no proporcionado',
            ]);
            exit;
        }

        $datos = TokenManager::validarToken($token);

        if (!$datos) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Token inválido o expirado',
            ]);
            exit;
        }

        return $datos;
    }

    private static function obtenerToken(): ?string
    {
        // 1. Header Authorization: Bearer xxx (apps MAUI, Postman, etc.)
        $authorization = $_SERVER['HTTP_AUTHORIZATION']
            ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
            ?? null;

        if ($authorization === null && function_exists('getallheaders')) {
            foreach (getallheaders() as $key => $value) {
                if (strtolower($key) === 'authorization') {
                    $authorization = $value;
                    break;
                }
            }
        }

        if (is_string($authorization) && preg_match('/^Bearer\s+(.+)$/i', trim($authorization), $matches)) {
            return trim($matches[1]);
        }

        // 2. Cookie HttpOnly (navegador web)
        if (!empty($_COOKIE['__Host-access_token'])) {
            return $_COOKIE['__Host-access_token'];
        }

        return null;
    }
}