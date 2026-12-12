<?php

declare(strict_types=1);

$novedadesCalendarMode = true;
$reportColumns = [
    ['key' => 'Operario', 'label' => 'Operario', 'aliases' => ['operario']],
    ['key' => 'Fecha', 'label' => 'Fecha', 'aliases' => ['fecha', 'FechaInicio', 'fechaInicio', 'fecha_inicio']],
    ['key' => 'idRegistroNovedad', 'label' => 'Registro', 'aliases' => ['IdRegistroNovedad', 'id_registro_novedad']],
    ['key' => 'Tipo', 'label' => 'Novedad', 'aliases' => ['tipo']],
    ['key' => 'Descripcion', 'label' => 'Descripción', 'aliases' => ['descripcion', 'Descripción']],
    ['key' => 'rango', 'label' => 'Rango', 'aliases' => ['Rango']],
    ['key' => 'Horas', 'label' => 'Horas', 'aliases' => ['horas']],
    ['key' => 'HorasPorDia', 'label' => 'Horas por día', 'aliases' => ['horasPorDia', 'horas_por_dia']],
    ['key' => 'HoraInicio', 'label' => 'Hora de inicio', 'aliases' => ['horaInicio', 'hora_inicio']],
    ['key' => 'HoraFin', 'label' => 'Hora de fin', 'aliases' => ['horaFin', 'hora_fin']],
    ['key' => 'Notas', 'label' => 'Notas', 'aliases' => ['notas']],
];
$reportDetails = [
    ['title' => 'Información de la novedad', 'fields' => [
        ['key' => 'idRegistroNovedad', 'label' => 'N.º de registro', 'aliases' => ['IdRegistroNovedad', 'id_registro_novedad']],
        ['key' => 'IdNovedad', 'label' => 'ID del tipo de novedad', 'aliases' => ['idNovedad', 'id_novedad']],
        ['key' => 'Tipo', 'label' => 'Tipo', 'aliases' => ['tipo']],
        ['key' => 'Descripcion', 'label' => 'Descripción', 'aliases' => ['descripcion', 'Descripción']],
        ['key' => 'rango', 'label' => 'Rango', 'aliases' => ['Rango']],
    ]],
    ['title' => 'Operario y fechas', 'fields' => [
        ['key' => 'idOperario', 'label' => 'ID del operario', 'aliases' => ['IdOperario', 'id_operario']],
        ['key' => 'Operario', 'label' => 'Operario', 'aliases' => ['operario']],
        ['key' => 'Fecha', 'label' => 'Fecha', 'aliases' => ['fecha']],
    ]],
    ['title' => 'Horas y notas', 'fields' => [
        ['key' => 'Horas', 'label' => 'Horas de permiso', 'aliases' => ['horas']],
        ['key' => 'HorasPorDia', 'label' => 'Horas laborales del día', 'aliases' => ['horasPorDia', 'horas_por_dia']],
        ['key' => 'HoraInicio', 'label' => 'Hora de inicio', 'aliases' => ['horaInicio', 'hora_inicio']],
        ['key' => 'HoraFin', 'label' => 'Hora de fin', 'aliases' => ['horaFin', 'hora_fin']],
        ['key' => 'Notas', 'label' => 'Notas', 'aliases' => ['notas']],
    ]],
    ['title' => 'Seguimiento', 'fields' => [
        ['key' => 'idSupervisor', 'label' => 'Usuario que creó la novedad', 'aliases' => [
            'IdSupervisor', 'id_supervisor', 'Supervisor', 'supervisor',
            'nombreUsuario', 'NombreUsuario',
            'idUsuario', 'IdUsuario', 'id_usuario', 'UsuarioRegistro', 'usuario_registro',
            'CreadoPor', 'creado_por', 'createdBy', 'created_by', 'idCreador', 'IdCreador',
            'creadorId', 'usuarioRegistroId', 'createdById', 'NombreSupervisor',
            'supervisorNombre', 'nombre_supervisor', 'nombreCreador', 'NombreCreador',
            'creadorNombre', 'usuarioRegistroNombre', 'UsuarioRegistroNombre',
            'createdByName', 'created_by_name'
        ]],
        ['key' => 'fecha_registro', 'label' => 'Fecha de creación', 'aliases' => ['fechaRegistro']],
        ['key' => 'ultima_actualizacion', 'label' => 'Última actualización', 'aliases' => ['ultimaActualizacion', 'updated_at']],
    ]],
];
?>
<section class="page-header">
    <h1 class="mb-1"><?= $novedadesCalendarMode ? 'Calendario novedades' : 'Reporte novedades' ?></h1>
</section>

<div id="reporte-novedades-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card">
    <div class="card-body">
        <form id="reporte-novedades-form" class="row g-3 align-items-end mb-3<?= $novedadesCalendarMode ? ' d-none' : '' ?>">
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label" for="reporte-novedades-start">Fecha inicial</label>
                <input id="reporte-novedades-start" name="fecha_inicio" class="form-control" type="text" placeholder="dd/mm/aaaa" inputmode="numeric" autocomplete="off">
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label" for="reporte-novedades-end">Fecha final</label>
                <input id="reporte-novedades-end" name="fecha_fin" class="form-control" type="text" placeholder="dd/mm/aaaa" inputmode="numeric" autocomplete="off">
            </div>
            <div class="col-12 col-lg-auto d-flex gap-2">
                <button class="btn btn-primary" type="submit">Buscar</button>
                <button id="reporte-novedades-clear" class="btn btn-warning" type="button">Limpiar</button>
            </div>
        </form>
        <div class="table-responsive<?= $novedadesCalendarMode ? ' d-none' : '' ?>">
            <table id="reporte-novedades-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr>
                        <?php foreach ($reportColumns as $column): ?>
                            <th><?= htmlspecialchars($column['label'], ENT_QUOTES, 'UTF-8') ?></th>
                        <?php endforeach; ?>
                        <th>Acciones</th>
                    </tr>
                </thead>
            </table>
        </div>
        <?php require __DIR__ . '/reportes-novedades-calendario.php'; ?>
    </div>
</section>

<style>
    #reporte-novedades-detail-modal .modal-header {
        align-items: flex-start;
        padding: 1rem 1.25rem;
    }

    #reporte-novedades-detail-subtitle {
        margin: .25rem 0 0;
        color: #748094;
        font-size: .85rem;
    }

    #reporte-novedades-detail-fields {
        padding: 1.25rem;
        background: #f7f9fc;
    }

    #reporte-novedades-detail-fields .card {
        overflow: hidden;
        border-color: #e5eaf1 !important;
        border-radius: .65rem;
        box-shadow: 0 .15rem .5rem rgba(28, 39, 60, .04);
    }

    #reporte-novedades-detail-fields .card-header {
        padding: .7rem 1rem;
        border-bottom-color: #e9edf3;
        background: #fff;
        color: #334155;
        font-size: .9rem;
        font-weight: 700;
    }

    #reporte-novedades-detail-fields .detail-item {
        min-width: 0;
    }

    #reporte-novedades-detail-fields .detail-label {
        margin-bottom: .3rem;
        color: #748094;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .045em;
        text-transform: uppercase;
    }

    #reporte-novedades-detail-fields .detail-value {
        color: #243044;
        font-size: .95rem;
        font-weight: 500;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    #reporte-novedades-detail-fields .detail-value.is-empty {
        color: #9aa3b2;
        font-weight: 400;
    }

    .reporte-novedades-hours-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        height: 38px;
        min-height: 38px;
        border: 1px solid #ced4da;
        background: #fff;
        color: #495057;
        font-weight: 400;
    }

    #reporte-novedades-create-form .reporte-novedades-hours-toggle,
    #reporte-novedades-edit-form .reporte-novedades-hours-toggle {
        border: 1px solid #ced4da;
        box-shadow: none;
    }

    #reporte-novedades-create-form .reporte-novedades-hours-toggle:hover,
    #reporte-novedades-edit-form .reporte-novedades-hours-toggle:hover {
        border-color: #adb5bd;
        background: #fff;
        color: #495057;
    }

    #reporte-novedades-create-form .reporte-novedades-hours-toggle:focus,
    #reporte-novedades-create-form .reporte-novedades-hours-toggle[aria-expanded="true"],
    #reporte-novedades-edit-form .reporte-novedades-hours-toggle:focus,
    #reporte-novedades-edit-form .reporte-novedades-hours-toggle[aria-expanded="true"] {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
    }

    #reporte-novedades-create-form .reporte-novedades-hours-toggle:disabled,
    #reporte-novedades-edit-form .reporte-novedades-hours-toggle:disabled {
        background: #e9ecef;
        color: #6c757d;
        opacity: 1;
    }

    #reporte-novedades-create-form .form-control:not(textarea):not(.visually-hidden),
    #reporte-novedades-create-form .form-select:not(.visually-hidden),
    #reporte-novedades-create-form .hm-select-toggle,
    #reporte-novedades-create-form .reporte-novedades-hours-toggle,
    #reporte-novedades-edit-form .form-control:not(textarea):not(.visually-hidden),
    #reporte-novedades-edit-form .form-select:not(.visually-hidden),
    #reporte-novedades-edit-form .hm-select-toggle,
    #reporte-novedades-edit-form .reporte-novedades-hours-toggle {
        height: 38px;
        min-height: 38px;
        box-sizing: border-box;
    }

    #reporte-novedades-create-form .modal-body,
    #reporte-novedades-edit-form .modal-body {
        padding: 1.5rem;
        row-gap: 1.25rem;
    }

    #reporte-novedades-create-form .modal-footer,
    #reporte-novedades-edit-form .modal-footer {
        display: flex;
        justify-content: flex-end;
    }

    #reporte-novedades-create-form .modal-footer .btn,
    #reporte-novedades-edit-form .modal-footer .btn {
        width: 120px;
        min-height: 40px;
        margin: 0;
    }

    #reporte-novedades-create-form .modal-footer .btn + .btn,
    #reporte-novedades-edit-form .modal-footer .btn + .btn {
        margin-left: 12px !important;
    }

    #reporte-novedades-create-form #reporte-novedades-create-notes,
    #reporte-novedades-edit-form #reporte-novedades-edit-notes {
        min-height: 220px;
    }

    .reporte-novedades-hours-menu {
        position: fixed !important;
        z-index: 1090;
        min-width: 0;
        transform: none !important;
        overflow: hidden;
        padding: .35rem !important;
        border: 1px solid #d9e0e7;
        border-radius: .5rem;
        background: #fff;
        box-shadow: 0 .5rem 1.25rem rgba(33, 37, 41, .16);
    }

    .reporte-novedades-hours-manual {
        padding: .35rem;
        border-bottom: 1px solid #e9ecef;
    }

    .reporte-novedades-hours-options {
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: #c4cbd3 transparent;
    }

    .reporte-novedades-hours-options .dropdown-item {
        min-height: 36px;
        padding: .45rem .7rem;
        border-radius: .3rem;
        color: #343a40;
        text-align: left;
    }

    .reporte-novedades-hours-options .dropdown-item:hover,
    .reporte-novedades-hours-options .dropdown-item:focus,
    .reporte-novedades-hours-options .dropdown-item.active {
        background: #eaf2ff;
        color: #0d6efd;
    }

    @media (min-width: 768px) {
        #reporte-novedades-create-form .reporte-novedades-form-date-column,
        #reporte-novedades-edit-form .reporte-novedades-form-date-column {
            flex: 0 0 25%;
            max-width: 25%;
        }

        #reporte-novedades-create-form .reporte-novedades-form-range-column,
        #reporte-novedades-edit-form .reporte-novedades-form-range-column {
            flex: 0 0 10%;
            max-width: 10%;
        }

        #reporte-novedades-create-form .reporte-novedades-form-hours-column,
        #reporte-novedades-edit-form .reporte-novedades-form-hours-column {
            flex: 0 0 20%;
            max-width: 20%;
        }

        #reporte-novedades-create-form .reporte-novedades-form-start-column,
        #reporte-novedades-edit-form .reporte-novedades-form-start-column {
            flex: 0 0 25%;
            max-width: 25%;
        }

        #reporte-novedades-create-form .reporte-novedades-form-end-column,
        #reporte-novedades-edit-form .reporte-novedades-form-end-column {
            flex: 0 0 20%;
            max-width: 20%;
        }
    }

    @media (max-width: 575.98px) {
        #reporte-novedades-create-form .modal-footer .btn,
        #reporte-novedades-edit-form .modal-footer .btn {
            flex: 1 1 0;
            width: auto;
        }
    }

    @media (max-width: 575.98px) {
        #reporte-novedades-detail-fields {
            padding: .85rem;
        }
    }
