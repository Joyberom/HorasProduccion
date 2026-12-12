<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelCatalogoNovedades.php';

header('Content-Type: application/json; charset=utf-8');

class CatalogoNovedadesController extends BaseController
{
    private ModelCatalogoNovedades $modelo;

    public function __construct()
    {
        parent::__construct(['Desarrollo', 'Administrador', 'Gerencia', 'Proyectos', 'Supervisor', 'TalentoHumano', 'Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);
        $this->modelo = new ModelCatalogoNovedades();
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
        $idNovedad = $this->optionalPositiveInt($_GET['IdNovedad'] ?? null, 'IdNovedad');
        if ($idNovedad === null) {
            responder(200, 'Catálogo de novedades consultado correctamente.', [
                'catalogo_novedades' => $this->modelo->mdlListar()
            ]);
        }

        $novedad = $this->modelo->mdlObtener($idNovedad);
        if ($novedad === null) {
            responder(404, 'IdNovedad no encontrado.');
        }
        responder(200, 'Novedad consultada correctamente.', ['novedad' => $novedad]);
    }

    private function handlePost(): void
    {
        $data = $this->jsonBody();
        if (array_key_exists('IdNovedad', $data)) {
            responder(400, 'IdNovedad es autoincremental; no se debe enviar al crear un tipo de novedad.');
        }
        $datos = $this->validarDatos($data);
        try {
            responder(201, 'Novedad creada correctamente.', [
                'novedad' => $this->modelo->mdlCrear($datos)
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                responder(409, 'Ya existe una novedad con ese Tipo.');
            }
            responder(500, 'Error al crear la novedad: ' . $e->getMessage());
        } catch (Throwable $e) {
            responder(500, 'Error al crear la novedad: ' . $e->getMessage());
        }
    }

    private function handlePut(): void
    {
        $data = $this->jsonBody();
        $idNovedad = $this->optionalPositiveInt($data['IdNovedad'] ?? null, 'IdNovedad');
        if ($idNovedad === null) {
            responder(400, 'IdNovedad es obligatorio.');
        }
        $existente = $this->modelo->mdlObtener($idNovedad);
        if ($existente === null) {
            responder(404, 'IdNovedad no encontrado.');
        }

        $datos = $this->validarDatos(array_merge(
            $existente,
            $data
        ));

        try {
            responder(200, 'Novedad actualizada correctamente.', [
                'novedad' => $this->modelo->mdlActualizar($idNovedad, $datos)
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                responder(409, 'No se pudo guardar el cambio por una restricción del catálogo.');
            }
            responder(500, 'Error al actualizar la novedad: ' . $e->getMessage());
        } catch (Throwable $e) {
            responder(500, 'Error al actualizar la novedad: ' . $e->getMessage());
        }
    }

    private function handleDelete(): void
    {
        $data = $this->jsonBody();
        $idNovedad = $this->optionalPositiveInt($data['IdNovedad'] ?? null, 'IdNovedad');
        if ($idNovedad === null) {
            responder(400, 'IdNovedad es obligatorio.');
        }
        if ($this->modelo->mdlObtener($idNovedad) === null) {
            responder(404, 'IdNovedad no encontrado.');
        }
        if ($this->modelo->mdlTieneRegistros($idNovedad)) {
            responder(409, 'No se puede eliminar el tipo porque ya está usado en registros de novedades.');
        }

        try {
            $this->modelo->mdlEliminar($idNovedad);
            responder(200, 'Novedad eliminada del catálogo correctamente.');
        } catch (Throwable $e) {
            responder(500, 'Error al eliminar la novedad: ' . $e->getMessage());
        }
    }

    private function validarDatos(array $data): array
    {
        $tipo = $data['Tipo'] ?? null;
        if (!is_string($tipo) || trim($tipo) === '' || mb_strlen(trim($tipo), 'UTF-8') > 100) {
            responder(400, 'Tipo es obligatorio y no puede superar 100 caracteres.');
        }

        $descripcion = $data['Descripcion'] ?? null;
        if (!is_string($descripcion) || trim($descripcion) === '') {
            responder(400, 'Descripcion es obligatoria.');
        }

        $rango = array_key_exists('rango', $data) ? $data['rango'] : 'NO';
        if ($rango !== null && (!is_string($rango) || mb_strlen(trim($rango), 'UTF-8') > 50)) {
            responder(400, 'rango debe ser texto de máximo 50 caracteres o null.');
        }
        $rango = $rango === null ? null : trim($rango);

        $masivo = array_key_exists('Masivo', $data) ? $data['Masivo'] : 'NO';
        if ($masivo !== null && (!is_string($masivo) || mb_strlen(trim($masivo), 'UTF-8') > 50)) {
            responder(400, 'Masivo debe ser texto de máximo 50 caracteres o null.');
        }
        $masivo = $masivo === null ? null : trim($masivo);

        $categoria = $data['categoria'] ?? null;
        if ($categoria !== null && (!is_string($categoria) || mb_strlen(trim($categoria), 'UTF-8') > 50)) {
            responder(400, 'categoria debe ser texto de máximo 50 caracteres o null.');
        }
        $categoria = $categoria === null ? null : trim($categoria);

        return [
            'categoria' => $categoria,
            'Tipo' => trim($tipo),
            'Descripcion' => trim($descripcion),
            'rango' => $rango,
            'Masivo' => $masivo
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
            responder(403, 'No tiene permisos para modificar el catálogo de novedades.');
        }
    }
}

$controller = new CatalogoNovedadesController();
$controller->handleRequest();
