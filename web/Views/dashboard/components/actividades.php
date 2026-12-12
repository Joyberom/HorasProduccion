<?php

declare(strict_types=1);

?>
<style>
    #catalogo-actividades-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #catalogo-actividades-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #catalogo-actividades-table_wrapper .dt-buttons .dt-button + .dt-button,
    #catalogo-actividades-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #catalogo-actividades-table_wrapper .dt-buttons { gap: .35rem !important; }
    #catalogo-actividades-table_wrapper .dt-buttons > .btn-group { display: contents !important; }
</style>

<section class="page-header">
    <h1 class="mb-1">Actividades</h1>
</section>

<div id="catalogo-actividades-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card mt-3">
    <div class="card-body">
        <div class="table-responsive">
            <table id="catalogo-actividades-table" class="table table-striped table-hover w-100">
                <thead><tr><th>Acciones</th></tr></thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="catalogo-actividades-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle de actividad</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="catalogo-actividades-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="catalogo-actividades-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="catalogo-actividades-form" class="modal-content">
            <div class="modal-header">
                <h2 id="catalogo-actividades-form-title" class="modal-title h5">Nueva actividad</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="catalogo-actividades-form-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    'use strict';

    const endpoint = '/Produccion/api/catalogo-actividades';
    const table = $('#catalogo-actividades-table');
    const form = document.getElementById('catalogo-actividades-form');
    const formFields = document.getElementById('catalogo-actividades-form-fields');
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('catalogo-actividades-form-modal'));
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('catalogo-actividades-detail-modal'));
    const detailFields = document.getElementById('catalogo-actividades-detail-fields');
    const errorBox = document.getElementById('catalogo-actividades-error');
    const currentRole = String(document.body.dataset.userRole || localStorage.getItem('rol') || localStorage.getItem('role') || '').trim();
    const canViewDetails = currentRole.toLowerCase() !== 'supervisor';
    const defaultFields = ['Actividad', 'Descripcion', 'Activo', 'UltimaActualizacion'];
    let fields = defaultFields;
    let tableApi;
    let editingRow = null;
    let rows = [];
    let formFieldKeys = [];

    const normalize = (value) => String(value).toLowerCase().replace(/[^a-z0-9]/g, '');
    const valueFrom = (row, aliases) => {
        const keys = aliases.map(normalize);
        const key = Object.keys(row || {}).find((candidate) => keys.includes(normalize(candidate)));
        return key === undefined ? '' : row[key];
    };
    const labelFor = (key) => key
        .replace(/([a-z0-9])([A-Z])/g, '$1 $2')
        .replace(/[_-]+/g, ' ')
        .replace(/^./, (character) => character.toUpperCase());
    const fieldRole = (key) => {
        const normalized = normalize(key);
        if (normalized === 'actividad' || normalized === 'activity') return 'activity';
        if (normalized === 'descripcion' || normalized === 'description') return 'description';
        if (normalized === 'activo' || normalized === 'active' || normalized === 'estado' || normalized === 'status') return 'active';
        if (['ultimaactualizacion', 'fechaactualizacion', 'updatedat', 'updated'].includes(normalized)) return 'updated';
        return normalized;
    };
    const escape = (value) => $('<span>').text(value == null ? '' : String(value)).prop('outerHTML');
    const showError = (message) => {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    };
    async function request(method, body) {
        const response = await fetch(endpoint, {
            method,
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
            body: body === undefined ? undefined : JSON.stringify(body)
        });
        const payload = await response.json();
        if (!response.ok || payload.success === false) {
            throw new Error(payload.message || payload.error || 'La operación no pudo completarse.');
        }
        return payload;
    }
    function rowsFrom(payload) {
        if (Array.isArray(payload)) return payload;
        for (const key of ['catalogo_actividades', 'catalogoActividades', 'actividades', 'data', 'rows']) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        return null;
    }
    function editableFields(row) {
        const rowFields = Object.keys(row || {}).filter((key) =>
            !/^id/i.test(key) && !/(fecharegistro|fechacreacion|created|creado|registro)/i.test(normalize(key))
        );
        return [
            ...rowFields.filter((key) => !['description', 'active', 'updated'].includes(fieldRole(key))),
            ...['description', 'active', 'updated'].map((role) =>
                rowFields.find((key) => fieldRole(key) === role) || defaultFields[['description', 'active', 'updated'].indexOf(role) + 1]
            )
        ].filter((key, index, all) => all.indexOf(key) === index);
    }
    function renderTable() {
        if (tableApi) tableApi.destroy();
        const displayFields = fields.filter((field) => !/^id/i.test(field) && fieldRole(field) !== 'updated');
        table.find('thead').html(`<tr>${displayFields.map((field) => `<th>${escape(fieldRole(field) === 'active' ? 'Estado' : labelFor(field))}</th>`).join('')}<th>Acciones</th></tr>`);
        tableApi = table.DataTable({
            data: rows,
            columns: [
                ...displayFields.map((field) => ({
                    data: null,
                    render: (_, __, row) => escape(valueFrom(row, [field]))
                })),
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: (_, __, ___, meta) =>
                        (canViewDetails ? `<button type="button" class="btn btn-sm btn-outline-info js-actividad-view" data-row="${meta.row}">Ver</button> ` : '') +
                        `<button type="button" class="btn btn-sm btn-outline-primary js-actividad-edit" data-row="${meta.row}">Editar</button> ` +
                        `<button type="button" class="btn btn-sm btn-outline-danger js-actividad-delete" data-row="${meta.row}">Eliminar</button>`
                }
            ],
            dom: 'Blfrtip',
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'No hay registros para mostrar',
                emptyTable: 'No hay actividades disponibles',
                paginate: { previous: 'Anterior', next: 'Siguiente' }
            },
            buttons: [
                { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'ACTIVIDADES', exportOptions: { columns: ':not(:last-child)' } },
                { text: 'Nueva actividad', className: 'btn-primary', action: () => openForm(null) }
            ]
        });
    }
    async function loadRows() {
        errorBox.classList.add('d-none');
        const payload = await request('GET');
        const result = rowsFrom(payload);
        if (!result) throw new Error('La respuesta no contiene la lista de actividades esperada.');
        rows = result;
        fields = rows.length ? editableFields(rows[0]) : defaultFields;
        renderTable();
    }
    function openForm(row) {
        editingRow = row || null;
        form.reset();
        formFields.replaceChildren();
        const formKeys = [
            ...['activity', 'active', 'description']
                .map((role) => fields.find((field) => fieldRole(field) === role))
                .filter(Boolean),
            ...fields.filter((field) =>
                !['activity', 'active', 'description', 'updated'].includes(fieldRole(field))
            )
        ];
        formFieldKeys = formKeys;
        formKeys.forEach((field, index) => {
            const container = document.createElement('div');
            container.className = 'col-12';
            const label = document.createElement('label');
            label.className = 'form-label';
            label.htmlFor = `catalogo-actividades-field-${index}`;
            const role = fieldRole(field);
            label.textContent = role === 'active' ? 'Estado' : labelFor(field);
            const input = role === 'description'
                ? document.createElement('textarea')
                : role === 'active'
                    ? document.createElement('select')
                    : document.createElement('input');
            input.id = label.htmlFor;
            input.name = field;
            input.className = role === 'active' ? 'form-select' : 'form-control';
            if (role === 'description') {
                input.rows = 4;
            } else if (role === 'active') {
                const currentValue = row ? valueFrom(row, [field]) : '';
                const isNumeric = typeof currentValue === 'number' || (currentValue !== '' && /^\d+$/.test(String(currentValue)));
                const activeValue = isNumeric ? '1' : 'Activo';
                const inactiveValue = isNumeric ? '0' : 'Inactivo';
                [['', 'Seleccione una opción'], [activeValue, 'Activo'], [inactiveValue, 'Inactivo']].forEach(([value, text]) => {
                    const option = document.createElement('option');
                    option.value = value;
                    option.textContent = text;
                    input.append(option);
                });
                const normalizedCurrent = normalize(currentValue);
                input.value = ['1', 'true', 'si', 'yes', 'activo'].includes(normalizedCurrent)
                    ? activeValue
                    : ['0', 'false', 'no', 'inactivo'].includes(normalizedCurrent)
                        ? inactiveValue
                        : '';
            } else {
                input.type = 'text';
                input.value = row && row[field] != null ? String(row[field]) : '';
            }
            if (role === 'description') input.value = row && row[field] != null ? String(row[field]) : '';
            const columnClass = ['activity', 'active'].includes(role)
                ? 'col-md-6'
                : 'col-12';
            container.className = columnClass;
            container.append(label, input);
            formFields.append(container);
        });
        document.getElementById('catalogo-actividades-form-title').textContent = row ? 'Editar actividad' : 'Nueva actividad';
        formModal.show();
    }
    function idKey(row) {
        const keys = Object.keys(row || {});
        return keys.find((key) => normalize(key) === 'idactividad')
            || keys.find((key) => /^id/i.test(key));
    }

    table.on('click', '.js-actividad-view', function () {
		if (!canViewDetails) return;
        const row = tableApi.row(Number(this.dataset.row)).data();
        if (!row) return;
        detailFields.replaceChildren();
        Object.entries(row).forEach(([key, value]) => {
            const item = document.createElement('div');
            item.className = 'col-md-6';
            const label = document.createElement('div');
            label.className = 'small text-muted mb-1';
            label.textContent = fieldRole(key) === 'active' ? 'Estado' : labelFor(key);
            const content = document.createElement('div');
            content.textContent = value === null || value === undefined || value === '' ? '—' : String(value);
            item.append(label, content);
            detailFields.append(item);
        });
        detailModal.show();
    });
    table.on('click', '.js-actividad-edit', function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        if (row) openForm(row);
    });
    table.on('click', '.js-actividad-delete', async function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const key = idKey(row);
        if (!row || !key) return showError('No se encontró el identificador de la actividad.');
        if (!await AppAlert.confirm('¿Desea eliminar esta actividad? Esta acción no se puede deshacer.')) return;
        try {
            await request('DELETE', { [key]: row[key] });
            AppAlert.success('Actividad eliminada correctamente.');
            await loadRows();
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible eliminar la actividad.');
        }
    });
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const data = Object.fromEntries(formFieldKeys.map((field) => [field, String(new FormData(form).get(field) || '').trim()]));
        if (Object.values(data).every((value) => value === '')) {
            return showError('Ingrese los datos de la actividad.');
        }
        if (editingRow) {
            const key = idKey(editingRow);
            if (!key) return showError('No se encontró el identificador de la actividad.');
            data[key] = editingRow[key];
        }
        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        errorBox.classList.add('d-none');
        try {
            await request(editingRow ? 'PUT' : 'POST', data);
            formModal.hide();
            AppAlert.success(editingRow ? 'Actividad actualizada correctamente.' : 'Actividad creada correctamente.');
            await loadRows();
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible guardar la actividad.');
        } finally {
            button.disabled = false;
        }
    });
    loadRows().catch((error) => showError(error instanceof Error ? error.message : 'No fue posible cargar actividades.'));
})();
</script>
