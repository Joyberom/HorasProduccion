<style>
    .production-dashboard-card,
    .production-kpi-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(30, 41, 59, .08);
    }

    .production-kpi-card {
        overflow: hidden;
    }

    .production-kpi-card .card-body {
        min-height: 140px;
        padding: 1.2rem;
    }

    .production-kpi-label {
        margin-bottom: .7rem;
        color: #64748b;
        font-size: .82rem;
        font-weight: 600;
    }

    .production-kpi-value {
        margin-bottom: .4rem;
        color: #172554;
        font-size: 1.55rem;
        font-weight: 700;
    }

    .production-kpi-icon {
        float: right;
        color: #2563eb;
        font-size: 1.35rem;
    }
</style>

<section class="card production-dashboard-card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="mb-1">Filtros Horas Hombre</h5>
                <!-- <p class="text-muted mb-0">Filtra todos los indicadores por fechas, proyecto, labor u operario.</p> -->
            </div>
            <button id="produccion-filtros-limpiar" class="btn btn-light" type="button">Limpiar filtros</button>
        </div>
        <form id="produccion-filtros-form" class="row g-3 align-items-end">
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="produccion-filtro-fecha-inicio">Fecha inicial</label>
                <input id="produccion-filtro-fecha-inicio" class="form-control" type="date">
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="produccion-filtro-fecha-fin">Fecha final</label>
                <input id="produccion-filtro-fecha-fin" class="form-control" type="date">
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="produccion-filtro-proyecto">Proyecto</label>
                <select id="produccion-filtro-proyecto" class="form-select">
                    <option value="">Todos los proyectos</option>
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="produccion-filtro-labor">Labor</label>
                <select id="produccion-filtro-labor" class="form-select">
                    <option value="">Todas las labores</option>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="produccion-filtro-operario">Operario</label>
                <select id="produccion-filtro-operario" class="form-select">
                    <option value="">Todos los operarios</option>
                </select>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Aplicar filtros</button>
                <span id="produccion-filtro-error" class="text-danger small ms-2" role="alert"></span>
            </div>
        </form>
    </div>
</section>

<div id="produccion-dashboard-error" class="alert alert-danger d-none" role="alert"></div>

<div class="row">
    <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="card production-kpi-card"><div class="card-body">
            <i class="ti ti-clock-hour-4 production-kpi-icon" aria-hidden="true"></i>
            <p class="production-kpi-label">Horas hombre</p>
            <h3 id="produccion-total-hombre" class="production-kpi-value">0</h3>
            <p class="mb-0 text-muted small"><span id="produccion-registros-hombre">0</span> registros</p>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="card production-kpi-card"><div class="card-body">
            <i class="ti ti-trophy production-kpi-icon" aria-hidden="true"></i>
            <p class="production-kpi-label">Proyecto con más horas</p>
            <h3 id="produccion-proyecto-mas-horas-total" class="production-kpi-value">0</h3>
            <p id="produccion-proyecto-mas-horas" class="mb-0 text-muted small text-truncate">—</p>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="card production-kpi-card"><div class="card-body">
            <i class="ti ti-folders production-kpi-icon" aria-hidden="true"></i>
            <p class="production-kpi-label">Proyectos con horas</p>
            <h3 id="produccion-total-proyectos" class="production-kpi-value">0</h3>
            <p class="mb-0 text-muted small">Con horas registradas</p>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="card production-kpi-card"><div class="card-body">
            <i class="ti ti-users production-kpi-icon" aria-hidden="true"></i>
            <p class="production-kpi-label">Operarios</p>
            <h3 id="produccion-total-operarios" class="production-kpi-value">0</h3>
            <p class="mb-0 text-muted small">En los registros filtrados</p>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="card production-kpi-card"><div class="card-body">
            <i class="ti ti-tool production-kpi-icon" aria-hidden="true"></i>
            <p class="production-kpi-label">Labores</p>
            <h3 id="produccion-total-labores" class="production-kpi-value">0</h3>
            <p class="mb-0 text-muted small">Con horas registradas</p>
        </div></div>
    </div>
    
        <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="card production-kpi-card"><div class="card-body">
            <i class="ti ti-settings production-kpi-icon" aria-hidden="true"></i>
            <p class="production-kpi-label">Horas máquina</p>
            <h3 id="produccion-total-maquina" class="production-kpi-value">0</h3>
            <p class="mb-0 text-muted small"><span id="produccion-registros-maquina">0</span> registros</p>
        </div></div>
    </div>
