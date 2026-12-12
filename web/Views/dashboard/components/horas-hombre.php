
<style>
    #horas-hombre-table_wrapper {
        padding-top: .5rem;
    }

    #horas-hombre-table_wrapper .dataTables_filter input {
        min-width: 220px;
        margin-left: .5rem;
        border: 1px solid #d8dee8;
        border-radius: .5rem;
        padding: .45rem .75rem;
    }

    #horas-hombre-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    #horas-hombre-table thead th {
        padding: .9rem .75rem;
        color: #475569;
        background: #f4f7fb;
        border-bottom: 1px solid #e2e8f0;
        font-size: .78rem;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    #horas-hombre-table tbody td {
        padding: .8rem .75rem;
        vertical-align: middle;
        border-bottom-color: #edf0f5;
    }

    #horas-hombre-table tbody tr:hover {
        background: #f8fbff;
    }

    #horas-hombre-table .hh-hours-value {
        display: inline-flex;
        min-width: 3.25rem;
        justify-content: center;
        padding: .3rem .55rem;
        color: #075985;
        background: #e0f2fe;
        border-radius: 999px;
        font-weight: 700;
    }

    #horas-hombre-table .hh-task-cell,
    #horas-hombre-table .hh-notes-cell {
        max-width: 240px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #horas-hombre-table .hh-row-actions {
        display: inline-flex;
        gap: .35rem;
        white-space: nowrap;
    }

    #horas-hombre-table_wrapper .dt-buttons {
        margin-bottom: 1rem;
    }

    #horas-hombre-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }

    #horas-hombre-table_wrapper .dt-buttons .dt-button+.dt-button,
    #horas-hombre-table_wrapper .dt-buttons .btn-group+.btn-group {
        margin-left: .35rem !important;
    }

    #horas-hombre-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }

    #horas-hombre-table_wrapper .dt-buttons>.btn-group {
        display: contents !important;
    }

    #horas-hombre-table td.hh-date-cell {
        white-space: nowrap;
    }

    #horas-hombre-table td.hh-uppercase-cell {
        text-transform: uppercase;
    }

    #horas-hombre-fields .hh-select-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        overflow: hidden;
    }

    #horas-hombre-fields .hh-select-label {
        display: block;
        flex: 1 1 auto;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #horas-hombre-fields .hh-select-menu {
        max-height: none !important;
        overflow: visible !important;
    }

    #horas-hombre-fields .hh-select-search {
        background: #fff;
    }

    #horas-hombre-modal .hh-hours-menu {
        position: fixed !important;
        z-index: 1090;
        min-width: 0;
        transform: none !important;
        overflow: hidden;
        padding: .35rem !important;
        border: 1px solid #d9e0e7;
        border-radius: .5rem;
        background: #fff;
        box-shadow: 0 .5rem 1.25rem rgba(33, 37, 41, .16);
    }

    #horas-hombre-modal .hh-hours-manual {
        padding: .35rem;
        border-bottom: 1px solid #e9ecef;
    }

    #horas-hombre-modal .hh-hours-options {
        overflow-y: auto;
        overscroll-behavior: contain;
    }

    #horas-hombre-modal .hh-hours-options .dropdown-item {
        min-height: 36px;
        padding: .45rem .7rem;
        border-radius: .3rem;
        color: #343a40;
        text-align: left;
    }

    #horas-hombre-modal .hh-hours-options .dropdown-item:hover,
    #horas-hombre-modal .hh-hours-options .dropdown-item:focus,
    #horas-hombre-modal .hh-hours-options .dropdown-item.active {
        background: #eaf2ff;
        color: #0d6efd;
    }

    #horas-hombre-fields .hh-select-options {
        height: 220px !important;
        max-height: 35vh !important;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        overscroll-behavior: contain;
    }

    #horas-hombre-detail-fields .hh-detail-value {
        min-height: 42px;
        height: auto;
        padding: .6rem .75rem;
        font-size: .95rem;
        line-height: 1.5;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }
    #horas-hombre-detail-fields .hh-detail-multiline {
        min-height: 6.5rem;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Horas Hombre</h1>
