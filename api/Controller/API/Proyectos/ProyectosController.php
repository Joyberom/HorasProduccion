<?php
require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelProyectos.php';

header("Content-Type: application/json");

class ProyectosController extends BaseController {

    private $modelo;

    public function __construct() {
        parent::__construct(['Desarrollo', 'Administrador','Gerencia','Proyectos','Supervisor','TalentoHumano','Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);

        $this->modelo = new ModelProyectos();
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
       POST - CREAR PROYECTO
    ============================================================ */
    private function handlePostRequest() {

        $data = json_decode(file_get_contents("php://input"), true);

        $required = ['Codigo', 'Descripcion'];
        foreach ($required as $campo) {
            if (!isset($data[$campo]) || $data[$campo] === '') {
                responder(400, "El campo $campo es obligatorio.");
                return;
            }
        }

        $codigo = $this->validarCodigo($data['Codigo']);
        if ($codigo === false) {
            return;
        }

        if ($this->modelo->mdlExisteProyecto($codigo)) {
            responder(409, "Ya existe un proyecto con ese Codigo");
            return;
        }

        $datos = [
            'Codigo'      => $codigo,
            'Descripcion' => $this->sanitizeString($data['Descripcion']),
            'Fechainicio' => $this->validarFecha($data['Fechainicio'] ?? null),
            'FechaFinalizacion' => $this->validarFecha($data['FechaFinalizacion'] ?? null),
            'OrdenFabricacion' => $this->validarOrdenFabricacion($data['OrdenFabricacion'] ?? null),
            'Estado'      => $this->validarEstado($data['Estado'] ?? 'Activo'),
        ];

        if ($datos['Fechainicio'] === false || $datos['FechaFinalizacion'] === false
            || $datos['OrdenFabricacion'] === false || $datos['Estado'] === false) {
            return;
        }

        try {
            $nuevo = $this->modelo->mdlCrearProyecto($datos);
            responder(201, "Proyecto creado correctamente", [
                "proyecto" => $nuevo
            ]);
        } catch (Exception $e) {
            responder(500, "Error al crear el proyecto: " . $e->getMessage());
        }
    }

    /* ============================================================
       GET - OBTENER UNO O TODOS
    ============================================================ */
    private function handleGetRequest() {

        $codigo = $_GET['Codigo'] ?? null;

        if ($codigo !== null) {
            $codigo = $this->validarCodigo($codigo);
            if ($codigo === false) {
                return;
            }

            $registro = $this->modelo->mdlObtenerProyectoPorCodigo($codigo);

            if ($registro) {
                responder(200, "Proyecto encontrado", [
                    "proyecto" => $registro
                ]);
            } else {
                responder(404, "Proyecto no encontrado");
            }

        } else {
            $registros = $this->modelo->mdlObtenerTodosProyectos();
            responder(200, "Registros encontrados", [
                "proyectos" => $registros
            ]);
        }
    }

    /* ============================================================
       PUT - ACTUALIZAR
    ============================================================ */
    private function handlePutRequest() {

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['Codigo'])) {
            responder(400, "Codigo no proporcionado");
            return;
        }

        $codigo = $this->validarCodigo($data['Codigo']);
        if ($codigo === false) {
            return;
        }

        if (!$this->modelo->mdlExisteProyecto($codigo)) {
            responder(404, "Proyecto no encontrado");
            return;
        }

        $datos = [];

        if (isset($data['Descripcion'])) {
            $datos['Descripcion'] = $this->sanitizeString($data['Descripcion']);
        }

        if (array_key_exists('Fechainicio', $data)) {
            $datos['Fechainicio'] = $this->validarFecha($data['Fechainicio']);
            if ($datos['Fechainicio'] === false) {
                return;
            }
        }

        if (array_key_exists('FechaFinalizacion', $data)) {
            $datos['FechaFinalizacion'] = $this->validarFecha($data['FechaFinalizacion']);
            if ($datos['FechaFinalizacion'] === false) {
                return;
            }
        }

        if (array_key_exists('OrdenFabricacion', $data)) {
            $datos['OrdenFabricacion'] = $this->validarOrdenFabricacion($data['OrdenFabricacion']);
            if ($datos['OrdenFabricacion'] === false) {
                return;
            }
        }

        if (array_key_exists('Estado', $data)) {
            $datos['Estado'] = $this->validarEstado($data['Estado']);
            if ($datos['Estado'] === false) {
                return;
            }
        }

        if (empty($datos)) {
            responder(400, "No se proporcionaron datos para actualizar.");
            return;
        }

        try {
            $actualizado = $this->modelo->mdlActualizarProyecto($codigo, $datos);
            responder(200, "Registro actualizado correctamente", [
                "proyecto" => $actualizado
            ]);
        } catch (Exception $e) {
            responder(500, "Error al actualizar proyecto: " . $e->getMessage());
        }
    }

    /* ============================================================
       DELETE - ELIMINAR
    ============================================================ */
    private function handleDeleteRequest() {

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['Codigo'])) {
            responder(400, "Codigo no proporcionado");
            return;
        }

