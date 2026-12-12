<?php

declare(strict_types=1);

?>
<section class="page-header d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div>
        <h1 class="mb-1">Disponibilidad</h1>
        <p class="text-muted mb-0">Resumen de horas asociadas a novedades por tipo, fecha y operario.</p>
    </div>
</section>

<div id="dashboard-novedades-error" class="alert alert-danger d-none" role="alert"></div>

<section class="card mb-3">
    <div class="card-body">
        <form id="dashboard-novedades-filter" class="row g-3 align-items-end">
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label" for="dashboard-novedades-start">Fecha inicial</label>
                <input id="dashboard-novedades-start" class="form-control" type="text" inputmode="numeric" autocomplete="off">
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label" for="dashboard-novedades-end">Fecha final</label>
                <input id="dashboard-novedades-end" class="form-control" type="text" inputmode="numeric" autocomplete="off">
            </div>
            <div class="col-12 col-lg-auto d-flex gap-2">
                <button id="dashboard-novedades-search" class="btn btn-primary" type="submit">Consultar</button>
                <button id="dashboard-novedades-download" class="btn btn-success" type="button">Descargar matriz en Excel</button>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input id="dashboard-novedades-exclude-cargos" class="form-check-input" type="checkbox" checked>
                    <label class="form-check-label" for="dashboard-novedades-exclude-cargos">
                        Excluir Jefe Producción, Auxiliar Logístico y Supervisor Planta
                    </label>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl">
        <div class="card h-100"><div class="card-body">
            <p class="text-muted mb-1">Horas presupuestadas</p>
            <h2 id="dashboard-novedades-budget" class="mb-0">0</h2>
        </div></div>
    </div>
    <div class="col-12 col-sm-6 col-xl">
        <div class="card h-100"><div class="card-body">
            <p class="text-muted mb-1">Total de horas por novedades</p>
            <h2 id="dashboard-novedades-total-hours" class="mb-0">0</h2>
        </div></div>
    </div>
    <div class="col-12 col-sm-6 col-xl">
        <div class="card h-100"><div class="card-body">
            <p class="text-muted mb-1">Registros</p>
            <h2 id="dashboard-novedades-record-count" class="mb-0">0</h2>
        </div></div>
    </div>
    <div class="col-12 col-sm-6 col-xl">
        <div class="card h-100"><div class="card-body">
            <p class="text-muted mb-1">Novedad con más horas</p>
            <h2 id="dashboard-novedades-top-type" class="h5 mb-1">—</h2>
            <small id="dashboard-novedades-top-type-hours" class="text-muted">0 horas</small>
        </div></div>
    </div>
    <div class="col-12 col-sm-6 col-xl">
        <div class="card h-100"><div class="card-body">
            <p class="text-muted mb-1">Operario con más horas por novedades</p>
            <h2 id="dashboard-novedades-top-employee" class="h5 mb-1">—</h2>
            <small id="dashboard-novedades-top-employee-hours" class="text-muted">0 horas</small>
        </div></div>
    </div>
</section>

<section class="row g-3 mb-3">
    <div class="col-12 col-xl-8">
        <div class="card h-100">
            <div class="card-header"><h2 class="h5 mb-0">Horas por novedades y día</h2></div>
            <div class="card-body"><div id="dashboard-novedades-daily-chart" aria-label="Gráfico de horas por novedades y día"></div></div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card h-100">
            <div class="card-header"><h2 class="h5 mb-0">Horas por novedad</h2></div>
            <div class="card-body"><div id="dashboard-novedades-type-chart" aria-label="Gráfico de horas por tipo de novedad"></div></div>
        </div>
    </div>
    <div class="col-12">
        <div class="card">
            <div class="card-header"><h2 class="h5 mb-0">Operarios con más horas por novedades</h2></div>
            <div class="card-body"><div id="dashboard-novedades-employee-chart" aria-label="Gráfico de horas por novedades y operario"></div></div>
        </div>
    </div>
</section>

<section class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <h2 class="h5 mb-0">Matriz de horas por operario y día</h2>
        <div class="form-check mb-0">
            <input id="dashboard-novedades-employee-include-calistenia" class="form-check-input" type="checkbox">
            <label class="form-check-label" for="dashboard-novedades-employee-include-calistenia">Incluir CALISTENIA en la matriz y los totales</label>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="dashboard-novedades-employee-matrix" class="table table-bordered table-sm table-striped text-center align-middle mb-0">
                <thead></thead>
                <tbody></tbody>
                <tfoot></tfoot>
            </table>
        </div>
    </div>
</section>

<section class="card mt-3">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <h2 class="h5 mb-0">Matriz de horas por novedad y día</h2>
        <div class="form-check mb-0">
            <input id="dashboard-novedades-novelty-include-calistenia" class="form-check-input" type="checkbox">
            <label class="form-check-label" for="dashboard-novedades-novelty-include-calistenia">Incluir CALISTENIA en la matriz y los totales</label>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="dashboard-novedades-matrix" class="table table-bordered table-sm text-center align-middle mb-0">
                <thead></thead>
                <tbody></tbody>
                <tfoot></tfoot>
            </table>
        </div>
    </div>
</section>

