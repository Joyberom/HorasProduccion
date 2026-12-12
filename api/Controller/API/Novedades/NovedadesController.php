<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelNovedadesPersonal.php';

header('Content-Type: application/json; charset=utf-8');

class NovedadesController extends BaseController
{
    private ModelNovedadesPersonal $modelo;

    public function __construct()
    {
        parent::__construct(['Desarrollo', 'Administrador', 'Gerencia', 'Proyectos', 'Supervisor', 'TalentoHumano', 'Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);
        $this->modelo = new ModelNovedadesPersonal();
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
        $idRegistro = $this->optionalPositiveInt(
            $_GET['idRegistroNovedad'] ?? null,
            'idRegistroNovedad'
        );
        if ($idRegistro !== null) {
            $novedad = $this->modelo->mdlObtenerPorId($idRegistro);
            if ($novedad === null) {
                responder(404, 'Novedad no encontrada.');
            }
            responder(200, 'Novedad consultada correctamente.', ['novedad' => $novedad]);
        }

        $idOperario = $this->optionalPositiveInt($_GET['idOperario'] ?? null, 'idOperario');
        $idNovedad = $this->optionalPositiveInt($_GET['IdNovedad'] ?? null, 'IdNovedad');
        $fechaInicio = $this->fechaOpcional('fecha_inicio');
        $fechaFin = $this->fechaOpcional('fecha_fin');
        if (($fechaInicio === null) !== ($fechaFin === null)) {
            responder(400, 'fecha_inicio y fecha_fin deben enviarse juntas.');
        }
        if ($fechaInicio !== null && $fechaInicio > $fechaFin) {
            responder(400, 'fecha_inicio no puede ser mayor que fecha_fin.');
        }
        $registros = $this->modelo->mdlListar(
            $idOperario,
            $idNovedad,
            $fechaInicio,
            $fechaFin
        );
        responder(200, 'Novedades consultadas correctamente.', ['novedades' => $registros]);
    }

    private function handlePost(): void
    {
        $data = $this->jsonBody();
        $datos = $this->validarDatos($data);
        try {
            responder(201, 'Novedad registrada correctamente.', [
                'novedad' => $this->modelo->mdlCrear($datos)
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                responder(400, 'El empleado o el IdNovedad no corresponde a un registro válido.');
            }
            responder(500, 'Error al registrar la novedad: ' . $e->getMessage());
        } catch (Throwable $e) {
            responder(500, 'Error al registrar la novedad: ' . $e->getMessage());
        }
    }

    private function handlePut(): void
    {
        $data = $this->jsonBody();
        $id = $this->optionalPositiveInt(
            $data['idRegistroNovedad'] ?? null,
            'idRegistroNovedad'
        );
        if ($id === null) {
            responder(400, 'idRegistroNovedad es obligatorio.');
        }

        $existente = $this->modelo->mdlObtenerPorId($id);
        if ($existente === null) {
            responder(404, 'Novedad no encontrada.');
        }

        $datosAnteriores = [
            'idOperario' => (int) $existente['idOperario'],
            'IdNovedad' => $existente['IdNovedad'],
            'Fecha' => $existente['Fecha'],
            'HorasPorDia' => $existente['HorasPorDia'] === null
                ? null
                : (float) $existente['HorasPorDia'],
            'HoraInicio' => $existente['HoraInicio'],
            'HoraFin' => $existente['HoraFin'],
            'Notas' => $existente['Notas'],
            'idSupervisor' => $existente['idSupervisor'] === null
                ? null
                : (int) $existente['idSupervisor'],
            'supervisor' => $existente['supervisor']
        ];
        $datos = $this->validarDatos(array_merge($datosAnteriores, $data));

        try {
            responder(200, 'Novedad actualizada correctamente.', [
                'novedad' => $this->modelo->mdlActualizar($id, $datos)
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                responder(400, 'El empleado o el IdNovedad no corresponde a un registro válido.');
            }
            responder(500, 'Error al actualizar la novedad: ' . $e->getMessage());
        } catch (Throwable $e) {
            responder(500, 'Error al actualizar la novedad: ' . $e->getMessage());
        }
    }

    private function handleDelete(): void
    {
        $data = $this->jsonBody();
        $id = $this->optionalPositiveInt(
            $data['idRegistroNovedad'] ?? null,
            'idRegistroNovedad'
        );
        if ($id === null) {
            responder(400, 'idRegistroNovedad es obligatorio.');
        }

        try {
            if (!$this->modelo->mdlEliminar($id)) {
                responder(404, 'Novedad no encontrada.');
            }
            responder(200, 'Novedad eliminada correctamente.');
        } catch (Throwable $e) {
            responder(500, 'Error al eliminar la novedad: ' . $e->getMessage());
        }
    }

    private function validarDatos(array $data): array
    {
        $idOperario = $this->optionalPositiveInt($data['idOperario'] ?? null, 'idOperario');
        if ($idOperario === null) {
            responder(400, 'idOperario es obligatorio.');
        }
        if (!$this->modelo->mdlExisteEmpleado($idOperario)) {
            responder(400, 'idOperario debe corresponder a un empleado existente.');
        }

        $idNovedad = $this->optionalPositiveInt($data['IdNovedad'] ?? null, 'IdNovedad');
        if ($idNovedad === null) {
            responder(400, 'IdNovedad es obligatorio y debe existir en el catálogo de novedades.');
        }
        if (!$this->modelo->mdlExisteCodigo($idNovedad)) {
            responder(400, 'IdNovedad debe corresponder a un identificador existente en /API/catalogo-novedades.');
        }

        // Cada solicitud corresponde a una sola fecha. Si el frontend permite
        // seleccionar un rango, debe enviar un registro independiente por día.
        if (array_key_exists('FechaInicio', $data) || array_key_exists('FechaFin', $data)) {
            responder(400, 'Esta API registra una fecha por novedad; envíe Fecha y no FechaInicio/FechaFin.');
        }
        if (!array_key_exists('Fecha', $data)) {
            responder(400, 'Fecha es obligatoria.');
        }
        $fecha = $this->fechaRequerida($data['Fecha'], 'Fecha');

        if (array_key_exists('Horas', $data)) {
            $horasPorDia = $data['Horas'];
        } elseif (array_key_exists('HorasPorDia', $data)) {
            $horasPorDia = $data['HorasPorDia'];
        } else {
            responder(400, 'Horas es obligatorio; use null para descontar la jornada completa.');
        }
        if ($horasPorDia !== null) {
            if (!is_numeric($horasPorDia) || (float) $horasPorDia < 0 || (float) $horasPorDia > 9) {
                responder(400, 'Horas debe ser un número entre 0 y 9, o null para una jornada completa.');
            }
            $horasPorDia = round((float) $horasPorDia, 2);
        }

        $horaInicio = $this->validarHoraOpcional($data['HoraInicio'] ?? null, 'HoraInicio');
        $horaFin = $this->validarHoraOpcional($data['HoraFin'] ?? null, 'HoraFin');

        $notas = $data['Notas'] ?? null;
        if ($notas !== null && !is_string($notas)) {
            responder(400, 'Notas debe ser texto o null.');
        }

        $idSupervisor = $this->optionalPositiveInt(
            $data['idSupervisor'] ?? null,
            'idSupervisor'
        );
        $supervisor = $data['supervisor'] ?? null;
        if ($supervisor !== null && !is_string($supervisor)) {
            responder(400, 'supervisor debe ser texto o null.');
        }
        if ($supervisor !== null && mb_strlen(trim($supervisor), 'UTF-8') > 50) {
            responder(400, 'supervisor no debe superar los 50 caracteres.');
        }

        return [
            'idOperario' => $idOperario,
            'IdNovedad' => $idNovedad,
            'Fecha' => $fecha,
            'HorasPorDia' => $horasPorDia,
            'HoraInicio' => $horaInicio,
            'HoraFin' => $horaFin,
            'Notas' => $notas === null ? null : trim($notas),
            'idSupervisor' => $idSupervisor,
            'supervisor' => $supervisor === null ? null : trim($supervisor)
        ];
    }

    private function jsonBody(): array
    {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            responder(400, 'El cuerpo de la solicitud debe contener un JSON válido.');
        }
        return $data;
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

    private function fechaOpcional(string $campo): ?string
    {
        if (!isset($_GET[$campo]) || $_GET[$campo] === '') {
            return null;
        }
        return $this->fechaRequerida($_GET[$campo], $campo);
    }

    private function fechaRequerida($value, string $campo): string
    {
        if (!is_string($value)
            || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)
        ) {
            responder(400, "$campo debe tener formato YYYY-MM-DD.");
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errores = DateTimeImmutable::getLastErrors();
        if ($date === false
            || $date->format('Y-m-d') !== $value
            || ($errores !== false && ($errores['warning_count'] > 0 || $errores['error_count'] > 0))
        ) {
            responder(400, "$campo debe ser una fecha válida.");
        }
        return $value;
    }

    private function validarHoraOpcional($value, string $campo): ?string
    {
        if ($value === null) {
            return null;
        }
        if (!is_string($value)
            || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/D', $value)
        ) {
            responder(400, "$campo debe tener formato HH:MM o HH:MM:SS, o ser null.");
        }
        return strlen($value) === 5 ? $value . ':00' : $value;
    }
}

$controller = new NovedadesController();
$controller->handleRequest();
