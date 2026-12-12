<style>
    #reporte-novedades-table_wrapper .dt-buttons {
        display: inline-flex !important;
        flex-wrap: wrap;
        align-items: center;
        gap: .35rem !important;
        margin-bottom: 2rem;
        width: fit-content !important;
        max-width: 100%;
    }

    #reporte-novedades-table_wrapper .dt-buttons > .btn-group {
        display: contents !important;
    }

    #reporte-novedades-table_wrapper .dt-buttons .dt-button {
        flex: 0 0 auto;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        width: max-content !important;
        min-width: 52px;
        height: 32px;
        padding: .375rem .75rem !important;
        font-size: .875rem;
        line-height: 1.25;
        border-radius: .25rem !important;
    }

    #reporte-novedades-table_wrapper.reporte-novedades-calendar-mode > .dataTables_length,
    #reporte-novedades-table_wrapper.reporte-novedades-calendar-mode > .dataTables_filter,
    #reporte-novedades-table_wrapper.reporte-novedades-calendar-mode > table,
    #reporte-novedades-table_wrapper.reporte-novedades-calendar-mode > .dataTables_info,
    #reporte-novedades-table_wrapper.reporte-novedades-calendar-mode > .dataTables_paginate {
        display: none !important;
    }

    #reporte-novedades-calendar-container {
        margin-top: 2rem;
    }

    #reporte-novedades-calendar-filter {
        margin-bottom: 1rem;
    }

    #reporte-novedades-calendar-legend {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1rem;
        margin-bottom: .75rem;
    }

    #reporte-novedades-calendar-legend .novedades-calendar-legend-item {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        color: #596579;
        font-size: .8rem;
        font-weight: 500;
    }

    #reporte-novedades-calendar-legend .novedades-calendar-legend-swatch {
        width: .55rem;
        height: .55rem;
        border-radius: 50%;
    }

    #reporte-novedades-calendar-legend .novedades-calendar-legend-saturday .novedades-calendar-legend-swatch {
        background: #77aee8;
    }

    #reporte-novedades-calendar-legend .novedades-calendar-legend-sunday .novedades-calendar-legend-swatch {
        background: #d96b72;
    }

    #reporte-novedades-calendar-legend .novedades-calendar-legend-holiday .novedades-calendar-legend-swatch {
        background: #e5a13b;
    }

    #reporte-novedades-calendar .fc-daygrid-day-frame {
        transition: background-color .15s ease;
    }

    #reporte-novedades-calendar .fc-daygrid-day.novedades-calendar-day-saturday .fc-daygrid-day-frame {
        background-color: #f3f8fe;
    }

    #reporte-novedades-calendar .fc-daygrid-day.novedades-calendar-day-saturday .fc-daygrid-day-number {
        color: #3977b5;
    }

    #reporte-novedades-calendar .fc-daygrid-day.novedades-calendar-day-sunday .fc-daygrid-day-frame {
        background-color: #fff5f5;
    }

    #reporte-novedades-calendar .fc-daygrid-day.novedades-calendar-day-sunday .fc-daygrid-day-number {
        color: #c84e58;
    }

    #reporte-novedades-calendar .fc-daygrid-day.novedades-calendar-day-holiday .fc-daygrid-day-frame {
        background-color: #fff8eb;
    }

    #reporte-novedades-calendar .fc-daygrid-day.novedades-calendar-day-holiday .fc-daygrid-day-number {
        color: #a96a16;
    }

    #reporte-novedades-create-form .hm-select-toggle,
    #reporte-novedades-edit-form .hm-select-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        overflow: hidden;
        min-height: 38px;
        padding: .375rem .75rem;
        border: 1px solid #ced4da;
        background-color: #fff;
        color: #495057;
    }

    #reporte-novedades-create-form .hm-select-toggle:hover,
    #reporte-novedades-edit-form .hm-select-toggle:hover,
    #reporte-novedades-create-form .hm-select-toggle:focus,
    #reporte-novedades-edit-form .hm-select-toggle:focus,
    #reporte-novedades-create-form .hm-select-toggle[aria-expanded="true"],
    #reporte-novedades-edit-form .hm-select-toggle[aria-expanded="true"] {
        border-color: #86b7fe;
        background-color: #fff;
        color: #495057;
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
    }

    #reporte-novedades-create-form .hm-select-label,
    #reporte-novedades-edit-form .hm-select-label {
        display: block;
        flex: 1 1 auto;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #reporte-novedades-create-form .hm-select-menu,
    #reporte-novedades-edit-form .hm-select-menu {
        max-height: min(60vh, 420px);
        overflow-y: auto;
        overscroll-behavior: contain;
    }

    .reporte-novedades-search-options {
        max-height: min(35vh, 240px);
        overflow-y: auto;
        overscroll-behavior: contain;
    }

    #reporte-novedades-create-form .hm-select-options .dropdown-item,
    #reporte-novedades-edit-form .hm-select-options .dropdown-item {
        min-height: 38px;
        padding: .55rem .75rem;
        border-radius: .3rem;
        color: #343a40;
        line-height: 1.35;
    }

    #reporte-novedades-create-form .hm-select-options .dropdown-item:hover,
    #reporte-novedades-create-form .hm-select-options .dropdown-item:focus,
    #reporte-novedades-edit-form .hm-select-options .dropdown-item:hover,
    #reporte-novedades-edit-form .hm-select-options .dropdown-item:focus {
        background: #f1f6fc;
        color: #0d6efd;
    }

    #reporte-novedades-calendar-context-menu {
        position: fixed;
        z-index: 1090;
        padding: .25rem;
        border: 1px solid #dee2e6;
        border-radius: .375rem;
        background: #fff;
        box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .15);
    }

    #reporte-novedades-calendar .fc-toolbar-title {
        text-transform: capitalize;
    }

    #reporte-novedades-calendar .fc-event {
        overflow: visible;
    }

    #reporte-novedades-calendar .fc-daygrid-event-harness {
        overflow: visible;
    }

    #reporte-novedades-calendar .fc-daygrid-event-harness.novedades-calendar-event-active {
        z-index: 30 !important;
    }

    #reporte-novedades-calendar .fc-daygrid-event-harness.novedades-calendar-event-active .fc-event {
        background-color: #0d6efd !important;
        border-color: #084298 !important;
        box-shadow: 0 0 0 2px rgba(13, 110, 253, .35), 0 .25rem .65rem rgba(8, 66, 152, .45);
    }

    #reporte-novedades-calendar .novedades-calendar-event-actions {
        position: absolute;
        top: calc(100% + 2px);
        left: 0;
        z-index: 20;
        display: none;
        align-items: center;
        gap: .25rem;
        padding: .25rem;
        border: 1px solid #adb5bd;
        border-radius: .35rem;
        background-color: #fff !important;
        opacity: 1 !important;
        box-shadow: 0 .35rem .8rem rgba(33, 37, 41, .28);
        white-space: nowrap;
    }

    #reporte-novedades-calendar .fc-event:hover .novedades-calendar-event-actions,
    #reporte-novedades-calendar .fc-event:focus-within .novedades-calendar-event-actions {
        display: flex;
    }

    #reporte-novedades-calendar .novedades-calendar-event-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: .2rem .4rem;
        font-size: .75rem;
    }

    @media (max-width: 575.98px) {
        #reporte-novedades-calendar .novedades-calendar-event-actions {
            gap: 0;
        }

        #reporte-novedades-calendar .novedades-calendar-event-actions .btn {
            padding: .2rem .35rem;
            font-size: .7rem;
        }
    }

    #reporte-novedades-calendar .fc-daygrid-day.reporte-novedades-selected-day .fc-daygrid-day-frame {
        background-color: #dbeafe;
        box-shadow: inset 0 0 0 2px #0d6efd;
    }

    #reporte-novedades-calendar .fc-daygrid-day.reporte-novedades-selected-day .fc-daygrid-day-number {
        color: #0d6efd;
        font-weight: 700;
    }