</div>

<div class="row">
    <div class="col-xl-7">
        <div class="card production-dashboard-card">
            <div class="card-body">
                <h5 class="mb-1">Horas invertidas por proyecto</h5>
                <!-- <p class="text-muted mb-3">Todos los proyectos de los filtros seleccionados, ordenados por horas hombre.</p> -->
                <div id="produccion-horas-proyecto-chart" aria-label="Comparativa de horas por proyecto"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card production-dashboard-card">
            <div class="card-body">
                <h5 class="mb-1">Distribución de horas por labor</h5>
                <!-- <p class="text-muted mb-3">Actividades realizadas según los filtros aplicados.</p> -->
                <div id="produccion-horas-labor-chart" aria-label="Horas por labor"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-7">
        <div class="card production-dashboard-card">
            <div class="card-body">
                <div class="row align-items-end mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold mb-1" for="produccion-selector-proyecto">Detalle de proyecto</label>
                        <select id="produccion-selector-proyecto" class="form-select" disabled>
                            <option value="">Cargando proyectos...</option>
                        </select>
                    </div>
                    <div class="col-md-4 mt-3 mt-md-0">
                        <p class="small text-muted mb-1">Horas del proyecto</p>
                        <strong id="produccion-detalle-horas" class="fs-4">0</strong>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-4">
                        <div class="border rounded p-3 h-100">
                            <p class="small text-muted mb-1">Labores</p>
                            <strong id="produccion-detalle-labores" class="fs-5">0</strong>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="border rounded p-3 h-100">
                            <p class="small text-muted mb-1">Operarios</p>
                            <strong id="produccion-detalle-operarios" class="fs-5">0</strong>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="border rounded p-3 h-100">
                            <p class="small text-muted mb-1">Registros</p>
                            <strong id="produccion-detalle-registros" class="fs-5">0</strong>
                        </div>
                    </div>
                </div>
                <h6 id="produccion-detalle-titulo" class="mb-2">Horas por labor</h6>
                <div id="produccion-detalle-proyecto-chart" aria-label="Detalle de labores del proyecto"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card production-dashboard-card">
            <div class="card-body">
                <h5 class="mb-1">Evolución diaria</h5>
                <p class="text-muted mb-3">Horas hombre registradas por fecha.</p>
                <div id="produccion-evolucion-chart" aria-label="Evolución diaria de horas"></div>
            </div>
        </div>
        <!-- GRAFICO MAQUINARIA
        1. Horas por maquinaria -->
        <!-- <div class="card production-dashboard-card">
            <div class="card-body">
                <h5 class="mb-1">Uso de maquinaria</h5>
                <p class="text-muted mb-3">Horas registradas por equipo.</p>
                <div id="produccion-maquina-chart" aria-label="Horas de máquina por equipo"></div>
            </div>
        </div> -->
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card production-dashboard-card">
            <div class="card-body">
                <h5 class="mb-1">Horas por operario</h5>
                <!-- <p class="text-muted mb-3">Operarios con más horas hombre en los filtros seleccionados.</p> -->
                <div id="produccion-horas-operario-chart" aria-label="Horas por operario"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card production-dashboard-card">
            <div class="card-body">
                <h5 class="mb-3">Ranking de proyectos</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Proyecto</th><th class="text-end">Horas</th><th class="text-end">Registros</th></tr></thead>
                        <tbody id="produccion-lista-proyectos"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card production-dashboard-card">
            <div class="card-body">
                <h5 class="mb-3">Horas por labor</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Labor</th><th class="text-end">Proyectos</th><th class="text-end">Horas</th></tr></thead>
                        <tbody id="produccion-lista-labores"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
