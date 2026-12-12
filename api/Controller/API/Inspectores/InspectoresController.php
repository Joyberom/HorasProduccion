<?php

require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Models/API/ModelInspector.php';

header('Content-Type: application/json; charset=UTF-8');

class InspectoresController extends BaseController
{
    private ModelInspector $modelo;

    public function __construct()
    {
        parent::__construct([
            'Desarrollo', 'Administrador', 'Gerencia', 'Proyectos',
            'Supervisor', 'TalentoHumano', 'Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"
        ]);
        $this->modelo = new ModelInspector();
    }

    public function handleRequest(): void
    {
        try {
            switch ($_SERVER['REQUEST_METHOD']) {
                case 'GET':
                    $this->obtener();
                    return;
                case 'POST':
                    $this->crear();
                    return;
                case 'PUT':
                    $this->actualizar();
                    return;
                case 'DELETE':
                    $this->eliminar();
                    return;
                default:
                    responder(405, 'Método no permitido.');
            }
        } catch (PDOException $e) {
            error_log('Error de base de datos en inspectores: ' . $e->getMessage());
            responder(500, 'Error interno al consultar o modificar inspectores.');
        }
    }

    private function obtener(): void
    {
        if (!isset($_GET['Cedula'])) {
            responder(200, 'Inspectores consultados correctamente.', [
                'inspectores' => $this->modelo->mdlObtenerTodos()
            ]);
        }

        $cedula = $this->validarCedula($_GET['Cedula']);
        if ($cedula === null) {
            responder(400, 'Cedula debe ser un entero positivo.');
        }

        $inspector = $this->modelo->mdlObtenerPorCedula($cedula);
        if (!$inspector) {
            responder(404, 'Inspector no encontrado.');
        }
        responder(200, 'Inspector consultado correctamente.', [
            'inspector' => $inspector
        ]);
    }

    private function crear(): void
    {
        $datos = $this->leerJson();
        $cedula = $this->validarCedula($datos['Cedula'] ?? null);
        $nombre = $this->texto($datos['Nombre'] ?? null, 100);
        if ($cedula === null || $nombre === null) {
            responder(400, 'Cedula numérica y Nombre (máximo 100 caracteres) son obligatorios.');
        }

        $estado = array_key_exists('Estado', $datos)
            ? $this->texto($datos['Estado'], 50)
            : 'Activo';
        if ($estado === null) {
            responder(400, 'Estado debe contener entre 1 y 50 caracteres.');
        }

        $notas = $this->validarNotas($datos['Notas'] ?? null);
        if (array_key_exists('Notas', $datos) && $notas === false) {
            responder(400, 'Notas debe ser texto o null.');
        }

        try {
            responder(201, 'Inspector creado correctamente.', [
                'inspector' => $this->modelo->mdlCrear([
                    'Cedula' => $cedula,
                    'Nombre' => $nombre,
                    'Estado' => $estado,
                    'Notas' => $notas
                ])
            ]);
        } catch (PDOException $e) {
            $this->responderErrorBaseDatos($e, 'crear');
        }
    }

    private function actualizar(): void
    {
        $datos = $this->leerJson();
        $cedula = $this->validarCedula($datos['Cedula'] ?? null);
        if ($cedula === null) {
            responder(400, 'Cedula numérica obligatoria.');
        }
        if (!$this->modelo->mdlExiste($cedula)) {
            responder(404, 'Inspector no encontrado.');
        }

        $actualizar = [];
        if (array_key_exists('Nombre', $datos)) {
            $actualizar['Nombre'] = $this->texto($datos['Nombre'], 100);
            if ($actualizar['Nombre'] === null) {
                responder(400, 'Nombre debe contener entre 1 y 100 caracteres.');
            }
        }
        if (array_key_exists('Estado', $datos)) {
            $actualizar['Estado'] = $this->texto($datos['Estado'], 50);
            if ($actualizar['Estado'] === null) {
                responder(400, 'Estado debe contener entre 1 y 50 caracteres.');
            }
        }
        if (array_key_exists('Notas', $datos)) {
            $actualizar['Notas'] = $this->validarNotas($datos['Notas']);
            if ($actualizar['Notas'] === false) {
                responder(400, 'Notas debe ser texto o null.');
            }
        }
        if (!$actualizar) {
            responder(400, 'Indique Nombre, Estado o Notas para actualizar.');
        }

        responder(200, 'Inspector actualizado correctamente.', [
            'inspector' => $this->modelo->mdlActualizar($cedula, $actualizar)
        ]);
    }

    private function eliminar(): void
    {
        $datos = $this->leerJson();
        $cedula = $this->validarCedula($datos['Cedula'] ?? null);
        if ($cedula === null) {
            responder(400, 'Cedula numérica obligatoria.');
        }
        try {
            if (!$this->modelo->mdlEliminar($cedula)) {
                responder(404, 'Inspector no encontrado.');
            }
            responder(200, 'Inspector eliminado correctamente.');
        } catch (PDOException $e) {
            $this->responderErrorBaseDatos($e, 'eliminar');
        }
    }

    private function leerJson(): array
    {
        $datos = json_decode(file_get_contents('php://input'), true);
        if (!is_array($datos)) {
            responder(400, 'El cuerpo de la solicitud debe contener un JSON válido.');
        }
        return $datos;
    }

    private function validarCedula($valor): ?int
    {
        if (!is_int($valor) && !(is_string($valor) && ctype_digit($valor))) {
            return null;
        }
        $cedula = filter_var($valor, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 2147483647]
        ]);
        return $cedula === false ? null : $cedula;
    }

    private function texto($valor, int $maximo): ?string
    {
        if (!is_string($valor)) {
            return null;
        }
        $valor = trim($valor);
        return $valor !== '' && mb_strlen($valor, 'UTF-8') <= $maximo
            ? $valor
            : null;
    }

    private function validarNotas($valor)
    {
        if ($valor === null) {
            return null;
        }
        return is_string($valor) ? trim($valor) : false;
    }

    private function responderErrorBaseDatos(PDOException $e, string $accion): void
    {
        if ($e->getCode() === '23000') {
            responder(409, 'No se puede completar la operación: la cédula ya existe o el inspector tiene registros de horas relacionados.');
        }
        error_log('Error al ' . $accion . ' inspector: ' . $e->getMessage());
        responder(500, 'Error interno al ' . $accion . ' el inspector.');
    }
}

(new InspectoresController())->handleRequest();
