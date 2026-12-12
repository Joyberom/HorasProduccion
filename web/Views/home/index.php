<?php

declare(strict_types=1);

$appName = $appName ?? ($_ENV['APP_NAME'] ?? 'Aplicación MVC');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <main>
        <h1><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Aplicación PHP MVC lista para crecer.</p>
    </main>
</body>
</html>
