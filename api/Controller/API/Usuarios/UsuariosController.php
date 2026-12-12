<?php
require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelUsuarios.php';

header("Content-Type: application/json");

class UsuariosController extends BaseController {

    private $modelo;

    public function __construct() {
        // Todos los roles autenticados pueden cambiar su propia contraseña.
        // Las demás operaciones continúan restringidas a administración.
        parent::__construct();
        $this->modelo = new ModelUsuarios();
    }

    public function handleRequest() {
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'POST':
                $this->handlePostRequest();
                break;
            case 'GET':
                $this->handleGetRequest();
                break;
            case 'PUT':
                $this->handlePutRequest();
                break;
            case 'DELETE':
                $this->handleDeleteRequest();
                break;
            default:
                responder(405, "Método no permitido");
                break;
        }
    }

    /* ============================================================
       POST - CREAR USUARIO
    ============================================================ */
    private function handlePostRequest() {

        $this->requiereAdministracion();

        $data = json_decode(file_get_contents("php://input"), true);
        if (!is_array($data)) {
            responder(400, "El cuerpo debe contener un objeto JSON.");
            return;
        }

        $required = ['Usuario', 'Password', 'Nombre'];
        foreach ($required as $campo) {
            if (!isset($data[$campo]) || $data[$campo] === '') {
                responder(400, "El campo $campo es obligatorio.");
                return;
            }
        }

        $usuario = $this->validarTexto($data['Usuario'], 'Usuario', 100);
        if ($usuario === false) {
            return;
        }
        if ($usuario === '') {
            responder(400, "El campo Usuario es obligatorio.");
            return;
        }

        if ($this->modelo->mdlExisteUsuarioPorNombre($usuario)) {
            responder(409, "Ya existe un usuario con ese nombre de Usuario");
            return;
        }

        if (!is_string($data['Password']) || strlen($data['Password']) < 6) {
            responder(400, "La contraseña debe tener al menos 6 caracteres");
            return;
        }

        $nombre = $this->validarTexto($data['Nombre'], 'Nombre', 200);
        if ($nombre === false) {
            return;
        }
        if ($nombre === '') {
            responder(400, "El campo Nombre es obligatorio.");
            return;
        }

        $rol = isset($data['Rol'])
            ? $this->validarTexto($data['Rol'], 'Rol', 50)
            : 'Usuario';
        if ($rol === false) {
            return;
        }

        $imagen = array_key_exists('Imagen', $data)
            ? $this->validarTexto($data['Imagen'], 'Imagen', 500, true)
            : null;
        if ($imagen === false) {
            return;
        }

        $datos = [
            'Usuario'    => $usuario,
            'Password'   => password_hash($data['Password'], PASSWORD_BCRYPT),
            'Nombre'     => $nombre,
            'idEmpleado' => $this->validarIdEmpleado($data['idEmpleado'] ?? null),
            'Rol'        => $rol,
            'Imagen'     => $imagen,
            'Activo'     => array_key_exists('Activo', $data)
                ? $this->validarActivo($data['Activo'])
                : 1,
            'Fecha_F1'   => $this->sanitizeDate($data['Fecha_F1'] ?? null),
            'Fecha_F2'   => $this->sanitizeDate($data['Fecha_F2'] ?? null),
        ];
        if ($datos['idEmpleado'] === false || $datos['Activo'] === false) {
            return;
        }

        try {
            $nuevo = $this->modelo->mdlCrearUsuario($datos);
            responder(201, "Usuario creado correctamente", [
                "usuario" => $nuevo
            ]);
        } catch (Exception $e) {
            responder(500, "Error al crear el usuario: " . $e->getMessage());
        }
    }

    /* ============================================================
       GET - OBTENER UNO O TODOS
    ============================================================ */
    private function handleGetRequest() {

        $this->requiereAdministracion();

        $id = $_GET['idUsuario'] ?? null;

        if ($id !== null) {
            $id = $this->sanitizeInt($id);
            $registro = $this->modelo->mdlObtenerUsuarioPorId($id);

            if ($registro) {
                responder(200, "Usuario encontrado", [
                    "usuario" => $registro
                ]);
            } else {
                responder(404, "Usuario no encontrado");
            }

        } else {
            $registros = $this->modelo->mdlObtenerTodosUsuarios();
            responder(200, "Registros encontrados", [
                "usuarios" => $registros
            ]);
        }
    }

    /* ============================================================
       PUT - ACTUALIZAR
    ============================================================ */
    private function handlePutRequest() {

        try {
            $data = json_decode(
                file_get_contents("php://input"),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (\JsonException $e) {
            responder(400, "El cuerpo debe contener JSON válido.");
            return;
        }

        if (!is_array($data)) {
            responder(400, "El cuerpo debe contener un objeto JSON.");
            return;
        }

        $esAdministrador = $this->esAdministrador();
        $idAutenticado = (int) ($this->usuario['idUsuario'] ?? 0);
        if (!$esAdministrador) {
            $id = $idAutenticado;
        } elseif (!isset($data['idUsuario'])) {
            responder(400, "idUsuario no proporcionado");
            return;
        } else {
            $id = $this->sanitizeInt($data['idUsuario']);
        }

        if (!$this->modelo->mdlExisteUsuarioPorId($id)) {
            responder(404, "Usuario no encontrado");
            return;
        }

        if (!$esAdministrador) {
            $camposPermitidos = ['Password'];
            $camposEnviados = array_keys($data);
            if (array_diff($camposEnviados, $camposPermitidos)
                || !isset($data['Password'])) {
                responder(400, "Solo debe enviar Password para cambiar su contraseña.");
                return;
            }
        }

        $datos = [];

        if (array_key_exists('Nombre', $data)) {
            $nombre = $this->validarTexto($data['Nombre'], 'Nombre', 200);
            if ($nombre === false || $nombre === '') {
                if ($nombre === '') {
                    responder(400, "Nombre debe tener entre 1 y 200 caracteres.");
                }
                return;
            }
            $datos['Nombre'] = $nombre;
        }

        if (array_key_exists('idEmpleado', $data)) {
            $idEmpleado = $this->validarIdEmpleado($data['idEmpleado']);
            if ($idEmpleado === false) {
                return;
            }
            $datos['idEmpleado'] = $idEmpleado;
        }

        if (array_key_exists('Rol', $data)) {
            $rol = $this->validarTexto($data['Rol'], 'Rol', 50);
            if ($rol === false) {
                return;
            }
            $datos['Rol'] = $rol;
        }

        if (array_key_exists('Imagen', $data)) {
            $imagen = $this->validarTexto($data['Imagen'], 'Imagen', 500, true);
            if ($imagen === false) {
                return;
            }
            $datos['Imagen'] = $imagen;
        }

        if (array_key_exists('Activo', $data)) {
            $activo = $this->validarActivo($data['Activo']);
            if ($activo === false) {
                return;
            }
            $datos['Activo'] = $activo;
        }

        if (array_key_exists('Fecha_F1', $data)) {
            $datos['Fecha_F1'] = $this->sanitizeDate($data['Fecha_F1']);
        }

        if (array_key_exists('Fecha_F2', $data)) {
            $datos['Fecha_F2'] = $this->sanitizeDate($data['Fecha_F2']);
        }

        // La contraseña solo se actualiza si viene explícitamente en el body
        if (isset($data['Password']) && $data['Password'] !== '') {
            if (!is_string($data['Password']) || strlen($data['Password']) < 6) {
                responder(400, "La contraseña debe tener al menos 6 caracteres");
                return;
            }
            $datos['Password'] = password_hash($data['Password'], PASSWORD_BCRYPT);
        }

        if (!$esAdministrador && !isset($datos['Password'])) {
            responder(400, "La nueva contraseña es obligatoria");
            return;
        }

        try {
            $actualizado = $this->modelo->mdlActualizarUsuario($id, $datos);
            responder(200, "Usuario actualizado correctamente", [
                "usuario" => $actualizado
            ]);
        } catch (Exception $e) {
            responder(500, "Error al actualizar el usuario: " . $e->getMessage());
        }
    }

    /* ============================================================
       DELETE - ELIMINAR
    ============================================================ */
    private function handleDeleteRequest() {

        $this->requiereAdministracion();

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['idUsuario'])) {
            responder(400, "idUsuario no proporcionado");
            return;
        }

        $id = $this->sanitizeInt($data['idUsuario']);

        try {
            $resp = $this->modelo->mdlEliminarUsuario($id);
            if ($resp) {
                responder(200, "Usuario eliminado correctamente");
            } else {
                responder(404, "Usuario no encontrado");
            }
        } catch (Exception $e) {
            responder(500, "Error al eliminar el usuario: " . $e->getMessage());
        }
    }

    /* ============================================================
       SANITIZERS
    ============================================================ */
    private function sanitizeInt($value) {
        return $value !== null ? intval($value) : null;
    }

    private function sanitizeString($value) {
        return $value !== null ? trim(strip_tags($value)) : null;
    }

    private function validarTexto($value, string $campo, int $maximo, bool $nullable = false) {
        if ($value === null && $nullable) {
            return null;
        }

        if (!is_string($value)) {
            responder(400, "$campo debe ser un texto" . ($nullable ? " o null." : "."));
            return false;
        }

        $texto = $this->sanitizeString($value);
        if (mb_strlen($texto, 'UTF-8') > $maximo) {
            responder(400, "$campo no puede superar $maximo caracteres.");
            return false;
        }

        return $texto;
    }

    private function validarIdEmpleado($value) {
        if ($value === null) {
            return null;
        }

        $idEmpleado = filter_var($value, FILTER_VALIDATE_INT);
        if ($idEmpleado === false || $idEmpleado < -2147483648 || $idEmpleado > 2147483647) {
            responder(400, "idEmpleado debe ser un entero de 32 bits o null.");
            return false;
        }

        return $idEmpleado;
    }

    private function validarActivo($value) {
        if (!in_array($value, [0, 1], true)) {
            responder(400, "Activo debe ser 0 o 1.");
            return false;
        }

        return $value;
    }

    private function sanitizeDate($value) {
        if ($value === null || $value === '') {
            return null;
        }

        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', (string) $value);
        $errors = \DateTimeImmutable::getLastErrors();

        if (!$date || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $date->format('Y-m-d') !== $value) {
            responder(400, 'Las fechas deben tener el formato YYYY-MM-DD y ser válidas.');
            exit;
        }

        return $date->format('Y-m-d');
    }

    /** Verifica si el usuario autenticado tiene rol de administrador o desarrollo. */
    private function esAdministrador(): bool
    {
        return in_array($this->usuario['rol'] ?? null, ['Desarrollo', 'Administrador'], true);
    }
    /** Exepcion solo para edicion de usuarios. */
    private function requiereAdministracion(): void
    {
        if (!$this->esAdministrador()) {
            responder(403, 'No tiene permisos para gestionar usuarios');
        }
    }
}

$controller = new UsuariosController();
$controller->handleRequest();