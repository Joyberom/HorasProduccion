<?php
require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelMaquinaria.php';

header("Content-Type: application/json");

class MaquinariaController extends BaseController {

    private $modelo;

    public function __construct() {
        parent::__construct(['Desarrollo', 'Administrador','Gerencia','Proyectos','Supervisor','TalentoHumano','Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);
        $this->modelo = new ModelMaquinaria();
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
       POST - CREAR MAQUINARIA
    ============================================================ */
    private function handlePostRequest() {

        $data = json_decode(file_get_contents("php://input"), true);

        $required = ['idMaquinaria', 'Descripcion', 'Maquinaria'];
        foreach ($required as $campo) {
            if (!isset($data[$campo]) || $data[$campo] === '') {
                responder(400, "El campo $campo es obligatorio.");
                return;
            }
        }

        $id = $this->sanitizeInt($data['idMaquinaria']);

        if ($this->modelo->mdlExisteMaquinaria($id)) {
            responder(409, "Ya existe una maquinaria con ese idMaquinaria");
            return;
        }

        $datos = [
            'idMaquinaria' => $id,
            'Descripcion'  => $this->sanitizeString($data['Descripcion']),
            'Maquinaria'   => $this->sanitizeString($data['Maquinaria']),
        ];

        try {
            $nuevo = $this->modelo->mdlCrearMaquinaria($datos);
            responder(201, "Maquinaria creada correctamente", [
                "maquinaria" => $nuevo
            ]);
        } catch (Exception $e) {
            responder(500, "Error al crear la maquinaria: " . $e->getMessage());
        }
    }

    /* ============================================================
       GET - OBTENER UNA O TODAS
    ============================================================ */
    private function handleGetRequest() {

        // Permite GET?idMaquinaria=5 o listar todas si no viene el parámetro
        $id = $_GET['idMaquinaria'] ?? null;

        if ($id !== null) {
            $id = $this->sanitizeInt($id);
            $registro = $this->modelo->mdlObtenerMaquinariaPorId($id);

            if ($registro) {
                responder(200, "Maquinaria encontrada", [
                    "maquinaria" => $registro
                ]);
            } else {
                responder(404, "Maquinaria no encontrada");
            }

        } else {
            $registros = $this->modelo->mdlObtenerTodasMaquinaria();
            responder(200, "Registros encontrados", [
                "maquinarias" => $registros
            ]);
        }
    }

    /* ============================================================
       PUT - ACTUALIZAR
    ============================================================ */
    private function handlePutRequest() {

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['idMaquinaria'])) {
            responder(400, "idMaquinaria no proporcionado");
            return;
        }

        $id = $this->sanitizeInt($data['idMaquinaria']);

        if (!$this->modelo->mdlExisteMaquinaria($id)) {
            responder(404, "Maquinaria no encontrada");
            return;
        }

        $datos = array_filter([
            'Descripcion' => isset($data['Descripcion']) ? $this->sanitizeString($data['Descripcion']) : null,
            'Maquinaria'  => isset($data['Maquinaria']) ? $this->sanitizeString($data['Maquinaria']) : null,
        ], function($v) {
            return $v !== null && $v !== "";
        });

        try {
            $actualizado = $this->modelo->mdlActualizarMaquinaria($id, $datos);
            responder(200, "Registro actualizado correctamente", [
                "maquinaria" => $actualizado
            ]);
        } catch (Exception $e) {
            responder(500, "Error al actualizar maquinaria: " . $e->getMessage());
        }
    }

    /* ============================================================
       DELETE - ELIMINAR
    ============================================================ */
    private function handleDeleteRequest() {

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['idMaquinaria'])) {
            responder(400, "idMaquinaria no proporcionado");
            return;
        }

        $id = $this->sanitizeInt($data['idMaquinaria']);

        try {
            $resp = $this->modelo->mdlEliminarMaquinaria($id);
            if ($resp) {
                responder(200, "Maquinaria eliminada correctamente");
            } else {
                responder(404, "Maquinaria no encontrada");
            }
        } catch (Exception $e) {
            // Esto captura si tiene registros relacionados en horas_maquina (FK)
            responder(409, "No se puede eliminar: la maquinaria tiene registros de horas asociados");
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
}

$controller = new MaquinariaController();
$controller->handleRequest();