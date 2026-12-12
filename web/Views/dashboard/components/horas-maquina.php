
<style>
    #horas-maquina-table_wrapper {
        padding-top: .5rem;
    }
    #horas-maquina-table_wrapper .dataTables_filter input {
        min-width: 220px;
        margin-left: .5rem;
        border: 1px solid #d8dee8;
        border-radius: .5rem;
        padding: .45rem .75rem;
    }
    #horas-maquina-table {
        border-collapse: separate;
        border-spacing: 0;
    }
    #horas-maquina-table thead th {
        padding: .9rem .75rem;
        color: #475569;
        background: #f4f7fb;
        border-bottom: 1px solid #e2e8f0;
        font-size: .78rem;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }
    #horas-maquina-table tbody td {
        padding: .8rem .75rem;
        vertical-align: middle;
        border-bottom-color: #edf0f5;
    }
    #horas-maquina-table tbody tr:hover {
        background: #f8fbff;
    }
    #horas-maquina-table .hm-hours-value {
        display: inline-flex;
        min-width: 3.25rem;
        justify-content: center;
        padding: .3rem .55rem;
        color: #075985;
        background: #e0f2fe;
        border-radius: 999px;
        font-weight: 700;
    }
    #horas-maquina-table .hm-notes-cell {
        max-width: 240px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    #horas-maquina-table .hm-row-actions {
        display: inline-flex;
        gap: .35rem;
        white-space: nowrap;
    }
    #horas-maquina-fields .hm-select-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        overflow: hidden;
    }
    #horas-maquina-fields .hm-select-label {
        display: block;
        flex: 1 1 auto;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    #horas-maquina-fields .hm-select-menu {
        max-height: min(60vh, 420px);
        overflow-y: auto;
        overscroll-behavior: contain;
    }
    #horas-maquina-fields .hm-hours-menu {
        max-height: 280px;
        overflow: hidden;
    }
    #horas-maquina-fields .hm-hours-manual {
        padding: .35rem;
        border-bottom: 1px solid #e9ecef;
    }
    #horas-maquina-fields .hm-hours-options {
        max-height: 220px;
        overflow-y: auto;
    }
    #horas-maquina-table_wrapper .dt-buttons { margin-bottom: 0; }
    #horas-maquina-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #horas-maquina-table_wrapper .dt-buttons .dt-button + .dt-button,
    #horas-maquina-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important; 
    }
    #horas-maquina-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }
    #horas-maquina-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
    #horas-maquina-table td.hm-date-cell {  
        white-space: nowrap;
    }
    #horas-maquina-table td.hm-uppercase-cell {
        text-transform: uppercase;
    }
    #horas-maquina-fields .hm-select-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        overflow: hidden;
    }
    #horas-maquina-fields .hm-select-label {
        display: block;
        flex: 1 1 auto;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    #horas-maquina-detail-fields .hm-detail-value {
        min-height: 44px;
        height: auto;
        padding: .6rem .75rem;
        font-size: .95rem;
        line-height: 1.5;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }
    #horas-maquina-detail-fields .hm-detail-multiline {
        min-height: 6.5rem;
    }
</style>

<section class="page-header"><h1 class="mb-1">Horas Máquina</h1></section>
<div id="horas-maquina-error" class="alert alert-danger d-none" role="alert"></div>
<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="horas-maquina-table" class="table table-striped table-hover w-100">
                <thead><tr></tr></thead>
            </table>
        </div>
    </div>
</section>
<div class="modal fade" id="horas-maquina-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="horas-maquina-form" class="modal-content">
            <div class="modal-header">
                <h2 id="horas-maquina-modal-title" class="modal-title h5">Nuevo registro</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="horas-maquina-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>
<div class="modal fade" id="horas-maquina-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle de horas máquina</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="horas-maquina-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button></div>
        </div>
    </div>
</div>

