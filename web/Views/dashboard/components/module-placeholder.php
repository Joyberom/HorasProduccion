<?php
// Plantilla reutilizable para módulos cuyo contenido todavía no está definido.
$moduleVariables = get_defined_vars();
$moduleTitle = is_string($moduleVariables['moduleTitle'] ?? null) && $moduleVariables['moduleTitle'] !== ''
    ? $moduleVariables['moduleTitle']
    : 'Módulo';
?>
<section class="page-header">
  <h1 class="mb-1"><?= htmlspecialchars($moduleTitle, ENT_QUOTES, 'UTF-8') ?></h1>
  <!-- <p class="text-muted">Módulo preparado para futuras implementaciones.</p> -->
</section>

<section class="card">
  <div class="card-body">
    <div class="text-center py-5">
      <i class="ti ti-tool f-40 text-primary mb-3"></i>
      <h2 class="h4">Módulo <?= htmlspecialchars($moduleTitle, ENT_QUOTES, 'UTF-8') ?></h2>
      <p class="text-muted mb-0">Esta sección está lista para conectar su controlador, modelo y API.</p>
    </div>
  </div>
</section>
