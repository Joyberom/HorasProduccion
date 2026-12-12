<?php

declare(strict_types=1);

?>
<style>
    #festivos-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #festivos-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #festivos-table_wrapper .dt-buttons .dt-button + .dt-button,
    #festivos-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #festivos-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }
    #festivos-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Festivos</h1>
</section>

<div id="festivos-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card mt-3">
    <div class="card-body">
        <div class="table-responsive">
            <table id="festivos-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr><th>Fecha</th><th>Nombre</th><th>Descripción</th><th>Acciones</th></tr>
                </thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="festivos-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle del festivo</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="festivos-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="festivos-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="festivos-form" class="modal-content">
            <div class="modal-header">
                <h2 id="festivos-form-title" class="modal-title h5">Nuevo festivo</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="festivos-fecha">Fecha</label>
                    <input id="festivos-fecha" name="Fecha" class="form-control" type="date" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="festivos-nombre">Nombre</label>
                    <input id="festivos-nombre" name="Nombre" class="form-control" type="text" maxlength="150" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="festivos-descripcion">Descripción</label>
                    <textarea id="festivos-descripcion" name="Descripcion" class="form-control" rows="3"></textarea>
                </div>
            </div>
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

    const endpoint = '/Produccion/api/festivos';
    const table = $('#festivos-table');
    const form = document.getElementById('festivos-form');
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('festivos-form-modal'));
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('festivos-detail-modal'));
    const detailFields = document.getElementById('festivos-detail-fields');
    const errorBox = document.getElementById('festivos-error');
    const dateInput = document.getElementById('festivos-fecha');
    const nameInput = document.getElementById('festivos-nombre');
    const descriptionInput = document.getElementById('festivos-descripcion');
    const currentRole = String(document.body.dataset.userRole || localStorage.getItem('rol') || localStorage.getItem('role') || '').trim();
    const canViewDetails = currentRole.toLowerCase() !== 'supervisor';
    let tableApi;
    let loadedRows = [];
    let editingRow = null;

    const normalize = (value) => String(value).toLowerCase().replace(/[^a-z0-9]/g, '');
    const valueFrom = (row, aliases) => {
        const names = aliases.map(normalize);
        const key = Object.keys(row || {}).find((candidate) => names.includes(normalize(candidate)));
        return key === undefined ? '' : row[key];
    };
    const idKey = (row) => Object.keys(row || {}).find((key) => normalize(key) === 'idfestivo');
    const escape = (value) => $('<span>').text(value == null ? '' : String(value)).prop('outerHTML');
    const showError = (message) => {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    };
    const formatDate = (value) => {
        const match = String(value || '').match(/^(\d{4})-(\d{2})-(\d{2})/);
        return match ? `${match[3]}/${match[2]}/${match[1]}` : String(value || '—');
    };
    function rowsFrom(payload) {
        if (Array.isArray(payload)) return payload;
        for (const key of ['festivos', 'data', 'rows']) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        throw new Error('La respuesta de la API no contiene la lista de festivos esperada.');
    }
    async function request(method = 'GET', body) {
        const response = await fetch(endpoint, {
            method,
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
            body: body === undefined ? undefined : JSON.stringify(body)
        });
        const text = await response.text();
        let payload;
        try {
            payload = text ? JSON.parse(text) : {};
        } catch {
            throw new Error('El servidor devolvió una respuesta no válida.');
        }
        if (!response.ok || payload.success === false) {
            throw new Error(payload.message || payload.error || 'La operación no pudo completarse.');
        }
        return payload;
    }
    async function loadRows() {
        errorBox.classList.add('d-none');
        const rows = rowsFrom(await request());
        loadedRows = rows;
        if (tableApi) tableApi.destroy();
        tableApi = table.DataTable({
            data: rows,
            columns: [
                { data: null, render: (_, __, row) => escape(formatDate(valueFrom(row, ['Fecha', 'fecha']))) },
                { data: null, render: (_, __, row) => escape(valueFrom(row, ['Nombre', 'nombre'])) },
                { data: null, render: (_, __, row) => escape(valueFrom(row, ['Descripcion', 'Descripción', 'descripcion']) || '—') },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: (_, __, ___, meta) =>
                        (canViewDetails ? `<button type="button" class="btn btn-sm btn-outline-info js-festivo-view" data-row="${meta.row}">Ver</button> ` : '') +
                        `<button type="button" class="btn btn-sm btn-outline-primary js-festivo-edit" data-row="${meta.row}">Editar</button> ` +
                        `<button type="button" class="btn btn-sm btn-outline-danger js-festivo-delete" data-row="${meta.row}">Eliminar</button>`
                }
            ],
            dom: 'Blfrtip',
            responsive: true,
            order: [[0, 'asc']],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'No hay registros para mostrar',
                emptyTable: 'No hay festivos registrados',
                paginate: { previous: 'Anterior', next: 'Siguiente' }
            },
            buttons: [
                { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'FESTIVOS', exportOptions: { columns: ':not(:last-child)' } },
                { text: 'Nuevo festivo', className: 'btn-primary', action: () => openForm(null) }
            ]
        });
    }
    function openForm(row) {
        editingRow = row || null;
        form.reset();
        const date = String(valueFrom(row, ['Fecha', 'fecha']) || '');
        dateInput.value = date.match(/^\d{4}-\d{2}-\d{2}/) ? date.slice(0, 10) : '';
        nameInput.value = String(valueFrom(row, ['Nombre', 'nombre']) || '');
        descriptionInput.value = String(valueFrom(row, ['Descripcion', 'Descripción', 'descripcion']) || '');
        document.getElementById('festivos-form-title').textContent = row ? 'Editar festivo' : 'Nuevo festivo';
        formModal.show();
    }
    function showDetails(row) {
        detailFields.replaceChildren();
        [
            ['Fecha', formatDate(valueFrom(row, ['Fecha', 'fecha']))],
            ['Nombre', valueFrom(row, ['Nombre', 'nombre'])],
            ['Descripción', valueFrom(row, ['Descripcion', 'Descripción', 'descripcion'])],
            ['Fecha de creación', valueFrom(row, ['fecha_registro', 'fechaRegistro'])],
            ['Última actualización', valueFrom(row, ['ultima_actualizacion', 'ultimaActualizacion', 'updated_at'])]
        ].forEach(([labelText, rawValue]) => {
            const item = document.createElement('div');
            item.className = labelText === 'Descripción' ? 'col-12' : 'col-md-6';
            const label = document.createElement('div');
            label.className = 'small text-muted mb-1';
            label.textContent = labelText;
            const value = document.createElement('div');
            value.className = 'text-break';
            value.textContent = rawValue === null || rawValue === undefined || rawValue === '' ? '—' : String(rawValue);
            item.append(label, value);
            detailFields.append(item);
        });
        detailModal.show();
    }
    table.on('click', '.js-festivo-view', function () {
        if (!canViewDetails) return;
        const row = tableApi.row(Number(this.dataset.row)).data();
        if (row) showDetails(row);
    });
    table.on('click', '.js-festivo-edit', function () {
        openForm(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.js-festivo-delete', async function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const key = idKey(row);
        if (!row || !key) return showError('No se encontró el identificador del festivo.');
        if (!await AppAlert.confirm('¿Desea eliminar este festivo? Esta acción no se puede deshacer.')) return;
        try {
            await request('DELETE', { [key]: row[key] });
            await loadRows();
            AppAlert.success('Festivo eliminado correctamente.');
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible eliminar el festivo.');
        }
    });
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const data = {
            Fecha: dateInput.value,
            Nombre: nameInput.value.trim(),
            Descripcion: descriptionInput.value.trim() || null
        };
        if (!data.Fecha || !data.Nombre) return showError('Ingrese la fecha y el nombre del festivo.');
        const duplicate = loadedRows.find((row) => {
            const rowDate = String(valueFrom(row, ['Fecha', 'fecha']) || '').slice(0, 10);
            const currentIdKey = idKey(row);
            const editingIdKey = idKey(editingRow);
            const isCurrentRecord = editingRow && currentIdKey && editingIdKey
                && String(row[currentIdKey]) === String(editingRow[editingIdKey]);
            return rowDate === data.Fecha && !isCurrentRecord;
        });
        if (duplicate) return showError('Ya existe un festivo registrado para esa fecha.');
        if (editingRow) {
            const key = idKey(editingRow);
            if (!key) return showError('No se encontró el identificador del festivo.');
            data[key] = editingRow[key];
        }
        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        errorBox.classList.add('d-none');
        try {
            await request(editingRow ? 'PUT' : 'POST', data);
            formModal.hide();
            await loadRows();
            AppAlert.success(editingRow ? 'Festivo actualizado correctamente.' : 'Festivo creado correctamente.');
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible guardar el festivo.');
        } finally {
            button.disabled = false;
        }
    });
    loadRows().catch((error) => showError(error instanceof Error ? error.message : 'No fue posible cargar los festivos.'));
})();
</script>