        $codigo = $this->validarCodigo($data['Codigo']);
        if ($codigo === false) {
            return;
        }

        try {
            $resp = $this->modelo->mdlEliminarProyecto($codigo);
            if ($resp) {
                responder(200, "Proyecto eliminado correctamente");
            } else {
                responder(404, "Proyecto no encontrado");
            }
        } catch (Exception $e) {
            // Captura si el proyecto tiene registros relacionados
            // en horas_hombre u horas_maquina (FK constraint)
            responder(409, "No se puede eliminar: el proyecto tiene registros de horas asociados");
        }
    }

    /* ============================================================
       SANITIZERS
    ============================================================ */
    private function validarCodigo($value) {
        if (!is_string($value) && !is_int($value)) {
            responder(400, "Codigo debe ser un texto de máximo 20 caracteres.");
            return false;
        }

        $codigo = trim((string) $value);
        if ($codigo === '' || mb_strlen($codigo, 'UTF-8') > 20) {
            responder(400, "Codigo debe ser un texto de máximo 20 caracteres.");
            return false;
        }

        return $codigo;
    }

    private function sanitizeString($value) {
        return $value !== null ? trim(strip_tags($value)) : null;
    }

    private function validarFecha($value) {
        if ($value === null) {
            return null;
        }

        if (!is_string($value)
            || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            responder(400, "Las fechas deben tener el formato YYYY-MM-DD o ser null.");
            return false;
        }

        $fecha = DateTime::createFromFormat('!Y-m-d', $value);
        $errores = DateTime::getLastErrors();

        if ($fecha === false || ($errores !== false
            && ($errores['warning_count'] > 0 || $errores['error_count'] > 0))) {
            responder(400, "La fecha proporcionada no es válida.");
            return false;
        }

        return $value;
    }

    private function validarEstado($value) {
        if (!is_string($value)) {
            responder(400, "Estado debe ser un texto de máximo 50 caracteres.");
            return false;
        }

        $estado = trim(strip_tags($value));
        if ($estado === '' || strlen($estado) > 50) {
            responder(400, "Estado debe ser un texto de máximo 50 caracteres.");
            return false;
        }

        return $estado;
    }

    private function validarOrdenFabricacion($value) {
        if ($value === null) {
            return null;
        }

        if (!is_string($value)) {
            responder(400, "OrdenFabricacion debe ser un texto de máximo 20 caracteres o null.");
            return false;
        }

        $ordenFabricacion = trim(strip_tags($value));
        if (mb_strlen($ordenFabricacion, 'UTF-8') > 20) {
            responder(400, "OrdenFabricacion debe ser un texto de máximo 20 caracteres o null.");
            return false;
        }

        return $ordenFabricacion;
    }
}

$controller = new ProyectosController();
$controller->handleRequest();