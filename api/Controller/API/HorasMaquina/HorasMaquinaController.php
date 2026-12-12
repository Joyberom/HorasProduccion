<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelHorasMaquina.php';

header("Content-Type: application/json");

class HorasMaquinaController extends BaseController {

    private $modelo;

    public function __construct() {
         parent::__construct(['Desarrollo', 'Administrador','Gerencia','Proyectos','Supervisor','TalentoHumano','Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);
        $this->modelo = new ModelHorasMaquina();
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
       POST - CREAR REGISTRO
    ============================================================ */
    private function handlePostRequest() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!is_array($data)) {
            responder(400, "El cuerpo de la solicitud debe contener un JSON válido.");
            return;
        }

        $required = [
            'Fecha',
            'idSupervisor',
            'idMaquinaria',
            'idProyecto',
            'Horas'
        ];
        foreach ($required as $campo) {
            if (!isset($data[$campo]) || $data[$campo] === '') {
                responder(400, "El campo $campo es obligatorio.");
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

        $datos = [
            'Fecha'        => $this->sanitizeDate($data['Fecha']),
            'idSupervisor' => $idSupervisor,
            'idMaquinaria' => $this->sanitizeInt($data['idMaquinaria']),
            'idProyecto'   => $this->sanitizeString($data['idProyecto']),
            'Horas'        => (float) $data['Horas'],
            'Notas'        => isset($data['Notas'])
                ? $this->sanitizeText($data['Notas'])
                : null
        ];
        try {
            $nuevo = $this->modelo->mdlCrearHorasMaquina($datos);
            responder(201, "Registro de horas máquina creado correctamente", [
                "horas_maquina" => $nuevo
            ]);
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
    private function handleGetRequest() {
        $id = $_GET['idHorasMaquina'] ?? null;
        if ($id !== null) {
            $id = $this->sanitizeInt($id);
            $registro = $this->modelo->mdlObtenerHorasMaquinaPorId($id);
            if ($registro) {
                responder(200, "Registro encontrado", [
                    "horas_maquina" => $registro
                ]);
            } else {
                responder(404, "Registro no encontrado");
            }
        } else {
            $registros = $this->modelo->mdlObtenerTodasHorasMaquina();
            responder(200, "Registros encontrados", [
                "horas_maquina" => $registros
            ]);
        }
    }

    /* ============================================================
       PUT - ACTUALIZAR
    ============================================================ */
    private function handlePutRequest() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!is_array($data)) {
            responder(400, "El cuerpo de la solicitud debe contener un JSON válido.");
            return;
        }

        if (!isset($data['idHorasMaquina'])) {
            responder(400, "idHorasMaquina no proporcionado");
            return;
        }
        $id = $this->sanitizeInt($data['idHorasMaquina']);
        if (!$this->modelo->mdlExisteHorasMaquina($id)) {
            responder(404, "Registro no encontrado");
            return;
        }
        $datos = [];
        if (array_key_exists('Fecha', $data)) {
            $datos['Fecha'] = $this->sanitizeDate($data['Fecha']);
        }
        if (array_key_exists('idSupervisor', $data)) {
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
        if (array_key_exists('idMaquinaria', $data)) {
            $datos['idMaquinaria'] = $this->sanitizeInt($data['idMaquinaria']);
        }
        if (array_key_exists('idProyecto', $data)) {
            $datos['idProyecto'] = $this->sanitizeString($data['idProyecto']);
        }
        if (array_key_exists('Horas', $data)) {
            $datos['Horas'] = (float) $data['Horas'];
        }
        if (array_key_exists('Notas', $data)) {
            $datos['Notas'] = $data['Notas'] !== null
                ? $this->sanitizeText($data['Notas'])
                : null;
        }
        if (empty($datos)) {
            responder(400, "No se proporcionaron datos para actualizar.");
            return;
        }
        try {
            $actualizado = $this->modelo->mdlActualizarHorasMaquina(
                $id,
                $datos
            );
            responder(200, "Registro actualizado correctamente", [
                "horas_maquina" => $actualizado
            ]);
        } catch (Exception $e) {
            responder(
                500,
                "Error al actualizar el registro: " . $e->getMessage()
            );
        }
    }

    /* ============================================================
       DELETE - ELIMINAR
    ============================================================ */
    private function handleDeleteRequest() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data['idHorasMaquina'])) {
            responder(400, "idHorasMaquina no proporcionado");
            return;
        }
        $id = $this->sanitizeInt($data['idHorasMaquina']);
        try {
            $resp = $this->modelo->mdlEliminarHorasMaquina($id);
            if ($resp) {
                responder(200, "Registro eliminado correctamente");
            } else {
                responder(404, "Registro no encontrado");
            }
        } catch (Exception $e) {
            responder(
                500,
                "Error al eliminar el registro: " . $e->getMessage()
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

    private function sanitizeText($value) {
        return $value !== null
            ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
            : null;
    }

    private function sanitizeDate($value) {
        if (!$value) {
            return null;
        }
        $date = date('Y-m-d H:i:s', strtotime($value));
        return $date ?: null;
    }
}

$controller = new HorasMaquinaController();
$controller->handleRequest();