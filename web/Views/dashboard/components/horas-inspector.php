<style>
    #horas-inspector-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #horas-inspector-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #horas-inspector-table_wrapper .dt-buttons .dt-button + .dt-button,
    #horas-inspector-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #horas-inspector-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }
    #horas-inspector-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
    #horas-inspector-table_wrapper,
    #horas-inspector-table_wrapper .table-responsive {
        width: 100%;
        max-width: 100%;
    }
    #horas-inspector-table {
        width: 100% !important;
        min-width: 900px;
        margin-bottom: 0;
        table-layout: fixed;
    }
    #horas-inspector-table thead th {
        padding: .85rem .75rem;
        color: #495057;
        font-size: .8rem;
        font-weight: 600;
        vertical-align: middle;
        white-space: nowrap;
    }
    #horas-inspector-table tbody td {
        padding: .8rem .75rem;
        font-size: .85rem;
        vertical-align: middle;
    }
    #horas-inspector-table th:nth-child(1),
    #horas-inspector-table td:nth-child(1) {
        width: 11%;
        white-space: nowrap;
    }
    #horas-inspector-table th:nth-child(2),
    #horas-inspector-table td:nth-child(2) {
        width: 20%;
    }
    #horas-inspector-table th:nth-child(3),
    #horas-inspector-table td:nth-child(3) {
        width: 25%;
    }
    #horas-inspector-table th:nth-child(4),
    #horas-inspector-table td:nth-child(4) {
        width: 18%;
    }
    #horas-inspector-table th:nth-child(5),
    #horas-inspector-table td:nth-child(5) {
        width: 11%;
        white-space: nowrap;
    }
    #horas-inspector-table th:nth-child(6),
    #horas-inspector-table td:nth-child(6) {
        width: 15%;
        white-space: nowrap;
    }
    #horas-inspector-table tbody td:nth-child(3),
    #horas-inspector-table tbody td:nth-child(4) {
        overflow-wrap: anywhere;
    }
    #horas-inspector-table .hi-table-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .35rem;
        align-items: center;
    }
    #horas-inspector-table .hi-table-actions .btn {
        margin: 0;
    }
    #horas-inspector-fields .hi-select-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        overflow: hidden;
        height: 44px;
    }
    #horas-inspector-fields > div > input.form-control {
        height: 44px;
    }
    #horas-inspector-fields .hi-select-label {
        display: block;
        flex: 1 1 auto;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    #horas-inspector-fields .hi-select-menu {
        max-height: min(60vh, 420px);
        overflow-y: auto;
        overscroll-behavior: contain;
    }
    #horas-inspector-fields .hi-photo-preview {
        width: 100%;
        height: 112px;
        object-fit: cover;
        border-radius: .5rem .5rem 0 0;
        background: #f1f3f5;
    }
    #horas-inspector-fields .hi-photo-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: .75rem;
    }
    #horas-inspector-fields .hi-photo-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid #dee2e6;
        border-radius: .5rem;
        background: #fff;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    #horas-inspector-fields .hi-photo-card:hover {
        border-color: #adb5bd;
        box-shadow: 0 .2rem .6rem rgba(0, 0, 0, .08);
    }
    #horas-inspector-fields .hi-photo-card.is-removed {
        opacity: .58;
        border-style: dashed;
    }
    #horas-inspector-fields .hi-photo-card-body {
        display: flex;
        flex-direction: column;
        gap: .5rem;
        padding: .65rem;
    }
    #horas-inspector-fields .hi-photo-card-name {
        min-height: 2.4em;
        overflow-wrap: anywhere;
        font-size: .8rem;
        line-height: 1.2;
    }
    #horas-inspector-fields .hi-photo-card .btn {
        align-self: flex-start;
    }
    #horas-inspector-detail-fields .hi-detail-value {
        min-height: 42px;
        height: auto;
        padding: .6rem .75rem;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }
    #horas-inspector-detail-fields .hi-detail-photo {
        display: block;
        width: 100%;
        height: min(32vh, 280px);
        object-fit: contain;
        background: #212529;
    }
    #horas-inspector-detail-fields .hi-photo-carousel {
        overflow: hidden;
        border-radius: .5rem;
        background: #212529;
    }
    #horas-inspector-detail-fields .hi-photo-carousel .carousel-indicators {
        margin-bottom: 3.5rem;
    }
    #horas-inspector-detail-fields .hi-photo-carousel-caption {
        position: static;
        padding: .75rem 1rem;
        color: #fff;
        background: #212529;
    }
    #horas-inspector-detail-fields .hi-photo-carousel-caption .hi-photo-name {
        overflow-wrap: anywhere;
    }
    #horas-inspector-detail-modal .modal-content {
        max-height: calc(100vh - 2rem);
        overflow: hidden;
    }
    #horas-inspector-detail-fields {
        overflow: hidden;
    }
    #horas-inspector-detail-fields .hi-photo-carousel .carousel-control-prev,
    #horas-inspector-detail-fields .hi-photo-carousel .carousel-control-next {
        width: 12%;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Horas de inspector</h1>
    <!-- <p class="text-muted mb-0">Registre y administre las horas asociadas a inspectores, proyectos y actividades.</p> -->
</section>

