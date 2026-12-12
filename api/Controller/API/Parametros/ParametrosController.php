<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelParametros.php';

header('Content-Type: application/json; charset=utf-8');

class ParametrosController extends BaseController
{
    private ModelParametros $modelo;

    public function __construct()
    {
        parent::__construct(['Desarrollo', 'Administrador','Gerencia','Proyectos','Supervisor','TalentoHumano','Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);

        $this->modelo = new ModelParametros();
    }

    public function handleRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            responder(405, 'Este endpoint solamente permite GET.');
        }

        $catalogo = $_GET['catalogo'] ?? null;
        $catalogosPermitidos = [
            'empleados',
            'supervisores',
            'labores',
            'maquinaria',
            'proyectos',
            'cargos'
        ];

        if ($catalogo !== null && !in_array($catalogo, $catalogosPermitidos, true)) {
            responder(400, 'El catalogo debe ser empleados, supervisores, labores, maquinaria, proyectos o cargos.');
        }

        $data = [];
        $estado = $this->optionalString('estado');

        if ($catalogo === null || $catalogo === 'empleados') {
            $data['empleados'] = $this->modelo->mdlObtenerEmpleados(
                $this->optionalString('nombre'),
                $this->optionalPositiveInt('cedula'),
                $estado
            );
        }

        if ($catalogo === null || $catalogo === 'supervisores') {
            $data['supervisores'] = $this->modelo->mdlObtenerSupervisores(
                $this->optionalString('nombre'),
                $this->optionalPositiveInt('cedula')
            );
        }

        if ($catalogo === null || $catalogo === 'labores') {
            $data['labores'] = $this->modelo->mdlObtenerLabores(
                $this->optionalString('descripcion'),
                $this->optionalPositiveInt('codigo')
            );
        }

        if ($catalogo === null || $catalogo === 'maquinaria') {
            $data['maquinaria'] = $this->modelo->mdlObtenerMaquinaria(
                $this->optionalString('nombre'),
                $this->optionalPositiveInt('id')
            );
        }

        if ($catalogo === null || $catalogo === 'proyectos') {
            $data['proyectos'] = $this->modelo->mdlObtenerProyectos(
                $this->optionalString('descripcion'),
                $this->optionalString('codigo'),
                $estado
            );
        }

        if ($catalogo === null || $catalogo === 'cargos') {
            $data['cargos'] = $this->modelo->mdlObtenerCargos(
                $this->optionalString('nombreCargo'),
                $estado ?? 'Activo'
            );
        }

        responder(200, 'Parámetros consultados correctamente.', $data);
    }

    private function optionalString(string $key): ?string
    {
        if (!isset($_GET[$key]) || trim((string) $_GET[$key]) === '') {
            return null;
        }

        return trim(strip_tags((string) $_GET[$key]));
    }

    private function optionalPositiveInt(string $key): ?int
    {
        if (!isset($_GET[$key]) || $_GET[$key] === '') {
            return null;
        }

        $value = filter_var($_GET[$key], FILTER_VALIDATE_INT);
        if ($value === false || $value <= 0) {
            responder(400, "El parámetro {$key} debe ser un entero mayor que cero.");
        }

        return $value;
    }
}

$controller = new ParametrosController();
$controller->handleRequest();
