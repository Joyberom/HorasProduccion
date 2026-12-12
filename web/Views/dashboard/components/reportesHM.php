
<style>
    #reporte-horas-mes-form {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 1.25rem;
        margin-bottom: 1rem;
        width: 100%;
    }

    #reporte-horas-mes-form > div {
        flex: 0 0 260px;
        max-width: 260px;
    }

    #reporte-horas-mes-form label.form-label {
        display: block;
        margin-bottom: .4rem;
        font-size: .95rem;
        font-weight: 400;
        color: #4b5563;
    }

    #reporte-horas-mes-form .form-control {
        height: 42px;
        border: 1px solid #c9ced6;
        border-radius: .45rem;
        background: #fff;
        color: #1f2937;
    }

    #reporte-horas-mes-form .rhm-filter-actions {
        flex-wrap: wrap;
        margin-left: 0;
        align-self: flex-end;
        padding-top: 1.75rem;
    }

    #reporte-horas-mes-form .rhm-filter-actions .btn {
        min-width: 116px;
        min-height: 42px;
        font-weight: 600;
        border: none;
        border-radius: .45rem;
        color: #fff;
        box-shadow: none;
    }

    #reporte-horas-mes-form .btn-primary {
        background: #0d85d4;
        border-color: #0d85d4;
    }

    #reporte-horas-mes-form .btn-warning {
        background: #f4a000;
        border-color: #f4a000;
        color: #fff;
    }

    #reporte-horas-mes-table_wrapper .dt-buttons {
        margin-bottom: .5rem;
    }

    #reporte-horas-mes-table_wrapper .dt-button {
        border: none;
        border-radius: .35rem !important;
        padding: .45rem .85rem;
        font-weight: 600;
        color: #fff;
    }

    #reporte-horas-mes-table_wrapper .dt-button.buttons-excel {
        background: #2e9f4a !important;
        border-color: #2e9f4a !important;
        box-shadow: none;
    }

    #reporte-horas-mes-table_wrapper .dataTables_length select,
    #reporte-horas-mes-table_wrapper .dataTables_filter input {
        min-height: 38px;
        border: 1px solid #d1d5db;
        border-radius: .45rem;
        background: #fff;
        color: #1f2937;
    }

    #reporte-horas-mes-table {
        width: 100% !important;
        min-width: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    #reporte-horas-mes-table_wrapper {
        padding-top: .5rem;
    }

    #reporte-horas-mes-table_wrapper .rhm-table-toolbar,
    #reporte-horas-mes-table_wrapper .rhm-table-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
    }

    #reporte-horas-mes-table_wrapper .dataTables_filter {
        margin-left: auto;
    }

    #reporte-horas-mes-table_wrapper .dataTables_filter input {
        max-width: 100%;
        margin-left: .5rem;
        border: 1px solid #d8dee8;
        border-radius: .5rem;
        padding: .45rem .75rem;
    }

    #reporte-horas-mes-table thead th {
        padding: .9rem .75rem;
        color: #475569;
        background: #f4f7fb;
        border-bottom: 1px solid #e2e8f0;
        font-size: .78rem;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    #reporte-horas-mes-table tbody td {
        padding: .8rem .75rem;
        vertical-align: middle;
        border-bottom-color: #edf0f5;
    }

    #reporte-horas-mes-table tbody tr:hover {
        background: #f8fbff;
    }

    #reporte-horas-mes-table .rhm-hours-value {
        display: inline-flex;
        min-width: 3.25rem;
        justify-content: center;
        padding: .3rem .55rem;
        color: #075985;
        background: #e0f2fe;
        border-radius: 999px;
        font-weight: 700;
    }

    #reporte-horas-mes-table .rhm-date-cell,
    #reporte-horas-mes-table .rhm-project-code-cell,
    #reporte-horas-mes-table .rhm-code-cell {
        white-space: nowrap;
    }

    #reporte-horas-mes-table .rhm-project-code-cell {
        min-width: 135px;
        text-align: center;
    }

    #reporte-horas-mes-table .rhm-code-cell {
        min-width: 90px;
        text-align: center;
    }

    #reporte-horas-mes-table .rhm-task-cell,
    #reporte-horas-mes-table .rhm-notes-cell {
        max-width: 240px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #reporte-horas-mes-table .rhm-uppercase-cell {
        text-transform: uppercase;
    }

    #reporte-horas-mes-table .rhm-row-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .35rem;
        white-space: normal;
    }

    #reporte-horas-mes-table td.rhm-actions-cell {
        width: 220px;
        min-width: 0;
        white-space: normal;
    }

    #reporte-horas-mes-edit-modal .rhm-catalog-toggle {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #reporte-horas-mes-edit-modal .rhm-catalog-menu {
        max-height: 18rem;
        overflow-y: auto;
    }

    #reporte-horas-mes-edit-modal .rhm-catalog-options {
        max-height: 13rem;
        overflow-y: auto;
    }

    #reporte-horas-mes-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }

    #reporte-horas-mes-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }

    #reporte-horas-mes-table_wrapper .dt-buttons .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .35rem .65rem;
        border-radius: .375rem !important;
    }

    #reporte-horas-mes-detail-fields .rhm-detail-value {
        min-height: 36px;
        height: auto;
        padding: .4rem .6rem;
        background: #f8f9fa;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    #reporte-horas-mes-detail-modal .modal-dialog {
        width: calc(100% - 2rem);
        max-width: 1024px;
    }

    #reporte-horas-mes-detail-fields {
        padding: 1.25rem 1.1rem;
    }

    #reporte-horas-mes-detail-fields .form-label {
        font-size: .8rem;
    }

    #reporte-horas-mes-detail-fields .rhm-detail-multiline {
        min-height: 6rem;
        vertical-align: top;
    }

    @media (max-width: 767.98px) {
        #reporte-horas-mes-table_wrapper,
        #reporte-horas-mes-table_wrapper .table-responsive,
        #reporte-horas-mes-table {
            box-sizing: border-box;
            min-width: 0;
            max-width: 100%;
        }

        #reporte-horas-mes-table_wrapper,
        #reporte-horas-mes-table_wrapper .table-responsive {
            overflow-x: clip;
        }

        #reporte-horas-mes-form .rhm-filter-actions {
            width: 100%;
        }

        #reporte-horas-mes-form .rhm-filter-actions .btn {
            flex: 1 1 0;
        }

        #reporte-horas-mes-table_wrapper .rhm-table-toolbar,
        #reporte-horas-mes-table_wrapper .rhm-table-footer {
            align-items: stretch;
        }

        #reporte-horas-mes-table_wrapper .dt-buttons,
        #reporte-horas-mes-table_wrapper .dataTables_filter,
        #reporte-horas-mes-table_wrapper .dataTables_length,
        #reporte-horas-mes-table_wrapper .dataTables_info,
        #reporte-horas-mes-table_wrapper .dataTables_paginate {
            width: 100%;
            min-width: 0;
            margin-left: 0;
            text-align: left;
        }

        #reporte-horas-mes-table_wrapper .dt-buttons {
            display: flex;
            flex-wrap: wrap;
        }

        #reporte-horas-mes-table_wrapper .dataTables_filter label {
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        #reporte-horas-mes-table_wrapper .dataTables_filter input {
            flex: 1 1 auto;
            min-width: 0;
            margin-left: 0;
        }

        #reporte-horas-mes-table_wrapper .dataTables_paginate .pagination {
            flex-wrap: wrap;
        }

        #reporte-horas-mes-table_wrapper .dt-buttons .dt-button {
            min-width: 0;
        }

        #reporte-horas-mes-table_wrapper .table-responsive {
            overflow-x: clip;
        }

        #reporte-horas-mes-table {
            display: block;
            width: 100% !important;
            min-width: 0;
            max-width: 100%;
            table-layout: fixed;
        }

        #reporte-horas-mes-table thead {
            display: none;
        }

        #reporte-horas-mes-table tbody {
            display: grid;
            gap: .85rem;
        }

        #reporte-horas-mes-table tbody tr {
            display: block;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: .65rem;
            background: #fff;
            box-shadow: 0 .15rem .45rem rgba(15, 23, 42, .06);
        }

        #reporte-horas-mes-table tbody td {
            display: grid;
            grid-template-columns: minmax(0, 36%) minmax(0, 1fr);
            gap: .5rem;
            align-items: start;
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100%;
            padding: .6rem .7rem;
            border-bottom: 1px solid #edf0f5;
            text-align: left;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        #reporte-horas-mes-table tbody td > * {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        #reporte-horas-mes-table tbody td::before {
            color: #64748b;
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        #reporte-horas-mes-table tbody td.dataTables_empty {
            display: block;
            text-align: center;
        }

        #reporte-horas-mes-table tbody td.dataTables_empty::before {
            content: none;
        }

        #reporte-horas-mes-table tbody td:nth-child(1)::before { content: 'Fecha'; }
        #reporte-horas-mes-table tbody td:nth-child(2)::before { content: 'Orden'; }
        #reporte-horas-mes-table tbody td:nth-child(3)::before { content: 'Operario'; }
        #reporte-horas-mes-table tbody td:nth-child(4)::before { content: 'Código proyecto'; }
        #reporte-horas-mes-table tbody td:nth-child(5)::before { content: 'Proyecto'; }
        #reporte-horas-mes-table tbody td:nth-child(6)::before { content: 'Código labor'; }
        #reporte-horas-mes-table tbody td:nth-child(7)::before { content: 'Labor'; }
        #reporte-horas-mes-table tbody td:nth-child(8)::before { content: 'Tarea'; }
        #reporte-horas-mes-table tbody td:nth-child(9)::before { content: 'Horas'; }
        #reporte-horas-mes-table tbody td:nth-child(10)::before { content: 'Notas'; }
        #reporte-horas-mes-table tbody td:nth-child(11)::before { content: 'Acciones'; }

        #reporte-horas-mes-table .rhm-task-cell,
        #reporte-horas-mes-table .rhm-notes-cell {
            max-width: none;
            overflow: visible;
            text-overflow: clip;
            white-space: normal;
        }

        #reporte-horas-mes-table .rhm-date-cell,
        #reporte-horas-mes-table .rhm-project-code-cell,
        #reporte-horas-mes-table .rhm-code-cell,
        #reporte-horas-mes-table .rhm-row-actions,
        #reporte-horas-mes-table td.rhm-actions-cell {
            min-width: 0;
            white-space: normal;
            text-align: left;
        }

        #reporte-horas-mes-table .rhm-row-actions {
            flex-wrap: wrap;
        }

        #reporte-horas-mes-table td.rhm-actions-cell {
            width: 100% !important;
            min-width: 0;
        }

        #reporte-horas-mes-detail-modal .modal-dialog {
            width: calc(100% - 1rem);
            margin: .5rem auto;
        }

        #reporte-horas-mes-detail-fields {
            padding: 1rem;
        }
    }

    .swal2-actions .report-swal-cancel {
        background-color: #e53935 !important;
        border-color: #e53935 !important;
    }

    .swal2-actions .report-swal-cancel:hover,
    .swal2-actions .report-swal-cancel:focus {
        background-color: #d32f2f !important;
        border-color: #d32f2f !important;
    }

    .swal2-actions .report-swal-confirm {
        background-color: #43a047 !important;
        border-color: #43a047 !important;
    }

    .swal2-actions .report-swal-confirm:hover,
    .swal2-actions .report-swal-confirm:focus {
        background-color: #388e3c !important;
        border-color: #388e3c !important;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Reportes Horas Hombre</h1>
</section>

<div id="reporte-horas-mes-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card">
    <div class="card-body">
        <form id="reporte-horas-mes-form" class="row g-3 align-items-end mb-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label" for="reporte-horas-mes-start">Fecha inicial</label>
                <input id="reporte-horas-mes-start" class="form-control" type="date">
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label" for="reporte-horas-mes-end">Fecha final</label>
                <input id="reporte-horas-mes-end" class="form-control" type="date">
            </div>
            <div class="col-12 col-lg-auto d-flex gap-2 rhm-filter-actions">
                <button class="btn btn-primary" type="submit">Buscar</button>
                <button id="reporte-horas-mes-clear" class="btn btn-warning" type="button">Limpiar</button>
            </div>
        </form>
        <div class="table-responsive">
            <table id="reporte-horas-mes-table" class="table table-striped table-hover w-100">
                <thead><tr></tr></thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="reporte-horas-mes-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle de horas hombre...</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="reporte-horas-mes-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="reporte-horas-mes-edit-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="reporte-horas-mes-edit-form" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Editar registro de horas hombre</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="rhm-edit-fecha">Fecha</label>
                    <input id="rhm-edit-fecha" class="form-control" name="Fecha" type="date" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="rhm-edit-supervisor-name">Supervisor</label>
                    <input id="rhm-edit-supervisor-name" class="form-control" type="text" readonly>
                    <input id="rhm-edit-supervisor-id" name="idSupervisor" type="hidden">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="rhm-edit-operario-toggle">Operario</label>
                    <div class="dropdown">
                        <button id="rhm-edit-operario-toggle" class="btn btn-outline-secondary dropdown-toggle w-100 text-start rhm-catalog-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <span id="rhm-edit-operario-label">Seleccione...</span>
                        </button>
                        <div class="dropdown-menu w-100 p-2 rhm-catalog-menu">
                            <input id="rhm-edit-operario-search" class="form-control form-control-sm mb-2" type="search" placeholder="Buscar operario..." autocomplete="off">
                            <div id="rhm-edit-operario-options" class="rhm-catalog-options"></div>
                        </div>
                    </div>
                    <input id="rhm-edit-operario" name="idOperario" type="hidden">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="rhm-edit-proyecto-toggle">Proyecto</label>
                    <div class="dropdown">
                        <button id="rhm-edit-proyecto-toggle" class="btn btn-outline-secondary dropdown-toggle w-100 text-start rhm-catalog-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <span id="rhm-edit-proyecto-label">Seleccione...</span>
                        </button>
                        <div class="dropdown-menu w-100 p-2 rhm-catalog-menu">
                            <input id="rhm-edit-proyecto-search" class="form-control form-control-sm mb-2" type="search" placeholder="Buscar proyecto..." autocomplete="off">
                            <div id="rhm-edit-proyecto-options" class="rhm-catalog-options"></div>
                        </div>
                    </div>
                    <input id="rhm-edit-proyecto" name="idProyecto" type="hidden">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="rhm-edit-labor-toggle">Labor</label>
                    <div class="dropdown">
                        <button id="rhm-edit-labor-toggle" class="btn btn-outline-secondary dropdown-toggle w-100 text-start rhm-catalog-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <span id="rhm-edit-labor-label">Seleccione...</span>
                        </button>
                        <div class="dropdown-menu w-100 p-2 rhm-catalog-menu">
                            <input id="rhm-edit-labor-search" class="form-control form-control-sm mb-2" type="search" placeholder="Buscar labor..." autocomplete="off">
                            <div id="rhm-edit-labor-options" class="rhm-catalog-options"></div>
                        </div>
                    </div>
                    <input id="rhm-edit-labor" name="idLabor" type="hidden">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="rhm-edit-horas">Horas</label>
                    <input id="rhm-edit-horas" class="form-control" name="Horas" type="number" min="0.01" max="12" step="0.01" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="rhm-edit-tarea">Tarea</label>
                    <textarea id="rhm-edit-tarea" class="form-control" name="tarea" rows="3" required></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label" for="rhm-edit-notas">Notas</label>
                    <textarea id="rhm-edit-notas" class="form-control" name="Notas" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary" type="submit">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const endpoint = '/Produccion/api/horas-hombre';
    const form = document.getElementById('reporte-horas-mes-form');
    const startInput = document.getElementById('reporte-horas-mes-start');
    const endInput = document.getElementById('reporte-horas-mes-end');
    const errorBox = document.getElementById('reporte-horas-mes-error');
    const table = $('#reporte-horas-mes-table');
    const detailFields = $('#reporte-horas-mes-detail-fields');
    const detailModal = bootstrap.Modal.getOrCreateInstance(
        document.getElementById('reporte-horas-mes-detail-modal')
    );
    const editForm = document.getElementById('reporte-horas-mes-edit-form');
    const catalogPickers = Object.fromEntries(['operario', 'proyecto', 'labor'].map((name) => [
        name,
        {
            input: document.getElementById(`rhm-edit-${name}`),
            toggle: document.getElementById(`rhm-edit-${name}-toggle`),
            label: document.getElementById(`rhm-edit-${name}-label`),
            search: document.getElementById(`rhm-edit-${name}-search`),
            options: document.getElementById(`rhm-edit-${name}-options`)
        }
    ]));
    const editModal = bootstrap.Modal.getOrCreateInstance(
        document.getElementById('reporte-horas-mes-edit-modal')
    );
    const formatDate = (value) => String(value || '').split(/[T ]/, 1)[0];
    const fieldAliases = {
        Fecha: ['fecha'],
        Orden: ['NumeroOrden', 'OrdenFabricacion', 'orden_fabricacion', 'Orden'],
        idOperario: ['operario', 'idoperario'],
        idProyecto: ['proyecto', 'idproyecto'],
        idLabor: ['labor', 'codigolabor', 'idlabor'],
        tarea: ['tarea'],
        Horas: ['horas'],
        Notas: ['notas']
    };
    const detailDisplayFields = [
        { label: 'Fecha', aliases: ['Fecha', 'fecha'], format: formatDate },
        { label: 'Supervisor', aliases: ['Supervisor', 'supervisor'] },
        { label: 'Operario', aliases: ['Operario', 'idOperario', 'operario'] },
        { label: 'Proyecto', aliases: ['Proyecto', 'proyecto'] },
        { label: 'Orden Fabricación', aliases: ['NumeroOrden', 'OrdenFabricacion', 'orden_fabricacion', 'Orden'] },
        { label: 'Labor', aliases: ['Labor', 'labor'] },
        { label: 'Código de labor', aliases: ['Codigo_Labor', 'CodigoLabor', 'codigo_labor', 'idLabor'] },
        { label: 'Horas', aliases: ['Horas', 'horas'] },
        { label: 'Fecha de registro', aliases: ['FechaRegistro', 'fecha_registro'] },
        { label: 'Última actualización', aliases: ['UltimaActualizacion', 'ultima_actualizacion'] },
        { label: 'Tarea', aliases: ['Tarea', 'tarea'], multiline: true },
        { label: 'Notas', aliases: ['Notas', 'notas'], multiline: true }
    ];
    let tableApi;
    let appliedStartDate = '';
    let appliedEndDate = '';
    let canManageRecords = false;
    let editingRow = null;
    let catalogsPromise;
    let editCatalogOptions = { operarios: [], proyectos: [], labores: [] };

    const normalizeKey = (key) => key.toLowerCase().replace(/[^a-z0-9]/g, '');
    const valueFrom = (row, aliases) => {
        for (const alias of aliases) {
            const normalizedAlias = normalizeKey(alias);
            const key = Object.keys(row || {}).find((candidate) => normalizeKey(candidate) === normalizedAlias);
            if (key) return row[key];
        }
        return '';
    };
    const rowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        for (const key of ['horas_hombre', 'data', 'rows', 'resultado', 'results']) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        return [];
    };
    const messageFrom = (payload) =>
        payload && (payload.message || payload.error) || 'No fue posible consultar el reporte.';
    const showError = (message) => {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    };
    const escapeHtml = (value) => $('<span>').text(value == null ? '' : String(value)).html();
    const formatFilterDate = (value) => {
        if (!value) return 'Sin límite';
        const [year, month, day] = value.split('-');
        return `${day}/${month}/${year}`;
    };
    const request = async (method, body) => {
        const response = await fetch(endpoint, {
            method,
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                ...(body ? { 'Content-Type': 'application/json' } : {})
            },
            body: body ? JSON.stringify(body) : undefined
        });
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false) throw new Error(messageFrom(payload));
        return payload;
    };
    const catalogRowsFrom = (payload, keys) => {
        if (Array.isArray(payload)) return payload;
        for (const key of keys) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        return [];
    };
    const catalogRequest = async (url) => {
        const response = await fetch(url, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        });
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false) throw new Error(messageFrom(payload));
        return payload;
    };
    const currentRole = async () => {
        const response = await catalogRequest('/Produccion/api/auth/me');
        const user = response.usuario || response;
        return String(valueFrom(user, ['rol', 'Rol', 'role', 'rolUsuario']) || document.body.dataset.userRole || '').trim();
    };

    function loadCatalogs() {
        if (!catalogsPromise) {
            catalogsPromise = Promise.all([
                catalogRequest('/Produccion/api/parametros/empleados'),
                catalogRequest('/Produccion/api/parametros/proyectos'),
                catalogRequest('/Produccion/api/labores')
            ]).then(([employeesPayload, projectsPayload, laborsPayload]) => ({
                operarios: catalogRowsFrom(employeesPayload, ['empleados', 'empleado', 'personal', 'personales', 'data', 'rows'])
                    .map((row) => ({
                        value: String(valueFrom(row, ['Cedula', 'cedula', 'idEmpleado', 'IdEmpleado', 'id_empleado']) || '').trim(),
                        label: String(valueFrom(row, ['Nombres', 'nombres', 'Nombre', 'nombre']) || '').trim()
                    }))
                    .filter((option) => option.value),
                proyectos: catalogRowsFrom(projectsPayload, ['proyectos', 'proyecto', 'data', 'rows'])
                    .map((row) => {
                        const value = valueFrom(row, ['Codigo', 'codigo', 'Código', 'CodigoProyecto']);
                        const description = valueFrom(row, ['Descripcion', 'descripcion', 'Descripción', 'description']);
                        return {
                            value: String(value || ''),
                            label: String(valueFrom(row, ['CodigoDescripcion', 'codigoDescripcion', 'codigo_descripcion']) ||
                                [value, description].filter(Boolean).join(' - '))
                        };
                    })
                    .filter((option) => option.value),
                labores: catalogRowsFrom(laborsPayload, ['labores', 'labor', 'data', 'rows'])
                    .map((row) => {
                        const value = valueFrom(row, ['CodigoLabor', 'codigoLabor', 'codigo_labor']);
                        const description = valueFrom(row, ['Descripcion', 'descripcion', 'Descripción', 'description']);
                        return {
                            value: String(value || ''),
                            label: `${value || ''}${description ? ` - ${description}` : ''}`
                        };
                    })
                    .filter((option) => option.value)
            }));
            catalogsPromise.then((catalogs) => {
                editCatalogOptions = catalogs;
            });
        }
        return catalogsPromise;
    }

    function renderCatalogPicker(picker, options, term = '') {
        picker.options.replaceChildren();
        const normalizedTerm = String(term).trim().toLocaleLowerCase('es');
        const matches = options.filter((option) =>
            !normalizedTerm
            || option.label.toLocaleLowerCase('es').includes(normalizedTerm)
            || option.value.toLocaleLowerCase('es').includes(normalizedTerm)
        );
        matches.forEach((option) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'dropdown-item text-wrap';
            button.textContent = option.label || option.value;
            button.addEventListener('click', () => {
                picker.input.value = option.value;
                picker.label.textContent = option.label || option.value;
                bootstrap.Dropdown.getOrCreateInstance(picker.toggle).hide();
            });
            picker.options.append(button);
        });
        if (!matches.length) {
            const empty = document.createElement('span');
            empty.className = 'dropdown-item-text text-muted';
            empty.textContent = 'Sin resultados';
            picker.options.append(empty);
        }
    }

    [
        ['operario', 'operarios'],
        ['proyecto', 'proyectos'],
        ['labor', 'labores']
    ].forEach(([name, optionsKey]) => {
        const picker = catalogPickers[name];
        picker.search.addEventListener('input', () =>
            renderCatalogPicker(picker, editCatalogOptions[optionsKey], picker.search.value)
        );
        picker.toggle.addEventListener('shown.bs.dropdown', () => picker.search.focus());
    });

    function setCatalogPicker(name, options, value, fallbackLabel) {
        const picker = catalogPickers[name];
        const selectedValue = String(value || '');
        picker.input.value = selectedValue;
        picker.label.textContent = options.find((option) => String(option.value) === selectedValue)?.label
            || fallbackLabel
            || selectedValue
            || 'Seleccione...';
        picker.search.value = '';
        renderCatalogPicker(picker, options);
    }

    function catalogValue(row, idAliases, displayAliases, options) {
        const id = String(valueFrom(row, idAliases) || '');
        if (id && options.some((option) => String(option.value) === id)) return id;
        const display = String(valueFrom(row, displayAliases) || '');
        const matchingOption = options.find((option) => String(option.value) === display) || options.find((option) =>
            String(option.label).trim().toLowerCase() === display.trim().toLowerCase()
        );
        return matchingOption ? String(matchingOption.value) : id;
    }

    async function openEditor(row) {
        if (!canManageRecords) return;
        const recordId = valueFrom(row, ['idHorasHombre', 'IdHorasHombre', 'id_horas_hombre']);
        if (!recordId) {
            showError('No se encontró el identificador del registro para editarlo.');
            return;
        }
        try {
            const catalogs = await loadCatalogs();
            editingRow = row;
            editForm.elements.Fecha.value = formatDate(valueFrom(row, ['Fecha', 'fecha']));
            editForm.elements.idSupervisor.value = valueFrom(row, ['idSupervisor', 'IdSupervisor', 'id_supervisor']);
            document.getElementById('rhm-edit-supervisor-name').value =
                valueFrom(row, ['Supervisor', 'supervisor']) || editForm.elements.idSupervisor.value;
            const operario = catalogValue(row, ['idOperario', 'IdOperario', 'id_operario'], ['Operario', 'operario'], catalogs.operarios);
            const proyecto = catalogValue(row, ['idProyecto', 'IdProyecto', 'id_proyecto'], ['Proyecto', 'proyecto'], catalogs.proyectos);
            const labor = catalogValue(row, ['idLabor', 'IdLabor', 'id_labor', 'Codigo_Labor', 'CodigoLabor', 'codigo_labor'], ['Labor', 'labor'], catalogs.labores);
            setCatalogPicker('operario', catalogs.operarios, operario, valueFrom(row, ['Operario', 'operario']));
            setCatalogPicker('proyecto', catalogs.proyectos, proyecto, valueFrom(row, ['Proyecto', 'proyecto']));
            setCatalogPicker('labor', catalogs.labores, labor, valueFrom(row, ['Labor', 'labor']));
            editForm.elements.Horas.value = valueFrom(row, ['Horas', 'horas']);
            editForm.elements.tarea.value = valueFrom(row, ['tarea', 'Tarea']);
            editForm.elements.Notas.value = valueFrom(row, ['Notas', 'notas']);
            editModal.show();
        } catch (error) {
            showError(error.message || 'No fue posible cargar los datos para editar el registro.');
        }
    }

    function confirmExcelDownload(context, event, dataTable, button, config) {
        const confirmation = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-success report-swal-confirm',
                cancelButton: 'btn btn-danger me-2 report-swal-cancel'
            },
            buttonsStyling: false
        });
        confirmation.fire({
            title: '¿Generar informe?',
            html: `Se descargará desde <strong>${formatFilterDate(appliedStartDate)}</strong> hasta <strong>${formatFilterDate(appliedEndDate)}</strong>.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, descargar',
            cancelButtonText: 'No, cancelar',
            reverseButtons: true,
            target: document.body
        }).then((result) => {
            if (result.isConfirmed) {
                config.messageTop = `Periodo consultado: ${formatFilterDate(appliedStartDate)} - ${formatFilterDate(appliedEndDate)}`;
                config.filename = `REPORTES HORAS HOMBRE desde ${formatFilterDate(appliedStartDate).replace(/\//g, '-')}` +
                    ` al ${formatFilterDate(appliedEndDate).replace(/\//g, '-')}`;
                $.fn.dataTable.ext.buttons.excelHtml5.action.call(context, event, dataTable, button, config);
            }
        });
    }

    function showDetails(row) {
        detailFields.empty();
        detailDisplayFields.forEach(({ label, aliases, multiline, format }) => {
            const key = aliases.map(normalizeKey).reduce((match, alias) =>
                match || Object.keys(row || {}).find((candidate) => normalizeKey(candidate) === alias), '');
            if (!key) return;

            const value = row[key];
            const displayValue = value === null || value === undefined || value === ''
                ? '—'
                : format ? format(value) : String(value);
            $('<div>').addClass('col-12 col-md-6')
                .append($('<label class="form-label fw-semibold mb-1">').text(label))
                .append($('<div class="form-control rhm-detail-value">')
                    .toggleClass('rhm-detail-multiline', Boolean(multiline))
                    .text(displayValue))
                .appendTo(detailFields);
        });
        detailModal.show();
    }

    function renderTable(rows) {
        if (tableApi) tableApi.destroy();
        const columns = [
            { key: 'Fecha', label: 'Fecha', className: 'rhm-date-cell' },
            { key: 'Orden', label: 'Orden', className: 'rhm-date-cell' },
            { key: 'idOperario', label: 'Operario', className: 'rhm-uppercase-cell' },
            { key: 'idProyecto', label: 'Código Proyecto', aliases: ['idProyecto'], className: 'rhm-uppercase-cell rhm-project-code-cell', width: '145px' },
            { key: 'Proyecto', label: 'Proyecto', aliases: ['Proyecto'], className: 'rhm-uppercase-cell' },
            { key: 'Codigo_Labor', label: 'Código', aliases: ['idLabor', 'Codigo_Labor'], className: 'rhm-uppercase-cell rhm-code-cell', width: '95px' },
            { key: 'Labor', label: 'Labor', aliases: ['Labor'], className: 'rhm-uppercase-cell' },
            { key: 'tarea', label: 'Tarea', className: 'rhm-uppercase-cell rhm-task-cell' },
            { key: 'Horas', label: 'Horas', className: '' },
            { key: 'Notas', label: 'Notas', className: 'rhm-notes-cell', width: '240px' }
        ];
        table.find('thead tr').html(
            columns.map(({ label }) => $('<th>').text(label).prop('outerHTML')).join('') + '<th>Acciones</th>'
        );
        tableApi = table.DataTable({
            data: rows,
            columns: columns.map(({ key, aliases, className, width }) => ({
                data: null,
                defaultContent: '',
                className,
                width,
                render: (_, type, row) => {
                    let value = valueFrom(row, aliases || fieldAliases[key] || [key]);
                    if (key === 'Codigo_Labor' && value && !/^\d+$/.test(String(value).trim())) {
                        value = String(value).split(/\s+-\s+/, 1)[0].trim();
                    }
                    if (key === 'Fecha') return type === 'display' ? escapeHtml(formatDate(value)) : value;
                    if (key === 'Orden' && type === 'display') {
                        return value === '' || value === null ? '—' : escapeHtml(value);
                    }
                    if (key === 'Horas' && type === 'display') {
                        return '<span class="rhm-hours-value">' + escapeHtml(value || '0') + '</span>';
                    }
                    if (['tarea', 'Notas'].includes(key) && type === 'display') {
                        const text = String(value || '');
                        const display = key === 'tarea' ? text.toUpperCase() : text || '—';
                        return '<span title="' + escapeHtml(text) + '">' + escapeHtml(display) + '</span>';
                    }
                    return key === 'tarea' ? String(value || '').toUpperCase() : value;
                }
            })).concat({
                data: null,
                orderable: false,
                searchable: false,
                className: 'rhm-actions-cell',
                width: canManageRecords ? '220px' : '80px',
                render: (_, __, ___, meta) =>
                    '<div class="rhm-row-actions"><button type="button" class="btn btn-sm btn-outline-info rhm-view" data-row="' +
                    meta.row + '">Ver</button>' +
                    (canManageRecords
                        ? '<button type="button" class="btn btn-sm btn-outline-primary rhm-edit" data-row="' +
                            meta.row + '">Editar</button>' +
                            '<button type="button" class="btn btn-sm btn-outline-danger rhm-delete" data-row="' +
                            meta.row + '">Eliminar</button>'
                        : '') +
                    '</div>'
            }),
            dom: 'Blfrtip',
            responsive: false,
            scrollX: false,
            processing: true,
            order: [[0, 'desc']],
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                processing: 'Cargando datos...',
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'No hay registros para mostrar',
                zeroRecords: 'No se encontraron resultados',
                emptyTable: 'Use el filtro para consultar las horas hombre'
            },
            buttons: [
                {
                    extend: 'excel',
                    text: 'Excel',
                    className: 'btn-success',
                    title: 'REPORTES HORAS HOMBRE ',
                    action: function(event, dataTable, button, config) {
                        confirmExcelDownload(this, event, dataTable, button, config);
                    },
                    exportOptions: { columns: ':not(:last-child)' }
                }
            ]
        });
    }

    function search(startDate = startInput.value, endDate = endInput.value) {
        errorBox.classList.add('d-none');
        if (startDate && endDate && startDate > endDate) {
            showError('La fecha final no puede ser anterior a la fecha inicial.');
            return Promise.resolve(false);
        }

        const searchButton = form.querySelector('[type="submit"]');
        searchButton.disabled = true;
        const params = new URLSearchParams();
        if (startDate) params.set('fecha_inicio', startDate);
        if (endDate) params.set('fecha_fin', endDate);
        const query = params.toString();
        const requestUrl = query ? `${endpoint}?${query}` : endpoint;

        return fetch(requestUrl, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        }).then(async (response) => {
            const payload = await response.json();
            if (!response.ok || payload.success === false) throw new Error(messageFrom(payload));
            const rows = rowsFrom(payload).filter((row) => {
                const date = formatDate(valueFrom(row, fieldAliases.Fecha));
                return date
                    && (!startDate || date >= startDate)
                    && (!endDate || date <= endDate);
            });
            renderTable(rows);
            appliedStartDate = startDate;
            appliedEndDate = endDate;
            return true;
        }).catch((error) => {
            renderTable([]);
            appliedStartDate = '';
            appliedEndDate = '';
            showError(error.message || 'No fue posible consultar el reporte.');
            return false;
        }).finally(() => {
            searchButton.disabled = false;
        });
    }

    function updateEndDateMinimum() {
        endInput.min = startInput.value;
        if (startInput.value && endInput.value && endInput.value < startInput.value) {
            endInput.value = '';
            showError('La fecha final no puede ser anterior a la fecha inicial. Seleccione una fecha válida.');
        }
    }

    function localDateString(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function setCurrentMonthRange() {
        const now = new Date();
        startInput.value = localDateString(new Date(now.getFullYear(), now.getMonth(), 1));
        endInput.value = localDateString(new Date(now.getFullYear(), now.getMonth() + 1, 0));
        updateEndDateMinimum();
    }

    startInput.addEventListener('input', updateEndDateMinimum);
    startInput.addEventListener('change', updateEndDateMinimum);
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        search(startInput.value, endInput.value);
    });
    document.getElementById('reporte-horas-mes-clear').addEventListener('click', () => {
        errorBox.classList.add('d-none');
        setCurrentMonthRange();
        search(startInput.value, endInput.value);
    });
    table.on('click', '.rhm-view', function() {
        const row = tableApi.row(Number(this.dataset.row)).data();
        if (row) showDetails(row);
    });
    table.on('click', '.rhm-edit', function() {
        const row = tableApi.row(Number(this.dataset.row)).data();
        if (row) openEditor(row);
    });
    table.on('click', '.rhm-delete', function() {
        if (!canManageRecords) return;
        const row = tableApi.row(Number(this.dataset.row)).data();
        const recordId = valueFrom(row, ['idHorasHombre', 'IdHorasHombre', 'id_horas_hombre']);
        if (!row || !recordId) {
            showError('No se encontró el identificador del registro para eliminarlo.');
            return;
        }
        AppAlert.confirm('¿Desea eliminar este registro? Esta acción no se puede deshacer.').then((confirmed) => {
            if (!confirmed) return;
            request('DELETE', { idHorasHombre: recordId }).then(() => {
                AppAlert.success('Registro eliminado.');
                return search(appliedStartDate, appliedEndDate);
            }).catch((error) => showError(error.message || 'No fue posible eliminar el registro.'));
        });
    });
    editForm.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!canManageRecords || !editingRow) return;
        const requiredCatalogs = [
            ['operario', 'Seleccione un operario.'],
            ['proyecto', 'Seleccione un proyecto.'],
            ['labor', 'Seleccione una labor.']
        ];
        const missingCatalog = requiredCatalogs.find(([name]) => !catalogPickers[name].input.value);
        if (missingCatalog) {
            showError(missingCatalog[1]);
            catalogPickers[missingCatalog[0]].toggle.focus();
            return;
        }
        const hours = Number(editForm.elements.Horas.value);
        if (!Number.isFinite(hours) || hours <= 0 || hours > 12) {
            showError('Ingrese una cantidad de horas mayor que 0 y no superior a 12.');
            return;
        }
        const recordId = valueFrom(editingRow, ['idHorasHombre', 'IdHorasHombre', 'id_horas_hombre']);
        const data = Object.fromEntries(new FormData(editForm).entries());
        data.idHorasHombre = recordId;
        request('PUT', data).then(() => {
            // Actualizar solamente la fila editada, sin volver a consultar todo el reporte.
            const selectedOperario = editCatalogOptions.operarios.find(
                (option) => String(option.value) === String(data.idOperario)
            );
            const selectedProyecto = editCatalogOptions.proyectos.find(
                (option) => String(option.value) === String(data.idProyecto)
            );
            const selectedLabor = editCatalogOptions.labores.find(
                (option) => String(option.value) === String(data.idLabor)
            );

            const updatedRow = {
                ...editingRow,
                Fecha: data.Fecha,
                idOperario: data.idOperario,
                Operario: selectedOperario ? selectedOperario.label : catalogPickers.operario.label.textContent,
                idProyecto: data.idProyecto,
                Proyecto: selectedProyecto ? selectedProyecto.label : catalogPickers.proyecto.label.textContent,
                idLabor: data.idLabor,
                Codigo_Labor: data.idLabor,
                Labor: selectedLabor ? selectedLabor.label : catalogPickers.labor.label.textContent,
                Horas: data.Horas,
                tarea: data.tarea,
                Notas: data.Notas
            };

            const recordIdString = String(recordId);
            let matchingIndex = -1;

            tableApi.rows().every(function () {
                const rowData = this.data();
                const rowId = valueFrom(rowData, [
                    'idHorasHombre',
                    'IdHorasHombre',
                    'id_horas_hombre'
                ]);

                if (String(rowId) === recordIdString) {
                    matchingIndex = this.index();
                }
            });

            if (matchingIndex !== -1) {
                const updatedDate = formatDate(data.Fecha);
                const outsideDateRange =
                    (appliedStartDate && updatedDate < appliedStartDate) ||
                    (appliedEndDate && updatedDate > appliedEndDate);

                if (outsideDateRange) {
                    tableApi.row(matchingIndex).remove();
                } else {
                    tableApi.row(matchingIndex).data(updatedRow);
                }

                tableApi.draw(false);
            }

            editingRow = null;
            editModal.hide();
            AppAlert.success('Registro actualizado.');
        }).catch((error) => showError(error.message || 'No fue posible actualizar el registro.'));
    });

    currentRole().then((role) => {
        canManageRecords = ['administrador', 'desarrollo'].includes(String(role).trim().toLowerCase());
    }).catch((error) => {
        showError(error.message || 'No fue posible verificar los permisos del usuario.');
    }).finally(() => {
        setCurrentMonthRange();
        renderTable([]);
        search(startInput.value, endInput.value);
    });
})();
</script>
