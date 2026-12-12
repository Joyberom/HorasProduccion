<?php

declare(strict_types=1);

$detailGroups = [
    ['title' => 'Información del registro', 'fields' => [
        ['key' => 'idRegistroNovedad', 'label' => 'N.º de registro', 'aliases' => ['IdRegistroNovedad', 'id_registro_novedad']],
        ['key' => 'IdNovedad', 'label' => 'ID del tipo de novedad', 'aliases' => ['idNovedad', 'id_novedad']],
        ['key' => 'Tipo', 'label' => 'Tipo de novedad', 'aliases' => ['tipo']],
        ['key' => 'Descripcion', 'label' => 'Descripción', 'aliases' => ['descripcion', 'Descripción']],
        ['key' => 'rango', 'label' => 'Rango', 'aliases' => ['Rango']],
    ]],
    ['title' => 'Personas', 'fields' => [
        ['key' => 'idOperario', 'label' => 'ID del operario', 'aliases' => ['IdOperario', 'id_operario']],
        ['key' => 'Operario', 'label' => 'Operario', 'aliases' => ['operario']],
        ['key' => 'idSupervisor', 'label' => 'Supervisor que creó la novedad', 'aliases' => ['IdSupervisor', 'id_supervisor']],
    ]],
    ['title' => 'Fechas y horas', 'fields' => [
        ['key' => 'Fecha', 'label' => 'Fecha', 'aliases' => ['fecha']],
        ['key' => 'Horas', 'label' => 'Tiempo Novedad', 'aliases' => ['horas']],
        ['key' => 'HorasPorDia', 'label' => 'Horas laborales del día', 'aliases' => ['horasPorDia', 'horas_por_dia']],
        ['key' => 'HoraInicio', 'label' => 'Hora de inicio', 'aliases' => ['horaInicio', 'hora_inicio']],
        ['key' => 'HoraFin', 'label' => 'Hora de fin', 'aliases' => ['horaFin', 'hora_fin']],
    ]],
    ['title' => 'Notas y seguimiento', 'fields' => [
        ['key' => 'Notas', 'label' => 'Notas', 'aliases' => ['notas']],
        ['key' => 'fecha_registro', 'label' => 'Fecha de creación', 'aliases' => ['fechaRegistro']],
        ['key' => 'ultima_actualizacion', 'label' => 'Última actualización', 'aliases' => ['ultimaActualizacion', 'updated_at']],
    ]],
];
$massiveNoveltyPresets = [
    [
        'label' => 'Calistenias',
        'typeAliases' => ['Calistenia', 'Calistenias'],
        'defaultHours' => 0.25,
        'defaultNotes' => 'Todo el personal realiza ejercicio, 15 minutos en la mañana.',
    ],
    [
        'label' => 'Capacitaciones',
        'typeAliases' => ['Capacitación', 'Capacitaciones'],
        'defaultHours' => 1,
        'defaultNotes' => '',
    ],
];
?>
<style>
    #novedades-registro-table_wrapper .dt-buttons {
        display: inline-flex !important;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px !important;
        margin-bottom: 1rem;
        width: fit-content !important;
        max-width: 100%;
    }

    #novedades-registro-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }

    #novedades-registro-table_wrapper .dt-buttons .dt-button {
        flex: 0 0 auto;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        width: max-content !important;
        min-width: 0;
        height: 32px;
        padding: .375rem .75rem !important;
        font-size: .875rem;
        line-height: 1.25;
        border-radius: .25rem !important;
    }

    #novedades-registro-table_wrapper .dt-buttons .buttons-excel {
        color: #fff !important;
        background-color: #198754 !important;
        border-color: #198754 !important;
    }

    #novedades-registro-table_wrapper .dt-buttons .buttons-excel:hover,
    #novedades-registro-table_wrapper .dt-buttons .buttons-excel:focus {
        background-color: #157347 !important;
        border-color: #146c43 !important;
    }

    #novedades-registro-table_wrapper .dt-buttons .novedades-create-button {
        color: #fff !important;
        background-color: #1890ff !important;
        border-color: #1890ff !important;
    }

    #novedades-registro-table_wrapper .dt-buttons .novedades-create-button:hover,
    #novedades-registro-table_wrapper .dt-buttons .novedades-create-button:focus {
        background-color: #147ad9 !important;
        border-color: #1373cc !important;
    }

    #novedades-registro-table_wrapper .dt-buttons .novedades-massive-button {
        color: #212529 !important;
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
    }

    #novedades-registro-table_wrapper .dt-buttons .novedades-massive-button:hover,
    #novedades-registro-table_wrapper .dt-buttons .novedades-massive-button:focus {
        color: #212529 !important;
        background-color: #e0a800 !important;
        border-color: #d39e00 !important;
    }

    #novedades-registro-form .hm-select-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        overflow: hidden;
    }

    #novedades-registro-form .hm-select-label {
        display: block;
        flex: 1 1 auto;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #novedades-registro-form .hm-select-menu {
        max-height: min(60vh, 420px);
        overflow-y: auto;
        overscroll-behavior: contain;
    }

    #novedades-registro-form .hm-select-options {
        max-height: 35vh;
        overflow-y: auto;
    }

    #novedad-employee-dropdown .hm-select-menu {
        position: fixed !important;
        z-index: 1080;
        transform: none !important;
        max-height: min(48vh, 320px);
        overflow: hidden;
        padding: .5rem !important;
        border: 1px solid #d9e0e7;
        border-radius: .5rem;
        background: #fff;
        box-shadow: 0 .5rem 1.25rem rgba(33, 37, 41, .16);
        min-width: 0 !important;
    }

    #novedad-employee-dropdown #novedad-employee-options {
        max-height: min(36vh, 240px);
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: #c4cbd3 transparent;
    }

    #novedad-employee-dropdown #novedad-employee-options .dropdown-item {
        min-height: 38px;
        padding: .55rem .75rem;
        border-radius: .3rem;
        color: #343a40;
        line-height: 1.35;
    }

    #novedad-employee-dropdown #novedad-employee-options .dropdown-item:hover,
    #novedad-employee-dropdown #novedad-employee-options .dropdown-item:focus {
        background: #f1f6fc;
        color: #0d6efd;
    }

    #novedades-registro-form #novedad-employee-toggle {
        min-height: 38px;
        padding: .375rem .75rem;
        border: 1px solid #ced4da;
        border-radius: .375rem;
        background-color: #fff;
        color: #495057;
        font-size: 1rem;
        font-weight: 400;
        box-shadow: none;
    }

    #novedades-registro-form #novedad-employee-toggle,
    #novedades-registro-form #novedad-hours-toggle,
    #novedades-registro-form #novedad-range,
    #novedades-registro-form #novedad-type-toggle,
    #novedades-registro-form #novedad-date {
        width: 100%;
        height: 38px;
        min-height: 38px;
        box-sizing: border-box;
    }

    #novedades-registro-form #novedad-employee-toggle:hover {
        border-color: #adb5bd;
        background-color: #fff;
        color: #495057;
    }

    #novedades-registro-form #novedad-employee-toggle:focus,
    #novedades-registro-form #novedad-employee-toggle[aria-expanded="true"] {
        border-color: #86b7fe;
        background-color: #fff;
        color: #495057;
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
    }

    #novedad-employee-label {
        text-align: left;
    }

    #novedades-registro-form .novedades-registro-form-footer {
        display: flex;
        justify-content: flex-end;
    }

    #novedades-registro-form .modal-body {
        padding: 1.5rem;
        row-gap: 1.25rem;
    }

    #novedades-registro-form #novedad-date,
    #novedades-registro-form #novedad-range,
    #novedades-registro-form #novedad-hours-toggle,
    #novedades-registro-form #novedad-start-time,
    #novedades-registro-form #novedad-end-time {
        height: 38px;
        min-height: 38px;
        box-sizing: border-box;
    }

    #novedades-registro-form #novedad-notes {
        min-height: 220px;
    }

    @media (min-width: 768px) {
        #novedades-registro-form .novelty-date-column {
            flex: 0 0 25%;
            max-width: 25%;
        }

        #novedades-registro-form .novelty-range-column {
            flex: 0 0 10%;
            max-width: 10%;
        }

        #novedades-registro-form .novelty-hours-column,
        #novedades-registro-form .novelty-end-time-column {
            flex: 0 0 20%;
            max-width: 20%;
        }

        #novedades-registro-form .novelty-start-time-column {
            flex: 0 0 25%;
            max-width: 25%;
        }
    }

    #novedad-hours-dropdown .novedad-hours-menu,
    #novedad-massive-hours-dropdown .novedad-hours-menu {
        position: fixed !important;
        z-index: 1090;
        transform: none !important;
        overflow: hidden;
        padding: .35rem !important;
        border: 1px solid #d9e0e7;
        border-radius: .5rem;
        background: #fff;
        box-shadow: 0 .5rem 1.25rem rgba(33, 37, 41, .16);
    }

    #novedad-hours-options,
    #novedad-massive-hours-options {
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: #c4cbd3 transparent;
    }

    #novedad-hours-manual,
    #novedad-massive-hours-manual {
        padding: .35rem;
        border-bottom: 1px solid #e9ecef;
    }

    #novedad-hours-options .dropdown-item,
    #novedad-massive-hours-options .dropdown-item {
        min-height: 36px;
        padding: .45rem .7rem;
        border-radius: .3rem;
        color: #343a40;
        text-align: left;
    }

    #novedad-hours-options .dropdown-item:hover,
    #novedad-hours-options .dropdown-item:focus,
    #novedad-hours-options .dropdown-item.active,
    #novedad-massive-hours-options .dropdown-item:hover,
    #novedad-massive-hours-options .dropdown-item:focus,
    #novedad-massive-hours-options .dropdown-item.active {
        background: #eaf2ff;
        color: #0d6efd;
    }

    #novedades-registro-form #novedad-hours-toggle {
        min-height: 38px;
        border: 1px solid #ced4da;
        background: #fff;
        color: #495057;
        font-weight: 400;
        box-shadow: none;
    }

    #novedades-registro-form #novedad-hours-toggle:hover {
        border-color: #adb5bd;
        background: #fff;
        color: #495057;
    }

    #novedades-registro-form #novedad-hours-toggle:focus,
    #novedades-registro-form #novedad-hours-toggle[aria-expanded="true"] {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
    }

    #novedades-registro-form #novedad-hours-toggle:disabled {
        background: #e9ecef;
        color: #6c757d;
        opacity: 1;
    }

    #novedades-registro-massive-form #novedad-massive-hours-toggle {
        min-height: 38px;
        border: 1px solid #ced4da;
        background: #fff;
        color: #495057;
        font-weight: 400;
        box-shadow: none;
    }

    #novedades-registro-massive-form #novedad-massive-hours-toggle:hover {
        border-color: #adb5bd;
    }

    #novedades-registro-massive-form #novedad-massive-hours-toggle:focus,
    #novedades-registro-massive-form #novedad-massive-hours-toggle[aria-expanded="true"] {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
    }

    #novedades-registro-massive-form #novedad-massive-hours-toggle:disabled {
        background: #e9ecef;
        color: #6c757d;
        opacity: 1;
    }

    #novedades-registro-massive-form #novedad-massive-type,
    #novedades-registro-massive-form #novedad-massive-date,
    #novedades-registro-massive-form #novedad-massive-hours-toggle,
    #novedades-registro-massive-form #novedad-massive-start-time,
    #novedades-registro-massive-form #novedad-massive-end-time,
    #novedades-registro-massive-form .input-group-text {
        height: 42px;
        min-height: 42px;
        box-sizing: border-box;
    }

    #novedades-registro-form .novedades-registro-form-footer .btn {
        width: 120px;
        min-height: 40px;
        margin: 0;
    }

    #novedades-registro-form .novedades-registro-form-footer .btn + .btn {
        margin-left: 12px !important;
    }

    #novedades-registro-massive-modal .massive-employee-list {
        min-height: 280px;
        max-height: 42vh;
    }

    #novedades-registro-massive-modal .massive-employee-actions {
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: .5rem;
    }

    #novedades-registro-massive-modal .massive-employee-actions .btn {
        min-width: 54px;
    }

    #novedades-registro-massive-modal .massive-selection-count {
        color: #6c757d;
        font-size: .875rem;
    }

    @media (max-width: 575.98px) {
        #novedades-registro-form .novedades-registro-form-footer .btn {
            flex: 1 1 0;
            width: auto;
        }
    }

    #novedades-registro-detail-modal .modal-dialog {
        max-width: 860px;
    }

    #novedades-registro-detail-modal .modal-header {
        align-items: flex-start;
        padding: 1.1rem 1.25rem;
    }

    #novedades-registro-detail-modal .modal-title {
        font-weight: 700;
    }

    #novedades-registro-detail-subtitle {
        margin: .25rem 0 0;
        color: #6c757d;
        font-size: .875rem;
    }

    #novedades-registro-detail-fields {
        padding: 1.25rem;
        background: #f7f9fc;
    }

    #novedades-registro-detail-fields .card {
        overflow: hidden;
        border-color: #e5eaf1 !important;
        border-radius: .65rem;
        box-shadow: 0 .15rem .5rem rgba(28, 39, 60, .04);
    }

    #novedades-registro-detail-fields .card-header {
        padding: .7rem 1rem;
        border-bottom-color: #e9edf3;
        background: #fff;
        color: #334155;
        font-size: .9rem;
        font-weight: 700;
    }

    #novedades-registro-detail-fields .card-body {
        padding: 1rem;
    }

    #novedades-registro-detail-fields .detail-item {
        min-width: 0;
    }

    #novedades-registro-detail-fields .detail-label {
        margin-bottom: .3rem;
        color: #748094;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .045em;
        text-transform: uppercase;
    }

    #novedades-registro-detail-fields .detail-value {
        color: #243044;
        font-size: .95rem;
        font-weight: 500;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    #novedades-registro-detail-fields .detail-value.is-empty {
        color: #9aa3b2;
        font-weight: 400;
    }

    #novedades-registro-detail-modal .modal-footer {
        padding: .75rem 1.25rem;
    }

    @media (max-width: 575.98px) {
        #novedades-registro-detail-fields {
            padding: .85rem;
        }

        #novedades-registro-detail-fields .card-body {
            padding: .85rem;
        }
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Novedades</h1>
</section>

