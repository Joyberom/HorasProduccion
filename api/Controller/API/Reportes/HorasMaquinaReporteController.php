
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Models/API/Reportes/ModelReporteHorasMaquina.php';


class HorasMaquinaReporteController extends BaseController
{
    private $modelo;


    public function __construct()
    {
        parent::__construct(['Desarrollo', 'Administrador','Gerencia','Proyectos','Supervisor','TalentoHumano','Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);

        $this->modelo = new ModelReporteHorasMaquina();
    }


    /**
     * ============================================================
     * RESPUESTA
     * ============================================================
     */
    private function responderJSON($status, $mensaje, $data = null)
    {
        http_response_code($status);

        echo json_encode([
            'status' => $status,
            'mensaje' => $mensaje,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }


    /**
     * ============================================================
     * VALIDAR FECHAS
     * ============================================================
     */
    private function validarFechas()
    {
        $fechaInicio = $_GET['fecha_inicio'] ?? null;
        $fechaFin = $_GET['fecha_fin'] ?? null;


        if (!$fechaInicio || !$fechaFin) {

            $this->responderJSON(
                400,
                'Los parámetros fecha_inicio y fecha_fin son obligatorios.'
            );
        }


        $inicio = DateTime::createFromFormat('Y-m-d', $fechaInicio);
        $fin = DateTime::createFromFormat('Y-m-d', $fechaFin);


        if (
            !$inicio ||
            !$fin ||
            $inicio->format('Y-m-d') !== $fechaInicio ||
            $fin->format('Y-m-d') !== $fechaFin
        ) {

            $this->responderJSON(
                400,
                'Las fechas deben tener el formato YYYY-MM-DD.'
            );
        }


        if ($inicio > $fin) {

            $this->responderJSON(
                400,
                'fecha_inicio no puede ser mayor que fecha_fin.'
            );
        }


        return [
            'inicio' => $fechaInicio,
            'fin' => $fechaFin
        ];
    }


    /**
     * ============================================================
     * EJECUCIÓN
     * ============================================================
     */
    public function ejecutar()
    {
        try {

            /*
             * ----------------------------------------------------
             * SOLO GET
             * ----------------------------------------------------
             */
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {

                $this->responderJSON(
                    405,
                    'Este endpoint solamente permite solicitudes GET.'
                );
            }


            /*
             * ----------------------------------------------------
             * TIPO DE REPORTE
             * ----------------------------------------------------
             */
            $reporte = $_GET['reporte'] ?? null;


            if (!$reporte) {

                $this->responderJSON(
                    400,
                    'El parámetro reporte es obligatorio.'
                );
            }


            /*
             * ----------------------------------------------------
             * FECHAS
             * ----------------------------------------------------
             */
            $fechas = $this->validarFechas();

            $fechaInicio = $fechas['inicio'];
            $fechaFin = $fechas['fin'];


            /*
             * ====================================================
             * REPORTE RESUMEN
             * ====================================================
             */
            if ($reporte === 'resumen') {

                $resultado = $this->modelo->resumen(
                    $fechaInicio,
                    $fechaFin
                );


                $this->responderJSON(
                    200,
                    'Resumen de horas de maquinaria obtenido correctamente.',
                    $resultado
                );
            }


            /*
             * ====================================================
             * REPORTE POR MÁQUINA
             * ====================================================
             */
            if ($reporte === 'maquina') {

                $idMaquinaria = $_GET['idMaquinaria'] ?? null;


                if ($idMaquinaria === null || $idMaquinaria === '') {

                    $this->responderJSON(
                        400,
                        'El parámetro idMaquinaria es obligatorio.'
                    );
                }


                if (!is_numeric($idMaquinaria)) {

                    $this->responderJSON(
                        400,
                        'idMaquinaria debe ser numérico.'
                    );
                }


                $resultado = $this->modelo->porMaquina(
                    (int)$idMaquinaria,
                    $fechaInicio,
                    $fechaFin
                );


                if (!$resultado) {

                    $this->responderJSON(
                        404,
                        'No existen registros para la máquina en el período indicado.'
                    );
                }


                $this->responderJSON(
                    200,
                    'Reporte de máquina obtenido correctamente.',
                    $resultado
                );
            }


            /*
             * ====================================================
             * MÁQUINA → PROYECTOS
             * ====================================================
             */
            if ($reporte === 'maquina-proyectos') {

                $idMaquinaria = $_GET['idMaquinaria'] ?? null;


                if ($idMaquinaria === null || $idMaquinaria === '') {

                    $this->responderJSON(
                        400,
                        'El parámetro idMaquinaria es obligatorio.'
                    );
                }


                if (!is_numeric($idMaquinaria)) {

                    $this->responderJSON(
                        400,
                        'idMaquinaria debe ser numérico.'
                    );
                }


                $resultado = $this->modelo->maquinaProyectos(
                    (int)$idMaquinaria,
                    $fechaInicio,
                    $fechaFin
                );


                if (!$resultado) {

                    $this->responderJSON(
                        404,
                        'La máquina no tiene horas registradas en proyectos durante el período indicado.'
                    );
                }


                $this->responderJSON(
                    200,
                    'Proyectos de la máquina obtenidos correctamente.',
                    $resultado
                );
            }


            /*
             * ====================================================
             * REPORTE POR PROYECTO
             * ====================================================
             */
            if ($reporte === 'proyecto') {

                $idProyecto = $_GET['idProyecto'] ?? null;


                if ($idProyecto === null || $idProyecto === '') {

                    $this->responderJSON(
                        400,
                        'El parámetro idProyecto es obligatorio.'
                    );
                }


                $resultado = $this->modelo->porProyecto(
                    $idProyecto,
                    $fechaInicio,
                    $fechaFin
                );


                if (!$resultado) {

                    $this->responderJSON(
                        404,
                        'No existen horas de maquinaria para el proyecto en el período indicado.'
                    );
                }


                $this->responderJSON(
                    200,
                    'Reporte del proyecto obtenido correctamente.',
                    $resultado
                );
            }


            /*
             * ====================================================
             * PROYECTO → MÁQUINAS
             * ====================================================
             */
            if ($reporte === 'proyecto-maquinas') {

                $idProyecto = $_GET['idProyecto'] ?? null;


                if ($idProyecto === null || $idProyecto === '') {

                    $this->responderJSON(
                        400,
                        'El parámetro idProyecto es obligatorio.'
                    );
                }


                $resultado = $this->modelo->proyectoMaquinas(
                    $idProyecto,
                    $fechaInicio,
                    $fechaFin
                );


                if (!$resultado) {

                    $this->responderJSON(
                        404,
                        'El proyecto no tiene maquinaria registrada en el período indicado.'
                    );
                }


                $this->responderJSON(
                    200,
                    'Máquinas del proyecto obtenidas correctamente.',
                    $resultado
                );
            }


            /*
             * ====================================================
             * DETALLE
             * ====================================================
             */
            if ($reporte === 'detalle') {

                $idSupervisor = $_GET['idSupervisor'] ?? null;
                $idMaquinaria = $_GET['idMaquinaria'] ?? null;
                $idProyecto = $_GET['idProyecto'] ?? null;


                if (
                    $idSupervisor !== null &&
                    $idSupervisor !== '' &&
                    !is_numeric($idSupervisor)
                ) {

                    $this->responderJSON(
                        400,
                        'idSupervisor debe ser numérico.'
                    );
                }


                if (
                    $idMaquinaria !== null &&
                    $idMaquinaria !== '' &&
                    !is_numeric($idMaquinaria)
                ) {

                    $this->responderJSON(
                        400,
                        'idMaquinaria debe ser numérico.'
                    );
                }


                $resultado = $this->modelo->detalle(
                    $fechaInicio,
                    $fechaFin,
                    $idSupervisor,
                    $idMaquinaria,
                    $idProyecto
                );


                $this->responderJSON(
                    200,
                    'Detalle de horas de maquinaria obtenido correctamente.',
                    $resultado
                );
            }


            /*
             * ====================================================
             * REPORTE NO EXISTE
             * ====================================================
             */
            $this->responderJSON(
                400,
                'Tipo de reporte no válido.',
                [
                    'reportes_disponibles' => [
                        'resumen',
                        'maquina',
                        'maquina-proyectos',
                        'proyecto',
                        'proyecto-maquinas',
                        'detalle'
                    ]
                ]
            );


        } catch (PDOException $e) {

            $this->responderJSON(
                500,
                'Error de base de datos.',
                [
                    'error' => $e->getMessage()
                ]
            );


        } catch (Exception $e) {

            $this->responderJSON(
                500,
                'Error interno del servidor.',
                [
                    'error' => $e->getMessage()
                ]
            );
        }
    }
}


/*
|--------------------------------------------------------------------------
| EJECUTAR CONTROLADOR
|--------------------------------------------------------------------------
*/

$controller = new HorasMaquinaReporteController();

$controller->ejecutar();

