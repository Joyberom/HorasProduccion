<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelCargos.php';

header('Content-Type: application/json; charset=utf-8');

class CargosController extends BaseController
{
    private ModelCargos $modelo;

    public function __construct()
    {
        parent::__construct(['Desarrollo', 'Administrador','Gerencia','Proyectos','Supervisor','TalentoHumano','Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);
        $this->modelo = new ModelCargos();
    }

    public function handleRequest(): void
    {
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
                responder(405, 'Método no permitido');
        }
    }

    private function obtener(): void
    {
        $id = $_GET['IdCargo'] ?? null;
        if ($id === null) {
            responder(200, 'Registros encontrados', [
                'cargos' => $this->modelo->mdlObtenerTodosCargos(),
            ]);
        }

        $cargo = $this->modelo->mdlObtenerCargoPorId($this->entero($id));
        if ($cargo === null) {
            responder(404, 'Cargo no encontrado');
        }

        responder(200, 'Cargo encontrado', ['cargo' => $cargo]);
    }

    private function crear(): void
    {
        $data = $this->jsonBody();
        foreach (['NombreCargo'] as $campo) {
            if (!isset($data[$campo]) || trim((string) $data[$campo]) === '') {
                responder(400, "El campo $campo es obligatorio.");
            }
        }

        $nombre = $this->texto($data['NombreCargo']);
        if (strlen($nombre) > 200) {
            responder(400, 'NombreCargo no puede superar 200 caracteres');
        }
        if ($this->modelo->mdlExisteCargoPorNombre($nombre)) {
            responder(409, 'Ya existe un cargo con ese nombre');
        }

        try {
            $cargo = $this->modelo->mdlCrearCargo([
                'NombreCargo' => $nombre,
                'Descripcion' => $this->opcionalTexto($data, 'Descripcion'),
                'Estado' => $this->estado($data['Estado'] ?? 'Activo'),
            ]);
            responder(201, 'Cargo creado correctamente', ['cargo' => $cargo]);
        } catch (PDOException $e) {
            responder(500, 'Error al crear el cargo');
        }
    }

    private function actualizar(): void
    {
        $data = $this->jsonBody();
        if (!isset($data['IdCargo'])) {
            responder(400, 'IdCargo no proporcionado');
        }

        $id = $this->entero($data['IdCargo']);
        if (!$this->modelo->mdlExisteCargoPorId($id)) {
            responder(404, 'Cargo no encontrado');
        }

        $datos = [];
        if (array_key_exists('NombreCargo', $data)) {
            $nombre = $this->texto($data['NombreCargo']);
            if ($nombre === '' || strlen($nombre) > 200) {
                responder(400, 'NombreCargo debe tener entre 1 y 200 caracteres');
            }
            $datos['NombreCargo'] = $nombre;
        }
        if (array_key_exists('Descripcion', $data)) {
            $datos['Descripcion'] = $data['Descripcion'] === null
                ? null
                : $this->texto($data['Descripcion']);
        }
        if (array_key_exists('Estado', $data)) {
            $datos['Estado'] = $this->estado($data['Estado']);
        }

        try {
            $cargo = $this->modelo->mdlActualizarCargo($id, $datos);
            responder(200, 'Cargo actualizado correctamente', ['cargo' => $cargo]);
        } catch (PDOException $e) {
            responder(409, 'Ya existe un cargo con ese nombre');
        }
    }

    private function eliminar(): void
    {
        $data = $this->jsonBody();
        if (!isset($data['IdCargo'])) {
            responder(400, 'IdCargo no proporcionado');
        }

        try {
            if (!$this->modelo->mdlEliminarCargo($this->entero($data['IdCargo']))) {
                responder(404, 'Cargo no encontrado');
            }
            responder(200, 'Cargo eliminado correctamente');
        } catch (PDOException $e) {
            responder(409, 'No se puede eliminar el cargo porque tiene registros relacionados');
        }
    }

    private function jsonBody(): array
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            responder(400, 'El cuerpo debe contener JSON válido.');
        }
        if (!is_array($data)) {
            responder(400, 'El cuerpo debe contener un objeto JSON.');
        }
        return $data;
    }

    private function entero($value): int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            responder(400, 'El identificador debe ser un entero mayor que cero.');
        }
        return $id;
    }

    private function texto($value): string
    {
        return trim(strip_tags((string) $value));
    }

    private function opcionalTexto(array $data, string $campo): ?string
    {
        return !array_key_exists($campo, $data) || $data[$campo] === null
            ? null
            : $this->texto($data[$campo]);
    }

    private function estado($value): ?string
    {
        $estado = $value === null ? null : $this->texto($value);
        return $estado === '' ? null : $estado;
    }
}

$controller = new CargosController();
$controller->handleRequest();