<script>
(() => {
    const endpoint = '/Produccion/api/horas-maquina';
    const fields = [
        ['Fecha', 'Fecha', 'date'],
        ['idSupervisor', 'Supervisor', 'text'],
        ['idMaquinaria', 'Maquina', 'select'],
        ['idProyecto', 'Proyecto', 'select'],
        ['Horas', 'Horas', 'number'],
        ['Notas', 'Notas', 'textarea']
    ];
    const hiddenKeys = new Set([
        'idhorasmaquina',
        'idsupervisor',
        'supervisor',
        'idmaquinaria',
        'descripcionmaquinaria',
        'fecharegistro',
        'ultimaactualizacion'
    ]);
    const isHiddenKey = (key) => hiddenKeys.has(String(key).toLowerCase().replace(/[_-]/g, ''));
    const table = $('#horas-maquina-table');
    const currentRole = String(document.body.dataset.userRole || localStorage.getItem('rol') || '')
        .trim()
        .toLowerCase();
    const canViewDetails = currentRole !== 'supervisor';
    const modalElement = document.getElementById('horas-maquina-modal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('horas-maquina-detail-modal'));
    const errorBox = $('#horas-maquina-error');
    let tableApi;
    let editingRow = null;
    let columns = [];
    let catalogosPromise;
    let activeRange;
    let supervisorSesion = { id: '', nombre: '' };
    let catalogos = { maquinas: [], proyectos: [] };

    const message = (payload) => payload && (payload.message || payload.error) || 'La operación no pudo completarse.';
    const request = (method, body, url = endpoint) => {
        return fetch(url, {
            method,
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
            },
            body: body ? JSON.stringify(body) : undefined
        }).then(async (response) => {
            const payload = await response.json().catch(() => ({}));
            if (!response.ok || payload.success === false) throw new Error(message(payload));
            return payload;
        });
    };
    const showError = (error) => {
        errorBox.text(error.message).removeClass('d-none');
    };
    const dateString = (date) => [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, '0'),
        String(date.getDate()).padStart(2, '0')
    ].join('-');
    const monthRange = (date) => {
        const start = new Date(date.getFullYear(), date.getMonth(), 1);
        const end = new Date(date.getFullYear(), date.getMonth() + 1, 0);
        return { start: dateString(start), end: dateString(end) };
    };
    const recordsUrl = (range) => {
        const params = new URLSearchParams();
        if (range.start) params.set('fecha_inicio', range.start);
        if (range.end) params.set('fecha_fin', range.end);
        const query = params.toString();
        return query ? `${endpoint}?${query}` : endpoint;
    };
    const rowsFrom = (payload) => Array.isArray(payload && payload.horas_maquina) ? payload.horas_maquina : [];
    const valueFrom = (row, aliases) => {
        const key = aliases.find((candidate) => row && row[candidate] !== undefined && row[candidate] !== null);
        return key ? row[key] : '';
    };
    const rowFieldValue = (row, key) => valueFrom(row, {
        Fecha: ['Fecha', 'fecha'],
        idMaquinaria: ['idMaquinaria', 'IdMaquinaria', 'IdMquinaria', 'Maquinaria', 'maquinaria'],
        idProyecto: ['idProyecto', 'IdProyecto', 'id_proyecto', 'codigo', 'Codigo', 'Código'],
        Proyecto: ['Proyecto', 'proyecto', 'DescripcionProyecto', 'descripcionProyecto'],
        tarea: ['tarea', 'Tarea'],
        Horas: ['Horas', 'horas'],
        Notas: ['Notas', 'notas']
    }[key] || [key]);
    const idKey = () => columns.find((key) => /^id/i.test(key) && /horas|maquina/i.test(key));
    const today = () => {
        const date = new Date();
        return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
    };
    const catalogRowsFrom = (payload, keys) => {
        if (Array.isArray(payload)) return payload;
        return keys.reduce(
            (rows, key) => rows.length ? rows : (Array.isArray(payload && payload[key]) ? payload[key] : []),
            []
        );
    };
    const catalogRequest = (url) => fetch(url, {
        credentials: 'same-origin',
        headers: { Accept: 'application/json' }
    }).then(async (response) => {
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false) throw new Error(message(payload));
        return payload;
    });
    const isDate = (key) => /fecha|date/i.test(key);
    const columnLabel = (key) => ({
        idMaquinaria: 'Maquina',
        Maquinaria: 'Maquina',
        idProyecto: 'codigo',
        IdProyecto: 'codigo'
    }[key] || key);
    const titleLabel = (label) => {
        const normalized = String(label || '').toLowerCase();
        return normalized.charAt(0).toUpperCase() + normalized.slice(1);
    };
    const dateOnly = (value) => String(value == null ? '' : value).split(/[T ]/, 1)[0];
    const sameValue = (left, right) => String(left == null ? '' : left).trim() === String(right == null ? '' : right).trim() ||
        (left !== '' && right !== '' && Number.isFinite(Number(left)) && Number.isFinite(Number(right)) && Number(left) === Number(right));
    const optionValueFor = (key, value) => {
        const options = key === 'idMaquinaria' ? catalogos.maquinas : catalogos.proyectos;
        const option = options.find((item) => sameValue(item.value, value) || sameValue(item.label, value));
        return option ? option.value : value;
    };

    function createSelect(key, label, value, options) {
        const selectedValue = String(value || '');
        const selectedOption = options.find((option) => sameValue(option.value, selectedValue));
        const hidden = $('<input>', { type: 'hidden', name: key }).val(selectedValue);
        const toggleLabel = $('<span class="hm-select-label">')
            .text(selectedOption ? selectedOption.label : 'Seleccione...');
        const toggle = $('<button>', {
            type: 'button',
            class: 'btn btn-outline-secondary dropdown-toggle w-100 text-start hm-select-toggle',
            'data-bs-toggle': 'dropdown',
            'aria-expanded': 'false'
        }).append(toggleLabel);
        const menu = $('<div class="dropdown-menu w-100 p-2 hm-select-menu">');
        const search = $('<input>', {
            class: 'form-control form-control-sm mb-2',
            type: 'search',
            placeholder: 'Buscar...'
        });
        const optionList = $('<div class="hm-select-options">');
        const renderOptions = (term) => {
            optionList.empty();
            const normalizedTerm = String(term || '').toLowerCase().trim();
            options.filter((option) => !normalizedTerm ||
                option.label.toLowerCase().includes(normalizedTerm) ||
                String(option.value).toLowerCase().includes(normalizedTerm)
            ).forEach((option) => $('<button>', {
                type: 'button',
                class: 'dropdown-item text-wrap',
                text: option.label
            }).on('click', () => {
                hidden.val(option.value);
                toggleLabel.text(option.label);
                bootstrap.Dropdown.getOrCreateInstance(toggle[0]).hide();
            }).appendTo(optionList));
            if (!optionList.children().length) {
                $('<span class="dropdown-item-text text-muted">Sin resultados</span>').appendTo(optionList);
            }
        };
        search.on('input', function() { renderOptions(this.value); });
        menu.append(search, optionList);
        renderOptions('');
        const container = $('<div class="col-md-6">')
            .append($('<label class="form-label">').text(label))
            .append($('<div class="dropdown">').append(toggle, menu))
            .append(hidden);
        return container;
    }

    function createInput(key, label, type, value) {
        if (key === 'idSupervisor') {
            const input = $('<input>', {
                class: 'form-control',
                type: 'text',
                readonly: true
            }).val(supervisorSesion.nombre || value);
            const hidden = $('<input>', {
                type: 'hidden',
                name: key
            }).val(value || supervisorSesion.id || '');
            return $('<div class="col-md-6">')
                .append($('<label class="form-label">').text(label))
                .append(input, hidden);
        }
        if (key === 'Horas') {
            const minuteValues = new Map([['0.25', '0.25'], ['0.5', '0.5'], ['0.75', '0.75']]);
            const displayHours = (rawValue) => {
                const normalized = String(Number(rawValue));
                return minuteValues.get(normalized) || (Number.isFinite(Number(rawValue)) ? String(Number(rawValue)) : '');
            };
            const storageHours = (hours) => {
                return String(hours);
            };
            const selectedValue = value === '' || value === null || value === undefined ? '' : String(value);
            const hidden = $('<input>', { type: 'hidden', name: key }).val(selectedValue);
            const toggleLabel = $('<span class="hm-select-label">')
                .text(selectedValue ? displayHours(selectedValue) || selectedValue : 'Seleccione...');
            const toggle = $('<button>', {
                type: 'button',
                class: 'btn btn-outline-secondary dropdown-toggle w-100 text-start hm-select-toggle',
                'data-bs-toggle': 'dropdown',
                'data-bs-auto-close': 'outside',
                'aria-expanded': 'false'
            }).append(toggleLabel);
            const manualInput = $('<input>', {
                class: 'form-control',
                type: 'number',
                min: '0.01',
                max: '12',
                step: '0.01',
                placeholder: 'Horas (ej. 1.5)',
                'aria-label': 'Ingrese horas manualmente'
            });
            const manualButton = $('<button>', {
                class: 'btn btn-primary',
                type: 'button',
                text: 'Usar'
            });
            const options = $('<div class="hm-hours-options" role="listbox" aria-label="Duración en horas">');
            const menu = $('<div class="dropdown-menu w-100 p-2 hm-hours-menu">')
                .append($('<div class="hm-hours-manual">').append(
                    $('<div class="input-group input-group-sm">').append(manualInput, manualButton)
                ))
                .append(options);
            const setHours = (storedValue, labelText) => {
                hidden.val(storedValue);
                toggleLabel.text(labelText);
                bootstrap.Dropdown.getOrCreateInstance(toggle[0]).hide();
            };
            const addOption = (storedValue, labelText) => {
                $('<button>', {
                    type: 'button',
                    class: 'dropdown-item',
                    role: 'option',
                    'aria-selected': String(selectedValue === storedValue),
                    text: labelText
                }).on('click', () => setHours(storedValue, labelText)).appendTo(options);
            };
            [['0.25', '0.25'], ['0.5', '0.5'], ['0.75', '0.75']].forEach(([storedValue, labelText]) =>
                addOption(storedValue, labelText)
            );
            for (let hours = 1; hours <= 12; hours += 0.5) {
                const formatted = hours.toFixed(1);
                addOption(formatted, formatted);
            }
            const applyManualHours = () => {
                const hours = Number(manualInput.val());
                if (!Number.isFinite(hours) || hours <= 0 || hours > 12) {
                    manualInput[0].setCustomValidity('Ingrese una cantidad mayor que 0 y no superior a 12 horas.');
                    manualInput[0].reportValidity();
                    return;
                }
                manualInput[0].setCustomValidity('');
                const storedValue = storageHours(hours);
                setHours(storedValue, displayHours(storedValue) || String(hours));
            };
            manualInput.on('input', () => manualInput[0].setCustomValidity(''));
            manualInput.on('keydown', (event) => {
                if (event.key !== 'Enter') return;
                event.preventDefault();
                applyManualHours();
            });
            manualButton.on('click', applyManualHours);
            return $('<div class="col-md-6">')
                .append($('<label class="form-label">').text(label))
                .append($('<div class="dropdown">').append(toggle, menu))
                .append(hidden);
        }
        if (type === 'readonly') {
            return $('<div class="col-md-6">')
                .append($('<label class="form-label">').text(label))
                .append($('<textarea>', {
                    class: 'form-control',
                    rows: 3,
                    readonly: true,
                    name: key
                }).val(value || ''));
        }
        if (type === 'textarea') {
            return $('<div class="col-md-6">')
                .append($('<label class="form-label">').text(label))
                .append($('<textarea>', {
                    class: 'form-control',
                    name: key,
                    rows: 3,
                    required: true
                }).val(value || ''));
        }
        const input = $('<input>', {
            class: 'form-control',
            name: key,
            type,
            required: true
        }).val(type === 'date' ? String(value || '').slice(0, 10) : (value == null ? '' : value));
        return $('<div class="col-md-6">').append($('<label class="form-label">').text(label)).append(input);
    }

    function showDetails(row) {
        const container = $('#horas-maquina-detail-fields').empty();
        const labels = {
            idhorasmaquina: 'N.º de registro',
            fecha: 'Fecha del trabajo',
            idsupervisor: 'ID del supervisor',
            supervisor: 'Supervisor / quien registró',
            idmaquinaria: 'ID de máquina',
            maquinaria: 'Máquina',
            descripcionmaquinaria: 'Descripción de la máquina',
            idproyecto: 'Código del proyecto',
            proyecto: 'Proyecto',
            horas: 'Horas trabajadas',
            notas: 'Notas',
            fecharegistro: 'Fecha de registro',
            ultimaactualizacion: 'Última actualización'
        };
        const normalizeKey = (key) => key.toLowerCase().replace(/[^a-z0-9]/g, '');
        const rowEntries = Object.entries(row || {});
        const displayedKeys = new Set();
        const appendValue = (key, value, columnClass = 'col-md-6') => {
            const normalizedKey = normalizeKey(key);
            displayedKeys.add(normalizedKey);
            const fallbackLabel = key
                .replace(/([a-z])([A-Z])/g, '$1 $2')
                .replace(/[_-]+/g, ' ')
                .replace(/\s+/g, ' ')
                .trim();
            $('<div>').addClass(columnClass)
                .append($('<label class="form-label fw-semibold mb-1">').text(labels[normalizedKey] || fallbackLabel))
                .append($('<div>').addClass(
                    `form-control bg-light hm-detail-value${normalizedKey === 'notas' ? ' hm-detail-multiline' : ''}`
                ).text(value === null || value === undefined || value === '' ? '—' : String(value)))
                .appendTo(container);
        };
        const orderedKeys = [
            'idHorasMaquina', 'Fecha', 'Supervisor', 'idSupervisor', 'Maquinaria',
            'idMaquinaria', 'DescripcionMaquinaria', 'idProyecto', 'Proyecto', 'Horas'
        ];
        orderedKeys.forEach((requestedKey) => {
            const entry = rowEntries.find(([key]) => normalizeKey(key) === normalizeKey(requestedKey));
            if (entry && !displayedKeys.has(normalizeKey(entry[0]))) {
                appendValue(...entry);
            }
        });
        rowEntries
            .filter(([key]) => !displayedKeys.has(normalizeKey(key)) &&
                !['notas', 'fecharegistro', 'ultimaactualizacion'].includes(normalizeKey(key)))
            .forEach(([key, value]) => appendValue(key, value));
        ['fecha_registro', 'ultima_actualizacion'].forEach((requestedKey) => {
            const entry = rowEntries.find(([key]) => normalizeKey(key) === normalizeKey(requestedKey));
            if (entry && !displayedKeys.has(normalizeKey(entry[0]))) appendValue(...entry);
        });
        const notesEntry = rowEntries.find(([key]) => normalizeKey(key) === 'notas');
        if (notesEntry) appendValue(...notesEntry, 'col-12');
        detailModal.show();
    }

    function openModal(row) {
        const renderModal = () => {
            editingRow = row || null;
            $('#horas-maquina-modal-title').text(row ? 'Editar registro' : 'Nuevo registro');
            const container = $('#horas-maquina-fields').empty();
            fields.forEach(([key, label, type]) => {
                let value = row ? rowFieldValue(row, key) : (key === 'Fecha' ? today() : '');
                if (type === 'select') {
                    const options = key === 'idMaquinaria' ? catalogos.maquinas : catalogos.proyectos;
                    value = optionValueFor(key, value);
                    container.append(createSelect(key, label, value, options));
                } else {
                    container.append(createInput(key, label, type, value));
                }
            });
            modal.show();
        };

        return catalogosPromise
            ? catalogosPromise.then(renderModal).catch(showError)
            : ensureCatalogos().then(renderModal).catch(showError);
    }

    async function loadCatalogos() {
        const [maquinariaPayload, proyectosPayload, empleadosPayload, authPayload] = await Promise.all([
            catalogRequest('/Produccion/api/maquinaria'),
            catalogRequest('/Produccion/api/parametros/proyectos-activos'),
            catalogRequest('/Produccion/api/parametros/empleados'),
            catalogRequest('/Produccion/api/auth/me')
        ]);
        const maquinaria = catalogRowsFrom(maquinariaPayload, ['maquinaria', 'maquinarias', 'data', 'rows']);
        const proyectos = catalogRowsFrom(proyectosPayload, ['proyectos', 'proyecto', 'data', 'rows']);
        const empleados = catalogRowsFrom(empleadosPayload, ['empleados', 'empleado', 'personal', 'personales', 'data', 'rows']);
        catalogos.maquinas = maquinaria.map((row) => ({
            value: String(valueFrom(row, ['idMaquinaria', 'IdMaquinaria', 'IdMquinaria'])),
            label: String(valueFrom(row, ['Maquinaria', 'maquinaria', 'nombre'])),
            description: String(valueFrom(row, ['Descripcion', 'descripcion', 'Descripción']))
        })).filter((option) => option.value);
        catalogos.proyectos = proyectos.filter((row) => {
            const status = String(valueFrom(row, ['Estado', 'estado', 'Status', 'status']) || '').trim().toLowerCase();
            return !status || ['activo', 'active'].includes(status);
        }).map((row) => {
            const code = valueFrom(row, ['Codigo', 'codigo', 'Código', 'CodigoProyecto']);
            const description = valueFrom(row, ['Descripcion', 'descripcion', 'Descripción', 'description']);
            const codeAndDescription = valueFrom(row, [
                'CodigoDescripcion',
                'codigoDescripcion',
                'Codigo_Descripcion',
                'CodigoLabor',
                'codigoLabor',
                'codigo_labor'
            ]);
            return {
                value: String(code),
                label: String(codeAndDescription || [code, description].filter(Boolean).join(' - ')),
                description: String(description)
            };
        }).filter((option) => option.value);
        const usuario = authPayload.usuario || authPayload;
        const supervisorId = valueFrom(usuario, ['idEmpleado', 'IdEmpleado', 'id_empleado', 'Cedula', 'cedula']);
        const supervisorName = valueFrom(usuario, ['nombre', 'Nombre', 'Nombres', 'nombreUsuario', 'usuario', 'Usuario']);
        const matched = empleados.find((row) =>
            String(valueFrom(row, ['Cedula', 'cedula', 'idEmpleado', 'IdEmpleado', 'id_empleado'])) === String(supervisorId)
        );
        supervisorSesion = {
            id: String(supervisorId || ''),
            nombre: String(supervisorName || (matched && valueFrom(matched, ['Nombres', 'nombres', 'Nombre', 'nombre'])) || '')
        };
    }

    function ensureCatalogos() {
        if (!catalogosPromise) {
            catalogosPromise = loadCatalogos()
                .then(() => updateTableLabels())
                .catch((error) => {
                    catalogosPromise = null;
                    throw error;
                });
        }
        return catalogosPromise;
    }

    const mutationRow = (payload) => {
        const row = payload && (payload.horas_maquina || payload.data || payload.registro);
        if (Array.isArray(row)) return row[0] || null;
        if (row && typeof row === 'object') return row;
        return payload && typeof payload === 'object' &&
            valueFrom(payload, ['idHorasMaquina', 'IdHorasMaquina', 'id_horas_maquina'])
            ? payload
            : null;
    };

    function renderTable(rows, loading = false) {
        table.attr('aria-busy', String(loading));
        if (tableApi) {
            tableApi.settings()[0].oLanguage.sEmptyTable = loading
                ? 'Cargando registros de horas máquina...'
                : 'No hay registros de horas máquina';
            tableApi.clear().rows.add(rows).draw();
            return;
        }
        const tableColumns = ['Fecha', 'Maquinaria', 'Proyecto', 'Horas', 'Notas'];
        table.find('thead tr').html(tableColumns.map((key) =>
            $('<th>').text(key === 'Maquinaria' ? 'Máquina' : titleLabel(columnLabel(key))).prop('outerHTML')
        ).join('') + '<th>Acciones</th>');
        tableApi = table.DataTable({
            data: rows,
            columns: tableColumns.map((key) => ({
                data: key,
                defaultContent: '',
                className: isDate(key) ? 'hm-date-cell' :
                    key === 'Notas' ? 'hm-notes-cell' : '',
                render: (value, type) => {
                    if (isDate(key)) return type === 'display' ? dateOnly(value) : value;
                    if (key === 'Horas' && type === 'display') {
                        return $('<span class="hm-hours-value">').text(value || '0').prop('outerHTML');
                    }
                    if (key === 'Notas' && type === 'display') {
                        return $('<span>').attr('title', value || '').text(value || '—').prop('outerHTML');
                    }
                    return value;
                }
            })).concat({
                data: null, orderable: false, searchable: false,
                render: (_, __, ___, meta) => '<div class="hm-row-actions">' +
                    (canViewDetails
                        ? '<button type="button" class="btn btn-sm btn-outline-info hm-view" data-row="' + meta.row + '">Ver</button>'
                        : '') +
                    '<button type="button" class="btn btn-sm btn-outline-primary hm-edit" data-row="' + meta.row + '">Editar</button>' +
                    '<button type="button" class="btn btn-sm btn-outline-danger hm-delete" data-row="' + meta.row + '">Eliminar</button>' +
                    '</div>'
            }),
            dom: '<"d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3"<"d-flex flex-column align-items-start gap-2"<"d-flex flex-wrap align-items-center gap-2"B>l>f>rt<"d-flex flex-wrap justify-content-between align-items-center mt-3"ip>',
            deferRender: true,
            searchDelay: 350,
            responsive: true, pageLength: 25, order: [[0, 'desc']],
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'No hay registros para mostrar',
                zeroRecords: 'No se encontraron resultados',
                emptyTable: loading ? 'Cargando registros de horas máquina...' : 'No hay registros de horas máquina'
            },
            buttons: [
                { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'horas-maquina', exportOptions: { columns: ':not(:last-child)' } },
                { text: 'Nuevo', className: 'btn-primary', action: () => openModal(null) }
            ]
        });
    }

    function loadTable(savedPayload = null, range = activeRange) {
        return request('GET', undefined, recordsUrl(range)).then((payload) => {
            const rowsFromApi = rowsFrom(payload);
            const savedRow = mutationRow(savedPayload);
            if (savedRow) {
                const savedId = valueFrom(savedRow, ['idHorasMaquina', 'IdHorasMaquina', 'id_horas_maquina']);
                const existingIndex = savedId
                    ? rowsFromApi.findIndex((row) =>
                        sameValue(valueFrom(row, ['idHorasMaquina', 'IdHorasMaquina', 'id_horas_maquina']), savedId)
                    )
                    : -1;
                if (existingIndex >= 0) {
                    rowsFromApi[existingIndex] = Object.assign({}, rowsFromApi[existingIndex], savedRow);
                } else {
                    rowsFromApi.unshift(savedRow);
                }
            }
            const rows = rowsFromApi.map((row) => {
                const project = catalogos.proyectos.find(
                    (option) => String(option.value) === String(row.idProyecto ?? row.IdProyecto ?? row.id_proyecto ?? '')
                );
                const machine = catalogos.maquinas.find((option) =>
                    sameValue(option.value, row.idMaquinaria ?? row.IdMaquinaria ?? row.IdMquinaria)
                );
                return Object.assign({}, row, {
                    Maquinaria: row.Maquinaria || row.maquinaria || (machine && machine.label) || '',
                    Proyecto: project ? project.label : (row.Proyecto || ''),
                    Horas: row.Horas ?? row.horas ?? '',
                    Notas: row.Notas ?? row.notas ?? ''
                });
            });
            if (rows.length) columns = Object.keys(rows[0]);
            renderTable(rows);
            errorBox.addClass('d-none').empty();
        });
    }

    function updateTableLabels() {
        if (!tableApi) return;
        const rows = tableApi.rows().data().toArray().map((row) => {
            const project = catalogos.proyectos.find(
                (option) => String(option.value) === String(row.idProyecto ?? row.IdProyecto ?? row.id_proyecto ?? '')
            );
            const machine = catalogos.maquinas.find((option) =>
                sameValue(option.value, row.idMaquinaria ?? row.IdMaquinaria ?? row.IdMquinaria)
            );
            return Object.assign({}, row, {
                Maquinaria: row.Maquinaria || row.maquinaria || (machine && machine.label) || '',
                Proyecto: project ? project.label : (row.Proyecto || '')
            });
        });
        tableApi.clear().rows.add(rows).draw();
    }

    table.on('click', '.hm-view', function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        if (row) showDetails(row);
    });
    table.on('click', '.hm-edit', function () {
        openModal(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.hm-delete', function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const key = idKey();
        if (!row || !key) return;
        AppAlert.confirm('¿Desea eliminar este registro?').then((confirmed) => {
            if (confirmed) request('DELETE', { [key]: row[key] }).then(() => {
                AppAlert.success('Registro eliminado.');
                return loadTable();
            }).catch(showError);
        });
    });
    $('#horas-maquina-form').on('submit', function (event) {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(this).entries());
        if (!data.Horas || !Number.isFinite(Number(data.Horas)) || Number(data.Horas) <= 0 || Number(data.Horas) > 12) {
            showError(new Error('Ingrese una cantidad de horas mayor que 0 y no superior a 12.'));
            return;
        }
        if (!data.idSupervisor) {
            showError(new Error('No se pudo obtener el ID del supervisor de la sesión.'));
            return;
        }
        const key = idKey();
        if (editingRow && key) data[key] = editingRow[key];
        request(editingRow ? 'PUT' : 'POST', data).then((payload) => {
            modal.hide();
            return loadTable(payload).then(() => {
                AppAlert.success(editingRow ? 'Registro actualizado.' : 'Registro creado.');
            });
        }).catch(showError);
    });
    const savedRange = window.produccionDateFilter.getRange();
    activeRange = savedRange.start || savedRange.end ? savedRange : monthRange(new Date());
    renderTable([], true);
    loadTable().catch((error) => {
        if (tableApi && tableApi.rows().count() === 0) {
            table.attr('aria-busy', 'false');
            tableApi.settings()[0].oLanguage.sEmptyTable = 'No fue posible cargar los registros de horas máquina.';
            tableApi.draw();
        }
        showError(error);
    });
})();
</script>