</style>

<div class="modal fade" id="reporte-novedades-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title h5 mb-0">Detalle de novedad</h2>
                    <p id="reporte-novedades-detail-subtitle" class="small text-muted mb-0"></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="reporte-novedades-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="reporte-novedades-edit-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form id="reporte-novedades-edit-form" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Editar novedad</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="reporte-novedades-edit-type-toggle">Tipo de novedad</label>
                    <div class="dropdown">
                        <button id="reporte-novedades-edit-type-toggle" class="btn btn-outline-secondary dropdown-toggle w-100 text-start hm-select-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-required="true">
                            <span id="reporte-novedades-edit-type-label" class="hm-select-label">Seleccione un tipo de novedad</span>
                        </button>
                        <div class="dropdown-menu w-100 p-2 hm-select-menu">
                            <input id="reporte-novedades-edit-type-search" class="form-control form-control-sm mb-2" type="search" placeholder="Buscar novedad..." autocomplete="off" aria-label="Buscar tipo de novedad">
                            <div id="reporte-novedades-edit-type-options" class="hm-select-options reporte-novedades-search-options" role="listbox" aria-label="Tipos de novedad"></div>
                        </div>
                    </div>
                    <select id="reporte-novedades-edit-type" class="visually-hidden" tabindex="-1" aria-hidden="true"></select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="reporte-novedades-edit-employee-toggle">Operario</label>
                    <div class="dropdown">
                        <button id="reporte-novedades-edit-employee-toggle" class="btn btn-outline-secondary dropdown-toggle w-100 text-start hm-select-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-required="true">
                            <span id="reporte-novedades-edit-employee-label" class="hm-select-label">Seleccione...</span>
                        </button>
                        <div class="dropdown-menu w-100 p-2 hm-select-menu">
                            <input id="reporte-novedades-edit-employee-search" class="form-control form-control-sm mb-2" type="search" placeholder="Buscar..." autocomplete="off" aria-label="Buscar operario">
                            <div id="reporte-novedades-edit-employee-options" class="hm-select-options reporte-novedades-search-options" role="listbox" aria-label="Operarios"></div>
                        </div>
                    </div>
                    <select id="reporte-novedades-edit-employee" class="visually-hidden" tabindex="-1" aria-hidden="true"></select>
                </div>
                <div class="col-12 reporte-novedades-form-date-column">
                    <label class="form-label" for="reporte-novedades-edit-date">Fecha</label>
                    <input id="reporte-novedades-edit-date" class="form-control" type="text" placeholder="Seleccione una fecha" autocomplete="off" readonly required>
                </div>
                <div class="col-12 reporte-novedades-form-range-column">
                    <label class="form-label" for="reporte-novedades-edit-range">Rango</label>
                    <input id="reporte-novedades-edit-range" class="form-control" type="text" readonly>
                </div>
                <div class="col-12 reporte-novedades-form-hours-column">
                    <label class="form-label" for="reporte-novedades-edit-hours-toggle">Horas novedad</label>
                    <div class="dropdown">
                        <button id="reporte-novedades-edit-hours-toggle" class="btn dropdown-toggle w-100 text-start reporte-novedades-hours-toggle" type="button" aria-expanded="false">
                            <span id="reporte-novedades-edit-hours-label">—</span>
                        </button>
                        <div id="reporte-novedades-edit-hours-menu" class="dropdown-menu reporte-novedades-hours-menu">
                            <div class="reporte-novedades-hours-manual">
                                <label class="visually-hidden" for="reporte-novedades-edit-hours-manual-input">Ingrese horas manualmente</label>
                                <div class="input-group input-group-sm">
                                    <input id="reporte-novedades-edit-hours-manual-input" class="form-control" type="number" min="0.01" max="24" step="0.01" placeholder="Horas (ej. 1.5)">
                                    <button id="reporte-novedades-edit-hours-manual-apply" class="btn btn-primary" type="button">Usar</button>
                                </div>
                            </div>
                            <div id="reporte-novedades-edit-hours-options" class="reporte-novedades-hours-options" role="listbox" aria-label="Duración en horas y minutos"></div>
                        </div>
                    </div>
                    <select id="reporte-novedades-edit-hours" class="visually-hidden" tabindex="-1" aria-hidden="true">
                        <option value="">Seleccione las horas</option>
                    </select>
                </div>
                <div class="col-6 reporte-novedades-form-start-column">
                    <label class="form-label" for="reporte-novedades-edit-start-time">Hora de inicio</label>
                    <select id="reporte-novedades-edit-start-time" class="form-select" disabled>
                        <option value="">Seleccione la hora</option>
                    </select>
                </div>
                <div class="col-6 reporte-novedades-form-end-column">
                    <label class="form-label" for="reporte-novedades-edit-end-time">Hora de fin</label>
                    <input id="reporte-novedades-edit-end-time" class="form-control" type="time" min="07:00" max="22:00">
                </div>
                <div class="col-md-6 d-none">
                    <label class="form-label" for="reporte-novedades-edit-hours-per-day">Horas por día</label>
                    <input id="reporte-novedades-edit-hours-per-day" class="form-control" type="number" step="any">
                </div>
                <div class="col-12">
                    <label class="form-label" for="reporte-novedades-edit-notes">Notas</label>
                    <textarea id="reporte-novedades-edit-notes" class="form-control" rows="3"></textarea>
                </div>
                <div id="reporte-novedades-edit-error" class="col-12 text-danger small d-none" role="alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php if ($novedadesCalendarMode): ?>
<div id="reporte-novedades-calendar-context-menu" class="d-none">
    <button id="reporte-novedades-calendar-create" type="button" class="btn btn-sm btn-primary">
        Crear novedad
    </button>
</div>
<?php endif; ?>

<?php if ($novedadesCalendarMode): ?>
<div class="modal fade" id="reporte-novedades-create-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form id="reporte-novedades-create-form" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Reportar novedad</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="reporte-novedades-create-type-toggle">Tipo de novedad</label>
                    <div class="dropdown">
                        <button id="reporte-novedades-create-type-toggle" class="btn btn-outline-secondary dropdown-toggle w-100 text-start hm-select-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-required="true">
                            <span id="reporte-novedades-create-type-label" class="hm-select-label">Seleccione un tipo de novedad</span>
                        </button>
                        <div class="dropdown-menu w-100 p-2 hm-select-menu">
                            <input id="reporte-novedades-create-type-search" class="form-control form-control-sm mb-2" type="search" placeholder="Buscar novedad..." autocomplete="off" aria-label="Buscar tipo de novedad">
                            <div id="reporte-novedades-create-type-options" class="hm-select-options reporte-novedades-search-options" role="listbox" aria-label="Tipos de novedad"></div>
                        </div>
                    </div>
                    <select id="reporte-novedades-create-type" class="visually-hidden" tabindex="-1" aria-hidden="true">
                        <option value="">Seleccione un tipo de novedad</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="reporte-novedades-create-employee-toggle">Operario</label>
                    <div class="dropdown">
                        <button id="reporte-novedades-create-employee-toggle" class="btn btn-outline-secondary dropdown-toggle w-100 text-start hm-select-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-required="true">
                            <span id="reporte-novedades-create-employee-label" class="hm-select-label">Seleccione...</span>
                        </button>
                        <div class="dropdown-menu w-100 p-2 hm-select-menu">
                            <input id="reporte-novedades-create-employee-search" class="form-control form-control-sm mb-2" type="search" placeholder="Buscar..." autocomplete="off" aria-label="Buscar operario">
                            <div id="reporte-novedades-create-employee-options" class="hm-select-options reporte-novedades-search-options" role="listbox" aria-label="Operarios"></div>
                        </div>
                    </div>
                    <select id="reporte-novedades-create-employee" class="visually-hidden" tabindex="-1" aria-hidden="true">
                        <option value="">Seleccione...</option>
                    </select>
                </div>
                <div class="col-12 reporte-novedades-form-date-column">
                    <label class="form-label" for="reporte-novedades-create-date">Fecha</label>
                    <input id="reporte-novedades-create-date" class="form-control" type="text" placeholder="Seleccione una fecha" autocomplete="off" readonly required>
                </div>
                <div class="col-12 reporte-novedades-form-range-column">
                    <label class="form-label" for="reporte-novedades-create-range">Rango</label>
                    <input id="reporte-novedades-create-range" class="form-control" type="text" readonly>
                </div>
                <div class="col-12 reporte-novedades-form-hours-column">
                    <label class="form-label" for="reporte-novedades-create-hours-toggle">Horas novedad</label>
                    <div class="dropdown">
                        <button id="reporte-novedades-create-hours-toggle" class="btn dropdown-toggle w-100 text-start reporte-novedades-hours-toggle" type="button" aria-expanded="false">
                            <span id="reporte-novedades-create-hours-label">—</span>
                        </button>
                        <div id="reporte-novedades-create-hours-menu" class="dropdown-menu reporte-novedades-hours-menu">
                            <div class="reporte-novedades-hours-manual">
                                <label class="visually-hidden" for="reporte-novedades-create-hours-manual-input">Ingrese horas manualmente</label>
                                <div class="input-group input-group-sm">
                                    <input id="reporte-novedades-create-hours-manual-input" class="form-control" type="number" min="0.01" max="24" step="0.01" placeholder="Horas (ej. 1.5)">
                                    <button id="reporte-novedades-create-hours-manual-apply" class="btn btn-primary" type="button">Usar</button>
                                </div>
                            </div>
                            <div id="reporte-novedades-create-hours-options" class="reporte-novedades-hours-options" role="listbox" aria-label="Duración en horas y minutos"></div>
                        </div>
                    </div>
                    <select id="reporte-novedades-create-hours" class="visually-hidden" tabindex="-1" aria-hidden="true">
                        <option value="">Seleccione las horas</option>
                    </select>
                </div>
                <div class="col-6 reporte-novedades-form-start-column">
                    <label class="form-label" for="reporte-novedades-create-start-time">Hora de inicio</label>
                    <select id="reporte-novedades-create-start-time" class="form-select" disabled>
                        <option value="">Seleccione la hora</option>
                    </select>
                </div>
                <div class="col-6 reporte-novedades-form-end-column">
                    <label class="form-label" for="reporte-novedades-create-end-time">Hora de fin</label>
                    <input id="reporte-novedades-create-end-time" class="form-control" type="time" readonly>
                </div>
                <div class="col-12">
                    <label class="form-label" for="reporte-novedades-create-notes">Notas</label>
                    <textarea id="reporte-novedades-create-notes" class="form-control" rows="3"></textarea>
                </div>
                <div id="reporte-novedades-create-error" class="col-12 text-danger small d-none" role="alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
    window.reporteNovedadesConfig = <?= json_encode(
    ['endpoint' => '/Produccion/api/novedades', 'catalogEndpoint' => '/Produccion/api/catalogo-novedades', 'schedulesEndpoint' => '/Produccion/api/horarios-laborales', 'holidaysEndpoint' => '/Produccion/api/festivos', 'employeesEndpoint' => '/Produccion/api/parametros/empleados', 'allEmployeesEndpoint' => '/Produccion/api/empleados', 'authEndpoint' => '/Produccion/api/auth/me', 'responseKeys' => ['novedades', 'data', 'rows'], 'columns' => $reportColumns, 'detailGroups' => $reportDetails, 'calendarMode' => $novedadesCalendarMode, 'allowCalendarManagement' => $novedadesCalendarMode],
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
    ) ?>;
