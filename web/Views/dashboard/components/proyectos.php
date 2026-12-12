
<style>
    #proyectos-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #proyectos-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #proyectos-table_wrapper .dt-buttons .dt-button + .dt-button,
    #proyectos-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #proyectos-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }
    #proyectos-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Proyectos</h1>
</section>

<div id="proyectos-error" class="alert alert-danger d-none" role="alert"></div>


<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="proyectos-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Descripción</th>
                        <th>Orden</th>
                        <th>Fecha inicio</th>
                        <th>Fecha finalización</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="proyectos-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle del proyecto</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="proyectos-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="proyectos-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="proyectos-form" class="modal-content">
            <div class="modal-header">
                <h2 id="proyectos-form-title" class="modal-title h5">Nuevo proyecto</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="proyectos-form-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    // CRUD de proyectos y normalización de sus campos para DataTables.
    const endpoint = '/Produccion/api/proyectos';
    const table = $('#proyectos-table');
    const errorBox = $('#proyectos-error');
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('proyectos-detail-modal'));
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('proyectos-form-modal'));
    const detailRoles = ['Desarrollo'];
    const currentRole = String(document.body.dataset.userRole || localStorage.getItem('rol') || '').trim();
    const canViewDetails = detailRoles.includes(currentRole);
    const formFields = [
        ['Codigo', 'Código', 'text'],
        ['Descripcion', 'Descripción', 'text'],
        ['Fechainicio', 'Fecha inicio', 'date'],
        ['FechaFinalizacion', 'Fecha finalización', 'date', false],
        ['OrdenFabricacion', 'Orden Fabricacion', 'text', false],
        ['Estado', 'Estado', 'select']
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
            Codigo: ['Codigo', 'codigo', 'Código', 'code', 'CodigoProyecto'],
            Descripcion: ['Descripcion', 'descripcion', 'Descripción', 'description', 'nombre'],
            OrdenFabricacion: ['OrdenFabricacion', 'ordenFabricacion', 'orden_fabricacion'],
            Fechainicio: ['Fechainicio', 'FechaInicio', 'fecha_inicio'],
            FechaFinalizacion: ['FechaFinalizacion', 'FechaFinalizacion', 'fecha_finalizacion'],
            Estado: ['Estado', 'estado', 'status']
        };
        return value(row, aliases[key] || [key]);
    };
    const rowIdKey = (row) => Object.keys(row || {}).find((key) => /^id/i.test(key))
        || ['Codigo', 'codigo', 'Código', 'code', 'CodigoProyecto'].find((key) => row && row[key] !== undefined && row[key] !== null);
    const rowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        return ['proyectos', 'proyecto', 'data', 'rows'].reduce(
            (rows, key) => rows.length ? rows : (Array.isArray(payload && payload[key]) ? payload[key] : []),
            []
        );
    };
    const inputValue = (rawValue, type) => {
        if (!rawValue) return '';
        if (type !== 'date' && type !== 'datetime-local') return rawValue;
        return String(rawValue).replace(' ', 'T').slice(0, 10);
    };
    const formatDate = (rawValue) => {
        if (rawValue === null || rawValue === undefined || rawValue === '') return rawValue;
        const dateMatch = String(rawValue).match(/^(\d{4})-(\d{2})-(\d{2})(?:$|[ T])/);
        return dateMatch ? `${dateMatch[3]}/${dateMatch[2]}/${dateMatch[1]}` : String(rawValue);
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
            ['Código', fieldValue(row, 'Codigo')],
            ['Descripción', fieldValue(row, 'Descripcion')],
            ['Orden', fieldValue(row, 'OrdenFabricacion')],
            ['Fecha inicio', formatDate(fieldValue(row, 'Fechainicio'))],
            ['Fecha finalización', formatDate(fieldValue(row, 'FechaFinalizacion'))],
            ['Estado', fieldValue(row, 'Estado')]
        ];
        $('#proyectos-detail-fields').html(details.map(([label, detail]) =>
            $('<div class="col-md-6">').append(
                $('<dt class="text-muted">').text(label),
                $('<dd class="mb-0">').text(displayValue(detail))
            ).prop('outerHTML')
        ).join(''));
        detailModal.show();
    }

    function openForm(row) {
        editingRow = row || null;
        $('#proyectos-form-title').text(row ? 'Editar proyecto' : 'Nuevo proyecto');
        $('#proyectos-form-fields').empty();
        formFields.forEach(([key, label, type, required = true]) => {
            const input = type === 'select'
                ? $('<select>', { class: 'form-select', name: key, required })
                    .append(
                        $('<option>', { value: 'Activo' }).text('Activo'),
                        $('<option>', { value: 'Terminado' }).text('Terminado'),
                        $('<option>', { value: 'Inactivo' }).text('Inactivo')
                    )
                    .val(['Activo', 'Terminado', 'Inactivo'].includes(fieldValue(row || {}, key))
                        ? fieldValue(row || {}, key)
                        : 'Activo')
                : $('<input>', {
                    class: 'form-control',
                    name: key,
                    type,
                    required
                }).val(inputValue(fieldValue(row || {}, key), type));
            $('#proyectos-form-fields').append(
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
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'Codigo')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'Descripcion')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'OrdenFabricacion')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(formatDate(fieldValue(row, 'Fechainicio'))).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(formatDate(fieldValue(row, 'FechaFinalizacion'))).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'Estado')).prop('outerHTML') },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (_, __, ___, meta) =>
                            (canViewDetails ? '<button type="button" class="btn btn-sm btn-outline-info proyectos-view" data-row="' + meta.row + '">Ver</button> ' : '') +
                            '<button type="button" class="btn btn-sm btn-outline-primary proyectos-edit" data-row="' + meta.row + '">Editar</button> ' +
                            '<button type="button" class="btn btn-sm btn-outline-danger proyectos-delete" data-row="' + meta.row + '">Eliminar</button>'
                    }
                ],
                dom: 'Blfrtip',
                responsive: true,
                order: [[0, 'desc']],
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                language: { search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros', emptyTable: 'No hay proyectos disponibles.' },
                buttons: [
                    { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'proyectos', exportOptions: { columns: ':not(:last-child)' } },
                    { text: 'Nuevo', className: 'btn-primary', action: () => openForm(null) }
                ]
            });
        }).catch(showError);
    }

    table.on('click', '.proyectos-view', function () {
        if (canViewDetails) showDetails(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.proyectos-edit', function () {
        openForm(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.proyectos-delete', function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const idKey = rowIdKey(row);
        if (!row || !idKey) {
            showError(new Error('No se encontró el identificador del proyecto para eliminarlo.'));
            return;
        }
        AppAlert.confirm('¿Desea eliminar este proyecto?').then((confirmed) => {
            if (confirmed) request('DELETE', { [idKey]: row[idKey] }).then(() => {
                AppAlert.success('Proyecto eliminado.');
                loadTable();
            }).catch(showError);
        });
    });
    $('#proyectos-form').on('submit', function (event) {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(this).entries());
        const idKey = rowIdKey(editingRow);
        if (editingRow && idKey) data[idKey] = editingRow[idKey];
        request(editingRow ? 'PUT' : 'POST', data).then(() => {
            formModal.hide();
            AppAlert.success(editingRow ? 'Proyecto actualizado.' : 'Proyecto creado.');
            loadTable();
        }).catch(showError);
    });
    $('#proyectos-date-filter').on('submit', function (event) {
        event.preventDefault();
        const filters = Object.fromEntries(new FormData(this).entries());
        if (filters.fecha_F1 && filters.fecha_F2 && filters.fecha_F1 > filters.fecha_F2) {
            showError(new Error('La fecha inicial no puede ser posterior a la fecha final.'));
            return;
        }
        loadTable(filters);
    });
    $('#proyectos-date-filter-clear').on('click', function () {
        $('#proyectos-date-filter')[0].reset();
        loadTable({});
    });
    loadTable();
})();
</script>
