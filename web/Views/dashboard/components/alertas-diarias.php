<?php

declare(strict_types=1);

?>
<section class="page-header d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div>
        <h1 class="mb-1">Alertas diarias</h1>
        <p class="text-muted mb-0">Revisa la jornada presupuestada, los registros de mano de obra y novedades del personal durante su periodo laboral.</p>
    </div>
    <button id="alertas-diarias-compose" class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#alertas-diarias-email-modal" disabled>
        <i class="ti ti-mail me-1"></i>Enviar informe
    </button>
</section>

<div id="alertas-diarias-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card mb-3">
    <div class="card-body">
        <form id="alertas-diarias-filter" class="row g-3 align-items-end">
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label" for="alertas-diarias-start">Fecha inicial</label>
                <input id="alertas-diarias-start" class="form-control" type="date" required>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label" for="alertas-diarias-end">Fecha final</label>
                <input id="alertas-diarias-end" class="form-control" type="date" required>
            </div>
            <div class="col-12 col-lg-auto">
                <button id="alertas-diarias-search" class="btn btn-primary" type="submit">Consultar</button>
            </div>
            <div class="col-12 col-lg">
                <span id="alertas-diarias-range-label" class="text-muted"></span>
            </div>
        </form>
    </div>
</section>

<section class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <p class="text-muted mb-1">Horas presupuestadas</p>
            <h2 id="alertas-diarias-budget" class="mb-0">0.00</h2>
        </div></div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <p class="text-muted mb-1">Horas reportadas como novedad</p>
            <h2 id="alertas-diarias-novelty" class="mb-0">0.00</h2>
        </div></div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <p class="text-muted mb-1">Horas por reportar</p>
            <h2 id="alertas-diarias-pending" class="mb-0">0.00</h2>
        </div></div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <p class="text-muted mb-1">Horas extras de mano de obra</p>
            <h2 id="alertas-diarias-overtime" class="mb-0">0.00</h2>
        </div></div>
    </div>
</section>

<section id="alertas-diarias-warning" class="alert alert-warning d-none" role="alert"></section>

<div class="modal fade" id="alertas-diarias-email-modal" tabindex="-1" aria-labelledby="alertas-diarias-email-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form id="alertas-diarias-email-form" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="alertas-diarias-email-title">Enviar informe de horas</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div id="alertas-diarias-email-feedback" class="alert d-none" role="alert"></div>
                <div class="mb-3">
                    <label class="form-label" for="alertas-diarias-email-to">Para</label>
                    <input id="alertas-diarias-email-to" class="form-control" type="text" autocomplete="email" placeholder="destinatario@ejemplo.com" required>
                    <div class="form-text">Puedes separar varios destinatarios con coma o punto y coma.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="alertas-diarias-email-subject">Asunto</label>
                    <input id="alertas-diarias-email-subject" class="form-control" type="text" maxlength="200" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="alertas-diarias-email-body">Mensaje</label>
                    <textarea id="alertas-diarias-email-body" class="form-control" rows="12" maxlength="30000" required></textarea>
                </div>
                <div class="text-muted small">Se adjuntará un Excel con el detalle que coincide con los filtros actuales de la tabla.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button id="alertas-diarias-email-send" class="btn btn-primary" type="submit">
                    <i class="ti ti-send me-1"></i>Enviar correo
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    #alertas-diarias-card,
    #alertas-diarias-card .card-body,
    #alertas-diarias-table_wrapper {
        min-width: 0;
        max-width: 100%;
    }

    #alertas-diarias-table_wrapper .dt-layout-row,
    #alertas-diarias-table_wrapper .dt-layout-cell {
        min-width: 0;
    }

    #alertas-diarias-table {
        width: 100% !important;
        table-layout: auto;
    }

    #alertas-diarias-table th,
    #alertas-diarias-table td {
        vertical-align: middle;
        white-space: nowrap;
    }

    #alertas-diarias-table th:nth-child(2),
    #alertas-diarias-table td:nth-child(2) {
        min-width: 190px;
        white-space: normal;
    }

    #alertas-diarias-table th:nth-child(3),
    #alertas-diarias-table td:nth-child(3) {
        min-width: 130px;
    }

    #alertas-diarias-table_wrapper .dataTables_filter input,
    #alertas-diarias-table_wrapper .dt-search input {
        max-width: 100%;
    }

    @media (max-width: 767.98px) {
        #alertas-diarias-card .card-header {
            align-items: flex-start !important;
        }

        #alertas-diarias-table_wrapper .dt-buttons,
        #alertas-diarias-table_wrapper .dataTables_filter,
        #alertas-diarias-table_wrapper .dt-search {
            width: 100%;
        }

        #alertas-diarias-table_wrapper .dataTables_filter label,
        #alertas-diarias-table_wrapper .dt-search label {
            display: flex;
            align-items: center;
            gap: .5rem;
            width: 100%;
        }

        #alertas-diarias-table_wrapper .dataTables_filter input,
        #alertas-diarias-table_wrapper .dt-search input {
            flex: 1;
            min-width: 0;
        }

        #alertas-diarias-table_wrapper .dt-buttons .btn {
            width: 100%;
        }
    }
</style>