</script>
<script>
(() => {
    'use strict';
    const config = window.reporteNovedadesConfig;
    const form = document.getElementById('reporte-novedades-form');
    const startInput = document.getElementById('reporte-novedades-start');
    const endInput = document.getElementById('reporte-novedades-end');
    const errorBox = document.getElementById('reporte-novedades-error');
    const table = $('#reporte-novedades-table');
    const calendarContainer = document.getElementById('reporte-novedades-calendar-container');
    const calendarElement = document.getElementById('reporte-novedades-calendar');
    const omitCalisteniaCheckbox = document.getElementById('reporte-novedades-calendar-omit-calistenia');
    const detailFields = document.getElementById('reporte-novedades-detail-fields');
    const detailSubtitle = document.getElementById('reporte-novedades-detail-subtitle');
    const detailModalElement = document.getElementById('reporte-novedades-detail-modal');
    const detailModal = bootstrap.Modal.getOrCreateInstance(detailModalElement);
    const editForm = document.getElementById('reporte-novedades-edit-form');
    const editModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('reporte-novedades-edit-modal'));
    const editType = document.getElementById('reporte-novedades-edit-type');
    const editTypeToggle = document.getElementById('reporte-novedades-edit-type-toggle');
    const editTypeLabel = document.getElementById('reporte-novedades-edit-type-label');
    const editTypeSearch = document.getElementById('reporte-novedades-edit-type-search');
    const editTypeOptions = document.getElementById('reporte-novedades-edit-type-options');
    const editEmployee = document.getElementById('reporte-novedades-edit-employee');
    const editEmployeeToggle = document.getElementById('reporte-novedades-edit-employee-toggle');
    const editEmployeeLabel = document.getElementById('reporte-novedades-edit-employee-label');
    const editEmployeeSearch = document.getElementById('reporte-novedades-edit-employee-search');
    const editEmployeeOptions = document.getElementById('reporte-novedades-edit-employee-options');
    const editDate = document.getElementById('reporte-novedades-edit-date');
    const editDatePicker = new Datepicker(editDate, {
        format: 'dd/mm/yyyy',
        maxNumberOfDates: 1,
        autohide: true
    });
    const editRange = document.getElementById('reporte-novedades-edit-range');
    const editHours = document.getElementById('reporte-novedades-edit-hours');
    const editHoursToggle = document.getElementById('reporte-novedades-edit-hours-toggle');
    const editHoursLabel = document.getElementById('reporte-novedades-edit-hours-label');
    const editHoursMenu = document.getElementById('reporte-novedades-edit-hours-menu');
    const editHoursOptions = document.getElementById('reporte-novedades-edit-hours-options');
    const editHoursManual = document.getElementById('reporte-novedades-edit-hours-manual-input');
    const editHoursManualApply = document.getElementById('reporte-novedades-edit-hours-manual-apply');
    const editHoursPerDay = document.getElementById('reporte-novedades-edit-hours-per-day');
    const editStartTime = document.getElementById('reporte-novedades-edit-start-time');
    const editEndTime = document.getElementById('reporte-novedades-edit-end-time');
    const editNotes = document.getElementById('reporte-novedades-edit-notes');
    const editError = document.getElementById('reporte-novedades-edit-error');
    const createForm = document.getElementById('reporte-novedades-create-form');
    const createModalElement = document.getElementById('reporte-novedades-create-modal');
    const createModal = createModalElement ? bootstrap.Modal.getOrCreateInstance(createModalElement) : null;
    const createType = document.getElementById('reporte-novedades-create-type');
    const createTypeToggle = document.getElementById('reporte-novedades-create-type-toggle');
    const createTypeLabel = document.getElementById('reporte-novedades-create-type-label');
    const createTypeSearch = document.getElementById('reporte-novedades-create-type-search');
    const createTypeOptions = document.getElementById('reporte-novedades-create-type-options');
    const createEmployee = document.getElementById('reporte-novedades-create-employee');
    const createEmployeeToggle = document.getElementById('reporte-novedades-create-employee-toggle');
    const createEmployeeLabel = document.getElementById('reporte-novedades-create-employee-label');
    const createEmployeeSearch = document.getElementById('reporte-novedades-create-employee-search');
    const createEmployeeOptions = document.getElementById('reporte-novedades-create-employee-options');
    const createDate = document.getElementById('reporte-novedades-create-date');
    const createDatePicker = createDate ? new Datepicker(createDate, {
        format: 'dd/mm/yyyy',
        maxNumberOfDates: 1,
        autohide: true
    }) : null;
    const createRange = document.getElementById('reporte-novedades-create-range');
    const createHours = document.getElementById('reporte-novedades-create-hours');
    const createHoursToggle = document.getElementById('reporte-novedades-create-hours-toggle');
    const createHoursLabel = document.getElementById('reporte-novedades-create-hours-label');
    const createHoursMenu = document.getElementById('reporte-novedades-create-hours-menu');
    const createHoursOptions = document.getElementById('reporte-novedades-create-hours-options');
    const createHoursManual = document.getElementById('reporte-novedades-create-hours-manual-input');
    const createHoursManualApply = document.getElementById('reporte-novedades-create-hours-manual-apply');
    const createStartTime = document.getElementById('reporte-novedades-create-start-time');
    const createEndTime = document.getElementById('reporte-novedades-create-end-time');
    const createNotes = document.getElementById('reporte-novedades-create-notes');
    const createError = document.getElementById('reporte-novedades-create-error');
    const calendarContextMenu = document.getElementById('reporte-novedades-calendar-context-menu');
    const calendarCreateButton = document.getElementById('reporte-novedades-calendar-create');
    const canManageNovelties = () => config.allowCalendarManagement && ['desarrollo', 'administrador', 'talentohumano', 'ssta', 'supervisor'].includes(normalize(
        document.body.dataset.userRole || localStorage.getItem('rol') || localStorage.getItem('role') || ''
    ));
    let tableApi;
    let calendarApi;
    let showingCalendar = config.calendarMode;
    let loadedRows = [];
    let editingRow = null;
    let editInitialValues = null;
    let supervisorIdentityPromise = null;
    let activeSupervisor = { id: '', name: '' };
    let createCatalogRows = [];
    let editCatalogRows = [];
    let createEmployeeRows = [];
    let createHolidayDates = new Set();
    let calendarHolidayPromise = null;
    let calendarCreateDate = '';
    let calendarHasLoadedView = false;
    let lastCalendarQueryRange = '';
    let createHoursDropdown;
    let editHoursDropdown;
    let syncCreateTypePicker;
    let syncCreateEmployeePicker;
    let syncEditTypePicker;
    let syncEditEmployeePicker;
    const noveltyColors = new Map();
    let scheduleRows = null;
    const noveltyColorPalette = [
        '#2563eb', '#dc2626', '#059669', '#9333ea', '#ea580c',
        '#0891b2', '#be123c', '#4d7c0f', '#7c3aed', '#0f766e',
        '#c2410c', '#1d4ed8', '#a21caf', '#15803d', '#b45309',
        '#0369a1', '#9f1239', '#4338ca', '#047857', '#a16207',
        '#6d28d9', '#0e7490', '#c026d3', '#65a30d'
    ];
    const normalize = (value) => String(value).toLowerCase().replace(/[^a-z0-9]/g, '');
    function toIsoDate(value) {
        const date = String(value || '').trim().split(/[T ]/, 1)[0];
        let match = date.match(/^(\d{4})-(\d{1,2})-(\d{1,2})$/);
        let year;
        let month;
        let day;
        if (match) {
            [, year, month, day] = match;
            month = month.padStart(2, '0');
            day = day.padStart(2, '0');
        } else {
            match = date.match(/^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$/);
            if (!match) return '';
            day = match[1].padStart(2, '0');
            month = match[2].padStart(2, '0');
            year = match[3];
        }
        const parsed = new Date(Number(year), Number(month) - 1, Number(day));
        if (parsed.getFullYear() !== Number(year) || parsed.getMonth() !== Number(month) - 1 || parsed.getDate() !== Number(day)) return '';
        return `${year}-${month}-${day}`;
    }
    function setDatePickerDate(datePicker, value) {
        if (!datePicker) return;
        const isoDate = toIsoDate(value);
        if (!isoDate) {
            datePicker.setDate({ clear: true });
            return;
        }
        const [year, month, day] = isoDate.split('-').map(Number);
        datePicker.setDate(new Date(year, month - 1, day));
    }
    const formatDate = (value) => {
        const isoDate = toIsoDate(value);
        if (!isoDate) return String(value || '');
        const [year, month, day] = isoDate.split('-');
        return `${day}/${month}/${year}`;
    };
    const formatDateTime = (value) => {
        const text = String(value || '');
        const date = formatDate(text);
        const time = text.match(/[T ](\d{2}:\d{2}(?::\d{2})?)/);
        return time ? `${date} ${time[1]}` : date;
    };
    const valueFrom = (row, field) => {
        const keys = [field.key, ...(field.aliases || [])].map(normalize);
        const key = Object.keys(row || {}).find((candidate) => keys.includes(normalize(candidate)));
        return key === undefined ? '' : row[key];
    };
    const rowValue = (row, aliases) => valueFrom(row, { key: aliases[0], aliases: aliases.slice(1) });
    const isEmail = (value) => String(value || '').includes('@');
    const creatorIdAliases = [
        'idSupervisor', 'IdSupervisor', 'id_supervisor', 'idEmpleado', 'IdEmpleado', 'id_empleado',
        'idUsuario', 'IdUsuario', 'id_usuario', 'idCreador', 'IdCreador', 'creadorId',
        'usuarioRegistroId', 'createdById'
    ];
    const creatorNameAliases = [
        'nombreUsuario', 'NombreUsuario', 'NombreSupervisor', 'supervisorNombre', 'nombre_supervisor', 'nombreCreador',
        'NombreCreador', 'creadorNombre', 'usuarioRegistroNombre', 'UsuarioRegistroNombre',
        'createdByName', 'created_by_name', 'Supervisor', 'supervisor', 'CreadoPor',
        'creado_por', 'UsuarioRegistro', 'usuario_registro', 'createdBy', 'created_by'
    ];
    const employeeIdAliases = [
        'Cedula', 'cedula', 'idEmpleado', 'IdEmpleado', 'id_empleado',
        'idOperario', 'IdOperario', 'Documento', 'documento', 'identificacion',
        'identificación', 'NumeroDocumento', 'numero_documento', 'NumeroIdentificacion',
        'numero_identificacion', 'idPersonal', 'IdPersonal', 'CodigoEmpleado', 'codigo_empleado'
    ];
    const noveltyEmployeeIdAliases = [
        'idOperario', 'IdOperario', 'id_operario', 'Cedula', 'cedula',
        'idEmpleado', 'IdEmpleado', 'id_empleado', 'Documento', 'documento',
        'identificacion', 'identificación', 'NumeroDocumento', 'numero_documento',
        'NumeroIdentificacion', 'numero_identificacion', 'idPersonal', 'IdPersonal',
        'CodigoEmpleado', 'codigo_empleado'
    ];
    const employeeLoginAliases = [
        'Usuario', 'usuario', 'username', 'userName', 'login', 'loginUsuario',
        'usuarioRed', 'UsuarioRed', 'codigoUsuario', 'cuenta'
    ];
    const employeeNameAliases = [
        'Nombres', 'nombres', 'Nombre', 'nombre', 'NombreCompleto', 'nombre_completo',
        'NombreEmpleado', 'nombre_empleado', 'NombrePersona', 'nombre_persona'
    ];
    const normalizeIdentifier = (value) => String(value || '').replace(/\D/g, '').replace(/^0+(?=\d)/, '');
    function employeeFullName(employee) {
        const fullName = rowValue(employee, employeeNameAliases);
        if (fullName && !isEmail(fullName) && !/^\d+$/.test(String(fullName).trim())) return String(fullName).trim();
        const parts = [
            'PrimerNombre', 'primer_nombre', 'SegundoNombre', 'segundo_nombre',
            'Nombres', 'nombres', 'PrimerApellido', 'primer_apellido',
            'SegundoApellido', 'segundo_apellido', 'Apellidos', 'apellidos'
        ].map((key) => rowValue(employee, [key])).filter(Boolean);
        return parts.join(' ').trim();
    }
    function employeeMatchesIdentifier(employee, identifier) {
        const target = normalizeIdentifier(identifier);
        if (!target) return false;
        return employeeIdAliases.some((key) => {
            const value = rowValue(employee, [key]);
            return value !== null && value !== undefined && value !== ''
                && normalizeIdentifier(value) === target;
        });
    }
    function employeeRowsFrom(payload) {
        const knownKeys = new Set([
            'empleados', 'empleado', 'personal', 'personales', 'data', 'rows',
            'result', 'results', 'resultado', 'parametros', 'catalogo'
        ]);
        const findRows = (value, depth = 0) => {
            if (Array.isArray(value)) {
                if (value.some((item) => item && typeof item === 'object' && !Array.isArray(item))) return value;
                for (const item of value) {
                    const rows = findRows(item, depth + 1);
                    if (rows) return rows;
                }
                return null;
            }
            if (!value || typeof value !== 'object' || depth > 4) return null;
            for (const [key, nested] of Object.entries(value)) {
                if (!knownKeys.has(normalize(key))) continue;
                const rows = findRows(nested, depth + 1);
                if (rows) return rows;
            }
            for (const nested of Object.values(value)) {
                const rows = findRows(nested, depth + 1);
                if (rows) return rows;
            }
            return null;
        };
        return findRows(payload);
    }
    async function getEmployeesForSupervisor() {
        if (!supervisorIdentityPromise) {
            supervisorIdentityPromise = Promise.allSettled([
                config.employeesEndpoint,
                config.allEmployeesEndpoint
            ].map(async (endpoint) => {
                const response = await fetch(endpoint, {
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' }
                });
                const payload = await response.json();
                if (!response.ok || payload.success === false) {
                    throw new Error(payload.message || payload.error || `No fue posible consultar ${endpoint}.`);
                }
                const employees = employeeRowsFrom(payload);
                if (!employees) throw new Error(`La respuesta de ${endpoint} no contiene una lista de empleados.`);
                return employees;
            })).then((results) => {
                const employeeLists = results
                    .filter((result) => result.status === 'fulfilled')
                    .map((result) => result.value);
                if (!employeeLists.length) {
                    const failures = results
                        .filter((result) => result.status === 'rejected')
                        .map((result) => result.reason instanceof Error ? result.reason.message : String(result.reason));
                    throw new Error(failures.join(' '));
                }
                return employeeLists.reduce((all, employees) => all.concat(employees), []);
            }).catch((error) => {
                supervisorIdentityPromise = null;
                throw error;
            });
            supervisorIdentityPromise = Promise.allSettled([
                supervisorIdentityPromise,
                fetch(config.authEndpoint, {
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' }
                }).then(async (response) => {
                    const payload = await response.json();
                    if (!response.ok || payload.success === false) {
                        throw new Error(payload.message || payload.error || 'No fue posible consultar el usuario activo.');
                    }
                    return payload.usuario || payload;
                })
            ]).then(([employeesResult, authResult]) => {
                if (employeesResult.status === 'rejected') throw employeesResult.reason;
                if (authResult.status === 'fulfilled') {
                    const authUser = authResult.value;
                    const id = rowValue(authUser, ['idEmpleado', 'IdEmpleado', 'id_empleado', 'Cedula', 'cedula']);
                    const name = rowValue(authUser, ['nombreCompleto', 'nombre_completo', 'Nombres', 'nombres', 'Nombre', 'nombre']);
                    activeSupervisor = {
                        id: normalizeIdentifier(id),
                        name: name && !isEmail(name) ? String(name).trim() : ''
                    };
                }
                return employeesResult.value;
            }).catch((error) => {
                supervisorIdentityPromise = null;
                throw error;
            });
        }
        return supervisorIdentityPromise;
    }
    async function supervisorName(row) {
        const directName = rowValue(row, [
            'nombreUsuario', 'NombreUsuario', 'NombreSupervisor', 'supervisorNombre', 'nombre_supervisor',
            'nombreCreador', 'NombreCreador', 'creadorNombre', 'usuarioRegistroNombre',
            'UsuarioRegistroNombre', 'createdByName', 'created_by_name', 'Supervisor', 'supervisor'
        ]);
        const rawSupervisorId = rowValue(row, ['idSupervisor', 'IdSupervisor', 'id_supervisor']);
        const rawCreatorId = rawSupervisorId || rowValue(row, creatorIdAliases);
        const rawCreatorName = rowValue(row, creatorNameAliases);
        const rawCreator = rawCreatorId || rawCreatorName || directName;
        const nestedCreator = rawCreator && typeof rawCreator === 'object' ? rawCreator : null;
        const nestedName = nestedCreator && rowValue(nestedCreator, [
            'Nombre', 'nombre', 'Nombres', 'nombres', 'name', 'displayName'
        ]);
        if (nestedName && !isEmail(nestedName)) return String(nestedName).trim();
        if (directName && !isEmail(directName) && !/^\d+$/.test(String(directName).trim())) {
            return String(directName).trim();
        }
        const creatorId = nestedCreator
            ? rowValue(nestedCreator, [...employeeIdAliases, ...employeeLoginAliases, 'id', 'Id'])
            : rawCreatorId;
        const creatorName = nestedCreator
            ? rowValue(nestedCreator, employeeNameAliases)
            : rawCreatorName || (!rawCreatorId ? rawCreator : '');

        const hasLookup = Boolean(creatorId || creatorName || (directName && !isEmail(directName)));
        if (hasLookup) {
            const employees = await getEmployeesForSupervisor();
            const lookups = [creatorId, creatorName, directName]
                .filter((value) => value && !isEmail(value))
                .map((value) => String(value).trim().toLowerCase());
            const matchedEmployee = employees.find((employee) => {
                const fullName = employeeFullName(employee);
                if (!fullName) return false;
                const logins = employeeLoginAliases
                    .map((key) => rowValue(employee, [key]))
                    .filter((value) => value && !isEmail(value));
                const names = [...employeeNameAliases.map((key) => rowValue(employee, [key])), fullName].filter(Boolean);
                return employeeMatchesIdentifier(employee, creatorId)
                    || [...logins, ...names].some((value) => lookups.includes(String(value).trim().toLowerCase()));
            });
            const matchedName = matchedEmployee && employeeFullName(matchedEmployee);
            if (matchedName && !isEmail(matchedName)) return String(matchedName).trim();
        }
        if (creatorId && activeSupervisor.id
            && normalizeIdentifier(creatorId) === activeSupervisor.id
            && activeSupervisor.name) {
            return activeSupervisor.name;
        }
        return creatorId || creatorName || directName ? 'Nombre no disponible' : 'No registrado en la novedad';
    }
    const showError = (message) => {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    };
    function rowsFrom(payload) {
        if (Array.isArray(payload)) return payload;
        for (const key of config.responseKeys) if (Array.isArray(payload && payload[key])) return payload[key];
        throw new Error('La respuesta del API no contiene la lista de novedades esperada.');
    }
    function rowsFromKeys(payload, keys, label) {
        if (Array.isArray(payload)) return payload;
        for (const key of keys) if (Array.isArray(payload && payload[key])) return payload[key];
        throw new Error(`La respuesta del API no contiene la lista de ${label} esperada.`);
    }
    function noveltyId(row) {
        return rowValue(row || {}, [
            'idRegistroNovedad', 'IdRegistroNovedad', 'id_registro_novedad',
            'insertId', 'insert_id'
        ]);
    }
    function findMutationRow(payload, depth = 0) {
        if (!payload || typeof payload !== 'object' || depth > 4) return null;
        if (!Array.isArray(payload) && noveltyId(payload) !== '') return payload;
        const values = Array.isArray(payload) ? payload : Object.values(payload);
        for (const value of values) {
            const row = findMutationRow(value, depth + 1);
            if (row) return row;
        }
        return null;
    }
    async function resolveCreatedRow(responsePayload, submittedRow) {
        const responseRow = findMutationRow(responsePayload);
        let createdRow = { ...submittedRow, ...(responseRow || {}) };
        if (noveltyId(createdRow) === '') {
            const date = toIsoDate(submittedRow.Fecha);
            const params = new URLSearchParams({ fecha_inicio: date, fecha_fin: date });
            const response = await fetch(`${config.endpoint}?${params}`, {
                credentials: 'same-origin',
                headers: { Accept: 'application/json' }
            });
            const payload = await response.json();
            if (!response.ok || payload.success === false) {
                throw new Error(payload.message || payload.error || 'La novedad se guardó, pero no se pudo actualizar el calendario.');
            }
            const currentIds = new Set(loadedRows.map((row) => String(noveltyId(row))).filter(Boolean));
            const candidates = rowsFrom(payload).filter((row) =>
                !currentIds.has(String(noveltyId(row)))
                && toIsoDate(rowValue(row, ['Fecha', 'fecha'])) === date
                && String(rowValue(row, ['IdNovedad', 'idNovedad', 'id_novedad'])) === String(submittedRow.IdNovedad)
                && normalizeIdentifier(rowValue(row, noveltyEmployeeIdAliases)) === normalizeIdentifier(submittedRow.idOperario)
                && String(rowValue(row, ['HoraInicio', 'horaInicio', 'hora_inicio']) || '').slice(0, 5) === submittedRow.HoraInicio
                && String(rowValue(row, ['HoraFin', 'horaFin', 'hora_fin']) || '').slice(0, 5) === submittedRow.HoraFin
                && String(rowValue(row, ['Notas', 'notas']) || '') === String(submittedRow.Notas || '')
            );
            if (!candidates.length) {
                throw new Error('La novedad se guardó, pero no fue posible identificarla para actualizar el calendario.');
            }
            createdRow = { ...submittedRow, ...candidates[candidates.length - 1] };
        }
        return createdRow;
    }
    async function fetchRows(endpoint, keys, label) {
        const response = await fetch(endpoint, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        });
        const payload = await response.json();
        if (!response.ok || payload.success === false) {
            throw new Error(payload.message || payload.error || `No fue posible consultar ${label}.`);
        }
        return rowsFromKeys(payload, keys, label);
    }
    function loadCalendarHolidays() {
        if (!calendarHolidayPromise) {
            calendarHolidayPromise = fetchRows(config.holidaysEndpoint, ['festivos', 'data', 'rows'], 'festivos')
                .then((holidays) => {
                    createHolidayDates = new Set(holidays
                        .map((holiday) => toIsoDate(rowValue(holiday, ['Fecha', 'fecha'])))
                        .filter(Boolean));
                    if (calendarApi) calendarApi.render();
                })
                .catch((error) => {
                    calendarHolidayPromise = null;
                    throw error;
                });
        }
        return calendarHolidayPromise;
    }
    function setupSearchableSelect(select, toggle, label, search, options, placeholder) {
        const dropdown = bootstrap.Dropdown.getOrCreateInstance(toggle);
        const renderOptions = () => {
            const query = normalize(search.value.trim());
            const matches = Array.from(select.options).filter((option) =>
                option.value
                && (!query || normalize(`${option.textContent || ''} ${option.value}`).includes(query))
            );
            options.replaceChildren();
            matches.forEach((option) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = `dropdown-item text-wrap${option.value === select.value ? ' active' : ''}`;
                button.setAttribute('role', 'option');
                button.setAttribute('aria-selected', String(option.value === select.value));
                button.textContent = option.textContent;
                button.addEventListener('mousedown', (event) => event.preventDefault());
                button.addEventListener('click', (event) => {
                    event.preventDefault();
                    select.value = option.value;
                    label.textContent = option.textContent;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    search.value = '';
                    dropdown.hide();
                });
                options.append(button);
            });
            if (!matches.length) {
                const empty = document.createElement('span');
                empty.className = 'dropdown-item-text text-muted';
                empty.textContent = 'Sin resultados';
                options.append(empty);
            }
        };
        const sync = () => {
            const selectedOption = select.selectedOptions[0];
            label.textContent = selectedOption && selectedOption.value
                ? selectedOption.textContent
                : placeholder;
            toggle.disabled = select.disabled;
            search.value = '';
            renderOptions();
        };
        search.addEventListener('input', renderOptions);
        toggle.addEventListener('shown.bs.dropdown', () => {
            search.value = '';
            renderOptions();
            search.focus();
        });
        select.addEventListener('change', sync);
        sync();
        return sync;
    }
    async function loadCreateOptions() {
        const [noveltyTypes, employees] = await Promise.all([
            fetchRows(config.catalogEndpoint, ['catalogo_novedades', 'catalogoNovedades', 'novedades', 'data', 'rows'], 'tipos de novedad'),
            fetchRows(config.employeesEndpoint, ['empleados', 'empleado', 'personal', 'personales', 'data', 'rows'], 'operarios')
        ]);
        await loadCalendarHolidays();
        createCatalogRows = noveltyTypes;
        createEmployeeRows = employees;
        createType.replaceChildren(new Option('Seleccione un tipo de novedad', ''));
        createCatalogRows.forEach((item) => {
            const id = rowValue(item, ['IdNovedad', 'idNovedad', 'id_novedad']);
            const label = rowValue(item, ['Tipo', 'tipo']);
            if (id !== '' && label !== '') createType.add(new Option(String(label), String(id)));
        });
        createEmployee.replaceChildren(new Option('Seleccione...', ''));
        const employeesById = new Map();
        createEmployeeRows.forEach((employee) => {
            const status = normalize(rowValue(employee, ['Estado', 'estado', 'status']));
            if (status && !['activo', '1', 'true', 'si', 'yes'].includes(status)) return;
            const id = rowValue(employee, employeeIdAliases);
            const name = employeeFullName(employee);
            if (id !== '' && name) employeesById.set(String(id), String(name));
        });
        employeesById.forEach((name, id) => createEmployee.add(new Option(name, id)));
        syncCreateTypePicker();
        syncCreateEmployeePicker();
    }
    function createUsesWorkdayHours() {
        const selectedType = createCatalogRows.find((item) =>
            String(rowValue(item, ['IdNovedad', 'idNovedad', 'id_novedad'])) === createType.value
        );
        const range = String(rowValue(selectedType || {}, ['rango', 'Rango']) || '').trim().toUpperCase();
        createRange.value = range;
        return range === 'SI' || range === 'COMPLETO';
    }
    function createScheduleForDate(date) {
        if (!scheduleRows) return null;
        const [year, month, day] = date.split('-').map(Number);
        const weekday = new Date(year, month - 1, day).getDay();
        return scheduleRows.find((item) =>
            Number(rowValue(item, ['DiaSemana', 'DíaSemana', 'dia_semana', 'diaSemana'])) === weekday
        ) || null;
    }
    function scheduleTimeValue(schedule, aliases) {
        const match = String(rowValue(schedule || {}, aliases) || '').match(/^(\d{1,2}):(\d{2})(?::\d{2})?$/);
        if (!match || Number(match[1]) > 23 || Number(match[2]) > 59) return '';
        return `${String(Number(match[1])).padStart(2, '0')}:${match[2]}`;
    }
    function populateStartTimeOptions(select) {
        const minutes = ['00', '10', '15', '30', '45'];
        for (let hour = 7; hour <= 17; hour += 1) {
            const availableMinutes = hour === 17 ? ['00'] : minutes;
            availableMinutes.forEach((minute) => {
                const time = `${String(hour).padStart(2, '0')}:${minute}`;
                select.add(new Option(time, time));
            });
        }
    }
    function setStartTimeValue(select, value) {
        const time = scheduleTimeValue({ Hora: value }, ['Hora']);
        if (time && !Array.from(select.options).some((option) => option.value === time)) {
            select.add(new Option(time, time));
        }
        select.value = time;
    }
    function createWorkdayHours(schedule) {
        const start = scheduleTimeValue(schedule, ['Entrada', 'entrada']);
        const end = scheduleTimeValue(schedule, ['Salida', 'salida']);
        const lunchValue = rowValue(schedule || {}, ['AlmuerzoMinutos', 'almuerzoMinutos', 'almuerzo_minutos']);
        const lunch = Number(lunchValue);
        if (!start || !end || lunchValue === '' || lunchValue === null || !Number.isFinite(lunch) || lunch < 0) return null;
        const [startHour, startMinute] = start.split(':').map(Number);
        const [endHour, endMinute] = end.split(':').map(Number);
        const duration = (endHour * 60 + endMinute - startHour * 60 - startMinute - lunch) / 60;
        return duration > 0 ? Math.round(duration * 100) / 100 : null;
    }
    function hoursOptionLabel(value) {
        const hours = Number(value);
        const minutes = Math.round(hours * 60);
        if (hours > 0 && hours < 1 && [10, 15, 30, 45].includes(minutes)) {
            return `${minutes} min`;
        }
        if (Number.isInteger(hours)) return hours.toFixed(1);
        return String(Number(hours.toFixed(2)));
    }
    function setupHoursDropdown(select, toggle, label, menu, options, manualInput, manualApply, onChange) {
        [10, 15, 30, 45].forEach((minutes) => select.add(new Option(`${minutes} min`, String(minutes / 60))));
        for (let hours = 1; hours <= 10; hours += 0.5) {
            select.add(new Option(hours.toFixed(1), String(hours)));
        }
        const close = () => {
            menu.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
            menu.removeAttribute('style');
            options.removeAttribute('style');
        };
        const renderOptions = () => {
            options.replaceChildren();
            Array.from(select.options).filter((option) => option.value !== '').forEach((option) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = `dropdown-item${option.value === select.value ? ' active' : ''}`;
                button.textContent = option.textContent;
                button.setAttribute('role', 'option');
                button.setAttribute('aria-selected', String(option.value === select.value));
                button.disabled = select.disabled || option.disabled;
                button.addEventListener('mousedown', (event) => event.preventDefault());
                button.addEventListener('click', () => {
                    select.value = option.value;
                    label.textContent = option.textContent;
                    renderOptions();
                    onChange();
                    close();
                });
                options.append(button);
            });
        };
        const setValue = (value) => {
            const numericValue = Number(value);
            let option = value !== '' && Number.isFinite(numericValue) && numericValue > 0
                ? Array.from(select.options).find((item) => item.value !== '' && Math.abs(Number(item.value) - numericValue) < 0.000001)
                : null;
            if (!option && value !== '' && Number.isFinite(numericValue) && numericValue > 0) {
                option = new Option(hoursOptionLabel(numericValue), String(value));
                option.dataset.manual = 'true';
                select.add(option);
            }
            select.value = option ? option.value : '';
            label.textContent = option ? option.textContent : '—';
            renderOptions();
        };
        const setDisabled = (disabled) => {
            select.disabled = disabled;
            toggle.disabled = disabled;
            manualInput.disabled = disabled;
            manualApply.disabled = disabled;
            renderOptions();
        };
        const setMaximumHours = (maximumHours) => {
            Array.from(select.options).forEach((option) => {
                option.disabled = option.value !== ''
                    && Number.isFinite(maximumHours)
                    && Number(option.value) > maximumHours + 0.000001;
            });
            if (Number.isFinite(maximumHours)) {
                toggle.title = `Máximo permitido para este día: ${maximumHours} horas`;
            } else {
                toggle.removeAttribute('title');
            }
            renderOptions();
        };
        const open = () => {
            if (toggle.disabled) return;
            if (menu.classList.contains('show')) {
                close();
                return;
            }
            const formBounds = menu.closest('form').getBoundingClientRect();
            const toggleRect = toggle.getBoundingClientRect();
            const gap = 8;
            const below = formBounds.bottom - toggleRect.bottom - gap;
            const above = toggleRect.top - formBounds.top - gap;
            const openBelow = below >= above;
            const availableHeight = Math.max(0, Math.min(240, openBelow ? below : above));
            menu.style.left = `${toggleRect.left}px`;
            menu.style.width = `${toggleRect.width}px`;
            menu.style.maxHeight = `${availableHeight}px`;
            menu.style.top = openBelow
                ? `${toggleRect.bottom + 4}px`
                : `${Math.max(formBounds.top + gap, toggleRect.top - availableHeight - 4)}px`;
            const manualContainer = manualInput.closest('.reporte-novedades-hours-manual');
            options.style.maxHeight = `${Math.max(0, availableHeight - manualContainer.offsetHeight - 12)}px`;
            menu.classList.add('show');
            toggle.setAttribute('aria-expanded', 'true');
        };
        const applyManual = () => {
            const hours = Number(manualInput.value);
            if (!Number.isFinite(hours) || hours <= 0 || hours > 24) {
                manualInput.setCustomValidity('Ingrese una cantidad de horas mayor que 0 y no superior a 24.');
                manualInput.reportValidity();
                return;
            }
            manualInput.setCustomValidity('');
            setValue(hours);
            onChange();
            close();
        };
        toggle.addEventListener('click', open);
        manualApply.addEventListener('click', applyManual);
        manualInput.addEventListener('input', () => manualInput.setCustomValidity(''));
        manualInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                applyManual();
            }
        });
        renderOptions();
        return { close, setDisabled, setMaximumHours, setValue };
    }
    function updateCreateTimeFields() {
        const usesWorkdayHours = createUsesWorkdayHours();
        const date = toIsoDate(createDate.value);
        const schedule = usesWorkdayHours && date ? createScheduleForDate(date) : null;
        createHoursDropdown.setDisabled(usesWorkdayHours);
        const dailySchedule = date ? createScheduleForDate(date) : null;
        createHoursDropdown.setMaximumHours(
            !usesWorkdayHours && dailySchedule ? createWorkdayHours(dailySchedule) : null
        );
        createStartTime.disabled = !createType.value || usesWorkdayHours;
        if (usesWorkdayHours) {
            const hours = schedule ? createWorkdayHours(schedule) : null;
            createHoursDropdown.setValue(hours === null ? '' : String(hours));
            setStartTimeValue(createStartTime, schedule ? scheduleTimeValue(schedule, ['Entrada', 'entrada']) : '');
            createEndTime.value = schedule ? scheduleTimeValue(schedule, ['Salida', 'salida']) : '';
            return;
        }
        const start = createStartTime.value;
        const duration = Number(createHours.value);
        if (!start || !Number.isFinite(duration) || duration <= 0) {
            createEndTime.value = '';
            return;
        }
        const [hour, minute] = start.split(':').map(Number);
        const endMinutes = hour * 60 + minute + Math.round(duration * 60);
        createEndTime.value = endMinutes <= 22 * 60
            ? `${String(Math.floor(endMinutes / 60)).padStart(2, '0')}:${String(endMinutes % 60).padStart(2, '0')}`
            : '';
    }
    function updateEditTimeFields() {
        const selectedType = editCatalogRows.find((item) =>
            String(rowValue(item, ['IdNovedad', 'idNovedad', 'id_novedad'])) === editType.value
        );
        const range = normalize(rowValue(selectedType || {}, ['rango', 'Rango']));
        editRange.value = rowValue(selectedType || {}, ['rango', 'Rango']) || '';
        const date = toIsoDate(editDate.value);
        const schedule = date ? createScheduleForDate(date) : null;
        const usesWorkdayHours = ['si', 'completo'].includes(range);
        editHoursDropdown.setMaximumHours(
            !usesWorkdayHours && schedule ? createWorkdayHours(schedule) : null
        );
        if (['si', 'completo'].includes(range) && schedule) {
            const hours = createWorkdayHours(schedule);
            editHoursDropdown.setDisabled(true);
            editHoursPerDay.disabled = true;
            editStartTime.disabled = true;
            editEndTime.readOnly = true;
            if (hours !== null) {
                editHoursDropdown.setValue(String(hours));
                editHoursPerDay.value = String(hours);
            }
            setStartTimeValue(editStartTime, scheduleTimeValue(schedule, ['Entrada', 'entrada']));
            editEndTime.value = scheduleTimeValue(schedule, ['Salida', 'salida']);
            return;
        }
        editHoursDropdown.setDisabled(false);
        editHoursPerDay.disabled = false;
        editStartTime.disabled = !editType.value;
        editEndTime.readOnly = false;
        const duration = Number(editHours.value);
        if (!editStartTime.value || !Number.isFinite(duration) || duration <= 0) return;
        const [hour, minute] = editStartTime.value.split(':').map(Number);
        const endMinutes = hour * 60 + minute + Math.round(duration * 60);
        if (endMinutes <= 22 * 60) {
            editEndTime.value = `${String(Math.floor(endMinutes / 60)).padStart(2, '0')}:${String(endMinutes % 60).padStart(2, '0')}`;
        }
    }
    if (config.allowCalendarManagement) {
        syncCreateTypePicker = setupSearchableSelect(
            createType, createTypeToggle, createTypeLabel, createTypeSearch, createTypeOptions, 'Seleccione un tipo de novedad'
        );
        syncCreateEmployeePicker = setupSearchableSelect(
            createEmployee, createEmployeeToggle, createEmployeeLabel, createEmployeeSearch, createEmployeeOptions, 'Seleccione...'
        );
        syncEditTypePicker = setupSearchableSelect(
            editType, editTypeToggle, editTypeLabel, editTypeSearch, editTypeOptions, 'Seleccione un tipo de novedad'
        );
        syncEditEmployeePicker = setupSearchableSelect(
            editEmployee, editEmployeeToggle, editEmployeeLabel, editEmployeeSearch, editEmployeeOptions, 'Seleccione...'
        );
        populateStartTimeOptions(createStartTime);
        populateStartTimeOptions(editStartTime);
        createHoursDropdown = setupHoursDropdown(
            createHours,
            createHoursToggle,
            createHoursLabel,
            createHoursMenu,
            createHoursOptions,
            createHoursManual,
            createHoursManualApply,
            updateCreateTimeFields
        );
        editHoursDropdown = setupHoursDropdown(
            editHours,
            editHoursToggle,
            editHoursLabel,
            editHoursMenu,
            editHoursOptions,
            editHoursManual,
            editHoursManualApply,
            updateEditTimeFields
        );
    }
    async function openCreateModal(date) {
        createError.classList.add('d-none');
        createError.textContent = '';
        createForm.reset();
        syncCreateTypePicker();
        syncCreateEmployeePicker();
        createHoursDropdown.setValue('');
        setDatePickerDate(createDatePicker, date);
        try {
            await loadCalendarSchedules();
            await loadCreateOptions();
            updateCreateTimeFields();
            createModal.show();
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible cargar los datos para crear la novedad.');
        }
    }
    async function createNovelty(event) {
        event.preventDefault();
        if (!canManageNovelties()) {
            createError.textContent = 'No tiene autorización para crear novedades desde este calendario.';
            createError.classList.remove('d-none');
            return;
        }
        createError.classList.add('d-none');
        const date = toIsoDate(createDate.value);
        const usesWorkdayHours = createUsesWorkdayHours();
        const hours = Number(createHours.value);
        const schedule = date ? createScheduleForDate(date) : null;
        if (!date || !createType.value || !createEmployee.value) {
            createError.textContent = 'Seleccione el tipo, el operario y la fecha.';
            createError.classList.remove('d-none');
            return;
        }
        if (createHolidayDates.has(date)) {
            createError.textContent = `No se puede registrar una novedad el ${formatDate(date)} porque es festivo.`;
            createError.classList.remove('d-none');
            return;
        }
        const [year, month, day] = date.split('-').map(Number);
        const weekday = new Date(year, month - 1, day).getDay();
        if (weekday === 0 || weekday === 6) {
            createError.textContent = usesWorkdayHours
                ? 'No se puede registrar una novedad de día completo durante el fin de semana.'
                : 'No se puede registrar una novedad por horas durante el fin de semana.';
            createError.classList.remove('d-none');
            return;
        }
        if (!schedule) {
            createError.textContent = 'No hay un horario laboral configurado para la fecha seleccionada.';
            createError.classList.remove('d-none');
            return;
        }
        const hoursPerDay = createWorkdayHours(schedule);
        if (hoursPerDay === null) {
            createError.textContent = 'El horario laboral de la fecha no es válido.';
            createError.classList.remove('d-none');
            return;
        }
        if (!Number.isFinite(hours) || hours <= 0 || hours > hoursPerDay) {
            createError.textContent = `Las horas de novedad deben ser mayores que cero y no superar ${hoursPerDay} horas.`;
            createError.classList.remove('d-none');
            return;
        }
        const startTime = usesWorkdayHours
            ? scheduleTimeValue(schedule, ['Entrada', 'entrada'])
            : createStartTime.value;
        const endTime = usesWorkdayHours
            ? scheduleTimeValue(schedule, ['Salida', 'salida'])
            : createEndTime.value;
        if (!startTime || !endTime) {
            createError.textContent = usesWorkdayHours
                ? 'No fue posible determinar las horas del horario laboral.'
                : 'La hora de fin calculada debe quedar antes o a las 22:00.';
            createError.classList.remove('d-none');
            return;
        }
        if (!usesWorkdayHours) {
            const [startHour, startMinute] = startTime.split(':').map(Number);
            const startMinutes = startHour * 60 + startMinute;
            if (startMinutes < 7 * 60 || startMinutes > 17 * 60 || endTime <= startTime) {
                createError.textContent = 'La hora de inicio debe estar entre 07:00 y 17:00, y la hora de fin debe ser posterior.';
                createError.classList.remove('d-none');
                return;
            }
        }
        let supervisorId = localStorage.getItem('idEmpleado') || activeSupervisor.id;
        if (!supervisorId) {
            try {
                await getEmployeesForSupervisor();
                supervisorId = activeSupervisor.id;
            } catch (error) {
                createError.textContent = error instanceof Error ? error.message : 'No fue posible identificar al supervisor.';
                createError.classList.remove('d-none');
                return;
            }
        }
        if (!/^\d+$/.test(String(supervisorId).trim())) {
            createError.textContent = 'No fue posible identificar el ID del supervisor activo.';
            createError.classList.remove('d-none');
            return;
        }
        const submitButton = createForm.querySelector('[type="submit"]');
        submitButton.disabled = true;
        try {
            const submittedRow = {
                IdNovedad: createType.value,
                idOperario: createEmployee.value,
                idSupervisor: Number(supervisorId),
                Fecha: date,
                Horas: hours,
                HorasPorDia: hoursPerDay,
                HoraInicio: startTime,
                HoraFin: endTime,
                Notas: createNotes.value.trim() || null,
                Tipo: rowValue(createCatalogRows.find((item) =>
                    String(rowValue(item, ['IdNovedad', 'idNovedad', 'id_novedad'])) === createType.value
                ) || {}, ['Tipo', 'tipo']),
                Descripcion: rowValue(createCatalogRows.find((item) =>
                    String(rowValue(item, ['IdNovedad', 'idNovedad', 'id_novedad'])) === createType.value
                ) || {}, ['Descripcion', 'descripcion']),
                rango: createRange.value,
                Operario: employeeFullName(createEmployeeRows.find((item) =>
                    String(rowValue(item, employeeIdAliases)) === createEmployee.value
                ) || {}),
                ...(activeSupervisor.name ? { supervisor: activeSupervisor.name } : {})
            };
            const response = await fetch(config.endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify(submittedRow)
            });
            const result = await response.json().catch(() => ({}));
            if (!response.ok || result.success === false) {
                throw new Error(result.message || result.error || 'No fue posible crear la novedad.');
            }
            createModal.hide();
            try {
                const createdRow = await resolveCreatedRow(result, submittedRow);
                updateCalendarRow(null, createdRow);
                AppAlert.success('Novedad creada correctamente.');
            } catch (error) {
                AppAlert.success('Novedad creada correctamente.');
                showError(error instanceof Error
                    ? error.message
                    : 'La novedad se guardó, pero no se pudo actualizar el calendario.');
            }
        } catch (error) {
            createError.textContent = error instanceof Error ? error.message : 'No fue posible crear la novedad.';
            createError.classList.remove('d-none');
        } finally {
            submitButton.disabled = false;
        }
    }
    function fieldValue(row, aliases) {
        const normalizedAliases = aliases.map(normalize);
        const key = Object.keys(row || {}).find((candidate) => normalizedAliases.includes(normalize(candidate)));
        return key === undefined ? '' : row[key];
    }
    function fieldKey(row, aliases, fallback) {
        const normalizedAliases = aliases.map(normalize);
        return Object.keys(row || {}).find((candidate) => normalizedAliases.includes(normalize(candidate))) || fallback;
    }
    async function openEdit(row) {
        if (!canManageNovelties()) return showError('No tiene autorización para editar novedades.');
        editingRow = row;
        editError.classList.add('d-none');
        editError.textContent = '';
        editTypeSearch.value = '';
        editEmployeeSearch.value = '';
        try {
            const [noveltyTypes, employees] = await Promise.all([
                fetchRows(config.catalogEndpoint, ['catalogo_novedades', 'catalogoNovedades', 'novedades', 'data', 'rows'], 'tipos de novedad'),
                fetchRows(config.employeesEndpoint, ['empleados', 'empleado', 'personal', 'personales', 'data', 'rows'], 'operarios')
            ]);
            editCatalogRows = noveltyTypes;
            editType.replaceChildren(new Option('Seleccione un tipo de novedad', ''));
            noveltyTypes.forEach((item) => {
                const id = fieldValue(item, ['IdNovedad', 'idNovedad', 'id_novedad']);
                const label = fieldValue(item, ['Tipo', 'tipo']);
                if (id !== '' && label !== '') editType.add(new Option(String(label), String(id)));
            });
            editEmployee.replaceChildren(new Option('Seleccione...', ''));
            employees.forEach((item) => {
                const status = String(fieldValue(item, ['Estado', 'estado', 'status']) || '').toLocaleLowerCase('es');
                if (status && !['activo', '1', 'true', 'si', 'sí'].includes(status)) return;
                const id = fieldValue(item, [
                    ...employeeIdAliases
                ]);
                const label = fieldValue(item, [
                    'Nombres', 'nombres', 'Nombre', 'nombre', 'NombreCompleto',
                    'nombre_completo', 'NombreEmpleado', 'nombre_empleado'
                ]);
                if (id !== '' && label !== '') editEmployee.add(new Option(String(label), String(id)));
            });

            editType.value = String(fieldValue(row, ['IdNovedad', 'idNovedad', 'id_novedad']));
            editEmployee.value = String(fieldValue(row, noveltyEmployeeIdAliases));
            syncEditTypePicker();
            syncEditEmployeePicker();
            setDatePickerDate(editDatePicker, fieldValue(row, ['Fecha', 'fecha', 'FechaInicio', 'fechaInicio', 'fecha_inicio']));
            editHoursDropdown.setValue(String(fieldValue(row, ['Horas', 'horas']) ?? ''));
            editHoursPerDay.value = String(fieldValue(row, ['HorasPorDia', 'horasPorDia', 'horas_por_dia']) ?? '');
            setStartTimeValue(editStartTime, String(fieldValue(row, ['HoraInicio', 'horaInicio', 'hora_inicio']) ?? '').slice(0, 5));
            editEndTime.value = String(fieldValue(row, ['HoraFin', 'horaFin', 'hora_fin']) ?? '').slice(0, 5);
            editNotes.value = String(fieldValue(row, ['Notas', 'notas']) ?? '');
            updateEditTimeFields();
            editInitialValues = {
                type: editType.value,
                employee: editEmployee.value,
                date: editDate.value,
                hours: editHours.value,
                hoursPerDay: editHoursPerDay.value,
                startTime: editStartTime.value,
                endTime: editEndTime.value,
                notes: editNotes.value
            };
            editModal.show();
        } catch (error) {
            editingRow = null;
            editInitialValues = null;
            showError(error instanceof Error ? error.message : 'No fue posible abrir la edición de la novedad.');
        }
    }
    editForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!canManageNovelties()) {
            editError.textContent = 'No tiene autorización para editar novedades.';
            editError.classList.remove('d-none');
            return;
        }
        if (!editingRow) return;
        editError.classList.add('d-none');
        if (!editInitialValues) {
            editError.textContent = 'No fue posible cargar los valores originales de esta novedad.';
            editError.classList.remove('d-none');
            return;
        }
        if (!editType.value || !editEmployee.value) {
            editError.textContent = 'Seleccione el tipo de novedad y el operario.';
            editError.classList.remove('d-none');
            return;
        }
        if (!toIsoDate(editDate.value)) {
            editError.textContent = 'Seleccione una fecha válida.';
            editError.classList.remove('d-none');
            return;
        }
        const editUsesWorkdayHours = ['si', 'completo'].includes(normalize(editRange.value));
        const hoursChanged = editHours.value !== editInitialValues.hours
            || editDate.value !== editInitialValues.date
            || editType.value !== editInitialValues.type;
        if (!editUsesWorkdayHours && hoursChanged) {
            const hours = Number(editHours.value);
            if (!Number.isFinite(hours) || hours <= 0) {
                editError.textContent = 'Las horas de novedad deben ser mayores que cero.';
                editError.classList.remove('d-none');
                return;
            }
            const schedule = createScheduleForDate(toIsoDate(editDate.value));
            const maximumHours = schedule ? createWorkdayHours(schedule) : null;
            if (maximumHours !== null && hours > maximumHours) {
                editError.textContent = `Las horas de novedad no pueden superar ${maximumHours} horas para este día.`;
                editError.classList.remove('d-none');
                return;
            }
        }
        const idKey = fieldKey(editingRow, ['idRegistroNovedad', 'IdRegistroNovedad', 'id_registro_novedad'], '');
        if (!idKey) {
            editError.textContent = 'No se encontró el identificador del registro para actualizarlo.';
            editError.classList.remove('d-none');
            return;
        }
        const changedTime = editStartTime.value !== editInitialValues.startTime || editEndTime.value !== editInitialValues.endTime;
        if (changedTime && (
            !editStartTime.value || !editEndTime.value ||
            editStartTime.value < '07:00' || editStartTime.value > '17:00' || editEndTime.value > '22:00' ||
            editStartTime.value >= editEndTime.value
        )) {
            editError.textContent = 'La hora de inicio debe estar entre las 07:00 y las 17:00, y la hora de fin no superar las 22:00.';
            editError.classList.remove('d-none');
            return;
        }
        const payload = { ...editingRow, [idKey]: editingRow[idKey] };
        const updates = [
            [editType, editInitialValues.type, ['IdNovedad', 'idNovedad', 'id_novedad'], 'IdNovedad', (value) => value],
            [editEmployee, editInitialValues.employee, noveltyEmployeeIdAliases, 'idOperario', (value) => value],
            [editDate, editInitialValues.date, ['Fecha', 'fecha', 'FechaInicio', 'fechaInicio', 'fecha_inicio'], 'Fecha', toIsoDate],
            [editHours, editInitialValues.hours, ['Horas', 'horas'], 'Horas', (value) => value === '' ? null : Number(value)],
            [editHoursPerDay, editInitialValues.hoursPerDay, ['HorasPorDia', 'horasPorDia', 'horas_por_dia'], 'HorasPorDia', (value) => value === '' ? null : Number(value)],
            [editStartTime, editInitialValues.startTime, ['HoraInicio', 'horaInicio', 'hora_inicio'], 'HoraInicio', (value) => value || null],
            [editEndTime, editInitialValues.endTime, ['HoraFin', 'horaFin', 'hora_fin'], 'HoraFin', (value) => value || null],
            [editNotes, editInitialValues.notes, ['Notas', 'notas'], 'Notas', (value) => value]
        ];
        const changedFields = updates.filter(([input, initialValue]) => input.value !== initialValue);
        if (!changedFields.length) {
            editError.textContent = 'No hay cambios para guardar.';
            editError.classList.remove('d-none');
            return;
        }
        changedFields.forEach(([input, , aliases, fallback, convert]) => {
            payload[fieldKey(editingRow, aliases, fallback)] = convert(input.value);
        });
        const selectedType = editCatalogRows.find((item) =>
            String(fieldValue(item, ['IdNovedad', 'idNovedad', 'id_novedad'])) === editType.value
        );
        if (selectedType) {
            payload.Tipo = fieldValue(selectedType, ['Tipo', 'tipo']);
            payload.Descripcion = fieldValue(selectedType, ['Descripcion', 'descripcion']);
            payload.rango = fieldValue(selectedType, ['rango', 'Rango']);
        }
        payload.Operario = editEmployee.selectedOptions[0]
            ? editEmployee.selectedOptions[0].textContent
            : fieldValue(editingRow, ['Operario', 'operario']);
        const submitButton = editForm.querySelector('[type="submit"]');
        submitButton.disabled = true;
        try {
            const response = await fetch(config.endpoint, {
                method: 'PUT',
                credentials: 'same-origin',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const result = await response.json().catch(() => ({}));
            if (!response.ok || result.success === false) {
                throw new Error(result.message || result.error || 'No fue posible actualizar la novedad.');
            }
            editModal.hide();
            AppAlert.success('Novedad actualizada correctamente.');
            updateCalendarRow(editingRow, payload);
        } catch (error) {
            editError.textContent = error instanceof Error ? error.message : 'No fue posible actualizar la novedad.';
            editError.classList.remove('d-none');
        } finally {
            submitButton.disabled = false;
        }
    });
    document.getElementById('reporte-novedades-edit-modal').addEventListener('hidden.bs.modal', () => {
        editingRow = null;
        editInitialValues = null;
        editForm.reset();
        syncEditTypePicker();
        syncEditEmployeePicker();
        editError.classList.add('d-none');
        editError.textContent = '';
    });
    function overlaps(row, start, end) {
        const rowStart = toIsoDate(valueFrom(row, { key: 'FechaInicio', aliases: ['fechaInicio', 'fecha_inicio', 'Fecha', 'fecha'] }));
        const rowEnd = toIsoDate(valueFrom(row, { key: 'FechaFin', aliases: ['fechaFin', 'fecha_fin', 'Fecha', 'fecha'] })) || rowStart;
        return rowStart && rowEnd && (!end || rowStart <= end) && (!start || rowEnd >= start);
    }
    function assignNoveltyColors(rows) {
        const types = [...new Set(rows.map((row) =>
            normalize(valueFrom(row, { key: 'Tipo', aliases: ['tipo'] }) || 'Novedad')
        ))].sort();
        noveltyColors.clear();
        types.forEach((type, index) => {
            const paletteColor = noveltyColorPalette[index];
            noveltyColors.set(type, paletteColor || `hsl(${(index * 137.508) % 360} 70% 38%)`);
        });
    }
    function calendarEventTimes(date, row) {
        const rawHours = String(valueFrom(row, { key: 'Horas', aliases: ['horas'] }) || '').trim().replace(',', '.');
        const hours = Number(rawHours);
        const normalizeTime = (value) => {
            const match = String(value || '').trim().match(/^(\d{1,2}):(\d{2})(?::\d{2})?$/);
            if (!match) return '';
            const hour = Number(match[1]);
            const minute = Number(match[2]);
            if (hour > 23 || minute > 59) return '';
            return `${String(hour).padStart(2, '0')}:${String(minute).padStart(2, '0')}`;
        };
        const startTime = normalizeTime(valueFrom(row, {
            key: 'HoraInicio',
            aliases: ['horaInicio', 'hora_inicio']
        }));
        const endTime = normalizeTime(valueFrom(row, {
            key: 'HoraFin',
            aliases: ['horaFin', 'hora_fin']
        }));
        if (!startTime && !endTime && (!rawHours || !Number.isFinite(hours) || hours <= 0)) {
            return { start: date, allDay: true };
        }
        const [year, month, day] = date.split('-').map(Number);
        const weekday = new Date(year, month - 1, day).getDay();
        const schedule = (scheduleRows || []).find((item) =>
            Number(valueFrom(item, { key: 'DiaSemana', aliases: ['DíaSemana', 'dia_semana', 'diaSemana'] })) === weekday
        );
        const scheduleStart = normalizeTime(schedule
            ? valueFrom(schedule, { key: 'Entrada', aliases: ['entrada'] })
            : '');
        const eventStart = startTime || scheduleStart || '07:30';
        let eventEnd = endTime;
        if (!eventEnd && rawHours && Number.isFinite(hours) && hours > 0) {
            const [startHour, startMinute] = eventStart.split(':').map(Number);
            const endMinutes = startHour * 60 + startMinute + Math.round(hours * 60);
            if (endMinutes > startHour * 60 + startMinute && endMinutes < 24 * 60) {
                eventEnd = `${String(Math.floor(endMinutes / 60)).padStart(2, '0')}:${String(endMinutes % 60).padStart(2, '0')}`;
            }
        }
        if (!eventEnd || eventEnd <= eventStart) {
            return { start: `${date}T${eventStart}:00`, allDay: false };
        }
        return {
            start: `${date}T${eventStart}:00`,
            end: `${date}T${eventEnd}:00`,
            allDay: false
        };
    }
    async function loadCalendarSchedules() {
        if (scheduleRows !== null) return;
        const response = await fetch(config.schedulesEndpoint, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        });
        const payload = await response.json();
        if (!response.ok || payload.success === false) {
            throw new Error(payload.message || payload.error || 'No fue posible consultar los horarios laborales.');
        }
        scheduleRows = Array.isArray(payload) ? payload : null;
        for (const key of ['horarios', 'horarios_laborales', 'data', 'rows']) {
            if (!scheduleRows && Array.isArray(payload && payload[key])) scheduleRows = payload[key];
        }
        if (!scheduleRows) throw new Error('La respuesta no contiene los horarios laborales esperados.');
    }
    function calendarEventForRow(row) {
        const noveltyType = String(valueFrom(row, { key: 'Tipo', aliases: ['tipo'] }) || 'Novedad').trim();
        if (omitCalisteniaCheckbox.checked && normalize(noveltyType).includes('calistenia')) return null;
        const date = toIsoDate(valueFrom(row, { key: 'Fecha', aliases: ['fecha', 'FechaInicio', 'fechaInicio', 'fecha_inicio'] }));
        if (!date) return null;
        const title = [
            noveltyType,
            valueFrom(row, { key: 'Operario', aliases: ['operario'] })
        ].filter(Boolean).join(' · ');
        const color = noveltyColors.get(normalize(noveltyType)) || noveltyColorPalette[0];
        const id = noveltyId(row);
        return {
            ...(id !== '' ? { id: String(id) } : {}),
            title: title || 'Novedad',
            ...calendarEventTimes(date, row),
            backgroundColor: color,
            borderColor: color,
            textColor: '#fff',
            extendedProps: { row }
        };
    }
    function addCalendarEvent(row) {
        if (!calendarApi) return;
        const event = calendarEventForRow(row);
        if (event) calendarApi.addEvent(event);
    }
    function removeCalendarEvent(row) {
        if (!calendarApi || !row) return;
        const id = noveltyId(row);
        const event = calendarApi.getEvents().find((item) =>
            (id !== '' && String(item.id) === String(id)) || item.extendedProps.row === row
        );
        if (event) event.remove();
    }
    function updateCalendarRow(previousRow, updatedRow) {
        const previousId = previousRow ? String(noveltyId(previousRow)) : '';
        if (previousRow) {
            loadedRows = loadedRows.filter((row) =>
                previousId ? String(noveltyId(row)) !== previousId : row !== previousRow
            );
            removeCalendarEvent(previousRow);
        }
        if (updatedRow && overlaps(updatedRow, toIsoDate(startInput.value), toIsoDate(endInput.value))) {
            const updatedId = String(noveltyId(updatedRow));
            if (updatedId) {
                loadedRows = loadedRows.filter((row) => String(noveltyId(row)) !== updatedId);
            }
            loadedRows.push(updatedRow);
            assignNoveltyColors(loadedRows);
            addCalendarEvent(updatedRow);
        }
        if (calendarApi) calendarApi.updateSize();
    }
    function updateCalendarEvents() {
        if (!calendarApi) return;
        calendarApi.removeAllEvents();
        assignNoveltyColors(loadedRows);
        loadedRows.forEach(addCalendarEvent);
        calendarApi.updateSize();
    }
    function addCalendarEventActions(info) {
        if (!canManageNovelties()) return;
        const row = info.event.extendedProps.row;
        const actions = document.createElement('div');
        actions.className = 'novedades-calendar-event-actions';
        [
            ['Ver', 'btn-outline-info', () => {
                showDetails(row).catch((error) =>
                    showError(error instanceof Error ? error.message : 'No fue posible mostrar el detalle de la novedad.')
                );
            }],
            ['Editar', 'btn-outline-primary', () => openEdit(row)],
            ['Eliminar', 'btn-outline-danger', () => deleteNovelty(row)]
        ].forEach(([label, buttonClass, action]) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = `btn btn-sm ${buttonClass}`;
            button.setAttribute('aria-label', label);
            button.title = label;
            button.textContent = label;
            button.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                action();
            });
            actions.append(button);
        });
        info.el.classList.add('novedades-calendar-event-hover');
        const eventHarness = info.el.parentElement;
        if (eventHarness) {
            eventHarness.addEventListener('mouseenter', () => {
                eventHarness.classList.add('novedades-calendar-event-active');
            });
            eventHarness.addEventListener('mouseleave', () => {
                eventHarness.classList.remove('novedades-calendar-event-active');
            });
        }
        info.el.append(actions);
    }
    function setCalendarVisibility(show) {
        showingCalendar = show;
        if (tableApi) {
            tableApi.table().container().classList.toggle('reporte-novedades-calendar-mode', show);
        }
        calendarContainer.classList.toggle('d-none', !show);
        if (!show) return;
        if (typeof FullCalendar === 'undefined') {
            showError('No se pudo cargar el calendario gráfico.');
            showingCalendar = false;
            if (tableApi) {
                tableApi.table().container().classList.remove('reporte-novedades-calendar-mode');
            }
            calendarContainer.classList.add('d-none');
            return;
        }
        if (!calendarApi) {
            calendarApi = new FullCalendar.Calendar(calendarElement, {
                initialView: 'dayGridMonth',
                initialDate: toIsoDate(startInput.value) || new Date(),
                firstDay: 1,
                locale: 'es',
                height: 'auto',
                slotMinTime: '07:30:00',
                scrollTime: '07:30:00',
                slotDuration: '00:30:00',
                displayEventEnd: true,
                eventTimeFormat: { hour: 'numeric', minute: '2-digit', hour12: true },
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
                },
                buttonText: { today: 'Hoy', month: 'Mes', week: 'Semana', day: 'Día', list: 'Agenda' },
                dayHeaderContent: (arg) => {
                    const weekday = ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'][arg.date.getUTCDay()];
                    return `${weekday} ${String(arg.date.getUTCDate()).padStart(2, '0')}`;
                },
                dayCellClassNames: (arg) => {
                    const date = `${arg.date.getFullYear()}-${String(arg.date.getMonth() + 1).padStart(2, '0')}-${String(arg.date.getDate()).padStart(2, '0')}`;
                    if (createHolidayDates.has(date)) return ['novedades-calendar-day-holiday'];
                    if (arg.date.getDay() === 6) return ['novedades-calendar-day-saturday'];
                    if (arg.date.getDay() === 0) return ['novedades-calendar-day-sunday'];
                    return [];
                },
                titleFormat: { year: 'numeric', month: 'long' },
                events: [],
                eventClick: (info) => showDetails(info.event.extendedProps.row),
                eventDidMount: (info) => {
                    if (config.allowCalendarManagement) addCalendarEventActions(info);
                },
                datesSet: (info) => {
                    if (!config.calendarMode) return;
                    const toLocalIso = (date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
                    const start = toLocalIso(info.view.currentStart);
                    const endDate = new Date(info.view.currentEnd);
                    endDate.setDate(endDate.getDate() - 1);
                    const end = toLocalIso(endDate);
                    const range = `${start}|${end}`;
                    if (range === lastCalendarQueryRange) return;
                    lastCalendarQueryRange = range;
                    startInput._datepicker.setDate(info.view.currentStart);
                    endInput._datepicker.setDate(endDate);
                    if (calendarHasLoadedView) search(start, end);
                    calendarHasLoadedView = true;
                }
            });
            calendarApi.render();
        }
        updateCalendarEvents();
    }
    if (config.allowCalendarManagement && calendarContextMenu && calendarCreateButton) {
        calendarElement.addEventListener('contextmenu', (event) => {
            if (!canManageNovelties()) return;
            const dateCell = event.target.closest('[data-date]');
            const date = dateCell ? toIsoDate(dateCell.getAttribute('data-date')) : '';
            if (!date || !calendarElement.contains(dateCell)) return;
            event.preventDefault();
            calendarContextMenu.classList.remove('d-none');
            calendarCreateDate = date;
            calendarContextMenu.style.left = `${Math.max(8, Math.min(event.clientX, window.innerWidth - calendarContextMenu.offsetWidth - 8))}px`;
            calendarContextMenu.style.top = `${Math.max(8, Math.min(event.clientY, window.innerHeight - calendarContextMenu.offsetHeight - 8))}px`;
        });
        calendarCreateButton.addEventListener('click', () => {
            calendarContextMenu.classList.add('d-none');
            if (canManageNovelties() && calendarCreateDate) openCreateModal(calendarCreateDate);
        });
        document.addEventListener('click', (event) => {
            if (!calendarContextMenu.contains(event.target)) calendarContextMenu.classList.add('d-none');
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') calendarContextMenu.classList.add('d-none');
        });
        createType.addEventListener('change', () => {
            updateCreateTimeFields();
        });
        createDate.addEventListener('change', updateCreateTimeFields);
        createDate.addEventListener('changeDate', updateCreateTimeFields);
        createStartTime.addEventListener('change', updateCreateTimeFields);
        createForm.addEventListener('submit', createNovelty);
        editType.addEventListener('change', updateEditTimeFields);
        editDate.addEventListener('change', updateEditTimeFields);
        editDate.addEventListener('changeDate', updateEditTimeFields);
        editStartTime.addEventListener('change', updateEditTimeFields);
        document.addEventListener('click', (event) => {
            if (!createHoursMenu.contains(event.target) && !createHoursToggle.contains(event.target)) createHoursDropdown.close();
            if (!editHoursMenu.contains(event.target) && !editHoursToggle.contains(event.target)) editHoursDropdown.close();
        });
    }
    function render(rows, loading = false) {
        loadedRows = rows;
        table.attr('aria-busy', String(loading));
        if (tableApi) tableApi.destroy();
        const columns = config.columns.map((column) => ({
            data: null,
            render: (_, type, row) => {
                const raw = valueFrom(row, column);
                const text = type === 'display' && normalize(column.key).includes('fecha')
                    ? formatDate(raw) : (raw == null ? '' : String(raw));
                return $('<span>').text(text).prop('outerHTML');
            }
        }));
        columns.push({ data: null, orderable: false, searchable: false, render: (_, __, ___, meta) =>
            `<button type="button" class="btn btn-sm btn-outline-info js-novedad-detail" data-row="${meta.row}">Ver</button>` });
        tableApi = table.DataTable({
            data: rows, columns, dom: 'Blfrtip', responsive: true, order: [[1, 'desc']], pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros', infoEmpty: 'No hay registros para mostrar',
                zeroRecords: 'No se encontraron resultados',
                emptyTable: loading ? 'Cargando registros de novedades...' : 'No hay novedades para el rango seleccionado',
                paginate: { previous: 'Anterior', next: 'Siguiente' }
            },
            buttons: [
                { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'REPORTE NOVEDADES', exportOptions: { columns: ':not(:last-child)' } },
                {
                    text: showingCalendar ? 'Ver tabla' : 'Calendario',
                    className: 'btn-primary reporte-novedades-calendar-toggle',
                    action: async function (_event, _dt, node) {
                        const showCalendar = !showingCalendar;
                        if (showCalendar) {
                            try {
                                await Promise.all([loadCalendarSchedules(), loadCalendarHolidays()]);
                            } catch (error) {
                                showError(error instanceof Error ? error.message : 'No fue posible cargar los horarios laborales y festivos.');
                                return;
                            }
                        }
                        setCalendarVisibility(showCalendar);
                        node.text(showingCalendar ? 'Ver tabla' : 'Calendario');
                    }
                }
            ]
        });
        tableApi.table().container().classList.toggle('reporte-novedades-calendar-mode', showingCalendar);
        calendarContainer.classList.toggle('d-none', !showingCalendar);
        if (showingCalendar) {
            const startDate = toIsoDate(startInput.value);
            if (calendarApi && startDate) calendarApi.gotoDate(startDate);
            updateCalendarEvents();
            const calendarButton = tableApi.button('.reporte-novedades-calendar-toggle').node();
            $(calendarButton).text('Ver tabla');
        }
    }
    async function search(start, end) {
        errorBox.classList.add('d-none');
        if (start && end && start > end) return showError('La fecha final no puede ser anterior a la fecha inicial.');
        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        render([], true);
        try {
            const dateParams = new URLSearchParams();
            if (start) dateParams.set('fecha_inicio', start);
            if (end) dateParams.set('fecha_fin', end);
            const query = dateParams.toString();
            const endpoint = query ? `${config.endpoint}?${query}` : config.endpoint;
            const response = await fetch(endpoint, { credentials: 'same-origin', headers: { Accept: 'application/json' } });
            const payload = await response.json();
            if (!response.ok || payload.success === false) throw new Error(payload.message || payload.error || 'No fue posible consultar novedades.');
            render(rowsFrom(payload).filter((row) => overlaps(row, start, end)));
        } catch (error) {
            render([]);
            showError(error instanceof Error ? error.message : 'No fue posible consultar novedades.');
        } finally {
            button.disabled = false;
        }
    }
    async function showDetails(row) {
        detailFields.replaceChildren();
        detailSubtitle.textContent = [
            valueFrom(row, { key: 'Operario', aliases: ['operario'] }) || 'Operario no especificado',
            valueFrom(row, { key: 'Fecha', aliases: ['fecha', 'FechaInicio', 'fechaInicio', 'fecha_inicio'] })
                ? formatDate(valueFrom(row, { key: 'Fecha', aliases: ['fecha', 'FechaInicio', 'fechaInicio', 'fecha_inicio'] }))
                : '',
            valueFrom(row, { key: 'Tipo', aliases: ['tipo'] }) || ''
        ].filter(Boolean).join(' · ');
        for (const group of config.detailGroups) {
            const section = document.createElement('section');
            section.className = 'col-12';
            const card = document.createElement('div');
            card.className = 'card mb-0';
            const heading = document.createElement('div');
            heading.className = 'card-header';
            heading.textContent = group.title;
            const body = document.createElement('div');
            body.className = 'card-body py-3 row g-3';
            for (const field of group.fields) {
                const item = document.createElement('div');
                item.className = ['Notas', 'Descripción'].includes(field.label) ? 'detail-item col-12' : 'detail-item col-6 col-md-4';
                const label = document.createElement('div');
                label.className = 'detail-label';
                label.textContent = field.label;
                const value = document.createElement('div');
                value.className = 'detail-value';
                const raw = valueFrom(row, field);
                const fieldKey = normalize(field.key);
                const displayValue = fieldKey === 'idsupervisor'
                    ? await supervisorName(row)
                    : fieldKey === 'fecharegistro' || fieldKey === 'ultimaactualizacion'
                        ? formatDateTime(raw)
                        : fieldKey.includes('fecha') ? formatDate(raw) : raw;
                if (displayValue === null || displayValue === undefined || displayValue === '') {
                    value.textContent = '—';
                    value.classList.add('is-empty');
                } else if (fieldKey === 'rango') {
                    const normalizedRange = String(displayValue).trim().toUpperCase();
                    const badge = document.createElement('span');
                    badge.className = ['SI', 'SÍ', 'YES', 'TRUE', '1'].includes(normalizedRange)
                        ? 'badge rounded-pill bg-success'
                        : 'badge rounded-pill bg-secondary';
                    badge.textContent = String(displayValue);
                    value.append(badge);
                } else {
                    value.textContent = String(displayValue);
                }
                item.append(label, value);
                body.append(item);
            }
            card.append(heading, body);
            section.append(card);
            detailFields.append(section);
        }
        detailModal.show();
    }
    table.on('click', '.js-novedad-detail', function () {
        const row = loadedRows[Number(this.dataset.row)];
        if (row) showDetails(row).catch((error) => showError(error instanceof Error ? error.message : 'No fue posible cargar el nombre del supervisor.'));
    });
    async function deleteNovelty(row) {
        if (!canManageNovelties()) {
            showError('No tiene autorización para eliminar novedades.');
            return false;
        }
        const idKey = fieldKey(row, ['idRegistroNovedad', 'IdRegistroNovedad', 'id_registro_novedad'], '');
        if (!idKey || row[idKey] === null || row[idKey] === undefined || row[idKey] === '') {
            showError('No se encontró el identificador del registro para eliminarlo.');
            return false;
        }
        if (!await AppAlert.confirm('¿Desea eliminar este registro? Esta acción no se puede deshacer.')) return false;
        try {
            const response = await fetch(config.endpoint, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify({ [idKey]: row[idKey] })
            });
            const result = await response.json().catch(() => ({}));
            if (!response.ok || result.success === false) {
                throw new Error(result.message || result.error || 'No fue posible eliminar el registro.');
            }
            AppAlert.success('Registro eliminado correctamente.');
            updateCalendarRow(row, null);
            return true;
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible eliminar el registro.');
            return false;
        }
    }
    [startInput, endInput].forEach((input) => {
        input._datepicker = new Datepicker(input, { format: 'dd/mm/yyyy', autohide: true });
    });
    function setCurrentMonthRange() {
        const now = new Date();
        startInput._datepicker.setDate(new Date(now.getFullYear(), now.getMonth(), 1));
        endInput._datepicker.setDate(new Date(now.getFullYear(), now.getMonth() + 1, 0));
    }
    setCurrentMonthRange();
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const start = startInput.value ? toIsoDate(startInput.value) : '';
        const end = endInput.value ? toIsoDate(endInput.value) : '';
        if ((startInput.value && !start) || (endInput.value && !end)) {
            return showError('Ingrese las fechas válidas en formato día/mes/año (dd/mm/aaaa).');
        }
        search(start, end);
    });
    omitCalisteniaCheckbox.addEventListener('change', () => {
        updateCalendarEvents();
    });
    document.getElementById('reporte-novedades-clear').addEventListener('click', () => {
        setCurrentMonthRange();
        search(toIsoDate(startInput.value), toIsoDate(endInput.value));
    });
    if (config.calendarMode) {
        Promise.all([loadCalendarSchedules(), loadCalendarHolidays()])
            .then(() => {
                setCalendarVisibility(true);
                search(toIsoDate(startInput.value), toIsoDate(endInput.value));
            })
            .catch((error) => showError(error instanceof Error ? error.message : 'No fue posible cargar los horarios laborales y festivos.'));
    } else {
        search(toIsoDate(startInput.value), toIsoDate(endInput.value));
    }
})();
</script>