<div id="novedades-registro-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card mt-3">
    <div class="card-body">
        <div class="table-responsive">
            <table id="novedades-registro-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr><th>Fecha</th><th>Día</th><th>Operario</th><th>Novedad</th><th>Tiempo Novedad</th><th>Horas laborales</th><th>Horario</th><th>Notas</th><th>Acciones</th></tr>
                </thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="novedades-registro-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form id="novedades-registro-form" class="modal-content">
            <div class="modal-header">
                <h2 id="novedades-registro-form-title" class="modal-title h5">Reportar novedad</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="novedad-type-toggle">Tipo de novedad</label>
                    <div class="dropdown">
                        <button id="novedad-type-toggle" class="btn btn-outline-secondary dropdown-toggle w-100 text-start hm-select-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-haspopup="listbox" aria-required="true">
                            <span id="novedad-type-label" class="hm-select-label">Seleccione un tipo de novedad</span>
                        </button>
                        <div class="dropdown-menu w-100 p-2 hm-select-menu">
                            <input id="novedad-type-search" class="form-control form-control-sm mb-2" type="search" placeholder="Buscar novedad..." autocomplete="off" aria-label="Buscar tipo de novedad">
                            <div id="novedad-type-options" class="hm-select-options" role="listbox" aria-label="Tipos de novedad"></div>
                        </div>
                    </div>
                    <select id="novedad-type" name="IdNovedad" class="visually-hidden" tabindex="-1" aria-hidden="true">
                        <option value="">Seleccione un tipo de novedad</option>
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="novedad-employee-toggle">Operario</label>
                    <div id="novedad-employee-dropdown" class="dropdown">
                        <button id="novedad-employee-toggle" class="btn dropdown-toggle w-100 text-start hm-select-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span id="novedad-employee-label" class="hm-select-label">Seleccione...</span>
                        </button>
                        <div class="dropdown-menu p-2 hm-select-menu">
                            <input id="novedad-employee-search" class="form-control form-control-sm mb-2" type="search" placeholder="Buscar..." autocomplete="off" aria-label="Buscar operario">
                            <div id="novedad-employee-options" class="hm-select-options"></div>
                        </div>
                    </div>
                    <input id="novedad-employee" name="idOperario" type="hidden" required>
                </div>
                <div class="col-12 novelty-date-column">
                    <label class="form-label" for="novedad-date">Fecha</label>
                    <input id="novedad-date" name="Fecha" class="form-control" type="text" placeholder="Seleccione una o varias fechas" autocomplete="off" readonly required>
                </div>
                <div class="col-12 novelty-range-column">
                    <label class="form-label" for="novedad-range">Rango</label>
                    <input id="novedad-range" class="form-control" type="text" readonly>
                </div>
                <div class="col-12 novelty-hours-column">
                    <label class="form-label" for="novedad-hours-toggle">Horas novedad</label>
                    <div id="novedad-hours-dropdown" class="dropdown">
                        <button id="novedad-hours-toggle" class="btn dropdown-toggle w-100 text-start hm-select-toggle" type="button" aria-expanded="false">
                            <span id="novedad-hours-label" class="hm-select-label">—</span>
                        </button>
                        <div id="novedad-hours-menu" class="dropdown-menu novedad-hours-menu">
                            <div id="novedad-hours-manual" class="novedad-hours-manual">
                                <label class="visually-hidden" for="novedad-hours-manual-input">Ingrese horas manualmente</label>
                                <div class="input-group input-group-sm">
                                    <input id="novedad-hours-manual-input" class="form-control" type="number" min="0.01" max="24" step="0.01" placeholder="Horas (ej. 1.5)">
                                    <button id="novedad-hours-manual-apply" class="btn btn-primary" type="button">Usar</button>
                                </div>
                            </div>
                            <div id="novedad-hours-options" role="listbox" aria-label="Duración en horas y minutos"></div>
                        </div>
                    </div>
                    <select id="novedad-hours-per-day" name="HorasPorDia" class="visually-hidden" tabindex="-1" aria-hidden="true">
                        <option value="">Seleccione las horas</option>
                    </select>
                </div>
                <div class="col-6 novelty-start-time-column">
                    <label class="form-label" for="novedad-start-time">Hora de inicio</label>
                    <select id="novedad-start-time" class="form-select" disabled>
                        <option value="">Seleccione la hora</option>
                    </select>
                </div>
                <div class="col-6 novelty-end-time-column">
                    <label class="form-label" for="novedad-end-time">Hora de fin</label>
                    <input id="novedad-end-time" class="form-control" type="time" min="07:00" max="22:00" readonly disabled>
                </div>
                <div class="col-12">
                    <label class="form-label" for="novedad-notes">Notas</label>
                    <textarea id="novedad-notes" name="Notas" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer novedades-registro-form-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="novedades-registro-massive-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form id="novedades-registro-massive-form" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Registrar novedad masiva</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="novedad-massive-type">Tipo de novedad</label>
                    <select id="novedad-massive-type" class="form-select" required>
                        <option value="">Seleccione un tipo de novedad masiva</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="novedad-massive-date">Fecha</label>
                    <input id="novedad-massive-date" class="form-control" type="date" required>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label" for="novedad-massive-hours-toggle">Horas novedad</label>
                    <div id="novedad-massive-hours-dropdown" class="dropdown">
                        <button id="novedad-massive-hours-toggle" class="btn dropdown-toggle w-100 text-start hm-select-toggle" type="button" aria-expanded="false">
                            <span id="novedad-massive-hours-label" class="hm-select-label">—</span>
                        </button>
                        <div id="novedad-massive-hours-menu" class="dropdown-menu novedad-hours-menu">
                            <div id="novedad-massive-hours-manual" class="novedad-hours-manual">
                                <label class="visually-hidden" for="novedad-massive-hours-manual-input">Ingrese horas manualmente</label>
                                <div class="input-group input-group-sm">
                                    <input id="novedad-massive-hours-manual-input" class="form-control" type="number" min="0.01" max="24" step="0.01" placeholder="Horas (ej. 1.5)">
                                    <button id="novedad-massive-hours-manual-apply" class="btn btn-primary" type="button">Usar</button>
                                </div>
                            </div>
                            <div id="novedad-massive-hours-options" role="listbox" aria-label="Duración en horas y minutos"></div>
                        </div>
                    </div>
                    <select id="novedad-massive-hours" class="visually-hidden" tabindex="-1" aria-hidden="true">
                        <option value="">Seleccione las horas</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="novedad-massive-start-time">Hora de inicio</label>
                    <select id="novedad-massive-start-time" class="form-select" disabled>
                        <option value="">Seleccione la hora</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="novedad-massive-end-time">Hora de fin</label>
                    <input id="novedad-massive-end-time" class="form-control" type="time" readonly disabled>
                </div>
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <label class="form-label mb-0" for="novedad-massive-available">Personal activo</label>
                        <span id="novedad-massive-count" class="massive-selection-count"></span>
                    </div>
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-md-5">
                            <label class="visually-hidden" for="novedad-massive-filter">Filtrar personal disponible</label>
                            <input id="novedad-massive-filter" class="form-control form-control-sm mb-2" type="search" placeholder="Filtrar personal disponible..." autocomplete="off">
                            <label class="form-label small mb-2" for="novedad-massive-available">Disponible / excluido</label>
                            <select id="novedad-massive-available" class="form-select massive-employee-list" multiple aria-label="Personal activo disponible"></select>
                        </div>
                        <div class="col-12 col-md-2 massive-employee-actions">
                            <button id="novedad-massive-add" class="btn btn-outline-primary" type="button" aria-label="Agregar seleccionados">&gt;&gt;</button>
                            <button id="novedad-massive-remove" class="btn btn-outline-secondary" type="button" aria-label="Devolver seleccionados">&lt;&lt;</button>
                        </div>
                        <div class="col-12 col-md-5">
                            <label class="form-label small mb-2" for="novedad-massive-selected">Se registrará para</label>
                            <label class="visually-hidden" for="novedad-massive-selected-filter">Filtrar personal seleccionado</label>
                            <input id="novedad-massive-selected-filter" class="form-control form-control-sm mb-2" type="search" placeholder="Filtrar personal seleccionado..." autocomplete="off">
                            <select id="novedad-massive-selected" class="form-select massive-employee-list" multiple aria-label="Personal incluido en el registro masivo"></select>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-2">
                        <button id="novedad-massive-add-all" class="btn btn-sm btn-link px-0" type="button">Agregar todo el personal disponible</button>
                        <button id="novedad-massive-remove-all" class="btn btn-sm btn-link px-0" type="button">Devolver todo el personal</button>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label" for="novedad-massive-notes">Notas</label>
                    <textarea id="novedad-massive-notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button id="novedad-massive-submit" type="submit" class="btn btn-primary">Registrar seleccionados</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="novedades-registro-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title h5 mb-0">Detalle de novedad</h2>
                    <p id="novedades-registro-detail-subtitle">Información completa del registro</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="novedades-registro-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button></div>
        </div>
    </div>
</div>

<script>
    window.novedadesRegistroConfig = <?= json_encode(
        ['endpoint' => '/Produccion/api/novedades', 'catalogEndpoint' => '/Produccion/api/catalogo-novedades', 'employeesEndpoint' => '/Produccion/api/parametros/empleados', 'schedulesEndpoint' => '/Produccion/api/horarios-laborales', 'holidaysEndpoint' => '/Produccion/api/festivos', 'authEndpoint' => '/Produccion/api/auth/me', 'detailGroups' => $detailGroups, 'massiveNoveltyPresets' => $massiveNoveltyPresets],
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
    ) ?>;
