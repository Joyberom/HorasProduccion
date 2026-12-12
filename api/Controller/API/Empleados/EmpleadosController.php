<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelEmpleados.php';

header("Content-Type: application/json");

class EmpleadosController extends BaseController {

    private $modelo;

    public function __construct() {
        parent::__construct(['Desarrollo', 'Administrador','Gerencia','Proyectos','Supervisor','TalentoHumano','Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);

        $this->modelo = new ModelEmpleados();
    }

    public function handleRequest() {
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
       POST - CREAR EMPLEADO
    ============================================================ */
    private function handlePostRequest() {

        $data = json_decode(file_get_contents("php://input"), true);

        $required = ['Cedula', 'Nombres'];

        foreach ($required as $campo) {
            if (!isset($data[$campo]) || $data[$campo] === '') {
                responder(400, "El campo $campo es obligatorio.");
                return;
            }
        }

        $cedula = $this->sanitizeInt($data['Cedula']);

        if ($cedula <= 0) {
            responder(400, "Cedula debe ser un número entero mayor que cero.");
            return;
        }

        if ($this->modelo->mdlExisteEmpleado($cedula)) {
            responder(409, "Ya existe un empleado con esa Cedula");
            return;
        }

        $estado = array_key_exists('Estado', $data)
            ? $this->validarEstado($data['Estado'])
            : 'Activo';

        if ($estado === false) {
            return;
        }

        $nomina = array_key_exists('Nomina', $data)
            ? $this->validarCampoTexto($data['Nomina'], 'Nomina')
            : 'Planta';

        if ($nomina === false) {
            return;
        }

        $area = array_key_exists('Area', $data)
            ? $this->validarCampoTexto($data['Area'], 'Area')
            : 'Produccion';

        if ($area === false) {
            return;
        }

        $fechas = $this->validarFechasEmpleado($data);

        if ($fechas === false) {
            return;
        }

        $datos = [
            'Cedula'          => $cedula,
            'Nombres'         => $this->sanitizeString($data['Nombres']),
            'FechaNacimiento' => isset($data['FechaNacimiento'])
                ? $this->sanitizeString($data['FechaNacimiento'])
                : null,
            'Cargo'           => isset($data['Cargo'])
                ? $this->sanitizeString($data['Cargo'])
                : null,
            'Estado'          => $estado,
            'Nomina'          => $nomina,
            'Area'            => $area
        ];

        foreach ($fechas as $campo => $fecha) {
            $datos[$campo] = $fecha;
        }

        try {

            $nuevo = $this->modelo->mdlCrearEmpleado($datos);

            responder(201, "Empleado creado correctamente", [
                "empleado" => $nuevo
            ]);

        } catch (Exception $e) {
            responder(500, "Error al crear el empleado: " . $e->getMessage());
        }
    }

    /* ============================================================
       GET - OBTENER UNO O TODOS
    ============================================================ */
    private function handleGetRequest() {

        $cedula = $_GET['Cedula'] ?? null;

        if ($cedula !== null) {

            $cedula = $this->sanitizeInt($cedula);

            if ($cedula <= 0) {
                responder(400, "Cedula inválida");
                return;
            }

            $registro = $this->modelo->mdlObtenerEmpleadoPorCedula($cedula);

            if ($registro) {
                responder(200, "Empleado encontrado", [
                    "empleado" => $registro
                ]);
            } else {
                responder(404, "Empleado no encontrado");
            }

        } else {

            $registros = $this->modelo->mdlObtenerTodosEmpleados();

            responder(200, "Registros encontrados", [
                "empleados" => $registros
            ]);
        }
    }

    /* ============================================================
       PUT - ACTUALIZAR
    ============================================================ */
    private function handlePutRequest() {

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['Cedula'])) {
            responder(400, "Cedula no proporcionada");
            return;
        }

        $cedula = $this->sanitizeInt($data['Cedula']);

        if ($cedula <= 0) {
            responder(400, "Cedula inválida");
            return;
        }

        if (!$this->modelo->mdlExisteEmpleado($cedula)) {
            responder(404, "Empleado no encontrado");
            return;
        }

        $datos = [];

        if (isset($data['Nombres'])) {
            $datos['Nombres'] = $this->sanitizeString($data['Nombres']);
        }

        if (array_key_exists('FechaNacimiento', $data)) {
            $datos['FechaNacimiento'] = $data['FechaNacimiento'] !== null
                ? $this->sanitizeString($data['FechaNacimiento'])
                : null;
        }

        if (array_key_exists('Cargo', $data)) {
            $datos['Cargo'] = $data['Cargo'] !== null
                ? $this->sanitizeString($data['Cargo'])
                : null;
        }

        if (array_key_exists('Estado', $data)) {
            $estado = $this->validarEstado($data['Estado']);

            if ($estado === false) {
                return;
            }

            $datos['Estado'] = $estado;
        }

        foreach (['Nomina', 'Area'] as $campo) {
            if (array_key_exists($campo, $data)) {
                $valor = $this->validarCampoTexto($data[$campo], $campo);

                if ($valor === false) {
                    return;
                }

                $datos[$campo] = $valor;
            }
        }

        $fechas = $this->validarFechasEmpleado($data);

        if ($fechas === false) {
            return;
        }

        foreach ($fechas as $campo => $fecha) {
            $datos[$campo] = $fecha;
        }

        if (empty($datos)) {
            responder(400, "No se proporcionaron datos para actualizar.");
            return;
        }

        try {

            $actualizado = $this->modelo->mdlActualizarEmpleado(
                $cedula,
                $datos
            );

            responder(200, "Registro actualizado correctamente", [
                "empleado" => $actualizado
            ]);

        } catch (Exception $e) {
            responder(500, "Error al actualizar empleado: " . $e->getMessage());
        }
    }

    /* ============================================================
       DELETE - ELIMINAR
    ============================================================ */
    private function handleDeleteRequest() {

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['Cedula'])) {
            responder(400, "Cedula no proporcionada");
            return;
        }

