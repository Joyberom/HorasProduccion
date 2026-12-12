<?php

require_once __DIR__ . '/../Models/Conexion.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class TokenManager
{
    private const ALGORITHM = 'HS256';
    private const ACCESS_TYPE = 'access';
    private const REFRESH_TYPE = 'refresh';

    private static function expiration(): int
    {
        $expiration = filter_var($_ENV['JWT_EXPIRATION'] ?? getenv('JWT_EXPIRATION'), FILTER_VALIDATE_INT);

        return $expiration !== false && $expiration > 0 ? $expiration : 3600;
    }

    private static function refreshExpiration(): int
    {
        $expiration = filter_var($_ENV['JWT_REFRESH_EXPIRATION'] ?? getenv('JWT_REFRESH_EXPIRATION'), FILTER_VALIDATE_INT);

        return $expiration !== false && $expiration > 0 ? $expiration : 604800;
    }

    private static function secret(): string
    {
        $secret = (string) ($_ENV['JWT_SECRET'] ?? getenv('JWT_SECRET') ?: '');

        if (strlen($secret) < 32) {
            throw new \RuntimeException('JWT_SECRET debe tener al menos 32 caracteres.');
        }

        return $secret;
    }

    private static function issuer(): string
    {
        return (string) ($_ENV['JWT_ISSUER'] ?? getenv('JWT_ISSUER') ?: 'HorasProduccion');
    }

    private static function audience(): string
    {
        return (string) ($_ENV['JWT_AUDIENCE'] ?? getenv('JWT_AUDIENCE') ?: 'HorasProduccionClients');
    }

    private static function payload(array $user, string $type, int $expiration): array
    {
        $now = time();
        return [
            'iss'        => self::issuer(),
            'aud'        => self::audience(),
            'iat'        => $now,
            'nbf'        => $now,
            'exp'        => $now + $expiration,
            'jti'        => bin2hex(random_bytes(16)),
            'typ'        => $type,
            'idUsuario'  => $user['idUsuario'],
            'usuario'    => $user['Usuario'],
            'rol'        => $user['Rol'],
            'idEmpleado' => $user['idEmpleado'],
        ];
    }

    public static function generarToken(array $user): string
    {
        return JWT::encode(self::payload($user, self::ACCESS_TYPE, self::expiration()), self::secret(), self::ALGORITHM);
    }

    public static function generarRefreshToken(array $user): string
    {
        $token = JWT::encode(self::payload($user, self::REFRESH_TYPE, self::refreshExpiration()), self::secret(), self::ALGORITHM);
        self::registrarRefreshTokenForToken($token);

        return $token;
    }

    public static function validarToken(string $token, ?string $expectedType = self::ACCESS_TYPE): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key(self::secret(), self::ALGORITHM));
            $datos = (array) $decoded;

            if (
                ($datos['iss'] ?? null) !== self::issuer()
                || ($datos['aud'] ?? null) !== self::audience()
                || ($expectedType !== null && ($datos['typ'] ?? null) !== $expectedType)
                || !isset($datos['jti'], $datos['iat'], $datos['nbf'], $datos['exp'])
            ) {
                return null;
            }

            return $datos;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function registrarRefreshTokenForToken(string $token): void
    {
        $datos = self::validarToken($token, self::REFRESH_TYPE);
        if (!$datos) {
            throw new \RuntimeException('Refresh token inválido.');
        }
        $pdo = \Conexion::conectar();
        $stmt = $pdo->prepare(
            'INSERT INTO refresh_tokens (jti, token_hash, idUsuario, expires_at) VALUES (:jti, :token_hash, :idUsuario, FROM_UNIXTIME(:expires_at))'
        );
        $stmt->execute([
            ':jti' => $datos['jti'],
            ':token_hash' => hash('sha256', $token),
            ':idUsuario' => (int) $datos['idUsuario'],
            ':expires_at' => (int) $datos['exp'],
        ]);
    }

    public static function validarRefreshToken(string $token): ?array
    {
        $datos = self::validarToken($token, self::REFRESH_TYPE);
        if (!$datos) {
            return null;
        }
        $stmt = \Conexion::conectar()->prepare(
            'SELECT idUsuario FROM refresh_tokens WHERE jti = :jti AND token_hash = :token_hash AND revoked_at IS NULL AND expires_at > NOW() LIMIT 1'
        );
        $stmt->execute([':jti' => $datos['jti'], ':token_hash' => hash('sha256', $token)]);
        return $stmt->fetch() ? $datos : null;
    }

    public static function revocarRefreshToken(string $token): void
    {
        $datos = self::validarToken($token, self::REFRESH_TYPE);
        if (!$datos) {
            return;
        }
        $stmt = \Conexion::conectar()->prepare(
            'UPDATE refresh_tokens SET revoked_at = NOW() WHERE jti = :jti AND token_hash = :token_hash AND revoked_at IS NULL'
        );
        $stmt->execute([':jti' => $datos['jti'], ':token_hash' => hash('sha256', $token)]);
    }
}