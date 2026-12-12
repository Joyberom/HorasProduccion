<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelActividadesInspector.php';

header('Content-Type: application/json; charset=utf-8');

class ActividadesInspectorController extends BaseController
{
    private ModelActividadesInspector $modelo;

    public function __construct()
    {
        parent::__construct([
            'Desarrollo', 'Administrador', 'Gerencia', 'Proyectos',
            'Supervisor', 'TalentoHumano', 'Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"
        ]);
        $this->modelo = new ModelActividadesInspector();
    }

    public function handleRequest(): void
    {
        try {
            switch ($_SERVER['REQUEST_METHOD']) {
                case 'GET':
                    $this->handleGet();
                    return;
                case 'POST':
                    $this->validarPermisoEdicion();
                    $this->handlePost();
                    return;
                case 'PUT':
                    $this->validarPermisoEdicion();
                    $this->handlePut();
                    return;
                case 'DELETE':
                    $this->validarPermisoEdicion();
                    $this->handleDelete();
                    return;
                default:
                    responder(405, 'Método no permitido.');
            }
        } catch (PDOException $e) {
            error_log('Error de base de datos en actividades_inspector: ' . $e->getMessage());
            responder(500, 'Error interno al consultar o modificar las actividades de inspector.');
        }
    }

    private function handleGet(): void
    {
        $actividad = $this->optionalPositiveInt($_GET['Actividad'] ?? null, 'Actividad');
        if ($actividad === null) {
            responder(200, 'Actividades de inspector consultadas correctamente.', [
                'actividades_inspector' => $this->modelo->mdlListar()
            ]);
        }

        $registro = $this->modelo->mdlObtener($actividad);
        if ($registro === null) {
            responder(404, 'Actividad de inspector no encontrada.');
        }
        responder(200, 'Actividad de inspector consultada correctamente.', [
            'actividad_inspector' => $registro
        ]);
    }

    private function handlePost(): void
    {
        $datos = $this->jsonBody();
        if (array_key_exists('Actividad', $datos)) {
            responder(400, 'Actividad es autoincremental y no se debe enviar al crear.');
        }

        $descripcion = $this->validarDescripcion($datos['Descripcion'] ?? null);
        if (array_key_exists('Descripcion', $datos) && $descripcion === false) {
            responder(400, 'Descripcion debe ser texto o null.');
        }
        $area = array_key_exists('area', $datos)
            ? $this->validarArea($datos['area'])
            : 'Produccion';
        if ($area === false) {
            responder(400, 'area debe ser texto de máximo 50 caracteres y no puede estar vacía.');
        }

        try {
            responder(201, 'Actividad de inspector creada correctamente.', [
                'actividad_inspector' => $this->modelo->mdlCrear([
                    'Descripcion' => $descripcion,
                    'area' => $area
                ])
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                responder(409, 'No se pudo crear la actividad por una restricción de integridad.');
            }
            throw $e;
        }
    }

    private function handlePut(): void
    {
        $datos = $this->jsonBody();
        $actividad = $this->positiveInt($datos['Actividad'] ?? null, 'Actividad');
        $existente = $this->modelo->mdlObtener($actividad);
        if ($existente === null) {
            responder(404, 'Actividad de inspector no encontrada.');
        }

        $actualizar = [];
        if (array_key_exists('Descripcion', $datos)) {
            $descripcion = $this->validarDescripcion($datos['Descripcion']);
            if ($descripcion === false) {
                responder(400, 'Descripcion debe ser texto o null.');
            }
            $actualizar['Descripcion'] = $descripcion;
        }
        if (array_key_exists('area', $datos)) {
            $area = $this->validarArea($datos['area']);
            if ($area === false) {
                responder(400, 'area debe ser texto de máximo 50 caracteres y no puede estar vacía.');
            }
            $actualizar['area'] = $area;
        }
        if (!$actualizar) {
            responder(400, 'Indique Descripcion o area para actualizar.');
        }

        responder(200, 'Actividad de inspector actualizada correctamente.', [
            'actividad_inspector' => $this->modelo->mdlActualizar($actividad, $actualizar)
        ]);
    }

    private function handleDelete(): void
    {
        $datos = $this->jsonBody();
        $actividad = $this->positiveInt($datos['Actividad'] ?? null, 'Actividad');
        if ($this->modelo->mdlObtener($actividad) === null) {
            responder(404, 'Actividad de inspector no encontrada.');
        }

        try {
            $this->modelo->mdlEliminar($actividad);
            responder(200, 'Actividad de inspector eliminada correctamente.');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                responder(409, 'No se puede eliminar la actividad porque está asociada a registros de horas.');
            }
            throw $e;
        }
    }

    private function validarPermisoEdicion(): void
    {
        if (!in_array($this->usuario['rol'], [
            'Desarrollo', 'Administrador', 'Supervisor', 'Proyectos',
            'Gerencia', 'TalentoHumano',"Jefe de Producción","Calidad"
        ], true)) {
            responder(403, 'No tiene permisos para modificar las actividades de inspector.');
        }
    }

    private function optionalPositiveInt($valor, string $campo): ?int
    {
        if ($valor === null || $valor === '') {
            return null;
        }
        return $this->positiveInt($valor, $campo);
    }

    private function positiveInt($valor, string $campo): int
    {
        if (!is_string($valor) && !is_int($valor)) {
            responder(400, "$campo debe ser un entero positivo.");
        }
        $entero = filter_var($valor, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 2147483647]
        ]);
        if ($entero === false) {
            responder(400, "$campo debe ser un entero positivo dentro del rango INT.");
        }
        return $entero;
    }

    private function validarDescripcion($valor)
    {
        if ($valor === null) {
            return null;
        }
        return is_string($valor) ? trim($valor) : false;
    }

    private function validarArea($valor)
    {
        if (!is_string($valor)) {
            return false;
        }
        $area = trim($valor);
        return $area !== '' && mb_strlen($area, 'UTF-8') <= 50 ? $area : false;
    }

    private function jsonBody(): array
    {
        $datos = json_decode(file_get_contents('php://input'), true);
        if (!is_array($datos)) {
            responder(400, 'El cuerpo de la solicitud debe contener un JSON válido.');
        }
        return $datos;
    }
}

(new ActividadesInspectorController())->handleRequest();
