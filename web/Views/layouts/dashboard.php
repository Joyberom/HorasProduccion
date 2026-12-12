<?php

declare(strict_types=1);

$layoutVariables = get_defined_vars();

$appName = is_string($layoutVariables['appName'] ?? null) && $layoutVariables['appName'] !== ''
    ? $layoutVariables['appName']
    : (is_string($_ENV['APP_NAME'] ?? null) ? $_ENV['APP_NAME'] : 'Aplicación MVC');
$role = is_string($layoutVariables['role'] ?? null) && $layoutVariables['role'] !== ''
    ? $layoutVariables['role']
    : (is_string($_ENV['DEFAULT_ROLE'] ?? null) ? $_ENV['DEFAULT_ROLE'] : 'Usuario Standard');
$contentView = is_string($layoutVariables['contentView'] ?? null) && is_file($layoutVariables['contentView'])
    ? $layoutVariables['contentView']
    : __DIR__ . '/../dashboard/components/dashboard.php';
$page = is_array($layoutVariables['page'] ?? null)
    ? $layoutVariables['page']
    : ['view' => $contentView, 'roles' => []];
$canViewAreas = class_exists(\App\Security\RoleGuard::class)
    && \App\Security\RoleGuard::allows(['Administrador', 'Desarrollo', 'Usuario TH', 'Usuario Documental']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/Produccion/Views/assets/css/style.css">
    <link rel="stylesheet" href="/Produccion/Views/assets/css/style-preset.css">
    <link rel="stylesheet" href="/Produccion/Views/assets/fonts/tabler-icons.min.css">
</head>
<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
    <?php require __DIR__ . '/../dashboard/partials/sidebar.php'; ?>
    <?php require __DIR__ . '/../dashboard/partials/navbar.php'; ?>

    <main class="pc-container">
        <div class="pc-content">
            <?php require $contentView; ?>
        </div>
    </main>

    <?php require __DIR__ . '/../dashboard/partials/footer.php'; ?>
    <script src="/Produccion/Views/assets/js/plugins/bootstrap.min.js"></script>
    <script src="/Produccion/Views/assets/js/pcoded.js"></script>
</body>
</html>
