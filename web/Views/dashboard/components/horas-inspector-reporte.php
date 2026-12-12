<style>
    #horas-inspector-reporte-table_wrapper .dt-buttons { margin-bottom: 1rem; }
    #horas-inspector-reporte-table_wrapper .dt-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 52px;
        padding: .15rem .35rem;
        font-size: .65rem;
        border-radius: .25rem !important;
    }
    #horas-inspector-reporte-table_wrapper .dt-buttons .dt-button + .dt-button,
    #horas-inspector-reporte-table_wrapper .dt-buttons .btn-group + .btn-group {
        margin-left: .35rem !important;
    }
    #horas-inspector-reporte-table_wrapper .dt-buttons {
        gap: .35rem !important;
    }
    #horas-inspector-reporte-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }
    #hir-dashboard .production-kpi-card {
        height: 164px;
        overflow: hidden;
        border: 0;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(30, 41, 59, .08);
    }
    #hir-dashboard .production-kpi-card .card-body {
        height: 100%;
        min-height: 0;
        padding: 1.2rem;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }
    #hir-dashboard .production-kpi-icon {
        float: none;
        display: block;
        width: 100%;
        height: 1.35rem;
        line-height: 1.35rem;
        margin-bottom: .35rem;
        flex: 0 0 1.35rem;
    }
    #hir-dashboard .production-kpi-label {
        min-height: 1.2rem;
        margin-bottom: .4rem;
    }
    #hir-dashboard .production-kpi-value {
        margin-top: auto;
        margin-bottom: .25rem;
    }
</style>

<section class="page-header">
    <h1 class="mb-1">Reporte de horas de inspector</h1>
    <!-- <p class="text-muted mb-0">Consulte y descargue reportes por periodo, inspector, proyecto o actividad.</p> -->
</section>

<div id="horas-inspector-reporte-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card production-dashboard-card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="mb-1">Filtros de horas de inspector</h5>
            <button class="btn btn-light" id="hir-clear" type="button">Limpiar filtros</button>
        </div>
        <form id="horas-inspector-reporte-form" class="row g-3 align-items-end">
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="hir-fecha-inicio">Fecha inicial</label>
                <input id="hir-fecha-inicio" class="form-control" name="fecha_inicio" type="date" required>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="hir-fecha-fin">Fecha final</label>
                <input id="hir-fecha-fin" class="form-control" name="fecha_fin" type="date" required>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="hir-reporte">Tipo de reporte</label>
                <select id="hir-reporte" class="form-select" name="reporte">
                    <option value="dashboard">Dashboard</option>
                    <option value="resumen">Resumen</option>
                    <option value="proyecto">Proyecto</option>
                    <option value="actividad">Actividad</option>
                    <option value="inspector">Inspector</option>
                    <option value="dia">Día</option>
                    <option value="mes">Mes</option>
                    <option value="proyecto-actividad">Proyecto - actividad</option>
                    <option value="detalle">Detalle</option>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="hir-inspector">Inspector</label>
                <select id="hir-inspector" class="form-select" name="CedulaInspector">
                    <option value="">Todos</option>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="hir-proyecto">Proyecto</label>
                <select id="hir-proyecto" class="form-select" name="idProyecto">
                    <option value="">Todos</option>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="hir-actividad">Actividad</label>
                <select id="hir-actividad" class="form-select" name="Actividad">
                    <option value="">Todas</option>
                </select>
            </div>
            <div class="col-12">
                <button id="hir-generate" class="btn btn-primary" type="submit">Generar reporte</button>
                <span id="hir-load-status" class="ms-2 text-muted" aria-live="polite"></span>
            </div>
        </form>
    </div>
</section>

<section id="hir-dashboard" class="d-none">
    <div id="hir-summary" class="row"></div>
    <div class="row g-3 mb-3">
        <div class="col-12 col-xl-8">
            <div class="card production-dashboard-card h-100">
                <div class="card-body">
                    <h5 class="mb-1">Horas por proyecto</h5>
                    <div id="hir-proyectos-chart" aria-label="Gráfico de horas por proyecto"></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4">
            <div class="card production-dashboard-card h-100">
                <div class="card-body">
                    <h5 class="mb-1">Horas por actividad</h5>
                    <div id="hir-actividades-chart" aria-label="Gráfico de distribución de horas por actividad"></div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card production-dashboard-card">
                <div class="card-body">
                    <h5 class="mb-1">Horas por actividad y proyecto</h5>
                    <div id="hir-actividades-proyecto-chart" aria-label="Gráfico de horas por actividad y proyecto"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="horas-inspector-reporte-table" class="table table-striped table-hover w-100">
                <thead><tr></tr></thead>
            </table>
        </div>
    </div>
