<?php

declare(strict_types=1);

namespace App\Dashboard;

use App\Security\RoleGuard;

final class PageRegistry
{
    /**
     * @return array{view: string, roles: list<string>}
     */
    public static function resolve(?string $page): array
    {
        $pages = [
            'dashboard' => [
                'view' => __DIR__ . '/../../Views/dashboard/components/dashboard.php',
                'roles' => [],
            ],
            'areas' => [
                'view' => __DIR__ . '/../../Views/dashboard/components/areas.php',
                'roles' => ['Administrador', 'Desarrollo', 'Usuario TH', 'Usuario Documental'],
            ],
        ];

        $definition = $pages[$page ?: 'dashboard'] ?? $pages['dashboard'];

        if ($definition['roles'] !== [] && !RoleGuard::allows($definition['roles'])) {
            return [
                'view' => __DIR__ . '/../../Views/dashboard/components/forbidden.php',
                'roles' => [],
            ];
        }

        return $definition;
    }
}
