<?php

require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Models/API/ModelHorasInspector.php';

header('Content-Type: application/json; charset=UTF-8');

class HorasInspectorController extends BaseController
{
    private ModelHorasInspector $modelo;

    public function __construct()
    {
        parent::__construct([
            'Desarrollo', 'Administrador', 'Gerencia', 'Proyectos',
            'Supervisor', 'TalentoHumano', 'Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"
        ]);
        $this->modelo = new ModelHorasInspector();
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
            error_log('Error de base de datos en horas inspector: ' . $e->getMessage());
            responder(500, 'Error interno al consultar o modificar horas de inspector.');
        }
    }

    private function obtener(): void
    {
        if (isset($_GET['idHorasInspector'])) {
            $id = $this->enteroPositivo($_GET['idHorasInspector']);
            if ($id === null) {
                responder(400, 'idHorasInspector debe ser un entero positivo.');
            }
            $registro = $this->modelo->mdlObtenerPorId($id);
            if (!$registro) {
                responder(404, 'Registro de horas no encontrado.');
            }
            responder(200, 'Registro consultado correctamente.', [
                'horas_inspector' => $registro
            ]);
        }

        $filtros = [];
        $inicio = $_GET['fecha_inicio'] ?? null;
        $fin = $_GET['fecha_fin'] ?? null;
        if (($inicio === null) !== ($fin === null)) {
            responder(400, 'Envíe fecha_inicio y fecha_fin juntas.');
        }
        if ($inicio !== null) {
            if (!$this->fechaValida($inicio) || !$this->fechaValida($fin) || $inicio > $fin) {
                responder(400, 'El rango de fechas debe usar YYYY-MM-DD y fecha_inicio no puede superar fecha_fin.');
            }
            $filtros['fecha_inicio'] = $inicio;
            $filtros['fecha_fin'] = $fin;
        }
        if (isset($_GET['CedulaInspector'])) {
            $cedula = $this->enteroPositivo($_GET['CedulaInspector']);
            if ($cedula === null) {
                responder(400, 'CedulaInspector debe ser un entero positivo.');
            }
            $filtros['CedulaInspector'] = $cedula;
        }
        if (isset($_GET['idProyecto'])) {
            $proyecto = $this->texto($_GET['idProyecto'], 20);
            if ($proyecto === null) {
                responder(400, 'idProyecto debe contener entre 1 y 20 caracteres.');
            }
            $filtros['idProyecto'] = $proyecto;
        }
        if (isset($_GET['Actividad'])) {
            $actividad = $this->enteroPositivo($_GET['Actividad']);
            if ($actividad === null || $actividad > 2147483647) {
                responder(400, 'Actividad debe ser un entero positivo dentro del rango INT.');
            }
            $filtros['Actividad'] = $actividad;
        }
        responder(200, 'Registros de horas consultados correctamente.', [
            'horas_inspector' => $this->modelo->mdlObtenerTodas($filtros)
        ]);
    }

    private function crear(): void
    {
        $datos = $this->leerJson();
        $validados = $this->validarCampos($datos, true);
        try {
            responder(201, 'Registro de horas creado correctamente.', [
                'horas_inspector' => $this->modelo->mdlCrear($validados)
            ]);
        } catch (PDOException $e) {
            $this->responderErrorBaseDatos($e, 'crear');
        }
    }

    private function actualizar(): void
    {
        $datos = $this->leerJson();
        $id = $this->enteroPositivo($datos['idHorasInspector'] ?? null);
        if ($id === null) {
            responder(400, 'idHorasInspector debe ser un entero positivo.');
        }
        if (!$this->modelo->mdlExiste($id)) {
            responder(404, 'Registro de horas no encontrado.');
        }
        $validados = $this->validarCampos($datos, false);
        if (!$validados) {
            responder(400, 'Indique al menos un campo editable.');
        }
        try {
            responder(200, 'Registro de horas actualizado correctamente.', [
                'horas_inspector' => $this->modelo->mdlActualizar($id, $validados)
            ]);
        } catch (PDOException $e) {
            $this->responderErrorBaseDatos($e, 'actualizar');
        }
    }

    private function eliminar(): void
    {
        $datos = $this->leerJson();
        $id = $this->enteroPositivo($datos['idHorasInspector'] ?? null);
        if ($id === null) {
            responder(400, 'idHorasInspector debe ser un entero positivo.');
        }
        if (!$this->modelo->mdlEliminar($id)) {
            responder(404, 'Registro de horas no encontrado.');
        }
        responder(200, 'Registro de horas eliminado correctamente.');
    }

    private function validarCampos(array $datos, bool $crear): array
    {
        $resultado = [];
        foreach (['Fecha', 'CedulaInspector', 'idProyecto', 'Actividad', 'Horas'] as $campo) {
            if ($crear && !array_key_exists($campo, $datos)) {
                responder(400, "El campo $campo es obligatorio.");
            }
        }

        if (array_key_exists('Fecha', $datos)) {
            if (!$this->fechaValida($datos['Fecha'])) {
                responder(400, 'Fecha debe tener formato YYYY-MM-DD.');
            }
            $resultado['Fecha'] = $datos['Fecha'];
        }
        if (array_key_exists('CedulaInspector', $datos)) {
            $cedula = $this->enteroPositivo($datos['CedulaInspector']);
            if ($cedula === null || $cedula > 2147483647) {
                responder(400, 'CedulaInspector debe ser un entero positivo dentro del rango INT.');
            }
            $resultado['CedulaInspector'] = $cedula;
        }
        if (array_key_exists('idProyecto', $datos)) {
            $proyecto = $this->texto($datos['idProyecto'], 20);
            if ($proyecto === null) {
                responder(400, 'idProyecto debe contener entre 1 y 20 caracteres.');
            }
            $resultado['idProyecto'] = $proyecto;
        }
        if (array_key_exists('Actividad', $datos)) {
            $actividad = $this->enteroPositivo($datos['Actividad']);
            if ($actividad === null || $actividad > 2147483647) {
                responder(400, 'Actividad debe ser un entero positivo dentro del rango INT.');
            }
            $resultado['Actividad'] = $actividad;
        }
        if (array_key_exists('Horas', $datos)) {
            if (!is_numeric($datos['Horas']) || !is_finite((float) $datos['Horas']) ||
                (float) $datos['Horas'] < 0 || (float) $datos['Horas'] > 999.99) {
                responder(400, 'Horas debe ser un número entre 0 y 999.99.');
            }
            $resultado['Horas'] = number_format((float) $datos['Horas'], 2, '.', '');
        }
        foreach (['hora_inicio', 'hora_fin'] as $campo) {
            if (array_key_exists($campo, $datos)) {
                if ($datos[$campo] !== null && !$this->horaValida($datos[$campo])) {
                    responder(400, "$campo debe tener formato HH:MM:SS o ser null.");
                }
                $resultado[$campo] = $datos[$campo];
            }
        }
        if (array_key_exists('Notas', $datos)) {
            if ($datos['Notas'] !== null && !is_string($datos['Notas'])) {
                responder(400, 'Notas debe ser texto o null.');
            }
            $resultado['Notas'] = $datos['Notas'] === null ? null : trim($datos['Notas']);
        } elseif ($crear) {
            $resultado['Notas'] = null;
        }
        return $resultado;
    }

    private function leerJson(): array
    {
        $datos = json_decode(file_get_contents('php://input'), true);
        if (!is_array($datos)) {
            responder(400, 'El cuerpo de la solicitud debe contener un JSON válido.');
        }
        return $datos;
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

    private function fechaValida($valor): bool
    {
        if (!is_string($valor)) {
            return false;
        }
        $fecha = DateTime::createFromFormat('!Y-m-d', $valor);
        return $fecha !== false && $fecha->format('Y-m-d') === $valor;
    }

    private function horaValida($valor): bool
    {
        if (!is_string($valor) || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d:[0-5]\d$/', $valor)) {
            return false;
        }
        return true;
    }

    private function responderErrorBaseDatos(PDOException $e, string $accion): void
    {
        if ($e->getCode() === '23000') {
            responder(400, 'No se pudo completar la operación: la cédula, el proyecto o la actividad no existen.');
        }
        error_log('Error al ' . $accion . ' horas del inspector: ' . $e->getMessage());
        responder(500, 'Error interno al ' . $accion . ' el registro de horas.');
    }
}

(new HorasInspectorController())->handleRequest();
