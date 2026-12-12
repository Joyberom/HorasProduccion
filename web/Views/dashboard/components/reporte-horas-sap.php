<style>
    #reporte-horas-sap-table thead th {
        padding: .9rem .75rem;
        color: #475569;
        background: #f4f7fb;
        border-bottom: 1px solid #e2e8f0;
        font-size: .78rem;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    #reporte-horas-sap-table tbody td {
        padding: .8rem .75rem;
        vertical-align: middle;
        border-bottom-color: #edf0f5;
    }

    #reporte-horas-sap-table tbody tr:hover {
        background: #f8fbff;
    }

    #reporte-horas-sap-table .rhs-hours-value {
        display: inline-flex;
        min-width: 3.25rem;
        justify-content: center;
        padding: .3rem .55rem;
        color: #00a1f8;
        background: #e0f2fe;
        border-radius: 999px;
        font-weight: 700;
    }

    #reporte-horas-sap-table_wrapper .dt-buttons {
        margin-bottom: 1rem;
    }

    #reporte-horas-sap-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .35rem .65rem;
        border-radius: .375rem !important;
    }

    .swal2-actions .report-swal-cancel {
        background-color: #e53935 !important;
        border-color: #e53935 !important;
    }

    .swal2-actions .report-swal-cancel:hover,
    .swal2-actions .report-swal-cancel:focus {
        background-color: #d32f2f !important;
        border-color: #d32f2f !important;
    }

    .swal2-actions .report-swal-confirm {
        background-color: #43a047 !important;
        border-color: #43a047 !important;
    }

    .swal2-actions .report-swal-confirm:hover,
    .swal2-actions .report-swal-confirm:focus {
        background-color: #388e3c !important;
        border-color: #388e3c !important;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Reporte Horas SAP</h1>
</section>

<div id="reporte-horas-sap-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card">
    <div class="card-body">
        <form id="reporte-horas-sap-form" class="row g-3 align-items-end mb-3">
            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label" for="reporte-horas-sap-start">Fecha inicial</label>
                <input id="reporte-horas-sap-start" class="form-control" type="date">
            </div>
            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label" for="reporte-horas-sap-end">Fecha final</label>
                <input id="reporte-horas-sap-end" class="form-control" type="date">
            </div>
            <div class="col-12 col-md-4 col-lg-auto d-flex gap-2">
                <button class="btn btn-primary" type="submit">Buscar</button>
                <button id="reporte-horas-sap-clear" class="btn btn-warning" type="button">Limpiar</button>
            </div>
        </form>
        <div class="table-responsive">
            <table id="reporte-horas-sap-table" class="table table-striped table-hover w-100">
                <thead>
                    <tr>
                        <th>Número de orden</th>
                        <th>Total de horas</th>
                        <th>Código de labor</th>
                        <th>Labor</th>
                        <th>Proyecto</th>
                        <th>Descripción del proyecto</th>

                    </tr>
                </thead>
            </table>
        </div>
    </div>
</section>

<script>
(() => {
    const endpoint = '/Produccion/api/horas-hombre-reporte-sap';
    const form = document.getElementById('reporte-horas-sap-form');
    const startInput = document.getElementById('reporte-horas-sap-start');
    const endInput = document.getElementById('reporte-horas-sap-end');
    const errorBox = document.getElementById('reporte-horas-sap-error');
    const table = $('#reporte-horas-sap-table');
    let tableApi;
    let appliedStartDate = '';
    let appliedEndDate = '';

    const normalizeKey = (key) => key.toLowerCase().replace(/[^a-z0-9]/g, '');
    const valueFrom = (row, aliases) => {
        for (const alias of aliases) {
            const normalizedAlias = normalizeKey(alias);
            const key = Object.keys(row || {}).find((candidate) => normalizeKey(candidate) === normalizedAlias);
            if (key) return row[key];
        }
        return '';
    };
    const escapeHtml = (value) => $('<span>').text(value == null ? '' : String(value)).html();
    const messageFrom = (payload) =>
        payload && (payload.message || payload.error) || 'No fue posible consultar el reporte SAP.';

    function rowsFrom(payload) {
        if (Array.isArray(payload)) return payload;
        for (const key of ['labores', 'data', 'rows', 'resultado', 'results']) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        throw new Error('La respuesta del reporte SAP no contiene la lista de labores esperada.');
    }

    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    }

    function formatFilterDate(value) {
        if (!value) return 'Sin límite';
        const [year, month, day] = value.split('-');
        return `${day}/${month}/${year}`;
    }

    function confirmExcelDownload(context, event, dataTable, button, config) {
        const confirmation = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-success report-swal-confirm',
                cancelButton: 'btn btn-danger me-2 report-swal-cancel'
            },
            buttonsStyling: false
        });
        confirmation.fire({
            title: '¿Generar informe?',
            html: `Fecha Inicio <strong>${formatFilterDate(appliedStartDate)}</strong> hasta <strong>${formatFilterDate(appliedEndDate)}</strong>.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, descargar',
            cancelButtonText: 'No, cancelar',
            reverseButtons: true,
            target: document.body
        }).then((result) => {
            if (result.isConfirmed) {
                config.messageTop = `Periodo consultado: ${formatFilterDate(appliedStartDate)} - ${formatFilterDate(appliedEndDate)}`;
                config.filename = `REPORTE HORAS SAP desde ${formatFilterDate(appliedStartDate).replace(/\//g, '-')}` +
                    ` al ${formatFilterDate(appliedEndDate).replace(/\//g, '-')}`;
                $.fn.dataTable.ext.buttons.excelHtml5.action.call(context, event, dataTable, button, config);
            }
        });
    }

    function renderTable(rows) {
        if (tableApi) tableApi.destroy();
        tableApi = table.DataTable({
            data: rows,
            columns: [
                { data: null, defaultContent: '', render: (_, type, row) => {
                    const value = valueFrom(row, ['NumeroOrden']);
                    if (value === '' || value === null) return type === 'display' ? '—' : value;
                    return type === 'display' ? escapeHtml(value) : value;
                } },
                
                { data: null, defaultContent: '', className: 'text-center', render: (_, type, row) => {
                    const value = valueFrom(row, ['TotalHoras']);
                    if (type !== 'display') return value;
                    return '<span class="rhs-hours-value">' + escapeHtml(value === '' ? '0' : value) + '</span>';
                } },
                { data: null, defaultContent: '', render: (_, type, row) => {
                    const value = valueFrom(row, ['CodigoLabor']);
                    return type === 'display' ? escapeHtml(value || '—') : value;
                } },
                { data: null, defaultContent: '', render: (_, type, row) => {
                    const value = valueFrom(row, ['Labor']);
                    return type === 'display' ? escapeHtml(value || '—') : value;
                } },
                { data: null, defaultContent: '', render: (_, type, row) => {
                    const value = valueFrom(row, ['Proyecto']);
                    return type === 'display' ? escapeHtml(value || '—') : value;
                } },
                { data: null, defaultContent: '', render: (_, type, row) => {
                    const value = valueFrom(row, ['DescripcionProyecto']);
                    return type === 'display' ? escapeHtml(value || '—') : value;
                } }
            ],
            dom: 'Blfrtip',
            responsive: true,
            scrollX: false,
            processing: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                processing: 'Cargando datos...',
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'No hay registros para mostrar',
                zeroRecords: 'No se encontraron resultados',
                emptyTable: 'Seleccione un periodo para consultar las horas SAP'
            },
            buttons: [
                {
                    extend: 'excel',
                    text: 'Excel',
                    className: 'btn-success',
                    title: 'REPORTE HORAS SAP',
                    action: function(event, dataTable, button, config) {
                        confirmExcelDownload(this, event, dataTable, button, config);
                    },
                    exportOptions: { columns: ':visible' }
                }
            ]
        });
    }

    function localDateString(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function currentMonthRange() {
        const now = new Date();
        return {
            start: localDateString(new Date(now.getFullYear(), now.getMonth(), 1)),
            end: localDateString(new Date(now.getFullYear(), now.getMonth() + 1, 0))
        };
    }

    function setCurrentMonthRange() {
        const { start, end } = currentMonthRange();
        startInput.value = start;
        endInput.value = end;
        updateEndDateMinimum();
    }

    function updateEndDateMinimum() {
        endInput.min = startInput.value;
        if (startInput.value && endInput.value && endInput.value < startInput.value) {
            endInput.value = '';
            showError('La fecha final no puede ser anterior a la fecha inicial. Seleccione una fecha válida.');
        }
    }

    async function search(startDate, endDate) {
        errorBox.classList.add('d-none');
        if (!startDate || !endDate) {
            showError('Seleccione la fecha inicial y la fecha final.');
            return false;
        }
        if (startDate > endDate) {
            showError('La fecha final no puede ser anterior a la fecha inicial.');
            return false;
        }

        const searchButton = form.querySelector('[type="submit"]');
        const params = new URLSearchParams({
            fecha_inicio: startDate,
            fecha_fin: endDate
        });

        searchButton.disabled = true;
        try {
            const response = await fetch(`${endpoint}?${params.toString()}`, {
                credentials: 'same-origin',
                headers: { Accept: 'application/json' }
            });
            const payload = await response.json();
            if (!response.ok || payload.success === false) {
                throw new Error(messageFrom(payload));
            }
            renderTable(rowsFrom(payload));
            appliedStartDate = startDate;
            appliedEndDate = endDate;
            return true;
        } catch (error) {
            showError(error.message || 'No fue posible consultar el reporte SAP.');
            return false;
        } finally {
            searchButton.disabled = false;
        }
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        await search(startInput.value, endInput.value);
    });

    startInput.addEventListener('input', updateEndDateMinimum);
    startInput.addEventListener('change', updateEndDateMinimum);
    document.getElementById('reporte-horas-sap-clear').addEventListener('click', () => {
        errorBox.classList.add('d-none');
		
        setCurrentMonthRange();
        search(startInput.value, endInput.value);
    });

    setCurrentMonthRange();
    renderTable([]);
    search(startInput.value, endInput.value);
	
	
	
})();
</script>
