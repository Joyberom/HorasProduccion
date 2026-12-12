<?php

require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Models/API/Reportes/ModelReporteHorasInspector.php';

header('Content-Type: application/json; charset=UTF-8');

class HorasInspectorReporteController extends BaseController
{
    private ModelReporteHorasInspector $modelo;

    public function __construct()
    {
        parent::__construct([
            'Desarrollo', 'Administrador', 'Gerencia', 'Proyectos',
            'Supervisor', 'TalentoHumano', 'Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"
        ]);
        $this->modelo = new ModelReporteHorasInspector();
    }

    public function ejecutar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->responder(405, 'Este endpoint solamente permite solicitudes GET.');
        }

        $inicio = $_GET['fecha_inicio'] ?? null;
        $fin = $_GET['fecha_fin'] ?? null;
        if (!$this->fechaValida($inicio) || !$this->fechaValida($fin)) {
            $this->responder(400, 'fecha_inicio y fecha_fin son obligatorias y deben usar YYYY-MM-DD.');
        }
        if ($inicio > $fin) {
            $this->responder(400, 'fecha_inicio no puede ser mayor que fecha_fin.');
        }

        $filtros = ['fecha_inicio' => $inicio, 'fecha_fin' => $fin];
        if (isset($_GET['CedulaInspector']) && $_GET['CedulaInspector'] !== '') {
            $cedula = $this->enteroPositivo($_GET['CedulaInspector']);
            if ($cedula === null || $cedula > 2147483647) {
                $this->responder(400, 'CedulaInspector debe ser un entero positivo dentro del rango INT.');
            }
            $filtros['CedulaInspector'] = $cedula;
        }
        if (isset($_GET['idProyecto']) && $_GET['idProyecto'] !== '') {
            $proyecto = $this->texto($_GET['idProyecto'], 20);
            if ($proyecto === null) {
                $this->responder(400, 'idProyecto debe contener entre 1 y 20 caracteres.');
            }
            $filtros['idProyecto'] = $proyecto;
        }
        if (isset($_GET['Actividad']) && $_GET['Actividad'] !== '') {
            $actividad = $this->enteroPositivo($_GET['Actividad']);
            if ($actividad === null || $actividad > 2147483647) {
                $this->responder(400, 'Actividad debe ser un entero positivo dentro del rango INT.');
            }
            $filtros['Actividad'] = $actividad;
        }

        $reporte = $_GET['reporte'] ?? 'dashboard';
        try {
            switch ($reporte) {
                case 'dashboard':
                    $data = $this->modelo->dashboard($filtros);
                    break;
                case 'resumen':
                    $data = ['resumen' => $this->modelo->resumen($filtros)];
                    break;
                case 'proyecto':
                    $data = $this->modelo->porProyecto($filtros);
                    break;
                case 'actividad':
                    $data = $this->modelo->porActividad($filtros);
                    break;
                case 'inspector':
                    $data = $this->modelo->porInspector($filtros);
                    break;
                case 'dia':
                    $data = $this->modelo->porDia($filtros);
                    break;
                case 'mes':
                    $data = $this->modelo->porMes($filtros);
                    break;
                case 'proyecto-actividad':
                    $data = $this->modelo->porProyectoActividad($filtros);
                    break;
                case 'detalle':
                    $data = $this->modelo->detalle($filtros);
                    break;
                default:
                    $this->responder(400, 'Tipo de reporte no válido.', [
                        'reportes_disponibles' => [
                            'dashboard', 'resumen', 'proyecto', 'actividad',
                            'inspector', 'dia', 'mes', 'proyecto-actividad', 'detalle'
                        ]
                    ]);
            }
            $this->responder(200, 'Reporte de horas de inspector consultado correctamente.', [
                'periodo' => ['fecha_inicio' => $inicio, 'fecha_fin' => $fin],
                'filtros' => [
                    'CedulaInspector' => $filtros['CedulaInspector'] ?? null,
                    'idProyecto' => $filtros['idProyecto'] ?? null,
                    'Actividad' => $filtros['Actividad'] ?? null
                ],
                'data' => $data
            ]);
        } catch (PDOException $e) {
            error_log('Error al consultar reporte de horas de inspector: ' . $e->getMessage());
            $this->responder(500, 'Error de base de datos al consultar el reporte.');
        }
    }

    private function fechaValida($valor): bool
    {
        if (!is_string($valor)) {
            return false;
        }
        $fecha = DateTime::createFromFormat('!Y-m-d', $valor);
        return $fecha !== false && $fecha->format('Y-m-d') === $valor;
    }

    private function enteroPositivo($valor): ?int
    {
        if (!is_int($valor) && !(is_string($valor) && ctype_digit($valor))) {
            return null;
        }
        $resultado = filter_var($valor, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);
        return $resultado === false ? null : $resultado;
    }

    private function texto($valor, int $maximo): ?string
    {
        if (!is_string($valor)) {
            return null;
        }
        $valor = trim($valor);
        return $valor !== '' && mb_strlen($valor, 'UTF-8') <= $maximo ? $valor : null;
    }

    private function responder(int $status, string $mensaje, array $data = []): void
    {
        http_response_code($status);
        echo json_encode([
            'status' => $status,
            'mensaje' => $mensaje
        ] + $data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

(new HorasInspectorReporteController())->ejecutar();
