
<style>
    #usuarios-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #usuarios-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #usuarios-table_wrapper .dt-buttons .dt-button + .dt-button,
    #usuarios-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #usuarios-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }
    #usuarios-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
</style>

<section class="page-header">
    <h1 class="mb-1"><?= (($_GET['page'] ?? '') === 'cargos') ? 'Cargos' : 'Usuarios' ?></h1>
</section>

<div id="usuarios-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="usuarios-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Nombre</th>
                        <th>ID empleado</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="usuarios-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle del usuario</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="usuarios-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="usuarios-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="usuarios-form" class="modal-content">
            <div class="modal-header">
                <h2 id="usuarios-form-title" class="modal-title h5">Nuevo usuario</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="usuarios-form-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    // CRUD de usuarios; la vista conserva el filtro de fechas desactivado
    // hasta que se habilite explícitamente en el producto.
    const endpoint = '/Produccion/api/usuarios';
    const table = $('#usuarios-table');
    const errorBox = $('#usuarios-error');
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('usuarios-detail-modal'));
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('usuarios-form-modal'));
    const formFields = [
        ['Usuario', 'Usuario', 'text'],
        ['Nombre', 'Nombre', 'text'],
        ['idEmpleado', 'ID empleado', 'text'],
        ['Rol', 'Rol', 'role'],
        ['Activo', 'Estado', 'select'],
        ['Password', 'Contraseña', 'password']
    ];
    const availableRoles = [
        'Desarrollo',
        'Administrador',
        'Gerencia',
        'Jefe de Producción',
        'Calidad',
        'Proyectos',
        'Supervisor',
        'TalentoHumano',
        'Usuario',
        'Reportes',
		'SSTA'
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
            idUsuario: ['idUsuario', 'IdUsuario'],
            Usuario: ['Usuario', 'usuario', 'username'],
            Nombre: ['Nombre', 'nombre', 'Nombres'],
            idEmpleado: ['idEmpleado', 'IdEmpleado', 'IDEmpleado'],
            Rol: ['Rol', 'rol', 'role'],
            Activo: ['Activo', 'activo', 'active'],
            fecha_registro: ['fecha_registro', 'fechaRegistro', 'created_at', 'createdAt'],
            ultima_actualizacion: ['ultima_actualizacion', 'ultimaActualizacion', 'updated_at', 'updatedAt']
        };
        return value(row, aliases[key] || [key]);
    };
    const rowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        return ['usuarios', 'usuario', 'data', 'rows'].reduce(
            (rows, key) => rows.length ? rows : (Array.isArray(payload && payload[key]) ? payload[key] : []),
            []
        );
    };
    const displayValue = (rawValue) => rawValue === null || rawValue === undefined || rawValue === '' ? '—' : String(rawValue);
    const normalizeActivo = (rawValue) => {
        const value = String(rawValue ?? '').trim().toLowerCase();
        if (['1', 'true', 'si', 'sí', 'yes', 'activo'].includes(value)) return '1';
        if (['0', 'false', 'no', 'inactivo', 'off'].includes(value)) return '0';
        return null;
    };
    const activeValue = (rawValue) => normalizeActivo(rawValue) === '1' ? 'Sí' : 'No';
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
        const requestUrl = queryString ? `${endpoint}?${queryString}` : endpoint;
        return fetch(requestUrl, options).then(async (response) => {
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
            ['Usuario', fieldValue(row, 'Usuario')],
            ['Nombre', fieldValue(row, 'Nombre')],
            ['Rol', fieldValue(row, 'Rol')],
            ['Estado', activeValue(fieldValue(row, 'Activo'))],
            ['Fecha de registro', fieldValue(row, 'fecha_registro')],
            ['Última actualización', fieldValue(row, 'ultima_actualizacion')]
        ];
        $('#usuarios-detail-fields').html(details.map(([label, detail]) =>
            $('<div class="col-md-6">').append(
                $('<dt class="text-muted">').text(label),
                $('<dd class="mb-0">').text(displayValue(detail))
            ).prop('outerHTML')
        ).join(''));
        detailModal.show();
    }

    function openForm(row) {
        editingRow = row || null;
        $('#usuarios-form-title').text(row ? 'Editar usuario' : 'Nuevo usuario');
        $('#usuarios-form-modal .modal-form-error').remove();
        $('#usuarios-form-fields').empty();
        formFields.forEach(([key, label, type]) => {
            const input = type === 'select' || type === 'role' ? $('<select>', {
                class: 'form-select',
                name: key,
                required: true
            }) : $('<input>', {
                class: 'form-control',
                name: key,
                type,
                required: key === 'Password' ? !row : true,
                autocomplete: key === 'Password' ? 'new-password' : undefined
            });
            if (type === 'role') {
                input.append($('<option>', { value: '' }).text('Seleccione un rol'));
                availableRoles.forEach((role) => {
                    input.append($('<option>', { value: role }).text(role));
                });
                input.val(fieldValue(row || {}, key));
            } else if (type === 'select') {
                input.append(
                    $('<option>', { value: '1' }).text('Sí'),
                    $('<option>', { value: '0' }).text('No')
                );
                const active = normalizeActivo(fieldValue(row || {}, key));
                input.val(active ?? '1');
            } else if (key === 'Password') {
                input.attr('placeholder', row ? 'Dejar vacío para conservar la actual' : 'Ingrese una contraseña');
            } else {
                input.val(fieldValue(row || {}, key));
            }
            $('#usuarios-form-fields').append(
                $('<div class="col-md-6">').append($('<label class="form-label">').text(label), input)
            );
        });
        formModal.show();
    }

    function loadTable(filters = activeFilters) {
        activeFilters = filters;
        errorBox.addClass('d-none').empty();
        request('GET', null, filters).then((payload) => {
            // Los usuarios no tienen filtro de fechas en esta vista. No aplicar
            // el filtro global oculta todas las filas.
          //  const rows = window.produccionDateFilter.apply(rowsFrom(payload));
            const rows = rowsFrom(payload);
            if (tableApi) tableApi.destroy();
            tableApi = table.DataTable({
                data: rows,
                columns: [
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'Usuario')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'Nombre')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'idEmpleado')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'Rol')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(activeValue(fieldValue(row, 'Activo'))).prop('outerHTML') },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (_, __, ___, meta) =>
                            '<button type="button" class="btn btn-sm btn-outline-info usuarios-view" data-row="' + meta.row + '">Ver</button> ' +
                            '<button type="button" class="btn btn-sm btn-outline-primary usuarios-edit" data-row="' + meta.row + '">Editar</button> ' +
                            '<button type="button" class="btn btn-sm btn-outline-danger usuarios-delete" data-row="' + meta.row + '">Eliminar</button>'
                    }
                ],
                dom: 'Blfrtip',
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                language: { search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros', emptyTable: 'No hay usuarios disponibles.' },
                buttons: [
                    { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'usuarios', exportOptions: { columns: ':not(:last-child)' } },
                    { text: 'Nuevo', className: 'btn-primary', action: () => openForm(null) }
                ]
            });
        }).catch(showError);
    }

    $('#usuarios-date-filter').on('submit', function (event) {
        event.preventDefault();
        const filters = Object.fromEntries(new FormData(this).entries());
        if (filters.fecha_F1 && filters.fecha_F2 && filters.fecha_F1 > filters.fecha_F2) {
            showError(new Error('La fecha inicial no puede ser posterior a la fecha final.'));
            return;
        }
        loadTable(filters);
    });
    $('#usuarios-date-filter-clear').on('click', function () {
        $('#usuarios-date-filter')[0].reset();
        loadTable({});
    });

    table.on('click', '.usuarios-view', function () {
        showDetails(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.usuarios-edit', function () {
        openForm(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.usuarios-delete', function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const id = fieldValue(row, 'idUsuario');
        if (!row || !id) return;
        AppAlert.confirm('¿Desea eliminar este usuario?').then((confirmed) => {
            if (confirmed) request('DELETE', { idUsuario: id }).then(() => {
                AppAlert.success('Usuario eliminado.');
                loadTable();
            }).catch(showError);
        });
    });
    $('#usuarios-form').on('submit', function (event) {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(this).entries());
        const password = String(data.Password || '');
        const activo = normalizeActivo(data.Activo);
        if (activo === null) {
            showError(new Error('Activo debe ser 0 o 1.'));
            return;
        }
        if (!editingRow && password.length < 8) {
            showError(new Error('La contraseña debe tener al menos 8 caracteres.'));
            return;
        }
        data.Activo = Number(activo);
        data.idEmpleado = String(data.idEmpleado || '').trim();
        if (!data.idEmpleado) {
            showError(new Error('El ID empleado es obligatorio.'));
            return;
        }
        if (editingRow) data.idUsuario = fieldValue(editingRow, 'idUsuario');
        if (editingRow && !data.Password) delete data.Password;
        request(editingRow ? 'PUT' : 'POST', data).then(() => {
            formModal.hide();
            AppAlert.success(editingRow ? 'Usuario actualizado.' : 'Usuario creado.');
            loadTable();
        }).catch(showError);
    });
    loadTable();
})();
</script>
