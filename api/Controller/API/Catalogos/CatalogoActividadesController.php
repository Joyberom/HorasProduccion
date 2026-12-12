<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelCatalogoActividades.php';

header('Content-Type: application/json; charset=utf-8');

class CatalogoActividadesController extends BaseController
{
    private ModelCatalogoActividades $modelo;

    public function __construct()
    {
        parent::__construct(['Desarrollo', 'Administrador', 'Gerencia', 'Proyectos', 'Supervisor', 'TalentoHumano', 'Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);
        $this->modelo = new ModelCatalogoActividades();
    }

    public function handleRequest(): void
    {
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                $this->handleGet();
                break;
            case 'POST':
                $this->validarPermisoEdicion();
                $this->handlePost();
                break;
            case 'PUT':
                $this->validarPermisoEdicion();
                $this->handlePut();
                break;
            case 'DELETE':
                $this->validarPermisoEdicion();
                $this->handleDelete();
                break;
            default:
                responder(405, 'Método no permitido.');
        }
    }

    private function handleGet(): void
    {
        $idActividad = $this->optionalPositiveInt($_GET['IdActividad'] ?? null, 'IdActividad');
        if ($idActividad === null) {
            responder(200, 'Catálogo de actividades consultado correctamente.', [
                'catalogo_actividades' => $this->modelo->mdlListar()
            ]);
        }

        $actividad = $this->modelo->mdlObtener($idActividad);
        if ($actividad === null) {
            responder(404, 'IdActividad no encontrado.');
        }
        responder(200, 'Actividad consultada correctamente.', ['actividad' => $actividad]);
    }

    private function handlePost(): void
    {
        $data = $this->jsonBody();
        if (array_key_exists('IdActividad', $data)) {
            responder(400, 'IdActividad es autoincremental; no se debe enviar al crear una actividad.');
        }
        $datos = $this->validarDatos($data);

        try {
            responder(201, 'Actividad creada correctamente.', [
                'actividad' => $this->modelo->mdlCrear($datos)
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                responder(409, 'Ya existe una actividad con ese nombre.');
            }
            responder(500, 'Error al crear la actividad: ' . $e->getMessage());
        } catch (Throwable $e) {
            responder(500, 'Error al crear la actividad: ' . $e->getMessage());
        }
    }

    private function handlePut(): void
    {
        $data = $this->jsonBody();
        $idActividad = $this->optionalPositiveInt($data['IdActividad'] ?? null, 'IdActividad');
        if ($idActividad === null) {
            responder(400, 'IdActividad es obligatorio.');
        }

        $existente = $this->modelo->mdlObtener($idActividad);
        if ($existente === null) {
            responder(404, 'IdActividad no encontrado.');
        }

        $datos = $this->validarDatos(array_merge($existente, $data));
        try {
            responder(200, 'Actividad actualizada correctamente.', [
                'actividad' => $this->modelo->mdlActualizar($idActividad, $datos)
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                responder(409, 'Ya existe una actividad con ese nombre.');
            }
            responder(500, 'Error al actualizar la actividad: ' . $e->getMessage());
        } catch (Throwable $e) {
            responder(500, 'Error al actualizar la actividad: ' . $e->getMessage());
        }
    }

    private function handleDelete(): void
    {
        $data = $this->jsonBody();
        $idActividad = $this->optionalPositiveInt($data['IdActividad'] ?? null, 'IdActividad');
        if ($idActividad === null) {
            responder(400, 'IdActividad es obligatorio.');
        }

        if ($this->modelo->mdlObtener($idActividad) === null) {
            responder(404, 'IdActividad no encontrado.');
        }

        try {
            $this->modelo->mdlEliminar($idActividad);
            responder(200, 'Actividad eliminada del catálogo correctamente.');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                responder(409, 'No se puede eliminar la actividad porque está relacionada con otros registros.');
            }
            responder(500, 'Error al eliminar la actividad: ' . $e->getMessage());
        } catch (Throwable $e) {
            responder(500, 'Error al eliminar la actividad: ' . $e->getMessage());
        }
    }

    private function validarDatos(array $data): array
    {
        $actividad = $data['Actividad'] ?? null;
        if (!is_string($actividad) || trim($actividad) === '' || mb_strlen(trim($actividad), 'UTF-8') > 150) {
            responder(400, 'Actividad es obligatoria y no puede superar 150 caracteres.');
        }

        $descripcion = $data['Descripcion'] ?? null;
        if (!is_string($descripcion) || trim($descripcion) === '') {
            responder(400, 'Descripcion es obligatoria.');
        }

        $activo = array_key_exists('Activo', $data) ? $data['Activo'] : 'si';
        if ($activo !== null && (!is_string($activo) || mb_strlen(trim($activo), 'UTF-8') > 50)) {
            responder(400, 'Activo debe ser texto de máximo 50 caracteres o null.');
        }

        return [
            'Actividad' => trim($actividad),
            'Descripcion' => trim($descripcion),
            'Activo' => $activo === null ? null : trim($activo)
        ];
    }

    private function optionalPositiveInt($value, string $campo): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (!is_string($value) && !is_int($value)) {
            responder(400, "$campo debe ser un entero positivo.");
        }
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            responder(400, "$campo debe ser un entero positivo.");
        }
        return $id;
    }

    private function jsonBody(): array
    {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            responder(400, 'El cuerpo de la solicitud debe contener un JSON válido.');
        }
        return $data;
    }

    private function validarPermisoEdicion(): void
    {
        if (!in_array($this->usuario['rol'], ['Desarrollo', 'Administrador','Supervisor','Proyectos', 'Gerencia', 'TalentoHumano'], true)) {
            responder(403, 'No tiene permisos para modificar el catálogo de actividades.');
        }
    }
}

$controller = new CatalogoActividadesController();
$controller->handleRequest();
