
<style>
    #cargos-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #cargos-table_wrapper .dt-button {
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #cargos-table_wrapper .dt-buttons { gap: .35rem !important; }
    #cargos-table_wrapper .dt-buttons > .btn-group { display: contents !important; }
</style>

<section class="page-header">
    <h1 class="mb-1">Cargos</h1>
</section>

<div id="cargos-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="cargos-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="cargos-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle del cargo</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="cargos-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cargos-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="cargos-form" class="modal-content">
            <div class="modal-header">
                <h2 id="cargos-form-title" class="modal-title h5">Nuevo cargo</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="cargos-form-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    // CRUD de cargos integrado al menú de Configuración.
    const endpoint = '/Produccion/api/cargos';
    const table = $('#cargos-table');
    const errorBox = $('#cargos-error');
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('cargos-detail-modal'));
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('cargos-form-modal'));
    const currentRole = String(document.body.dataset.userRole || localStorage.getItem('rol') || localStorage.getItem('role') || '').trim();
    const canViewDetails = currentRole.toLowerCase() !== 'supervisor';
    const formFields = [
        ['NombreCargo', 'Nombre del cargo', 'text'],
        ['Descripcion', 'Descripción', 'textarea'],
        ['Estado', 'Estado', 'select']
    ];
    let tableApi;
    let editingRow = null;

    const message = (payload) => payload && (payload.message || payload.error) || 'La operación no pudo completarse.';
    const value = (row, keys) => {
        const key = keys.find((candidate) => row && row[candidate] !== undefined && row[candidate] !== null);
        return key ? row[key] : '';
    };
    const fieldValue = (row, key) => {
        const aliases = {
            NombreCargo: ['NombreCargo', 'nombreCargo', 'nombre_cargo', 'Nombre'],
            Descripcion: ['Descripcion', 'descripcion', 'Descripción', 'description'],
            Estado: ['Estado', 'estado', 'status'],
            ultima_actualizacion: ['ultima_actualizacion', 'ultimaActualizacion', 'updated_at', 'updatedAt']
        };
        return value(row, aliases[key] || [key]);
    };
    const rowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        return ['cargos', 'cargo', 'data', 'rows'].reduce(
            (rows, key) => rows.length ? rows : (Array.isArray(payload && payload[key]) ? payload[key] : []),
            []
        );
    };
    const display = (item) => item === null || item === undefined || item === '' ? '—' : String(item);
    const request = (method, body) => {
        const options = {
            method,
            credentials: 'include',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json' }
        };
        if (body) options.body = JSON.stringify(body);
        return fetch(endpoint, options).then(async (response) => {
            const payload = await response.json().catch(() => ({}));
            if (!response.ok || payload.success === false) throw new Error(message(payload));
            return payload;
        });
    };
    const showError = (error) => {
        AppAlert.error(error.message);
    };
    const rowIdKey = (row) => Object.keys(row || {}).find((key) =>
        key.toLowerCase().replace(/[^a-z0-9]/g, '') === 'idcargo'
    );

    function showDetails(row) {
        const details = [
            ['Nombre', fieldValue(row, 'NombreCargo')],
            ['Descripción', fieldValue(row, 'Descripcion')],
            ['Estado', fieldValue(row, 'Estado')],
            ['Última actualización', fieldValue(row, 'ultima_actualizacion')]
        ];
        $('#cargos-detail-fields').html(details.map(([label, item]) =>
            $('<div class="col-md-6">').append(
                $('<dt class="text-muted">').text(label),
                $('<dd class="mb-0">').text(display(item))
            ).prop('outerHTML')
        ).join(''));
        detailModal.show();
    }

    function openForm(row) {
        editingRow = row || null;
        $('#cargos-form-title').text(row ? 'Editar cargo' : 'Nuevo cargo');
        $('#cargos-form-fields').empty();
        formFields.forEach(([key, label, type]) => {
            let input;
            if (type === 'select') {
                input = $('<select>', { class: 'form-select', name: key, required: true })
                    .append($('<option>', { value: 'Activo' }).text('Activo'))
                    .append($('<option>', { value: 'Inactivo' }).text('Inactivo'));
            } else if (type === 'textarea') {
                input = $('<textarea>', { class: 'form-control', name: key, rows: 3, required: true });
            } else {
                input = $('<input>', { class: 'form-control', name: key, type, required: true });
            }
            input.val(fieldValue(row || {}, key));
            $('#cargos-form-fields').append(
                $('<div class="col-md-6' + (type === 'textarea' ? ' col-md-12' : '') + '">')
                    .append($('<label class="form-label">').text(label), input)
            );
        });
        formModal.show();
    }

    function loadTable() {
        errorBox.addClass('d-none').empty();
        return request('GET').then((payload) => {
            const rows = rowsFrom(payload);
            if (tableApi) tableApi.destroy();
            tableApi = table.DataTable({
                data: rows,
                columns: [
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'IdCargo')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'NombreCargo')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'Descripcion')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'Estado')).prop('outerHTML') },
                    {
                        data: null, orderable: false, searchable: false,
                        render: (_, __, ___, meta) =>
                            (canViewDetails ? '<button type="button" class="btn btn-sm btn-outline-info cargos-view" data-row="' + meta.row + '">Ver</button> ' : '') +
                            '<button type="button" class="btn btn-sm btn-outline-primary cargos-edit" data-row="' + meta.row + '">Editar</button> ' +
                            '<button type="button" class="btn btn-sm btn-outline-danger cargos-delete" data-row="' + meta.row + '">Eliminar</button>'
                    }
                ],
                dom: 'Blfrtip',
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                language: { search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros', emptyTable: 'No hay cargos disponibles.' },
                buttons: [
                    { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'cargos', exportOptions: { columns: ':not(:last-child)' } },
                    { text: 'Nuevo cargo', className: 'btn-primary', action: () => openForm(null) }
                ]
            });
        });
    }

    table.on('click', '.cargos-view', function () {
        if (!canViewDetails) return;
        showDetails(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.cargos-edit', function () { openForm(tableApi.row(Number(this.dataset.row)).data()); });
    table.on('click', '.cargos-delete', function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const idKey = rowIdKey(row);
        if (!row || !idKey) return;
        AppAlert.confirm('¿Desea eliminar este cargo?').then((confirmed) => {
            if (confirmed) request('DELETE', { [idKey]: row[idKey] }).then(() => {
                AppAlert.success('Cargo eliminado.');
                loadTable();
            }).catch(showError);
        });
    });
    $('#cargos-form').on('submit', function (event) {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(this).entries());
        const idKey = rowIdKey(editingRow);
        if (editingRow && idKey) data[idKey] = editingRow[idKey];
        request(editingRow ? 'PUT' : 'POST', data).then(() => {
            formModal.hide();
            AppAlert.success(editingRow ? 'Cargo actualizado.' : 'Cargo creado.');
            loadTable();
        }).catch(showError);
    });
    loadTable().catch(showError);
})();
</script>