<section id="alertas-diarias-card" class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h2 class="h5 mb-0">Detalle por personal y día</h2>
        <small id="alertas-diarias-row-count" class="text-muted"></small>
    </div>
    <div class="card-body">
        <div class="row g-2 align-items-end mb-3">
            <div class="col-12 col-sm-6 col-md-4">
                <label class="form-label" for="alertas-diarias-status">Filtrar por estado</label>
                <select id="alertas-diarias-status" class="form-select">
                    <option value="">Todos los estados</option>
                    <option>Horas por reportar</option>
                    <option>Completo</option>
                    <option>Mano de obra + novedad</option>
                    <option>Con horas extras</option>
                    <option>Revisar posible exceso</option>
                    <option>Jornada futura</option>
                    <option>Sin jornada programada</option>
                    <option>Novedad en día no programado</option>
                </select>
            </div>
            <div class="col-12 col-md-8">
                <div class="form-check mb-2">
                    <input id="alertas-diarias-exclude-cargos" class="form-check-input" type="checkbox" checked>
                    <label class="form-check-label" for="alertas-diarias-exclude-cargos">
                        Excluir Jefe Producción, Auxiliar Logístico y Supervisor Planta
                    </label>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table id="alertas-diarias-table" class="table table-striped table-hover table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Operario</th>
                        <th>Cargo</th>
                        <th class="text-end">Jornada</th>
                        <th class="text-end">Mano de obra</th>
                        <th class="text-end">Novedades</th>
                        <th class="text-end">Por reportar</th>
                        <th class="text-end">Extras</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody id="alertas-diarias-rows"></tbody>
            </table>
        </div>
    </div>
</section>