</style>

<div id="reporte-novedades-calendar-container" class="<?= $novedadesCalendarMode ? '' : 'd-none' ?>">
    <div class="card border">
        <div class="card-body">
            <div id="reporte-novedades-calendar-legend" aria-label="Leyenda de días del calendario">
                <span class="novedades-calendar-legend-item novedades-calendar-legend-saturday">
                    <span class="novedades-calendar-legend-swatch" aria-hidden="true"></span>
                    Sábado
                </span>
                <span class="novedades-calendar-legend-item novedades-calendar-legend-sunday">
                    <span class="novedades-calendar-legend-swatch" aria-hidden="true"></span>
                    Domingo
                </span>
                <span class="novedades-calendar-legend-item novedades-calendar-legend-holiday">
                    <span class="novedades-calendar-legend-swatch" aria-hidden="true"></span>
                    Festivo
                </span>
            </div>
            <div id="reporte-novedades-calendar-filter" class="form-check">
                <input id="reporte-novedades-calendar-omit-calistenia" class="form-check-input" type="checkbox" checked>
                <label class="form-check-label" for="reporte-novedades-calendar-omit-calistenia">
                    Omitir CALISTENIA del calendario
                </label>
            </div>
            <div id="reporte-novedades-calendar"></div>
        </div>
    </div>
</div>

<script src="../assets/js/plugins/index.global.min.js"></script>
