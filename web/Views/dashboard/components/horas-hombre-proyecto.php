<section class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1 class="mb-1">Horas trabajadas por proyecto</h1>
        <p class="text-muted mb-0">Consulta las horas hombre agrupadas por proyecto.</p>
    </div>
</section>

<div id="horas-proyecto-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card mb-4">
    <div class="card-body">
        <form id="horas-proyecto-filtros" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label" for="horas-proyecto-fecha-inicio">Fecha inicial</label>
                <input id="horas-proyecto-fecha-inicio" class="form-control" type="date">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="horas-proyecto-fecha-fin">Fecha final</label>
                <input id="horas-proyecto-fecha-fin" class="form-control" type="date">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Consultar</button>
                <button id="horas-proyecto-limpiar" class="btn btn-light" type="button">Limpiar</button>
            </div>
        </form>
    </div>
</section>

<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="card"><div class="card-body">
            <h6 class="mb-2 text-muted">Total de horas</h6>
            <h4 id="horas-proyecto-total" class="mb-0">0</h4>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card"><div class="card-body">
            <h6 class="mb-2 text-muted">Proyectos</h6>
            <h4 id="horas-proyecto-cantidad" class="mb-0">0</h4>
        </div></div>
    </div>
</div>

<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="horas-proyecto-table" class="table table-striped table-hover w-100">
                <thead><tr><th>Proyecto</th><th>Horas</th><th>Registros</th><th>Operarios</th><th>Días</th><th>Acciones</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="horas-proyecto-detalle-modal" tabindex="-1" aria-labelledby="horas-proyecto-detalle-titulo" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="horas-proyecto-detalle-titulo">Personas del proyecto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead><tr><th>Persona</th><th>Horas realizadas</th><th>Registros</th></tr></thead>
                        <tbody id="horas-proyecto-detalle-cuerpo"></tbody>
                    </table>
                </div>
                <p id="horas-proyecto-detalle-vacio" class="text-muted text-center mb-0 d-none">No hay personas registradas en este proyecto.</p>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const endpoint = '/Produccion/api/horas-hombre';
    const form = document.getElementById('horas-proyecto-filtros');
    const startInput = document.getElementById('horas-proyecto-fecha-inicio');
    const endInput = document.getElementById('horas-proyecto-fecha-fin');
    const tableBody = document.querySelector('#horas-proyecto-table tbody');
    const errorBox = document.getElementById('horas-proyecto-error');
    const detailModalElement = document.getElementById('horas-proyecto-detalle-modal');     
    const detailModal = bootstrap.Modal.getOrCreateInstance(detailModalElement);
    const detailBody = document.getElementById('horas-proyecto-detalle-cuerpo');
    const detailEmpty = document.getElementById('horas-proyecto-detalle-vacio');
    const detailTitle = document.getElementById('horas-proyecto-detalle-titulo');
    let projectDetails = new Map();
    const valueFrom = (row, aliases) => {
        const key = Object.keys(row || {}).find((candidate) =>
            aliases.includes(candidate.toLowerCase().replace(/[^a-z0-9]/g, ''))
        );
        return key ? row[key] : '';
    };
    const rowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        return ['horas_hombre', 'proyectos', 'data', 'rows', 'resultado', 'results'].reduce(
            (rows, key) => rows.length ? rows : (Array.isArray(payload && payload[key]) ? payload[key] : []), []
        );
    };
    const numberFrom = (value) => {
        const number = Number(String(value ?? '').replace(',', '.'));
        return Number.isFinite(number) ? number : 0;
    };
    const formatNumber = (value) => value.toLocaleString('es-CO', { maximumFractionDigits: 2 });
    const showError = (message) => {
        AppAlert.error(message);
    };
    const catalogRowsFrom = (payload) => {
        if (Array.isArray(payload)) return payload;
        return ['empleados', 'empleado', 'personal', 'personales', 'data', 'rows'].reduce(
            (rows, key) => rows.length ? rows : (Array.isArray(payload && payload[key]) ? payload[key] : []), []
        );
    };
    const load = () => {
        errorBox.classList.add('d-none');
        const request = (url, errorMessage) => fetch(url, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        }).then((response) => {
            if (!response.ok) throw new Error(errorMessage);
            return response.json();
        });
        Promise.all([
            request(endpoint, 'No fue posible consultar el reporte.'),
            request('/Produccion/api/empleados', 'No fue posible consultar los nombres del personal.')
        ]).then(([payload, employeesPayload]) => {
            const employees = catalogRowsFrom(employeesPayload);
            const employeeNames = new Map();
            employees.forEach((employee) => {
                const id = valueFrom(employee, ['cedula', 'idempleado', 'idempleado', 'documento', 'identificacion']);
                const name = valueFrom(employee, ['nombres', 'nombre', 'nombrecompleto', 'name']);
                if (id !== '' && name !== '') employeeNames.set(String(id), String(name));
            });
            const sourceRows = rowsFrom(payload);
            const filteredRows = sourceRows.filter((row) => {
                const date = String(valueFrom(row, ['fecha', 'fecharegistro', 'fechaactualizacion', 'ultimaactualizacion']) || '').slice(0, 10);
                if (!startInput.value && !endInput.value) return true;
                return date
                    && (!startInput.value || date >= startInput.value)
                    && (!endInput.value || date <= endInput.value);
            });
            const grouped = new Map();
            filteredRows.forEach((row) => {
                const project = String(valueFrom(row, ['idproyecto', 'proyecto', 'codigo', 'codigoproyecto']) || 'Sin proyecto');
                const operatorId = String(valueFrom(row, ['idoperario', 'operario', 'cedula', 'idempleado']) || 'Sin identificar');
                const operatorName = String(valueFrom(row, [
                    'nombre', 'nombres', 'nombrecompleto', 'empleado', 'nombreempleado', 'operarionombre'
                ]) || employeeNames.get(operatorId) || operatorId);
                const hours = numberFrom(valueFrom(row, ['horas', 'hora', 'totalhoras']));
                const current = grouped.get(project) || {
                    hours: 0,
                    records: 0,
                    operators: new Set(),
                    operatorDetails: new Map(),
                    days: new Set()
                };
                current.hours += hours;
                current.records += 1;
                current.operators.add(operatorId);
                const operator = current.operatorDetails.get(operatorId) || { name: operatorName, hours: 0, records: 0 };
                operator.hours += hours;
                operator.records += 1;
                current.operatorDetails.set(operatorId, operator);
                const date = String(valueFrom(row, ['fecha', 'fecharegistro']) || '').slice(0, 10);
                if (date) current.days.add(date);
                grouped.set(project, current);
            });
            const rows = Array.from(grouped, ([project, values]) => ({
                project,
                hours: values.hours,
                records: values.records,
                operators: values.operators.size,
                days: values.days.size,
                operatorDetails: values.operatorDetails
            }));
            projectDetails = new Map(rows.map((row) => [row.project, row.operatorDetails]));
            let total = 0;
            tableBody.innerHTML = '';
            rows.forEach((row) => {
                const hours = row.hours;
                total += hours;
                const cells = [
                    row.project,
                    formatNumber(hours),
                    row.records,
                    row.operators,
                    row.days
                ];
                const tr = document.createElement('tr');
                cells.forEach((value) => {
                    const td = document.createElement('td');
                    td.textContent = String(value ?? '');
                    tr.appendChild(td);
                });
                const actionsCell = document.createElement('td');
                const viewButton = document.createElement('button');
                viewButton.type = 'button';
                viewButton.className = 'btn btn-sm btn-primary';
                viewButton.dataset.project = row.project;
                viewButton.textContent = 'Ver';
                actionsCell.appendChild(viewButton);
                tr.appendChild(actionsCell);
                tableBody.appendChild(tr);
            });
            document.getElementById('horas-proyecto-total').textContent = formatNumber(total);
            document.getElementById('horas-proyecto-cantidad').textContent = rows.length.toLocaleString('es-CO');
        }).catch((error) => showError(error.message));
    };
    const savedStart = localStorage.getItem('Fecha_F1') || '';
    const savedEnd = localStorage.getItem('Fecha_F2') || '';
    startInput.value = savedStart;
    endInput.value = savedEnd;
    form.addEventListener('submit', (event) => { event.preventDefault(); load(); });
    tableBody.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-project]');
        if (!button) return;

        const project = button.dataset.project || 'Sin proyecto';
        const operators = Array.from(projectDetails.get(project) || new Map())
            .map(([, details]) => details)
            .sort((first, second) => second.hours - first.hours);
        detailTitle.textContent = `Personas del proyecto: ${project}`;
        detailBody.innerHTML = '';
        detailEmpty.classList.toggle('d-none', operators.length > 0);
        operators.forEach((operator) => {
            const row = document.createElement('tr');
            [operator.name, formatNumber(operator.hours), operator.records].forEach((value) => {
                const cell = document.createElement('td');
                cell.textContent = String(value);
                row.appendChild(cell);
            });
            detailBody.appendChild(row);
        });
        detailModal.show();
    });
    document.getElementById('horas-proyecto-limpiar').addEventListener('click', () => {
        startInput.value = '';
        endInput.value = '';
        load();
    });
    load();
})();
</script>
