
<style>
    #labores-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #labores-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #labores-table_wrapper .dt-buttons .dt-button + .dt-button,
    #labores-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #labores-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }
    #labores-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Labores</h1>
</section>

<div id="labores-error" class="alert alert-danger d-none" role="alert"></div>

<!-- <section class="card mb-3">
    <div class="card-body">
        <form id="labores-date-filter" class="row g-2 align-items-end">
            <div class="col-sm-5 col-md-3"><label class="form-label mb-1">Fecha inicial</label><input name="fecha_F1" class="form-control" type="date"></div>
            <div class="col-sm-5 col-md-3"><label class="form-label mb-1">Fecha final</label><input name="fecha_F2" class="form-control" type="date"></div>
            <div class="col-sm-2 col-md-auto"><button type="submit" class="btn btn-primary">Filtrar</button></div>
            <div class="col-sm-2 col-md-auto"><button type="button" id="labores-date-filter-clear" class="btn btn-secondary">Limpiar</button></div>
        </form>
    </div>
</section> -->

<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="labores-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr>
                        <th>Código labor</th>
                        <th>Descripción</th>
                        <th>Código y labor</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="labores-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle de la labor</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="labores-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="labores-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="labores-form" class="modal-content">
            <div class="modal-header">
                <h2 id="labores-form-title" class="modal-title h5">Nueva labor</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="labores-form-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    // CRUD de labores con detalle de fechas y código concatenado.
    const endpoint = '/Produccion/api/labores';
    const table = $('#labores-table');
    const errorBox = $('#labores-error');
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('labores-detail-modal'));
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('labores-form-modal'));
    const detailRoles = ['Desarrollo'];
    const currentRole = String(document.body.dataset.userRole || localStorage.getItem('rol') || '').trim();
    const canViewDetails = detailRoles.includes(currentRole);
    const formFields = [
        ['CodigoLabor', 'Código labor', 'text'],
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
            Descripcion: ['Descripcion', 'descripcion', 'Descripción', 'description'],
            CodigoLabor: ['CodigoLabor', 'codigoLabor', 'codigo_labor'],
            CodigoYLabor: ['Codigoylabor', 'CodigoYLabor', 'codigoYLabor', 'codigo_y_labor'],
            fecha_registro: ['fecha_registro', 'fechaRegistro', 'FechaRegistro', 'created_at', 'createdAt'],
            fecha_actualizacion: ['fecha_actualizacion', 'fechaActualizacion', 'ultima_actualizacion', 'updated_at', 'updatedAt']
        };
        return value(row, aliases[key] || [key]);
    };
    const codigoYLabor = (row) => {
        const directValue = fieldValue(row, 'CodigoYLabor');
        if (directValue !== '') return directValue;
        const normalizedKey = Object.keys(row || {}).find((key) =>
            key.toLowerCase().replace(/[^a-z0-9]/g, '') === 'codigoylabor'
        );
        if (normalizedKey && row[normalizedKey] !== null && row[normalizedKey] !== '') {
            return row[normalizedKey];
        }
        const codigo = fieldValue(row, 'CodigoLabor');
        const descripcion = fieldValue(row, 'Descripcion');
        return codigo !== '' && descripcion !== '' ? `${codigo} - ${descripcion}` : '';
    };
    const rowIdKey = (row) => {
        const keys = Object.keys(row || {});
        const laborIdKey = keys.find((key) =>
            key.toLowerCase().replace(/[^a-z0-9]/g, '') === 'idlabor'
            && row[key] !== null && row[key] !== undefined && row[key] !== ''
        );
        if (laborIdKey) return laborIdKey;
        const idKey = keys.find((key) =>
            /^id/i.test(key) && row[key] !== null && row[key] !== undefined && row[key] !== ''
        );
        if (idKey) return idKey;
        return keys.find((key) =>
            key.toLowerCase().replace(/[^a-z0-9]/g, '') === 'codigolabor'
            && row[key] !== null && row[key] !== undefined && row[key] !== ''
        );
    };
    const rowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        return ['labores', 'labor', 'data', 'rows'].reduce(
            (rows, key) => rows.length ? rows : (Array.isArray(payload && payload[key]) ? payload[key] : []),
            []
        );
    };
    const inputValue = (rawValue, type) => {
        if (!rawValue) return '';
        if (type !== 'datetime-local') return rawValue;
        return String(rawValue).replace(' ', 'T').slice(0, 16);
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
        const detailHtml = [
            ['Código labor', fieldValue(row, 'CodigoLabor')],
            ['Descripción', fieldValue(row, 'Descripcion')],
            ['Código y labor', codigoYLabor(row)]
        ].map(([label, detail]) =>
            $('<div class="col-md-6 mb-3">').append(
                $('<dt class="text-muted">').text(label),
                $('<dd class="mb-0">').text(displayValue(detail))
            ).prop('outerHTML')
        ).join('');
        $('#labores-detail-fields').html(detailHtml);
        detailModal.show();
    }

    function openForm(row) {
        editingRow = row || null;
        $('#labores-form-title').text(row ? 'Editar labor' : 'Nueva labor');
        $('#labores-form-fields').empty();
        formFields.forEach(([key, label, type]) => {
            const input = $('<input>', {
                class: 'form-control',
                name: key,
                type,
                required: !/fecha_actualizacion/.test(key)
            }).val(inputValue(fieldValue(row || {}, key), type));
            $('#labores-form-fields').append(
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
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'CodigoLabor')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'Descripcion')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(codigoYLabor(row)).prop('outerHTML') },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (_, __, ___, meta) =>
                            (canViewDetails ? '<button type="button" class="btn btn-sm btn-outline-info labores-view" data-row="' + meta.row + '">Ver</button> ' : '') +
                            '<button type="button" class="btn btn-sm btn-outline-primary labores-edit" data-row="' + meta.row + '">Editar</button> ' +
                            '<button type="button" class="btn btn-sm btn-outline-danger labores-delete" data-row="' + meta.row + '">Eliminar</button>'
                    }
                ],
                dom: 'Blfrtip',
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                language: { search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros', emptyTable: 'No hay labores disponibles.' },
                buttons: [
                    { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'labores', exportOptions: { columns: ':not(:last-child)' } },
                    { text: 'Nueva', className: 'btn-primary', action: () => openForm(null) }
                ]
            });
        }).catch(showError);
    }

    table.on('click', '.labores-view', function () {
        if (canViewDetails) showDetails(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.labores-edit', function () {
        openForm(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.labores-delete', function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const idKey = rowIdKey(row);
        if (!row || !idKey) {
            showError(new Error('No se encontró el identificador de la labor para eliminarla.'));
            return;
        }
        AppAlert.confirm('¿Desea eliminar esta labor?').then((confirmed) => {
            if (confirmed) request('DELETE', { [idKey]: row[idKey] }).then(() => {
                AppAlert.success('Labor eliminada.');
                loadTable();
            }).catch(showError);
        });
    });
    $('#labores-form').on('submit', function (event) {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(this).entries());
        const codigo = String(data.CodigoLabor || '').trim();
        const descripcion = String(data.Descripcion || '').trim();
        data.Codigoylabor = [codigo, descripcion].filter(Boolean).join(' - ');
        const idKey = rowIdKey(editingRow);
        if (editingRow && idKey) data[idKey] = editingRow[idKey];
        request(editingRow ? 'PUT' : 'POST', data).then(() => {
            formModal.hide();
            AppAlert.success(editingRow ? 'Labor actualizada.' : 'Labor creada.');
            loadTable();
        }).catch(showError);
    });
    $('#labores-date-filter').on('submit', function (event) {
        event.preventDefault();
        const filters = Object.fromEntries(new FormData(this).entries());
        if (filters.fecha_F1 && filters.fecha_F2 && filters.fecha_F1 > filters.fecha_F2) {
            showError(new Error('La fecha inicial no puede ser posterior a la fecha final.'));
            return;
        }
        loadTable(filters);
    });
    $('#labores-date-filter-clear').on('click', function () {
        $('#labores-date-filter')[0].reset();
        loadTable({});
    });
    loadTable();
})();
</script>
