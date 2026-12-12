<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/Reportes/ModelReporteHorasHombre.php';

header("Content-Type: application/json");

class HorasHombreReporteController extends BaseController
{

    private $modelo;


    /* ============================================================
       CONSTRUCTOR
    ============================================================ */
    public function __construct()
    {
        parent::__construct(['Desarrollo', 'Administrador','Gerencia','Proyectos','Supervisor','TalentoHumano','Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);

        $this->modelo = new ModelReporteHorasHombre();
    }


    /* ============================================================
       MANEJAR REQUEST
    ============================================================ */
    public function handleRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            responder(405, "Este endpoint solamente permite GET.");
            return;
        }

        $this->handleGetRequest();
    }


    /* ============================================================
       GET - REPORTES
    ============================================================ */
    private function handleGetRequest()
    {

        $reporte = $_GET['reporte'] ?? (
            !empty($_GET['idProyecto'])
                ? 'proyecto-detallado'
                : 'resumen'
        );
        $fechaInicio = $this->sanitizeDateOnly(
            $_GET['fecha_inicio'] ?? null
        );
        $fechaFin = $this->sanitizeDateOnly(
            $_GET['fecha_fin'] ?? null
        );

        foreach ([
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin
        ] as $campo => $fecha) {
            if (
                array_key_exists($campo, $_GET) &&
                $_GET[$campo] !== '' &&
                $fecha === null
            ) {
                responder(
                    400,
                    "$campo debe tener el formato YYYY-MM-DD."
                );
                return;
            }
        }

        if ($reporte === 'sap') {
            if (($fechaInicio === null) !== ($fechaFin === null)) {
                responder(
                    400,
                    "Para el reporte SAP debe enviar fecha_inicio y fecha_fin juntas, o dejar ambas sin enviar."
                );
                return;
            }

            if ($fechaInicio === null) {
                $fechaInicio = (new DateTimeImmutable('first day of last month'))
                    ->format('Y-m-d');
                $fechaFin = (new DateTimeImmutable('last day of last month'))
                    ->format('Y-m-d');
            }
        }

        $filtros = [
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,

            'idSupervisor' => isset($_GET['idSupervisor'])
                ? $this->sanitizeInt($_GET['idSupervisor'])
                : null,

            'idOperario' => isset($_GET['idOperario'])
                ? $this->sanitizeInt($_GET['idOperario'])
                : null,

            'idProyecto' => isset($_GET['idProyecto'])
                ? $this->sanitizeString($_GET['idProyecto'])
                : null,

            'idLabor' => isset($_GET['idLabor'])
                ? $this->sanitizeInt($_GET['idLabor'])
                : null
        ];


        /* ========================================================
           VALIDAR FECHAS
        ======================================================== */

        if (
            $filtros['fecha_inicio'] &&
            $filtros['fecha_fin'] &&
            $filtros['fecha_inicio'] > $filtros['fecha_fin']
        ) {
            responder(
                400,
                "La fecha_inicio no puede ser mayor que la fecha_fin."
            );
            return;
        }


        /* ========================================================
           EJECUTAR REPORTE
        ======================================================== */

        try {

            switch ($reporte) {
                /* =================================================
                   REPORTE CONSOLIDADO PARA CARGA EN SAP
                ================================================= */
                case 'sap':

                    if (
                        isset($_GET['idLabor']) &&
                        $_GET['idLabor'] !== '' &&
                        (
                            !is_scalar($_GET['idLabor']) ||
                            !ctype_digit((string) $_GET['idLabor']) ||
                            (int) $_GET['idLabor'] < 1
                        )
                    ) {
                        responder(400, "idLabor debe ser un entero positivo.");
                        return;
                    }

                    $resultado = $this->modelo->mdlReporteSap($filtros);

                    responder(
                        200,
                        "Reporte de horas hombre para carga en SAP",
                        [
                            "periodo" => [
                                "fecha_inicio" => $filtros['fecha_inicio'],
                                "fecha_fin" => $filtros['fecha_fin']
                            ],
                            "labores" => $resultado
                        ]
                    );

                    break;


                /* =================================================
                   RESUMEN
                ================================================= */
                case 'resumen':

                    $resultado = $this->modelo->mdlResumenGeneral(
                        $filtros
                    );

                    responder(
                        200,
                        "Resumen de horas hombre",
                        [
                            "periodo" => [
                                "fecha_inicio" => $filtros['fecha_inicio'],
                                "fecha_fin" => $filtros['fecha_fin']
                            ],
                            "resumen" => $resultado
                        ]
                    );

                    break;


                /* =================================================
                   OPERARIO
                ================================================= */
                case 'operario':

                    if (!$filtros['idOperario']) {
                        responder(
                            400,
                            "idOperario es obligatorio."
                        );
                        return;
                    }

                    $resultado = $this->modelo->mdlResumenOperario(
                        $filtros
                    );

                    if (!$resultado) {
                        responder(
                            404,
                            "No se encontraron registros para el operario."
                        );
                        return;
                    }

                    responder(
                        200,
                        "Resumen del operario",
                        [
                            "periodo" => [
                                "fecha_inicio" => $filtros['fecha_inicio'],
                                "fecha_fin" => $filtros['fecha_fin']
                            ],
                            "operario" => $resultado
                        ]
                    );

                    break;


                /* =================================================
                   PROYECTOS DE OPERARIO
                ================================================= */
                case 'operario-proyectos':

                    if (!$filtros['idOperario']) {
                        responder(
                            400,
                            "idOperario es obligatorio."
                        );
                        return;
                    }

                    $resultado = $this->modelo->mdlProyectosOperario(
                        $filtros
                    );

                    responder(
                        200,
                        "Proyectos trabajados por el operario",
                        [
                            "periodo" => [
                                "fecha_inicio" => $filtros['fecha_inicio'],
                                "fecha_fin" => $filtros['fecha_fin']
                            ],
                            "proyectos" => $resultado
                        ]
                    );

                    break;


                /* =================================================
                   LABORES DE OPERARIO
                ================================================= */
                case 'operario-labores':

                    if (!$filtros['idOperario']) {
                        responder(
                            400,
                            "idOperario es obligatorio."
                        );
                        return;
                    }

                    $resultado = $this->modelo->mdlLaboresOperario(
                        $filtros
                    );

                    responder(
                        200,
                        "Labores realizadas por el operario",
                        [
                            "periodo" => [
                                "fecha_inicio" => $filtros['fecha_inicio'],
                                "fecha_fin" => $filtros['fecha_fin']
                            ],
                            "labores" => $resultado
                        ]
                    );

                    break;


                /* =================================================
                   PROYECTO
                ================================================= */
                case 'proyecto':

                    if (!$filtros['idProyecto']) {
                        responder(
                            400,
                            "idProyecto es obligatorio."
                        );
                        return;
                    }

                    $resultado = $this->modelo->mdlResumenProyecto(
                        $filtros
                    );

                    if (!$resultado) {
                        responder(
                            404,
                            "No se encontraron registros para el proyecto."
                        );
                        return;
                    }

                    responder(
                        200,
                        "Resumen del proyecto",
                        [
                            "periodo" => [
                                "fecha_inicio" => $filtros['fecha_inicio'],
                                "fecha_fin" => $filtros['fecha_fin']
                            ],
                            "proyecto" => $resultado
                        ]
                    );

                    break;


                /* =================================================
                   DETALLE CONSOLIDADO DE PROYECTO
                ================================================= */
                case 'proyecto-detallado':

                    if (!$filtros['idProyecto']) {
                        responder(
                            400,
                            "idProyecto es obligatorio."
                        );
                        return;
                    }

                    $resultado = $this->modelo->mdlDetalleProyecto(
                        $filtros
                    );

                    if (!$resultado) {
                        responder(
                            404,
                            "No se encontraron registros para el proyecto."
                        );
                        return;
                    }

                    responder(
                        200,
                        "Detalle consolidado de horas hombre del proyecto",
                        [
                            "periodo" => [
                                "fecha_inicio" => $filtros['fecha_inicio'],
                                "fecha_fin" => $filtros['fecha_fin']
                            ],
                            "resumen" => $resultado['resumen'],
                            "labores" => $resultado['labores'],
                            "tareas" => $resultado['tareas'],
                            "cargos" => $resultado['cargos'],
                            "empleados" => $resultado['empleados'],
                            "porFecha" => $resultado['porFecha'],
                            "actividades" => $resultado['actividades']
                        ]
                    );

                    break;


                /* =================================================
                   LABORES DE PROYECTO
                ================================================= */
                case 'proyecto-labores':

                    if (!$filtros['idProyecto']) {
                        responder(
                            400,
                            "idProyecto es obligatorio."
                        );
                        return;
                    }

                    $resultado = $this->modelo->mdlLaboresProyecto(
                        $filtros
                    );

                    responder(
                        200,
                        "Labores realizadas en el proyecto",
                        [
                            "periodo" => [
                                "fecha_inicio" => $filtros['fecha_inicio'],
                                "fecha_fin" => $filtros['fecha_fin']
                            ],
                            "labores" => $resultado
                        ]
                    );

                    break;


                /* =================================================
                   OPERARIOS DE PROYECTO + LABOR
                ================================================= */
                case 'proyecto-labor-operarios':

                    if (!$filtros['idProyecto']) {
                        responder(
                            400,
                            "idProyecto es obligatorio."
                        );
                        return;
                    }

                    if (!$filtros['idLabor']) {
                        responder(
                            400,
                            "idLabor es obligatorio."
                        );
                        return;
                    }

                    $resultado = $this->modelo->mdlOperariosProyectoLabor(
                        $filtros
                    );

                    responder(
                        200,
                        "Operarios que realizaron la labor",
                        [
                            "periodo" => [
                                "fecha_inicio" => $filtros['fecha_inicio'],
                                "fecha_fin" => $filtros['fecha_fin']
                            ],
                            "operarios" => $resultado
                        ]
                    );

                    break;


                /* =================================================
                   DETALLE
                ================================================= */
                case 'detalle':

                    $resultado = $this->modelo->mdlDetalle(
                        $filtros
                    );

                    responder(
                        200,
                        "Detalle de horas hombre",
                        [
                            "periodo" => [
                                "fecha_inicio" => $filtros['fecha_inicio'],
                                "fecha_fin" => $filtros['fecha_fin']
                            ],
                            "registros" => $resultado
                        ]
                    );

                    break;


                /* =================================================
                   REPORTE NO EXISTE
                ================================================= */
                default:

                    responder(
                        400,
                        "Reporte no válido.",
                        [
                            "reportes_disponibles" => [
                                "resumen",
                                "operario",
                                "operario-proyectos",
                                "operario-labores",
                                "proyecto",
                                "proyecto-detallado",
                                "proyecto-labores",
                                "proyecto-labor-operarios",
                                "sap",
                                "detalle"
                            ]
                        ]
                    );

                    break;
            }

        } catch (Exception $e) {

            responder(
                500,
                "Error al generar el reporte: " . $e->getMessage()
            );
        }
    }


    /* ============================================================
       SANITIZERS
    ============================================================ */
    private function sanitizeInt($value)
    {
        return $value !== null
            ? intval($value)
            : null;
    }


    private function sanitizeString($value)
    {
        return $value !== null
            ? trim(strip_tags($value))
            : null;
    }


    private function sanitizeDateOnly($value)
    {
        if (!is_string($value) || $value === '') {
            return null;
        }

        $fecha = DateTime::createFromFormat(
            'Y-m-d',
            $value
        );

        if (!$fecha || $fecha->format('Y-m-d') !== $value) {
            return null;
        }

        return $fecha->format('Y-m-d');
    }
}


/* ================================================================
   EJECUTAR CONTROLLER
================================================================ */

$controller = new HorasHombreReporteController();
$controller->handleRequest();