        $cedula = $this->sanitizeInt($data['Cedula']);

        if ($cedula <= 0) {
            responder(400, "Cedula inválida");
            return;
        }

        try {

            $resp = $this->modelo->mdlEliminarEmpleado($cedula);

            if ($resp) {
                responder(200, "Empleado eliminado correctamente");
            } else {
                responder(404, "Empleado no encontrado");
            }

        } catch (Exception $e) {
            responder(
                409,
                "No se puede eliminar: el empleado tiene registros relacionados"
            );
        }
    }

    /* ============================================================
       SANITIZERS
    ============================================================ */
    private function sanitizeInt($value) {
        return $value !== null ? intval($value) : null;
    }

    private function sanitizeString($value) {
        return $value !== null ? trim(strip_tags($value)) : null;
    }

    private function validarEstado($value) {
        if ($value === null) {
            return null;
        }

        if (!is_string($value)) {
            responder(400, "Estado debe ser un texto de máximo 50 caracteres o null.");
            return false;
        }

        $estado = $this->sanitizeString($value);

        if (strlen($estado) > 50) {
            responder(400, "Estado debe tener máximo 50 caracteres.");
            return false;
        }

        return $estado;
    }

    private function validarCampoTexto($value, string $campo) {
        if (!is_string($value)) {
            responder(400, "$campo debe ser un texto de máximo 50 caracteres.");
            return false;
        }

        $valor = $this->sanitizeString($value);

        if (strlen($valor) > 50) {
            responder(400, "$campo debe tener máximo 50 caracteres.");
            return false;
        }

        return $valor;
    }

    private function validarFechasEmpleado(array $data) {
        $fechas = [];

        foreach (['FechaIngreso' => false, 'FechaRetiro' => true] as $campo => $nullable) {
            if (!array_key_exists($campo, $data)) {
                continue;
            }

            $valor = $data[$campo];

            if ($valor === null && $nullable) {
                $fechas[$campo] = null;
                continue;
            }

            if (!is_string($valor)) {
                responder(400, "$campo debe ser una fecha con formato YYYY-MM-DD.");
                return false;
            }

            $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
            $errores = DateTimeImmutable::getLastErrors();

            if (
                $fecha === false
                || ($errores !== false && ($errores['warning_count'] > 0 || $errores['error_count'] > 0))
                || $fecha->format('Y-m-d') !== $valor
            ) {
                responder(400, "$campo debe ser una fecha válida con formato YYYY-MM-DD.");
                return false;
            }

            $fechas[$campo] = $valor;
        }

        return $fechas;
    }
}

$controller = new EmpleadosController();
$controller->handleRequest();