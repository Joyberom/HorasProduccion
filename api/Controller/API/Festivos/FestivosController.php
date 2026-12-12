<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelFestivos.php';

header('Content-Type: application/json; charset=utf-8');

class FestivosController extends BaseController
{
    private ModelFestivos $modelo;

    public function __construct()
    {
        parent::__construct(['Desarrollo', 'Administrador', 'Gerencia', 'Proyectos', 'Supervisor', 'TalentoHumano', 'Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);
        $this->modelo = new ModelFestivos();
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
        $fecha = $this->fechaOpcional($_GET['Fecha'] ?? null, 'Fecha');
        $fechaInicio = $this->fechaOpcional($_GET['fecha_inicio'] ?? null, 'fecha_inicio');
        $fechaFin = $this->fechaOpcional($_GET['fecha_fin'] ?? null, 'fecha_fin');

        if (($fechaInicio === null) !== ($fechaFin === null)) {
            responder(400, 'fecha_inicio y fecha_fin deben enviarse juntas.');
        }
        if ($fecha !== null && $fechaInicio !== null) {
            responder(400, 'Use Fecha o el rango de fechas, pero no ambos.');
        }
        if ($fechaInicio !== null && $fechaInicio > $fechaFin) {
            responder(400, 'fecha_inicio no puede ser mayor que fecha_fin.');
        }

        $festivos = $this->modelo->mdlListar($fecha, $fechaInicio, $fechaFin);
        if ($fecha !== null) {
            if (empty($festivos)) {
                responder(404, 'No hay un festivo registrado para esa fecha.');
            }
            responder(200, 'Festivo consultado correctamente.', ['festivo' => $festivos[0]]);
        }
        responder(200, 'Festivos consultados correctamente.', ['festivos' => $festivos]);
    }

    private function handlePost(): void
    {
        $datos = $this->validarDatos($this->jsonBody());
        try {
            responder(201, 'Festivo creado correctamente.', [
                'festivo' => $this->modelo->mdlCrear($datos)
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                responder(409, 'Ya existe un festivo registrado para esa fecha.');
            }
            responder(500, 'Error al crear el festivo: ' . $e->getMessage());
        } catch (Throwable $e) {
            responder(500, 'Error al crear el festivo: ' . $e->getMessage());
        }
    }

    private function handlePut(): void
    {
        $data = $this->jsonBody();
        $idFestivo = $this->optionalPositiveInt($data['idFestivo'] ?? null, 'idFestivo');
        if ($idFestivo === null) {
            responder(400, 'idFestivo es obligatorio para actualizar.');
        }
        $existente = $this->modelo->mdlObtener($idFestivo);
        if ($existente === null) {
            responder(404, 'Festivo no encontrado.');
        }

        $datos = $this->validarDatos(array_merge($existente, $data));
        try {
            responder(200, 'Festivo actualizado correctamente.', [
                'festivo' => $this->modelo->mdlActualizar($idFestivo, $datos)
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                responder(409, 'Ya existe otro festivo registrado para esa fecha.');
            }
            responder(500, 'Error al actualizar el festivo: ' . $e->getMessage());
        } catch (Throwable $e) {
            responder(500, 'Error al actualizar el festivo: ' . $e->getMessage());
        }
    }

    private function handleDelete(): void
    {
        $data = $this->jsonBody();
        $idFestivo = $this->optionalPositiveInt($data['idFestivo'] ?? null, 'idFestivo');
        if ($idFestivo === null) {
            responder(400, 'idFestivo es obligatorio para eliminar.');
        }

        try {
            if (!$this->modelo->mdlEliminar($idFestivo)) {
                responder(404, 'Festivo no encontrado.');
            }
            responder(200, 'Festivo eliminado correctamente.');
        } catch (Throwable $e) {
            responder(500, 'Error al eliminar el festivo: ' . $e->getMessage());
        }
    }

    private function validarDatos(array $data): array
    {
        $fecha = $this->fechaOpcional($data['Fecha'] ?? null, 'Fecha');
        if ($fecha === null) {
            responder(400, 'Fecha es obligatoria.');
        }

        $nombre = $data['Nombre'] ?? null;
        if (!is_string($nombre) || trim($nombre) === '' || mb_strlen(trim($nombre), 'UTF-8') > 100) {
            responder(400, 'Nombre es obligatorio y no puede superar 100 caracteres.');
        }

        $descripcion = $data['Descripcion'] ?? null;
        if ($descripcion !== null && !is_string($descripcion)) {
            responder(400, 'Descripcion debe ser texto o null.');
        }

        return [
            'Fecha' => $fecha,
            'Nombre' => trim($nombre),
            'Descripcion' => $descripcion === null ? null : trim($descripcion)
        ];
    }

    private function fechaOpcional($value, string $campo): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
            responder(400, "$campo debe tener formato YYYY-MM-DD y ser una fecha válida.");
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errores = DateTimeImmutable::getLastErrors();
        if ($date === false
            || $date->format('Y-m-d') !== $value
            || ($errores !== false && ($errores['warning_count'] > 0 || $errores['error_count'] > 0))
        ) {
            responder(400, "$campo debe tener formato YYYY-MM-DD y ser una fecha válida.");
        }
        return $value;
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
        if (!in_array($this->usuario['rol'], ['Desarrollo', 'Administrador','Supervisor','Proyectos', 'Gerencia', 'TalentoHumano', 'SSTA'], true)) {
            responder(403, 'No tiene permisos para modificar los festivos.');
        }
    }
}

$controller = new FestivosController();
$controller->handleRequest();
