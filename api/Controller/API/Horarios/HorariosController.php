<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelHorariosLaborales.php';

header('Content-Type: application/json; charset=utf-8');

class HorariosController extends BaseController
{
    private const DIAS = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo'
    ];

    private ModelHorariosLaborales $modelo;

    public function __construct()
    {
        parent::__construct(['Desarrollo', 'Administrador', 'Gerencia', 'Proyectos', 'Supervisor', 'TalentoHumano', 'Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);
        $this->modelo = new ModelHorariosLaborales();
    }

    public function handleRequest(): void
    {
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                $this->handleGet();
                break;
            case 'POST':
                $this->handlePost();
                break;
            case 'PUT':
                $this->handlePut();
                break;
            case 'DELETE':
                $this->handleDelete();
                break;
            default:
                responder(405, 'Método no permitido.');
        }
    }

    private function handleGet(): void
    {
        if (!isset($_GET['DiaSemana']) || $_GET['DiaSemana'] === '') {
            responder(200, 'Horarios consultados correctamente.', [
                'horarios' => $this->modelo->mdlListar()
            ]);
        }

        $diaSemana = $this->validarDia($_GET['DiaSemana']);
        $horario = $this->modelo->mdlObtenerPorDia($diaSemana);
        if ($horario === null) {
            responder(404, 'No hay un horario configurado para ese día.');
        }
        responder(200, 'Horario consultado correctamente.', ['horario' => $horario]);
    }

    private function handlePost(): void
    {
        $this->validarPermisoEdicion();
        $datos = $this->validarHorario($this->jsonBody());
        if ($this->modelo->mdlObtenerPorDia($datos['DiaSemana']) !== null) {
            responder(409, 'Ya existe un horario para ese día; use PUT para modificarlo.');
        }

        try {
            responder(201, 'Horario creado correctamente.', [
                'horario' => $this->modelo->mdlCrear($datos)
            ]);
        } catch (Throwable $e) {
            responder(500, 'Error al crear el horario: ' . $e->getMessage());
        }
    }

    private function handlePut(): void
    {
        $this->validarPermisoEdicion();
        $data = $this->jsonBody();
        if (!array_key_exists('DiaSemana', $data)) {
            responder(400, 'DiaSemana es obligatorio para actualizar un horario.');
        }
        $diaSemana = $this->validarDia($data['DiaSemana']);
        $existente = $this->modelo->mdlObtenerPorDia($diaSemana);
        if ($existente === null) {
            responder(404, 'No hay un horario configurado para ese día.');
        }
        if (array_key_exists('DiaSemana', $data)
            && $this->validarDia($data['DiaSemana']) !== $diaSemana
        ) {
            responder(400, 'DiaSemana identifica el registro y no puede cambiarse durante la actualización.');
        }

        $datos = $this->validarHorario(array_merge($existente, $data));
        try {
            responder(200, 'Horario actualizado correctamente.', [
                'horario' => $this->modelo->mdlActualizar($diaSemana, $datos)
            ]);
        } catch (Throwable $e) {
            responder(500, 'Error al actualizar el horario: ' . $e->getMessage());
        }
    }

    private function handleDelete(): void
    {
        $this->validarPermisoEdicion();
        $data = $this->jsonBody();
        if (!array_key_exists('DiaSemana', $data)) {
            responder(400, 'DiaSemana es obligatorio para eliminar un horario.');
        }
        $diaSemana = $this->validarDia($data['DiaSemana']);

        try {
            if (!$this->modelo->mdlEliminar($diaSemana)) {
                responder(404, 'No hay un horario configurado para ese día.');
            }
            responder(200, 'Horario eliminado correctamente.');
        } catch (Throwable $e) {
            responder(500, 'Error al eliminar el horario: ' . $e->getMessage());
        }
    }

    private function validarHorario(array $data): array
    {
        if (!array_key_exists('DiaSemana', $data)) {
            responder(400, 'DiaSemana es obligatorio.');
        }
        $diaSemana = $this->validarDia($data['DiaSemana']);

        $entrada = $this->validarHora($data['Entrada'] ?? null, 'Entrada');
        $salida = $this->validarHora($data['Salida'] ?? null, 'Salida');
        $almuerzo = $data['AlmuerzoMinutos'] ?? null;
        if (!is_int($almuerzo) && !is_string($almuerzo)) {
            responder(400, 'AlmuerzoMinutos debe ser un entero igual o mayor que cero.');
        }
        $almuerzo = filter_var($almuerzo, FILTER_VALIDATE_INT);
        if ($almuerzo === false || $almuerzo < 0 || $almuerzo > 65535) {
            responder(400, 'AlmuerzoMinutos debe ser un entero entre 0 y 65535.');
        }

        $duracionMinutos = $this->minutosDesdeHora($salida) - $this->minutosDesdeHora($entrada);
        if ($duracionMinutos <= 0) {
            responder(400, 'Salida debe ser posterior a Entrada dentro del mismo día.');
        }
        if ($almuerzo > $duracionMinutos) {
            responder(400, 'AlmuerzoMinutos no puede superar la duración entre Entrada y Salida.');
        }

        return [
            'DiaSemana' => $diaSemana,
            'Entrada' => $entrada,
            'Salida' => $salida,
            'AlmuerzoMinutos' => $almuerzo
        ];
    }

    private function validarDia($value): int
    {
        if (!is_string($value) && !is_int($value)) {
            responder(400, 'DiaSemana debe ser un entero del 1 al 7 (lunes a domingo).');
        }
        $diaSemana = filter_var($value, FILTER_VALIDATE_INT);
        if ($diaSemana === false || !isset(self::DIAS[$diaSemana])) {
            responder(400, 'DiaSemana debe ser un entero del 1 al 7 (lunes a domingo).');
        }
        return $diaSemana;
    }

    private function validarHora($value, string $campo): string
    {
        if (!is_string($value)
            || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/D', $value)
        ) {
            responder(400, "$campo debe tener formato HH:MM o HH:MM:SS.");
        }
        return strlen($value) === 5 ? $value . ':00' : $value;
    }

    private function minutosDesdeHora(string $hora): int
    {
        [$horas, $minutos] = array_map('intval', explode(':', $hora));
        return ($horas * 60) + $minutos;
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
            responder(403, 'No tiene permisos para modificar los horarios laborales.');
        }
    }
}

$controller = new HorariosController();
$controller->handleRequest();