<script>
(() => {
    'use strict';

    const urls = {
        employees: '/Produccion/api/empleados',
        labor: '/Produccion/api/horas-hombre',
        novelties: '/Produccion/api/novedades',
        schedules: '/Produccion/api/horarios-laborales',
        holidays: '/Produccion/api/festivos'
    };
    const form = document.getElementById('alertas-diarias-filter');
    const startInput = document.getElementById('alertas-diarias-start');
    const endInput = document.getElementById('alertas-diarias-end');
    const errorBox = document.getElementById('alertas-diarias-error');
    const warningBox = document.getElementById('alertas-diarias-warning');
    const statusFilter = document.getElementById('alertas-diarias-status');
    const excludeCargosFilter = document.getElementById('alertas-diarias-exclude-cargos');
    const composeButton = document.getElementById('alertas-diarias-compose');
    const emailForm = document.getElementById('alertas-diarias-email-form');
    const emailSendButton = document.getElementById('alertas-diarias-email-send');
    const emailFeedback = document.getElementById('alertas-diarias-email-feedback');
    const emailModalElement = document.getElementById('alertas-diarias-email-modal');
    const emailModal = bootstrap.Modal.getOrCreateInstance(emailModalElement);
    let currentReportPeriod = null;
    const normalize = (value) => String(value == null ? '' : value).toLocaleLowerCase('es').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]/g, '');
    const reportTable = $('#alertas-diarias-table').DataTable({
        data: [],
        autoWidth: false,
        columns: [
            { data: 'date', render: (value, type) => type === 'display' ? escapeHtml(dayLabel(value)) : value },
            { data: 'employee', render: (value) => escapeHtml(value) },
            { data: 'cargo', render: (value) => escapeHtml(value) },
            { data: 'expected', className: 'text-end', render: (value, type) => type === 'display' ? numberLabel(value) : value },
            { data: 'labor', className: 'text-end', render: (value, type) => type === 'display' ? numberLabel(value) : value },
            { data: 'novelty', className: 'text-end', render: (value, type) => type === 'display' ? numberLabel(value) : value },
            { data: 'pending', className: 'text-end', render: (value, type) => type === 'display' ? numberLabel(value) : value },
            { data: 'overtime', className: 'text-end', render: (value, type) => type === 'display' ? numberLabel(value) : value },
            {
                data: null,
                render: (_, type, row) => type === 'display'
                    ? `<span class="badge ${row.statusClass}">${escapeHtml(row.status)}</span>`
                    : row.status
            }
        ],
        dom: '<"d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"<"d-flex flex-wrap align-items-center gap-2"Bl>f>rt<"d-flex flex-wrap justify-content-between align-items-center mt-3"ip>',
        responsive: false,
        scrollX: true,
        order: [[0, 'asc'], [1, 'asc']],
        pageLength: 30,
        lengthMenu: [[10, 25, 30, 50, 100], [10, 25, 30, 50, 100]],
        language: {
            search: 'Buscar:',
            lengthMenu: 'Mostrar _MENU_ registros',
            info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
            infoEmpty: 'No hay registros para mostrar',
            zeroRecords: 'No se encontraron resultados',
            emptyTable: 'No hay alertas para el periodo seleccionado',
            paginate: { previous: 'Anterior', next: 'Siguiente' }
        },
        buttons: [{
            extend: 'excel',
            text: 'Excel',
            className: 'btn-success',
            title: 'ALERTAS DIARIAS',
            customize: (xlsx) => {
                const worksheet = xlsx.xl.worksheets['sheet1.xml'];
                const styles = xlsx.xl['styles.xml'];
                const fills = $('fills', styles);
                const cellFormats = $('cellXfs', styles);
                const fonts = $('fonts', styles);
                const normalFont = 0;
                const addStyle = (color, fontId = normalFont, bold = false) => {
                    const fillId = fills.children().length;
                    fills.append(`<fill><patternFill patternType="solid"><fgColor rgb="${color}"/><bgColor indexed="64"/></patternFill></fill>`);
                    fills.attr('count', fills.children().length);
                    const styleId = cellFormats.children().length;
                    cellFormats.append(`<xf numFmtId="0" fontId="${fontId}" fillId="${fillId}" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center" wrapText="1"${bold ? ' horizontal="center"' : ''}/></xf>`);
                    cellFormats.attr('count', cellFormats.children().length);
                    return styleId;
                };
                const whiteBoldFont = fonts.children().length;
                fonts.append('<font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font>');
                fonts.attr('count', fonts.children().length);
                const headerStyle = addStyle('FF1F4E78', whiteBoldFont, true);
                const pendingStyle = addStyle('FFFFF2CC');
                const overtimeStyle = addStyle('FFDDEBF7');
                const stateStyles = {
                    'Completo': addStyle('FF28A745'),
                    'Horas por reportar': addStyle('FFFFF2CC'),
                    'Con horas extras': addStyle('FFDDEBF7'),
                    'Mano de obra + novedad': addStyle('FFDDEBF7'),
                    'Revisar posible exceso': addStyle('FFF4CCCC'),
                    'Jornada futura': addStyle('FFE7E6E6'),
                    'Sin jornada programada': addStyle('FFE7E6E6'),
                    'Novedad en día no programado': addStyle('FFF4CCCC')
                };
                const textFromCell = (cell) => $('is t, v', cell).text().trim();
                let headerRowNumber = 0;
                $('row', worksheet).each((_, row) => {
                    const cells = $('c', row);
                    if (cells.toArray().some((cell) => textFromCell(cell) === 'Estado')) {
                        headerRowNumber = Number($(row).attr('r'));
                        cells.attr('s', headerStyle);
                    }
                });
                $('row', worksheet).each((_, row) => {
                    if (Number($(row).attr('r')) <= headerRowNumber) return;
                    $('c', row).each((_, cell) => {
                        const reference = String($(cell).attr('r') || '');
                        const value = textFromCell(cell);
                        if (reference.startsWith('I') && stateStyles[value] !== undefined) {
                            $(cell).attr('s', stateStyles[value]);
                        } else if (reference.startsWith('G') && Number(value.replace(',', '.')) > 0) {
                            $(cell).attr('s', pendingStyle);
                        } else if (reference.startsWith('H') && Number(value.replace(',', '.')) > 0) {
                            $(cell).attr('s', overtimeStyle);
                        }
                    });
                });
                const rows = reportTable.rows({ search: 'applied' }).data().toArray();
                const headers = ['Fecha', 'Operario', 'Cargo', 'Jornada', 'Mano de obra', 'Novedades', 'Por reportar', 'Extras', 'Estado'];
                const values = [
                    (row) => dayLabel(row.date), (row) => row.employee, (row) => row.cargo,
                    (row) => numberLabel(row.expected), (row) => numberLabel(row.labor),
                    (row) => numberLabel(row.novelty), (row) => numberLabel(row.pending),
                    (row) => numberLabel(row.overtime), (row) => row.status
                ];
                const widths = headers.map((header, index) => Math.min(60, rows.reduce(
                    (width, row) => Math.max(width, String(values[index](row)).length + 2),
                    Math.max(10, header.length + 2)
                )));
                const columns = widths.map((width, index) =>
                    `<col min="${index + 1}" max="${index + 1}" width="${width}" customWidth="1"/>`
                ).join('');
                $('cols', worksheet).remove();
                $('sheetData', worksheet).before(`<cols>${columns}</cols>`);
            },
            exportOptions: {
                columns: ':visible',
                modifier: { search: 'applied' },
                format: {
                    body: (data, row, column) => {
                        const parsed = new DOMParser().parseFromString(String(data == null ? '' : data), 'text/html');
                        const value = parsed.body.textContent.trim();
                        if (column < 3 || column > 7) return value;
                        const numeric = Number(value.replace(/\./g, '').replace(',', '.'));
                        return Number.isFinite(numeric) ? numeric : value;
                    }
                }
            }
        }]
    });
    const excludedCargos = new Set([
        normalize('Jefe Produccion'),
        normalize('Auxiliar Logistico'),
        normalize('Supervisor Planta')
    ]);
    $.fn.dataTable.ext.search.push((settings, data, dataIndex) => {
        if (settings.nTable.id !== 'alertas-diarias-table' || !excludeCargosFilter.checked) return true;
        const row = reportTable.row(dataIndex).data();
        return !row || !excludedCargos.has(normalize(row.cargo));
    });
    function updateFilteredTotals() {
        const filteredRows = reportTable.rows({ search: 'applied' }).data().toArray();
        const totalRows = reportTable.rows().count();
        const totals = filteredRows.reduce((result, row) => ({
            budget: result.budget + row.expected,
            novelty: result.novelty + row.novelty,
            pending: result.pending + row.pending,
            overtime: result.overtime + row.overtime
        }), { budget: 0, novelty: 0, pending: 0, overtime: 0 });
        setText('alertas-diarias-budget', numberLabel(totals.budget));
        setText('alertas-diarias-novelty', numberLabel(totals.novelty));
        setText('alertas-diarias-pending', numberLabel(totals.pending));
        setText('alertas-diarias-overtime', numberLabel(totals.overtime));
        setText('alertas-diarias-row-count', `${filteredRows.length} filas coinciden (de ${totalRows} del período)`);
    }
    reportTable.on('draw', updateFilteredTotals);
    const valueFrom = (row, aliases) => {
        const names = aliases.map(normalize);
        const key = Object.keys(row || {}).find((candidate) => names.includes(normalize(candidate)));
        return key === undefined ? '' : row[key];
    };
    function rowsFrom(payload, keys) {
        if (Array.isArray(payload)) return payload;
        for (const key of keys) if (Array.isArray(payload && payload[key])) return payload[key];
        throw new Error('La respuesta del servidor no contiene los datos esperados.');
    }
    function parseHours(value) {
        if (value === null || value === undefined || String(value).trim() === '') return 0;
        const hours = Number(String(value).trim().replace(',', '.'));
        return Number.isFinite(hours) && hours > 0 ? hours : 0;
    }
    function toIsoDate(value) {
        const date = String(value || '').trim().split(/[T ]/, 1)[0];
        let match = date.match(/^(\d{4})-(\d{1,2})-(\d{1,2})$/);
        if (match) {
            const [, year, month, day] = match;
            const iso = `${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;
            return iso;
        }
        match = date.match(/^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$/);
        return match ? `${match[3]}-${match[2].padStart(2, '0')}-${match[1].padStart(2, '0')}` : '';
    }
    function employmentDate(value, employee, field, required) {
        if (value === null || value === undefined || String(value).trim() === '') {
            if (!required) return null;
            throw new Error(`El empleado ${employeeId(employee) || valueFrom(employee, ['Nombres', 'nombres', 'Nombre', 'nombre']) || '(sin identificar)'} no tiene una fecha de ingreso válida.`);
        }
        const date = toIsoDate(value);
        const parsed = date ? new Date(`${date}T00:00:00Z`) : null;
        if (!parsed || Number.isNaN(parsed.getTime()) || parsed.toISOString().slice(0, 10) !== date) {
            throw new Error(`El empleado ${employeeId(employee) || valueFrom(employee, ['Nombres', 'nombres', 'Nombre', 'nombre']) || '(sin identificar)'} tiene una ${field} inválida.`);
        }
        return date;
    }
    function isoDays(start, end) {
        const days = [];
        const current = new Date(`${start}T12:00:00`);
        const last = new Date(`${end}T12:00:00`);
        while (current <= last) {
            days.push(`${current.getFullYear()}-${String(current.getMonth() + 1).padStart(2, '0')}-${String(current.getDate()).padStart(2, '0')}`);
            current.setDate(current.getDate() + 1);
        }
        return days;
    }
    function dayLabel(iso) {
        const [year, month, day] = iso.split('-').map(Number);
        const date = new Date(year, month - 1, day);
        return `${['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'][date.getDay()]} ${String(day).padStart(2, '0')}/${String(month).padStart(2, '0')}/${year}`;
    }
    function numberLabel(value) {
        return Number(value.toFixed(2)).toLocaleString('es-CO', { maximumFractionDigits: 2 });
    }
    function emailBody(rows, totals, start, end) {
        return [
            `Informe de horas del ${dayLabel(start)} al ${dayLabel(end)}`,
            '',
            'RESUMEN DEL PERIODO',
            `Horas presupuestadas: ${numberLabel(totals.budget)}`,
            `Horas reportadas como novedad: ${numberLabel(totals.novelty)}`,
            `Horas por reportar: ${numberLabel(totals.pending)}`,
            `Horas extras de mano de obra: ${numberLabel(totals.overtime)}`,
            `Filas incluidas en el detalle: ${rows.length}`,
            '',
            'ATENCIÓN: completar las horas pendientes de reporte y revisar las horas extras registradas.',
            `Se adjunta el detalle de ${rows.length} fila(s) según los filtros aplicados a la tabla.`
        ].join('\n');
    }
    function xmlEscape(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&apos;');
    }
    function excelColumn(number) {
        let label = '';
        while (number > 0) {
            const remainder = (number - 1) % 26;
            label = String.fromCharCode(65 + remainder) + label;
            number = Math.floor((number - 1) / 26);
        }
        return label;
    }
    function createWorkbook(rows, totals, start, end) {
        if (typeof JSZip === 'undefined') throw new Error('No está disponible el generador de archivos Excel.');
        const headers = ['Fecha', 'Operario', 'Cargo', 'Jornada', 'Mano de obra', 'Novedades', 'Por reportar', 'Extras', 'Estado'];
        const reportRows = [
            [`INFORME DE HORAS | Periodo: ${dayLabel(start)} al ${dayLabel(end)}`],
            ['RESUMEN', 'Horas'],
            ['Horas presupuestadas', totals.budget],
            ['Horas reportadas como novedad', totals.novelty],
            ['Horas por reportar', totals.pending],
            ['Horas extras de mano de obra', totals.overtime],
            [],
            headers,
            ...rows.map((row) => [
                dayLabel(row.date), row.employee, row.cargo, row.expected, row.labor,
                row.novelty, row.pending, row.overtime, row.status
            ])
        ];
        const stateStyle = (status) => ({
            'Completo': 15,
            'Horas por reportar': 16,
            'Con horas extras': 17,
            'Mano de obra + novedad': 17,
            'Revisar posible exceso': 18,
            'Jornada futura': 19,
            'Sin jornada programada': 19,
            'Novedad en día no programado': 18
        })[status] || 10;
        const cells = reportRows.map((row, rowIndex) => {
            const rowNumber = rowIndex + 1;
            const rowData = rowIndex >= 8 ? rows[rowIndex - 8] : null;
            const rowXml = row.map((value, columnIndex) => {
                if (value === null || value === undefined || value === '') return '';
                const reference = `${excelColumn(columnIndex + 1)}${rowNumber}`;
                let style = 0;
                if (rowIndex === 0) style = 1;
                else if (rowIndex === 1) style = 2;
                else if (rowIndex >= 2 && rowIndex <= 5) {
                    style = columnIndex === 0 ? 3 : [4, 5, 6, 7][rowIndex - 2];
                } else if (rowIndex === 7) style = 8;
                else if (rowData) {
                    if (columnIndex === 8) style = stateStyle(rowData.status);
                    else if (columnIndex === 6 && rowData.pending > 0) style = 13;
                    else if (columnIndex === 7 && rowData.overtime > 0) style = 14;
                    else if (typeof value === 'number') style = rowIndex % 2 ? 11 : 12;
                    else style = rowIndex % 2 ? 9 : 10;
                }
                const styleAttribute = style ? ` s="${style}"` : '';
                if (typeof value === 'number' && Number.isFinite(value)) {
                    return `<c r="${reference}" t="n"${styleAttribute}><v>${value}</v></c>`;
                }
                return `<c r="${reference}" t="inlineStr"${styleAttribute}><is><t xml:space="preserve">${xmlEscape(value)}</t></is></c>`;
            }).join('');
            const height = rowIndex === 0 ? ' ht="28" customHeight="1"' : rowIndex === 7 ? ' ht="24" customHeight="1"' : '';
            return `<row r="${rowNumber}"${height}>${rowXml}</row>`;
        }).join('');
        const widths = headers.map((header, index) => Math.min(60, rows.reduce((width, row) => Math.max(
            width,
            String([
                dayLabel(row.date), row.employee, row.cargo, numberLabel(row.expected),
                numberLabel(row.labor), numberLabel(row.novelty), numberLabel(row.pending),
                numberLabel(row.overtime), row.status
            ][index]).length + 2
        ), Math.max(10, header.length + 2))));
        const columns = widths.map((width, index) =>
            `<col min="${index + 1}" max="${index + 1}" width="${width}" customWidth="1"/>`
        ).join('');
        const lastRow = reportRows.length;
        const zip = new JSZip();
        zip.file('[Content_Types].xml',
            '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            + '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            + '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            + '<Default Extension="xml" ContentType="application/xml"/>'
            + '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            + '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            + '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            + '</Types>');
        zip.folder('_rels').file('.rels',
            '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            + '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            + '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            + '</Relationships>');
        zip.folder('xl').file('workbook.xml',
            '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            + '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            + '<sheets><sheet name="Alertas diarias" sheetId="1" r:id="rId1"/></sheets></workbook>');
        zip.folder('xl').folder('_rels').file('workbook.xml.rels',
            '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            + '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            + '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            + '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            + '</Relationships>');
        zip.folder('xl').folder('worksheets').file('sheet1.xml',
            '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            + '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            + `<dimension ref="A1:I${lastRow}"/>`
            + '<sheetViews><sheetView workbookViewId="0"><pane ySplit="8" topLeftCell="A9" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            + `<sheetFormatPr defaultRowHeight="20"/><cols>${columns}</cols><sheetData>${cells}</sheetData>`
            + `<autoFilter ref="A8:I${lastRow}"/><mergeCells count="1"><mergeCell ref="A1:I1"/></mergeCells>`
            + '</worksheet>');
        zip.folder('xl').file('styles.xml',
            '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            + '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            + '<fonts count="3"><font><sz val="11"/><color rgb="FF1F2937"/><name val="Calibri"/></font>'
            + '<font><b/><sz val="16"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            + '<font><b/><sz val="11"/><color rgb="FF1F1F1F"/><name val="Calibri"/></font></fonts>'
            + '<fills count="10"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
            + '<fill><patternFill patternType="solid"><fgColor rgb="FF1F4E78"/></patternFill></fill>'
            + '<fill><patternFill patternType="solid"><fgColor rgb="FFD9EAF7"/></patternFill></fill>'
            + '<fill><patternFill patternType="solid"><fgColor rgb="FFE2F0D9"/></patternFill></fill>'
            + '<fill><patternFill patternType="solid"><fgColor rgb="FFFFF2CC"/></patternFill></fill>'
            + '<fill><patternFill patternType="solid"><fgColor rgb="FFDDEBF7"/></patternFill></fill>'
            + '<fill><patternFill patternType="solid"><fgColor rgb="FFF4CCCC"/></patternFill></fill>'
            + '<fill><patternFill patternType="solid"><fgColor rgb="FFE7E6E6"/></patternFill></fill>'
            + '<fill><patternFill patternType="solid"><fgColor rgb="FFF3F6FA"/></patternFill></fill></fills>'
            + '<borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border>'
            + '<border><left style="thin"><color rgb="FFD9E2F3"/></left><right style="thin"><color rgb="FFD9E2F3"/></right>'
            + '<top style="thin"><color rgb="FFD9E2F3"/></top><bottom style="thin"><color rgb="FFD9E2F3"/></bottom><diagonal/></border></borders>'
            + '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            + '<cellXfs count="20">'
            + '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            + '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            + '<xf numFmtId="0" fontId="2" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            + '<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="2" fontId="2" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="2" fontId="2" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="2" fontId="2" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="2" fontId="2" fillId="6" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            + '<xf numFmtId="0" fontId="0" fillId="9" borderId="1" xfId="0" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="2" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"/>'
            + '<xf numFmtId="2" fontId="0" fillId="9" borderId="1" xfId="0" applyNumberFormat="1" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="2" fontId="0" fillId="5" borderId="1" xfId="0" applyNumberFormat="1" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="2" fontId="0" fillId="6" borderId="1" xfId="0" applyNumberFormat="1" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="0" fontId="0" fillId="6" borderId="1" xfId="0" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="0" fontId="0" fillId="7" borderId="1" xfId="0" applyFill="1" applyBorder="1"/>'
            + '<xf numFmtId="0" fontId="0" fillId="8" borderId="1" xfId="0" applyFill="1" applyBorder="1"/>'
            + '</cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>');
        return zip.generateAsync({ type: 'base64', compression: 'DEFLATE' });
    }
    function currentFilteredReport() {
        const rows = reportTable.rows({ search: 'applied' }).data().toArray();
        const totals = rows.reduce((result, row) => ({
            budget: result.budget + row.expected,
            novelty: result.novelty + row.novelty,
            pending: result.pending + row.pending,
            overtime: result.overtime + row.overtime
        }), { budget: 0, novelty: 0, pending: 0, overtime: 0 });
        return { rows, totals };
    }
    function setEmailFeedback(message, type) {
        emailFeedback.textContent = message;
        emailFeedback.className = `alert alert-${type}`;
    }
    composeButton.addEventListener('click', () => {
        if (!currentReportPeriod) return;
        const { rows, totals } = currentFilteredReport();
        document.getElementById('alertas-diarias-email-subject').value =
            `Informe de horas por reportar y extras | ${dayLabel(currentReportPeriod.start)} al ${dayLabel(currentReportPeriod.end)}`;
        document.getElementById('alertas-diarias-email-body').value =
            emailBody(rows, totals, currentReportPeriod.start, currentReportPeriod.end);
        emailFeedback.classList.add('d-none');
    });
    emailForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!currentReportPeriod) return;
        emailSendButton.disabled = true;
        emailSendButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Enviando...';
        emailFeedback.classList.add('d-none');
        try {
            const { rows, totals } = currentFilteredReport();
            const attachment = await createWorkbook(rows, totals, currentReportPeriod.start, currentReportPeriod.end);
            const response = await fetch('/Produccion/api/alertas-diarias/enviar', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    to: document.getElementById('alertas-diarias-email-to').value,
                    subject: document.getElementById('alertas-diarias-email-subject').value,
                    message: document.getElementById('alertas-diarias-email-body').value,
                    startDate: currentReportPeriod.start,
                    endDate: currentReportPeriod.end,
                    attachment
                })
            });
            const result = await response.json().catch(() => ({}));
            if (!response.ok || result.success !== true) {
                throw new Error(result.message || 'No fue posible enviar el informe.');
            }
            emailForm.reset();
            emailModalElement.addEventListener('hidden.bs.modal', () => {
                showSweetAlert({
                    icon: 'success',
                    title: 'Correo enviado',
                    text: 'Informe y archivo adjunto enviado correctamente....',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#198754'
                });
            }, { once: true });
            emailModal.hide();
        } catch (error) {
            setEmailFeedback(error instanceof Error ? error.message : 'No fue posible enviar el informe.', 'danger');
        } finally {
            emailSendButton.disabled = false;
            emailSendButton.innerHTML = '<i class="ti ti-send me-1"></i>Enviar correo';
        }
    });
    function escapeHtml(value) {
        return $('<span>').text(value == null ? '' : String(value)).prop('outerHTML');
    }
    function request(url) {
        return fetch(url, { credentials: 'same-origin', headers: { Accept: 'application/json' } }).then(async (response) => {
            const payload = await response.json().catch(() => ({}));
            if (!response.ok || payload.success === false) {
                throw new Error(payload.message || payload.error || `No fue posible consultar ${url}.`);
            }
            return payload;
        });
    }
    function minutes(value) {
        const match = String(value || '').match(/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/);
        if (!match) return null;
        const hour = Number(match[1]);
        const minute = Number(match[2]);
        const second = Number(match[3] || 0);
        if (hour > 23 || minute > 59 || second > 59) return null;
        return hour * 60 + minute + second / 60;
    }
    function scheduleHours(schedule) {
        const entry = minutes(valueFrom(schedule, ['Entrada', 'entrada']));
        const exit = minutes(valueFrom(schedule, ['Salida', 'salida']));
        const lunch = Number(valueFrom(schedule, ['AlmuerzoMinutos', 'almuerzoMinutos', 'almuerzo_minutos']));
        if (entry === null || exit === null || !Number.isFinite(lunch) || lunch < 0 || exit <= entry) {
            throw new Error('Hay un horario laboral incompleto o inválido. Corrígelo en Parámetros > Horarios.');
        }
        return Math.max(0, (exit - entry - lunch) / 60);
    }
    function employeeId(row) {
        return String(valueFrom(row, ['Cedula', 'cedula', 'IdEmpleado', 'idEmpleado', 'id_empleado', 'idOperario', 'IdOperario', 'id_operario']) || '').trim();
    }
    function identifiers(row) {
        return [...new Set([
            'Cedula', 'idEmpleado', 'IdEmpleado', 'id_empleado', 'idOperario', 'IdOperario', 'id_operario'
        ].map((key) => String(valueFrom(row, [key]) || '').trim()).filter(Boolean))];
    }
    function employeeKey(row) {
        const id = employeeId(row);
        if (id) return `id:${id}`;
        return `name:${normalize(valueFrom(row, ['Nombres', 'nombres', 'Nombre', 'nombre']))}`;
    }
    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    }
    function setText(id, value) {
        document.getElementById(id).textContent = value;
    }
    function buildReport(employees, laborRows, noveltyRows, schedules, holidays, days) {
        const employmentPeriods = employees.map((employee) => {
            const start = employmentDate(valueFrom(employee, ['FechaIngreso', 'fecha_ingreso']), employee, 'fecha de ingreso', true);
            const end = employmentDate(valueFrom(employee, ['FechaRetiro', 'fecha_retiro']), employee, 'fecha de retiro', false);
            if (end && end < start) {
                throw new Error(`El empleado ${employeeId(employee) || valueFrom(employee, ['Nombres', 'nombres', 'Nombre', 'nombre']) || '(sin identificar)'} tiene una fecha de retiro anterior a la fecha de ingreso.`);
            }
            return { employee, start, end };
        });
        const employeeById = new Map();
        employmentPeriods.forEach(({ employee }) => identifiers(employee).forEach((id) => employeeById.set(id, employee)));
        const employeeByName = new Map(employmentPeriods.map(({ employee }) => [
            normalize(valueFrom(employee, ['Nombres', 'nombres', 'Nombre', 'nombre'])),
            employee
        ]).filter(([name]) => name));
        const dailyTotals = new Map();
        const unmatched = { labor: 0, novelty: 0 };
        const add = (records, kind) => records.forEach((record) => {
            const id = identifiers(record)[0] || '';
            const name = normalize(valueFrom(record, ['Operario', 'operario', 'Nombre', 'nombre', 'Empleado', 'empleado']));
            const employee = (id && employeeById.get(id)) || (name && employeeByName.get(name));
            const date = toIsoDate(valueFrom(record, ['Fecha', 'fecha', 'FechaInicio', 'fechaInicio', 'fecha_inicio']));
            if (!employee || !date || !days.includes(date)) {
                if (date && days.includes(date)) unmatched[kind] += 1;
                return;
            }
            const key = `${employeeKey(employee)}|${date}`;
            if (!dailyTotals.has(key)) dailyTotals.set(key, { labor: 0, novelty: 0 });
            dailyTotals.get(key)[kind] += parseHours(valueFrom(record, ['Horas', 'horas']));
        });
        add(laborRows, 'labor');
        add(noveltyRows, 'novelty');

        const holidaySet = new Set(holidays.map((row) => toIsoDate(valueFrom(row, ['Fecha', 'fecha']))).filter(Boolean));
        const scheduleByWeekday = new Map();
        schedules.forEach((schedule) => {
            const weekday = Number(valueFrom(schedule, ['DiaSemana', 'DíaSemana', 'dia_semana', 'diaSemana']));
            if (scheduleByWeekday.has(weekday)) {
                throw new Error(`Hay más de un horario configurado para el día ${weekday}. Corrígelo en Parámetros > Horarios.`);
            }
            scheduleByWeekday.set(weekday, schedule);
        });
        const reportRows = [];
        let budget = 0;
        let noveltyTotal = 0;
        let pendingTotal = 0;
        let overtimeTotal = 0;
        const today = new Date();
        const todayIso = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
        days.forEach((date) => {
            const [year, month, day] = date.split('-').map(Number);
            const weekday = new Date(year, month - 1, day).getDay();
            const hasEmployedEmployees = employmentPeriods.some(({ start, end }) =>
                date >= start && (!end || date <= end)
            );
            if (weekday >= 1 && weekday <= 5 && !holidaySet.has(date) && hasEmployedEmployees && !scheduleByWeekday.has(weekday)) {
                throw new Error(`No hay horario laboral configurado para ${dayLabel(date)}. Corrígelo en Parámetros > Horarios.`);
            }
            const schedule = weekday >= 1 && weekday <= 5 && !holidaySet.has(date)
                ? scheduleByWeekday.get(weekday)
                : null;
            const expected = schedule ? scheduleHours(schedule) : 0;
            employmentPeriods.forEach(({ employee, start, end }) => {
                if (date < start || (end && date > end)) return;
                const key = `${employeeKey(employee)}|${date}`;
                const registered = dailyTotals.get(key) || { labor: 0, novelty: 0 };
                if (!expected && !registered.labor && !registered.novelty) return;
                const regularLabor = Math.min(registered.labor, expected);
                const overtime = Math.max(registered.labor - expected, 0);
                const pending = date > todayIso ? 0 : Math.max(expected - regularLabor - registered.novelty, 0);
                const outOfScheduleNovelty = registered.novelty > 0 && expected === 0;
                const overReported = expected > 0 && registered.novelty + regularLabor > expected;
                let status = 'Completo';
                let statusClass = 'text-bg-success';
                if (date > todayIso) {
                    status = 'Jornada futura';
                    statusClass = 'text-bg-secondary';
                } else if (!expected) {
                    status = outOfScheduleNovelty ? 'Novedad en día no programado' : 'Sin jornada programada';
                    statusClass = outOfScheduleNovelty ? 'text-bg-danger' : 'text-bg-secondary';
                } else if (registered.novelty > expected || overReported) {
                    status = 'Revisar posible exceso';
                    statusClass = 'text-bg-danger';
                } else if (pending > 0) {
                    status = 'Horas por reportar';
                    statusClass = 'text-bg-warning';
                } else if (overtime > 0) {
                    status = 'Con horas extras';
                    statusClass = 'text-bg-primary';
                } else if (registered.novelty > 0 && registered.labor > 0) {
                    status = 'Mano de obra + novedad';
                    statusClass = 'text-bg-info';
                }
                budget += expected;
                noveltyTotal += registered.novelty;
                pendingTotal += pending;
                overtimeTotal += overtime;
                reportRows.push({
                    date,
                    employee: String(valueFrom(employee, ['Nombres', 'nombres', 'Nombre', 'nombre']) || 'Sin nombre'),
                    cargo: String(valueFrom(employee, ['Cargo', 'cargo', 'puesto']) || '—'),
                    expected,
                    labor: registered.labor,
                    novelty: registered.novelty,
                    pending,
                    overtime,
                    status,
                    statusClass
                });
            });
        });
        return { reportRows, budget, noveltyTotal, pendingTotal, overtimeTotal, unmatched };
    }
    function render(report, start, end) {
        currentReportPeriod = { start, end };
        composeButton.disabled = false;
        setText('alertas-diarias-range-label', `Periodo consultado: ${dayLabel(start)} al ${dayLabel(end)}`);
        reportTable.search('');
        reportTable.column(8).search('', true, false);
        statusFilter.value = '';
        reportTable.clear();
        reportTable.rows.add(report.reportRows);
        reportTable.draw();
        const warnings = [];
        if (report.unmatched.labor) warnings.push(`${report.unmatched.labor} registro(s) de mano de obra no se pudieron asociar con el personal registrado.`);
        if (report.unmatched.novelty) warnings.push(`${report.unmatched.novelty} registro(s) de novedades no se pudieron asociar con el personal registrado.`);
        warningBox.textContent = warnings.join(' ');
        warningBox.classList.toggle('d-none', warnings.length === 0);
    }
    statusFilter.addEventListener('change', () => {
        const status = statusFilter.value;
        reportTable.column(8).search(status ? `^${status.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}$` : '', true, false).draw();
    });
    excludeCargosFilter.addEventListener('change', () => reportTable.draw());
    async function load() {
        errorBox.classList.add('d-none');
        warningBox.classList.add('d-none');
        currentReportPeriod = null;
        composeButton.disabled = true;
        const start = startInput.value;
        const end = endInput.value;
        if (!start || !end) return showError('Seleccione las fechas inicial y final.');
        if (start > end) return showError('La fecha inicial no puede ser posterior a la final.');
        const params = new URLSearchParams({ fecha_inicio: start, fecha_fin: end });
        const schedulesPayload = await request(urls.schedules);
        const holidaysPayload = await request(urls.holidays);
        const employeesPayload = await request(urls.employees);
        const laborPayload = await request(`${urls.labor}?${params}`);
        const noveltyPayload = await request(`${urls.novelties}?${params}`);
        const employees = rowsFrom(employeesPayload, ['empleados', 'empleado', 'personal', 'personales', 'data', 'rows']);
        const laborRows = rowsFrom(laborPayload, ['horas_hombre', 'data', 'rows', 'results']);
        const noveltyRows = rowsFrom(noveltyPayload, ['novedades', 'data', 'rows', 'results']);
        const schedules = rowsFrom(schedulesPayload, ['horarios', 'horarios_laborales', 'data', 'rows']);
        const holidays = rowsFrom(holidaysPayload, ['festivos', 'data', 'rows']);
        const report = buildReport(employees, laborRows, noveltyRows, schedules, holidays, isoDays(start, end));
        render(report, start, end);
    }
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        runLoad();
    });
    function runLoad() {
        const searchButton = document.getElementById('alertas-diarias-search');
        searchButton.disabled = true;
        load()
            .catch((error) => showError(error instanceof Error ? error.message : 'No fue posible generar las alertas.'))
            .finally(() => { searchButton.disabled = false; });
    }
    const now = new Date();
    const today = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
    startInput.value = today;
    endInput.value = today;
    runLoad();
})();
</script>
