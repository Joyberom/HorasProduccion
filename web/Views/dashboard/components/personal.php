

<style>
    #personal-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #personal-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #personal-table_wrapper .dt-buttons .dt-button + .dt-button,
    #personal-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #personal-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }
    #personal-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Personal</h1>
</section>

<div id="personal-error" class="alert alert-danger d-none" role="alert"></div>



<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="personal-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Cédula</th>
                        <th>Edad</th>
                        <th>Cargo</th>
                        <th>Nómina</th>
                        <th>Área</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="personal-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle del personal</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="personal-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="personal-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="personal-form" class="modal-content">
            <div class="modal-header">
                <h2 id="personal-form-title" class="modal-title h5">Nuevo trabajador</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="personal-form-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    // CRUD de personal/empleados consumido mediante el proxy local de la API.
    const endpoint = '/Produccion/api/empleados';
    const table = $('#personal-table');
    const errorBox = $('#personal-error');
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('personal-detail-modal'));
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('personal-form-modal'));
    const detailRoles = ['Desarrollo'];
    const currentRole = String(document.body.dataset.userRole || localStorage.getItem('rol') || '').trim();
    const canViewDetails = detailRoles.includes(currentRole);
    const formFields = [
        ['Nombres', 'Nombre', 'text'],
        ['Cedula', 'Cédula', 'text'],
        ['Cargo', 'Cargo', 'cargo'],
        ['Nomina', 'Nómina', 'nomina'],
        ['FechaIngreso', 'Fecha de ingreso', 'date'],
        ['FechaNacimiento', 'Fecha de nacimiento', 'date'],
        ['Area', 'Área', 'area'],
        ['Estado', 'Estado', 'select']
    ];
    let tableApi;
    let editingRow = null;
    let activeFilters = {};
    let activeCargos = [];

    const message = (payload) => payload && (payload.message || payload.error) || 'La operación no pudo completarse.';
    const firstValue = (row, keys) => {
        const key = keys.find((candidate) => row[candidate] !== undefined && row[candidate] !== null);
        return key ? row[key] : '';
    };
    const fieldValue = (row, key) => {
        const aliases = {
            nombre: ['Nombres', 'nombres', 'nombre', 'Nombre', 'name'],
            cedula: ['Cedula', 'cedula', 'cédula', 'documento', 'identificacion'],
            cargo: ['Cargo', 'cargo', 'puesto'],
            nomina: ['Nomina', 'nomina', 'Nómina', 'nómina'],
            fechaIngreso: ['FechaIngreso', 'fechaIngreso', 'fecha_ingreso'],
            fechaRetiro: ['FechaRetiro', 'fechaRetiro', 'fecha_retiro'],
            area: ['Area', 'area', 'Área', 'área'],
            estado: ['Estado', 'estado', 'status'],
            fechaNacimiento: ['FechaNacimiento', 'fechaNacimiento', 'fecha_nacimiento'],
            ultimaActualizacion: ['ultimaActualizacion', 'ultima_actualizacion', 'updated_at', 'updatedAt', 'fechaActualizacion']
        };
        return firstValue(row, aliases[key] || [key]);
    };
    const rowIdKey = (row) => Object.keys(row || {}).find((key) => /^id/i.test(key)) || (
        row && (row.Cedula !== undefined || row.cedula !== undefined) ? 'Cedula' : null
    );
    const rowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        const wrappedRows = ['empleados', 'empleado', 'personal', 'personales', 'data', 'rows'].reduce(
            (rows, key) => rows.length ? rows : (Array.isArray(payload && payload[key]) ? payload[key] : []),
            []
        );
        if (wrappedRows.length) return wrappedRows;
        return payload && (payload.Cedula !== undefined || payload.cedula !== undefined) ? [payload] : [];
    };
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
    const loadActiveCargos = async () => {
        const response = await fetch('/Produccion/api/cargos', {
            credentials: 'include',
            headers: { Accept: 'application/json' }
        });
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false) {
            throw new Error(message(payload));
        }
        const containers = [payload];
        if (payload && payload.data && typeof payload.data === 'object' && !Array.isArray(payload.data)) {
            containers.push(payload.data);
        }
        const collectionKeys = ['cargos', 'cargo', 'data', 'rows', 'results'];
        let rows = Array.isArray(payload) ? payload : null;
        for (const container of containers) {
            if (rows) break;
            const collectionKey = Object.keys(container || {}).find((key) =>
                collectionKeys.includes(key.toLocaleLowerCase('es'))
                && Array.isArray(container[key])
            );
            if (collectionKey) rows = container[collectionKey];
        }
        if (!rows) {
            throw new Error('La respuesta de Cargos no contiene una lista de cargos.');
        }
        const cargoValue = (cargo, aliases) => {
            const field = Object.keys(cargo || {}).find((key) =>
                aliases.some((alias) => alias.toLocaleLowerCase('es') === key.toLocaleLowerCase('es'))
            );
            return field ? cargo[field] : '';
        };
        activeCargos = rows.filter((cargo) =>
            ['activo', '1', 'true', 'si', 'sí'].includes(
                String(cargoValue(cargo, ['Estado', 'status']) ?? '').trim().toLocaleLowerCase('es')
            )
        ).map((cargo) => String(cargoValue(cargo, ['NombreCargo', 'nombre_cargo', 'Nombre']) || '').trim())
            .filter(Boolean)
            .filter((cargo, index, cargos) => cargos.findIndex((candidate) =>
                candidate.toLocaleLowerCase('es') === cargo.toLocaleLowerCase('es')
            ) === index);
    };
    const showError = (error) => {
        AppAlert.error(error.message);
    };
    const formatValue = (value) => value === null || value === undefined || value === '' ? '—' : String(value);
    const calculateAge = (birthDate) => {
        const match = String(birthDate || '').match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (!match) return null;
        const [, yearValue, monthValue, dayValue] = match;
        const year = Number(yearValue);
        const month = Number(monthValue);
        const day = Number(dayValue);
        const birth = new Date(year, month - 1, day);
        if (birth.getFullYear() !== year || birth.getMonth() !== month - 1 || birth.getDate() !== day) return null;
        const now = new Date();
        if (birth > now) return null;
        let age = now.getFullYear() - year;
        if (now.getMonth() < month - 1 || (now.getMonth() === month - 1 && now.getDate() < day)) age--;
        return age;
    };

    function showDetails(row) {
        const detailRows = [
            [['Nombre', fieldValue(row, 'nombre')], ['Cédula', fieldValue(row, 'cedula')]],
            [['Cargo', fieldValue(row, 'cargo')], ['Nómina', fieldValue(row, 'nomina')]],
            [['Fecha de nacimiento', fieldValue(row, 'fechaNacimiento')], ['Área', fieldValue(row, 'area')]],
            [['Fecha de ingreso', fieldValue(row, 'fechaIngreso')], ['Fecha de retiro', fieldValue(row, 'fechaRetiro')]],
            [['Estado', fieldValue(row, 'estado')], ['Última actualización', fieldValue(row, 'ultimaActualizacion')]]
        ];
        const detailItem = ([label, value]) =>
            $('<div class="col-6">').append(
                $('<dt class="text-muted">').text(label),
                $('<dd class="mb-0">').text(formatValue(value))
            ).prop('outerHTML');
        const detailRow = (items) => $('<div class="row g-3">')
            .html(items.map(detailItem).join(''))
            .prop('outerHTML');
        $('#personal-detail-fields').html(
            detailRows.map((items) => '<div class="col-12">' + detailRow(items) + '</div>').join('')
        );
        detailModal.show();
    }

    async function openForm(row) {
        try {
            await loadActiveCargos();
        } catch (error) {
            showError(error);
            return;
        }
        editingRow = row || null;
        $('#personal-form-title').text(row ? 'Editar personal' : 'Nuevo trabajador');
        $('#personal-form-fields').empty();
        const fields = [...formFields];
        if (row) {
            const editFieldOrder = [
                'Nombres', 'Nomina', 'Area',
                'Cedula', 'FechaNacimiento', 'Estado',
                'Cargo','FechaIngreso' , 'FechaRetiro'
            ];
            const fieldsByKey = new Map(
                [...fields, ['FechaRetiro', 'Fecha de retiro', 'date']].map((field) => [field[0], field])
            );
            fields.splice(0, fields.length, ...editFieldOrder.map((key) => fieldsByKey.get(key)));
        }
        fields.forEach(([key, label, type], index) => {
            const value = fieldValue(row || {}, key);
            let input;
            if (type === 'cargo') {
                input = $('<select>', { class: 'form-select', name: key, required: true })
                    .append($('<option>', { value: '' }).text(
                        activeCargos.length ? 'Seleccione un cargo' : 'No hay cargos activos; créelos en Cargos'
                    ));
                const currentCargo = String(value || '').trim();
                if (currentCargo && !activeCargos.some((cargo) => cargo.toLocaleLowerCase('es') === currentCargo.toLocaleLowerCase('es'))) {
                    input.append($('<option>', { value: currentCargo }).text(currentCargo));
                }
                activeCargos.forEach((cargo) => {
                    input.append($('<option>', { value: cargo }).text(cargo));
                });
                input.val(currentCargo);
            } else if (type === 'nomina' || type === 'area') {
                input = $('<select>', { class: 'form-select', name: key, required: true });
                const option = type === 'nomina' ? 'Planta' : 'Produccion';
                input.append($('<option>', { value: '' }).text('Seleccione...'));
                input.append($('<option>', { value: option }).text(option));
                input.val(option);
            } else if (type === 'select') {
                const estado = String(value || '').trim().toLocaleLowerCase('es');
                const estadoSeleccionado = row
                    ? (['1', 'true', 'activo', 'sí', 'si'].includes(estado) ? 'Activo' : 'Inactivo')
                    : 'Activo';
                input = $('<select>', { class: 'form-select', name: key, required: true })
                    .append(
                        $('<option>', { value: 'Activo' }).text('Activo'),
                        $('<option>', { value: 'Inactivo' }).text('Inactivo')
                    )
                    .val(estadoSeleccionado);
            } else {
                input = $('<input>', {
                    class: 'form-control',
                    name: key,
                    type,
                    required: key !== 'FechaRetiro'
                }).val(type === 'date' ? String(value || '').slice(0, 10) : value);
            }
            const columnClass = row
                ? 'col-12 col-md-4'
                : index < 2
                    ? 'col-12 col-md-6'
                    : 'col-12 col-md-4';
            $('#personal-form-fields').append(
                $('<div>').addClass(columnClass).append($('<label class="form-label">').text(label), input)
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
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'nombre')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'cedula')).prop('outerHTML') },
                    { data: null, className: 'text-center', render: (_, type, row) => {
                        const age = calculateAge(fieldValue(row, 'fechaNacimiento'));
                        if (type !== 'display') return age === null ? '' : age;
                        return $('<span>').text(age === null ? '—' : `${age} años`).prop('outerHTML');
                    } },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'cargo')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'nomina')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'area')).prop('outerHTML') },
                    { data: null, render: (_, __, row) => $('<span>').text(fieldValue(row, 'estado')).prop('outerHTML') },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (_, __, ___, meta) =>
                            (canViewDetails ? '<button type="button" class="btn btn-sm btn-outline-info personal-view" data-row="' + meta.row + '">Ver</button> ' : '') +
                            '<button type="button" class="btn btn-sm btn-outline-primary personal-edit" data-row="' + meta.row + '">Editar</button> ' +
                            '<button type="button" class="btn btn-sm btn-outline-danger personal-delete" data-row="' + meta.row + '">Eliminar</button>'
                    }
                ],
                dom: 'Blfrtip',
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                language: { search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros', emptyTable: 'No hay registros de personal disponibles.' },
                buttons: [
                    { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'personal', exportOptions: { columns: ':not(:last-child)' } },
                    { text: 'Nuevo', className: 'btn-primary', action: () => openForm(null) }
                ]
            });
        }).catch(showError);
    }

    table.on('click', '.personal-view', function () {
        if (canViewDetails) showDetails(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.personal-edit', function () {
        openForm(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.personal-delete', function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const idKey = rowIdKey(row);
        if (!row || !idKey) return;
        AppAlert.confirm('¿Desea eliminar este registro?').then((confirmed) => {
            if (confirmed) request('DELETE', { [idKey]: row[idKey] }).then(() => {
                AppAlert.success('Registro eliminado.');
                loadTable();
            }).catch(showError);
        });
    });
    $('#personal-form').on('submit', function (event) {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(this).entries());
        const idKey = rowIdKey(editingRow);
        if (editingRow && idKey) {
            data[idKey] = editingRow[idKey];
            data.FechaRetiro = data.FechaRetiro || null;
        } else {
            delete data.FechaRetiro;
        }
        request(editingRow ? 'PUT' : 'POST', data).then(() => {
            formModal.hide();
            AppAlert.success(editingRow ? 'Personal actualizado.' : 'Personal creado.');
            loadTable();
        }).catch(showError);
    });
    $('#personal-date-filter').on('submit', function (event) {
        event.preventDefault();
        const filters = Object.fromEntries(new FormData(this).entries());
        if (filters.fecha_F1 && filters.fecha_F2 && filters.fecha_F1 > filters.fecha_F2) {
            showError(new Error('La fecha inicial no puede ser posterior a la fecha final.'));
            return;
        }
        loadTable(filters);
    });
    $('#personal-date-filter-clear').on('click', function () {
        $('#personal-date-filter')[0].reset();
        loadTable({});
    });
    loadTable();
})();
</script>