(() => {
    const normalize = (value) => String(value ?? '').toLowerCase().replace(/[^a-z0-9]/g, '');
    const valueFrom = (row, aliases) => {
        const accepted = new Set(aliases.map(normalize));
        const key = Object.keys(row || {}).find((candidate) => accepted.has(normalize(candidate)));
        return key ? row[key] : '';
    };
    const rowsFrom = (payload, keys) => {
        if (Array.isArray(payload)) return payload;
        if (!payload || typeof payload !== 'object') return [];
        const accepted = new Set(keys.map(normalize));
        const entry = Object.entries(payload).find(([key, value]) =>
            accepted.has(normalize(key)) && Array.isArray(value));
        if (entry) return entry[1];
        const nested = payload.data ?? payload.result;
        return nested && typeof nested === 'object' ? rowsFrom(nested, keys) : [];
    };
    const hasRowsCollection = (payload, keys) => {
        if (Array.isArray(payload)) return true;
        if (!payload || typeof payload !== 'object') return false;
        const accepted = new Set(keys.map(normalize));
        const hasCollection = Object.entries(payload).some(([key, value]) =>
            accepted.has(normalize(key)) && Array.isArray(value));
        if (hasCollection) return true;
        const nested = payload.data ?? payload.result;
        return nested && typeof nested === 'object' ? hasRowsCollection(nested, keys) : false;
    };
    const numberFrom = (value) => {
        const amount = Number(String(value ?? '').replace(',', '.'));
        return Number.isFinite(amount) ? amount : 0;
    };
    const formatNumber = (value) => value.toLocaleString('es-CO', { maximumFractionDigits: 2 });
    const setText = (id, value) => { document.getElementById(id).textContent = String(value); };
    const request = (url) => fetch(url, {
        credentials: 'same-origin',
        headers: { Accept: 'application/json' }
    }).then(async (response) => {
        const body = await response.text();
        let payload;
        try {
            payload = JSON.parse(body);
        } catch {
            throw new Error(`La respuesta de ${url} no contiene JSON válido (HTTP ${response.status}).`);
        }
        if (!response.ok || payload.success === false) {
            const message = payload.message || payload.error || `No fue posible consultar ${url}.`;
            const detail = typeof payload.detail === 'string' && payload.detail !== ''
                ? ` ${payload.detail}`
                : '';
            throw new Error(`${message} (HTTP ${response.status}).${detail}`);
        }
        return payload;
    });
    const rowDate = (row) => String(valueFrom(row, ['Fecha', 'fecha', 'fechaRegistro']) || '')
        .replace('T', ' ').slice(0, 10);
    const totalFrom = (rows) => rows.reduce((total, row) =>
        total + numberFrom(valueFrom(row, ['Horas', 'horas', 'totalHoras'])), 0);
    const chartInstances = new Map();
    const projectLabels = new Map();
    const laborLabels = new Map();
    let sourceRecords = [];
    let sourceMachines = [];
    let sourceProjects = [];
    let sourceLabors = [];
    let projectsByCode = new Map();

    const renderChart = (key, selector, options) => {
        const oldChart = chartInstances.get(key);
        if (oldChart) oldChart.destroy();
        const chart = new ApexCharts(document.querySelector(selector), options);
        chartInstances.set(key, chart);
        chart.render();
    };
    const drawSelectedProject = (projectCode) => {
        const project = projectsByCode.get(projectCode);
        const labors = project ? Array.from(project.laborTotals, ([name, hours]) => ({ name, hours }))
            .sort((first, second) => second.hours - first.hours) : [];
        setText('produccion-detalle-titulo', project ? `Horas por labor: ${project.name}` : 'Horas por labor');
        setText('produccion-detalle-horas', project ? formatNumber(project.hours) : '0');
        setText('produccion-detalle-labores', project ? project.laborTotals.size : '0');
        setText('produccion-detalle-operarios', project ? project.operators.size : '0');
        setText('produccion-detalle-registros', project ? project.records : '0');
        renderChart('project-detail', '#produccion-detalle-proyecto-chart', {
            chart: { type: 'bar', height: Math.max(260, labors.length * 38), toolbar: { show: false } },
            series: [{ name: 'Horas', data: labors.map(({ hours }) => hours) }],
            colors: ['#2563eb'],
            plotOptions: { bar: { horizontal: true, barHeight: '65%', borderRadius: 4 } },
            dataLabels: { enabled: false },
            xaxis: {
                categories: labors.map(({ name }) => name),
                title: { text: 'Horas' },
                labels: { formatter: (value) => formatNumber(Number(value)) }
            },
            yaxis: { labels: { maxWidth: 250 } },
            tooltip: { y: { formatter: (value) => `${formatNumber(value)} horas` } },
            noData: { text: 'El proyecto seleccionado no tiene labores en este periodo.' }
        });
    };
    const appendCell = (row, value, className = '') => {
        const cell = document.createElement('td');
        cell.textContent = value === null || value === undefined || value === '' ? '—' : String(value);
        if (className) cell.className = className;
        row.appendChild(cell);
        return cell;
    };
    const fillSelect = (select, entries, placeholder, selected = '') => {
        select.replaceChildren();
        const first = document.createElement('option');
        first.value = '';
        first.textContent = placeholder;
        select.appendChild(first);
        entries.forEach(({ value, label }) => {
            const option = document.createElement('option');
            option.value = String(value);
            option.textContent = String(label);
            select.appendChild(option);
        });
        select.value = selected;
    };
    const showError = (error) => {
        const box = document.getElementById('produccion-dashboard-error');
        box.textContent = `No se pudieron cargar los datos del Dashboard: ${error.message}`;
        box.classList.remove('d-none');
        console.error('No se pudieron cargar los datos del Dashboard.', error);
    };
    const currentFilters = () => ({
        start: document.getElementById('produccion-filtro-fecha-inicio').value,
        end: document.getElementById('produccion-filtro-fecha-fin').value,
        project: document.getElementById('produccion-filtro-proyecto').value,
        labor: document.getElementById('produccion-filtro-labor').value,
        operator: document.getElementById('produccion-filtro-operario').value
    });
    const filterRows = (rows, filters, includeLaborAndOperator = true) => rows.filter((row) => {
        const date = rowDate(row);
        if (filters.start && (!date || date < filters.start)) return false;
        if (filters.end && (!date || date > filters.end)) return false;
        if (filters.project && String(valueFrom(row, ['idProyecto'])) !== filters.project) return false;
        if (includeLaborAndOperator && filters.labor
            && String(valueFrom(row, ['idLabor'])) !== filters.labor) return false;
        if (includeLaborAndOperator && filters.operator
            && String(valueFrom(row, ['idOperario'])) !== filters.operator) return false;
        return true;
    });
    const emptyTable = (body, columns, message) => {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = columns;
        cell.className = 'py-4 text-center text-muted';
        cell.textContent = message;
        row.replaceChildren(cell);
        body.replaceChildren(row);
    };
    const fillFilters = () => {
        const projectSelect = document.getElementById('produccion-filtro-proyecto');
        const laborSelect = document.getElementById('produccion-filtro-labor');
        const operatorSelect = document.getElementById('produccion-filtro-operario');
        const selectedProject = projectSelect.value;
        const selectedLabor = laborSelect.value;
        const selectedOperator = operatorSelect.value;
        const dateRecords = filterRows(sourceRecords, {
            start: document.getElementById('produccion-filtro-fecha-inicio').value,
            end: document.getElementById('produccion-filtro-fecha-fin').value,
            project: '',
            labor: '',
            operator: ''
        }, false);
        projectLabels.clear();
        laborLabels.clear();
        sourceProjects.forEach((row) => {
            const code = String(valueFrom(row, ['Codigo', 'codigo', 'CodigoProyecto']) || '').trim();
            const label = String(valueFrom(row, ['CodigoDescripcion']) ||
                [code, valueFrom(row, ['Descripcion', 'descripcion'])].filter(Boolean).join(' - '));
            if (code) projectLabels.set(code, label);
        });
        sourceLabors.forEach((row) => {
            const code = String(valueFrom(row, ['CodigoLabor', 'idLabor']) || '').trim();
            const label = String(valueFrom(row, ['Codigoylabor']) ||
                [code, valueFrom(row, ['Descripcion', 'descripcion'])].filter(Boolean).join(' - '));
            if (code) laborLabels.set(code, label);
        });
        const projectCodes = new Set();
        const laborCodes = new Set();
        const operators = new Map();
        dateRecords.forEach((row) => {
            const projectCode = String(valueFrom(row, ['idProyecto', 'CodigoProyecto']) || '').trim();
            const projectName = String(valueFrom(row, ['Proyecto', 'NombreProyecto']) || '').trim();
            if (projectCode) {
                projectCodes.add(projectCode);
                if (!projectLabels.has(projectCode)) {
                    projectLabels.set(projectCode, projectName || projectCode);
                }
            }

            const laborCode = String(valueFrom(row, ['idLabor', 'CodigoLabor']) || '').trim();
            const laborName = String(valueFrom(row, ['Labor', 'NombreLabor']) || '').trim();
            if (laborCode) {
                laborCodes.add(laborCode);
                if (!laborLabels.has(laborCode)) {
                    laborLabels.set(laborCode, laborName || laborCode);
                }
            }
            const operatorId = String(valueFrom(row, ['idOperario']) || '').trim();
            const operatorName = String(valueFrom(row, ['Operario']) || '').trim();
            if (operatorId && !operators.has(operatorId)) {
                operators.set(operatorId, operatorName ? `${operatorName} (${operatorId})` : operatorId);
            }
        });
        fillSelect(projectSelect,
            Array.from(projectCodes, (value) => ({ value, label: projectLabels.get(value) || value }))
                .sort((first, second) => first.label.localeCompare(second.label)),
            'Todos los proyectos',
            selectedProject);
        fillSelect(laborSelect,
            Array.from(laborCodes, (value) => ({ value, label: laborLabels.get(value) || value }))
                .sort((first, second) => first.label.localeCompare(second.label)),
            'Todas las labores',
            selectedLabor);
        fillSelect(operatorSelect,
            Array.from(operators, ([value, label]) => ({ value, label }))
                .sort((first, second) => first.label.localeCompare(second.label)),
            'Todos los operarios',
            selectedOperator);
    };
    const renderDashboard = () => {
        const filters = currentFilters();
        const records = filterRows(sourceRecords, filters);
        const machines = filterRows(sourceMachines, filters, false);
        const projects = new Map();
        const labors = new Map();
        const operators = new Set();
        const operatorHours = new Map();
        const daily = new Map();
        const machinesByName = new Map();
        records.forEach((row) => {
            const code = String(valueFrom(row, ['idProyecto']) || 'Sin proyecto').trim();
            const name = projectLabels.get(code) || String(valueFrom(row, ['Proyecto']) || code);
            const laborCode = String(valueFrom(row, ['idLabor']) || 'Sin labor').trim();
            const laborName = laborLabels.get(laborCode) || String(valueFrom(row, ['Labor']) || laborCode);
            const hours = numberFrom(valueFrom(row, ['Horas']));
            const project = projects.get(code) || {
                code, name, hours: 0, records: 0, laborTotals: new Map(), operators: new Set()
            };
            project.hours += hours;
            project.records += 1;
            project.laborTotals.set(laborName, (project.laborTotals.get(laborName) || 0) + hours);
            projects.set(code, project);
            labors.set(laborName, (labors.get(laborName) || 0) + hours);
            const operator = String(valueFrom(row, ['idOperario']) || '');
            if (operator) {
                operators.add(operator);
                project.operators.add(operator);
            }
            const operatorName = String(valueFrom(row, ['Operario']) || operator || 'Sin identificar');
            const operatorTotal = operatorHours.get(operatorName) || { hours: 0, records: 0 };
            operatorTotal.hours += hours;
            operatorTotal.records += 1;
            operatorHours.set(operatorName, operatorTotal);
            const date = rowDate(row);
            if (date) daily.set(date, (daily.get(date) || 0) + hours);
        });
        machines.forEach((row) => {
            const name = String(valueFrom(row, [
                'DescripcionMaquinaria', 'Maquinaria', 'idMaquinaria'
            ]) || 'Sin máquina');
            machinesByName.set(name, (machinesByName.get(name) || 0)
                + numberFrom(valueFrom(row, ['Horas'])));
        });
        const rankedProjects = Array.from(projects.values())
            .sort((first, second) => second.hours - first.hours);
        const rankedLabors = Array.from(labors, ([name, hours]) => ({ name, hours }))
            .sort((first, second) => second.hours - first.hours);
        projectsByCode = new Map(rankedProjects.map((project) => [project.code, project]));
        setText('produccion-total-hombre', formatNumber(totalFrom(records)));
        setText('produccion-total-maquina', formatNumber(totalFrom(machines)));
        setText('produccion-registros-hombre', records.length.toLocaleString('es-CO'));
        setText('produccion-registros-maquina', machines.length.toLocaleString('es-CO'));
        setText('produccion-total-proyectos', rankedProjects.length.toLocaleString('es-CO'));
        setText('produccion-total-operarios', operators.size.toLocaleString('es-CO'));
        setText('produccion-total-labores', rankedLabors.length.toLocaleString('es-CO'));
        setText('produccion-proyecto-mas-horas-total', rankedProjects[0]
            ? formatNumber(rankedProjects[0].hours) : '0');
        setText('produccion-proyecto-mas-horas', rankedProjects[0]?.name || 'Sin registros');

        const detailSelect = document.getElementById('produccion-selector-proyecto');
        const keepSelection = filters.project || detailSelect.value;
        fillSelect(detailSelect, rankedProjects.map(({ code, name }) => ({ value: code, label: name })),
            'Selecciona un proyecto', keepSelection);
        detailSelect.disabled = rankedProjects.length === 0;

        const projectTable = document.getElementById('produccion-lista-proyectos');
        if (!rankedProjects.length) emptyTable(projectTable, 3, 'No hay proyectos para los filtros seleccionados.');
        else {
            projectTable.replaceChildren();
            rankedProjects.forEach((project) => {
                const row = document.createElement('tr');
                appendCell(row, project.name);
                appendCell(row, formatNumber(project.hours), 'text-end fw-semibold');
                appendCell(row, project.records, 'text-end');
                projectTable.appendChild(row);
            });
        }

        const laborTable = document.getElementById('produccion-lista-labores');
        if (!rankedLabors.length) emptyTable(laborTable, 3, 'No hay labores para los filtros seleccionados.');
        else {
            laborTable.replaceChildren();
            rankedLabors.forEach(({ name, hours }) => {
                const row = document.createElement('tr');
                appendCell(row, name);
                appendCell(row, rankedProjects.filter((project) => project.laborTotals.has(name)).length, 'text-end');
                appendCell(row, formatNumber(hours), 'text-end fw-semibold');
                laborTable.appendChild(row);
            });
        }

        renderChart('projects', '#produccion-horas-proyecto-chart', {
            chart: { type: 'bar', height: Math.max(300, rankedProjects.length * 38), toolbar: { show: false } },
            series: [{ name: 'Horas hombre', data: rankedProjects.map(({ hours }) => hours) }],
            colors: ['#2563eb'],
            plotOptions: { bar: { horizontal: true, barHeight: '65%', borderRadius: 4 } },
            dataLabels: { enabled: false },
            xaxis: {
                categories: rankedProjects.map(({ name }) => name),
                title: { text: 'Horas' },
                labels: { formatter: (value) => formatNumber(Number(value)) }
            },
            yaxis: { labels: { maxWidth: 220 } },
            tooltip: { y: { formatter: (value) => `${formatNumber(value)} horas` } },
            noData: { text: 'No hay proyectos en este periodo.' }
        });
        renderChart('labors', '#produccion-horas-labor-chart', {
            chart: { type: 'donut', height: 340 },
            series: rankedLabors.slice(0, 10).map(({ hours }) => hours),
            labels: rankedLabors.slice(0, 10).map(({ name }) => name),
            legend: { position: 'bottom' },
            dataLabels: { enabled: true, formatter: (percent) => `${percent.toFixed(1)}%` },
            tooltip: { y: { formatter: (value) => `${formatNumber(value)} horas` } },
            noData: { text: 'No hay labores en este periodo.' }
        });
        const dailyRows = Array.from(daily).sort(([first], [second]) => first.localeCompare(second));
        renderChart('daily', '#produccion-evolucion-chart', {
            chart: { type: 'area', height: 280, toolbar: { show: false } },
            series: [{ name: 'Horas hombre', data: dailyRows.map(([, hours]) => hours) }],
            colors: ['#14b8a6'],
            stroke: { curve: 'smooth', width: 3 },
            dataLabels: { enabled: false },
            xaxis: { categories: dailyRows.map(([date]) => date), labels: { rotate: -45 } },
            yaxis: { labels: { formatter: (value) => formatNumber(Number(value)) } },
            tooltip: { y: { formatter: (value) => `${formatNumber(value)} horas` } },
            noData: { text: 'No hay datos diarios en este periodo.' }
        });

        // CARGA DE MAQUINARIA
        // const equipment = Array.from(machinesByName, ([name, hours]) => ({ name, hours }))
        //     .sort((first, second) => second.hours - first.hours);
        // renderChart('machines', '#produccion-maquina-chart', {
        //     chart: { type: 'bar', height: 280, toolbar: { show: false } },
        //     series: [{ name: 'Horas máquina', data: equipment.map(({ hours }) => hours) }],
        //     colors: ['#f59e0b'],
        //     plotOptions: { bar: { horizontal: true, borderRadius: 4 } },
        //     dataLabels: { enabled: false },
        //     xaxis: { categories: equipment.map(({ name }) => name), title: { text: 'Horas' } },
        //     tooltip: { y: { formatter: (value) => `${formatNumber(value)} horas` } },
        //     noData: { text: 'No hay horas máquina en este periodo.' }
        // });
        const filteredOperators = Array.from(operatorHours, ([name, totals]) => ({ name, ...totals }))
            .sort((first, second) => second.hours - first.hours);
        renderChart('operators', '#produccion-horas-operario-chart', {
            chart: { type: 'bar', height: Math.max(300, filteredOperators.length * 36), toolbar: { show: false } },
            series: [{ name: 'Horas hombre', data: filteredOperators.map(({ hours }) => hours) }],
            colors: ['#8b5cf6'],
            plotOptions: { bar: { horizontal: true, barHeight: '65%', borderRadius: 4 } },
            dataLabels: { enabled: false },
            xaxis: {
                categories: filteredOperators.map(({ name }) => name),
                title: { text: 'Horas' },
                labels: { formatter: (value) => formatNumber(Number(value)) }
            },
            yaxis: { labels: { maxWidth: 260 } },
            tooltip: { y: { formatter: (value) => `${formatNumber(value)} horas` } },
            noData: { text: 'No hay horas hombre en este periodo.' }
        });
        drawSelectedProject(detailSelect.value);
    };
    const recordsUrl = (endpoint, filters) => {
        if (!filters.start && !filters.end) return endpoint;
        const params = new URLSearchParams({
            fecha_inicio: filters.start,
            fecha_fin: filters.end
        });
        return `${endpoint}?${params.toString()}`;
    };
    const loadHours = async (filters) => {
        const humanPayload = await request(recordsUrl('/Produccion/api/horas-hombre', filters));
        const machinePayload = await request(recordsUrl('/Produccion/api/horas-maquina', filters));
        sourceRecords = rowsFrom(humanPayload, ['horas_hombre', 'data', 'rows']);
        sourceMachines = rowsFrom(machinePayload, ['horas_maquina', 'data', 'rows']);
    };
    const currentMonthRange = () => {
        const now = new Date();
        const today = [
            now.getFullYear(),
            String(now.getMonth() + 1).padStart(2, '0'),
            String(now.getDate()).padStart(2, '0')
        ].join('-');
        return {
            start: `${today.slice(0, 7)}-01`,
            end: today
        };
    };
    const load = async () => {
        const savedRange = window.produccionDateFilter.getRange();
        const dateRange = savedRange.start && savedRange.end
            ? savedRange
            : currentMonthRange();
        document.getElementById('produccion-filtro-fecha-inicio').value = dateRange.start;
        document.getElementById('produccion-filtro-fecha-fin').value = dateRange.end;
        const requests = [
            {
                label: 'Horas hombre',
                keys: ['horas_hombre', 'data', 'rows'],
                url: recordsUrl('/Produccion/api/horas-hombre', dateRange),
                setRows: (rows) => { sourceRecords = rows; }
            },
            {
                label: 'Proyectos',
                keys: ['proyectos', 'proyecto', 'data', 'rows'],
                url: '/Produccion/api/parametros/proyectos',
                setRows: (rows) => { sourceProjects = rows; }
            },
            {
                label: 'Labores',
                keys: ['labores', 'labor', 'data', 'rows'],
                url: '/Produccion/api/labores',
                setRows: (rows) => { sourceLabors = rows; }
            },
            {
                label: 'Horas máquina',
                keys: ['horas_maquina', 'data', 'rows'],
                url: recordsUrl('/Produccion/api/horas-maquina', dateRange),
                setRows: (rows) => { sourceMachines = rows; }
            }
        ];
        const errors = [];
        const errorBox = document.getElementById('produccion-dashboard-error');
        for (const item of requests) {
            try {
                const payload = await request(item.url);
                if (!hasRowsCollection(payload, item.keys)) {
                    throw new Error('La respuesta no contiene la lista esperada.');
                }
                item.setRows(rowsFrom(payload, item.keys));
                fillFilters();
                renderDashboard();
            } catch (reason) {
                errors.push(`${item.label}: ${reason.message}`);
            }
            if (errors.length > 0) {
                errorBox.textContent = `Carga parcial del Dashboard. ${errors.join(' ')}`;
                errorBox.classList.remove('d-none');
            } else {
                errorBox.classList.add('d-none');
            }
        }
        if (errors.length > 0) console.error('Carga parcial del Dashboard.', errors);
    };

    document.getElementById('produccion-selector-proyecto').addEventListener('change', (event) => {
        drawSelectedProject(event.currentTarget.value);
    });
    document.getElementById('produccion-filtros-form').addEventListener('submit', (event) => {
        event.preventDefault();
        const filters = currentFilters();
        const filterError = document.getElementById('produccion-filtro-error');
        if (filters.start && filters.end && filters.start > filters.end) {
            filterError.textContent = 'La fecha inicial no puede ser posterior a la final.';
            return;
        }
        if (Boolean(filters.start) !== Boolean(filters.end)) {
            filterError.textContent = 'Para consultar otro periodo, selecciona ambas fechas.';
            return;
        }
        filterError.textContent = '';
        document.getElementById('produccion-dashboard-error').classList.add('d-none');
        loadHours(filters).then(() => {
            fillFilters();
            renderDashboard();
        }).catch(showError);
    });
    document.getElementById('produccion-filtros-limpiar').addEventListener('click', () => {
        document.getElementById('produccion-filtros-form').reset();
        const dateRange = currentMonthRange();
        document.getElementById('produccion-filtro-fecha-inicio').value = dateRange.start;
        document.getElementById('produccion-filtro-fecha-fin').value = dateRange.end;
        document.getElementById('produccion-filtro-error').textContent = '';
        document.getElementById('produccion-dashboard-error').classList.add('d-none');
        loadHours(dateRange).then(() => {
            fillFilters();
            renderDashboard();
        }).catch(showError);
    });
    const startDashboard = async () => {
        if (window.produccionAuthReady && typeof window.produccionAuthReady.then === 'function') {
            await window.produccionAuthReady.catch(() => undefined);
        }
        await load();
    };
    window.addEventListener('load', () => {
        startDashboard().catch(showError);
    }, { once: true });
})();
</script>
