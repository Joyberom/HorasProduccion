<?php

require_once __DIR__ . '/../../../Models/Conexion.php';
require_once __DIR__ . '/../../../Config/TokenManager.php';

class AuthController
{
    public static function login()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        $usuario = trim($data['usuario'] ?? '');
        $password = $data['password'] ?? '';

        if ($usuario === '' || $password === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Usuario y contraseña son obligatorios',
            ]);
            return;
        }

        $pdo = Conexion::conectar();

        $sql = "
            SELECT idUsuario, Usuario, Password, Nombre, idEmpleado, Rol, Imagen, Activo, Fecha_F1, Fecha_F2
            FROM usuarios
            WHERE Usuario = :usuario
            LIMIT 1
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':usuario' => $usuario]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['Password'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Usuario o contraseña incorrectos',
            ]);
            return;
        }

        if (!$user['Activo']) {
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'message' => 'Usuario inactivo',
            ]);
            return;
        }

        $token = TokenManager::generarToken($user);
        $refreshToken = TokenManager::generarRefreshToken($user);
        $expiration = filter_var($_ENV['JWT_EXPIRATION'] ?? getenv('JWT_EXPIRATION'), FILTER_VALIDATE_INT);
        $expiration = $expiration !== false && $expiration > 0 ? $expiration : 3600;
        $refreshExpiration = filter_var($_ENV['JWT_REFRESH_EXPIRATION'] ?? getenv('JWT_REFRESH_EXPIRATION'), FILTER_VALIDATE_INT);
        $refreshExpiration = $refreshExpiration !== false && $refreshExpiration > 0 ? $refreshExpiration : 604800;

        self::setTokenCookie('__Host-access_token', $token, $expiration);
        self::setTokenCookie('__Host-refresh_token', $refreshToken, $refreshExpiration);

        echo json_encode([
            'success' => true,
            'message' => 'Autenticación correcta',
            'usuario' => [
                'idUsuario'  => $user['idUsuario'],
                'usuario'    => $user['Usuario'],
                'nombre'     => $user['Nombre'],
                'rol'        => $user['Rol'],
                'Imagen'     => $user['Imagen'],
                'idEmpleado' => $user['idEmpleado'],
                'Fecha_F1'   => $user['Fecha_F1'],
                'Fecha_F2'   => $user['Fecha_F2'],
            ],
        ]);
    }

    public static function refresh()
    {
        $oldToken = self::refreshTokenFromRequest();
        $claims = $oldToken ? TokenManager::validarRefreshToken($oldToken) : null;
        if (!$claims) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Refresh token inválido o expirado']);
            return;
        }

        $user = (new \ModelUsuarios())->mdlObtenerUsuarioPorId((int) $claims['idUsuario']);
        if (!$user || !(int) $user['Activo']) {
            TokenManager::revocarRefreshToken($oldToken);
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Usuario inválido o inactivo']);
            return;
        }

        TokenManager::revocarRefreshToken($oldToken);
        $accessToken = TokenManager::generarToken($user);
        $refreshToken = TokenManager::generarRefreshToken($user);
        $accessExpiration = filter_var($_ENV['JWT_EXPIRATION'] ?? getenv('JWT_EXPIRATION'), FILTER_VALIDATE_INT);
        $accessExpiration = $accessExpiration !== false && $accessExpiration > 0 ? $accessExpiration : 3600;
        $refreshExpiration = filter_var($_ENV['JWT_REFRESH_EXPIRATION'] ?? getenv('JWT_REFRESH_EXPIRATION'), FILTER_VALIDATE_INT);
        $refreshExpiration = $refreshExpiration !== false && $refreshExpiration > 0 ? $refreshExpiration : 604800;

        self::setTokenCookie('__Host-access_token', $accessToken, $accessExpiration);
        self::setTokenCookie('__Host-refresh_token', $refreshToken, $refreshExpiration);

        echo json_encode(['success' => true, 'message' => 'Token renovado']);
    }

    public static function logout()
    {
        $refreshToken = self::refreshTokenFromRequest();
        if ($refreshToken) {
            TokenManager::revocarRefreshToken($refreshToken);
        }

        self::deleteTokenCookie('__Host-access_token');
        self::deleteTokenCookie('__Host-refresh_token');

        echo json_encode([
            'success' => true,
            'message' => 'Sesión cerrada',
        ]);
    }

    private static function refreshTokenFromRequest(): ?string
    {
        if (!empty($_COOKIE['__Host-refresh_token'])) {
            return $_COOKIE['__Host-refresh_token'];
        }
        $data = json_decode(file_get_contents('php://input'), true);
        return is_array($data) && !empty($data['refresh_token']) ? trim((string) $data['refresh_token']) : null;
    }

    private static function setTokenCookie(string $name, string $value, int $maxAge): void
    {
        setcookie($name, $value, [
            'expires'  => time() + $maxAge,
            'path'     => '/',
            'secure'   => true,
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
    }

    private static function deleteTokenCookie(string $name): void
    {
        self::setTokenCookie($name, '', -3600);
    }
}