</section>
<div id="horas-hombre-error" class="alert alert-danger d-none" role="alert"></div>
<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="horas-hombre-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr></tr>
                </thead>
            </table>
        </div>
    </div>
</section>
<div class="modal fade" id="horas-hombre-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="horas-hombre-form" class="modal-content">
            <div class="modal-header">
                <h2 id="horas-hombre-modal-title" class="modal-title h5">Nuevo registro</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="horas-hombre-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>
<div class="modal fade" id="horas-hombre-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle de horas hombre</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="horas-hombre-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    (() => {
        /*
         * CRUD de horas hombre.
         * Los catálogos de empleados, proyectos y labores se cargan desde los
         * endpoints locales antes de habilitar el formulario de registro.
         */
         const endpoint = '/Produccion/api/horas-hombre';
         const fields = [
            ['Fecha', 'Fecha', 'date'],
             ['idSupervisor', 'Supervisor', 'text'],
            ['idOperario', 'Operario', 'select'],
            ['idProyecto', 'Proyecto', 'select'],
            ['idLabor', 'Labor', 'select'],
            ['Horas', 'Horas', 'number'],
            ['tarea', 'Tarea', 'textarea'],
            ['Notas', 'Notas', 'textarea']
        ];
        const table = $('#horas-hombre-table');
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('horas-hombre-modal'));
        const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('horas-hombre-detail-modal'));
        const errorBox = $('#horas-hombre-error');
        let canViewDetails = ['desarrollo'].includes(
            String(document.body.dataset.userRole || '').trim().toLowerCase()
        );
        let tableApi;
        let editingRow = null;
        let supervisorSesion = {
            id: '',
            nombre: ''
        };
        let catalogos = {
            operarios: [],
            proyectos: [],
            labores: []
        };
        let activeHoursMenu = null;
        let activeHoursToggle = null;

        document.addEventListener('click', (event) => {
            if (activeHoursMenu
                && !activeHoursMenu[0].contains(event.target)
                && !activeHoursToggle[0].contains(event.target)) {
                activeHoursMenu.data('close')();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && activeHoursMenu) activeHoursMenu.data('close')();
        });
        document.getElementById('horas-hombre-modal').addEventListener('hidden.bs.modal', () => {
            if (activeHoursMenu) activeHoursMenu.data('close')();
        });

        const message = (payload) => payload && (payload.message || payload.error) || 'La operación no pudo completarse.';
        const rowsFrom = (payload) => Array.isArray(payload && payload.horas_hombre) ? payload.horas_hombre : [];
        const request = (method, body, query = {}) => {
            const queryString = new URLSearchParams(query).toString();
            const url = queryString ? `${endpoint}?${queryString}` : endpoint;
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
            AppAlert.error(error.message);
        };
        const inputValue = (value, type) => type === 'date' ? String(value || '').slice(0, 10) : (value == null ? '' : value);
        const fieldAliases = {
            Fecha: ['Fecha', 'fecha'],
            idSupervisor: ['idSupervisor', 'IdSupervisor', 'id_supervisor'],
            idOperario: ['idOperario', 'IdOperario', 'id_operario'],
            idProyecto: ['idProyecto', 'IdProyecto', 'id_proyecto'],
            idLabor: ['idLabor', 'IdLabor', 'id_labor'],
            tarea: ['tarea', 'Tarea'],
            Horas: ['Horas', 'horas'],
            Notas: ['Notas', 'notas']
        };
        const valueFrom = (row, aliases) => {
            const key = aliases.find((candidate) => row && row[candidate] !== undefined && row[candidate] !== null);
            return key ? row[key] : '';
        };
        const rowFieldValue = (row, key) => valueFrom(row, fieldAliases[key] || [key]);
        const catalogRowsFrom = (payload, keys) => {
            if (Array.isArray(payload)) return payload;
            return keys.reduce(
                (rows, key) => rows.length ? rows : (Array.isArray(payload && payload[key]) ? payload[key] : []),
                []
            );
        };
        const today = () => {
            const date = new Date();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${date.getFullYear()}-${month}-${day}`;
        };
        const detectOrigin = () => {
            const userAgent = navigator.userAgent || '';
            const platform = navigator.userAgentData?.platform || navigator.platform || '';
            const userAgentData = navigator.userAgentData;
            const isIPad = /iPad/i.test(userAgent) || (platform === 'MacIntel' && navigator.maxTouchPoints > 1);
            const isIPhone = /iPhone|iPod/i.test(userAgent);
            const androidModel = userAgent.match(/Android[^;)]*;\s*([^;)]+)/i)?.[1]?.trim();

            let system = 'No identificado';
            if (/Android/i.test(userAgent) || /Android/i.test(platform)) system = 'Android';
            else if (isIPad) system = 'iPadOS';
            else if (isIPhone || /iOS/i.test(platform)) system = 'iOS';
            else if (/Windows/i.test(platform) || /Windows NT/i.test(userAgent)) system = 'Windows';
            else if (/Mac/i.test(platform) || /Mac OS/i.test(userAgent)) system = isIPad ? 'iPadOS' : 'macOS';
            else if (/CrOS|Chrome OS/i.test(userAgent) || /Chrome OS/i.test(platform)) system = 'ChromeOS';
            else if (/Linux/i.test(platform) || /Linux/i.test(userAgent)) system = 'Linux';

            const deviceType = userAgentData?.mobile || /Mobile/i.test(userAgent)
                ? 'Móvil'
                : isIPad || /Tablet/i.test(userAgent)
                    ? 'Tableta'
                    : 'Computadora';
            const model = userAgentData?.model || (isIPhone ? 'iPhone' : isIPad ? 'iPad' : androidModel);
            const device = model
                ? `${model} (${deviceType})`
                : `${deviceType} (nombre no disponible)`;

            let browser = 'No identificado';
            if (/Edg\//i.test(userAgent)) browser = 'Microsoft Edge';
            else if (/OPR\//i.test(userAgent)) browser = 'Opera';
            else if (/Firefox\//i.test(userAgent)) browser = 'Mozilla Firefox';
            else if (/CriOS\//i.test(userAgent) || /Chrome\//i.test(userAgent)) browser = 'Google Chrome';
            else if (/Safari\//i.test(userAgent)) browser = 'Safari';

            return {
                dispositivo: device,
                sistema_operativo: system,
                navegador: browser
            };
        };
        const loadedDate = today();
        let isMonthView = false;
        let catalogosPromise;
        const catalogRequest = (url) => fetch(url, {
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json'
            }
        }).then(async (response) => {
            const payload = await response.json().catch(() => ({}));
            if (!response.ok || payload.success === false) throw new Error(message(payload));
            return payload;
        });

        function createSelect(key, label, value, options) {
            const selectedValue = String(value || '');
            const selectedOption = options.find((option) => String(option.value) === selectedValue);
            const hidden = $('<input>', {
                type: 'hidden',
                name: key
            }).val(selectedValue);
            const toggleLabel = $('<span class="hh-select-label">')
                .text(selectedOption ? selectedOption.label : 'Seleccione...');
            const toggle = $('<button>', {
                type: 'button',
                class: 'btn btn-outline-secondary dropdown-toggle w-100 text-start hh-select-toggle',
                'data-bs-toggle': 'dropdown',
                'aria-expanded': 'false'
            }).append(toggleLabel);
            const menu = $('<div class="dropdown-menu w-100 p-2 hh-select-menu">');
            const search = $('<input>', {
                class: 'form-control form-control-sm mb-2 hh-select-search',
                type: 'search',
                placeholder: 'Buscar...'
            });
            const optionList = $('<div class="hh-select-options">');
            const renderOptions = (term) => {
                optionList.empty();
                const normalizedTerm = String(term || '').toLowerCase().trim();
                options
                    .filter((option) => !normalizedTerm ||
                        option.label.toLowerCase().includes(normalizedTerm) ||
                        String(option.value).toLowerCase().includes(normalizedTerm))
                    .forEach((option) => {
                        $('<button>', {
                            type: 'button',
                            class: 'dropdown-item text-wrap',
                            text: option.label
                        }).on('click', () => {
                            hidden.val(option.value);
                            toggleLabel.text(option.label);
                            bootstrap.Dropdown.getOrCreateInstance(toggle[0]).hide();
                        }).appendTo(optionList);
                    });
                if (!optionList.children().length) {
                    $('<span class="dropdown-item-text text-muted">Sin resultados</span>').appendTo(optionList);
                }
            };
            search.on('input', function() {
                renderOptions(this.value);
            });
            menu.append(search, optionList);
            renderOptions('');
            return $('<div class="col-md-6">')
                .append($('<label class="form-label">').text(label))
                .append($('<div class="dropdown">').append(toggle, menu))
                .append(hidden);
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
                    name: 'idSupervisor'
                }).val(value || supervisorSesion.id || '');
                return $('<div class="col-md-6">')
                    .append($('<label class="form-label">').text(label))
                    .append(input, hidden);
            }
            if (key === 'Horas') {
                const displayHours = (rawValue) => {
                    const hours = Number(rawValue);
                    if (!Number.isFinite(hours) || hours <= 0) return '';
                    const minutes = Math.round(hours * 60);
                    if (hours < 1 && [10, 15, 30, 45].includes(minutes)) return `${minutes} min`;
                    return Number.isInteger(hours) ? hours.toFixed(1) : String(Number(hours.toFixed(2)));
                };
                const storageHours = (hours) => {
                    return String(hours);
                };
                const selectedValue = value === '' || value === null || value === undefined ? '' : String(value);
                const hidden = $('<input>', { type: 'hidden', name: key }).val(selectedValue);
                const toggleLabel = $('<span class="hh-select-label">')
                    .text(selectedValue ? displayHours(selectedValue) || selectedValue : 'Seleccione...');
                const toggle = $('<button>', {
                    type: 'button',
                    class: 'btn btn-outline-secondary dropdown-toggle w-100 text-start hh-select-toggle',
                    'aria-expanded': 'false'
                }).append(toggleLabel);
                const manualInput = $('<input>', {
                    class: 'form-control',
                    type: 'number',
                    min: '0.01',
                    max: '9',
                    step: '0.01',
                    placeholder: 'Horas (ej. 1.5)',
                    'aria-label': 'Ingrese horas manualmente'
                });
                const manualButton = $('<button>', {
                    class: 'btn btn-primary',
                    type: 'button',
                    text: 'Usar'
                });
                const options = $('<div class="hh-hours-options" role="listbox" aria-label="Duración en horas">');
                const menu = $('<div class="dropdown-menu p-2 hh-hours-menu">')
                    .append($('<div class="hh-hours-manual">').append(
                        $('<div class="input-group input-group-sm">').append(manualInput, manualButton)
                    ))
                    .append(options);
                const setHours = (storedValue, labelText) => {
                    hidden.val(storedValue);
                    toggleLabel.text(labelText);
                    closeHoursMenu();
                };
                const addOption = (storedValue, labelText) => {
                    $('<button>', {
                        type: 'button',
                        class: `dropdown-item${selectedValue === storedValue ? ' active' : ''}`,
                        role: 'option',
                        'aria-selected': String(selectedValue === storedValue),
                        text: labelText
                    }).on('click', () => setHours(storedValue, labelText)).appendTo(options);
                };
                [10, 15, 30, 45].forEach((minutes) =>
                    addOption(String(minutes / 60), `${minutes} min`)
                );
                for (let halfHours = 2; halfHours <= 18; halfHours += 1) {
                    const hours = halfHours / 2;
                    const value = hours.toFixed(1);
                    addOption(value, value);
                }
                const closeHoursMenu = () => {
                    menu.removeClass('show').removeAttr('style');
                    options.removeAttr('style');
                    toggle.attr('aria-expanded', 'false');
                    if (activeHoursMenu && activeHoursMenu[0] === menu[0]) {
                        activeHoursMenu = null;
                        activeHoursToggle = null;
                    }
                };
                menu.data('close', closeHoursMenu);
                const positionHoursMenu = () => {
                    const modalContent = menu.closest('.modal-content')[0].getBoundingClientRect();
                    const toggleRect = toggle[0].getBoundingClientRect();
                    const gap = 8;
                    const below = modalContent.bottom - toggleRect.bottom - gap;
                    const availableHeight = Math.max(0, Math.min(240, below));
                    menu[0].style.left = `${toggleRect.left}px`;
                    menu[0].style.width = `${toggleRect.width}px`;
                    menu[0].style.maxHeight = `${availableHeight}px`;
                    menu[0].style.top = `${toggleRect.bottom + 4}px`;
                };
                toggle.on('click', (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    if (menu.hasClass('show')) {
                        closeHoursMenu();
                        return;
                    }
                    if (activeHoursMenu) activeHoursMenu.data('close')();
                    positionHoursMenu();
                    menu.addClass('show');
                    const menuStyles = window.getComputedStyle(menu[0]);
                    const verticalPadding = parseFloat(menuStyles.paddingTop) + parseFloat(menuStyles.paddingBottom);
                    const manualHeight = manualInput.closest('.hh-hours-manual').outerHeight(true);
                    options[0].style.maxHeight = `${Math.max(0, menu[0].clientHeight - verticalPadding - manualHeight)}px`;
                    toggle.attr('aria-expanded', 'true');
                    activeHoursMenu = menu;
                    activeHoursToggle = toggle;
                });
                const applyManualHours = () => {
                    const hours = Number(manualInput.val());
                    if (!Number.isFinite(hours) || hours <= 0 || hours > 9) {
                        manualInput[0].setCustomValidity('Ingrese una cantidad mayor que 0 y no superior a 9 horas.');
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
            const input = type === 'textarea'
                ? $('<textarea>', {
                    class: 'form-control',
                    name: key,
                    rows: 3,
                    required: true
                }).val(value || '')
                : $('<input>', {
                    class: 'form-control',
                    name: key,
                    type,
                    required: true
                }).val(inputValue(value, type));
            return $('<div class="col-md-6">').append($('<label class="form-label">').text(label)).append(input);
        }

        function showDetails(row) {
            const container = $('#horas-hombre-detail-fields').empty();
            const labels = {
                fecha: 'Fecha',
                supervisor: 'Supervisor',
                operario: 'Operario',
                proyecto: 'Proyecto',
                labor: 'Labor',
                codigo_labor: 'Código de labor',
                tarea: 'Tarea',
                fecha_registro: 'Fecha de registro',
                ultima_actualizacion: 'Última actualización',
                horas: 'Horas',
                notas: 'Notas',
                
                origen: 'Origen'
            };
            const normalizeKey = (key) => key
                .replace(/([a-z])([A-Z])/g, '$1_$2')
                .replace(/[\s-]+/g, '_')
                .toLowerCase();
            const detailValues = new Map(
                Object.entries(row || {}).map(([key, value]) => [normalizeKey(key), value])
            );
            const appendField = (key, value, columnClass = 'col-md-6') => {
                const normalizedKey = key;
                const label = labels[normalizedKey] || normalizedKey
                    .split('_')
                    .map((part) => part.charAt(0).toLocaleUpperCase('es') + part.slice(1))
                    .join(' ');
                $('<div>').addClass(columnClass)
                    .append($('<label class="form-label fw-semibold mb-1">').text(label))
                    .append($('<div>').addClass(
                        `form-control bg-light hh-detail-value${['tarea', 'notas'].includes(normalizedKey) ? ' hh-detail-multiline' : ''}`
                    ).text(value ?? '—'))
                    .appendTo(container);
            };
            const specialFields = new Set(['horas', 'fecha_registro', 'ultima_actualizacion', 'tarea', 'notas', 'origen']);
            detailValues.forEach((value, key) => {
                if (/^id_/.test(key) || specialFields.has(key) || value === null || value === undefined || value === '') return;
                appendField(key, value);
            });
            if (detailValues.has('horas')) appendField('horas', detailValues.get('horas'), 'col-md-6');
            ['tarea', 'notas'].forEach((key) => {
                if (detailValues.has(key)) appendField(key, detailValues.get(key), 'col-md-6');
            });
            ['fecha_registro', 'ultima_actualizacion'].forEach((key) => {
                if (detailValues.has(key)) appendField(key, detailValues.get(key), 'col-md-6');
            });
            if (detailValues.has('origen')) appendField('origen', detailValues.get('origen'), 'col-12');
            detailModal.show();
        }

        function optionsFor(key) {
            if (key === 'idOperario') return catalogos.operarios;
            if (key === 'idProyecto') return catalogos.proyectos;
            if (key === 'idLabor') return catalogos.labores;
            return [];
        }

        function openModal(row) {
            const renderModal = () => {
                editingRow = row || null;
                $('#horas-hombre-modal-title').text(row ? 'Editar registro' : 'Nuevo registro');
                const container = $('#horas-hombre-fields').empty();
                fields.forEach(([key, label, type]) => {
                    const value = row ? rowFieldValue(row, key) : (key === 'Fecha' ? today() : '');
                    if (type === 'select') {
                        container.append(createSelect(key, label, value, optionsFor(key)));
                    } else {
                        container.append(createInput(key, label, type, value));
                    }
                });
                modal.show();
            };

            return catalogosPromise
                ? catalogosPromise.then(renderModal).catch(showError)
                : renderModal();
        }

        // Convierte las respuestas de los catálogos en opciones del formulario.
        async function loadCatalogos() {
            const empleadosActivosPayload = await catalogRequest('/Produccion/api/parametros/empleados');
            const proyectosPayload = await catalogRequest('/Produccion/api/parametros/proyectos');
            const laboresPayload = await catalogRequest('/Produccion/api/labores');
            const authPayload = await catalogRequest('/Produccion/api/auth/me');
            const empleadosActivos = catalogRowsFrom(empleadosActivosPayload, ['empleados', 'empleado', 'personal', 'personales', 'data', 'rows']);
            const proyectos = catalogRowsFrom(proyectosPayload, ['proyectos', 'proyecto', 'data', 'rows']);
            const labores = catalogRowsFrom(laboresPayload, ['labores', 'labor', 'data', 'rows']);
            const empleadoOption = (row) => ({
                value: String(valueFrom(row, ['Cedula', 'cedula'])).trim(),
                label: String(valueFrom(row, ['Nombres', 'nombres', 'Nombre', 'nombre'])).trim()
            });
            catalogos.operarios = empleadosActivos
                .map(empleadoOption)
                .filter((option) => option.value);
            catalogos.proyectos = proyectos.map((row) => {
                const code = valueFrom(row, ['Codigo', 'codigo', 'Código', 'CodigoProyecto']);
                const description = valueFrom(row, ['Descripcion', 'descripcion', 'Descripción', 'description']);
                const codeAndDescription = valueFrom(row, ['CodigoDescripcion', 'codigoDescripcion', 'codigo_descripcion']);
                return {
                    value: String(code),
                    label: String(codeAndDescription || [code, description].filter(Boolean).join(' - '))
                };
            }).filter((option) => option.value);
            catalogos.labores = labores.map((row) => ({
                value: String(valueFrom(row, ['CodigoLabor', 'codigoLabor', 'codigo_labor'])),
                label: `${valueFrom(row, ['CodigoLabor', 'codigoLabor', 'codigo_labor'])} - ${valueFrom(row, ['Descripcion', 'descripcion', 'Descripción', 'description'])}`
            })).filter((option) => option.value);

            const usuario = authPayload.usuario || authPayload;
            const role = valueFrom(usuario, ['rol', 'Rol', 'role', 'rolUsuario']);
            canViewDetails = ['desarrollo'].includes(
                String(role || document.body.dataset.userRole || '').trim().toLowerCase()
            );
            const supervisorId = valueFrom(usuario, ['idEmpleado', 'IdEmpleado', 'id_empleado', 'Cedula', 'cedula']);
            const supervisorName = valueFrom(usuario, ['nombre', 'Nombre', 'Nombres', 'nombreUsuario', 'usuario', 'Usuario']);
            const matched = empleadosActivos.find((row) =>
                String(valueFrom(row, ['Cedula', 'cedula', 'idEmpleado', 'IdEmpleado', 'id_empleado'])) === String(supervisorId)
            );
            supervisorSesion = {
                id: String(supervisorId || ''),
                nombre: String(supervisorName || (matched && valueFrom(matched, ['Nombres', 'nombres', 'Nombre', 'nombre'])) || '')
            };
        }

        function renderTable(rows, loading = false) {
            table.attr('aria-busy', String(loading));
            if (tableApi) {
                tableApi.settings()[0].oLanguage.sEmptyTable = loading
                    ? 'Cargando registros de horas hombre...'
                    : 'No hay registros de horas hombre';
                tableApi.clear().rows.add(rows).draw();
                return;
            }
            const tableColumns = [
                ['Fecha', 'Fecha'],
                ['idOperario', 'Operario'],
                ['idProyecto', 'Proyecto'],
                ['idLabor', 'Labor'],
                ['tarea', 'Tareas'],
                ['Horas', 'Horas'],
                ['Notas', 'Notas']
            ];
            table.find('thead tr').html(tableColumns.map(([, label]) => $('<th>').text(label).prop('outerHTML')).join('') + '<th>Acciones</th>');
            tableApi = table.DataTable({
                data: rows,
                columns: tableColumns.map(([key]) => ({
                    data: null,
                    defaultContent: '',
                    className: key === 'Fecha' ? 'hh-date-cell' :
                        key === 'tarea' ? 'hh-uppercase-cell hh-task-cell' :
                            key === 'Notas' ? 'hh-notes-cell' :
                                ['idOperario', 'idProyecto', 'idLabor'].includes(key) ? 'hh-uppercase-cell' : '',
                    render: (_, type, row) => {
                        const rawValue = rowFieldValue(row, key);
                        if (key === 'Fecha') {
                            return type === 'display' ? String(rawValue || '').split(/[T ]/, 1)[0] : rawValue;
                        }
                        if (key === 'idOperario' || key === 'idProyecto' || key === 'idLabor') {
                            const option = optionsFor(key).find((item) => String(item.value) === String(rawValue));
                            return option ? option.label.toUpperCase() : String(rawValue || '').toUpperCase();
                        }
                        if (key === 'Horas' && type === 'display') {
                            return $('<span class="hh-hours-value">').text(rawValue || '0').prop('outerHTML');
                        }
                        if (['tarea', 'Notas'].includes(key) && type === 'display') {
                            const value = String(rawValue || '');
                            return $('<span>').attr('title', value).text(key === 'tarea' ? value.toUpperCase() : value || '—').prop('outerHTML');
                        }
                        return key === 'tarea' ? String(rawValue || '').toUpperCase() : rawValue;
                    }
                })).concat({
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: (_, __, ___, meta) => '<div class="hh-row-actions">' +
                        (canViewDetails ? '<button type="button" class="btn btn-sm btn-outline-info hh-view" data-row="' + meta.row + '">Ver</button>' : '') +
                        '<button type="button" class="btn btn-sm btn-outline-primary hh-edit" data-row="' + meta.row + '">Editar</button>' +
                        '<button type="button" class="btn btn-sm btn-outline-danger hh-delete" data-row="' + meta.row + '">Eliminar</button>' +
                        '</div>'
                }),
                dom: 'Blfrtip',
                responsive: true,
                order: [[0, 'desc']],
                pageLength: 25,
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                language: {
                    search: 'Buscar:',
                    lengthMenu: 'Mostrar _MENU_ registros',
                    info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                    infoEmpty: 'No hay registros para mostrar',
                    zeroRecords: 'No se encontraron resultados',
                    emptyTable: loading ? 'Cargando registros de horas hombre...' : 'No hay registros de horas hombre'
                },
                buttons: [{
                        extend: 'excel',
                        text: 'Excel',
                        className: 'btn-success',
                        title: 'horas-hombre',
                        exportOptions: {
                            columns: ':not(:last-child)'
                        }
                    },
                    {
                        text: 'Nuevo',
                        className: 'btn-primary',
                        action: () => openModal(null)
                    },
                    {
                        text: isMonthView ? 'Hoy' : 'Mes',
                        className: 'btn-warning',
                        action: function(event, dataTable) {
                            isMonthView = !isMonthView;
                            dataTable.button(2).text(isMonthView ? 'Hoy' : 'Mes');
                            loadTable();
                        }
                    }
                ]
            });
        }

        // Carga los registros y actualiza la tabla existente.
        function loadTable() {
            const start = isMonthView ? `${loadedDate.slice(0, 7)}-01` : loadedDate;
            request('GET', undefined, {
                fecha_inicio: start,
                fecha_fin: loadedDate
            }).then((payload) => {
                const rows = rowsFrom(payload)
                    .filter((row) => {
                        const date = String(rowFieldValue(row, 'Fecha') || '').split(/[T ]/, 1)[0];
                        return date && date >= start && date <= loadedDate;
                    })
                    .sort((first, second) => {
                        const firstDate = String(rowFieldValue(first, 'Fecha') || '').split(/[T ]/, 1)[0];
                        const secondDate = String(rowFieldValue(second, 'Fecha') || '').split(/[T ]/, 1)[0];
                        return secondDate.localeCompare(firstDate);
                    });
                renderTable(rows);
            }).catch((error) => {
                if (tableApi && tableApi.rows().count() === 0) {
                    table.attr('aria-busy', 'false');
                    tableApi.settings()[0].oLanguage.sEmptyTable = 'No fue posible cargar los registros de horas hombre.';
                    tableApi.draw();
                }
                showError(error);
            });
        }

        table.on('click', '.hh-view', function() {
            showDetails(tableApi.row(Number(this.dataset.row)).data());
        });
        table.on('click', '.hh-edit', function() {
            openModal(tableApi.row(Number(this.dataset.row)).data());
        });
        table.on('click', '.hh-delete', function() {
            const row = tableApi.row(Number(this.dataset.row)).data();
            if (!row || !row.idHorasHombre) return;
            AppAlert.confirm('¿Desea eliminar este registro?').then((confirmed) => {
                if (confirmed) request('DELETE', {
                    idHorasHombre: row.idHorasHombre
                }).then(() => {
                    AppAlert.success('Registro eliminado.');
                    loadTable();
                }).catch(showError);
            });
        });
        $('#horas-hombre-form').on('submit', function(event) {
            event.preventDefault();
            const data = Object.fromEntries(new FormData(this).entries());
            if (!data.Horas || !Number.isFinite(Number(data.Horas)) || Number(data.Horas) <= 0 || Number(data.Horas) > 9) {
                AppAlert.error('Ingrese una cantidad de horas mayor que 0 y no superior a 9.');
                return;
            }
            if (editingRow) data.idHorasHombre = editingRow.idHorasHombre;
            else data.origen = detectOrigin();
            request(editingRow ? 'PUT' : 'POST', data).then(() => {
                modal.hide();
                AppAlert.success(editingRow ? 'Registro actualizado.' : 'Registro creado.');
                loadTable();
            }).catch(showError);
        });
        renderTable([], true);
        loadTable();
        catalogosPromise = loadCatalogos();
        catalogosPromise.then(() => {
            if (tableApi) tableApi.rows().invalidate().draw();
        }).catch((error) => {
            showError(error);
        });
    })();
</script>