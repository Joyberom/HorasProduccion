<?php

declare(strict_types=1);

?>
<style>
    #horarios-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #horarios-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #horarios-table_wrapper .dt-buttons .dt-button + .dt-button,
    #horarios-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #horarios-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }
    #horarios-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Horarios laborales</h1>

</section>

<div id="horarios-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card mt-3">
    <div class="card-body">
        <div class="table-responsive">
            <table id="horarios-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr><th>Día de la semana</th><th>Entrada</th><th>Salida</th><th>Almuerzo (minutos)</th><th>Acciones</th></tr>
                </thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="horarios-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle del horario laboral</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="horarios-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button></div>
        </div>
    </div>
</div>

<div class="modal fade" id="horarios-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="horarios-form" class="modal-content">
            <div class="modal-header">
                <h2 id="horarios-form-title" class="modal-title h5">Nuevo horario laboral</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="horarios-dia">Día de la semana</label>
                    <select id="horarios-dia" name="DiaSemana" class="form-select" required>
                        <option value="">Seleccione un día</option>
                        <option value="1">Lunes</option>
                        <option value="2">Martes</option>
                        <option value="3">Miércoles</option>
                        <option value="4">Jueves</option>
                        <option value="5">Viernes</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="horarios-entrada">Hora de entrada</label>
                    <input id="horarios-entrada" name="Entrada" class="form-control" type="time" step="1" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="horarios-salida">Hora de salida</label>
                    <input id="horarios-salida" name="Salida" class="form-control" type="time" step="1" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="horarios-almuerzo">Almuerzo (minutos)</label>
                    <input id="horarios-almuerzo" name="AlmuerzoMinutos" class="form-control" type="number" min="0" step="1" required>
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
    const endpoint = '/Produccion/api/horarios-laborales';
    const table = $('#horarios-table');
    const form = document.getElementById('horarios-form');
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('horarios-form-modal'));
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('horarios-detail-modal'));
    const detailFields = document.getElementById('horarios-detail-fields');
    const errorBox = document.getElementById('horarios-error');
    const dayInput = document.getElementById('horarios-dia');
    const entryInput = document.getElementById('horarios-entrada');
    const exitInput = document.getElementById('horarios-salida');
    const lunchInput = document.getElementById('horarios-almuerzo');
    const dayNames = { '1': 'Lunes', '2': 'Martes', '3': 'Miércoles', '4': 'Jueves', '5': 'Viernes' };
    const currentRole = String(document.body.dataset.userRole || localStorage.getItem('rol') || localStorage.getItem('role') || '').trim();
    const canViewDetails = currentRole.toLowerCase() !== 'supervisor';
    let tableApi;
    let editingRow = null;
    const normalize = (value) => String(value).toLowerCase().replace(/[^a-z0-9]/g, '');
    const valueFrom = (row, aliases) => {
        const names = aliases.map(normalize);
        const key = Object.keys(row || {}).find((candidate) => names.includes(normalize(candidate)));
        return key === undefined ? '' : row[key];
    };
    const escape = (value) => $('<span>').text(value == null ? '' : String(value)).prop('outerHTML');
    const showError = (message) => {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    };
    async function request(method, body) {
        const response = await fetch(endpoint, {
            method, credentials: 'same-origin',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
            body: body === undefined ? undefined : JSON.stringify(body)
        });
        const payload = await response.json();
        if (!response.ok || payload.success === false) throw new Error(payload.message || payload.error || 'La operación no pudo completarse.');
        return payload;
    }
    async function loadRows() {
        errorBox.classList.add('d-none');
        const payload = await request('GET');
        let rows = Array.isArray(payload) ? payload : null;
        for (const key of ['horarios', 'horarios_laborales', 'data', 'rows']) {
            if (!rows && Array.isArray(payload && payload[key])) rows = payload[key];
        }
        if (!rows) throw new Error('La respuesta no contiene los horarios esperados.');
        if (tableApi) tableApi.destroy();
        tableApi = table.DataTable({
            data: rows,
            columns: [
                { data: null, render: (_, __, row) => { const day = valueFrom(row, ['DiaSemana', 'DíaSemana', 'dia_semana', 'diaSemana']); return escape(dayNames[String(day)] || day); } },
                { data: null, render: (_, __, row) => escape(valueFrom(row, ['Entrada', 'entrada'])) },
                { data: null, render: (_, __, row) => escape(valueFrom(row, ['Salida', 'salida'])) },
                { data: null, render: (_, __, row) => escape(valueFrom(row, ['AlmuerzoMinutos', 'almuerzoMinutos', 'almuerzo_minutos'])) },
                { data: null, orderable: false, searchable: false, render: (_, __, ___, meta) =>
                    (canViewDetails ? `<button type="button" class="btn btn-sm btn-outline-info js-horario-view" data-row="${meta.row}">Ver</button> ` : '') +
                    `<button type="button" class="btn btn-sm btn-outline-primary js-horario-edit" data-row="${meta.row}">Editar</button> ` +
                    `<button type="button" class="btn btn-sm btn-outline-danger js-horario-delete" data-row="${meta.row}">Eliminar</button>` }
            ],
            dom: 'Blfrtip', responsive: true, pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros', infoEmpty: 'No hay horarios para mostrar',
                emptyTable: 'No hay horarios laborales configurados', paginate: { previous: 'Anterior', next: 'Siguiente' }
            },
            buttons: [
                { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'HORARIOS LABORALES', exportOptions: { columns: ':not(:last-child)' } },
                { text: 'Nuevo horario', className: 'btn-primary', action: () => openForm(null) }
            ]
        });
    }
    function openForm(row) {
        editingRow = row || null;
        form.reset();
        dayInput.value = row ? String(valueFrom(row, ['DiaSemana', 'DíaSemana', 'dia_semana', 'diaSemana'])) : '';
        entryInput.value = row ? String(valueFrom(row, ['Entrada', 'entrada'])).slice(0, 5) : '';
        exitInput.value = row ? String(valueFrom(row, ['Salida', 'salida'])).slice(0, 5) : '';
        lunchInput.value = row ? valueFrom(row, ['AlmuerzoMinutos', 'almuerzoMinutos', 'almuerzo_minutos']) : '';
        document.getElementById('horarios-form-title').textContent = row ? 'Editar horario laboral' : 'Nuevo horario laboral';
        formModal.show();
    }
    table.on('click', '.js-horario-view', function () {
        if (!canViewDetails) return;
        const row = tableApi.row(Number(this.dataset.row)).data();
        if (!row) return;
        detailFields.replaceChildren();
        const day = valueFrom(row, ['DiaSemana', 'DíaSemana', 'dia_semana', 'diaSemana']);
        [['Día de la semana', dayNames[String(day)] || day], ['Entrada', valueFrom(row, ['Entrada', 'entrada'])],
            ['Salida', valueFrom(row, ['Salida', 'salida'])],
            ['Almuerzo (minutos)', valueFrom(row, ['AlmuerzoMinutos', 'almuerzoMinutos', 'almuerzo_minutos'])]].forEach(([title, fieldValue]) => {
            const item = document.createElement('div');
            item.className = 'col-md-6';
            const label = document.createElement('div');
            label.className = 'small text-muted mb-1';
            label.textContent = title;
            const value = document.createElement('div');
            value.textContent = String(fieldValue || '—');
            item.append(label, value);
            detailFields.append(item);
        });
        detailModal.show();
    });
    table.on('click', '.js-horario-edit', function () { openForm(tableApi.row(Number(this.dataset.row)).data()); });
    table.on('click', '.js-horario-delete', async function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const key = Object.keys(row || {}).find((candidate) => normalize(candidate) === 'idhorario')
            || Object.keys(row || {}).find((candidate) => normalize(candidate) === 'diasemana');
        if (!row || !key) return showError('No se encontró el identificador del horario.');
        if (!await AppAlert.confirm('¿Desea eliminar este horario laboral? Esta acción no se puede deshacer.')) return;
        try {
            await request('DELETE', { [key]: row[key] });
            AppAlert.success('Horario eliminado correctamente.');
            await loadRows();
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible eliminar el horario.');
        }
    });
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const data = { DiaSemana: dayInput.value, Entrada: entryInput.value, Salida: exitInput.value, AlmuerzoMinutos: Number(lunchInput.value) };
        if (!data.DiaSemana || !data.Entrada || !data.Salida || !Number.isFinite(data.AlmuerzoMinutos) || data.AlmuerzoMinutos < 0) {
            return showError('Complete todos los campos con valores válidos.');
        }
        if (editingRow) {
            const key = Object.keys(editingRow).find((candidate) => normalize(candidate) === 'idhorario')
                || Object.keys(editingRow).find((candidate) => normalize(candidate) === 'diasemana');
            if (!key) return showError('No se encontró el identificador del horario.');
            data[key] = editingRow[key];
        }
        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        try {
            await request(editingRow ? 'PUT' : 'POST', data);
            formModal.hide();
            AppAlert.success(editingRow ? 'Horario actualizado correctamente.' : 'Horario creado correctamente.');
            await loadRows();
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible guardar el horario.');
        } finally { button.disabled = false; }
    });
    loadRows().catch((error) => showError(error instanceof Error ? error.message : 'No fue posible cargar horarios.'));
})();
</script>
