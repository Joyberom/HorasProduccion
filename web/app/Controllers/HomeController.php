<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;

final class HomeController
{
    public function index(Request $request): void
    {
        $appName = $_ENV['APP_NAME'] ?? 'Aplicación MVC';
        require __DIR__ . '/../../Views/home/index.php';
    }
}
