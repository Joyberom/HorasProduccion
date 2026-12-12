<?php

declare(strict_types=1);

?>
<style>
    #catalogo-novedades-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #catalogo-novedades-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #catalogo-novedades-table_wrapper .dt-buttons .dt-button + .dt-button,
    #catalogo-novedades-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #catalogo-novedades-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }
    #catalogo-novedades-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Novedades</h1>
</section>

<div id="catalogo-novedades-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card mt-3">
    <div class="card-body">
        <div class="table-responsive">
            <table id="catalogo-novedades-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr><th>ID</th><th>Categoría</th><th>Novedad</th><th>Descripción</th><th>Rango</th><th>Masivo</th><th>Acciones</th></tr>
                </thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="catalogo-novedades-detail-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Detalle de novedad</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="catalogo-novedades-detail-fields" class="modal-body row g-3"></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button></div>
        </div>
    </div>
</div>

<div class="modal fade" id="catalogo-novedades-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg"> 
        <form id="catalogo-novedades-form" class="modal-content">
            <div class="modal-header">
                <h2 id="catalogo-novedades-form-title" class="modal-title h5">Nueva novedad</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label" for="catalogo-novedades-tipo">Tipo</label>
                    <input id="catalogo-novedades-tipo" name="Tipo" class="form-control" type="text" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="catalogo-novedades-categoria">Categoría</label>
                    <select id="catalogo-novedades-categoria" name="categoria" class="form-select" required>
                        <option value="">Seleccione una actividad</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="catalogo-novedades-rango">Rango</label>
                    <select id="catalogo-novedades-rango" name="rango" class="form-select" required>
                        <option value="">Seleccione</option>
                        <option value="Si">Sí</option>
                        <option value="No">No</option>
                        <option value="Completo">Completo</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="catalogo-novedades-masivo">Masivo</label>
                    <select id="catalogo-novedades-masivo" name="masivo" class="form-select" required>
                        <option value="">Seleccione</option>
                        <option value="NO">No</option>
                        <option value="SI">Sí</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="catalogo-novedades-descripcion">Descripción</label>
                    <textarea id="catalogo-novedades-descripcion" name="Descripcion" class="form-control" rows="3" required></textarea>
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

    const endpoint = '/Produccion/api/catalogo-novedades';
    const table = $('#catalogo-novedades-table');
    const form = document.getElementById('catalogo-novedades-form');
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('catalogo-novedades-form-modal'));
    const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('catalogo-novedades-detail-modal'));
    const detailFields = document.getElementById('catalogo-novedades-detail-fields');
    const errorBox = document.getElementById('catalogo-novedades-error');
    const typeInput = document.getElementById('catalogo-novedades-tipo');
    const categorySelect = document.getElementById('catalogo-novedades-categoria');
    const descriptionInput = document.getElementById('catalogo-novedades-descripcion');
    const rangeSelect = document.getElementById('catalogo-novedades-rango');
    const massiveSelect = document.getElementById('catalogo-novedades-masivo');
    const activitiesEndpoint = '/Produccion/api/catalogo-actividades';
    const currentRole = String(document.body.dataset.userRole || localStorage.getItem('rol') || '').trim();
    const canViewDetails = currentRole.toLowerCase() !== 'supervisor';
    let tableApi;
    let editingRow = null;
    let activities = [];
    let activitiesError = '';
    const normalize = (value) => String(value).toLowerCase().replace(/[^a-z0-9]/g, '');
    const isMassiveEnabled = (value) => ['si', 'true', '1', 'yes'].includes(
        normalize(String(value).replace(/[íÍ]/g, 'i'))
    );
    const valueFrom = (row, aliases) => {
        const keys = aliases.map(normalize);
        const key = Object.keys(row || {}).find((candidate) => keys.includes(normalize(candidate)));
        return key === undefined ? '' : row[key];
    };
    const showError = (message) => {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    };
    const escape = (value) => $('<span>').text(value == null ? '' : String(value)).prop('outerHTML');
    async function request(method, body, url = endpoint) {
        const response = await fetch(url, {
            method, credentials: 'same-origin',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
            body: body === undefined ? undefined : JSON.stringify(body)
        });
        const payload = await response.json();
        if (!response.ok || payload.success === false) throw new Error(payload.message || payload.error || 'La operación no pudo completarse.');
        return payload;
    }
    function rowsFrom(payload, keys) {
        if (Array.isArray(payload)) return payload;
        for (const key of keys) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        return null;
    }
    async function loadActivities() {
        try {
            const payload = await request('GET', undefined, activitiesEndpoint);
            const rows = rowsFrom(payload, ['catalogo_actividades', 'catalogoActividades', 'actividades', 'data', 'rows']);
            if (!rows) throw new Error('La respuesta no contiene la lista de actividades esperada.');
            activities = rows
                .map((activity) => String(valueFrom(activity, ['Actividad', 'activity', 'Nombre', 'nombre', 'Descripcion', 'descripcion'])).trim())
                .filter(Boolean);
            if (activities.length === 0) throw new Error('No hay actividades disponibles en el catálogo.');
            activitiesError = '';
        } catch (error) {
            activities = [];
            activitiesError = error instanceof Error ? error.message : 'No fue posible cargar las actividades.';
        }
    }
    async function loadRows() {
        errorBox.classList.add('d-none');
        const payload = await request('GET');
        const rows = rowsFrom(payload, ['catalogo_novedades', 'catalogoNovedades', 'novedades', 'data', 'rows']);
        if (!rows) throw new Error('La respuesta no contiene la lista de tipos de novedades esperada.');
        if (tableApi) tableApi.destroy();
        tableApi = table.DataTable({
            data: rows,
            columns: [
                { data: null, render: (_, __, row) => escape(valueFrom(row, ['IdNovedad', 'idNovedad', 'id_novedad'])) },
                { data: null, render: (_, __, row) => escape(valueFrom(row, ['categoria', 'Categoria', 'category'])) },
                { data: null, render: (_, __, row) => escape(valueFrom(row, ['Tipo', 'tipo'])) },
                { data: null, render: (_, __, row) => escape(valueFrom(row, ['Descripcion', 'Descripción', 'descripcion'])) },
                { data: null, render: (_, __, row) => escape(valueFrom(row, ['rango', 'Rango'])) },
                { data: null, render: (_, __, row) => isMassiveEnabled(valueFrom(row, ['masivo', 'Masivo'])) ? 'Sí' : 'No' },
                { data: null, orderable: false, searchable: false, render: (_, __, ___, meta) =>
                    (canViewDetails ? `<button type="button" class="btn btn-sm btn-outline-info js-novedad-view" data-row="${meta.row}">Ver</button> ` : '') +
                    `<button type="button" class="btn btn-sm btn-outline-primary js-novedad-edit" data-row="${meta.row}">Editar</button> ` +
                    `<button type="button" class="btn btn-sm btn-outline-danger js-novedad-delete" data-row="${meta.row}">Eliminar</button>` }
            ],
            dom: 'Blfrtip', responsive: true, pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros', infoEmpty: 'No hay registros para mostrar',
                emptyTable: 'No hay tipos de novedades disponibles',
                paginate: { previous: 'Anterior', next: 'Siguiente' }
            },
            buttons: [
                { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'NOVEDADES', exportOptions: { columns: ':not(:last-child)' } },
                { text: 'Nueva novedad', className: 'btn-primary', action: () => openForm(null) }
            ]
        });
        if (activitiesError) showError(`No fue posible cargar las actividades para la categoría: ${activitiesError}`);
    }
    function openForm(row) {
        editingRow = row || null;
        form.reset();
        typeInput.value = row ? valueFrom(row, ['Tipo', 'tipo']) : '';
        const currentCategory = row ? String(valueFrom(row, ['categoria', 'Categoria', 'category']) || '').trim() : '';
        categorySelect.replaceChildren(new Option('Seleccione una actividad', ''));
        activities.forEach((activity) => categorySelect.add(new Option(activity, activity)));
        const matchingCategory = activities.find((activity) => normalize(activity) === normalize(currentCategory));
        if (currentCategory && !matchingCategory) {
            categorySelect.add(new Option(currentCategory, currentCategory));
        }
        categorySelect.value = matchingCategory || currentCategory;
        categorySelect.disabled = activities.length === 0 && !currentCategory;
        descriptionInput.value = row ? valueFrom(row, ['Descripcion', 'Descripción', 'descripcion']) : '';
        const currentRange = row ? String(valueFrom(row, ['rango', 'Rango']) || '').trim() : '';
        const matchingRange = Array.from(rangeSelect.options).find((option) =>
            normalize(option.value) === normalize(currentRange)
        );
        if (currentRange && !matchingRange) {
            rangeSelect.add(new Option(currentRange, currentRange));
        }
        rangeSelect.value = matchingRange ? matchingRange.value : currentRange;
        const currentMassive = row ? String(valueFrom(row, ['masivo', 'Masivo']) ?? '').trim() : '';
        const normalizedMassive = normalize(currentMassive.replace(/[íÍ]/g, 'i'));
        if (!currentMassive) {
            massiveSelect.value = '';
        } else if (isMassiveEnabled(currentMassive)) {
            massiveSelect.value = 'SI';
        } else if (['no', 'false', '0'].includes(normalizedMassive)) {
            massiveSelect.value = 'NO';
        } else {
            let matchingMassive = Array.from(massiveSelect.options).find((option) =>
                normalize(option.value) === normalizedMassive
            );
            if (!matchingMassive) {
                matchingMassive = new Option(currentMassive, currentMassive);
                massiveSelect.add(matchingMassive);
            }
            massiveSelect.value = matchingMassive.value;
        }
        document.getElementById('catalogo-novedades-form-title').textContent = row ? 'Editar novedad' : 'Nueva novedad';
        formModal.show();
    }
    table.on('click', '.js-novedad-view', function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        if (!row) return;
        detailFields.replaceChildren();
        [['ID', ['IdNovedad', 'idNovedad', 'id_novedad']], ['Tipo', ['Tipo', 'tipo']],
            ['Descripción', ['Descripcion', 'Descripción', 'descripcion']],
            ['Categoría', ['categoria', 'Categoria', 'category']],
            ['Rango', ['rango', 'Rango']],
            ['Masivo', ['masivo', 'Masivo']],
            ['Fecha de registro', ['fecha_registro', 'fechaRegistro']],
            ['Última actualización', ['ultima_actualizacion', 'ultimaActualizacion', 'updated_at']]].forEach(([title, keys]) => {
            const item = document.createElement('div');
            item.className = 'col-md-6';
            const label = document.createElement('div');
            label.className = 'small text-muted mb-1';
            label.textContent = title;
            const value = document.createElement('div');
            const rawValue = valueFrom(row, keys);
            value.textContent = title === 'Masivo'
                ? (isMassiveEnabled(rawValue) ? 'Sí' : 'No')
                : String(rawValue || '—');
            item.append(label, value);
            detailFields.append(item);
        });
        detailModal.show();
    });
    table.on('click', '.js-novedad-edit', function () {
        openForm(tableApi.row(Number(this.dataset.row)).data());
    });
    table.on('click', '.js-novedad-delete', async function () {
        const row = tableApi.row(Number(this.dataset.row)).data();
        const key = Object.keys(row || {}).find((candidate) => normalize(candidate) === 'idnovedad');
        if (!row || !key) return showError('No se encontró el identificador del tipo de novedad.');
        if (!await AppAlert.confirm('¿Desea eliminar este tipo de novedad? Esta acción no se puede deshacer.')) return;
        try {
            await request('DELETE', { [key]: row[key] });
            AppAlert.success('Novedad eliminada correctamente.');
            await loadRows();
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible eliminar la novedad.');
        }
    });
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const data = {
            Tipo: typeInput.value.trim(),
            categoria: categorySelect.value,
            Descripcion: descriptionInput.value.trim(),
            rango: rangeSelect.value,
            Masivo: massiveSelect.value.toUpperCase()
        };
        if (!data.Tipo || !data.categoria || !data.Descripcion || !data.rango) return showError('Complete el tipo, la categoría, la descripción y el rango.');
        if (editingRow) {
            const key = Object.keys(editingRow).find((candidate) => normalize(candidate) === 'idnovedad');
            if (!key) return showError('No se encontró el identificador del tipo de novedad.');
            data[key] = editingRow[key];
            const massiveKey = Object.keys(editingRow).find((candidate) => normalize(candidate) === 'masivo');
            if (massiveKey && massiveKey !== 'Masivo') {
                data[massiveKey] = data.Masivo;
                delete data.Masivo;
            }
        }
        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        try {
            await request(editingRow ? 'PUT' : 'POST', data);
            formModal.hide();
            AppAlert.success(editingRow ? 'Novedad actualizada correctamente.' : 'Novedad creada correctamente.');
            await loadRows();
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible guardar la novedad.');
        } finally {
            button.disabled = false;
        }
    });
    loadActivities()
        .then(loadRows)
        .catch((error) => showError(error instanceof Error ? error.message : 'No fue posible cargar novedades.'));
})();
</script>
