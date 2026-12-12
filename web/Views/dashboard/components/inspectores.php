<style>
    #inspectores-page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        column-gap: .75rem;
        row-gap: .25rem;
    }

    #inspectores-page-header h1,
    #inspectores-page-header p {
        margin: 0;
    }

    #inspectores-table_wrapper .dt-buttons {
        margin-bottom: 1rem;
    }

    #inspectores-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }

    #inspectores-table_wrapper .dt-buttons .dt-button + .dt-button,
    #inspectores-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }

    #inspectores-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }

    #inspectores-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
</style>

<section class="page-header" id="inspectores-page-header">
    <h1 class="mb-1">Inspectores</h1>
    <!-- <p class="text-muted mb-0">Administre el catálogo de inspectores y consulte por cédula.</p> -->
</section>

<div id="inspectores-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="inspectores-table" class="table table-striped table-hover w-100">
                <thead><tr></tr></thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="inspectores-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="inspectores-form" class="modal-content">
            <div class="modal-header">
                <h2 id="inspectores-modal-title" class="modal-title h5">Nuevo inspector</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="inspectores-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const endpoint = '/Produccion/api/inspectores';
    const table = $('#inspectores-table');
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('inspectores-modal'));
    let tableApi;
    let rows = [];
    let editingRow = null;

    const normalize = (key) => String(key).toLowerCase().replace(/[^a-z0-9]/g, '');
    const message = (payload) => payload && (payload.message || payload.error) || 'La operación no pudo completarse.';
    const rowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        for (const key of ['inspectores', 'inspector', 'data', 'rows', 'resultados']) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        return [];
    };
    const fieldKey = (row, aliases) => Object.keys(row || {}).find((key) =>
        aliases.some((alias) => normalize(alias) === normalize(key))
    );
    const getValue = (row, aliases) => {
        const key = fieldKey(row, aliases);
        return key ? row[key] : '';
    };
    const request = async (method, body, filters = {}) => {
        const query = method === 'GET'
            ? new URLSearchParams(Object.entries(filters).filter(([, value]) => String(value).trim() !== '')).toString()
            : '';
        const response = await fetch(query ? `${endpoint}?${query}` : endpoint, {
            method,
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
            body: body ? JSON.stringify(body) : undefined
        });
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false) throw new Error(message(payload));
        return payload;
    };
    const showError = (error) => AppAlert.error(error.message);
    const textCell = (value) => $('<span>').text(value == null || value === '' ? '—' : String(value)).prop('outerHTML');
    const visibleKeys = () => {
        return ['Cedula', 'Nombre', 'Estado'];
    };

    function renderTable(data) {
        rows = data;
        const keys = visibleKeys();
        table.find('thead tr').html(keys.map((key) => $('<th>').text(key).prop('outerHTML')).join('') + '<th>Acciones</th>');
        if (tableApi) tableApi.destroy();
        tableApi = table.DataTable({
            data: rows,
            columns: keys.map((key) => ({
                data: null,
                defaultContent: '',
                render: (_, __, row) => textCell(getValue(row, [key]))
            })).concat({
                data: null,
                orderable: false,
                searchable: false,
                render: (_, __, ___, meta) =>
                    `<button type="button" class="btn btn-sm btn-outline-primary inspector-edit" data-row="${meta.row}">Editar</button> ` +
                    `<button type="button" class="btn btn-sm btn-outline-danger inspector-delete" data-row="${meta.row}">Eliminar</button>`
            }),
            dom: 'Blfrtip',
            buttons: [
                { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'inspectores', exportOptions: { columns: ':not(:last-child)' } },
                { text: 'Nuevo inspector', className: 'btn-primary', action: () => openForm(null) }
            ],
            responsive: true,
            pageLength: 10,
            language: { search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros', emptyTable: 'No hay inspectores disponibles.' }
        });
    }

    async function load(filters = {}) {
        try {
            $('#inspectores-error').addClass('d-none').empty();
            renderTable(rowsFrom(await request('GET', null, filters)));
        } catch (error) {
            showError(error);
        }
    }

    function openForm(row) {
        editingRow = row;
        $('#inspectores-modal-title').text(row ? 'Editar inspector' : 'Nuevo inspector');
        const fields = $('#inspectores-fields').empty();
        const cedula = row ? getValue(row, ['Cedula']) : '';
        const nombre = row ? getValue(row, ['Nombre']) : '';
        const estado = row ? (getValue(row, ['Estado']) || 'Activo') : 'Activo';
        const notas = row ? getValue(row, ['Notas']) : '';
        fields.append(
            $('<div class="col-md-4">').append(
                $('<label class="form-label" for="inspector-cedula">').text('Cédula'),
                $('<input>', {
                    class: 'form-control',
                    id: 'inspector-cedula',
                    name: 'Cedula',
                    type: 'number',
                    min: '1',
                    max: '2147483647',
                    step: '1',
                    required: true,
                    value: cedula
                })
            ),
            $('<div class="col-md-4">').append(
                $('<label class="form-label" for="inspector-nombre">').text('Nombre'),
                $('<input>', {
                    class: 'form-control',
                    id: 'inspector-nombre',
                    name: 'Nombre',
                    type: 'text',
                    maxlength: '100',
                    required: true,
                    value: nombre
                })
            ),
            $('<div class="col-md-4">').append(
                $('<label class="form-label" for="inspector-estado">').text('Estado'),
                $('<select>', { class: 'form-select', id: 'inspector-estado', name: 'Estado', required: true }).append(
                    $('<option>', { value: 'Activo', text: 'Activo' }),
                    $('<option>', { value: 'Inactivo', text: 'Inactivo' })
                ).val(estado)
            ),
            $('<div class="col-12">').append(
                $('<label class="form-label" for="inspector-notas">').text('Notas'),
                $('<textarea>', {
                    class: 'form-control',
                    id: 'inspector-notas',
                    name: 'Notas',
                    rows: 3
                }).val(notas == null ? '' : String(notas))
            )
        );
        modal.show();
    }

    table.on('click', '.inspector-edit', function () {
        openForm(rows[Number(this.dataset.row)]);
    });
    table.on('click', '.inspector-delete', function () {
        const row = rows[Number(this.dataset.row)];
        if (!row) return;
        const id = fieldKey(row, ['idInspector', 'IdInspector', 'id_inspector', 'Cedula']);
        AppAlert.confirm('¿Desea eliminar este inspector?').then((confirmed) => {
            if (!confirmed) return;
            request('DELETE', id ? { [id]: row[id] } : row)
                .then(() => {
                    AppAlert.success('Inspector eliminado.');
                    load();
                })
                .catch(showError);
        });
    });
    $('#inspectores-form').on('submit', function (event) {
        event.preventDefault();
        const formData = new FormData(this);
        const cedula = Number(formData.get('Cedula'));
        const nombre = String(formData.get('Nombre') || '').trim();
        if (!Number.isInteger(cedula) || cedula < 1 || cedula > 2147483647) {
            showError(new Error('La cédula debe ser un número entero válido.'));
            return;
        }
        if (!nombre || nombre.length > 100) {
            showError(new Error('Ingrese un nombre de hasta 100 caracteres.'));
            return;
        }
        const body = {
            Cedula: cedula,
            Nombre: nombre,
            Estado: String(formData.get('Estado') || 'Activo'),
            Notas: String(formData.get('Notas') || '').trim() || null
        };
        request(editingRow ? 'PUT' : 'POST', body)
            .then(() => {
                modal.hide();
                AppAlert.success(editingRow ? 'Inspector actualizado.' : 'Inspector creado.');
                load();
            })
            .catch(showError);
    });
    load();
})();
</script>
