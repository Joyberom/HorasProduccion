

<style>
    #maquinaria-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #maquinaria-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #maquinaria-table_wrapper .dt-buttons .dt-button + .dt-button,
    #maquinaria-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #maquinaria-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }
    #maquinaria-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Máquinas</h1>
</section>

<div id="maquinaria-error" class="alert alert-danger d-none" role="alert"></div>

<!-- <section class="card mb-3">
    <div class="card-body">
        <form id="maquinaria-date-filter" class="row g-2 align-items-end">
            <div class="col-sm-5 col-md-3"><label class="form-label mb-1">Fecha inicial</label><input name="fecha_F1" class="form-control" type="date"></div>
            <div class="col-sm-5 col-md-3"><label class="form-label mb-1">Fecha final</label><input name="fecha_F2" class="form-control" type="date"></div>
            <div class="col-sm-2 col-md-auto"><button type="submit" class="btn btn-primary">Filtrar</button></div>
            <div class="col-sm-2 col-md-auto"><button type="button" id="maquinaria-date-filter-clear" class="btn btn-secondary">Limpiar</button></div>
        </form>
    </div>
</section> -->

<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="maquinaria-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Maquinaria</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="maquinaria-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle de la máquina</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="maquinaria-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="maquinaria-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="maquinaria-form" class="modal-content">
            <div class="modal-header">
                <h2 id="maquinaria-form-title" class="modal-title h5">Nueva máquina</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="maquinaria-form-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    // CRUD de maquinaria; la API conserva idMaquinaria aunque la interfaz
    // presenta la columna visible como Código.
    const endpoint = '/Produccion/api/maquinaria';
    const table = $('#maquinaria-table');
    const errorBox = $('#maquinaria-error');
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('maquinaria-detail-modal'));
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('maquinaria-form-modal'));
    const detailRoles = ['Desarrollo'];
    const currentRole = String(document.body.dataset.userRole || localStorage.getItem('rol') || '').trim();
    const canViewDetails = detailRoles.includes(currentRole);
    const formFields = [
        ['idMaquinaria', 'Código', 'number'],
        ['Maquinaria', 'Maquinaria', 'text'],
        ['Descripcion', 'Descripción', 'text']
    ];
    let tableApi;
    let editingRow = null;
    let activeFilters = {};

    const message = (payload) => payload && (payload.message || payload.error) || 'La operación no pudo completarse.';
    const value = (row, keys) => {
        const key = keys.find((candidate) => row && row[candidate] !== undefined && row[candidate] !== null);
        return key ? row[key] : '';
    };
    const fieldValue = (row, key) => {
        const aliases = {
            idMaquinaria: ['idMaquinaria', 'IdMaquinaria', 'IdMquinaria'],
            Maquinaria: ['Maquinaria', 'maquinaria', 'nombre'],
            Descripcion: ['Descripcion', 'descripcion', 'Descripción'],
            fecha_registro: ['fecha_registro', 'fechaRegistro', 'FechaRegistro'],
            ultima_actualizacion: ['ultima_actualizacion', 'ultimaActualizacion', 'updated_at', 'updatedAt']
        };
        return value(row, aliases[key] || [key]);
    };
    const rowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        return ['maquinaria', 'maquinarias', 'data', 'rows'].reduce(
            (rows, key) => rows.length ? rows : (Array.isArray(payload && payload[key]) ? payload[key] : []),
            []
        );
    };
    const inputValue = (rawValue, type) => {
        if (!rawValue) return '';
        if (type !== 'datetime-local') return rawValue;
        return String(rawValue).replace(' ', 'T').slice(0, 16);
    };
    const apiValue = (rawValue, type) => {
        if (type !== 'datetime-local' || !rawValue) return rawValue;
        return String(rawValue).replace('T', ' ') + (String(rawValue).length === 16 ? ':00' : '');
    };
    const displayValue = (rawValue) => rawValue === null || rawValue === undefined || rawValue === '' ? '—' : String(rawValue);
    const request = (method, body, query = {}) => {
        const options = {
            method,
            credentials: 'include',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json'
            }
        };
        if (body) options.body = JSON.stringify(body);
        const queryString = method === 'GET'
            ? new URLSearchParams(Object.entries(query).filter(([, value]) => value !== '')).toString()
            : '';
        return fetch(queryString ? `${endpoint}?${queryString}` : endpoint, options).then(async (response) => {
            const payload = await response.json().catch(() => ({}));
            if (!response.ok || payload.success === false) throw new Error(message(payload));
            return payload;
        });
    };
    const showError = (error) => {
        AppAlert.error(error.message);
    };

    function showDetails(row) {
        const details = [
            ['Código', fieldValue(row, 'idMaquinaria')],
            ['Maquinaria', fieldValue(row, 'Maquinaria')],
            ['Fecha de registro', fieldValue(row, 'fecha_registro')],
            ['Última actualización', fieldValue(row, 'ultima_actualizacion')]
        ];
        $('#maquinaria-detail-fields').html(details.map(([label, detail]) =>
            $('<div class="col-md-6">').append(
                $('<dt class="text-muted">').text(label),
                $('<dd class="mb-0">').text(displayValue(detail))
            ).prop('outerHTML')
        ).join(''));
        detailModal.show();
    }

    function openForm(row) {
        editingRow = row || null;
        $('#maquinaria-form-title').text(row ? 'Editar máquina' : 'Nueva máquina');
        $('#maquinaria-form-fields').empty();
        formFields.filter(([key]) => {
            if (key === 'idMaquinaria') return !row;
            if (row && ['fecha_registro', 'ultima_actualizacion'].includes(key)) return false;
            return true;
        }).forEach(([key, label, type]) => {
            const input = $('<input>', {
                class: 'form-control',
                name: key,
                type,
                required: key !== 'ultima_actualizacion'
            }).val(inputValue(fieldValue(row || {}, key), type));
            $('#maquinaria-form-fields').append(
                $('<div class="col-md-6">').append($('<label class="form-label">').text(label), input)
            );
        });
        formModal.show();
    }

    function loadTable(filters = activeFilters) {
        activeFilters = filters;
        errorBox.addClass('d-none').empty();
        request('GET', null, filters).then((payload) => {
            const rows = rowsFrom(payload);
            if (tableApi) tableApi.destroy();
            tableApi = table.DataTable({
                data: rows,
                columns: [
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'idMaquinaria')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'Maquinaria')).prop('outerHTML') },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (_, __, ___, meta) =>
                            (canViewDetails ? '<button type="button" class="btn btn-sm btn-outline-info maquinaria-view" data-row="' + meta.row + '">Ver</button> ' : '') +
                            '<button type="button" class="btn btn-sm btn-outline-primary maquinaria-edit" data-row="' + meta.row + '">Editar</button> ' +
                            '<button type="button" class="btn btn-sm btn-outline-danger maquinaria-delete" data-row="' + meta.row + '">Eliminar</button>'
                    }
                ],
                dom: 'Blfrtip',
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                language: { search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros', emptyTable: 'No hay máquinas disponibles.' },
                buttons: [
                    { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'maquinaria', exportOptions: { columns: ':not(:last-child)' } },
                    { text: 'Nueva', className: 'btn-primary', action: () => openForm(null) }
                ]
            });
        }).catch(showError);
    }

    table.on('click', '.maquinaria-view', function () {
        if (canViewDetails) showDetails(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.maquinaria-edit', function () {
        openForm(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.maquinaria-delete', function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const id = fieldValue(row, 'idMaquinaria');
        if (!row || !id) return;
        AppAlert.confirm('¿Desea eliminar esta máquina?').then((confirmed) => {
            if (confirmed) request('DELETE', { idMaquinaria: id }).then(() => {
                AppAlert.success('Máquina eliminada.');
                loadTable();
            }).catch(showError);
        });
    });
    $('#maquinaria-form').on('submit', function (event) {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(this).entries());
        formFields.forEach(([key, , type]) => {
            if (data[key] !== undefined) data[key] = apiValue(data[key], type);
        });
        if (editingRow) data.idMaquinaria = fieldValue(editingRow, 'idMaquinaria');
        request(editingRow ? 'PUT' : 'POST', data).then(() => {
            formModal.hide();
            AppAlert.success(editingRow ? 'Máquina actualizada.' : 'Máquina creada.');
            loadTable();
        }).catch(showError);
    });
    $('#maquinaria-date-filter').on('submit', function (event) {
        event.preventDefault();
        const filters = Object.fromEntries(new FormData(this).entries());
        if (filters.fecha_F1 && filters.fecha_F2 && filters.fecha_F1 > filters.fecha_F2) {
            showError(new Error('La fecha inicial no puede ser posterior a la fecha final.'));
            return;
        }
        loadTable(filters);
    });
    $('#maquinaria-date-filter-clear').on('click', function () {
        $('#maquinaria-date-filter')[0].reset();
        loadTable({});
    });
    loadTable();
})();
</script>