</section>

<script src="../assets/js/plugins/apexcharts.min.js"></script>
<script>
(() => {
    const endpoint = '/Produccion/api/horas-inspector-reporte';
    const inspectorEndpoint = '/Produccion/api/inspectores';
    const projectsEndpoint = '/Produccion/api/parametros/proyectos';
    const activitiesEndpoint = '/Produccion/api/actividades-inspector';
    const table = $('#horas-inspector-reporte-table');
    const dashboard = $('#hir-dashboard');
    let tableApi;
    let projectChart;
    let activityChart;
    let activityProjectChart;
    let catalogsPromise;
    let projectLabels = new Map();
    let projectOptions = [];
    let eligibleProjectCodes = new Set();
    let tableKeys = [];
    let tableFiltersSignature = '';
    let reportGeneration = 0;
    let lastDashboardData;
    let lastDashboardFilters;
    let lastInspectorsByProjectActivity;

    const message = (payload) => payload && (payload.mensaje || payload.message || payload.error) || 'No fue posible generar el reporte.';
    const valueFrom = (row, keys) => {
        const key = keys.find((candidate) => row && row[candidate] !== undefined && row[candidate] !== null);
        return key ? row[key] : '';
    };
    const catalogRowsFrom = (payload, keys) => {
        if (Array.isArray(payload)) return payload;
        for (const key of keys) {
            if (Array.isArray(payload && payload[key])) return payload[key];
        }
        return [];
    };
    const labelFor = (key) => ({
        idProyecto: 'Código proyecto',
        Proyecto: 'Proyecto',
        Actividad: 'Actividad',
        DescripcionActividad: 'Actividad',
        TotalHoras: 'Total horas',
        PromedioHorasRegistro: 'Promedio horas por registro',
        DiasTrabajados: 'Días trabajados',
        CedulaInspector: 'Cédula inspector',
        Inspectores: 'Inspectores'
    }[key] || key.replace(/([a-z])([A-Z])/g, '$1 $2').replace(/[_-]+/g, ' '));
    const safeText = (value) => $('<span>').text(value == null || value === '' ? '—' : String(value)).prop('outerHTML');
    const numberFrom = (value) => {
        const number = Number(value);
        return Number.isFinite(number) ? number : 0;
    };
    const formatNumber = (value) => new Intl.NumberFormat('es-CO', { maximumFractionDigits: 2 }).format(numberFrom(value));
    const formatDate = (value) => {
        if (!value) return 'Sin fecha';
        const [year, month, day] = value.split('-');
        return `${day}/${month}/${year}`;
    };
    const errorBox = $('#horas-inspector-reporte-error');
    const loadStatus = $('#hir-load-status');
    const generateButton = $('#hir-generate');
    const showError = (error) => errorBox.text(error.message).removeClass('d-none');
    const dateString = (date) => [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, '0'),
        String(date.getDate()).padStart(2, '0')
    ].join('-');
    const monthRanges = (startDate, endDate) => {
        const start = new Date(`${startDate}T00:00:00`);
        const end = new Date(`${endDate}T00:00:00`);
        const ranges = [];
        for (let cursor = new Date(start.getFullYear(), start.getMonth(), 1); cursor <= end; cursor.setMonth(cursor.getMonth() + 1)) {
            const monthStart = new Date(cursor.getFullYear(), cursor.getMonth(), 1);
            const monthEnd = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 0);
            ranges.push({
                start: dateString(monthStart < start ? start : monthStart),
                end: dateString(monthEnd > end ? end : monthEnd)
            });
        }
        return ranges;
    };
    const groupKeys = {
        porProyecto: ['idProyecto', 'IdProyecto', 'id_proyecto', 'Codigo', 'CodigoProyecto'],
        porActividad: ['Actividad', 'actividad', 'idActividad', 'IdActividad'],
        porInspector: ['CedulaInspector', 'cedulaInspector', 'idInspector', 'IdInspector'],
        porDia: ['Fecha', 'fecha', 'Dia', 'dia'],
        porMes: ['Mes', 'mes', 'Periodo', 'periodo'],
        porProyectoActividad: ['idProyecto', 'IdProyecto', 'id_proyecto', 'Actividad', 'actividad'],
        detalle: ['idHorasInspector', 'IdHorasInspector', 'id_horas_inspector', 'idRegistro', 'IdRegistro']
    };
    const reportKeys = {
        proyecto: 'porProyecto',
        actividad: 'porActividad',
        inspector: 'porInspector',
        dia: 'porDia',
        mes: 'porMes',
        'proyecto-actividad': 'porProyectoActividad',
        detalle: 'detalle'
    };
    const groupKey = (row, report) => {
        const keys = groupKeys[report];
        if (!keys) return JSON.stringify(row);
        const values = report === 'proyecto-actividad' || report === 'porProyectoActividad'
            ? [
                valueFrom(row, ['idProyecto', 'IdProyecto', 'id_proyecto']),
                valueFrom(row, ['Actividad', 'actividad'])
            ]
            : [valueFrom(row, keys)];
        return values.map((value) => String(value == null ? '' : value)).join('|') || JSON.stringify(row);
    };
    const mergeRows = (current, incoming, report) => {
        if (report === 'detalle') return current.concat(incoming);
        if (report === 'resumen') {
            const summary = Object.assign({}, current[0]);
            incoming.forEach((row) => Object.entries(row).forEach(([key, value]) => {
                if (typeof value === 'number' || (typeof value === 'string' && value.trim() !== '' && Number.isFinite(Number(value)))) {
                    summary[key] = numberFrom(summary[key]) + numberFrom(value);
                } else if (summary[key] === undefined) {
                    summary[key] = value;
                }
            }));
            return [summary];
        }
        const merged = new Map(current.map((row) => [groupKey(row, report), row]));
        incoming.forEach((row) => {
            const key = groupKey(row, report);
            const existing = merged.get(key);
            if (!existing) {
                merged.set(key, row);
                return;
            }
            const next = Object.assign({}, existing, row);
            ['TotalHoras', 'Registros'].forEach((field) => {
                if (existing[field] !== undefined || row[field] !== undefined) {
                    next[field] = numberFrom(existing[field]) + numberFrom(row[field]);
                }
            });
            if (existing.PromedioHorasRegistro !== undefined || row.PromedioHorasRegistro !== undefined) {
                const records = numberFrom(existing.Registros) + numberFrom(row.Registros);
                next.PromedioHorasRegistro = records
                    ? numberFrom(next.TotalHoras) / records
                    : numberFrom(row.PromedioHorasRegistro);
            }
            merged.set(key, next);
        });
        return [...merged.values()];
    };
    const reportRowsFrom = (data, report) => {
        if (Array.isArray(data)) return data;
        if (report === 'resumen' && data && !Array.isArray(data)) {
            return data.resumen ? [data.resumen] : [data];
        }
        const key = reportKeys[report];
        return data && Array.isArray(data[key]) ? data[key] : [];
    };
    const mergeDashboardData = (current, incoming) => {
        const merged = Object.assign({}, current);
        ['porProyecto', 'porActividad', 'porInspector', 'porDia', 'porMes', 'porProyectoActividad'].forEach((key) => {
            const rows = Array.isArray(incoming && incoming[key]) ? incoming[key] : [];
            merged[key] = mergeRows(merged[key] || [], rows, key);
        });
        const incomingSummary = incoming && incoming.resumen && !Array.isArray(incoming.resumen)
            ? incoming.resumen
            : {};
        const summary = Object.assign({}, current && current.resumen);
        Object.entries(incomingSummary).forEach(([key, value]) => {
            if (typeof value === 'number' || (typeof value === 'string' && value.trim() !== '' && Number.isFinite(Number(value)))) {
                summary[key] = numberFrom(summary[key]) + numberFrom(value);
            } else if (summary[key] === undefined) {
                summary[key] = value;
            }
        });
        [
            ['Inspectores', 'porInspector'],
            ['Proyectos', 'porProyecto'],
            ['Actividades', 'porActividad'],
            ['DiasTrabajados', 'porDia']
        ].forEach(([summaryKey, rowsKey]) => {
            if (merged[rowsKey].length) summary[summaryKey] = merged[rowsKey].length;
        });
        merged.resumen = summary;
        return merged;
    };

    const updateProjectOptions = () => {
        const select = $('#hir-proyecto');
        const selectedProject = select.val();
        select.empty().append($('<option>').val('').text('Todos'));
        projectOptions.filter((project) => eligibleProjectCodes.has(String(project.value))).forEach((project) => {
            $('<option>').val(String(project.value)).text(String(project.label)).appendTo(select);
        });
        select.val(eligibleProjectCodes.has(String(selectedProject)) ? selectedProject : '');
    };

    const projectCodesWithHours = (data) => new Set(
        (Array.isArray(data && data.porProyecto) ? data.porProyecto : [])
            .filter((row) => numberFrom(valueFrom(row, ['TotalHoras'])) > 0)
            .map((row) => String(valueFrom(row, ['idProyecto', 'IdProyecto', 'id_proyecto', 'Codigo', 'CodigoProyecto']) || ''))
            .filter(Boolean)
    );

    async function loadCatalogs() {
        if (!catalogsPromise) {
            catalogsPromise = Promise.all([inspectorEndpoint, projectsEndpoint, activitiesEndpoint].map(async (url) => {
                const response = await fetch(url, { credentials: 'same-origin', headers: { Accept: 'application/json' } });
                const payload = await response.json().catch(() => ({}));
                if (!response.ok || payload.success === false) throw new Error(message(payload));
                return payload;
            })).then(([inspectorsPayload, projectsPayload, activitiesPayload]) => {
                const inspectors = catalogRowsFrom(inspectorsPayload, ['inspectores', 'inspector', 'data', 'rows'])
                    .map((row) => ({
                        value: valueFrom(row, ['Cedula', 'cedula']),
                        label: valueFrom(row, ['Nombre', 'nombre', 'Nombres', 'nombres'])
                    }))
                    .filter((option) => option.value !== '' && option.label !== '');
                const projects = catalogRowsFrom(projectsPayload, ['proyectos', 'proyecto', 'data', 'rows'])
                    .map((row) => {
                        const code = valueFrom(row, ['Codigo', 'codigo', 'Código', 'CodigoProyecto', 'idProyecto']);
                        const description = valueFrom(row, ['Descripcion', 'descripcion', 'Descripción', 'description', 'Nombre', 'nombre']);
                        const label = valueFrom(row, ['CodigoDescripcion', 'codigoDescripcion', 'codigo_descripcion']) ||
                            [code, description].filter(Boolean).join(' - ');
                        return { value: code, label };
                    })
                    .filter((option) => option.value !== '' && option.label !== '');
                const activities = catalogRowsFrom(activitiesPayload, [
                    'actividades_inspector', 'actividadesInspector', 'actividades', 'data', 'rows'
                ]).map((row) => ({
                    value: valueFrom(row, ['Actividad', 'actividad']),
                    label: valueFrom(row, ['Descripcion', 'Descripción', 'description'])
                })).filter((option) => option.value !== '' && option.label !== '');

                [
                    ['#hir-inspector', inspectors, 'Todos'],
                    ['#hir-actividad', activities, 'Todas']
                ].forEach(([selector, options, emptyLabel]) => {
                    const select = $(selector);
                    options.forEach((option) => $('<option>').val(String(option.value)).text(String(option.label)).appendTo(select));
                });
                projectOptions = projects;
                updateProjectOptions();
                projectLabels = new Map(projects.map((project) => [String(project.value), String(project.label)]));
            }).catch((error) => {
                catalogsPromise = null;
                throw error;
            });
        }
        return catalogsPromise;
    }

    const projectLabel = (row) => {
        const code = String(valueFrom(row, ['idProyecto', 'IdProyecto', 'id_proyecto']) || '');
        const catalogLabel = projectLabels.get(code);
        if (catalogLabel) return catalogLabel;
        const description = String(valueFrom(row, ['Proyecto', 'DescripcionProyecto', 'Descripcion']) || '');
        return code && description && !description.startsWith(code) ? `${code} - ${description}` : description || code || 'Sin proyecto';
    };
    const activityLabel = (row) => String(valueFrom(row, ['DescripcionActividad', 'Actividad', 'actividad']) || 'Sin actividad');
    const projectActivityKey = (row) => [
        String(valueFrom(row, ['idProyecto', 'IdProyecto', 'id_proyecto']) || ''),
        String(valueFrom(row, ['Actividad', 'actividad']) || '')
    ].join('|');

    function renderTable(rows, filters) {
        const activeRows = rows;
        const filtersSignature = JSON.stringify(filters);
        const keys = [...new Set(rows.flatMap((row) => Object.keys(row || {}).filter((key) =>
            row[key] === null || ['string', 'number', 'boolean'].includes(typeof row[key])
        )))];
        if (!keys.length) keys.push('Resultado');
        if (tableApi && filtersSignature === tableFiltersSignature &&
            keys.length === tableKeys.length && keys.every((key, index) => key === tableKeys[index])) {
            tableApi.clear().rows.add(activeRows).draw();
            return;
        }
        if (tableApi) tableApi.destroy();
        tableApi = null;
        tableKeys = keys;
        tableFiltersSignature = filtersSignature;
        table.empty().append(
            $('<thead>').append($('<tr>').append(keys.map((key) => $('<th>').text(labelFor(key))))),
            $('<tbody>')
        );
        const inspectorLabel = $('#hir-inspector option:selected').text();
        const projectFilterLabel = $('#hir-proyecto option:selected').text();
        const activityFilterLabel = $('#hir-actividad option:selected').text();
        const filterSummary = [
            `Periodo: ${formatDate(filters.fecha_inicio)} - ${formatDate(filters.fecha_fin)}`,
            `Tipo: ${$('#hir-reporte option:selected').text()}`,
            `Inspector: ${filters.CedulaInspector ? inspectorLabel : 'Todos'}`,
            `Proyecto: ${filters.idProyecto ? projectFilterLabel : 'Todos'}`,
            `Actividad: ${filters.Actividad ? activityFilterLabel : 'Todas'}`
        ].join(' | ');
        const fileDates = `${filters.fecha_inicio}_${filters.fecha_fin}`;
        tableApi = table.DataTable({
            data: activeRows,
            columns: keys.map((key) => ({
                data: null,
                defaultContent: '—',
                render: (_, type, row) => {
                    const value = row && row[key];
                    return type === 'display' ? safeText(value) : (value == null ? '' : value);
                }
            })),
            dom: 'Blfrtip',
            buttons: [{
                extend: 'excelHtml5',
                text: 'Excel',
                className: 'btn-success',
                title: 'Reporte de horas de inspector',
                filename: `reporte_horas_inspector_${fileDates}`,
                messageTop: filterSummary,
                exportOptions: { columns: ':visible' },
                action: function (event, dataTable, button, config) {
                    config.messageTop = filterSummary;
                    config.filename = `reporte_horas_inspector_${fileDates}`;
                    $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, event, dataTable, button, config);
                }
            }],
            responsive: true,
            deferRender: true,
            searchDelay: 350,
            pageLength: 25,
            language: { search: 'Buscar:', lengthMenu: 'Mostrar _MENU_ registros', emptyTable: 'No hay datos para los filtros seleccionados.' }
        });
    }

    function renderSummary(summary) {
        const metrics = [
            ['Total de horas', summary.TotalHoras, 'ti-clock', 'Horas registradas'],
            ['Registros', summary.Registros, 'ti-clipboard-list', 'En los filtros seleccionados'],
            ['Inspectores', summary.Inspectores, 'ti-users', 'Con horas registradas'],
            ['Proyectos', summary.Proyectos, 'ti-folders', 'Con horas registradas'],
            ['Actividades', summary.Actividades, 'ti-tool', 'Con horas registradas'],
            ['Días trabajados', summary.DiasTrabajados, 'ti-calendar', 'En el período consultado']
        ];
        const container = $('#hir-summary').empty();
        metrics.forEach(([label, value, icon, detail]) => {
            const card = $('<div class="col-sm-6 col-xl-4 col-xxl-2">').append(
                $('<div class="card production-kpi-card">').append(
                    $('<div class="card-body">').append(
                        $('<i>', { class: `ti ${icon} production-kpi-icon`, 'aria-hidden': 'true' }),
                        $('<p class="production-kpi-label">').text(label),
                        $('<h3 class="production-kpi-value">').text(formatNumber(value)),
                        $('<p class="mb-0 text-muted small">').text(detail)
                    )
                )
            );
            container.append(card);
        });
    }

    function renderChart(containerId, previous, options, emptyMessage) {
        if (previous) previous.destroy();
        const container = document.getElementById(containerId);
        container.replaceChildren();
        const hasData = options.series.some((series) =>
            Array.isArray(series.data) ? series.data.length > 0 : numberFrom(series) > 0
        );
        if (!hasData) {
            container.classList.add('d-flex', 'align-items-center', 'justify-content-center', 'text-muted');
            container.textContent = emptyMessage;
            return null;
        }
        container.classList.remove('d-flex', 'align-items-center', 'justify-content-center', 'text-muted');
        const chart = new ApexCharts(container, options);
        chart.render();
        return chart;
    }

    function renderCharts(data) {
        const projects = Array.isArray(data.porProyecto) ? data.porProyecto : [];
        const projectData = [...projects].sort((a, b) => numberFrom(valueFrom(b, ['TotalHoras'])) - numberFrom(valueFrom(a, ['TotalHoras'])));
        projectChart = renderChart('hir-proyectos-chart', projectChart, {
            chart: { type: 'bar', height: 320, toolbar: { show: false } },
            series: [{ name: 'Horas', data: projectData.map((row) => numberFrom(valueFrom(row, ['TotalHoras']))) }],
            colors: ['#1890ff'],
            plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
            dataLabels: { enabled: false },
            xaxis: { categories: projectData.map(projectLabel), labels: { rotate: -45 } },
            yaxis: { title: { text: 'Horas' }, min: 0, labels: { formatter: (value) => formatNumber(Number(value)) } },
            tooltip: { y: { formatter: (value) => `${formatNumber(value)} horas` } },
            noData: { text: 'No hay proyectos para los filtros seleccionados.' }
        }, 'No hay proyectos para los filtros seleccionados.');

        const activityRows = Array.isArray(data.porProyectoActividad) ? data.porProyectoActividad : [];
        const hoursByActivity = new Map();
        const hoursByProjectActivity = new Map();
        const projectNames = new Map();
        activityRows.forEach((row) => {
            const projectCode = String(valueFrom(row, ['idProyecto', 'IdProyecto', 'id_proyecto']) || '');
            const projectName = projectLabel(row);
            const projectKey = projectCode || projectName;
            const activityCode = String(valueFrom(row, ['Actividad', 'actividad']) || '');
            const activityName = activityLabel(row);
            const activityKey = activityCode || activityName;
            const hours = numberFrom(valueFrom(row, ['TotalHoras']));

            if (!projectNames.has(projectKey)) projectNames.set(projectKey, projectName);
            hoursByActivity.set(activityKey, (hoursByActivity.get(activityKey) || 0) + hours);
            if (!hoursByProjectActivity.has(activityKey)) hoursByProjectActivity.set(activityKey, new Map());
            const projectTotals = hoursByProjectActivity.get(activityKey);
            projectTotals.set(projectKey, (projectTotals.get(projectKey) || 0) + hours);
        });

        const rankedActivities = [...hoursByActivity.entries()].sort((a, b) => b[1] - a[1]);
        activityChart = renderChart('hir-actividades-chart', activityChart, {
            chart: { type: 'donut', height: 320 },
            series: rankedActivities.map(([, hours]) => hours),
            labels: rankedActivities.map(([key]) => {
                const row = activityRows.find((item) => String(valueFrom(item, ['Actividad', 'actividad']) || '') === key);
                return row ? activityLabel(row) : key;
            }),
            legend: { position: 'bottom' },
            dataLabels: { formatter: (percent) => `${percent.toFixed(1)}%` },
            tooltip: { y: { formatter: (value) => `${formatNumber(value)} horas` } },
            noData: { text: 'No hay actividades para los filtros seleccionados.' }
        }, 'No hay actividades para los filtros seleccionados.');

        const projectEntries = [...projectNames.entries()];
        const rankedActivityKeys = [...hoursByProjectActivity.keys()].sort((a, b) =>
            (hoursByActivity.get(b) || 0) - (hoursByActivity.get(a) || 0)
        );
        const palette = [
            '#2563eb', '#dc2626', '#059669', '#9333ea', '#ea580c',
            '#0891b2', '#be123c', '#4d7c0f', '#7c3aed', '#0f766e',
            '#c2410c', '#1d4ed8', '#a21caf', '#15803d', '#b45309',
            '#0369a1', '#9f1239', '#4338ca', '#047857', '#a16207'
        ];
        activityProjectChart = renderChart('hir-actividades-proyecto-chart', activityProjectChart, {
            chart: { type: 'bar', height: Math.max(320, projectEntries.length * 48), stacked: true, toolbar: { show: false } },
            series: rankedActivityKeys.map((activityKey) => {
                const projectTotals = hoursByProjectActivity.get(activityKey);
                const row = activityRows.find((item) => String(valueFrom(item, ['Actividad', 'actividad']) || '') === activityKey);
                return {
                    name: row ? activityLabel(row) : activityKey,
                    data: projectEntries.map(([projectKey]) => projectTotals.get(projectKey) || 0)
                };
            }),
            xaxis: {
                categories: projectEntries.map(([, name]) => name),
                min: 0,
                title: { text: 'Horas por actividad' },
                labels: { formatter: (value) => formatNumber(Number(value)) }
            },
            plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '65%' } },
            dataLabels: {
                enabled: true,
                formatter: (value) => value > 0 ? formatNumber(value) : ''
            },
            legend: { position: 'bottom', horizontalAlign: 'left' },
            colors: rankedActivityKeys.map((_, index) => palette[index % palette.length]),
            tooltip: { y: { formatter: (value) => `${formatNumber(value)} horas` } },
            noData: { text: 'No hay actividades para los filtros seleccionados.' }
        }, 'No hay actividades para los filtros seleccionados.');
    }

    function renderDashboard(filters, data, inspectorsByProjectActivity, updateCharts = true) {
        const summary = data.resumen || {};
        const detailRows = Array.isArray(data.porProyectoActividad) ? data.porProyectoActividad : [];
        const dashboardRows = detailRows.map((row) => ({
            idProyecto: valueFrom(row, ['idProyecto', 'IdProyecto', 'id_proyecto']),
            Proyecto: projectLabel(row),
            Actividad: activityLabel(row),
            TotalHoras: valueFrom(row, ['TotalHoras']),
            Registros: valueFrom(row, ['Registros']),
            Inspectores: [...(inspectorsByProjectActivity.get(projectActivityKey(row)) || [])].join(', ') || '—'
        }));
        renderSummary(summary);
        if (updateCharts) renderCharts(data);
        renderTable(dashboardRows, filters);
    }

    async function fetchReport(filters, generation) {
        const query = new URLSearchParams(Object.entries(filters).filter(([, value]) => String(value).trim() !== ''));
        const response = await fetch(`${endpoint}?${query}`, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        });
        const payload = await response.json().catch(() => ({}));
        if (generation !== reportGeneration) return null;
        if (!response.ok || payload.success === false) throw new Error(message(payload));
        return payload && payload.data !== undefined ? payload.data : payload;
    }

    async function generate(filters) {
        const generation = ++reportGeneration;
        const months = monthRanges(filters.fecha_inicio, filters.fecha_fin);
        let dashboardData = {};
        let reportRows = [];
        let completedParts = 0;
        const inspectorsByProjectActivity = new Map();
        const projectsWithHours = new Set();
        dashboard.removeClass('d-none');
        errorBox.addClass('d-none').empty();
        generateButton.prop('disabled', true);
        try {
            if (!months.length) throw new Error('Seleccione un período válido para generar el reporte.');
            dashboard.toggleClass('d-none', filters.reporte !== 'dashboard');
            for (let index = 0; index < months.length; index += 1) {
                const chunkFilters = Object.assign({}, filters, {
                    fecha_inicio: months[index].start,
                    fecha_fin: months[index].end
                });
                loadStatus.text(`Cargando parte ${index + 1} de ${months.length}: ${formatDate(months[index].start)} - ${formatDate(months[index].end)}...`);
                const data = await fetchReport(chunkFilters, generation);
                if (data === null || generation !== reportGeneration) return;

                let projectData = data;
                if (filters.reporte !== 'dashboard' || filters.idProyecto) {
                    const projectFilters = Object.assign({}, chunkFilters, { reporte: 'dashboard' });
                    delete projectFilters.idProyecto;
                    projectData = await fetchReport(projectFilters, generation);
                    if (projectData === null || generation !== reportGeneration) return;
                }
                projectCodesWithHours(projectData).forEach((code) => projectsWithHours.add(code));

                if (filters.reporte === 'dashboard') {
                    dashboardData = mergeDashboardData(dashboardData, data || {});
                    lastDashboardData = dashboardData;
                    lastDashboardFilters = filters;
                    lastInspectorsByProjectActivity = inspectorsByProjectActivity;
                    renderDashboard(filters, dashboardData, inspectorsByProjectActivity, false);
                    const detailFilters = Object.assign({}, chunkFilters, { reporte: 'detalle' });
                    const detailData = await fetchReport(detailFilters, generation);
                    if (detailData === null || generation !== reportGeneration) return;
                    const inspectorRows = Array.isArray(detailData)
                        ? detailData
                        : Array.isArray(detailData && detailData.detalle) ? detailData.detalle : [];
                    inspectorRows.forEach((row) => {
                        const key = projectActivityKey(row);
                        const name = String(valueFrom(row, ['Inspector', 'NombreInspector', 'nombre_inspector']) || '').trim();
                        if (!name) return;
                        if (!inspectorsByProjectActivity.has(key)) inspectorsByProjectActivity.set(key, new Set());
                        inspectorsByProjectActivity.get(key).add(name);
                    });
                    renderDashboard(filters, dashboardData, inspectorsByProjectActivity, false);
                } else {
                    reportRows = mergeRows(reportRows, reportRowsFrom(data, filters.reporte), filters.reporte);
                    renderTable(reportRows, filters);
                }
                completedParts += 1;
            }
            eligibleProjectCodes = projectsWithHours;
            updateProjectOptions();
            if (filters.reporte === 'dashboard') renderCharts(dashboardData);
            loadStatus.text(`${months.length} ${months.length === 1 ? 'parte cargada' : 'partes cargadas'}.`);
        } catch (error) {
            if (generation === reportGeneration) {
                if (filters.reporte === 'dashboard' && Object.keys(dashboardData).length) renderCharts(dashboardData);
                loadStatus.text(completedParts
                    ? `Carga parcial: ${completedParts} de ${months.length} partes completadas.`
                    : 'No se pudo cargar ninguna parte del reporte.');
                showError(error);
            }
        } finally {
            if (generation === reportGeneration) generateButton.prop('disabled', false);
        }
    }

    $('#horas-inspector-reporte-form').on('submit', function (event) {
        event.preventDefault();
        const filters = Object.fromEntries(new FormData(this).entries());
        if (filters.fecha_inicio > filters.fecha_fin) {
            showError(new Error('La fecha inicial no puede ser posterior a la fecha final.'));
            return;
        }
        generate(filters);
    });
    $('#hir-clear').on('click', function () {
        const form = document.getElementById('horas-inspector-reporte-form');
        form.reset();
        form.elements.fecha_inicio.value = `${new Date().getFullYear()}-${String(new Date().getMonth() + 1).padStart(2, '0')}-01`;
        const lastDay = new Date(new Date().getFullYear(), new Date().getMonth() + 1, 0).getDate();
        form.elements.fecha_fin.value = `${new Date().getFullYear()}-${String(new Date().getMonth() + 1).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;
        $('#hir-inspector, #hir-proyecto, #hir-actividad').val('');
    });
    const form = document.getElementById('horas-inspector-reporte-form');
    const now = new Date();
    form.elements.fecha_inicio.value = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-01`;
    form.elements.fecha_fin.value = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate()).padStart(2, '0')}`;
    $('#hir-inspector, #hir-proyecto, #hir-actividad').one('focus', function () {
        loadCatalogs().then(() => {
            if (lastDashboardData && lastDashboardFilters && lastInspectorsByProjectActivity) {
                renderDashboard(lastDashboardFilters, lastDashboardData, lastInspectorsByProjectActivity);
            }
        }).catch(showError);
    });
    generate(Object.fromEntries(new FormData(form).entries()));
})();
</script>
