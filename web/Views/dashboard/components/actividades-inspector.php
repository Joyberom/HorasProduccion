<?php

declare(strict_types=1);

?>
<style>
    #actividades-inspector-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #actividades-inspector-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #actividades-inspector-table_wrapper .dt-buttons .dt-button + .dt-button,
    #actividades-inspector-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #actividades-inspector-table_wrapper .dt-buttons { gap: .35rem !important; }
    #actividades-inspector-table_wrapper .dt-buttons > .btn-group { display: contents !important; }
    #actividades-inspector-table_wrapper,
    #actividades-inspector-table_wrapper .table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }
    #actividades-inspector-table {
        table-layout: fixed;
        width: 100% !important;
        max-width: 100%;
    }
    #actividades-inspector-table th:nth-child(1),
    #actividades-inspector-table td:nth-child(1) {
        width: 15%;
    }
    #actividades-inspector-table th:nth-child(2),
    #actividades-inspector-table td:nth-child(2) {
        width: 20%;
    }
    #actividades-inspector-table th:nth-child(3),
    #actividades-inspector-table td:nth-child(3) {
        width: 45%;
    }
    #actividades-inspector-table th:nth-child(4),
    #actividades-inspector-table td:nth-child(4) {
        width: 20%;
        white-space: nowrap;
    }
    #actividades-inspector-description {
        resize: none;
        overflow-y: auto;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Actividades Inspector</h1>
</section>

<div id="actividades-inspector-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card mt-3">
    <div class="card-body">
        <div class="table-responsive">
            <table id="actividades-inspector-table" class="table table-striped table-hover w-100">
                <thead><tr><th>Actividad</th><th>Área</th><th>Descripción</th><th>Acciones</th></tr></thead>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="actividades-inspector-form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="actividades-inspector-form" class="modal-content">
            <div class="modal-header">
                <h2 id="actividades-inspector-form-title" class="modal-title h5">Nueva actividad de inspector</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="actividades-inspector-area">Área</label>
                    <select id="actividades-inspector-area" class="form-select" name="area" required>
                        <option value="" selected disabled>Seleccione un área</option>
                        <option value="Produccion">Produccion</option>
                        <option value="Calidad">Calidad</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="actividades-inspector-description">Descripción</label>
                    <textarea id="actividades-inspector-description" class="form-control" name="Descripcion" rows="1" maxlength="500" required></textarea>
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

    const endpoint = '/Produccion/api/actividades-inspector';
    const table = $('#actividades-inspector-table');
    const form = document.getElementById('actividades-inspector-form');
    const formModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('actividades-inspector-form-modal'));
    const errorBox = document.getElementById('actividades-inspector-error');
    let tableApi;
    let rows = [];
    let editingRow = null;

    const normalize = (value) => String(value).toLowerCase().replace(/[^a-z0-9]/g, '');
    const valueFrom = (row, aliases) => {
        const candidates = aliases.map(normalize);
        const key = Object.keys(row || {}).find((name) => candidates.includes(normalize(name)));
        return key === undefined ? '' : row[key];
    };
    const escape = (value) => $('<span>').text(value == null || value === '' ? '—' : String(value)).prop('outerHTML');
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
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false) {
            throw new Error(payload.message || payload.error || 'La operación no pudo completarse.');
        }
        return payload;
    }

    function rowsFrom(payload) {
        if (Array.isArray(payload)) return payload;
        for (const key of ['actividades_inspector', 'actividadesInspector', 'actividades', 'data', 'rows']) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        throw new Error('La respuesta no contiene la lista de actividades de inspector esperada.');
    }

    function renderTable() {
        if (tableApi) tableApi.destroy();
        tableApi = table.DataTable({
            data: rows,
            columns: [
                {
                    data: null,
                    render: (_, __, row) => escape(valueFrom(row, ['Actividad']))
                },
                {
                    data: null,
                    render: (_, __, row) => escape(valueFrom(row, ['area', 'Área']))
                },
                {
                    data: null,
                    render: (_, __, row) => escape(valueFrom(row, ['Descripcion', 'Descripción', 'description']))
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: (_, __, ___, meta) =>
                        `<button type="button" class="btn btn-sm btn-outline-primary js-actividad-inspector-edit" data-row="${meta.row}">Editar</button> ` +
                        `<button type="button" class="btn btn-sm btn-outline-danger js-actividad-inspector-delete" data-row="${meta.row}">Eliminar</button>`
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
                emptyTable: 'No hay actividades de inspector disponibles',
                paginate: { previous: 'Anterior', next: 'Siguiente' }
            },
            buttons: [
                { extend: 'excel', text: 'Excel', className: 'btn-success', title: 'ACTIVIDADES_INSPECTOR', exportOptions: { columns: ':not(:last-child)' } },
                { text: 'Nueva actividad', className: 'btn-primary', action: () => openForm(null) }
            ]
        });
    }

    async function loadRows() {
        errorBox.classList.add('d-none');
        const payload = await request('GET');
        rows = rowsFrom(payload);
        renderTable();
    }

    function openForm(row) {
        editingRow = row || null;
        form.reset();
        document.getElementById('actividades-inspector-form-title').textContent =
            row ? 'Editar actividad de inspector' : 'Nueva actividad de inspector';
        if (row) {
            document.getElementById('actividades-inspector-area').value =
                valueFrom(row, ['area', 'Área']);
            document.getElementById('actividades-inspector-description').value =
                valueFrom(row, ['Descripcion', 'Descripción', 'description']) || '';
        }
        formModal.show();
    }

    table.on('click', '.js-actividad-inspector-edit', function () {
        const row = rows[Number(this.dataset.row)];
        if (row) openForm(row);
    });

    table.on('click', '.js-actividad-inspector-delete', async function () {
        const row = rows[Number(this.dataset.row)];
        const actividad = valueFrom(row, ['Actividad']);
        if (!row || actividad === '') return showError('No se encontró el código de la actividad.');
        if (!await AppAlert.confirm('¿Desea eliminar esta actividad de inspector? Esta acción no se puede deshacer.')) return;
        try {
            await request('DELETE', { Actividad: Number(actividad) });
            AppAlert.success('Actividad de inspector eliminada correctamente.');
            await loadRows();
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible eliminar la actividad.');
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const area = document.getElementById('actividades-inspector-area').value.trim();
        if (!area) return showError('Ingrese el área de la actividad.');
        const descripcion = document.getElementById('actividades-inspector-description').value.trim();
        if (!descripcion) return showError('Ingrese la descripción de la actividad.');

        const body = { area, Descripcion: descripcion };
        let method = 'POST';
        if (editingRow) {
            const actividad = Number(valueFrom(editingRow, ['Actividad']));
            if (!Number.isInteger(actividad) || actividad < 1 || actividad > 2147483647) {
                return showError('El código de actividad no es válido.');
            }
            body.Actividad = actividad;
            method = 'PUT';
        }

        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        errorBox.classList.add('d-none');
        try {
            await request(method, body);
            formModal.hide();
            AppAlert.success(editingRow ? 'Actividad de inspector actualizada correctamente.' : 'Actividad de inspector creada correctamente.');
            await loadRows();
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible guardar la actividad.');
        } finally {
            button.disabled = false;
        }
    });

    loadRows().catch((error) => showError(error instanceof Error ? error.message : 'No fue posible cargar actividades de inspector.'));
})();
</script>
