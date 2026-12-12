<?php

declare(strict_types=1);

namespace App\Security;

final class RoleGuard
{
    public static function currentRole(): string
    {
        return (string) ($_SESSION['role'] ?? $_ENV['DEFAULT_ROLE'] ?? 'Usuario Standard');
    }

    /** @param list<string> $allowedRoles */
    public static function allows(array $allowedRoles): bool
    {
        return in_array(self::currentRole(), $allowedRoles, true);
    }
}