</script>
<script>
(() => {
    'use strict';
    const config = window.novedadesRegistroConfig;
    const table = $('#novedades-registro-table');
    const form = document.getElementById('novedades-registro-form');
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('novedades-registro-form-modal'));
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('novedades-registro-detail-modal'));
    const errorBox = document.getElementById('novedades-registro-error');
    const typeSelect = document.getElementById('novedad-type');
    const typeToggle = document.getElementById('novedad-type-toggle');
    const typeLabel = document.getElementById('novedad-type-label');
    const typeSearch = document.getElementById('novedad-type-search');
    const typeOptions = document.getElementById('novedad-type-options');
    const employeeSelect = document.getElementById('novedad-employee');
    const employeeToggle = document.getElementById('novedad-employee-toggle');
    const employeeLabel = document.getElementById('novedad-employee-label');
    const employeeSearch = document.getElementById('novedad-employee-search');
    const employeeOptions = document.getElementById('novedad-employee-options');
    const employeeMenu = document.querySelector('#novedad-employee-dropdown .hm-select-menu');
    const dateInput = document.getElementById('novedad-date');
    const permissionHoursInput = document.getElementById('novedad-hours-per-day');
    const permissionHoursToggle = document.getElementById('novedad-hours-toggle');
    const permissionHoursLabel = document.getElementById('novedad-hours-label');
    const permissionHoursMenu = document.getElementById('novedad-hours-menu');
    const permissionHoursOptions = document.getElementById('novedad-hours-options');
    const permissionHoursManual = document.getElementById('novedad-hours-manual');
    const permissionHoursManualInput = document.getElementById('novedad-hours-manual-input');
    const permissionHoursManualApply = document.getElementById('novedad-hours-manual-apply');
    const notesInput = document.getElementById('novedad-notes');
    const rangeInput = document.getElementById('novedad-range');
    const startTimeInput = document.getElementById('novedad-start-time');
    const endTimeInput = document.getElementById('novedad-end-time');
    const detailFields = document.getElementById('novedades-registro-detail-fields');
    const detailSubtitle = document.getElementById('novedades-registro-detail-subtitle');
    const massiveForm = document.getElementById('novedades-registro-massive-form');
    const massiveModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('novedades-registro-massive-modal'));
    const massiveTypeSelect = document.getElementById('novedad-massive-type');
    const massiveDateInput = document.getElementById('novedad-massive-date');
    const massiveAvailableSelect = document.getElementById('novedad-massive-available');
    const massiveSelectedSelect = document.getElementById('novedad-massive-selected');
    const massiveFilterInput = document.getElementById('novedad-massive-filter');
    const massiveSelectedFilterInput = document.getElementById('novedad-massive-selected-filter');
    const massiveSelectionCount = document.getElementById('novedad-massive-count');
    const massiveHoursInput = document.getElementById('novedad-massive-hours');
    const massiveNotesInput = document.getElementById('novedad-massive-notes');
    const massiveSubmitButton = document.getElementById('novedad-massive-submit');
    const massiveStartTimeInput = document.getElementById('novedad-massive-start-time');
    const massiveEndTimeInput = document.getElementById('novedad-massive-end-time');
    const massiveHoursToggle = document.getElementById('novedad-massive-hours-toggle');
    const massiveHoursLabel = document.getElementById('novedad-massive-hours-label');
    const massiveHoursMenu = document.getElementById('novedad-massive-hours-menu');
    const massiveHoursOptions = document.getElementById('novedad-massive-hours-options');
    const massiveHoursManual = document.getElementById('novedad-massive-hours-manual');
    const massiveHoursManualInput = document.getElementById('novedad-massive-hours-manual-input');
    const massiveHoursManualApply = document.getElementById('novedad-massive-hours-manual-apply');
    const normalize = (value) => String(value == null ? '' : value).toLocaleLowerCase('es').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]/g, '');
    const datePicker = new Datepicker(dateInput, {
        format: 'dd/mm/yyyy',
        maxNumberOfDates: 0,
        dateDelimiter: ', ',
        autohide: false
    });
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
    function currentWeekDateRange() {
        const today = new Date();
        const start = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        const daysFromMonday = (start.getDay() + 6) % 7;
        start.setDate(start.getDate() - daysFromMonday);
        const end = new Date(start);
        end.setDate(start.getDate() + 6);
        const toLocalIsoDate = (date) => [
            date.getFullYear(),
            String(date.getMonth() + 1).padStart(2, '0'),
            String(date.getDate()).padStart(2, '0')
        ].join('-');
        return { start: toLocalIsoDate(start), end: toLocalIsoDate(end) };
    }
    function firstDayOfPreviousMonth() {
        const today = new Date();
        const date = new Date(today.getFullYear(), today.getMonth() - 1, 1);
        return [
            date.getFullYear(),
            String(date.getMonth() + 1).padStart(2, '0'),
            String(date.getDate()).padStart(2, '0')
        ].join('-');
    }
    const dateOnly = (value) => toIsoDate(value);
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
    const valueFrom = (row, aliases) => {
        const names = aliases.map(normalize);
        const key = Object.keys(row || {}).find((candidate) => names.includes(normalize(candidate)));
        return key === undefined ? '' : row[key];
    };
    const showError = (message) => {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    };
    const showFormValidationAlert = (title, message) => showSweetAlert({
        icon: 'error',
        title,
        text: message,
        width: '640px',
        confirmButtonText: 'Entendido',
        confirmButtonColor: '#198754'
    });
    const showMissingScheduleAlert = (date) => showFormValidationAlert(
        'No hay horario laboral configurado',
        `No se puede guardar la novedad para el ${formatDate(date)}. Dia inactivo.`
    );
    async function request(url, method = 'GET', body) {
        const response = await fetch(url, {
            method, credentials: 'same-origin',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
            body: body === undefined ? undefined : JSON.stringify(body)
        });
        const text = await response.text();
        let payload;
        try { payload = text ? JSON.parse(text) : {}; }
        catch { throw new Error('El servidor devolvió una respuesta no válida.'); }
        if (!response.ok || payload.success === false) throw new Error(payload.message || payload.error || 'La operación no pudo completarse.');
        return payload;
    }
    function rowsFrom(payload, keys) {
        if (Array.isArray(payload)) return payload;
        for (const key of keys) if (Array.isArray(payload && payload[key])) return payload[key];
        throw new Error('La respuesta del servidor no contiene los datos esperados.');
    }
    let tableApi;
    let loadedRows = [];
    let editingRow = null;
    let catalogRows = [];
    let employeeRows = [];
    let scheduleRows = [];
    let holidayDates = new Set();
    let referenceDataLoaded = false;
    let supervisorSession = { id: '', name: '' };
    const aliases = {
        id: ['idRegistroNovedad', 'IdRegistroNovedad', 'id_registro_novedad'],
        typeId: ['IdNovedad', 'idNovedad', 'id_novedad'],
        employeeId: ['idOperario', 'IdOperario', 'id_operario'],
        employeeName: ['Operario', 'operario'],
        supervisorId: ['idSupervisor', 'IdSupervisor', 'id_supervisor'],
        date: ['Fecha', 'fecha', 'FechaInicio', 'fechaInicio', 'fecha_inicio'],
        hours: ['Horas', 'horas'],
        hoursPerDay: ['HorasPorDia', 'horasPorDia', 'horas_por_dia'],
        startTime: ['HoraInicio', 'horaInicio', 'hora_inicio'],
        endTime: ['HoraFin', 'horaFin', 'hora_fin'],
        notes: ['Notas', 'notas']
    };
    function employeeId(employee) {
        return valueFrom(employee, [
            'Cedula', 'cedula', 'idEmpleado', 'IdEmpleado', 'id_empleado',
            'idOperario', 'IdOperario', 'Documento', 'documento', 'identificacion',
            'identificación', 'NumeroDocumento', 'numero_documento', 'NumeroIdentificacion',
            'numero_identificacion', 'idPersonal', 'IdPersonal', 'CodigoEmpleado', 'codigo_empleado'
        ]);
    }
    function employeeName(employee) {
        return valueFrom(employee, ['Nombres', 'nombres', 'Nombre', 'nombre', 'NombreCompleto', 'nombre_completo', 'name']);
    }
    function employeeLogin(employee) {
        const login = valueFrom(employee, ['Usuario', 'usuario', 'username', 'userName', 'login', 'cuenta', 'codigoUsuario']);
        return isEmail(login) ? '' : login;
    }
    function isEmail(value) {
        return String(value || '').includes('@');
    }
    function normalizeIdentifier(value) {
        return String(value || '').replace(/\D/g, '').replace(/^0+(?=\d)/, '');
    }
    async function supervisorNameFor(row) {
        const directName = valueFrom(row, [
            'supervisor', 'nombreUsuario', 'NombreUsuario', 'NombreSupervisor', 'supervisorNombre',
            'nombre_supervisor', 'NombreCreador', 'nombreCreador'
        ]);
        const creatorId = valueFrom(row, aliases.supervisorId);
        const creatorName = valueFrom(row, [
            'supervisor', 'nombreUsuario', 'NombreUsuario', 'NombreSupervisor', 'supervisorNombre',
            'nombre_supervisor', 'NombreCreador', 'nombreCreador', 'Supervisor', 'supervisor',
            'UsuarioRegistro', 'usuario_registro',
            'CreadoPor', 'creado_por', 'createdBy', 'created_by'
        ]);
        const creator = creatorId || creatorName;
        const id = creator && typeof creator === 'object'
            ? valueFrom(creator, ['idSupervisor', 'idEmpleado', 'idUsuario', 'Cedula', 'id'])
            : creatorId;
        const login = creator && typeof creator === 'object'
            ? valueFrom(creator, ['Usuario', 'usuario', 'username', 'login'])
            : creatorName;
        if (directName && !isEmail(directName) && !/^\d+$/.test(String(directName).trim())) {
            return String(directName).trim();
        }
        const matchedEmployee = employeeRows.find((employee) =>
            (id && String(employeeId(employee)).trim() === String(id).trim())
            || (login && String(employeeLogin(employee)).trim().toLowerCase() === String(login).trim().toLowerCase())
            || (creator && String(employeeName(employee)).trim().toLowerCase() === String(creator).trim().toLowerCase())
        );
        if (matchedEmployee && employeeName(matchedEmployee)) return String(employeeName(matchedEmployee));
        if (directName && !isEmail(directName) && !/^\d+$/.test(String(directName).trim())) return String(directName).trim();
        if (creator && /\s/.test(String(creator).trim()) && !isEmail(creator)) return String(creator).trim();
        return normalizeIdentifier(supervisorSession.id) === normalizeIdentifier(id)
            ? supervisorSession.name
            : 'Nombre no disponible';
    }
    function selectedDates() {
        const values = datePicker.getDate('yyyy-mm-dd');
        return [...new Set((Array.isArray(values) ? values : values ? [values] : [])
            .map(toIsoDate)
            .filter(Boolean))]
            .sort();
    }
    function isWeekend(isoDate) {
        const [year, month, day] = isoDate.split('-').map(Number);
        const weekday = new Date(year, month - 1, day).getDay();
        return weekday === 0 || weekday === 6;
    }
    function isHoliday(isoDate) {
        return holidayDates.has(isoDate);
    }
    function skippedDatesMessage(weekendCount, holidayCount) {
        const skipped = [];
        if (weekendCount) skipped.push(`${weekendCount} ${weekendCount === 1 ? 'día de fin de semana' : 'días de fin de semana'}`);
        if (holidayCount) skipped.push(`${holidayCount} ${holidayCount === 1 ? 'festivo' : 'festivos'}`);
        return skipped.length ? ` Se omitieron ${skipped.join(' y ')}.` : '';
    }
    function scheduleForDate(isoDate) {
        const [year, month, day] = isoDate.split('-').map(Number);
        const weekday = new Date(year, month - 1, day).getDay();
        if (weekday === 0 || weekday === 6) return null;
        return scheduleRows.find((schedule) =>
            Number(valueFrom(schedule, ['DiaSemana', 'DíaSemana', 'dia_semana', 'diaSemana'])) === weekday
        ) || null;
    }
    function hoursForSchedule(schedule) {
        const toMinutes = (value) => {
            const match = String(value || '').match(/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/);
            if (!match) return null;
            const hours = Number(match[1]);
            const minutes = Number(match[2]);
            const seconds = Number(match[3] || 0);
            if (hours > 23 || minutes > 59 || seconds > 59) return null;
            return hours * 60 + minutes + seconds / 60;
        };
        const entry = toMinutes(valueFrom(schedule, ['Entrada', 'entrada']));
        const exit = toMinutes(valueFrom(schedule, ['Salida', 'salida']));
        const lunchValue = valueFrom(schedule, ['AlmuerzoMinutos', 'almuerzoMinutos', 'almuerzo_minutos']);
        const lunch = Number(lunchValue);
        if (entry === null || exit === null || lunchValue === '' || lunchValue === null || !Number.isFinite(lunch) || lunch < 0 || exit <= entry) return null;
        const hours = (exit - entry - lunch) / 60;
        return hours >= 0 ? Math.round(hours * 100) / 100 : null;
    }
    function normalizedTime(value) {
        const match = String(value || '').match(/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/);
        if (!match) return '';
        const hours = Number(match[1]);
        const minutes = Number(match[2]);
        const seconds = Number(match[3] || 0);
        if (hours > 23 || minutes > 59 || seconds > 59) return '';
        return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
    }
    function scheduleTime(schedule, aliases) {
        return normalizedTime(valueFrom(schedule, aliases));
    }
    function ensureStartTimeOption(time) {
        const normalized = normalizedTime(time);
        if (normalized && !Array.from(startTimeInput.options).some((option) => option.value === normalized)) {
            startTimeInput.add(new Option(normalized, normalized));
        }
        return normalized;
    }
    function populateStartTimeOptions() {
        const minutes = ['00', '10', '15', '30', '45'];
        for (let hour = 7; hour <= 17; hour += 1) {
            const availableMinutes = hour === 17 ? ['00'] : minutes;
            availableMinutes.forEach((minute) => {
                const time = `${String(hour).padStart(2, '0')}:${minute}`;
                startTimeInput.add(new Option(time, time));
                massiveStartTimeInput.add(new Option(time, time));
            });
        }
    }
    function renderMassiveHoursOptions() {
        massiveHoursOptions.replaceChildren();
        Array.from(massiveHoursInput.options).filter((option) => option.value !== '').forEach((option) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'dropdown-item';
            button.textContent = formatStoredPermissionHours(option.value);
            button.setAttribute('role', 'option');
            button.setAttribute('aria-selected', String(option.value === massiveHoursInput.value));
            button.disabled = option.disabled || massiveHoursInput.disabled;
            button.addEventListener('mousedown', (event) => event.preventDefault());
            button.addEventListener('click', () => {
                massiveHoursInput.value = option.value;
                massiveHoursLabel.textContent = button.textContent;
                renderMassiveHoursOptions();
                updateMassiveTimes();
                closeMassiveHoursMenu();
            });
            massiveHoursOptions.append(button);
        });
    }
    function ensureMassiveStartTimeOption(time) {
        const normalized = normalizedTime(time);
        if (normalized && !Array.from(massiveStartTimeInput.options).some((option) => option.value === normalized)) {
            massiveStartTimeInput.add(new Option(normalized, normalized));
        }
        return normalized;
    }
    function updateMassiveTimes() {
        const selected = massivePresetsByType.get(massiveTypeSelect.value);
        const range = String(valueFrom(selected && selected.catalogItem, ['rango', 'Rango']) || '').trim().toUpperCase();
        const usesWorkdayHours = range === 'SI' || range === 'COMPLETO';
        const date = toIsoDate(massiveDateInput.value);
        const schedule = usesWorkdayHours && date ? scheduleForDate(date) : null;
        massiveHoursInput.disabled = usesWorkdayHours;
        massiveHoursToggle.disabled = usesWorkdayHours;
        const startTime = usesWorkdayHours && schedule
            ? ensureMassiveStartTimeOption(scheduleTime(schedule, ['Entrada', 'entrada']))
            : massiveStartTimeInput.value;
        if (usesWorkdayHours && schedule) {
            const workdayHours = hoursForSchedule(schedule);
            if (workdayHours !== null) {
                const value = String(workdayHours);
                if (!Array.from(massiveHoursInput.options).some((option) => option.value === value)) {
                    massiveHoursInput.add(new Option(formatStoredPermissionHours(value), value));
                }
                massiveHoursInput.value = value;
            }
        }
        massiveHoursLabel.textContent = massiveHoursInput.value
            ? formatStoredPermissionHours(massiveHoursInput.value)
            : '—';
        renderMassiveHoursOptions();
        massiveStartTimeInput.disabled = !selected || usesWorkdayHours;
        if (usesWorkdayHours) {
            massiveStartTimeInput.value = startTime;
            massiveEndTimeInput.value = schedule
                ? scheduleTime(schedule, ['Salida', 'salida'])
                : '';
            massiveEndTimeInput.disabled = !schedule;
            return;
        }
        massiveEndTimeInput.value = endTimeForDuration(startTime, massiveHoursInput.value);
        massiveEndTimeInput.disabled = !selected || !massiveEndTimeInput.value;
    }
    function endTimeForDuration(start, hours) {
        const normalizedStart = normalizedTime(start);
        const duration = Number(hours);
        if (!normalizedStart || !Number.isFinite(duration) || duration <= 0) return '';
        const [startHour, startMinute] = normalizedStart.split(':').map(Number);
        const endMinutes = startHour * 60 + startMinute + Math.round(duration * 60);
        if (endMinutes > 22 * 60) return '';
        return `${String(Math.floor(endMinutes / 60)).padStart(2, '0')}:${String(endMinutes % 60).padStart(2, '0')}`;
    }
    function updateNoveltyTimes() {
        const dates = selectedDates();
        const range = rangeInput.value;
        const usesWorkdayHours = range === 'SI' || range === 'COMPLETO';
        startTimeInput.disabled = !range || usesWorkdayHours;
        endTimeInput.disabled = !range || usesWorkdayHours;
        endTimeInput.title = '';
        if (usesWorkdayHours) {
            const schedule = dates.length === 1 ? scheduleForDate(dates[0]) : null;
            startTimeInput.value = schedule ? ensureStartTimeOption(scheduleTime(schedule, ['Entrada', 'entrada'])) : '';
            endTimeInput.value = schedule ? scheduleTime(schedule, ['Salida', 'salida']) : '';
            if (dates.length > 1) {
                startTimeInput.title = 'El horario se asignará según el día de cada fecha seleccionada.';
                endTimeInput.title = startTimeInput.title;
            }
            return;
        }
        endTimeInput.value = range === 'NO'
            ? endTimeForDuration(startTimeInput.value, permissionHoursInput.value)
            : '';
    }
    function workdayHoursForRow(row) {
        const date = dateOnly(valueFrom(row, aliases.date));
        const schedule = date ? scheduleForDate(date) : null;
        if (!schedule) return valueFrom(row, aliases.hoursPerDay);
        return hoursForSchedule(schedule) ?? valueFrom(row, aliases.hoursPerDay);
    }
    function weekdayForRow(row) {
        const date = dateOnly(valueFrom(row, aliases.date));
        if (!date) return '';
        const [year, month, day] = date.split('-').map(Number);
        return ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'][
            new Date(year, month - 1, day).getDay()
        ];
    }
    function renderTable(rows, loading = false) {
        loadedRows = loading ? [] : rows;
        table.attr('aria-busy', String(loading));
        if (tableApi) {
            tableApi.settings()[0].oLanguage.sEmptyTable = loading
                ? 'Cargando novedades...'
                : 'No hay novedades registradas';
            tableApi.clear().rows.add(rows).draw();
            return;
        }
        const role = normalize(document.body.dataset.userRole || localStorage.getItem('rol') || localStorage.getItem('role') || '');
        tableApi = table.DataTable({
            data: rows,
            columns: [
                { data: null, render: (_, __, row) => renderTableCell(formatDate(valueFrom(row, aliases.date)), row) },
                { data: null, render: (_, __, row) => renderTableCell(weekdayForRow(row), row) },
                { data: null, render: (_, __, row) => renderTableCell(valueFrom(row, aliases.employeeName), row) },
                { data: null, render: (_, __, row) => renderTableCell(valueFrom(row, ['Tipo', 'tipo']), row) },
                { data: null, render: (_, __, row) => renderTableCell(valueFrom(row, aliases.hours), row) },
                { data: null, render: (_, __, row) => renderTableCell(workdayHoursForRow(row) ?? '—', row) },
                { data: null, render: (_, __, row) => renderTableCell([
                    normalizedTime(valueFrom(row, aliases.startTime)),
                    normalizedTime(valueFrom(row, aliases.endTime))
                ].filter(Boolean).join(' - ') || '—', row) },
                { data: null, render: (_, __, row) => renderTableCell(valueFrom(row, aliases.notes) || '—', row) },
                { data: null, orderable: false, searchable: false, render: (_, __, row, meta) =>
                    `${role.includes('supervisor') ? '' : `<button type="button" class="btn btn-sm btn-outline-info js-registro-view" data-row="${meta.row}">Ver</button> `}` +
                    `<button type="button" class="btn btn-sm btn-outline-primary js-registro-edit" data-row="${meta.row}">Editar</button> ` +
                    `<button type="button" class="btn btn-sm btn-outline-danger js-registro-delete" data-row="${meta.row}">Eliminar</button>` }
            ],
            dom: 'Blfrtip', responsive: true, deferRender: true, processing: true, order: [[0, 'desc']], pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros', infoEmpty: 'No hay registros para mostrar',
                emptyTable: loading ? 'Cargando novedades...' : 'No hay novedades registradas',
                paginate: { previous: 'Anterior', next: 'Siguiente' }
            },
            buttons: [
                { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'NOVEDADES', exportOptions: { columns: ':not(:last-child)' } },
                { text: 'Reportar novedad', className: 'btn-primary novedades-create-button', action: () => openForm(null) },
                { text: 'Masivo', className: 'btn-warning novedades-massive-button', action: () => openMassiveForm() }
            ]
        });
        tableApi.button(0).disable();
    }
    function renderTableCell(value) {
        return $('<span>').text(value).prop('outerHTML');
    }
    async function loadTable() {
        errorBox.classList.add('d-none');
        const now = new Date();
        const monthStart = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-01`;
        const monthEnd = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate()).padStart(2, '0')}`;
        const rows = rowsFrom(await request(config.endpoint), ['novedades', 'data', 'rows']);
        renderTable(rows.filter((row) => {
            const date = dateOnly(valueFrom(row, aliases.date));
            return date >= monthStart && date <= monthEnd;
        }));
        tableApi.button(0).enable();
        return rows;
    }
    function setOptions(select, entries, placeholder, selected = '') {
        select.replaceChildren(new Option(placeholder, ''));
        entries.forEach((entry) => select.add(new Option(entry.label, String(entry.value))));
        select.value = String(selected || '');
    }
    function filterNoveltyTypes(term) {
        const query = String(term || '').trim().toLocaleLowerCase('es');
        const options = catalogRows.map((item) => ({
            value: valueFrom(item, ['IdNovedad', 'idNovedad', 'id_novedad']),
            label: String(valueFrom(item, ['Tipo', 'tipo']))
        })).filter((item) => item.value && item.label
            && (!query || item.label.toLocaleLowerCase('es').includes(query)));
        typeOptions.replaceChildren();
        options.forEach((option) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'dropdown-item text-wrap';
            button.setAttribute('role', 'option');
            button.setAttribute('aria-selected', String(String(option.value) === typeSelect.value));
            button.textContent = option.label;
            button.addEventListener('click', () => {
                typeSelect.value = String(option.value);
                typeLabel.textContent = option.label;
                typeSelect.dispatchEvent(new Event('change'));
                typeSearch.value = '';
                filterNoveltyTypes('');
                bootstrap.Dropdown.getOrCreateInstance(typeToggle).hide();
            });
            typeOptions.append(button);
        });
        if (!options.length) {
            const empty = document.createElement('span');
            empty.className = 'dropdown-item-text text-muted';
            empty.textContent = 'Sin resultados';
            typeOptions.append(empty);
        }
    }
    function updateSelectedRange() {
        const selectedType = catalogRows.find((item) =>
            String(valueFrom(item, ['IdNovedad', 'idNovedad', 'id_novedad'])) === typeSelect.value
        );
        const range = String(selectedType ? valueFrom(selectedType, ['rango', 'Rango']) || '' : '').trim().toUpperCase();
        rangeInput.value = range;
        const allowsMultipleDates = range === 'SI' && !editingRow;
        datePicker.setOptions({ maxNumberOfDates: allowsMultipleDates ? 0 : 1 });
        const dates = selectedDates();
        if (!allowsMultipleDates && dates.length > 1) {
            const [year, month, day] = dates[0].split('-').map(Number);
            datePicker.setDate(new Date(year, month - 1, day));
        }
        permissionHoursInput.disabled = range === 'SI';
        permissionHoursInput.readOnly = range === 'COMPLETO';
        updatePermissionHours();
    }
    function formatHourValue(hours) {
        if (Number.isInteger(hours)) return hours.toFixed(1);
        return String(Number(hours.toFixed(2)));
    }
    function formatPermissionHours(hours) {
        const minutes = Math.round(hours * 60);
        if (hours > 0 && hours < 1 && [10, 15, 30, 45].includes(minutes)) {
            return `${minutes} min`;
        }
        return formatHourValue(hours);
    }
    function permissionHoursInHours(value) {
        return Number(value);
    }
    function formatStoredPermissionHours(value) {
        return formatPermissionHours(Number(value));
    }
    function permissionHoursStorageValue(hours) {
        return String(hours);
    }
    function findHoursOption(hours) {
        const label = formatHourValue(hours);
        return Array.from(permissionHoursInput.options).find((option) =>
            option.value !== '' && (
                Math.abs(Number(option.value) - hours) < 0.000001
                || Math.abs(permissionHoursInHours(option.value) - hours) < 0.000001
                || formatHourValue(permissionHoursInHours(option.value)) === label
            )
        );
    }
    function setHoursSelection(hours) {
        let option = Number.isFinite(hours) && hours > 0 ? findHoursOption(hours) : null;
        if (!option && Number.isFinite(hours) && hours > 0) {
            option = new Option(formatPermissionHours(hours), String(hours));
            option.dataset.manual = 'true';
            permissionHoursInput.add(option);
        }
        permissionHoursInput.value = option ? option.value : '';
        permissionHoursLabel.textContent = option
            ? option.textContent
            : rangeInput.value === 'COMPLETO' && Number.isFinite(hours) && hours > 0
                ? formatHourValue(hours)
                : '—';
        renderHoursOptions();
    }
    function populateHoursOptions() {
        [10, 15, 30, 45].forEach((minutes) => {
            permissionHoursInput.add(new Option(`${minutes} min`, String(minutes / 60)));
            massiveHoursInput.add(new Option(`${minutes} min`, String(minutes / 60)));
        });
        for (let hours = 1; hours <= 10; hours += 0.5) {
            const option = new Option(formatHourValue(hours), String(hours));
            permissionHoursInput.add(option);
            massiveHoursInput.add(new Option(option.textContent, option.value));
        }
        renderHoursOptions();
        renderMassiveHoursOptions();
    }
    function renderHoursOptions() {
        permissionHoursOptions.replaceChildren();
        Array.from(permissionHoursInput.options).filter((option) => option.value !== '').forEach((option) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'dropdown-item';
            button.textContent = formatStoredPermissionHours(option.value);
            button.setAttribute('role', 'option');
            button.setAttribute('aria-selected', String(option.value === permissionHoursInput.value));
            button.disabled = option.disabled || permissionHoursInput.disabled;
            button.addEventListener('mousedown', (event) => event.preventDefault());
            button.addEventListener('click', () => {
                permissionHoursInput.value = option.value;
                permissionHoursLabel.textContent = button.textContent;
                renderHoursOptions();
                updateNoveltyTimes();
                closeHoursMenu();
            });
            permissionHoursOptions.append(button);
        });
    }
    function closeHoursMenu() {
        permissionHoursMenu.classList.remove('show');
        permissionHoursToggle.setAttribute('aria-expanded', 'false');
        permissionHoursMenu.removeAttribute('style');
        permissionHoursOptions.removeAttribute('style');
    }
    function toggleHoursMenu() {
        if (permissionHoursInput.disabled) return;
        if (permissionHoursMenu.classList.contains('show')) {
            closeHoursMenu();
            return;
        }
        const modalContent = form.getBoundingClientRect();
        const toggleRect = permissionHoursToggle.getBoundingClientRect();
        const gap = 8;
        const below = modalContent.bottom - toggleRect.bottom - gap;
        const above = toggleRect.top - modalContent.top - gap;
        const openBelow = below >= above;
        const availableHeight = Math.max(0, Math.min(240, openBelow ? below : above));
        permissionHoursMenu.style.left = `${toggleRect.left}px`;
        permissionHoursMenu.style.width = `${toggleRect.width}px`;
        permissionHoursMenu.style.maxHeight = `${availableHeight}px`;
        permissionHoursMenu.style.top = openBelow
            ? `${toggleRect.bottom + 4}px`
            : `${Math.max(modalContent.top + gap, toggleRect.top - availableHeight - 4)}px`;
        permissionHoursOptions.style.maxHeight = `${Math.max(0, availableHeight - permissionHoursManual.offsetHeight - 12)}px`;
        permissionHoursMenu.classList.add('show');
        permissionHoursToggle.setAttribute('aria-expanded', 'true');
    }
    function closeMassiveHoursMenu() {
        massiveHoursMenu.classList.remove('show');
        massiveHoursToggle.setAttribute('aria-expanded', 'false');
        massiveHoursMenu.removeAttribute('style');
        massiveHoursOptions.removeAttribute('style');
    }
    function toggleMassiveHoursMenu() {
        if (massiveHoursInput.disabled) return;
        if (massiveHoursMenu.classList.contains('show')) {
            closeMassiveHoursMenu();
            return;
        }
        const modalContent = massiveForm.getBoundingClientRect();
        const toggleRect = massiveHoursToggle.getBoundingClientRect();
        const gap = 8;
        const below = modalContent.bottom - toggleRect.bottom - gap;
        const above = toggleRect.top - modalContent.top - gap;
        const openBelow = below >= above;
        const availableHeight = Math.max(0, Math.min(240, openBelow ? below : above));
        massiveHoursMenu.style.left = `${toggleRect.left}px`;
        massiveHoursMenu.style.width = `${toggleRect.width}px`;
        massiveHoursMenu.style.maxHeight = `${availableHeight}px`;
        massiveHoursMenu.style.top = openBelow
            ? `${toggleRect.bottom + 4}px`
            : `${Math.max(modalContent.top + gap, toggleRect.top - availableHeight - 4)}px`;
        massiveHoursOptions.style.maxHeight = `${Math.max(0, availableHeight - massiveHoursManual.offsetHeight - 12)}px`;
        massiveHoursMenu.classList.add('show');
        massiveHoursToggle.setAttribute('aria-expanded', 'true');
    }
    function applyManualMassiveHours() {
        const hours = Number(massiveHoursManualInput.value);
        if (!Number.isFinite(hours) || hours <= 0 || hours > 24) {
            massiveHoursManualInput.setCustomValidity('Ingrese una cantidad de horas mayor que 0 y no superior a 24.');
            massiveHoursManualInput.reportValidity();
            return;
        }
        massiveHoursManualInput.setCustomValidity('');
        const storedValue = permissionHoursStorageValue(hours);
        let option = Array.from(massiveHoursInput.options).find((item) =>
            item.value !== '' && Math.abs(Number(item.value) - hours) < 0.000001
        );
        if (!option) {
            option = new Option(formatStoredPermissionHours(storedValue), storedValue);
            option.dataset.manual = 'true';
            massiveHoursInput.add(option);
        }
        massiveHoursInput.value = option.value;
        massiveHoursLabel.textContent = formatStoredPermissionHours(option.value);
        renderMassiveHoursOptions();
        updateMassiveTimes();
        closeMassiveHoursMenu();
    }
    function applyManualPermissionHours() {
        const hours = Number(permissionHoursManualInput.value);
        if (!Number.isFinite(hours) || hours <= 0 || hours > 24) {
            permissionHoursManualInput.setCustomValidity('Ingrese una cantidad de horas mayor que 0 y no superior a 24.');
            permissionHoursManualInput.reportValidity();
            return;
        }
        permissionHoursManualInput.setCustomValidity('');
        const storedValue = permissionHoursStorageValue(hours);
        let option = Array.from(permissionHoursInput.options).find((item) =>
            item.value !== '' && Math.abs(Number(item.value) - storedValue) < 0.000001
        );
        if (!option) {
            option = new Option(formatStoredPermissionHours(storedValue), storedValue);
            option.dataset.manual = 'true';
            permissionHoursInput.add(option);
        }
        permissionHoursInput.value = option.value;
        permissionHoursLabel.textContent = formatStoredPermissionHours(option.value);
        renderHoursOptions();
        updateNoveltyTimes();
        closeHoursMenu();
    }
    function updatePermissionHours() {
        const dates = selectedDates();
        const range = rangeInput.value;
        permissionHoursInput.disabled = range === 'SI' || range === 'COMPLETO';
        permissionHoursToggle.disabled = permissionHoursInput.disabled;
        Array.from(permissionHoursInput.options).forEach((option) => {
            option.disabled = false;
        });
        if (range === 'NO' && dates.length === 1) {
            const schedule = scheduleForDate(dates[0]);
            const maximumHours = schedule ? hoursForSchedule(schedule) : null;
            if (maximumHours !== null) {
                Array.from(permissionHoursInput.options).forEach((option) => {
                    if (option.value !== '') {
                        option.disabled = permissionHoursInHours(option.value) > maximumHours + 0.000001;
                    }
                });
                permissionHoursInput.title = `Máximo permitido para este día: ${maximumHours} horas`;
            } else {
                permissionHoursInput.removeAttribute('title');
            }
            permissionHoursLabel.textContent = permissionHoursInput.value
                ? formatStoredPermissionHours(permissionHoursInput.value)
                : '—';
            renderHoursOptions();
            updateNoveltyTimes();
            return;
        }
        permissionHoursInput.removeAttribute('title');
        if (range !== 'COMPLETO') {
            renderHoursOptions();
            permissionHoursLabel.textContent = permissionHoursInput.value
                ? formatStoredPermissionHours(permissionHoursInput.value)
                : '—';
            updateNoveltyTimes();
            return;
        }
        const schedule = dates.length === 1 ? scheduleForDate(dates[0]) : null;
        const hours = schedule ? hoursForSchedule(schedule) : null;
        setHoursSelection(hours);
        updateNoveltyTimes();
    }
    function filterEmployees(term) {
        const query = String(term || '').trim().toLocaleLowerCase('es');
        const selected = employeeSelect.value;
        const options = employeeRows.filter((employee) => {
            const name = valueFrom(employee, ['Nombres', 'nombres', 'Nombre', 'nombre', 'name']);
            const id = valueFrom(employee, ['Cedula', 'cedula', 'idEmpleado', 'IdEmpleado', 'id_empleado', 'idOperario', 'IdOperario']);
            const status = String(valueFrom(employee, ['Estado', 'estado', 'status']) || '').toLocaleLowerCase('es');
            return (!status || ['activo', '1', 'true', 'si', 'sí'].includes(status))
                && (!query || String(name).toLocaleLowerCase('es').includes(query) || String(id).includes(query));
        }).map((employee) => ({
            value: valueFrom(employee, ['Cedula', 'cedula', 'idEmpleado', 'IdEmpleado', 'id_empleado', 'idOperario', 'IdOperario']),
            label: String(valueFrom(employee, ['Nombres', 'nombres', 'Nombre', 'nombre', 'name']))
        })).filter((entry) => entry.value && entry.label);
        employeeOptions.replaceChildren();
        options.forEach((option) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'dropdown-item text-wrap';
            button.textContent = option.label;
            button.addEventListener('mousedown', (event) => event.preventDefault());
            button.addEventListener('click', () => {
                employeeSelect.value = String(option.value);
                employeeLabel.textContent = option.label;
                bootstrap.Dropdown.getOrCreateInstance(employeeToggle).hide();
            });
            employeeOptions.append(button);
        });
        if (!options.length) {
            const empty = document.createElement('span');
            empty.className = 'dropdown-item-text text-muted';
            empty.textContent = 'Sin resultados';
            employeeOptions.append(empty);
        }
        if (!selected) employeeLabel.textContent = 'Seleccione...';
    }
    let massivePresetsByType = new Map();
    let massiveSelectedEmployees = new Map();
    const massiveSupervisorPositions = new Set([
        'Jefe Producción',
        'Auxiliar Logístico',
        'Supervisor Planta'
    ].map(normalize));
    const massiveSupervisorNames = new Set([
        'LARA SAMBONI CRISTIAN CAMILO',
        'MERCADO JIMENEZ JOSE GREGORIO',
        'CALDERON JEISSON ANDRES'
    ].map(normalize));
    function isMassiveSupervisor(employee) {
        const rawCargo = valueFrom(employee, ['Cargo', 'cargo', 'puesto', 'NombreCargo', 'nombre_cargo']);
        const cargo = rawCargo && typeof rawCargo === 'object'
            ? valueFrom(rawCargo, ['NombreCargo', 'nombreCargo', 'nombre_cargo', 'Cargo', 'cargo', 'Nombre', 'nombre'])
            : rawCargo;
        const normalizedCargo = normalize(cargo);
        const hasSupervisorCargo = [...massiveSupervisorPositions].some((position) => normalizedCargo.includes(position));
        return hasSupervisorCargo || massiveSupervisorNames.has(normalize(employeeName(employee)));
    }
    function populateMassivePresets() {
        massivePresetsByType = new Map();
        massiveTypeSelect.replaceChildren(new Option('Seleccione un tipo de novedad masiva', ''));
        catalogRows.forEach((catalogItem) => {
            const type = String(valueFrom(catalogItem, ['Tipo', 'tipo']) || '').trim();
            const preset = config.massiveNoveltyPresets.find((candidate) =>
                candidate.typeAliases.some((alias) => normalize(alias) === normalize(type))
            );
            const massiveFlagKey = Object.keys(catalogItem).find((key) => normalize(key) === 'masivo');
            const hasMassiveFlag = massiveFlagKey !== undefined
                && catalogItem[massiveFlagKey] !== null
                && String(catalogItem[massiveFlagKey]).trim() !== '';
            const massiveFlag = hasMassiveFlag
                && ['si', 'true', '1', 'yes'].includes(
                    normalize(String(catalogItem[massiveFlagKey]).replace(/[íÍ]/g, 'i'))
                );
            if (hasMassiveFlag ? !massiveFlag : !preset) return;
            const typeId = String(valueFrom(catalogItem, ['IdNovedad', 'idNovedad', 'id_novedad']));
            if (!typeId) return;
            const resolvedPreset = preset || {
                label: type,
                defaultHours: 1,
                defaultNotes: ''
            };
            massivePresetsByType.set(typeId, { preset: resolvedPreset, catalogItem });
            massiveTypeSelect.add(new Option(type || resolvedPreset.label, typeId));
        });
    }
    function updateMassiveNoveltyFields() {
        const selected = massivePresetsByType.get(massiveTypeSelect.value);
        if (!selected) {
            massiveHoursInput.value = '';
            massiveHoursInput.disabled = true;
            massiveHoursToggle.disabled = true;
            massiveHoursLabel.textContent = '—';
            massiveNotesInput.value = '';
            massiveStartTimeInput.value = '';
            massiveEndTimeInput.value = '';
            massiveStartTimeInput.disabled = true;
            massiveEndTimeInput.disabled = true;
            renderMassiveHoursOptions();
            return;
        }
        const defaultHours = String(selected.preset.defaultHours);
        if (!Array.from(massiveHoursInput.options).some((option) => option.value === defaultHours)) {
            massiveHoursInput.add(new Option(formatStoredPermissionHours(defaultHours), defaultHours));
        }
        massiveHoursInput.value = defaultHours;
        massiveHoursLabel.textContent = formatStoredPermissionHours(defaultHours);
        renderMassiveHoursOptions();
        massiveNotesInput.value = selected.preset.defaultNotes;
        updateMassiveTimes();
    }
    function activeMassiveEmployeeEntries() {
        return employeeRows.filter((employee) => {
            const status = normalize(valueFrom(employee, ['Estado', 'estado', 'status', 'Activo', 'active']));
            const isActive = !status || ['activo', '1', 'true', 'si', 'yes'].includes(status);
            return isActive;
        }).map((employee) => ({
            id: String(employeeId(employee) || '').trim(),
            name: String(employeeName(employee) || '').trim(),
            isSupervisor: isMassiveSupervisor(employee)
        })).filter((employee) => employee.id && employee.name);
    }
    function renderMassiveEmployees() {
        const availableQuery = massiveFilterInput.value.trim().toLocaleLowerCase('es');
        const selectedQuery = massiveSelectedFilterInput.value.trim().toLocaleLowerCase('es');
        massiveAvailableSelect.replaceChildren();
        activeMassiveEmployeeEntries().forEach((employee) => {
            const { id, name } = employee;
            if (massiveSelectedEmployees.has(id)) return;
            if (availableQuery && !name.toLocaleLowerCase('es').includes(availableQuery) && !id.toLocaleLowerCase('es').includes(availableQuery)) return;
            const option = new Option(name, id);
            if (employee.isSupervisor) {
                option.title = 'Este cargo permanece excluido del registro masivo';
            }
            massiveAvailableSelect.add(option);
        });
        massiveSelectedSelect.replaceChildren();
        massiveSelectedEmployees.forEach((name, id) => {
            if (selectedQuery && !name.toLocaleLowerCase('es').includes(selectedQuery) && !id.toLocaleLowerCase('es').includes(selectedQuery)) return;
            massiveSelectedSelect.add(new Option(name, id));
        });
        massiveSelectionCount.textContent = `${massiveSelectedEmployees.size} seleccionados de ${activeMassiveEmployeeEntries().length} empleados activos`;
    }
    function moveMassiveEmployees(source, add) {
        Array.from(source.selectedOptions).forEach((option) => {
            if (add) {
                massiveSelectedEmployees.set(option.value, option.textContent);
            } else {
                massiveSelectedEmployees.delete(option.value);
            }
        });
        renderMassiveEmployees();
    }
    function openMassiveForm() {
        if (!referenceDataLoaded) {
            return showFormValidationAlert('Cargando datos', 'Espere un momento mientras terminamos de cargar los catálogos.');
        }
        populateMassivePresets();
        massiveForm.reset();
        massiveFilterInput.value = '';
        massiveSelectedFilterInput.value = '';
        const week = currentWeekDateRange();
        massiveDateInput.min = firstDayOfPreviousMonth();
        massiveDateInput.max = week.end;
        const today = new Date();
        massiveDateInput.value = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
        massiveSelectedEmployees = new Map();
        activeMassiveEmployeeEntries().filter((employee) => !employee.isSupervisor)
            .forEach(({ id, name }) => massiveSelectedEmployees.set(id, name));
        renderMassiveEmployees();
        massiveTypeSelect.value = massiveTypeSelect.options.length > 1 ? massiveTypeSelect.options[1].value : '';
        updateMassiveNoveltyFields();
        massiveStartTimeInput.value = '07:30';
        massiveHoursManualInput.value = '';
        updateMassiveTimes();
        if (!activeMassiveEmployeeEntries().length) {
            return showFormValidationAlert('Sin personal activo', 'No se encontraron empleados activos para seleccionar.');
        }
        if (!massiveTypeSelect.value) {
            return showFormValidationAlert(
                'No hay tipos masivos configurados',
                'Edite o cree una novedad en el catálogo y marque Masivo como Sí para habilitar su registro masivo.'
            );
        }
        massiveModal.show();
    }
    async function submitMassiveForm(event) {
        event.preventDefault();
        const presetEntry = massivePresetsByType.get(massiveTypeSelect.value);
        const date = toIsoDate(massiveDateInput.value);
        const week = currentWeekDateRange();
        const minimumDate = firstDayOfPreviousMonth();
        if (date && (date < minimumDate || date > week.end)) {
            return showFormValidationAlert(
                'Fecha fuera del rango permitido',
                `Seleccione una fecha entre ${formatDate(minimumDate)} y ${formatDate(week.end)}.`
            );
        }
        const activeEmployeeIds = new Set(activeMassiveEmployeeEntries().map((employee) => employee.id));
        const employeeIds = [...massiveSelectedEmployees.keys()].filter((id) => activeEmployeeIds.has(id));
        const hours = Number(massiveHoursInput.value);
        if (!presetEntry || !date || !employeeIds.length || !Number.isFinite(hours) || hours <= 0 || hours > 24) {
            return showFormValidationAlert('Información incompleta', 'Seleccione el tipo y la fecha, conserve al menos un operario y registre horas válidas (hasta 24).');
        }
        const range = String(valueFrom(presetEntry.catalogItem, ['rango', 'Rango']) || '').trim().toUpperCase();
        const usesWorkdayHours = range === 'SI' || range === 'COMPLETO';
        if (range === 'NO' && isHoliday(date)) {
            return showFormValidationAlert('Fecha festiva', `No se puede registrar una novedad el ${formatDate(date)} porque es festivo.`);
        }
        if (usesWorkdayHours && (isWeekend(date) || isHoliday(date))) {
            return showFormValidationAlert('No hay días laborales', 'La fecha seleccionada es fin de semana o festivo, por lo que no se puede registrar esta novedad con rango.');
        }
        const schedule = scheduleForDate(date);
        if (!schedule) return showMissingScheduleAlert(date);
        const workdayHours = hoursForSchedule(schedule);
        if (workdayHours === null) {
            return showFormValidationAlert('Horario no válido', `El horario laboral de ${formatDate(date)} no permite calcular las horas. Revise la entrada, salida y minutos de almuerzo.`);
        }
        if (range === 'NO' && hours > workdayHours) {
            return showFormValidationAlert('Excede las horas laborales', `Las horas de novedad no pueden superar ${workdayHours} horas para el día ${formatDate(date)}.`);
        }
        const hourlyStartTime = usesWorkdayHours ? '' : normalizedTime(massiveStartTimeInput.value);
        if (!usesWorkdayHours && !hourlyStartTime) {
            return showFormValidationAlert('Ingrese la hora de inicio', 'Seleccione la hora de inicio de la novedad masiva.');
        }
        const hourlyEndTime = usesWorkdayHours ? '' : endTimeForDuration(hourlyStartTime, hours);
        if (!usesWorkdayHours && !hourlyEndTime) {
            return showFormValidationAlert('Horario no válido', 'La hora de fin calculada no puede superar las 22:00.');
        }
        const supervisorId = localStorage.getItem('idEmpleado') || supervisorSession.id;
        if (!supervisorId || !/^\d+$/.test(String(supervisorId).trim())) {
            return showFormValidationAlert('No se identificó al supervisor', 'No fue posible obtener el ID del supervisor activo. Vuelva a cargar la página e intente nuevamente.');
        }
        const basePayload = {
            IdNovedad: massiveTypeSelect.value,
            idSupervisor: Number(supervisorId),
            Notas: massiveNotesInput.value.trim() || null,
            Fecha: date,
            Horas: usesWorkdayHours ? workdayHours : hours,
            HorasPorDia: workdayHours,
            HoraInicio: usesWorkdayHours ? scheduleTime(schedule, ['Entrada', 'entrada']) : hourlyStartTime,
            HoraFin: usesWorkdayHours ? scheduleTime(schedule, ['Salida', 'salida']) : hourlyEndTime
        };
        if (supervisorSession.name) basePayload.supervisor = supervisorSession.name;
        const originalButtonText = massiveSubmitButton.textContent;
        massiveSubmitButton.disabled = true;
        const confirmed = await AppAlert.confirm(
            `¿Desea registrar ${presetEntry.preset.label} para ${employeeIds.length} empleados activos el ${formatDate(date)}?`
        );
        if (!confirmed) {
            massiveSubmitButton.disabled = false;
            return;
        }
        let created = 0;
        let creationError = null;
        try {
            for (const idOperario of employeeIds) {
                massiveSubmitButton.textContent = `Registrando ${created + 1} de ${employeeIds.length}...`;
                await request(config.endpoint, 'POST', { ...basePayload, idOperario });
                created += 1;
            }
        } catch (error) {
            creationError = error;
        } finally {
            massiveSubmitButton.disabled = false;
            massiveSubmitButton.textContent = originalButtonText;
        }
        if (creationError) {
            if (!created) {
                AppAlert.error(creationError instanceof Error ? creationError.message : 'No fue posible guardar los registros masivos.');
                return;
            }
            massiveModal.hide();
            try {
                await loadTable();
            } catch (refreshError) {
                showError(`Se guardaron ${created} registros, pero no se pudo actualizar la tabla: ${refreshError instanceof Error ? refreshError.message : 'error del servidor'}`);
            }
            AppAlert.error(`Se registraron ${created} de ${employeeIds.length} operarios. Falló el siguiente registro: ${creationError instanceof Error ? creationError.message : 'error del servidor'}`);
            return;
        }
        massiveModal.hide();
        AppAlert.success(`Se registró ${presetEntry.preset.label} para ${created} operarios.`);
        try {
            await loadTable();
        } catch (refreshError) {
            showError(`Los registros se guardaron, pero no se pudo actualizar la tabla: ${refreshError instanceof Error ? refreshError.message : 'error del servidor'}`);
        }
    }
    function positionEmployeeMenu() {
        const toggleRect = employeeToggle.getBoundingClientRect();
        const gap = 8;
        const spaceBelow = window.innerHeight - toggleRect.bottom - gap;
        const spaceAbove = toggleRect.top - gap;
        const maxMenuHeight = Math.min(window.innerHeight * 0.48, 320);
        const openBelow = spaceBelow >= Math.min(180, maxMenuHeight) || spaceBelow >= spaceAbove;
        const availableHeight = Math.max(0, Math.min(
            maxMenuHeight,
            openBelow ? spaceBelow : spaceAbove
        ));
        const menuWidth = Math.min(toggleRect.width, window.innerWidth - toggleRect.left - gap);
        employeeMenu.style.left = `${Math.max(gap, toggleRect.left)}px`;
        employeeMenu.style.width = `${menuWidth}px`;
        employeeMenu.style.maxHeight = `${availableHeight}px`;
        employeeMenu.style.top = openBelow
            ? `${toggleRect.bottom + 4}px`
            : `${Math.max(gap, toggleRect.top - availableHeight - 4)}px`;
        employeeOptions.style.maxHeight = `${Math.max(0, availableHeight - employeeSearch.offsetHeight - 28)}px`;
    }
    function openForm(row) {
        if (!referenceDataLoaded) {
            return showFormValidationAlert('Cargando datos', 'Espere un momento mientras terminamos de cargar los catálogos.');
        }
        editingRow = row || null;
        form.reset();
        permissionHoursLabel.textContent = '—';
        closeHoursMenu();
        datePicker.setOptions({ maxNumberOfDates: row ? 1 : 0 });
        datePicker.setDate({ clear: true });
        setOptions(typeSelect, catalogRows.map((item) => ({
            value: valueFrom(item, ['IdNovedad', 'idNovedad', 'id_novedad']),
            label: String(valueFrom(item, ['Tipo', 'tipo']))
        })).filter((item) => item.value), 'Seleccione un tipo de novedad', row ? valueFrom(row, aliases.typeId) : '');
        typeLabel.textContent = typeSelect.selectedOptions[0]?.textContent || 'Seleccione un tipo de novedad';
        typeSearch.value = '';
        filterNoveltyTypes('');
        updateSelectedRange();
        employeeSearch.value = '';
        employeeSelect.value = row ? String(valueFrom(row, aliases.employeeId)) : '';
        const selectedEmployee = employeeRows.find((employee) =>
            String(valueFrom(employee, ['Cedula', 'cedula', 'idEmpleado', 'IdEmpleado', 'id_empleado', 'idOperario', 'IdOperario']))
            === employeeSelect.value
        );
        employeeLabel.textContent = selectedEmployee
            ? String(valueFrom(selectedEmployee, ['Nombres', 'nombres', 'Nombre', 'nombre', 'name']))
            : 'Seleccione...';
        filterEmployees('');
        const rowDate = row ? dateOnly(valueFrom(row, aliases.date)) : '';
        if (rowDate) {
            const [year, month, day] = rowDate.split('-').map(Number);
            datePicker.setDate(new Date(year, month - 1, day));
        } else if (!row) {
            const today = new Date();
            datePicker.setDate(new Date(today.getFullYear(), today.getMonth(), today.getDate()));
        }
        const savedHours = row ? Number(valueFrom(row, aliases.hours)) : NaN;
        startTimeInput.value = row ? ensureStartTimeOption(valueFrom(row, aliases.startTime)) : '';
        setHoursSelection(row && rangeInput.value !== 'SI' && rangeInput.value !== 'COMPLETO'
            ? savedHours
            : NaN);
        updatePermissionHours();
        updateNoveltyTimes();
        notesInput.value = row ? valueFrom(row, aliases.notes) : '';
        document.getElementById('novedades-registro-form-title').textContent = row ? 'Editar novedad' : 'Reportar novedad';
        formModal.show();
    }
    async function showDetails(row) {
        if (!row || typeof row !== 'object') {
            showError('No se pudo cargar la información de este registro.');
            return;
        }
        detailFields.replaceChildren();
        const employeeName = valueFrom(row, ['Operario', 'operario']);
        const noveltyType = valueFrom(row, ['Tipo', 'tipo']);
        const recordDate = valueFrom(row, ['Fecha', 'fecha']);
        detailSubtitle.textContent = [
            employeeName || 'Operario no especificado',
            recordDate ? formatDate(recordDate) : '',
            noveltyType || ''
        ].filter(Boolean).join(' · ');
        const fields = [
            { label: 'N.º de registro', aliases: ['idRegistroNovedad', 'IdRegistroNovedad', 'id_registro_novedad'] },
            { label: 'ID del tipo de novedad', aliases: ['IdNovedad', 'idNovedad', 'id_novedad'] },
            { label: 'Tipo', aliases: ['Tipo', 'tipo'] },
            { label: 'Descripción', aliases: ['Descripcion', 'Descripción', 'descripcion'] },
            { label: 'Rango', aliases: ['rango', 'Rango'] },
            { label: 'ID del operario', aliases: ['idOperario', 'IdOperario', 'id_operario'] },
            { label: 'Operario', aliases: ['Operario', 'operario'] },
            { label: 'Fecha', aliases: ['Fecha', 'fecha'] },
            { label: 'Tiempo Novedad', aliases: ['Horas', 'horas'] },
            { label: 'Horas laborales del día', aliases: ['HorasPorDia', 'horasPorDia', 'horas_por_dia'] },
            { label: 'Hora de inicio', aliases: ['HoraInicio', 'horaInicio', 'hora_inicio'] },
            { label: 'Hora de fin', aliases: ['HoraFin', 'horaFin', 'hora_fin'] },
            { label: 'Notas', aliases: ['Notas', 'notas'] },
            {
                label: 'Supervisor que creó la novedad',
                aliases: [
                    ...aliases.supervisorId, 'supervisor', 'idUsuario', 'IdUsuario', 'id_usuario',
                    'UsuarioRegistro', 'usuario_registro', 'CreadoPor', 'creado_por',
                    'createdBy', 'created_by', 'nombreUsuario', 'NombreUsuario',
                    'NombreSupervisor', 'supervisorNombre', 'nombre_supervisor',
                    'NombreCreador', 'nombreCreador'
                ]
            },
            { label: 'Fecha de creación', aliases: ['fecha_registro', 'fechaRegistro'] },
            { label: 'Última actualización', aliases: ['ultima_actualizacion', 'ultimaActualizacion', 'updated_at'] }
        ];
        const displayedKeys = new Set();
        const resolvedFields = [];
        for (const field of fields) {
            const key = Object.keys(row).find((candidate) =>
                field.aliases.some((alias) => normalize(alias) === normalize(candidate))
            );
            if (field.label === 'Supervisor que creó la novedad') {
                if (key !== undefined) displayedKeys.add(normalize(key));
                ['Supervisor', 'nombreUsuario', 'NombreUsuario', 'NombreSupervisor', 'supervisorNombre', 'nombre_supervisor'].forEach((alias) => {
                    displayedKeys.add(normalize(alias));
                });
            } else if (key === undefined && !['Hora de inicio', 'Hora de fin'].includes(field.label)) return null;
            else if (key !== undefined) displayedKeys.add(normalize(key));
            const raw = field.label === 'Horas laborales del día'
                ? workdayHoursForRow(row)
                : field.label === 'Supervisor que creó la novedad'
                    ? await supervisorNameFor(row)
                    : row[key];
            resolvedFields.push({ label: field.label, key: key || field.label, raw });
        }
        Object.keys(row).forEach((key) => {
            if (!displayedKeys.has(normalize(key))) {
                resolvedFields.push({ label: key, key, raw: row[key] });
            }
        });
        const sections = [
            { title: 'Información de la novedad', labels: ['N.º de registro', 'ID del tipo de novedad', 'Tipo', 'Descripción', 'Rango'] },
            { title: 'Operario y fechas', labels: ['ID del operario', 'Operario', 'Fecha'] },
            { title: 'Horas y notas', labels: ['Tiempo Novedad', 'Horas laborales del día', 'Hora de inicio', 'Hora de fin', 'Notas'] },
            { title: 'Seguimiento', labels: ['Supervisor que creó la novedad', 'Fecha de creación', 'Última actualización'] }
        ];
        sections.forEach((group) => {
            const groupFields = resolvedFields.filter((field) => group.labels.includes(field.label));
            if (!groupFields.length) return;
            const section = document.createElement('section');
            section.className = 'col-12';
            const card = document.createElement('div');
            card.className = 'card mb-0';
            const cardHeader = document.createElement('div');
            cardHeader.className = 'card-header';
            cardHeader.textContent = group.title;
            const body = document.createElement('div');
            body.className = 'card-body py-3 row g-3';
            groupFields.forEach((field) => {
                const item = document.createElement('div');
                item.className = ['Notas', 'Descripción'].includes(field.label)
                    ? 'detail-item col-12' : 'detail-item col-6 col-md-4';
                const label = document.createElement('div');
                label.className = 'detail-label';
                label.textContent = field.label;
                const value = document.createElement('div');
                value.className = 'detail-value';
                if (field.label === 'Fecha de creación' || field.label === 'Última actualización') {
                    value.textContent = field.raw ? formatDateTime(field.raw) : '—';
                } else if (field.label === 'Fecha') {
                    value.textContent = field.raw ? formatDate(field.raw) : '—';
                } else if (field.label === 'Hora de inicio' || field.label === 'Hora de fin') {
                    value.textContent = normalizedTime(field.raw) || '—';
                } else {
                    value.textContent = field.raw === null || field.raw === undefined || field.raw === ''
                        ? '—'
                        : String(field.raw);
                }
                if (field.raw === null || field.raw === undefined || field.raw === '') {
                    value.classList.add('is-empty');
                }
                if (field.label === 'Rango' && field.raw !== null && field.raw !== undefined && field.raw !== '') {
                    value.replaceChildren();
                    const badge = document.createElement('span');
                    badge.className = ['SI', 'SÍ', 'YES', 'TRUE', '1'].includes(String(field.raw).trim().toUpperCase())
                        ? 'badge rounded-pill text-bg-success'
                        : 'badge rounded-pill text-bg-secondary';
                    badge.textContent = String(field.raw);
                    value.append(badge);
                }
                item.append(label, value);
                body.append(item);
            });
            card.append(cardHeader, body);
            section.append(card);
            detailFields.append(section);
        });
        const otherFields = resolvedFields.filter((field) => !sections.some((group) => group.labels.includes(field.label)));
        if (otherFields.length) {
            const section = document.createElement('section');
            section.className = 'col-12';
            const card = document.createElement('div');
            card.className = 'card mb-0';
            const cardHeader = document.createElement('div');
            cardHeader.className = 'card-header';
            cardHeader.textContent = 'Otros datos de la API';
            const body = document.createElement('div');
            body.className = 'card-body py-3 row g-3';
            otherFields.forEach((field) => {
                const item = document.createElement('div');
                item.className = 'detail-item col-6 col-md-4';
                const label = document.createElement('div');
                label.className = 'detail-label';
                label.textContent = field.label;
                const value = document.createElement('div');
                value.className = 'detail-value';
                value.textContent = field.raw === null || field.raw === undefined || field.raw === '' ? '—' : String(field.raw);
                if (field.raw === null || field.raw === undefined || field.raw === '') value.classList.add('is-empty');
                item.append(label, value);
                body.append(item);
            });
            card.append(cardHeader, body);
            section.append(card);
            detailFields.append(section);
        }
        detailModal.show();
    }
    table.on('click', '.js-registro-view', function () {
        const row = loadedRows[Number(this.dataset.row)];
        if (row) showDetails(row).catch((error) => showError(
            error instanceof Error ? error.message : 'No fue posible resolver el nombre del supervisor.'
        ));
        else showError('No se encontró la información del registro seleccionado.');
    });
    table.on('click', '.js-registro-edit', function () {
        openForm(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.js-registro-delete', async function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const key = Object.keys(row || {}).find((candidate) => normalize(candidate) === 'idregistronovedad');
        if (!row || !key) return showError('No se encontró el identificador del registro.');
        if (!await AppAlert.confirm('¿Desea eliminar este registro? Esta acción no se puede deshacer.')) return;
        try {
            await request(config.endpoint, 'DELETE', { [key]: row[key] });
            AppAlert.success('Registro eliminado correctamente.');
            await loadTable();
        } catch (error) { showError(error instanceof Error ? error.message : 'No fue posible eliminar el registro.'); }
    });
    typeSearch.addEventListener('input', () => filterNoveltyTypes(typeSearch.value));
    massiveTypeSelect.addEventListener('change', updateMassiveNoveltyFields);
    massiveDateInput.addEventListener('change', updateMassiveTimes);
    massiveHoursInput.addEventListener('input', updateMassiveTimes);
    massiveHoursInput.addEventListener('change', updateMassiveTimes);
    massiveStartTimeInput.addEventListener('change', updateMassiveTimes);
    massiveHoursToggle.addEventListener('click', toggleMassiveHoursMenu);
    massiveHoursManualApply.addEventListener('click', applyManualMassiveHours);
    massiveHoursManualInput.addEventListener('input', () => massiveHoursManualInput.setCustomValidity(''));
    massiveHoursManualInput.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') return;
        event.preventDefault();
        applyManualMassiveHours();
    });
    document.addEventListener('click', (event) => {
        if (!massiveHoursMenu.classList.contains('show')) return;
        if (massiveHoursMenu.contains(event.target) || massiveHoursToggle.contains(event.target)) return;
        closeMassiveHoursMenu();
    });
    document.getElementById('novedades-registro-massive-modal')
        .addEventListener('hidden.bs.modal', closeMassiveHoursMenu);
    massiveFilterInput.addEventListener('input', renderMassiveEmployees);
    massiveSelectedFilterInput.addEventListener('input', renderMassiveEmployees);
    document.getElementById('novedad-massive-add').addEventListener('click', () =>
        moveMassiveEmployees(massiveAvailableSelect, true)
    );
    document.getElementById('novedad-massive-remove').addEventListener('click', () =>
        moveMassiveEmployees(massiveSelectedSelect, false)
    );
    document.getElementById('novedad-massive-add-all').addEventListener('click', () => {
        activeMassiveEmployeeEntries().forEach(({ id, name }) => massiveSelectedEmployees.set(id, name));
        renderMassiveEmployees();
    });
    document.getElementById('novedad-massive-remove-all').addEventListener('click', () => {
        massiveSelectedEmployees.clear();
        renderMassiveEmployees();
    });
    massiveForm.addEventListener('submit', submitMassiveForm);
    typeToggle.addEventListener('shown.bs.dropdown', () => {
        typeSearch.value = '';
        filterNoveltyTypes('');
        typeSearch.focus();
    });
    employeeToggle.addEventListener('shown.bs.dropdown', () => {
        filterEmployees(employeeSearch.value);
        requestAnimationFrame(positionEmployeeMenu);
    });
    employeeToggle.addEventListener('hidden.bs.dropdown', () => {
        employeeMenu.removeAttribute('style');
        employeeOptions.removeAttribute('style');
    });
    window.addEventListener('resize', () => {
        if (employeeToggle.getAttribute('aria-expanded') === 'true') positionEmployeeMenu();
    });
    employeeSearch.addEventListener('input', () => {
        filterEmployees(employeeSearch.value);
        if (employeeToggle.getAttribute('aria-expanded') === 'true') {
            requestAnimationFrame(positionEmployeeMenu);
        }
    });
    populateStartTimeOptions();
    populateHoursOptions();
    permissionHoursToggle.addEventListener('click', toggleHoursMenu);
    permissionHoursManualApply.addEventListener('click', applyManualPermissionHours);
    permissionHoursManualInput.addEventListener('input', () => permissionHoursManualInput.setCustomValidity(''));
    permissionHoursManualInput.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') return;
        event.preventDefault();
        applyManualPermissionHours();
    });
    document.addEventListener('click', (event) => {
        if (!permissionHoursMenu.classList.contains('show')) return;
        if (permissionHoursMenu.contains(event.target) || permissionHoursToggle.contains(event.target)) return;
        closeHoursMenu();
    });
    document.getElementById('novedades-registro-form-modal').addEventListener('hidden.bs.modal', closeHoursMenu);
    dateInput.addEventListener('change', updatePermissionHours);
    dateInput.addEventListener('changeDate', updatePermissionHours);
    typeSelect.addEventListener('change', () => {
        datePicker.setDate({ clear: true });
        permissionHoursInput.value = '';
        startTimeInput.value = '';
        updateSelectedRange();
    });
    startTimeInput.addEventListener('input', updateNoveltyTimes);
    startTimeInput.addEventListener('change', updateNoveltyTimes);
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        errorBox.classList.add('d-none');
        const dates = selectedDates();
        if (!dates.length) return showFormValidationAlert('Seleccione una fecha', 'Seleccione al menos una fecha en el calendario antes de guardar.');
        const usesWorkdayHours = rangeInput.value === 'SI' || rangeInput.value === 'COMPLETO';
        if (rangeInput.value === 'NO' && dates.some(isHoliday)) {
            return showFormValidationAlert('Fecha festiva', `No se puede registrar una novedad el ${formatDate(dates.find(isHoliday))} porque es festivo.`);
        }
        const datesToProcess = usesWorkdayHours
            ? dates.filter((date) => !isWeekend(date) && !isHoliday(date))
            : dates;
        const skippedWeekendCount = usesWorkdayHours
            ? dates.filter((date) => isWeekend(date) && !isHoliday(date)).length
            : 0;
        const skippedHolidayCount = usesWorkdayHours ? dates.filter(isHoliday).length : 0;
        if (!datesToProcess.length) {
            return showFormValidationAlert('No hay días laborales', 'El rango seleccionado no contiene días laborales: se omiten sábados, domingos y festivos.');
        }
        if (!usesWorkdayHours && permissionHoursInput.value === '') {
            return showFormValidationAlert('Ingrese las horas', 'Ingrese las horas de permiso o ausencia.');
        }
        if (!usesWorkdayHours && !normalizedTime(startTimeInput.value)) {
            return showFormValidationAlert('Ingrese la hora de inicio', 'Seleccione la hora de inicio de la novedad.');
        }
        const startMinutes = startTimeInput.value
            ? startTimeInput.value.split(':').map(Number).reduce((hours, part) => hours * 60 + part, 0)
            : 0;
        if (!usesWorkdayHours && (startMinutes < 7 * 60 || startMinutes > 17 * 60)) {
            return showFormValidationAlert('Hora fuera del horario permitido', 'Seleccione una hora de inicio entre las 07:00 y las 17:00.');
        }
        const hourlyEndTime = usesWorkdayHours
            ? ''
            : endTimeForDuration(startTimeInput.value, permissionHoursInput.value);
        if (!usesWorkdayHours && !hourlyEndTime) {
            return showFormValidationAlert('Horario no válido', 'La hora de fin calculada no puede superar las 22:00.');
        }
        const data = {
            IdNovedad: typeSelect.value,
            idOperario: employeeSelect.value,
            idSupervisor: editingRow
                ? valueFrom(editingRow, aliases.supervisorId) || supervisorSession.id
                : localStorage.getItem('idEmpleado') || supervisorSession.id,
            Notas: notesInput.value.trim() || null
        };
        const storedSupervisorName = localStorage.getItem('nombreUsuario') || '';
        const existingSupervisorName = valueFrom(editingRow, [
            'supervisor', 'nombreUsuario', 'NombreUsuario', 'NombreSupervisor',
            'supervisorNombre', 'nombre_supervisor'
        ]);
        const supervisorName = editingRow
            ? existingSupervisorName || (
                normalizeIdentifier(valueFrom(editingRow, aliases.supervisorId)) === normalizeIdentifier(supervisorSession.id)
                    ? storedSupervisorName || supervisorSession.name
                    : ''
            )
            : storedSupervisorName || supervisorSession.name;
        if (supervisorName) data.supervisor = String(supervisorName).trim();
        if (!data.IdNovedad || !data.idOperario) {
            return showFormValidationAlert('Información incompleta', 'Complete todos los campos obligatorios.');
        }
        if (!data.idSupervisor || !/^\d+$/.test(String(data.idSupervisor).trim())) {
            return showFormValidationAlert('No se identificó al supervisor', 'No fue posible obtener el ID del supervisor activo. Vuelva a cargar la página e intente nuevamente.');
        }
        data.idSupervisor = Number(data.idSupervisor);
        const hoursByDateValues = new Map();
        for (const date of datesToProcess) {
            const schedule = scheduleForDate(date);
            if (schedule === null) {
                return showMissingScheduleAlert(date);
            }
            const hours = hoursForSchedule(schedule);
            if (hours === null) {
                return showFormValidationAlert('Horario no válido', `El horario laboral de ${formatDate(date)} no permite calcular las horas. Revise la entrada, salida y minutos de almuerzo.`);
            }
            if (rangeInput.value === 'NO' && permissionHoursInHours(permissionHoursInput.value) > hours) {
                return showFormValidationAlert('Excede las horas laborales', `Las horas de permiso no pueden superar ${hours} horas para el día ${formatDate(date)}.`);
            }
            hoursByDateValues.set(date, hours);
        }
        const payloadForDate = (date) => {
            const workdayHours = hoursByDateValues.get(date);
            return {
                ...data,
                Fecha: date,
                Horas: usesWorkdayHours ? workdayHours : permissionHoursInput.value,
                HorasPorDia: workdayHours,
                HoraInicio: usesWorkdayHours
                    ? scheduleTime(scheduleForDate(date), ['Entrada', 'entrada'])
                    : normalizedTime(startTimeInput.value),
                HoraFin: usesWorkdayHours
                    ? scheduleTime(scheduleForDate(date), ['Salida', 'salida'])
                    : hourlyEndTime
            };
        };
        let recordIdKey = '';
        let recordId;
        if (editingRow) {
            if (dates.length !== 1) return showFormValidationAlert('Seleccione una fecha', 'Seleccione una sola fecha para editar este registro.');
            recordIdKey = Object.keys(editingRow).find((candidate) => normalize(candidate) === 'idregistronovedad') || '';
            if (!recordIdKey) return showFormValidationAlert('No se encontró el registro', 'No se encontró el identificador del registro.');
            recordId = editingRow[recordIdKey];
        }
        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        try {
            if (editingRow) {
                await request(config.endpoint, 'PUT', { ...payloadForDate(dates[0]), [recordIdKey]: recordId });
            } else {
                let created = 0;
                try {
                    for (const date of datesToProcess) {
                        await request(config.endpoint, 'POST', payloadForDate(date));
                        created += 1;
                    }
                } catch (error) {
                    if (created > 0) {
                        formModal.hide();
                        await loadTable();
                        const skippedMessage = skippedDatesMessage(skippedWeekendCount, skippedHolidayCount);
                        AppAlert.error(`Se guardaron ${created} de ${datesToProcess.length} días laborales. Falló el guardado desde ${formatDate(datesToProcess[created])}: ${error instanceof Error ? error.message : 'error del servidor'}.${skippedMessage}`);
                        return;
                    }
                    throw error;
                }
            }
            formModal.hide();
            await loadTable();
            const skippedMessage = skippedDatesMessage(skippedWeekendCount, skippedHolidayCount);
            AppAlert.success(editingRow
                ? 'Registro actualizado correctamente.'
                : `Se crearon ${datesToProcess.length} registros, uno por cada día laboral seleccionado.${skippedMessage}`);
        } catch (error) { showError(error instanceof Error ? error.message : 'No fue posible guardar el registro.'); }
        finally { button.disabled = false; }
    });
    async function initialize() {
        let tableError = null;
        try {
            await loadTable();
        } catch (error) {
            tableError = error;
            renderTable([]);
        }

        let referenceDataError = null;
        try {
            const catalog = await request(config.catalogEndpoint);
            const employees = await request(config.employeesEndpoint);
            const schedules = await request(config.schedulesEndpoint);
            const holidays = await request(config.holidaysEndpoint);
            const auth = await request(config.authEndpoint);
            catalogRows = rowsFrom(catalog, ['catalogo_novedades', 'catalogoNovedades', 'novedades', 'data', 'rows']);
            populateMassivePresets();
            employeeRows = rowsFrom(employees, ['empleados', 'empleado', 'personal', 'personales', 'data', 'rows']);
            scheduleRows = rowsFrom(schedules, ['horarios', 'horarios_laborales', 'data', 'rows']);
            const activeUser = auth.usuario || auth;
            const activeSupervisorId = localStorage.getItem('idEmpleado')
                || valueFrom(activeUser, ['idEmpleado', 'IdEmpleado', 'id_empleado', 'Cedula', 'cedula'])
                || '';
            const rawActiveLogin = valueFrom(activeUser, ['Usuario', 'usuario', 'username', 'userName', 'login']);
            const activeLogin = isEmail(rawActiveLogin) ? '' : rawActiveLogin;
            const activeSupervisor = employeeRows.find((employee) =>
                (activeSupervisorId && String(employeeId(employee)).trim() === String(activeSupervisorId).trim())
                || (activeLogin && String(employeeLogin(employee)).trim().toLowerCase() === String(activeLogin).trim().toLowerCase())
            );
            const resolvedSupervisorId = (activeSupervisor && employeeId(activeSupervisor)) || activeSupervisorId;
            if (!resolvedSupervisorId || isEmail(resolvedSupervisorId) || !/^\d+$/.test(String(resolvedSupervisorId).trim())) {
                throw new Error('No fue posible identificar el ID del supervisor activo en la lista de empleados.');
            }
            supervisorSession = {
                id: String(resolvedSupervisorId),
                name: String(localStorage.getItem('nombreUsuario')
                    || (activeSupervisor && employeeName(activeSupervisor))
                    || (isEmail(valueFrom(activeUser, ['nombreUsuario', 'nombre', 'Nombre', 'Nombres', 'nombreCompleto', 'nombre_completo']))
                        ? ''
                        : valueFrom(activeUser, ['nombreUsuario', 'nombre', 'Nombre', 'Nombres', 'nombreCompleto', 'nombre_completo']))
                    || localStorage.getItem('nombreUsuario')
                    || '')
            };
            const holidayRows = rowsFrom(holidays, ['festivos', 'data', 'rows']);
            holidayDates = new Set(holidayRows
                .map((holiday) => toIsoDate(valueFrom(holiday, ['Fecha', 'fecha'])))
                .filter(Boolean));
            referenceDataLoaded = true;
            if (tableApi) tableApi.rows().invalidate().draw(false);
        } catch (error) {
            referenceDataError = error;
        }
        if (tableError && referenceDataError) {
            throw new Error(`${tableError.message} ${referenceDataError.message}`);
        }
        if (tableError) throw tableError;
        if (referenceDataError) throw referenceDataError;
    }
    renderTable([], true);
    initialize().catch((error) => showError(error instanceof Error ? error.message : 'No fue posible cargar los datos.'));
})();
</script>