<div id="horas-inspector-error" class="alert alert-danger d-none" role="alert"></div>
<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="horas-inspector-table" class="table table-striped table-hover align-middle w-100">
                <thead><tr></tr></thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="horas-inspector-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <form id="horas-inspector-form" class="modal-content">
            <div class="modal-header">
                <h2 id="horas-inspector-modal-title" class="modal-title h5">Nuevo registro de horas</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="horas-inspector-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="horas-inspector-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle de horas de inspector</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="horas-inspector-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const endpoint = '/Produccion/api/horas-inspector';
    const inspectorEndpoint = '/Produccion/api/inspectores';
    const projectsEndpoint = '/Produccion/api/parametros/proyectos';
    const activitiesEndpoint = '/Produccion/api/actividades-inspector';
    const photoUploadEndpoint = '/Produccion/api/horas-inspector/foto';
    const photoDeleteEndpoint = '/Produccion/api/horas-inspector/foto/eliminar';
    const photoMetadataEndpoint = '/Produccion/api/fotos-horas-inspector';
    const fields = [
        ['Fecha', 'Fecha', 'date', 'col-md-3'],
        ['hora_inicio', 'Hora inicio', 'time', 'col-md-3'],
        ['hora_fin', 'Hora fin', 'time', 'col-md-3'],
        ['Horas', 'Horas calculadas', 'number', 'col-md-3'],
        ['CedulaInspector', 'Inspector', 'select', 'col-md-4'],
        ['idProyecto', 'Proyecto', 'select', 'col-md-4'],
        ['Actividad', 'Actividad', 'select', 'col-md-4'],
        ['Notas', 'Notas', 'textarea', 'col-12']
    ];
    const aliases = {
        Fecha: ['Fecha', 'fecha'],
        hora_inicio: ['hora_inicio', 'horaInicio', 'HoraInicio'],
        hora_fin: ['hora_fin', 'horaFin', 'HoraFin'],
        CedulaInspector: ['CedulaInspector', 'cedula_inspector', 'Cedula', 'cedula'],
        idProyecto: ['idProyecto', 'IdProyecto', 'id_proyecto'],
        Actividad: ['Actividad', 'actividad'],
        Horas: ['Horas', 'horas'],
        Notas: ['Notas', 'notas', 'Observaciones', 'observaciones']
    };
    const table = $('#horas-inspector-table');
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('horas-inspector-modal'));
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('horas-inspector-detail-modal'));
    let tableApi;
    let rows = [];
    let editingRow = null;
    let catalogos = { inspectores: [], proyectos: [], actividades: [] };
    let catalogosPromise = null;
    let inspectorLabels = new Map();
    let projectLabels = new Map();
    let activityLabels = new Map();
    let selectedPhotos = [];
    let photoPreviewUrls = [];
    let existingPhotos = [];
    let photosMarkedForDeletion = new Set();

    const normalize = (key) => String(key).toLowerCase().replace(/[^a-z0-9]/g, '');
    const getValue = (row, key) => {
        const candidates = aliases[key] || [key];
        const actual = Object.keys(row || {}).find((name) => candidates.some((candidate) => normalize(candidate) === normalize(name)));
        return actual ? row[actual] : '';
    };
    const idKey = (row) => Object.keys(row || {}).find((key) =>
        /^id/i.test(key) && /horas.?inspector/i.test(key) && row[key] !== null && row[key] !== ''
    );
    const rowId = (row) => {
        const key = idKey(row);
        return key ? row[key] : null;
    };
    const rowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        for (const key of ['horas_inspector', 'horasInspector', 'registros', 'data', 'rows']) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        return [];
    };
    const message = (payload) => payload && (payload.message || payload.error) || 'La operación no pudo completarse.';
    const catalogRowsFrom = (payload, keys) => {
        if (Array.isArray(payload)) return payload;
        for (const key of keys) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        return [];
    };
    const valueFrom = (row, keys) => {
        const key = keys.find((candidate) => row && row[candidate] !== undefined && row[candidate] !== null);
        return key ? row[key] : '';
    };
    const request = async (method, body) => {
        const response = await fetch(endpoint, {
            method,
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
            body: body ? JSON.stringify(body) : undefined
        });
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false) throw new Error(message(payload));
        return payload;
    };
    const deleteLocalPhoto = (photo) => {
        const path = photoPath(photo);
        if (!/^uploads\/inspector\/horas-inspector-[a-f0-9]+\.(?:jpg|png|webp)$/i.test(path)) {
            throw new Error('La ruta de la imagen no es válida para eliminarla del servidor.');
        }
        return jsonRequest(photoDeleteEndpoint, 'POST', { RutaArchivo: path });
    };
    const photoMetadataRequest = async (id) => {
        const query = new URLSearchParams({ idHorasInspector: String(id) });
        const response = await fetch(`${photoMetadataEndpoint}?${query}`, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        });
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false) throw new Error(message(payload));
        return payload;
    };
    const jsonRequest = async (url, method, body) => {
        const response = await fetch(url, {
            method,
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false) throw new Error(message(payload));
        return payload;
    };
    const safeText = (value) => $('<span>').text(value == null || value === '' ? '—' : String(value)).prop('outerHTML');
    const dateOnly = (value) => String(value || '').split(/[T ]/, 1)[0];
    const timeOnly = (value) => {
        const time = String(value || '').split(/[T ]/, 1)[0];
        return /^\d{2}:\d{2}/.test(time) ? time.slice(0, 5) : '';
    };
    const hoursBetween = (start, end) => {
        if (!/^(?:[01]\d|2[0-3]):[0-5]\d$/.test(start) || !/^(?:[01]\d|2[0-3]):[0-5]\d$/.test(end)) {
            return null;
        }
        const [startHour, startMinute] = start.split(':').map(Number);
        const [endHour, endMinute] = end.split(':').map(Number);
        const startTotal = startHour * 60 + startMinute;
        let endTotal = endHour * 60 + endMinute;
        if (endTotal < startTotal) endTotal += 24 * 60;
        const duration = endTotal - startTotal;
        return duration > 0 ? Number((duration / 60).toFixed(2)) : null;
    };
    const formattedHours = (value) => {
        const hours = Number(value);
        return Number.isFinite(hours) && hours > 0 ? String(Number(hours.toFixed(2))) : '—';
    };
    const today = () => {
        const date = new Date();
        return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
    };
    const showError = (error) => AppAlert.error(error.message);
    const catalogRequest = async (url) => {
        const response = await fetch(url, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        });
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false) throw new Error(message(payload));
        return payload;
    };
    const clearPhotoPreviews = () => {
        photoPreviewUrls.forEach((url) => URL.revokeObjectURL(url));
        photoPreviewUrls = [];
        selectedPhotos = [];
        existingPhotos = [];
        photosMarkedForDeletion = new Set();
    };
    const photoKey = (photo) => {
        const idKey = Object.keys(photo || {}).find((key) =>
            /^id/i.test(key) && /foto/i.test(key) && photo[key] !== null && photo[key] !== ''
        );
        return idKey ? `${idKey}:${photo[idKey]}` : String(valueFrom(photo, ['RutaArchivo', 'rutaArchivo', 'ruta_archivo']));
    };
    const photoPath = (photo) => String(valueFrom(photo, ['RutaArchivo', 'rutaArchivo', 'ruta_archivo']) || '');
    const renderPhotoCard = ({ imageUrl, name, size, removed, onRemove, onUndo }) => {
        const card = $('<div class="hi-photo-card">').toggleClass('is-removed', removed);
        const body = $('<div class="hi-photo-card-body">');
        card.append(
            $('<img>', { class: 'hi-photo-preview', src: imageUrl, alt: name, loading: 'lazy' }),
            body.append(
                $('<div class="hi-photo-card-name">').text(name),
                $('<div class="small text-muted">').text(size || (removed ? 'Se eliminará al guardar' : ''))
            )
        );
        if (removed) {
            body.append($('<button>', {
                type: 'button',
                class: 'btn btn-sm btn-outline-secondary',
                text: 'Restaurar'
            }).on('click', onUndo));
        } else {
            body.append($('<button>', {
                type: 'button',
                class: 'btn btn-sm btn-outline-danger',
                text: 'Quitar'
            }).on('click', onRemove));
        }
        return card;
    };
    const renderPhotoPreviews = (container) => {
        container.empty();
        existingPhotos.forEach((photo) => {
            const key = photoKey(photo);
            const removed = photosMarkedForDeletion.has(key);
            const path = photoPath(photo);
            if (!/^uploads\/inspector\/horas-inspector-[a-f0-9]+\.(?:jpg|png|webp)$/i.test(path)) return;
            container.append(renderPhotoCard({
                imageUrl: `/Produccion/${path}`,
                name: String(valueFrom(photo, ['NombreOriginal', 'nombreOriginal', 'nombre_original']) || 'Imagen'),
                removed,
                onRemove: () => {
                    photosMarkedForDeletion.add(key);
                    renderPhotoPreviews(container);
                },
                onUndo: () => {
                    photosMarkedForDeletion.delete(key);
                    renderPhotoPreviews(container);
                }
            }));
        });
        selectedPhotos.forEach((selection, index) => {
            container.append(renderPhotoCard({
                imageUrl: selection.previewUrl,
                name: selection.file.name,
                size: `${Math.ceil(selection.file.size / 1024)} KB · Nueva`,
                onRemove: () => {
                    URL.revokeObjectURL(selection.previewUrl);
                    photoPreviewUrls = photoPreviewUrls.filter((url) => url !== selection.previewUrl);
                    selectedPhotos.splice(index, 1);
                    renderPhotoPreviews(container);
                }
            }));
        });
        container.closest('.col-12').find('.hi-photo-count')
            .text(`${existingPhotos.length - photosMarkedForDeletion.size + selectedPhotos.length} de 10 fotos`);
    };
    const uploadInspectorPhoto = async (file) => {
        const formData = new FormData();
        formData.append('Foto', file, file.name);
        const response = await fetch(photoUploadEndpoint, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { Accept: 'application/json' },
            body: formData
        });
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false || !payload.foto) {
            throw new Error(message(payload));
        }
        return payload.foto;
    };
    const findInspectorRecordId = (payload) => {
        const pending = [payload];
        while (pending.length) {
            const value = pending.pop();
            if (!value || typeof value !== 'object') continue;
            if (Array.isArray(value)) {
                pending.push(...value);
                continue;
            }
            const key = Object.keys(value).find((candidate) => normalize(candidate) === 'idhorasinspector');
            if (key && value[key] !== null && value[key] !== '') return value[key];
            pending.push(...Object.values(value).filter((entry) => entry && typeof entry === 'object'));
        }
        return null;
    };
    const findCreatedInspectorRecordId = async (payload, data) => {
        const responseId = findInspectorRecordId(payload);
        if (responseId !== null) return responseId;

        const currentRows = rowsFrom(await request('GET'));
        const matches = currentRows.filter((row) =>
            String(getValue(row, 'Fecha')).slice(0, 10) === data.Fecha
            && String(getValue(row, 'CedulaInspector')) === String(data.CedulaInspector)
            && String(getValue(row, 'idProyecto')) === data.idProyecto
            && String(getValue(row, 'Actividad')) === data.Actividad
            && timeOnly(getValue(row, 'hora_inicio')) === data.hora_inicio
            && timeOnly(getValue(row, 'hora_fin')) === data.hora_fin
            && Number(getValue(row, 'Horas')) === data.Horas
        );
        if (matches.length !== 1) return null;
        const key = idKey(matches[0]);
        return key ? matches[0][key] : null;
    };

    async function fetchCatalogos() {
        const inspectoresPayload = await catalogRequest(inspectorEndpoint);
        catalogos.inspectores = catalogRowsFrom(inspectoresPayload, ['inspectores', 'inspector', 'data', 'rows'])
            .map((row) => ({
                value: String(valueFrom(row, ['Cedula', 'cedula'])),
                label: String(valueFrom(row, ['Nombre', 'nombre', 'Nombres', 'nombres'])).trim()
            }))
            .filter((option) => option.value && option.label);

        const proyectosPayload = await catalogRequest(projectsEndpoint);
        catalogos.proyectos = catalogRowsFrom(proyectosPayload, ['proyectos', 'proyecto', 'data', 'rows'])
            .map((row) => {
                const code = valueFrom(row, ['Codigo', 'codigo', 'Código', 'CodigoProyecto', 'idProyecto']);
                const description = valueFrom(row, ['Descripcion', 'descripcion', 'Descripción', 'description', 'Nombre', 'nombre']);
                const codeAndDescription = valueFrom(row, ['CodigoDescripcion', 'codigoDescripcion', 'codigo_descripcion']);
                return {
                    value: String(code),
                    label: String(codeAndDescription || [code, description].filter(Boolean).join(' - '))
                };
            })
            .filter((option) => option.value && option.label);

        const actividadesPayload = await catalogRequest(activitiesEndpoint);
        catalogos.actividades = catalogRowsFrom(actividadesPayload, [
            'actividades_inspector',
            'actividadesInspector',
            'actividades',
            'data',
            'rows'
        ]).map((row) => ({
            value: String(valueFrom(row, ['Actividad', 'actividad'])),
            label: String(valueFrom(row, ['Descripcion', 'Descripción', 'description'])).trim()
        })).filter((option) => option.value && option.label);
        inspectorLabels = new Map(catalogos.inspectores.map((option) => [option.value, option.label]));
        projectLabels = new Map(catalogos.proyectos.map((option) => [option.value, option.label]));
        activityLabels = new Map(catalogos.actividades.map((option) => [option.value, option.label]));
    }

    function loadCatalogos() {
        if (!catalogosPromise) {
            catalogosPromise = fetchCatalogos().catch((error) => {
                catalogosPromise = null;
                throw error;
            });
        }
        return catalogosPromise;
    }

    function createSelect(key, label, value, options, width = 'col-md-6') {
        const selectedValue = String(value == null ? '' : value);
        const selectedOption = options.find((option) => option.value === selectedValue);
        const hidden = $('<input>', { type: 'hidden', name: key }).val(selectedValue);
        const toggleLabel = $('<span class="hi-select-label">')
            .text(selectedOption ? selectedOption.label : 'Seleccione...');
        const toggle = $('<button>', {
            type: 'button',
            class: 'btn btn-outline-secondary dropdown-toggle w-100 text-start hi-select-toggle',
            'data-bs-toggle': 'dropdown',
            'aria-expanded': 'false'
        }).append(toggleLabel);
        const menu = $('<div class="dropdown-menu w-100 p-2 hi-select-menu">');
        const search = $('<input>', {
            class: 'form-control form-control-sm mb-2',
            type: 'search',
            placeholder: 'Buscar...',
            'aria-label': `Buscar ${label.toLowerCase()}`
        });
        const optionList = $('<div>');
        const renderOptions = (term) => {
            optionList.empty();
            const normalizedTerm = String(term || '').toLowerCase().trim();
            options.filter((option) =>
                !normalizedTerm ||
                option.label.toLowerCase().includes(normalizedTerm) ||
                option.value.toLowerCase().includes(normalizedTerm)
            ).forEach((option) => {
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
        search.on('input', function () { renderOptions(this.value); });
        menu.append(search, optionList);
        renderOptions('');
        return $('<div>').addClass(width)
            .append($('<label class="form-label">').text(label))
            .append($('<div class="dropdown">').append(toggle, menu))
            .append(hidden);
    }

    const optionLabel = (options, value) => {
        const match = options.find((option) => option.value === String(value == null ? '' : value));
        return match ? match.label : value;
    };

    const photoRowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        for (const key of ['fotos_horas_inspector', 'fotosHorasInspector', 'fotos', 'data', 'rows']) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        if (payload && typeof payload === 'object' && valueFrom(payload, ['RutaArchivo', 'rutaArchivo', 'ruta_archivo'])) {
            return [payload];
        }
        return [];
    };

    async function showDetails(row) {
        const inspector = getValue(row, 'CedulaInspector');
        const project = getValue(row, 'idProyecto');
        const activity = getValue(row, 'Actividad');
        const isoDate = dateOnly(getValue(row, 'Fecha'));
        const [year, month, day] = isoDate.split('-');
        const details = [
            ['Fecha', isoDate ? `${day}/${month}/${year}` : '—', 'col-md-6'],
            ['Inspector', optionLabel(catalogos.inspectores, inspector), 'col-md-6'],
            ['Proyecto', optionLabel(catalogos.proyectos, project), 'col-md-6'],
            ['Actividad', optionLabel(catalogos.actividades, activity), 'col-md-6'],
            ['Hora inicio', timeOnly(getValue(row, 'hora_inicio')) || '—', 'col-md-4'],
            ['Hora fin', timeOnly(getValue(row, 'hora_fin')) || '—', 'col-md-4'],
            ['Horas calculadas', formattedHours(getValue(row, 'Horas')), 'col-md-4'],
            ['Notas', getValue(row, 'Notas'), 'col-12']
        ];
        const container = $('#horas-inspector-detail-fields').empty();
        details.forEach(([label, value, columnClass]) => {
            $('<div>').addClass(columnClass)
                .append($('<label class="form-label fw-semibold mb-1">').text(label))
                .append($('<div class="form-control bg-light hi-detail-value">').text(
                    value === null || value === undefined || value === '' ? '—' : String(value)
                ))
                .appendTo(container);
        });
        const photosSection = $('<div class="col-12">')
            .append($('<label class="form-label fw-semibold mb-1">').text('Imágenes'))
            .append($('<div class="text-muted small">').text('Cargando imágenes...'))
            .appendTo(container);
        detailModal.show();
        const recordIdKey = idKey(row);
        if (!recordIdKey) {
            photosSection.find('.text-muted').text('No hay un identificador para consultar las imágenes de este registro.');
            return;
        }
        try {
            const photoPayload = await photoMetadataRequest(row[recordIdKey]);
            const photos = photoRowsFrom(photoPayload);
            photosSection.empty().append($('<label class="form-label fw-semibold mb-1">').text('Imágenes'));
            if (!photos.length) {
                photosSection.append($('<p class="text-muted mb-0">').text('Este registro no tiene imágenes.'));
                return;
            }
            const carouselId = 'horas-inspector-photo-carousel';
            const carousel = $('<div>', {
                id: carouselId,
                class: 'carousel slide hi-photo-carousel',
                'data-bs-interval': 'false'
            });
            const indicators = $('<div class="carousel-indicators">');
            const slides = $('<div class="carousel-inner">');
            const captions = [];
            photos.forEach((photo) => {
                const path = String(valueFrom(photo, ['RutaArchivo', 'rutaArchivo', 'ruta_archivo']) || '');
                if (!/^uploads\/inspector\/horas-inspector-[a-f0-9]+\.(?:jpg|png|webp)$/i.test(path)) return;
                const photoUrl = `/Produccion/${path}`;
                const name = String(valueFrom(photo, ['NombreOriginal', 'nombreOriginal', 'nombre_original']) || 'Ver imagen');
                const slideIndex = captions.length;
                captions.push(name);
                indicators.append($('<button>', {
                    type: 'button',
                    'data-bs-target': `#${carouselId}`,
                    'data-bs-slide-to': slideIndex,
                    'aria-label': `Ver imagen ${slideIndex + 1}: ${name}`,
                    class: slideIndex === 0 ? 'active' : '',
                    'aria-current': slideIndex === 0 ? 'true' : undefined
                }));
                const link = $('<a>', {
                    class: 'd-block',
                    href: photoUrl,
                    target: '_blank',
                    rel: 'noopener noreferrer',
                    title: 'Abrir imagen en una pestaña nueva'
                }).append(
                    $('<img>', { class: 'hi-detail-photo', src: photoUrl, alt: name, loading: 'lazy' })
                );
                slides.append($('<div>', {
                    class: `carousel-item${slideIndex === 0 ? ' active' : ''}`
                }).append(link));
            });
            if (!captions.length) {
                photosSection.append($('<p class="text-muted mb-0">').text('No se encontraron rutas de imagen válidas.'));
                return;
            }
            const caption = $('<div class="hi-photo-carousel-caption d-flex justify-content-between align-items-center gap-3">')
                .append($('<span class="hi-photo-name">').text(captions[0]))
                .append($('<span class="hi-photo-count text-nowrap">').text(`1 de ${captions.length}`));
            carousel.append(slides);
            if (captions.length > 1) {
                carousel.append(
                    indicators,
                    $('<button>', {
                        class: 'carousel-control-prev',
                        type: 'button',
                        'data-bs-target': `#${carouselId}`,
                        'data-bs-slide': 'prev',
                        'aria-label': 'Imagen anterior'
                    }).append(
                        $('<span class="carousel-control-prev-icon" aria-hidden="true">'),
                        $('<span class="visually-hidden">').text('Anterior')
                    ),
                    $('<button>', {
                        class: 'carousel-control-next',
                        type: 'button',
                        'data-bs-target': `#${carouselId}`,
                        'data-bs-slide': 'next',
                        'aria-label': 'Imagen siguiente'
                    }).append(
                        $('<span class="carousel-control-next-icon" aria-hidden="true">'),
                        $('<span class="visually-hidden">').text('Siguiente')
                    )
                );
            }
            carousel.append(caption);
            photosSection.append(carousel);
            carousel[0].addEventListener('slid.bs.carousel', (event) => {
                const activeIndex = Array.from(slides[0].children).indexOf(event.relatedTarget);
                caption.find('.hi-photo-name').text(captions[activeIndex]);
                caption.find('.hi-photo-count').text(`${activeIndex + 1} de ${captions.length}`);
            });
            bootstrap.Carousel.getOrCreateInstance(carousel[0], { interval: false, wrap: true });
        } catch (error) {
            photosSection.empty()
                .append($('<label class="form-label fw-semibold mb-1">').text('Imágenes'))
                .append($('<p class="text-danger mb-0">').text(`No fue posible cargar las imágenes: ${error.message}`));
        }
    }

    function renderTable(data) {
        rows = data;
        const columns = [
            ['Fecha', 'Fecha'],
            ['CedulaInspector', 'Inspector'],
            ['idProyecto', 'Proyecto'],
            ['Actividad', 'Actividad'],
            ['Horas', 'Horas calculadas']
        ];
        if (tableApi) {
            tableApi.clear().rows.add(rows).draw();
            return;
        }
        $('#horas-inspector-table thead tr').html(columns.map(([, label]) => $('<th>').text(label).prop('outerHTML')).join('') + '<th>Acciones</th>');
        tableApi = table.DataTable({
            data: rows,
            deferRender: true,
            columns: columns.map(([key]) => ({
                data: null,
                defaultContent: '',
                render: (_, type, row) => {
                    const value = getValue(row, key);
                    if (key === 'Fecha') {
                        const isoDate = dateOnly(value);
                        if (type !== 'display' || !isoDate) return isoDate;
                        const [year, month, day] = isoDate.split('-');
                        return safeText(`${day}/${month}/${year}`);
                    }
                    if (key === 'hora_inicio' || key === 'hora_fin') {
                        const time = timeOnly(value);
                        return type === 'display' ? safeText(time || '—') : time;
                    }
                    if (key === 'Horas') return type === 'display' ? safeText(formattedHours(value)) : Number(value) || 0;
                    if (key === 'CedulaInspector') return safeText(inspectorLabels.get(String(value)) || value);
                    if (key === 'idProyecto') return safeText(projectLabels.get(String(value)) || value);
                    if (key === 'Actividad') return safeText(activityLabels.get(String(value)) || value);
                    return safeText(value);
                }
            })).concat({
                data: null,
                orderable: false,
                searchable: false,
                render: (_, __, ___, meta) =>
                    `<div class="hi-table-actions">` +
                    `<button type="button" class="btn btn-sm btn-outline-info horas-inspector-view" data-row="${meta.row}">Ver</button>` +
                    `<button type="button" class="btn btn-sm btn-outline-primary horas-inspector-edit" data-row="${meta.row}">Editar</button>` +
                    `<button type="button" class="btn btn-sm btn-outline-danger horas-inspector-delete" data-row="${meta.row}">Eliminar</button>` +
                    `</div>`
            }),
            dom: 'Blfrtip',
            buttons: [
                { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'horas_inspector', exportOptions: { columns: ':not(:last-child)' } },
                { text: 'Nuevo registro', className: 'btn-primary', action: () => openForm(null) }
            ],
            responsive: true,
            order: [[0, 'desc']],
            pageLength: 25,
            language: { search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros', emptyTable: 'Cargando registros de horas de inspector...' }
        });
    }

    async function load() {
        table.attr('aria-busy', 'true');
        try {
            const payload = await request('GET');
            renderTable(rowsFrom(payload));
            table.attr('aria-busy', 'false');
            tableApi.settings()[0].oLanguage.sEmptyTable = 'No hay registros de horas de inspector.';
            if (tableApi.rows().count() === 0) tableApi.draw(false);
            $('#horas-inspector-error').addClass('d-none').empty();
        } catch (error) {
            table.attr('aria-busy', 'false');
            if (tableApi && tableApi.rows().count() === 0) {
                tableApi.settings()[0].oLanguage.sEmptyTable = 'No fue posible cargar los registros de horas de inspector.';
                tableApi.draw(false);
            }
            showError(error);
            return;
        }

        try {
            await loadCatalogos();
            if (tableApi) tableApi.rows().invalidate().draw(false);
        } catch (error) {
            showError(error);
        }
    }

    async function openForm(row) {
        try {
            await loadCatalogos();
            if (row) {
                const recordIdKey = idKey(row);
                if (!recordIdKey) throw new Error('No se encontró el identificador del registro para cargar sus fotos.');
                existingPhotos = photoRowsFrom(await photoMetadataRequest(row[recordIdKey]));
            }
        } catch (error) {
            showError(error);
            return;
        }
        photoPreviewUrls.forEach((url) => URL.revokeObjectURL(url));
        photoPreviewUrls = [];
        selectedPhotos = [];
        photosMarkedForDeletion = new Set();
        if (!row) existingPhotos = [];
        editingRow = row;
        const legacyRecordWithoutTimes = Boolean(
            row && !timeOnly(getValue(row, 'hora_inicio')) && !timeOnly(getValue(row, 'hora_fin'))
        );
        $('#horas-inspector-modal-title').text(row ? 'Editar registro de horas' : 'Nuevo registro de horas');
        const container = $('#horas-inspector-fields').empty();
        const timeInputs = {};
        let hoursInput;
        let photoPreviewContainer;
        fields.forEach(([key, label, type, width]) => {
            let value = row ? getValue(row, key) : (key === 'Fecha' ? today() : '');
            if (type === 'date' && row) value = dateOnly(value);
            if (type === 'time') value = timeOnly(value);
            if (type === 'textarea') {
                const notesField = $('<div class="col-12">').append(
                    $('<label class="form-label">').text(label),
                    $('<textarea>', { class: 'form-control', name: key, rows: 3 }).val(value == null ? '' : String(value))
                );
                container.append(notesField);
                if (key === 'Notas') {
                    const uploadInput = $('<input>', {
                        class: 'form-control',
                        type: 'file',
                        accept: 'image/jpeg,image/png,image/webp',
                        multiple: true
                    });
                    photoPreviewContainer = $('<div class="hi-photo-list mt-3">');
                    const currentPhotoCount = () => existingPhotos.length - photosMarkedForDeletion.size;
                    const photoSection = $('<div class="col-12">').append(
                        $('<label class="form-label fw-semibold">').text(row ? 'Administrar fotos' : 'Agregar fotos'),
                        uploadInput,
                        $('<div class="form-text">').text(''),
                        $('<div class="small text-muted mt-2 hi-photo-count">'),
                        photoPreviewContainer
                    );
                    uploadInput.on('change', function () {
                        const files = Array.from(this.files || []);
                        const invalidFile = files.find((file) =>
                            !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)
                            || file.size <= 0
                            || file.size > 10 * 1024 * 1024
                        );
                        if (invalidFile) {
                            this.value = '';
                            AppAlert.error('Cada foto debe ser JPG, PNG o WebP y pesar máximo 10 MB.');
                            return;
                        }
                        if (currentPhotoCount() + selectedPhotos.length + files.length > 10) {
                            this.value = '';
                            AppAlert.error('Puedes conservar máximo 10 fotos por registro.');
                            return;
                        }
                        files.forEach((file) => {
                            const previewUrl = URL.createObjectURL(file);
                            photoPreviewUrls.push(previewUrl);
                            selectedPhotos.push({ file, previewUrl });
                        });
                        this.value = '';
                        renderPhotoPreviews(photoPreviewContainer);
                        photoSection.find('.hi-photo-count').text(`${currentPhotoCount() + selectedPhotos.length} de 10 fotos`);
                    });
                    photoSection.find('.hi-photo-count').text(`${currentPhotoCount()} de 10 fotos`);
                    container.append(photoSection);
                    renderPhotoPreviews(photoPreviewContainer);
                }
                return;
            }
            if (type === 'select') {
                const options = key === 'CedulaInspector'
                    ? catalogos.inspectores
                    : key === 'idProyecto'
                        ? catalogos.proyectos
                        : catalogos.actividades;
                const select = createSelect(key, label, value, options, width);
                container.append(select);
                return;
            }
            if (key === 'Horas') {
                const storedValue = value == null ? '' : String(value);
                const start = timeOnly(getValue(row, 'hora_inicio'));
                const end = timeOnly(getValue(row, 'hora_fin'));
                const calculated = hoursBetween(start, end);
                hoursInput = $('<input>', {
                    class: 'form-control',
                    name: key,
                    type: 'number',
                    step: '0.01',
                    readonly: true,
                    'aria-label': 'Horas calculadas automáticamente'
                }).val(calculated === null ? (start || end ? '' : storedValue) : String(calculated));
                container.append($('<div>').addClass(width).append(
                    $('<label class="form-label">').text(label),
                    hoursInput,
                    $('<div class="form-text">').text()
                ));
                return;
            }
            const input = $('<input>', {
                class: 'form-control',
                name: key,
                type,
                required: ['Fecha', 'CedulaInspector'].includes(key)
            }).val(value == null ? '' : String(value));
            if (type === 'time') timeInputs[key] = input;
            container.append($('<div>').addClass(width).append($('<label class="form-label">').text(label), input));
        });
        const updateCalculatedHours = () => {
            const start = String(timeInputs.hora_inicio.val() || '');
            const end = String(timeInputs.hora_fin.val() || '');
            const calculated = hoursBetween(start, end);
            hoursInput.val(calculated === null
                ? (legacyRecordWithoutTimes && !start && !end ? String(getValue(row, 'Horas') || '') : '')
                : String(calculated));
        };
        Object.values(timeInputs).forEach((input) => input.on('input change', updateCalculatedHours));
        modal.show();
    }

    async function savePhotoChanges(idHorasInspector) {
        const errors = [];
        for (const photo of existingPhotos) {
            if (!photosMarkedForDeletion.has(photoKey(photo))) continue;
            try {
                await jsonRequest(photoMetadataEndpoint, 'DELETE', photo);
                await deleteLocalPhoto(photo);
            } catch (error) {
                errors.push(`No fue posible eliminar ${valueFrom(photo, ['NombreOriginal', 'nombreOriginal', 'nombre_original']) || 'una foto'}: ${error.message}`);
            }
        }

        const uploadedPhotos = [];
        for (const selection of selectedPhotos) {
            try {
                uploadedPhotos.push(await uploadInspectorPhoto(selection.file));
            } catch (error) {
                errors.push(`${selection.file.name}: ${error instanceof Error ? error.message : 'No fue posible subir la foto.'}`);
            }
        }
        if (uploadedPhotos.length) {
            try {
                await jsonRequest(photoMetadataEndpoint, 'POST', {
                    idHorasInspector,
                    fotos: uploadedPhotos
                });
            } catch (error) {
                errors.push(`Las fotos se subieron, pero no fue posible asociarlas al registro: ${error.message}`);
            }
        }
        if (errors.length) {
            const completed = uploadedPhotos.length;
            throw new Error(
                `${completed ? `Se aplicaron ${completed} cambio(s) en las fotos. ` : ''}${errors.join(' ')}`
            );
        }
    }

    table.on('click', '.horas-inspector-view', function () {
        const row = rows[Number(this.dataset.row)];
        if (row) showDetails(row);
    });
    table.on('click', '.horas-inspector-edit', function () {
        openForm(rows[Number(this.dataset.row)]);
    });
    table.on('click', '.horas-inspector-delete', function () {
        const row = rows[Number(this.dataset.row)];
        if (!row) return;
        const key = idKey(row);
        AppAlert.confirm('¿Desea eliminar este registro de horas?').then((confirmed) => {
            if (!confirmed) return;
            (async () => {
                const photos = key ? photoRowsFrom(await photoMetadataRequest(row[key])) : [];
                await request('DELETE', key ? { [key]: row[key] } : row);
                const cleanupErrors = [];
                for (const photo of photos) {
                    try {
                        await deleteLocalPhoto(photo);
                    } catch (error) {
                        cleanupErrors.push(error instanceof Error ? error.message : 'No fue posible eliminar una imagen del servidor.');
                    }
                }
                if (cleanupErrors.length) {
                    AppAlert.error(`El registro se eliminó, pero no se pudieron borrar todas las imágenes del servidor. ${cleanupErrors.join(' ')}`);
                } else {
                    AppAlert.success('Registro eliminado.');
                }
                load();
            })().catch(showError);
        });
    });
    $('#horas-inspector-form').on('submit', function (event) {
        event.preventDefault();
        const formData = new FormData(this);
        const cedulaInspector = Number(formData.get('CedulaInspector'));
        const idProyecto = String(formData.get('idProyecto') || '').trim();
        const actividad = String(formData.get('Actividad') || '').trim();
        const horaInicio = String(formData.get('hora_inicio') || '');
        const horaFin = String(formData.get('hora_fin') || '');
        const calculatedHours = hoursBetween(horaInicio, horaFin);
        const isLegacyRecordWithoutTimes = Boolean(
            editingRow
            && !timeOnly(getValue(editingRow, 'hora_inicio'))
            && !timeOnly(getValue(editingRow, 'hora_fin'))
            && !horaInicio
            && !horaFin
        );
        const horas = calculatedHours === null && isLegacyRecordWithoutTimes
            ? Number(getValue(editingRow, 'Horas'))
            : calculatedHours;
        if (!Number.isInteger(cedulaInspector) || cedulaInspector <= 0) {
            showError(new Error('Seleccione un inspector válido.'));
            return;
        }
        if (!idProyecto) {
            showError(new Error('Seleccione un proyecto.'));
            return;
        }
        if (!actividad) {
            showError(new Error('Ingrese la actividad realizada.'));
            return;
        }
        if ((!horaInicio || !horaFin) && !isLegacyRecordWithoutTimes) {
            showError(new Error('Ingrese la hora de inicio y la hora de fin para calcular las horas.'));
            return;
        }
        if (horaInicio && horaFin && calculatedHours === null) {
            showError(new Error('La hora de fin debe ser distinta a la hora de inicio.'));
            return;
        }
        if (!Number.isFinite(horas) || horas <= 0) {
            showError(new Error('La duración calculada debe ser mayor que cero.'));
            return;
        }
        if (horas > 9) {
            showError(new Error('La duración calculada no puede superar 9 horas.'));
            return;
        }
        const data = {
            Fecha: String(formData.get('Fecha') || ''),
            hora_inicio: horaInicio ? `${horaInicio}:00` : null,
            hora_fin: horaFin ? `${horaFin}:00` : null,
            CedulaInspector: cedulaInspector,
            idProyecto,
            Actividad: actividad,
            Horas: horas,
            Notas: String(formData.get('Notas') || '').trim() || null
        };
        const body = editingRow ? Object.assign({}, editingRow, data) : data;
        const submitButton = this.querySelector('button[type="submit"]');
        if (submitButton) submitButton.disabled = true;
        let recordCreated = false;
        let recordSaved = false;
        (async () => {
            try {
                const result = await request(editingRow ? 'PUT' : 'POST', body);
                recordCreated = !editingRow;
                recordSaved = true;
                if (selectedPhotos.length || photosMarkedForDeletion.size) {
                    const idHorasInspector = editingRow
                        ? rowId(editingRow)
                        : await findCreatedInspectorRecordId(result, data);
                    if (idHorasInspector === null || idHorasInspector === '') {
                        throw new Error('El registro se guardó, pero no se pudo identificar para actualizar sus fotos.');
                    }
                    await savePhotoChanges(idHorasInspector);
                }
                modal.hide();
                AppAlert.success(editingRow ? 'Registro actualizado.' : 'Registro creado.');
                clearPhotoPreviews();
                load();
            } catch (error) {
                if (recordSaved) {
                    modal.hide();
                    clearPhotoPreviews();
                    load();
                    AppAlert.error(`El registro se ${recordCreated ? 'creó' : 'actualizó'}, pero no fue posible completar los cambios de fotos: ${error instanceof Error ? error.message : 'Error inesperado.'}`);
                } else {
                    showError(error);
                }
            } finally {
                if (submitButton) submitButton.disabled = false;
            }
        })();
    });
    renderTable([]);
    load();
})();
</script>
