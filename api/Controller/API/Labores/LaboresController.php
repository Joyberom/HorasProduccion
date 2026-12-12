<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelLabores.php';

header("Content-Type: application/json");

class LaboresController extends BaseController {

    private $modelo;

    public function __construct() {
        parent::__construct(['Desarrollo', 'Administrador','Gerencia','Proyectos','Supervisor','TalentoHumano','Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);;

        $this->modelo = new ModelLabores();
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
       POST - CREAR LABOR
    ============================================================ */
    private function handlePostRequest() {

        $data = json_decode(file_get_contents("php://input"), true);
        $required = ['CodigoLabor', 'Descripcion', 'Codigoylabor'];
        foreach ($required as $campo) {
            if (!isset($data[$campo]) || $data[$campo] === '') {
                responder(400, "El campo $campo es obligatorio.");
                return;
            }
        }
        $codigoLabor = $this->sanitizeInt($data['CodigoLabor']);
        if ($codigoLabor <= 0) {
            responder(400, "CodigoLabor debe ser un número entero mayor que cero.");
            return;
        }
        if ($this->modelo->mdlExisteLabor($codigoLabor)) {
            responder(409, "Ya existe una labor con ese CodigoLabor");
            return;
        }
        $datos = [
            'CodigoLabor'  => $codigoLabor,
            'Descripcion'  => $this->sanitizeString($data['Descripcion']),
            'Codigoylabor' => $this->sanitizeString($data['Codigoylabor']),
        ];
        try {
            $nuevo = $this->modelo->mdlCrearLabor($datos);
            responder(201, "Labor creada correctamente", [
                "labor" => $nuevo
            ]);

        } catch (Exception $e) {
            responder(500, "Error al crear la labor: " . $e->getMessage());
        }
    }

    /* ============================================================
       GET - OBTENER UNA O TODAS
    ============================================================ */
    private function handleGetRequest() {

        // Permite GET?CodigoLabor=10 o listar todas si no viene el parámetro
        $codigoLabor = $_GET['CodigoLabor'] ?? null;

        if ($codigoLabor !== null) {
            $codigoLabor = $this->sanitizeInt($codigoLabor);

            if ($codigoLabor <= 0) {
                responder(400, "CodigoLabor inválido");
                return;
            }
            $registro = $this->modelo->mdlObtenerLaborPorCodigo($codigoLabor);
            if ($registro) {
                responder(200, "Labor encontrada", [
                    "labor" => $registro
                ]);
            } else {
                responder(404, "Labor no encontrada");
            }
        } else {
            $registros = $this->modelo->mdlObtenerTodasLabores();
            responder(200, "Registros encontrados", [
                "labores" => $registros
            ]);
        }
    }

    /* ============================================================
       PUT - ACTUALIZAR
    ============================================================ */
    private function handlePutRequest() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['CodigoLabor'])) {
            responder(400, "CodigoLabor no proporcionado");
            return;
        }
        $codigoLabor = $this->sanitizeInt($data['CodigoLabor']);

        if ($codigoLabor <= 0) {
            responder(400, "CodigoLabor inválido");
            return;
        }
        if (!$this->modelo->mdlExisteLabor($codigoLabor)) {
            responder(404, "Labor no encontrada");
            return;
        }
        $datos = array_filter([
            'Descripcion' => isset($data['Descripcion'])
                ? $this->sanitizeString($data['Descripcion'])
                : null,
            'Codigoylabor' => isset($data['Codigoylabor'])
                ? $this->sanitizeString($data['Codigoylabor'])
                : null,

        ], function($v) {
            return $v !== null && $v !== "";
        });
        try {
            $actualizado = $this->modelo->mdlActualizarLabor(
                $codigoLabor,
                $datos
            );
            responder(200, "Registro actualizado correctamente", [
                "labor" => $actualizado
            ]);

        } catch (Exception $e) {
            responder(500, "Error al actualizar labor: " . $e->getMessage());
        }
    }

    /* ============================================================
       DELETE - ELIMINAR
    ============================================================ */
    private function handleDeleteRequest() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data['CodigoLabor'])) {
            responder(400, "CodigoLabor no proporcionado");
            return;
        }
        $codigoLabor = $this->sanitizeInt($data['CodigoLabor']);
        if ($codigoLabor <= 0) {
            responder(400, "CodigoLabor inválido");
            return;
        }
        try {
            $resp = $this->modelo->mdlEliminarLabor($codigoLabor);
            if ($resp) {
                responder(200, "Labor eliminada correctamente");
            } else {
                responder(404, "Labor no encontrada");
            }
        } catch (Exception $e) {
            // Esto captura si tiene registros relacionados en otras tablas
            responder(
                409,
                "No se puede eliminar: la labor tiene registros relacionados"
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
}

$controller = new LaboresController();
$controller->handleRequest();