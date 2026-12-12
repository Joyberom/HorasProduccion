<?php

require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Models/API/ModelFotosHorasInspector.php';

header('Content-Type: application/json; charset=UTF-8');

class FotosHorasInspectorController extends BaseController
{
    private ModelFotosHorasInspector $modelo;

    public function __construct()
    {
        parent::__construct([
            'Desarrollo', 'Administrador', 'Gerencia', 'Proyectos',
            'Supervisor', 'TalentoHumano', 'Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"
        ]);
        $this->modelo = new ModelFotosHorasInspector();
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
            error_log('Error de base de datos en fotos de horas inspector: ' . $e->getMessage());
            responder(500, 'Error interno al consultar o modificar los metadatos de las fotos.');
        }
    }

    private function obtener(): void
    {
        if (isset($_GET['idFoto'])) {
            $idFoto = $this->enteroPositivo($_GET['idFoto']);
            if ($idFoto === null) {
                responder(400, 'idFoto debe ser un entero positivo dentro del rango INT.');
            }
            $foto = $this->modelo->mdlObtenerPorId($idFoto);
            if ($foto === null) {
                responder(404, 'Foto no encontrada.');
            }
            responder(200, 'Foto consultada correctamente.', ['foto' => $foto]);
        }

        $idHorasInspector = $this->enteroPositivo($_GET['idHorasInspector'] ?? null);
        if ($idHorasInspector === null) {
            responder(400, 'Envíe un idHorasInspector válido o un idFoto válido.');
        }
        if (!$this->modelo->mdlExisteHorasInspector($idHorasInspector)) {
            responder(404, 'Registro de horas de inspector no encontrado.');
        }

        responder(200, 'Fotos consultadas correctamente.', [
            'fotos' => $this->modelo->mdlObtenerPorHorasInspector($idHorasInspector)
        ]);
    }

    private function crear(): void
    {
        $datos = $this->leerJson();
        $idHorasInspector = $this->enteroPositivo($datos['idHorasInspector'] ?? null);
        if ($idHorasInspector === null) {
            responder(400, 'idHorasInspector debe ser un entero positivo dentro del rango INT.');
        }
        if (!$this->modelo->mdlExisteHorasInspector($idHorasInspector)) {
            responder(404, 'Registro de horas de inspector no encontrado.');
        }
        if (!isset($datos['fotos']) || !is_array($datos['fotos']) || !$datos['fotos']) {
            responder(400, 'fotos debe ser un arreglo con al menos una imagen.');
        }

        $fotos = [];
        foreach ($datos['fotos'] as $indice => $foto) {
            if (!is_array($foto)) {
                responder(400, "El elemento fotos[$indice] debe ser un objeto.");
            }
            $fotos[] = $this->validarMetadatos($foto, true);
        }

        try {
            $creadas = $this->modelo->mdlCrearVarias($idHorasInspector, $fotos);
        } catch (RuntimeException $e) {
            error_log('Error al recuperar metadatos de fotos creados: ' . $e->getMessage());
            responder(500, 'No fue posible completar el registro de los metadatos de las fotos.');
        }

        responder(201, 'Metadatos de las fotos registrados correctamente.', [
            'fotos' => $creadas
        ]);
    }

    private function actualizar(): void
    {
        $datos = $this->leerJson();
        $idFoto = $this->enteroPositivo($datos['idFoto'] ?? null);
        if ($idFoto === null) {
            responder(400, 'idFoto debe ser un entero positivo dentro del rango INT.');
        }
        if ($this->modelo->mdlObtenerPorId($idFoto) === null) {
            responder(404, 'Foto no encontrada.');
        }

        $actualizados = $this->validarMetadatos($datos, false);
        if (!$actualizados) {
            responder(400, 'Indique al menos un metadato para actualizar.');
        }

        responder(200, 'Metadatos de la foto actualizados correctamente.', [
            'foto' => $this->modelo->mdlActualizar($idFoto, $actualizados)
        ]);
    }

    private function eliminar(): void
    {
        $datos = $this->leerJson();
        $idFoto = $this->enteroPositivo($datos['idFoto'] ?? null);
        if ($idFoto === null) {
            responder(400, 'idFoto debe ser un entero positivo dentro del rango INT.');
        }
        if (!$this->modelo->mdlEliminar($idFoto)) {
            responder(404, 'Foto no encontrada.');
        }
        responder(200, 'Metadatos de la foto eliminados correctamente.');
    }

    private function validarMetadatos(array $datos, bool $crear): array
    {
        $resultado = [];
        foreach (['RutaArchivo', 'TipoMime', 'TamanoBytes'] as $campo) {
            if ($crear && !array_key_exists($campo, $datos)) {
                responder(400, "El campo $campo es obligatorio para cada foto.");
            }
        }

        if (array_key_exists('RutaArchivo', $datos)) {
            $ruta = $this->texto($datos['RutaArchivo'], 500);
            if ($ruta === null) {
                responder(400, 'RutaArchivo debe contener entre 1 y 500 caracteres.');
            }
            $resultado['RutaArchivo'] = $ruta;
        }

        if (array_key_exists('NombreOriginal', $datos)) {
            $nombre = $datos['NombreOriginal'];
            if ($nombre !== null && (!is_string($nombre) || mb_strlen($nombre, 'UTF-8') > 255)) {
                responder(400, 'NombreOriginal debe ser texto de máximo 255 caracteres o null.');
            }
            $resultado['NombreOriginal'] = $nombre === null ? null : trim($nombre);
        } elseif ($crear) {
            $resultado['NombreOriginal'] = null;
        }

        if (array_key_exists('TipoMime', $datos)) {
            $mime = $this->texto($datos['TipoMime'], 100);
            if ($mime === null) {
                responder(400, 'TipoMime debe contener entre 1 y 100 caracteres.');
            }
            $resultado['TipoMime'] = $mime;
        }

        if (array_key_exists('TamanoBytes', $datos)) {
            $tamano = $this->enteroNoNegativo($datos['TamanoBytes']);
            if ($tamano === null) {
                responder(400, 'TamanoBytes debe ser un entero no negativo.');
            }
            $resultado['TamanoBytes'] = $tamano;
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
            'options' => ['min_range' => 1, 'max_range' => 2147483647]
        ]);
        return $resultado === false ? null : $resultado;
    }

    private function enteroNoNegativo($valor): ?int
    {
        if (!is_int($valor) && !(is_string($valor) && ctype_digit($valor))) {
            return null;
        }
        $resultado = filter_var($valor, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0]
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
}

(new FotosHorasInspectorController())->handleRequest();
