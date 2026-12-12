<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelHorasHombre.php';

header("Content-Type: application/json; charset=UTF-8");

class HorasHombreController extends BaseController
{
    private $modelo;

    public function __construct()
    {
        parent::__construct(['Desarrollo', 'Administrador','Gerencia','Proyectos','Supervisor','TalentoHumano','Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);

        $this->modelo = new ModelHorasHombre();
    }

    public function handleRequest()
    {
        switch ($_SERVER['REQUEST_METHOD']) {

            case 'POST':
                $this->handlePostRequest();
                break;

            case 'GET':
                $this->handleGetRequest();
                break;

            case 'PUT':
                $this->handlePutRequest();
                break;

            case 'DELETE':
                $this->handleDeleteRequest();
                break;

            default:
                responder(405, "Método no permitido");
                break;
        }
    }

    /* ============================================================
       POST - CREAR REGISTRO
    ============================================================ */
    private function handlePostRequest()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!is_array($data)) {
            responder(400, "El cuerpo de la solicitud debe contener un JSON válido.");
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | CAMPOS OBLIGATORIOS
        |--------------------------------------------------------------------------
        */
        $required = [
            'Fecha',
            'idSupervisor',
            'idOperario',
            'idProyecto',
            'idLabor',
            'tarea',
            'Horas'
        ];

        foreach ($required as $campo) {

            if (!isset($data[$campo]) || $data[$campo] === '') {

                responder(
                    400,
                    "El campo $campo es obligatorio."
                );

                return;
            }
        }

        if (
            !is_int($data['idSupervisor']) &&
            !is_string($data['idSupervisor'])
        ) {
            responder(400, 'idSupervisor debe ser un número entero positivo.');
            return;
        }

        $idSupervisor = filter_var(
            $data['idSupervisor'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($idSupervisor === false) {
            responder(400, 'idSupervisor debe ser un número entero positivo.');
            return;
        }

        if (!$this->modelo->mdlExisteIdSupervisor($idSupervisor)) {
            responder(400, 'idSupervisor debe corresponder a empleados.Cedula o usuarios.idEmpleado.');
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDAR TAREA
        |--------------------------------------------------------------------------
        */
        if (!is_string($data['tarea'])) {
            responder(
                400,
                "El campo tarea debe ser una cadena de texto."
            );
            return;
        }

        $tarea = $this->sanitizeString($data['tarea']);

        if ($tarea === null || $tarea === '') {

            responder(
                400,
                "El campo tarea es obligatorio."
            );

            return;
        }

        if (strlen($tarea) > 65535) {

            responder(
                400,
                "El campo tarea no puede superar los 65.535 bytes permitidos por la columna TEXT."
            );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | DATOS
        |--------------------------------------------------------------------------
        */
        $datos = [

            'Fecha'        => $this->sanitizeDate($data['Fecha']),

            'idSupervisor' => $idSupervisor,

            'idOperario'   => $this->sanitizeInt(
                $data['idOperario']
            ),

            'idProyecto'   => $this->sanitizeString(
                $data['idProyecto']
            ),

            'idLabor'      => $this->sanitizeInt(
                $data['idLabor']
            ),

            'tarea'        => $tarea,

            'Horas'        => (float) $data['Horas'],

            'Notas'        => isset($data['Notas'])
                ? $this->sanitizeText($data['Notas'])
                : null,

            'Origen'       => isset($data['Origen'])
                ? $this->sanitizeText($data['Origen'])
                : null
        ];

        /*
        |--------------------------------------------------------------------------
        | CREAR
        |--------------------------------------------------------------------------
        */
        try {

            $nuevo = $this->modelo->mdlCrearHorasHombre($datos);

            responder(
                201,
                "Registro de horas hombre creado correctamente",
                [
                    "horas_hombre" => $nuevo
                ]
            );

        } catch (Exception $e) {

            responder(
                500,
                "Error al crear el registro: " . $e->getMessage()
            );
        }
    }

    /* ============================================================
       GET - OBTENER UNO O TODOS
    ============================================================ */
    private function handleGetRequest()
    {
        $id = $_GET['idHorasHombre'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | OBTENER UNO
        |--------------------------------------------------------------------------
        */
        if ($id !== null) {

            $id = $this->sanitizeInt($id);

            $registro = $this->modelo->mdlObtenerHorasHombrePorId($id);

            if ($registro) {

                responder(
                    200,
                    "Registro encontrado",
                    [
                        "horas_hombre" => $registro
                    ]
                );

            } else {

                responder(
                    404,
                    "Registro no encontrado"
                );
            }

        }

        /*
        |--------------------------------------------------------------------------
        | OBTENER TODOS
        |--------------------------------------------------------------------------
        */
        else {

            $fechaInicio = $_GET['fecha_inicio'] ?? null;
            $fechaFin = $_GET['fecha_fin'] ?? null;

            if ($fechaInicio === '') {
                $fechaInicio = null;
            }

            if ($fechaFin === '') {
                $fechaFin = null;
            }

            if (($fechaInicio === null) !== ($fechaFin === null)) {
                responder(
                    400,
                    "Los parámetros fecha_inicio y fecha_fin deben enviarse juntos."
                );
            }

            if ($fechaInicio !== null) {
                if (
                    !is_string($fechaInicio) ||
                    !is_string($fechaFin) ||
                    !$this->esFechaValida($fechaInicio) ||
                    !$this->esFechaValida($fechaFin)
                ) {
                    responder(
                        400,
                        "Las fechas deben tener el formato YYYY-MM-DD y ser fechas válidas."
                    );
                }

                if ($fechaInicio > $fechaFin) {
                    responder(
                        400,
                        "fecha_inicio no puede ser mayor que fecha_fin."
                    );
                }
            } else {
                $inicioMes = new DateTimeImmutable('first day of this month');
                $fechaInicio = $inicioMes->format('Y-m-d');
                $fechaFin = $inicioMes
                    ->modify('last day of this month')
                    ->format('Y-m-d');
            }

            $registros =
                $this->modelo->mdlObtenerTodasHorasHombre(
                    $fechaInicio,
                    $fechaFin
                );

            responder(
                200,
                "Registros encontrados",
                [
                    "horas_hombre" => $registros
                ]
            );
        }
    }

    private function esFechaValida(string $fecha): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $fecha)) {
            return false;
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
        $errores = DateTimeImmutable::getLastErrors();

        return $date !== false
            && $date->format('Y-m-d') === $fecha
            && ($errores === false || (
                $errores['warning_count'] === 0
                && $errores['error_count'] === 0
            ));
    }

    /* ============================================================
       PUT - ACTUALIZAR
    ============================================================ */
    private function handlePutRequest()
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        if (!is_array($data)) {

            responder(
                400,
                "El cuerpo de la solicitud debe contener un JSON válido."
            );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | ID
        |--------------------------------------------------------------------------
        */
        if (!isset($data['idHorasHombre'])) {

            responder(
                400,
                "idHorasHombre no proporcionado"
            );

            return;
        }

        $id = $this->sanitizeInt(
            $data['idHorasHombre']
        );

        /*
        |--------------------------------------------------------------------------
        | EXISTENCIA
        |--------------------------------------------------------------------------
        */
        if (!$this->modelo->mdlExisteHorasHombre($id)) {

            responder(
                404,
                "Registro no encontrado"
            );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | DATOS A ACTUALIZAR
        |--------------------------------------------------------------------------
        */
        $datos = [];

        if (isset($data['Fecha']) && $data['Fecha'] !== '') {

            $datos['Fecha'] =
                $this->sanitizeDate($data['Fecha']);
        }

        if (isset($data['idSupervisor']) && $data['idSupervisor'] !== '') {

            if (
                !is_int($data['idSupervisor']) &&
                !is_string($data['idSupervisor'])
            ) {
                responder(400, 'idSupervisor debe ser un número entero positivo.');
                return;
            }

            $idSupervisor = filter_var(
                $data['idSupervisor'],
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if ($idSupervisor === false) {
                responder(400, 'idSupervisor debe ser un número entero positivo.');
                return;
            }

            if (!$this->modelo->mdlExisteIdSupervisor($idSupervisor)) {
                responder(400, 'idSupervisor debe corresponder a empleados.Cedula o usuarios.idEmpleado.');
                return;
            }

            $datos['idSupervisor'] = $idSupervisor;
        }

        if (isset($data['idOperario']) && $data['idOperario'] !== '') {

            $datos['idOperario'] =
                $this->sanitizeInt($data['idOperario']);
        }

        if (isset($data['idProyecto']) && $data['idProyecto'] !== '') {

            $datos['idProyecto'] =
                $this->sanitizeString($data['idProyecto']);
        }

        if (isset($data['idLabor']) && $data['idLabor'] !== '') {

            $datos['idLabor'] =
                $this->sanitizeInt($data['idLabor']);
        }

        /*
        |--------------------------------------------------------------------------
        | TAREA
        |--------------------------------------------------------------------------
        */
        if (isset($data['tarea'])) {

            if (!is_string($data['tarea'])) {
                responder(
                    400,
                    "El campo tarea debe ser una cadena de texto."
                );
                return;
            }

            $tarea = $this->sanitizeString(
                $data['tarea']
            );

            if ($tarea === null || $tarea === '') {

                responder(
                    400,
                    "Si se proporciona tarea, no puede estar vacía."
                );

                return;
            }

            if (strlen($tarea) > 65535) {

                responder(
                    400,
                    "El campo tarea no puede superar los 65.535 bytes permitidos por la columna TEXT."
                );

                return;
            }

            $datos['tarea'] = $tarea;
        }

        /*
        |--------------------------------------------------------------------------
        | HORAS
        |--------------------------------------------------------------------------
        */
        if (isset($data['Horas']) && $data['Horas'] !== '') {

            $horas = (float) $data['Horas'];

            if ($horas < 0) {

                responder(
                    400,
                    "El campo Horas no puede ser negativo."
                );

                return;
            }

            $datos['Horas'] = $horas;
        }

        /*
        |--------------------------------------------------------------------------
        | NOTAS
        |--------------------------------------------------------------------------
        */
        if (isset($data['Notas'])) {

            $datos['Notas'] =
                $this->sanitizeText($data['Notas']);
        }

        if (array_key_exists('Origen', $data)) {

            $datos['Origen'] =
                $this->sanitizeText($data['Origen']);
        }

        /*
        |--------------------------------------------------------------------------
        | ACTUALIZAR
        |--------------------------------------------------------------------------
        */
        try {

            $actualizado =
                $this->modelo->mdlActualizarHorasHombre(
                    $id,
                    $datos
                );

            responder(
                200,
                "Registro actualizado correctamente",
                [
                    "horas_hombre" => $actualizado
                ]
            );

        } catch (Exception $e) {

            responder(
                500,
                "Error al actualizar el registro: " .
                $e->getMessage()
            );
        }
    }

    /* ============================================================
       DELETE - ELIMINAR
    ============================================================ */
    private function handleDeleteRequest()
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        if (!is_array($data)) {

            responder(
                400,
                "El cuerpo de la solicitud debe contener un JSON válido."
            );

            return;
        }

        if (!isset($data['idHorasHombre'])) {

            responder(
                400,
                "idHorasHombre no proporcionado"
            );

            return;
        }

        $id = $this->sanitizeInt(
            $data['idHorasHombre']
        );

        try {

            $resp =
                $this->modelo->mdlEliminarHorasHombre($id);

            if ($resp) {

                responder(
                    200,
                    "Registro eliminado correctamente"
                );

            } else {

                responder(
                    404,
                    "Registro no encontrado"
                );
            }

        } catch (Exception $e) {

            responder(
                500,
                "Error al eliminar el registro: " .
                $e->getMessage()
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

    private function sanitizeText($value)
    {
        return $value !== null
            ? htmlspecialchars(
                $value,
                ENT_QUOTES,
                'UTF-8'
            )
            : null;
    }

    private function sanitizeDate($value)
    {
        if (!$value) {
            return null;
        }

        $timestamp = strtotime($value);

        if ($timestamp === false) {
            return null;
        }

        return date(
            'Y-m-d',
            $timestamp
        );
    }
}

/*
|--------------------------------------------------------------------------
| EJECUTAR CONTROLADOR
|--------------------------------------------------------------------------
*/

$controller = new HorasHombreController();
$controller->handleRequest();