<style>
    #dashboard-novedades-matrix th:first-child,
    #dashboard-novedades-matrix td:first-child,
    #dashboard-novedades-employee-matrix th:first-child,
    #dashboard-novedades-employee-matrix td:first-child {
        min-width: 250px;
    }

    #dashboard-novedades-matrix th:nth-child(2),
    #dashboard-novedades-matrix td:nth-child(2),
    #dashboard-novedades-employee-matrix th:nth-child(2),
    #dashboard-novedades-employee-matrix td:nth-child(2) {
        min-width: 180px;
    }

    #dashboard-novedades-matrix th:nth-child(n+3),
    #dashboard-novedades-matrix td:nth-child(n+3),
    #dashboard-novedades-employee-matrix th:nth-child(n+3),
    #dashboard-novedades-employee-matrix td:nth-child(n+3) {
        min-width: 75px;
    }
</style>
<script src="../assets/js/plugins/apexcharts.min.js"></script>
<script>
(() => {
    'use strict';
    const endpoint = '/Produccion/api/novedades';
    const holidaysEndpoint = '/Produccion/api/festivos';
    const employeesEndpoint = '/Produccion/api/empleados';
    const schedulesEndpoint = '/Produccion/api/horarios-laborales';
    const xmlDeclaration = '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
    const form = document.getElementById('dashboard-novedades-filter');
    const startInput = document.getElementById('dashboard-novedades-start');
    const endInput = document.getElementById('dashboard-novedades-end');
    const excludeBudgetCargosFilter = document.getElementById('dashboard-novedades-exclude-cargos');
    const employeeMatrixIncludeCalistenia = document.getElementById('dashboard-novedades-employee-include-calistenia');
    const noveltyMatrixIncludeCalistenia = document.getElementById('dashboard-novedades-novelty-include-calistenia');
    const errorBox = document.getElementById('dashboard-novedades-error');
    const charts = {};
    let allRows = [];
    let employeeCatalog = [];
    let employeeCatalogLoaded = false;
    let schedules = [];
    let holidayDates = new Set();
    let currentRows = [];
    let matrixDays = [];
    let budgetPeriod = null;
    let loading = false;
    const normalize = (value) => String(value == null ? '' : value).toLowerCase().replace(/[^a-z0-9]/g, '');
    const normalizeCargo = (value) => String(value == null ? '' : value).toLocaleLowerCase('es')
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]/g, '');
    const excludedBudgetCargos = new Set([
        normalizeCargo('Jefe Produccion'),
        normalizeCargo('Auxiliar Logistico'),
        normalizeCargo('Supervisor Planta')
    ]);
    function valueFrom(row, aliases) {
        const keys = aliases.map(normalize);
        const key = Object.keys(row || {}).find((candidate) => keys.includes(normalize(candidate)));
        return key === undefined ? '' : row[key];
    }
    function rowsFrom(payload, keys) {
        if (Array.isArray(payload)) return payload;
        for (const key of keys) if (Array.isArray(payload && payload[key])) return payload[key];
        throw new Error('La respuesta del servidor no contiene los datos esperados.');
    }
    async function jsonFromResponse(response, label) {
        const text = await response.text();
        try {
            return JSON.parse(text);
        } catch {
            const status = response.ok ? '' : ` (HTTP ${response.status})`;
            throw new Error(`${label}: el servidor devolvió una respuesta no válida${status}.`);
        }
    }
    function toIsoDate(value) {
        const date = String(value || '').trim().split(/[T ]/, 1)[0];
        let match = date.match(/^(\d{4})-(\d{1,2})-(\d{1,2})$/);
        let year;
        let month;
        let day;
        if (match) {
            [, year, month, day] = match;
            month = month.padStart(2, '0');
            day = day.padStart(2, '0');
        } else {
            match = date.match(/^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$/);
            if (!match) return '';
            day = match[1].padStart(2, '0');
            month = match[2].padStart(2, '0');
            year = match[3];
        }
        const parsed = new Date(Number(year), Number(month) - 1, Number(day));
        if (parsed.getFullYear() !== Number(year) || parsed.getMonth() !== Number(month) - 1 || parsed.getDate() !== Number(day)) return '';
        return `${year}-${month}-${day}`;
    }
    function formatDate(value) {
        const iso = toIsoDate(value);
        if (!iso) return '';
        const [year, month, day] = iso.split('-').map(Number);
        const weekday = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'][new Date(year, month - 1, day).getDay()];
        return `${weekday} ${String(day).padStart(2, '0')}`;
    }
    function parseHours(value) {
        if (value === null || value === undefined || String(value).trim() === '') return 0;
        const parsed = Number(String(value).trim().replace(',', '.'));
        return Number.isFinite(parsed) && parsed > 0 ? parsed : 0;
    }
    function scheduleMinutes(value) {
        const match = String(value || '').match(/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/);
        if (!match) return null;
        const hour = Number(match[1]);
        const minute = Number(match[2]);
        const second = Number(match[3] || 0);
        if (hour > 23 || minute > 59 || second > 59) return null;
        return hour * 60 + minute + second / 60;
    }
    function scheduleHours(schedule) {
        const entry = scheduleMinutes(valueFrom(schedule, ['Entrada', 'entrada']));
        const exit = scheduleMinutes(valueFrom(schedule, ['Salida', 'salida']));
        const lunch = Number(valueFrom(schedule, ['AlmuerzoMinutos', 'almuerzoMinutos', 'almuerzo_minutos']));
        if (entry === null || exit === null || !Number.isFinite(lunch) || lunch < 0 || exit <= entry) {
            throw new Error('Hay un horario laboral incompleto o inválido. Corrígelo en Parámetros > Horarios.');
        }
        return Math.max(0, (exit - entry - lunch) / 60);
    }
    function employmentDate(employee, aliases, field, required) {
        const value = valueFrom(employee, aliases);
        if (value === null || value === undefined || String(value).trim() === '') {
            if (!required) return null;
            throw new Error(`El empleado ${valueFrom(employee, ['Cedula', 'cedula', 'Nombres', 'nombres', 'Nombre', 'nombre']) || '(sin identificar)'} no tiene una fecha de ingreso válida.`);
        }
        const date = toIsoDate(value);
        if (!date) {
            throw new Error(`El empleado ${valueFrom(employee, ['Cedula', 'cedula', 'Nombres', 'nombres', 'Nombre', 'nombre']) || '(sin identificar)'} tiene una ${field} inválida.`);
        }
        return date;
    }
    function calculateBudget(start, end, excludeCargos) {
        const employmentPeriods = employeeCatalog.map((employee) => {
            const start = employmentDate(employee, ['FechaIngreso', 'fecha_ingreso'], 'fecha de ingreso', true);
            const end = employmentDate(employee, ['FechaRetiro', 'fecha_retiro'], 'fecha de retiro', false);
            if (end && end < start) {
                throw new Error(`El empleado ${valueFrom(employee, ['Cedula', 'cedula', 'Nombres', 'nombres', 'Nombre', 'nombre']) || '(sin identificar)'} tiene una fecha de retiro anterior a la fecha de ingreso.`);
            }
            return {
                start,
                end,
                excluded: excludedBudgetCargos.has(normalizeCargo(valueFrom(employee, ['Cargo', 'cargo', 'puesto'])))
            };
        }).filter(({ excluded }) => !excludeCargos || !excluded);
        const scheduleByWeekday = new Map();
        schedules.forEach((schedule) => {
            const weekday = Number(valueFrom(schedule, ['DiaSemana', 'DíaSemana', 'dia_semana', 'diaSemana']));
            if (scheduleByWeekday.has(weekday)) {
                throw new Error(`Hay más de un horario configurado para el día ${weekday}. Corrígelo en Parámetros > Horarios.`);
            }
            scheduleByWeekday.set(weekday, schedule);
        });
        let total = 0;
        const [startYear, startMonth, startDay] = start.split('-').map(Number);
        const [endYear, endMonth, endDay] = end.split('-').map(Number);
        const current = new Date(startYear, startMonth - 1, startDay);
        const last = new Date(endYear, endMonth - 1, endDay);
        while (current <= last) {
            const date = `${current.getFullYear()}-${String(current.getMonth() + 1).padStart(2, '0')}-${String(current.getDate()).padStart(2, '0')}`;
            const [year, month, day] = date.split('-').map(Number);
            const weekday = new Date(year, month - 1, day).getDay();
            const activeEmployees = employmentPeriods.filter(({ start, end }) =>
                date >= start && (!end || date <= end)
            );
            const isHoliday = holidayDates.has(date);
            if (weekday >= 1 && weekday <= 5 && !isHoliday && activeEmployees.length && !scheduleByWeekday.has(weekday)) {
                throw new Error(`No hay horario laboral configurado para ${formatDate(date)}. Corrígelo en Parámetros > Horarios.`);
            }
            const schedule = weekday >= 1 && weekday <= 5 && !isHoliday
                ? scheduleByWeekday.get(weekday)
                : null;
            const expected = schedule ? scheduleHours(schedule) : 0;
            activeEmployees.forEach(() => { total += expected; });
            current.setDate(current.getDate() + 1);
        }
        return total;
    }
    function rowsForMatrix(rows, includeCalistenia) {
        if (includeCalistenia) return rows;
        return rows.filter((row) => !['calistenia', 'calistenias'].includes(
            normalize(valueFrom(row, ['Tipo', 'tipo']))
        ));
    }
    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    }
    function clearError() {
        errorBox.textContent = '';
        errorBox.classList.add('d-none');
    }
    function monthDates(start, end) {
        const dates = [];
        const [startYear, startMonth, startDay] = start.split('-').map(Number);
        const [endYear, endMonth, endDay] = end.split('-').map(Number);
        const current = new Date(startYear, startMonth - 1, startDay);
        const last = new Date(endYear, endMonth - 1, endDay);
        while (current <= last) {
            const weekday = current.getDay();
            const year = current.getFullYear();
            const month = String(current.getMonth() + 1).padStart(2, '0');
            const day = String(current.getDate()).padStart(2, '0');
            const iso = `${year}-${month}-${day}`;
            if (weekday !== 0 && weekday !== 6 && !holidayDates.has(iso)) dates.push(iso);
            current.setDate(current.getDate() + 1);
        }
        return dates;
    }
    function summarize(rows, days) {
        const byType = new Map();
        const byEmployee = new Map();
        const byEmployeeType = new Map();
        const byDay = new Map(days.map((day) => [day, 0]));
        const matrix = new Map();
        let totalHours = 0;
        rows.forEach((row) => {
            const type = String(valueFrom(row, ['Tipo', 'tipo']) || 'Sin tipo').trim();
            const employee = String(valueFrom(row, ['Operario', 'operario']) || 'Sin operario').trim();
            const date = toIsoDate(valueFrom(row, ['Fecha', 'fecha', 'FechaInicio', 'fechaInicio', 'fecha_inicio']));
            const hours = parseHours(valueFrom(row, ['Horas', 'horas']));
            totalHours += hours;
            byType.set(type, (byType.get(type) || 0) + hours);
            byEmployee.set(employee, (byEmployee.get(employee) || 0) + hours);
            if (!byEmployeeType.has(employee)) byEmployeeType.set(employee, new Map());
            const employeeTypes = byEmployeeType.get(employee);
            employeeTypes.set(type, (employeeTypes.get(type) || 0) + hours);
            if (byDay.has(date)) byDay.set(date, byDay.get(date) + hours);
            if (!matrix.has(type)) matrix.set(type, new Map());
            matrix.get(type).set(date, (matrix.get(type).get(date) || 0) + hours);
        });
        return { totalHours, byType, byEmployee, byEmployeeType, byDay, matrix };
    }
    function employeeMatrix(rows, days) {
        const employees = new Map();
        rows.forEach((row) => {
            const id = String(valueFrom(row, ['idOperario', 'IdOperario', 'id_operario', 'Cedula', 'cedula']) || '').trim();
            const sourceName = String(valueFrom(row, ['Operario', 'operario', 'Nombre', 'nombre']) || '').trim();
            const catalogEmployee = employeeCatalog.find((employee) => {
                const catalogId = String(valueFrom(employee, ['Cedula', 'cedula', 'idEmpleado', 'IdEmpleado', 'id_empleado']) || '').trim();
                return id && catalogId && id === catalogId;
            }) || employeeCatalog.find((employee) =>
                sourceName && normalize(valueFrom(employee, ['Nombres', 'nombres', 'Nombre', 'nombre'])) === normalize(sourceName)
            );
            const name = String(valueFrom(catalogEmployee, ['Nombres', 'nombres', 'Nombre', 'nombre']) || sourceName || 'Sin operario').trim();
            const cargo = String(valueFrom(catalogEmployee, ['Cargo', 'cargo', 'puesto']) || valueFrom(row, ['Cargo', 'cargo', 'puesto']) || '').trim();
            const key = id || normalize(name);
            const date = toIsoDate(valueFrom(row, ['Fecha', 'fecha', 'FechaInicio', 'fechaInicio', 'fecha_inicio']));
            if (!employees.has(key)) employees.set(key, { name, cargo, byDay: new Map(days.map((day) => [day, 0])), total: 0 });
            const employee = employees.get(key);
            if (!employee.cargo && cargo) employee.cargo = cargo;
            const hours = parseHours(valueFrom(row, ['Horas', 'horas']));
            if (employee.byDay.has(date)) {
                employee.byDay.set(date, employee.byDay.get(date) + hours);
                employee.total += hours;
            }
        });
        return [...employees.values()].sort((a, b) => a.name.localeCompare(b.name, 'es'));
    }
    function renderChart(key, selector, options) {
        if (charts[key]) {
            charts[key].updateOptions(options, false, true);
            return;
        }
        charts[key] = new ApexCharts(document.querySelector(selector), options);
        charts[key].render();
    }
    function formatChartValue(value) {
        return String(Number(value.toFixed(1)));
    }
    function renderMatrix(summary, days) {
        const table = document.getElementById('dashboard-novedades-matrix');
        const header = document.createElement('tr');
        ['Novedad', '', ...days.map(formatDate), 'Total'].forEach((label) => {
            const cell = document.createElement('th');
            cell.textContent = label;
            cell.className = 'text-nowrap';
            header.append(cell);
        });
        table.tHead.replaceChildren(header);
        const totals = new Map(days.map((date) => [date, 0]));
        const bodyRows = [...summary.matrix.entries()].sort((a, b) => a[0].localeCompare(b[0])).map(([type, values]) => {
            const row = document.createElement('tr');
            const name = document.createElement('th');
            name.scope = 'row';
            name.textContent = type;
            row.append(name);
            row.append(document.createElement('td'));
            let typeTotal = 0;
            days.forEach((date) => {
                const hours = values.get(date) || 0;
                typeTotal += hours;
                totals.set(date, totals.get(date) + hours);
                const cell = document.createElement('td');
                cell.textContent = hours ? String(Number(hours.toFixed(2))) : '';
                row.append(cell);
            });
            const totalCell = document.createElement('th');
            totalCell.textContent = String(Number(typeTotal.toFixed(2)));
            row.append(totalCell);
            return row;
        });
        table.tBodies[0].replaceChildren(...bodyRows);
        const footer = document.createElement('tr');
        const totalLabel = document.createElement('th');
        totalLabel.textContent = 'Total';
        footer.append(totalLabel);
        footer.append(document.createElement('th'));
        days.forEach((date) => {
            const cell = document.createElement('th');
            cell.textContent = String(Number(totals.get(date).toFixed(2)));
            footer.append(cell);
        });
        const grandTotal = document.createElement('th');
        grandTotal.textContent = String(Number(summary.totalHours.toFixed(2)));
        footer.append(grandTotal);
        table.tFoot.replaceChildren(footer);
    }
    function renderEmployeeMatrix(rows, days) {
        const table = document.getElementById('dashboard-novedades-employee-matrix');
        const header = document.createElement('tr');
        ['Operario', 'Cargo', ...days.map(formatDate), 'Total'].forEach((label) => {
            const cell = document.createElement('th');
            cell.textContent = label;
            cell.className = 'text-nowrap';
            header.append(cell);
        });
        table.tHead.replaceChildren(header);
        const employees = employeeMatrix(rows, days);
        const totals = new Map(days.map((date) => [date, 0]));
        const bodyRows = employees.map((employee) => {
            const row = document.createElement('tr');
            const name = document.createElement('th');
            name.scope = 'row';
            name.className = 'text-start text-nowrap';
            name.textContent = employee.name;
            row.append(name);
            const cargo = document.createElement('td');
            cargo.className = 'text-start text-nowrap';
            cargo.textContent = employee.cargo || '—';
            row.append(cargo);
            days.forEach((date) => {
                const hours = employee.byDay.get(date) || 0;
                totals.set(date, totals.get(date) + hours);
                const cell = document.createElement('td');
                cell.textContent = hours ? String(Number(hours.toFixed(2))) : '';
                row.append(cell);
            });
            const total = document.createElement('th');
            total.textContent = String(Number(employee.total.toFixed(2)));
            row.append(total);
            return row;
        });
        table.tBodies[0].replaceChildren(...bodyRows);
        const footer = document.createElement('tr');
        const totalLabel = document.createElement('th');
        totalLabel.colSpan = 2;
        totalLabel.textContent = 'Total';
        footer.append(totalLabel);
        days.forEach((date) => {
            const cell = document.createElement('th');
            cell.textContent = String(Number(totals.get(date).toFixed(2)));
            footer.append(cell);
        });
        const grandTotal = document.createElement('th');
        grandTotal.textContent = String(Number(employees.reduce((sum, employee) => sum + employee.total, 0).toFixed(2)));
        footer.append(grandTotal);
        table.tFoot.replaceChildren(footer);
    }
    function updateDashboard(rows, days, start, end) {
        currentRows = rows;
        matrixDays = days;
        budgetPeriod = { start, end };
        const summary = summarize(rows, days);
        updateBudget();
        document.getElementById('dashboard-novedades-total-hours').textContent = summary.totalHours.toFixed(2);
        document.getElementById('dashboard-novedades-record-count').textContent = String(rows.length);
        const topType = [...summary.byType.entries()].sort((a, b) => b[1] - a[1])[0];
        document.getElementById('dashboard-novedades-top-type').textContent = topType ? topType[0] : '—';
        document.getElementById('dashboard-novedades-top-type-hours').textContent = `${topType ? topType[1].toFixed(2) : '0.00'} horas`;
        const topEmployee = [...summary.byEmployee.entries()].sort((a, b) => b[1] - a[1])[0];
        document.getElementById('dashboard-novedades-top-employee').textContent = topEmployee ? topEmployee[0] : '—';
        document.getElementById('dashboard-novedades-top-employee-hours').textContent = `${topEmployee ? topEmployee[1].toFixed(2) : '0.00'} horas`;
        const dayLabels = days.map(formatDate);
        renderChart('daily', '#dashboard-novedades-daily-chart', {
            chart: { type: 'bar', height: 320, toolbar: { show: false } },
            series: [{ name: 'Horas por novedades', data: days.map((day) => Number(summary.byDay.get(day).toFixed(2))) }],
            xaxis: { categories: dayLabels, labels: { rotate: -45 } },
            yaxis: { title: { text: 'Horas' }, min: 0, labels: { formatter: formatChartValue } },
            dataLabels: { enabled: false },
            noData: { text: 'No hay datos para el periodo seleccionado' },
            colors: ['#1890ff'],
            plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
            tooltip: { y: { formatter: (value) => `${formatChartValue(value)} horas` } }
        });
        const typeEntries = [...summary.byType.entries()].sort((a, b) => b[1] - a[1]);
        renderChart('types', '#dashboard-novedades-type-chart', {
            chart: { type: 'donut', height: 320 },
            series: typeEntries.map((entry) => Number(entry[1].toFixed(2))),
            labels: typeEntries.map((entry) => entry[0]),
            legend: { position: 'bottom' },
            dataLabels: { formatter: (value) => `${formatChartValue(value)}%` },
            noData: { text: 'No hay datos para el periodo seleccionado' },
            tooltip: { y: { formatter: (value) => `${formatChartValue(value)} horas` } }
        });
        const employeeEntries = [...summary.byEmployee.entries()].sort((a, b) => b[1] - a[1]).slice(0, 10);
        const employeeNames = employeeEntries.map((entry) => entry[0]);
        const noveltyEntries = [...summary.byType.entries()].sort((a, b) => b[1] - a[1]);
        const noveltyPalette = [
            '#2563eb', '#dc2626', '#059669', '#9333ea', '#ea580c',
            '#0891b2', '#be123c', '#4d7c0f', '#7c3aed', '#0f766e',
            '#c2410c', '#1d4ed8', '#a21caf', '#15803d', '#b45309',
            '#0369a1', '#9f1239', '#4338ca', '#047857', '#a16207'
        ];
        renderChart('employees', '#dashboard-novedades-employee-chart', {
            chart: { type: 'bar', height: Math.max(320, employeeEntries.length * 48), stacked: true, toolbar: { show: false } },
            series: noveltyEntries.map(([type]) => ({
                name: type,
                data: employeeNames.map((employee) =>
                    Number((summary.byEmployeeType.get(employee)?.get(type) || 0).toFixed(2))
                )
            })),
            xaxis: {
                categories: employeeNames,
                min: 0,
                title: { text: 'Horas por novedades' },
                labels: { formatter: formatChartValue }
            },
            plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '65%' } },
            dataLabels: {
                enabled: true,
                formatter: (value) => value > 0 ? formatChartValue(value) : ''
            },
            legend: { position: 'bottom', horizontalAlign: 'left' },
            noData: { text: 'No hay datos para el periodo seleccionado' },
            colors: noveltyEntries.map((_, index) => noveltyPalette[index % noveltyPalette.length]),
            tooltip: { y: { formatter: (value) => `${formatChartValue(value)} horas` } }
        });
        renderMatrices();
    }
    function updateBudget() {
        if (!budgetPeriod) return;
        document.getElementById('dashboard-novedades-budget').textContent =
            calculateBudget(budgetPeriod.start, budgetPeriod.end, excludeBudgetCargosFilter.checked)
                .toLocaleString('es-CO', { maximumFractionDigits: 2 });
    }
    function renderMatrices() {
        renderMatrix(
            summarize(rowsForMatrix(currentRows, noveltyMatrixIncludeCalistenia.checked), matrixDays),
            matrixDays
        );
        renderEmployeeMatrix(
            rowsForMatrix(currentRows, employeeMatrixIncludeCalistenia.checked),
            matrixDays
        );
    }
    function xmlEscape(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&apos;')
            .replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F]/g, '');
    }
    function excelColumn(index) {
        let column = '';
        while (index > 0) {
            const remainder = (index - 1) % 26;
            column = String.fromCharCode(65 + remainder) + column;
            index = Math.floor((index - 1) / 26);
        }
        return column;
    }
    function worksheetXml(rows, headerRows, totalRows, titleRows, mergeRows, labelColumns) {
        const sheetRows = rows.map((row, rowIndex) => {
            const cells = row.map((value, columnIndex) => {
                const reference = `${excelColumn(columnIndex + 1)}${rowIndex + 1}`;
                let style = '';
                if (titleRows.has(rowIndex)) style = ' s="4"';
                else if (rowIndex === 1) style = ' s="5"';
                else if (headerRows.has(rowIndex)) style = ' s="1"';
                else if (totalRows.has(rowIndex) || typeof value === 'number') style = ' s="3"';
                else if ((labelColumns.get(rowIndex) || []).includes(columnIndex)) style = ' s="2"';
                if (typeof value === 'number' && Number.isFinite(value)) {
                    return `<c r="${reference}"${style}><v>${value}</v></c>`;
                }
                return `<c r="${reference}" t="inlineStr"${style}><is><t xml:space="preserve">${xmlEscape(value)}</t></is></c>`;
            }).join('');
            const rowHeight = titleRows.has(rowIndex) ? ' ht="30" customHeight="1"' : '';
            return `<row r="${rowIndex + 1}"${rowHeight}>${cells}</row>`;
        }).join('');
        const columnCount = Math.max(...rows.map((row) => row.length));
        const lastColumn = excelColumn(columnCount);
        const lastRow = rows.length;
        const merges = [...mergeRows].map((rowIndex) =>
            `<mergeCell ref="A${rowIndex + 1}:${lastColumn}${rowIndex + 1}"/>`
        ).join('');
        return xmlDeclaration
            + `<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">`
            + `<dimension ref="A1:${lastColumn}${lastRow}"/>`
            + `<sheetViews><sheetView workbookViewId="0"><pane xSplit="1" ySplit="4" topLeftCell="B5" activePane="bottomRight" state="frozen"/></sheetView></sheetViews>`
            + `<cols><col min="1" max="1" width="34" customWidth="1"/>`
            + `<col min="2" max="2" width="24" customWidth="1"/>`
            + `<col min="3" max="${Math.max(3, columnCount - 1)}" width="11" customWidth="1"/>`
            + `<col min="${columnCount}" max="${columnCount}" width="13" customWidth="1"/></cols>`
            + `<sheetData>${sheetRows}</sheetData>`
            + `<autoFilter ref="A4:${lastColumn}${[...totalRows][0]}"/>`
            + `<mergeCells count="${mergeRows.size}">${merges}</mergeCells>`
            + `</worksheet>`;
    }
    async function downloadMatrix() {
        if (!matrixDays.length) return showError('No hay días laborales en el rango para generar la matriz.');
        if (typeof JSZip === 'undefined') return showError('No está disponible el generador de archivos Excel.');
        const noveltyMatrixRows = rowsForMatrix(currentRows, noveltyMatrixIncludeCalistenia.checked);
        const employeeMatrixSourceRows = rowsForMatrix(currentRows, employeeMatrixIncludeCalistenia.checked);
        const summary = summarize(noveltyMatrixRows, matrixDays);
        const matrixRows = [['Novedad', '', ...matrixDays.map(formatDate), 'Total']];
        const matrixTotalsByDay = new Map(matrixDays.map((date) => [date, 0]));
        let matrixGrandTotal = 0;
        [...summary.matrix.entries()].sort((a, b) => a[0].localeCompare(b[0])).forEach(([type, values]) => {
            const total = matrixDays.reduce((sum, date) => sum + (values.get(date) || 0), 0);
            matrixGrandTotal += total;
            matrixDays.forEach((date) => {
                matrixTotalsByDay.set(date, matrixTotalsByDay.get(date) + (values.get(date) || 0));
            });
            matrixRows.push([type, '', ...matrixDays.map((date) => values.get(date) || ''), Number(total.toFixed(2))]);
        });
        matrixRows.push(['Total', '', ...matrixDays.map((date) => Number(matrixTotalsByDay.get(date).toFixed(2))), Number(matrixGrandTotal.toFixed(2))]);
        const employeeRows = employeeMatrix(employeeMatrixSourceRows, matrixDays);
        const employeeTotalsByDay = new Map(matrixDays.map((date) => [
            date,
            employeeRows.reduce((sum, employee) => sum + (employee.byDay.get(date) || 0), 0)
        ]));
        const employeeGrandTotal = employeeRows.reduce((sum, employee) => sum + employee.total, 0);
        const employeeMatrixRows = [
            ['Operario', 'Cargo', ...matrixDays.map(formatDate), 'Total'],
            ...employeeRows.map((employee) => [
                employee.name,
                employee.cargo || '—',
                ...matrixDays.map((date) => employee.byDay.get(date) || ''),
                Number(employee.total.toFixed(2))
            ]),
            [
                'Total',
                '',
                ...matrixDays.map((date) => Number(employeeTotalsByDay.get(date).toFixed(2))),
                Number(employeeGrandTotal.toFixed(2))
            ]
        ];
        const rows = [
            [`Reporte de disponibilidad del ${startInput.value} al ${endInput.value}`],
            [`Total de horas por novedades: ${summary.totalHours.toFixed(2)} | Registros: ${currentRows.length}`],
            [],
            ['Matriz de horas por operario y día'],
            ...employeeMatrixRows,
            [],
            ['Matriz de horas por novedad y día'],
            ...matrixRows
        ];
        const employeeTitleRow = 3;
        const employeeHeaderRow = employeeTitleRow + 1;
        const employeeTotalRow = employeeHeaderRow + employeeMatrixRows.length - 1;
        const noveltyTitleRow = employeeTotalRow + 2;
        const noveltyHeaderRow = noveltyTitleRow + 1;
        const noveltyTotalRow = noveltyHeaderRow + matrixRows.length - 1;
        const headerRows = new Set([noveltyHeaderRow, employeeHeaderRow]);
        const totalRows = new Set([noveltyTotalRow, employeeTotalRow]);
        const titleRows = new Set([0, employeeTitleRow, noveltyTitleRow]);
        const mergeRows = new Set([0, 1, employeeTitleRow, noveltyTitleRow]);
        const labelColumns = new Map([
            ...matrixRows.slice(1, -1).map((_, index) => [noveltyHeaderRow + index + 1, [0]]),
            ...employeeRows.map((_, index) => [employeeHeaderRow + index + 1, [0, 1]])
        ]);
        const button = document.getElementById('dashboard-novedades-download');
        button.disabled = true;
        clearError();
        try {
            const workbook = new JSZip();
            workbook.file('[Content_Types].xml',
                xmlDeclaration
                + `<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">`
                + `<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>`
                + `<Default Extension="xml" ContentType="application/xml"/>`
                + `<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>`
                + `<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>`
                + `<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>`
                + `</Types>`);
            workbook.folder('_rels').file('.rels',
                xmlDeclaration
                + `<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">`
                + `<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>`
                + `</Relationships>`);
            workbook.folder('xl').file('workbook.xml',
                xmlDeclaration
                + `<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">`
                + `<sheets><sheet name="Disponibilidad" sheetId="1" r:id="rId1"/></sheets></workbook>`);
            workbook.folder('xl').folder('_rels').file('workbook.xml.rels',
                xmlDeclaration
                + `<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">`
                + `<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>`
                + `<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>`
                + `</Relationships>`);
            workbook.folder('xl').folder('worksheets').file('sheet1.xml', worksheetXml(rows, headerRows, totalRows, titleRows, mergeRows, labelColumns));
            workbook.folder('xl').file('styles.xml',
                xmlDeclaration
                + `<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">`
                + `<numFmts count="1"><numFmt numFmtId="164" formatCode="#,##0.00;[Red]-#,##0.00;–"/></numFmts>`
                + `<fonts count="3"><font><sz val="11"/><name val="Calibri"/></font>`
                + `<font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font>`
                + `<font><b/><color rgb="FF000000"/><sz val="16"/><name val="Calibri"/></font></fonts>`
                + `<fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>`
                + `<fill><patternFill patternType="solid"><fgColor rgb="FF1F4E78"/><bgColor indexed="64"/></patternFill></fill>`
                + `<fill><patternFill patternType="solid"><fgColor rgb="FFD9EAF7"/><bgColor indexed="64"/></patternFill></fill></fills>`
                + `<borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border>`
                + `<border><left style="thin"><color rgb="FFD9E2F3"/></left><right style="thin"><color rgb="FFD9E2F3"/></right>`
                + `<top style="thin"><color rgb="FFD9E2F3"/></top><bottom style="thin"><color rgb="FFD9E2F3"/></bottom><diagonal/></border></borders>`
                + `<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>`
                + `<cellXfs count="6"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>`
                + `<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>`
                + `<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyAlignment="1"><alignment vertical="center"/></xf>`
                + `<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>`
                + `<xf numFmtId="0" fontId="2" fillId="3" borderId="0" xfId="0" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>`
                + `<xf numFmtId="0" fontId="0" fillId="3" borderId="0" xfId="0" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>`
                + `</cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>`);
            const blob = await workbook.generateAsync({
                type: 'blob',
                mimeType: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `disponibilidad_${startInput.value.replace(/\//g, '-')}_${endInput.value.replace(/\//g, '-')}.xlsx`;
            document.body.append(link);
            link.click();
            link.remove();
            window.setTimeout(() => URL.revokeObjectURL(url), 1000);
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible generar el archivo Excel.');
        } finally {
            button.disabled = false;
        }
    }
    async function loadInitialData(start, end) {
        const dateParams = new URLSearchParams({ fecha_inicio: start, fecha_fin: end });
        const noveltiesResponse = await fetch(`${endpoint}?${dateParams}`, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        });
        const noveltiesPayload = await jsonFromResponse(noveltiesResponse, 'Novedades');
        if (!noveltiesResponse.ok || noveltiesPayload.success === false) {
            throw new Error(noveltiesPayload.message || noveltiesPayload.error || `No fue posible consultar las novedades (HTTP ${noveltiesResponse.status}).`);
        }

        const holidaysResponse = await fetch(holidaysEndpoint, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        });
        const holidaysPayload = await jsonFromResponse(holidaysResponse, 'Festivos');
        if (!holidaysResponse.ok || holidaysPayload.success === false) {
            throw new Error(holidaysPayload.message || holidaysPayload.error || `No fue posible consultar los festivos (HTTP ${holidaysResponse.status}).`);
        }

        const schedulesResponse = await fetch(schedulesEndpoint, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        });
        const schedulesPayload = await jsonFromResponse(schedulesResponse, 'Horarios laborales');
        if (!schedulesResponse.ok || schedulesPayload.success === false) {
            throw new Error(schedulesPayload.message || schedulesPayload.error || `No fue posible consultar los horarios laborales (HTTP ${schedulesResponse.status}).`);
        }

        let employeesPayload = null;
        if (!employeeCatalogLoaded) {
            const employeesResponse = await fetch(employeesEndpoint, {
                credentials: 'same-origin',
                headers: { Accept: 'application/json' }
            });
            employeesPayload = await jsonFromResponse(employeesResponse, 'Empleados');
            if (!employeesResponse.ok || employeesPayload.success === false) {
                throw new Error(employeesPayload.message || employeesPayload.error || `No fue posible consultar los empleados (HTTP ${employeesResponse.status}).`);
            }
        }

        if (employeesPayload) {
            employeeCatalog = rowsFrom(employeesPayload, ['empleados', 'empleado', 'personal', 'personales', 'data', 'rows']);
            employeeCatalogLoaded = true;
        }
        schedules = rowsFrom(schedulesPayload, ['horarios', 'horarios_laborales', 'data', 'rows']);
        allRows = rowsFrom(noveltiesPayload, ['novedades', 'data', 'rows']);
        holidayDates = new Set(rowsFrom(holidaysPayload, ['festivos', 'data', 'rows'])
            .map((row) => toIsoDate(valueFrom(row, ['Fecha', 'fecha'])))
            .filter(Boolean));
    }
    async function search() {
        if (loading) return;
        clearError();
        const start = toIsoDate(startInput.value);
        const end = toIsoDate(endInput.value);
        if (!start || !end) return showError('Ingrese fechas válidas en formato día/mes/año.');
        if (start > end) return showError('La fecha final no puede ser anterior a la fecha inicial.');
        loading = true;
        const searchButton = document.getElementById('dashboard-novedades-search');
        searchButton.disabled = true;
        searchButton.textContent = 'Cargando...';
        try {
            await loadInitialData(start, end);
            const days = monthDates(start, end);
            const workingDays = new Set(days);
            const rows = allRows.filter((row) => {
                const date = toIsoDate(valueFrom(row, ['Fecha', 'fecha', 'FechaInicio', 'fechaInicio', 'fecha_inicio']));
                return date >= start && date <= end && workingDays.has(date);
            });
            updateDashboard(rows, days, start, end);
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible cargar el dashboard.');
        } finally {
            loading = false;
            searchButton.disabled = false;
            searchButton.textContent = 'Consultar';
        }
    }
    [startInput, endInput].forEach((input) => {
        input._datepicker = new Datepicker(input, { format: 'dd/mm/yyyy', autohide: true });
    });
    const now = new Date();
    startInput._datepicker.setDate(new Date(now.getFullYear(), now.getMonth(), 1));
    endInput._datepicker.setDate(new Date(now.getFullYear(), now.getMonth() + 1, 0));
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        void search();
    });
    employeeMatrixIncludeCalistenia.addEventListener('change', renderMatrices);
    noveltyMatrixIncludeCalistenia.addEventListener('change', renderMatrices);
    excludeBudgetCargosFilter.addEventListener('change', () => {
        try {
            updateBudget();
        } catch (error) {
            showError(error instanceof Error ? error.message : 'No fue posible calcular las horas presupuestadas.');
        }
    });
    document.getElementById('dashboard-novedades-download').addEventListener('click', downloadMatrix);
    void search();
})();
</script>
