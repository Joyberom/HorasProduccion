<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * Controlador encargado de gestionar:
 *
 * - Vistas principales de la aplicación.
 * - Redirecciones del dashboard.
 * - Proxy entre el frontend PHP y la API.
 * - Manejo del token JWT de sesión.
 * - Manejo de cookies provenientes de la API.
 * - Carga de imágenes de perfil.
 * - Validaciones básicas de origen y HTTPS.
 */
final class PageController
{
    /**
     * Muestra la página de inicio de sesión.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function login(Request $request): void
    {
        require __DIR__ . '/../../Views/pages/login.php';
    }

    /**
     * Muestra el dashboard principal de la aplicación.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function dashboard(Request $request): void
    {
        require __DIR__ . '/../../Views/dashboard/index.php';
    }

    /**
     * Muestra el dashboard indicando que la página solicitada
     * no fue encontrada.
     *
     * Se guarda temporalmente el valor original de $_GET['page']
     * para restaurarlo después de cargar la vista.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function dashboardNotFound(Request $request): void
    {
        $previousPage = $_GET['page'] ?? null;
        $_GET['page'] = '__not-found__';

        require __DIR__ . '/../../Views/dashboard/index.php';

        if ($previousPage === null) {
            unset($_GET['page']);
        } else {
            $_GET['page'] = $previousPage;
        }
    }

    /**
     * Redirecciona la ruta tradicional de horas hombre
     * hacia la página correspondiente dentro del dashboard.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function horasHombre(Request $request): void
    {
        header('Location: /Produccion/dashboard?page=horas-hombre');
        exit;
    }

    /**
     * Proxy para el recurso de horas hombre de la API.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function horasHombreApi(Request $request): void
    {
        $resource = 'horas-hombre';
        if ($request->method() === 'GET') {
            $filters = [];
            foreach (['fecha_inicio', 'fecha_fin'] as $key) {
                $value = $request->query($key);
                if ($value !== null && $value !== '') {
                    $filters[$key] = $value;
                }
            }
            if ($filters !== []) {
                $resource .= '?' . http_build_query($filters);
            }
        }

        $this->proxyApi($resource, 'horas hombre');
    }

    /**
     * Proxy del reporte de horas hombre para carga en SAP.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function horasHombreReporteSapApi(Request $request): void
    {
        $startDate = $request->query('fecha_inicio');
        $endDate = $request->query('fecha_fin');

        if (
            !$this->isValidDate($startDate)
            || !$this->isValidDate($endDate)
            || $startDate > $endDate
        ) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'Seleccione un periodo válido con fecha inicial y final.',
            ]);
            return;
        }

        $resource = 'horas-hombre-reporte?' . http_build_query([
            'reporte' => 'sap',
            'fecha_inicio' => $startDate,
            'fecha_fin' => $endDate,
        ]);

        $this->proxyApi($resource, 'reporte de horas hombre para SAP');
    }

    /**
     * Proxy CRUD para inspectores.
     */
    public function inspectoresApi(Request $request): void
    {
        $this->proxyApi('inspectores', 'inspectores');
    }

    /**
     * Proxy CRUD para los registros de horas de inspector.
     */
    public function horasInspectorApi(Request $request): void
    {
        $this->proxyApi('horas-inspector', 'horas de inspector');
    }

    /**
     * Guarda una foto de horas de inspector en el almacenamiento del frontend.
     */
    public function uploadHorasInspectorPhotoApi(Request $request): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $respond = static function (int $status, array $payload): void {
            http_response_code($status);
            echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        };

        if (strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? '')) !== 'POST') {
            $respond(405, ['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        if (!$this->hasValidOrigin()) {
            $respond(403, ['success' => false, 'message' => 'Solicitud no autorizada.']);
            return;
        }

        $hasApiToken = is_string($_SESSION['api_token'] ?? null)
            && trim($_SESSION['api_token']) !== '';
        $hasApiCookies = is_array($_SESSION['api_cookies'] ?? null)
            && array_filter(
                $_SESSION['api_cookies'],
                static fn (mixed $value): bool => is_string($value) && trim($value) !== ''
            ) !== [];
        if (!$hasApiToken && !$hasApiCookies) {
            $respond(401, ['success' => false, 'message' => 'La sesión expiró. Inicia sesión nuevamente.']);
            return;
        }

        $file = $_FILES['Foto'] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $message = is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_INI_SIZE
                ? 'La foto supera el límite de carga configurado en el servidor.'
                : 'Selecciona una foto válida.';
            $respond(422, ['success' => false, 'message' => $message]);
            return;
        }

        $temporaryFile = (string) ($file['tmp_name'] ?? '');
        $fileSize = (int) ($file['size'] ?? 0);
        if (
            $temporaryFile === ''
            || !is_uploaded_file($temporaryFile)
            || $fileSize <= 0
            || $fileSize > 10 * 1024 * 1024
        ) {
            $respond(422, ['success' => false, 'message' => 'La foto debe pesar máximo 10 MB.']);
            return;
        }

        $imageInfo = @getimagesize($temporaryFile);
        $mime = is_array($imageInfo) ? (string) ($imageInfo['mime'] ?? '') : '';
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($extensions[$mime])) {
            $respond(422, ['success' => false, 'message' => 'La foto debe ser JPG, PNG o WebP.']);
            return;
        }

        $directory = __DIR__ . '/../../uploads/inspector';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            $respond(500, ['success' => false, 'message' => 'No fue posible preparar la carpeta de fotos.']);
            return;
        }

        try {
            $fileName = 'horas-inspector-' . bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        } catch (\Throwable $error) {
            error_log('No fue posible generar el nombre de una foto de horas de inspector: ' . $error->getMessage());
            $respond(500, ['success' => false, 'message' => 'No fue posible guardar la foto.']);
            return;
        }

        $target = $directory . DIRECTORY_SEPARATOR . $fileName;
        if (!copy($temporaryFile, $target)) {
            if (is_file($target) && !unlink($target)) {
                error_log('No fue posible eliminar una foto incompleta: ' . $target);
            }
            error_log('No fue posible guardar una foto de horas de inspector en: ' . $target);
            $respond(500, ['success' => false, 'message' => 'No fue posible guardar la foto en el servidor.']);
            return;
        }

        $savedSize = filesize($target);
        if ($savedSize !== $fileSize) {
            if (!unlink($target)) {
                error_log('No fue posible eliminar una foto incompleta: ' . $target);
            }
            $respond(500, ['success' => false, 'message' => 'La foto guardada no coincide con el archivo recibido.']);
            return;
        }

        $originalName = basename((string) ($file['name'] ?? 'foto'));
        $originalName = mb_substr($originalName, 0, 255, 'UTF-8');

        $respond(201, [
            'success' => true,
            'foto' => [
                'RutaArchivo' => 'uploads/inspector/' . $fileName,
                'NombreOriginal' => $originalName,
                'TipoMime' => $mime,
                'TamanoBytes' => $fileSize,
            ],
        ]);
    }

    /**
     * Elimina del almacenamiento local una foto de horas de inspector.
     */
    public function deleteHorasInspectorPhotoApi(Request $request): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $respond = static function (int $status, array $payload): void {
            http_response_code($status);
            echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        };

        if ($request->method() !== 'POST') {
            $respond(405, ['success' => false, 'message' => 'Método no permitido.']);
            return;
        }
        if (!$this->hasValidOrigin()) {
            $respond(403, ['success' => false, 'message' => 'Solicitud no autorizada.']);
            return;
        }

        $hasApiToken = is_string($_SESSION['api_token'] ?? null)
            && trim($_SESSION['api_token']) !== '';
        $hasApiCookies = is_array($_SESSION['api_cookies'] ?? null)
            && array_filter(
                $_SESSION['api_cookies'],
                static fn (mixed $value): bool => is_string($value) && trim($value) !== ''
            ) !== [];
        if (!$hasApiToken && !$hasApiCookies) {
            $respond(401, ['success' => false, 'message' => 'La sesión expiró. Inicia sesión nuevamente.']);
            return;
        }

        $payload = json_decode((string) file_get_contents('php://input'), true);
        $route = is_array($payload) ? ($payload['RutaArchivo'] ?? '') : '';
        if (
            !is_string($route)
            || preg_match('/\Auploads\/inspector\/horas-inspector-[a-f0-9]{32}\.(?:jpg|png|webp)\z/i', $route) !== 1
        ) {
            $respond(422, ['success' => false, 'message' => 'La ruta de la foto no es válida.']);
            return;
        }

        $target = __DIR__ . '/../../uploads/inspector/' . basename($route);
        if (!is_file($target)) {
            $respond(200, ['success' => true, 'message' => 'La imagen ya no estaba en el servidor.']);
            return;
        }
        if (!unlink($target)) {
            error_log('No fue posible eliminar una foto de horas de inspector: ' . $target);
            $respond(500, ['success' => false, 'message' => 'No fue posible eliminar el archivo de la imagen.']);
            return;
        }

        $respond(200, ['success' => true, 'message' => 'Imagen eliminada del servidor.']);
    }

    /**
     * Proxy para registrar los metadatos de fotos en la API.
     */
    public function fotosHorasInspectorApi(Request $request): void
    {
        $this->proxyApi('fotos-horas-inspector', 'fotos de horas de inspector');
    }

    /**
     * Proxy para los reportes de horas de inspector.
     */
    public function horasInspectorReporteApi(Request $request): void
    {
        $this->proxyApi('horas-inspector-reporte', 'reporte de horas de inspector');
    }

	
	 /**
     * Envía por correo el informe de alertas diarias y su archivo Excel.
     */
    public function sendAlertasDiariasReportApi(Request $request): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $respond = static function (int $status, array $payload): void {
            http_response_code($status);
            echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        };

        if ($request->method() !== 'POST') {
            $respond(405, ['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        if (!$this->hasValidOrigin()) {
            $respond(403, ['success' => false, 'message' => 'Solicitud no autorizada.']);
            return;
        }

        $hasApiToken = is_string($_SESSION['api_token'] ?? null)
            && trim($_SESSION['api_token']) !== '';
        $hasApiCookies = is_array($_SESSION['api_cookies'] ?? null)
            && array_filter(
                $_SESSION['api_cookies'],
                static fn (mixed $value): bool => is_string($value) && trim($value) !== ''
            ) !== [];
        if (!$hasApiToken && !$hasApiCookies) {
            $respond(401, ['success' => false, 'message' => 'Inicia sesión para enviar el informe.']);
            return;
        }

        $maximumRequestSize = 8 * 1024 * 1024;
        if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $maximumRequestSize) {
            $respond(413, ['success' => false, 'message' => 'El archivo Excel supera el tamaño permitido.']);
            return;
        }

        $rawBody = file_get_contents('php://input', false, null, 0, $maximumRequestSize + 1);
        if ($rawBody === false || strlen($rawBody) > $maximumRequestSize) {
            $respond(413, ['success' => false, 'message' => 'La solicitud supera el tamaño permitido.']);
            return;
        }

        try {
            $payload = json_decode($rawBody, true, 32, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            $respond(400, ['success' => false, 'message' => 'Los datos del informe no tienen un formato válido.']);
            return;
        }

        if (!is_array($payload)) {
            $respond(400, ['success' => false, 'message' => 'Los datos del informe no tienen un formato válido.']);
            return;
        }

        $startDate = $payload['startDate'] ?? null;
        $endDate = $payload['endDate'] ?? null;
        if (
            !is_string($startDate)
            || !is_string($endDate)
            || !$this->isValidDate($startDate)
            || !$this->isValidDate($endDate)
            || $startDate > $endDate
        ) {
            $respond(422, ['success' => false, 'message' => 'El periodo del informe no es válido.']);
            return;
        }

        $recipients = static function (mixed $value, bool $required): array {
            if (!is_string($value)) {
                throw new \InvalidArgumentException('Revisa las direcciones de correo ingresadas.');
            }
            $addresses = array_values(array_filter(
                array_map('trim', preg_split('/[,;]+/', $value) ?: []),
                static fn (string $address): bool => $address !== ''
            ));
            if (($required && $addresses === []) || count($addresses) > 20) {
                throw new \InvalidArgumentException('Ingresa al menos un destinatario y no más de 20 por campo.');
            }
            foreach ($addresses as $address) {
                if (filter_var($address, FILTER_VALIDATE_EMAIL) === false) {
                    throw new \InvalidArgumentException('Una de las direcciones de correo no es válida.');
                }
            }

            return $addresses;
        };

        try {
            $to = $recipients($payload['to'] ?? null, true);
            $cc = $recipients($payload['cc'] ?? '', false);
            $bcc = $recipients($payload['bcc'] ?? '', false);
        } catch (\InvalidArgumentException $exception) {
            $respond(422, ['success' => false, 'message' => $exception->getMessage()]);
            return;
        }

        $subject = $payload['subject'] ?? null;
        $message = $payload['message'] ?? null;
        $encodedAttachment = $payload['attachment'] ?? null;
        if (
            !is_string($subject)
            || trim($subject) === ''
            || strlen($subject) > 200
            || preg_match('/[\r\n]/', $subject) === 1
            || !is_string($message)
            || trim($message) === ''
            || strlen($message) > 30000
            || !is_string($encodedAttachment)
            || strlen($encodedAttachment) > 7 * 1024 * 1024
        ) {
            $respond(422, ['success' => false, 'message' => 'Completa el asunto y el mensaje e incluye un archivo Excel válido.']);
            return;
        }

        $attachment = base64_decode($encodedAttachment, true);
        if (
            $attachment === false
            || strlen($attachment) > 5 * 1024 * 1024
            || !str_starts_with($attachment, "PK\x03\x04")
            || !str_contains($attachment, 'xl/workbook.xml')
            || !str_contains($attachment, '[Content_Types].xml')
        ) {
            $respond(422, ['success' => false, 'message' => 'El archivo adjunto no es un Excel válido o supera 5 MB.']);
            return;
        }

        $mailHost = trim((string) ($_ENV['MAIL_HOST'] ?? ''));
        $mailUsername = trim((string) ($_ENV['MAIL_USERNAME'] ?? ''));
        $mailPassword = (string) ($_ENV['MAIL_PASSWORD'] ?? '');
        $fromAddress = trim((string) ($_ENV['MAIL_FROM_ADDRESS'] ?? ''));
        $fromName = trim((string) ($_ENV['MAIL_FROM_NAME'] ?? 'Producción'));
        $mailPort = filter_var($_ENV['MAIL_PORT'] ?? null, FILTER_VALIDATE_INT);
        if (
            $mailHost === ''
            || $mailUsername === ''
            || $mailPassword === ''
            || filter_var($fromAddress, FILTER_VALIDATE_EMAIL) === false
            || $mailPort === false
            || $mailPort < 1
            || $mailPort > 65535
        ) {
            error_log('No se pudo enviar el informe de alertas: la configuración SMTP está incompleta.');
            $respond(503, ['success' => false, 'message' => 'El servicio de correo no está configurado correctamente.']);
            return;
        }

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $mailHost;
            $mail->SMTPAuth = true;
            $mail->Username = $mailUsername;
            $mail->Password = $mailPassword;
            $mail->Port = $mailPort;
            $mail->SMTPSecure = $mailPort === 465
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Timeout = 20;
            $mail->CharSet = PHPMailer::CHARSET_UTF8;
            $mail->setFrom($fromAddress, $fromName);
            foreach ($to as $address) {
                $mail->addAddress($address);
            }
            foreach ($cc as $address) {
                $mail->addCC($address);
            }
            foreach ($bcc as $address) {
                $mail->addBCC($address);
            }
            $mail->Subject = trim($subject);
            $mail->Body = trim($message);
            $mail->isHTML(false);
            $mail->addStringAttachment(
                $attachment,
                sprintf('Informe_horas_%s_%s.xlsx', $startDate, $endDate),
                PHPMailer::ENCODING_BASE64,
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            );
            $mail->send();

            $respond(200, ['success' => true, 'message' => 'El informe fue enviado correctamente.']);
        } catch (\Throwable $exception) {
            error_log('No se pudo enviar el informe de alertas: ' . $exception->getMessage());
            $respond(502, ['success' => false, 'message' => 'No fue posible enviar el correo. Verifica el servicio de correo e inténtalo nuevamente.']);
        }
    }
	
	
	
	
	

    private function isValidDate(?string $date): bool
    {
        if ($date === null || preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1) {
            return false;
        }

        [$year, $month, $day] = array_map('intval', explode('-', $date));

        return checkdate($month, $day, $year);
    }

    /**
     * Proxy para el recurso de horas máquina de la API.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function horasMaquinaApi(Request $request): void
    {
        $this->proxyApi('horas-maquina', 'horas máquina');
    }

    /**
     * Proxy para iniciar sesión mediante la API.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function authLoginApi(Request $request): void
    {
        $this->proxyApi('auth/login', 'autenticación');
    }

    /**
     * Proxy para consultar la información del usuario autenticado.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function authMeApi(Request $request): void
    {
        $this->proxyApi('auth/me', 'autenticación');
    }

    /**
     * Proxy explícito para renovar las cookies de autenticación.
     */
    public function authRefreshApi(Request $request): void
    {
        $this->proxyApi('auth/refresh', 'autenticación');
    }

    /**
     * Proxy para cerrar sesión mediante la API.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function authLogoutApi(Request $request): void
    {
        $this->proxyApi('auth/logout', 'cierre de sesión');
    }

    /**
     * Proxy para el recurso de empleados.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function empleadosApi(Request $request): void
    {
        $this->proxyApi('empleados', 'empleados');
    }

    /**
     * Proxy para el recurso de maquinaria.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function maquinariaApi(Request $request): void
    {
        $this->proxyApi('maquinaria', 'maquinaria');
    }

    /**
     * Proxy para el recurso de proyectos.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function proyectosApi(Request $request): void
    {
        $this->proxyApi('proyectos', 'proyectos');
    }

    /**
     * Proxy de solo lectura para el catálogo completo de proyectos.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function proyectosCatalogoApi(Request $request): void
    {
        $this->proxyApi('parametros?catalogo=proyectos', 'catálogo de proyectos');
    }

    /**
     * Proxy de solo lectura para el catálogo activo de proyectos.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function proyectosActivosCatalogoApi(Request $request): void
    {
        $this->proxyApi('parametros?catalogo=proyectos&estado=Activo', 'catálogo de proyectos activos');
    }

    /**
     * Proxy de solo lectura para el catálogo activo de empleados.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function empleadosCatalogoApi(Request $request): void
    {
        $this->proxyApi('parametros?catalogo=empleados&estado=Activo', 'catálogo de empleados');
    }

    /**
     * Proxy para el recurso de labores.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function laboresApi(Request $request): void
    {
        $this->proxyApi('labores', 'labores');
    }

    /**
     * Proxy para el recurso de usuarios.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function usuariosApi(Request $request): void
    {
        $this->proxyApi('usuarios', 'usuarios');
    }
    
    /**
     * Proxy para el recurso de cargos.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
    public function cargosApi(Request $request): void
    {
        $this->proxyApi('cargos', 'cargos');
    }

    /**
     * Proxy CRUD para el catálogo de novedades.
     */
    public function catalogoNovedadesApi(Request $request): void
    {
        $this->proxyApi('catalogo-novedades', 'catálogo de novedades');
    }

    /**
     * Proxy CRUD para el catálogo de actividades.
     */
    public function catalogoActividadesApi(Request $request): void
    {
        $this->proxyApi('catalogo-actividades', 'catálogo de actividades');
    }

    /**
     * Proxy CRUD para las actividades de inspector.
     */
    public function actividadesInspectorApi(Request $request): void
    {
        $this->proxyApi('actividades-inspector', 'actividades de inspector');
    }

    /**
     * Proxy CRUD para los horarios laborales.
     */
    public function horariosLaboralesApi(Request $request): void
    {
        $this->proxyApi('horarios-laborales', 'horarios laborales');
    }

    /**
     * Consulta los días festivos.
     */
    public function festivosApi(Request $request): void
    {
        $this->proxyApi('festivos', 'festivos');
    }

    /**
     * Proxy CRUD para los reportes de novedades.
     */
    public function novedadesApi(Request $request): void
    {
        $this->proxyApi('novedades', 'novedades');
    }

    /**
     * Procesa la carga de una imagen de perfil.
     *
     * La imagen:
     *
     * - Debe provenir de una solicitud con origen válido.
     * - Debe ser enviada mediante el campo "Imagen".
     * - Debe tener un tamaño máximo de 10 MB.
     * - Debe corresponder a uno de los formatos de imagen permitidos.
     * - Se almacena en uploads/perfiles.
     *
     * @param Request $request Objeto de solicitud de la aplicación.
     */
	 
	 
	 
/** ========================================================================================================================================*/



	 
	 
	 
      public function profileImageApi(Request $request): void
    {
    
	
	
	
	
	
	 if (strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'POST')) === 'GET') {
        $idEmpleado = trim((string) ($_GET['idEmpleado'] ?? ''));

        if ($idEmpleado === '' || preg_match('/^\d+$/', $idEmpleado) !== 1) {
            http_response_code(422);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'No fue posible identificar el empleado.',
            ]);
            return;
        }

        $directory = __DIR__ . '/../../uploads/perfiles';
        $files = [];

        if (is_dir($directory)) {
            foreach (['jpg', 'png', 'gif', 'webp', 'bmp'] as $extension) {
                $path = $directory . DIRECTORY_SEPARATOR . 'perfil-' . $idEmpleado . '.' . $extension;

                if (is_file($path)) {
                    $files[] = $path;
                }
            }

            // Compatibilidad con archivos antiguos con nombre aleatorio.
            if ($files === []) {
                $files = glob($directory . DIRECTORY_SEPARATOR . 'perfil-' . $idEmpleado . '-*') ?: [];
            }
        }

        $filePattern = '/^perfil-' . preg_quote($idEmpleado, '/') . '(?:-[a-f0-9]{16})?\.(jpg|png|gif|webp|bmp)$/i';

        $files = array_values(array_filter(
            $files,
            static function (string $path) use ($filePattern): bool {
                return is_file($path)
                    && preg_match($filePattern, basename($path)) === 1;
            }
        ));

        usort($files, static function (string $left, string $right): int {
            return filemtime($right) <=> filemtime($left);
        });

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => true,
            'imagen' => $files
                ? '/Produccion/uploads/perfiles/' . basename($files[0])
                : '',
        ]);
        return;
    }

    if (!$this->hasValidOrigin()) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'Solicitud no autorizada.',
        ]);
        return;
    }

    $idEmpleado = trim((string) ($_POST['idEmpleado'] ?? ''));

    if ($idEmpleado === '' || preg_match('/^\d+$/', $idEmpleado) !== 1) {
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'No fue posible identificar el empleado.',
        ]);
        return;
    }

    $file = $_FILES['Imagen'] ?? null;

    if (
        !is_array($file)
        || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
    ) {
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'Selecciona una imagen válida.',
        ]);
        return;
    }

    $temporaryFile = (string) ($file['tmp_name'] ?? '');
    $fileSize = (int) ($file['size'] ?? 0);

    if (
        $temporaryFile === ''
        || !is_uploaded_file($temporaryFile)
        || $fileSize <= 0
        || $fileSize > 10 * 1024 * 1024
    ) {
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'La imagen debe ser válida y pesar máximo 10 MB.',
        ]);
        return;
    }

    $imageInfo = @getimagesize($temporaryFile);
    $mime = is_array($imageInfo)
        ? (string) ($imageInfo['mime'] ?? '')
        : '';

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        'image/bmp' => 'bmp',
    ];

    if (!isset($extensions[$mime])) {
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'El archivo debe ser una imagen compatible.',
        ]);
        return;
    }

    $directory = __DIR__ . '/../../uploads/perfiles';

    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'No fue posible preparar la carpeta de imágenes.',
        ]);
        return;
    }

    $extension = $extensions[$mime];
    $fileName = 'perfil-' . $idEmpleado . '.' . $extension;
    $target = $directory . DIRECTORY_SEPARATOR . $fileName;

    // Copia el temporal al nombre fijo y comprueba que los bytes guardados coincidan.
    if (!@copy($temporaryFile, $target)) {
        error_log('No fue posible copiar la imagen de perfil a: ' . $target);
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'No fue posible guardar la imagen en el servidor.',
        ]);
        return;
    }

    $uploadedHash = @hash_file('sha256', $temporaryFile);
    $savedHash = @hash_file('sha256', $target);
    $savedSize = @filesize($target);

    if (
        !is_string($uploadedHash)
        || !is_string($savedHash)
        || !hash_equals($uploadedHash, $savedHash)
        || $savedSize !== $fileSize
    ) {
        error_log('La imagen de perfil guardada no coincide con el archivo recibido: ' . $target);
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'El archivo guardado no coincide con la imagen recibida.',
        ]);
        return;
    }

    // Elimina versiones anteriores del mismo empleado con otra extensión.
    foreach (['jpg', 'png', 'gif', 'webp', 'bmp'] as $oldExtension) {
        if ($oldExtension === $extension) {
            continue;
        }

        $oldFile = $directory . DIRECTORY_SEPARATOR . 'perfil-' . $idEmpleado . '.' . $oldExtension;

        if (is_file($oldFile) && !unlink($oldFile)) {
            error_log('No fue posible eliminar la imagen de perfil anterior: ' . $oldFile);
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'La imagen se guardó, pero no fue posible eliminar la versión anterior.',
            ]);
            return;
        }
    }

    // Elimina archivos antiguos del mismo empleado con nombre aleatorio.
    $legacyPattern = '/^perfil-' . preg_quote($idEmpleado, '/') . '-[a-f0-9]{16}\.(jpg|png|gif|webp|bmp)$/i';
    $legacyFiles = glob($directory . DIRECTORY_SEPARATOR . 'perfil-' . $idEmpleado . '-*') ?: [];

    foreach ($legacyFiles as $legacyFile) {
        if (
            is_file($legacyFile)
            && preg_match($legacyPattern, basename($legacyFile)) === 1
            && !unlink($legacyFile)
        ) {
            error_log('No fue posible eliminar la imagen de perfil anterior: ' . $legacyFile);
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'La imagen se guardó, pero no fue posible eliminar la versión anterior.',
            ]);
            return;
        }
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => true,
        'imagen' => '/Produccion/uploads/perfiles/' . $fileName,
    ]);
	
	
    }


/** ========================================================================================================================================*/



















    /**
     * Ejecuta una petición contra la API y actúa como intermediario
     * entre el frontend PHP y el backend API.
     *
     * Funcionalidades principales:
     *
     * - Obtiene el método HTTP.
     * - Valida el origen de solicitudes que modifican información.
     * - Envía el JWT almacenado en sesión.
     * - Envía las cookies almacenadas de la API.
     * - Mantiene la validación HTTPS.
     * - Permite configurar una CA personalizada.
     * - Procesa respuestas y códigos HTTP.
     * - Captura tokens JWT devueltos por la API.
     * - Propaga cookies de la API al navegador.
     * - Limpia token y cookies durante logout.
     *
     * @param string $resource Recurso o endpoint de la API.
     * @param string $label Nombre descriptivo del servicio.
     */
    private function proxyApi(string $resource, string $label): void
    {
        /*
         * Obtiene el método HTTP utilizado por la solicitud.
         */
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        /*
         * Las solicitudes que modifican información requieren
         * una validación del origen.
         *
         * GET no se incluye porque es una operación de consulta.
         */
        if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true) && !$this->hasValidOrigin()) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Solicitud no autorizada.']);
            return;
        }

        /*
         * Encabezados enviados a la API.
         */
        $headers = ['Accept: application/json', 'Content-Type: application/json'];

        /*
         * Si existe un JWT almacenado en la sesión,
         * se envía como Bearer Token.
         */
        if (!empty($_SESSION['api_token']) && is_string($_SESSION['api_token'])) {
            $headers[] = 'Authorization: Bearer ' . $_SESSION['api_token'];
        }

        /*
         * Obtiene el cuerpo original de la solicitud HTTP.
         */
        $body = file_get_contents('php://input');
		
		
		
		
		 /*
         * Configuracion del origen de los datos
         */
		
		
		if ($method === 'POST' && $resource === 'horas-hombre') {
            $requestData = is_string($body) && $body !== '' ? json_decode($body, true) : null;
            if (!is_array($requestData)) {
                http_response_code(400);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'Los datos del registro no son válidos.']);
                return;
            }

            $clientOrigin = $requestData['origen'] ?? [];
            $clientOrigin = is_array($clientOrigin) ? $clientOrigin : [];
            unset($requestData['origen'], $requestData['Origen']);

            $originValue = static function (array $origin, string $key): string {
                $value = $origin[$key] ?? null;
                if (!is_string($value) || trim($value) === '') {
                    return 'No identificado';
                }

                return mb_substr(trim($value), 0, 120, 'UTF-8');
            };
            $remoteAddress = $_SERVER['REMOTE_ADDR'] ?? '';
            $clientIp = is_string($remoteAddress) && filter_var($remoteAddress, FILTER_VALIDATE_IP)
                ? $remoteAddress
                : 'No disponible';

            $requestData['Origen'] = sprintf(
                'Dirección IP: %s; Dispositivo: %s; Sistema operativo: %s; Navegador: %s',
                $clientIp,
                $originValue($clientOrigin, 'dispositivo'),
                $originValue($clientOrigin, 'sistema_operativo'),
                $originValue($clientOrigin, 'navegador')
            );
            $encodedBody = json_encode($requestData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($encodedBody === false) {
                http_response_code(400);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'No fue posible procesar el origen del registro.']);
                return;
            }
            $body = $encodedBody;
        }
		
		
		 /*
         * =======================================================================================================
         */
		
		
		

        /*
         * Configuración de la solicitud HTTP que será enviada
         * desde PHP hacia la API.
         */
        $options = [
            'http' => [
                'method' => $method,
                'header' => implode("\r\n", $headers),
                'ignore_errors' => true,
                'timeout' => 15,
            ],
        ];

        /*
         * Para métodos diferentes de GET se envía el cuerpo
         * de la solicitud cuando existe.
         */
        if ($method !== 'GET' && $body !== false && $body !== '') {
            $options['http']['content'] = $body;
        }
 
        /*
         * Agregado para correccion de datos
         * Validacion para funcionamiento
         */ 
  

        if ($method === 'POST' && ($body === false || $body === '')) {
            $options['http']['content'] = '';
            $options['http']['header'] .= "\r\nContent-Length: 0";
        }


        /*
         * Obtiene la configuración que determina si se debe
         * verificar el certificado SSL/TLS de la API.
         */
        $verifySsl = filter_var($_ENV['API_VERIFY_SSL'] ?? true, FILTER_VALIDATE_BOOLEAN);

        /*
         * La aplicación rechaza expresamente una configuración
         * que desactive la validación SSL.
         */
        if (!$verifySsl) {
            error_log('API_VERIFY_SSL está deshabilitado; se rechazó una conexión insegura.');
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'La conexión segura con la API no está configurada.']);
            return;
        }

        /*
         * Configuración SSL para verificar:
         *
         * - El certificado.
         * - El nombre del servidor.
         * - No permitir certificados autofirmados.
         */
        $options['ssl'] = [
            'verify_peer' => true,
            'verify_peer_name' => true,
            'allow_self_signed' => false,
        ];

        /*
         * Permite especificar un archivo CA personalizado
         * mediante la variable de entorno API_CA_FILE.
         */
        $caFile = trim((string) ($_ENV['API_CA_FILE'] ?? ''));

        if ($caFile !== '') {
            /*
             * Verifica que el archivo de certificados exista
             * y pueda ser leído.
             */
            if (!is_file($caFile) || !is_readable($caFile)) {
                error_log('API_CA_FILE no existe o no se puede leer: ' . $caFile);
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'El certificado de confianza de la API no está disponible.',
                ]);
                return;
            }

            /*
             * Asigna el archivo CA a la configuración SSL.
             */
            $options['ssl']['cafile'] = $caFile;
        }

        /*
         * Obtiene las cookies de sesión que fueron recibidas
         * anteriormente desde la API.
         */
        $apiCookies = $_SESSION['api_cookies'] ?? [];

        if (is_array($apiCookies) && $apiCookies !== []) {
            $cookieHeader = [];

            /*
             * Convierte las cookies almacenadas en sesión
             * al formato utilizado por el encabezado Cookie.
             */
            foreach ($apiCookies as $name => $value) {
                if (is_string($name) && is_string($value)) {
                    $cookieHeader[] = $name . '=' . $value;
                }
            }

            /*
             * Si existen cookies válidas, las agrega a la solicitud.
             */
            if ($cookieHeader !== []) {
                $options['http']['header'] .= "\r\nCookie: " . implode('; ', $cookieHeader);
            }
        }

        /*
         * Obtiene la URL base de la API desde las variables
         * de entorno y elimina una posible barra final.
         */
        $apiBaseUrl = rtrim((string) ($_ENV['API_BASE_URL'] ?? ''), '/');

        /*
         * La aplicación no puede continuar si la URL base
         * de la API no está configurada.
         */
        if ($apiBaseUrl === '') {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'API_BASE_URL no está configurada.']);
            return;
        }

        $apiHost = trim((string) parse_url($apiBaseUrl, PHP_URL_HOST), '[]');
        if (filter_var($apiHost, FILTER_VALIDATE_IP) !== false) {
            $options['ssl']['SNI_enabled'] = false;
        }

        /*
         * Variable utilizada para capturar advertencias generadas
         * durante la conexión con la API.
         */
        $warning = null;

        /*
         * Ejecuta una solicitud y conserva los encabezados de respuesta para
         * poder detectar expiración y capturar las cookies Set-Cookie.
         */
        $execute = static function (array $requestOptions) use ($apiBaseUrl, &$warning): array {
            $warning = null;
            set_error_handler(static function (int $severity, string $message) use (&$warning): bool {
                $warning = $message;
                return true;
            });
            try {
                $result = file_get_contents(
                    $apiBaseUrl . '/' . $requestOptions['resource'],
                    false,
                    stream_context_create($requestOptions['options'])
                );
                return [$result, $http_response_header ?? [], $warning];
            } finally {
                restore_error_handler();
            }
        };

        /*
         * Conserva los parámetros de consulta enviados por el navegador.
         * Son necesarios para filtros como fecha_inicio y fecha_fin.
         */
        if ($method === 'GET' && !empty($_SERVER['QUERY_STRING'])) {
            $resource .= (str_contains($resource, '?') ? '&' : '?') . $_SERVER['QUERY_STRING'];
        }

        $request = ['resource' => $resource, 'options' => $options];
        [$response, $responseHeaders, $warning] = $execute($request);

        $status = $responseHeaders[0] ?? '';
        $isUnauthorized = preg_match('/\s401\s/', $status) === 1;
        $isRefreshable = !in_array($resource, ['auth/login', 'auth/refresh', 'auth/logout'], true);

        /*
         * Una respuesta 401 intenta renovar una sola vez usando únicamente
         * las cookies almacenadas; después se repite la solicitud original
         * como máximo una vez.
         */
        if ($isUnauthorized && $isRefreshable) {
            $refreshOptions = ['resource' => 'auth/refresh', 'options' => $options];
            $refreshOptions['options']['http']['method'] = 'POST';
	    /*
         *Agregado headers
         */
			$refreshOptions['options']['http']['content'] = '';
            $refreshHeaders = [
                'Accept: application/json',
                'Content-Type: application/json',
                'Content-Length: 0',
            ];
			
		/*
         *Agregado headers End  con filas 941 a 944
         */	
			
			
            $refreshCookies = $this->buildApiCookieHeader();
            if ($refreshCookies !== '') {
                $refreshHeaders[] = 'Cookie: ' . $refreshCookies;
            }
            $refreshOptions['options']['http']['header'] = implode("\r\n", $refreshHeaders);

            [$refreshResponse, $refreshResponseHeaders] = $execute($refreshOptions);
            $refreshStatus = $refreshResponseHeaders[0] ?? '';
            $refreshPayload = json_decode((string) $refreshResponse, true);
            $refreshSucceeded = preg_match('/\s2\d{2}\s/', $refreshStatus) === 1
                && $this->isSuccessfulResponse($refreshResponseHeaders, $refreshPayload);

            if ($refreshSucceeded) {
                $this->captureApiCookies($refreshResponseHeaders, 'auth/refresh', true);
                $refreshToken = $this->findApiToken($refreshPayload)
                    ?? $this->findAuthorizationToken($refreshResponseHeaders);
                if ($refreshToken !== null) {
                    $_SESSION['api_token'] = $refreshToken;
                }
                $retryHeaders = ['Accept: application/json', 'Content-Type: application/json'];
                if (!empty($_SESSION['api_token']) && is_string($_SESSION['api_token'])) {
                    $retryHeaders[] = 'Authorization: Bearer ' . $_SESSION['api_token'];
                }
                $retryCookies = $this->buildApiCookieHeader();
                if ($retryCookies !== '') {
                    $retryHeaders[] = 'Cookie: ' . $retryCookies;
                }
                $request['options']['http']['header'] = implode("\r\n", $retryHeaders);
                [$response, $responseHeaders, $warning] = $execute($request);
            } else {
                unset($_SESSION['api_cookies'], $_SESSION['api_token']);
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                echo is_string($response) && $response !== ''
                    ? $response
                    : json_encode(['success' => false, 'message' => 'La sesión expiró.']);
                return;
            }
        }

        /*
         * Si la solicitud no pudo ejecutarse, devuelve un error 502.
         */
        if ($response === false) {
            http_response_code(502);
            header('Content-Type: application/json; charset=utf-8');

            /*
             * Mensaje general para el servicio que falló.
             */
            $message = 'No fue posible consultar el servicio de ' . $label . '.';

            /*
             * Agrega información específica cuando el problema
             * corresponde a la validación del certificado.
             */
            if (is_string($warning) && stripos($warning, 'certificate verify failed') !== false) {
                $message .= ' El certificado HTTPS de la API no es de confianza para este servidor.';
            }

            /*
             * El detalle técnico solamente se devuelve
             * cuando APP_DEBUG está habilitado.
             */
            echo json_encode([
                'success' => false,
                'message' => $message,
                'detail' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN) ? $warning : null,
            ]);

            return;
        }

        /*
         * Obtiene los encabezados recibidos desde la API.
         */
        /*
         * Intenta convertir la respuesta JSON en un array PHP.
         */
        $payload = json_decode($response, true);

        /*
         * Busca un JWT dentro del cuerpo de la respuesta.
         *
         * Si no lo encuentra, intenta obtenerlo desde
         * un encabezado Authorization.
         */
        $apiToken = $this->findApiToken($payload) ?? $this->findAuthorizationToken($responseHeaders);

        /*
         * Si se encontró un token, se almacena en la sesión.
         */
        if ($apiToken !== null) {
            /*
             * En un login exitoso se regenera el ID de sesión
             * para evitar reutilizar el identificador anterior.
             */
            if ($resource === 'auth/login' && $this->isSuccessfulResponse($responseHeaders, $payload)) {
                session_regenerate_id(true);
            }

            $_SESSION['api_token'] = $apiToken;
        }

        /*
         * Obtiene el código HTTP de la respuesta.
         */
        $status = $responseHeaders[0] ?? '';

        /*
         * Si encuentra un código HTTP válido, lo devuelve
         * al navegador.
         */
        if (preg_match('/\s(\d{3})\s/', $status, $matches)) {
            http_response_code((int) $matches[1]);
        }

        /*
         * Procesa las cookies Set-Cookie devueltas por la API.
         */
        $this->captureApiCookies($responseHeaders, $resource, true);

        /*
         * En logout se eliminan las credenciales almacenadas
         * en la sesión PHP.
         */
        if (str_ends_with($resource, 'logout')) {
            unset($_SESSION['api_cookies']);
            unset($_SESSION['api_token']);
        }

        /*
         * Indica que la respuesta enviada al navegador
         * corresponde a JSON.
         */
        header('Content-Type: application/json; charset=utf-8');

        /*
         * Devuelve al frontend exactamente la respuesta
         * recibida desde la API.
         */
        echo $response;
    }

    /**
     * Construye el encabezado Cookie para las credenciales almacenadas.
     */
    private function buildApiCookieHeader(): string
    {
        $cookies = $_SESSION['api_cookies'] ?? [];
        if (!is_array($cookies)) {
            return '';
        }

        $pairs = [];
        foreach ($cookies as $name => $value) {
            if (is_string($name) && is_string($value)) {
                $pairs[] = $name . '=' . $value;
            }
        }

        return implode('; ', $pairs);
    }

    /**
     * Guarda y propaga las cookies emitidas por la API.
     */
    private function captureApiCookies(array $responseHeaders, string $resource, bool $forward): void
    {
        if (!isset($_SESSION['api_cookies']) || !is_array($_SESSION['api_cookies'])) {
            $_SESSION['api_cookies'] = [];
        }

        foreach ($responseHeaders as $responseHeader) {
            if (stripos($responseHeader, 'Set-Cookie:') !== 0) {
                continue;
            }

            $cookie = trim(substr($responseHeader, strlen('Set-Cookie:')));
            $parts = explode(';', $cookie);
            $pair = explode('=', trim($parts[0]), 2);
            $name = $pair[0] ?? '';

            if (count($pair) === 2 && $name !== '') {
                if (str_ends_with($resource, 'logout')) {
                    unset($_SESSION['api_cookies'][$name]);
                } else {
                    $_SESSION['api_cookies'][$name] = $pair[1];
                }
            }

            if (!$forward) {
                continue;
            }

            $cookie = preg_replace('/;\s*Domain=[^;]*/i', '', $cookie) ?? $cookie;
            /*
             * Las cookies __Host- deben conservar Path=/ y Secure para que
             * el navegador las acepte conforme a sus reglas especiales.
             */
            if (!str_starts_with($name, '__Host-')) {
                $cookie = preg_replace('/;\s*Path=[^;]*/i', '; Path=/', $cookie) ?? $cookie;
                if (stripos($cookie, 'Path=') === false) {
                    $cookie .= '; Path=/';
                }
            }

            if ((empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off')
                && !str_starts_with($name, '__Host-')) {
                $cookie = preg_replace('/;\s*Secure\b/i', '', $cookie) ?? $cookie;
            }
            header('Set-Cookie: ' . $cookie, false);
        }
    }

    /**
     * Valida que el origen de la solicitud corresponda
     * con el host actual de la aplicación.
     *
     * Si no existe el encabezado Origin, se considera válido.
     *
     * @return bool True cuando el origen es válido.
     */
    private function hasValidOrigin(): bool
    {
        /*
         * Obtiene el encabezado Origin enviado por el navegador.
         */
        $origin = trim((string) ($_SERVER['HTTP_ORIGIN'] ?? ''));

        /*
         * Algunas solicitudes no incluyen Origin.
         */
        if ($origin === '') {
            return true;
        }

        /*
         * Analiza la URL recibida en Origin.
         */
        $originParts = parse_url($origin);

        /*
         * Obtiene el host del origen.
         */
        $host = strtolower((string) ($originParts['host'] ?? ''));

        /*
         * Obtiene el host que está atendiendo actualmente
         * la solicitud.
         */
        $expectedHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));

        /*
         * Si alguno de los hosts no está disponible,
         * la validación falla.
         */
        if ($host === '' || $expectedHost === '') {
            return false;
        }

        /*
         * Obtiene el puerto utilizado por el origen.
         *
         * Si no se especifica, utiliza 443 para HTTPS
         * y 80 para HTTP.
         */
        $originPort = $originParts['port'] ?? (($originParts['scheme'] ?? '') === 'https' ? 443 : 80);

        /*
         * Separa el host actual de su puerto.
         */
        $hostParts = explode(':', $expectedHost, 2);

        /*
         * Obtiene el puerto esperado.
         */
        $expectedPort = isset($hostParts[1])
            ? (int) $hostParts[1]
            : (($originParts['scheme'] ?? '') === 'https' ? 443 : 80);

        /*
         * Compara:
         *
         * - Host del Origin.
         * - Host esperado.
         * - Puerto del Origin.
         * - Puerto esperado.
         */
        return hash_equals($hostParts[0], $host) && $originPort === $expectedPort;
    }

    /**
     * Determina si una respuesta de la API fue exitosa.
     *
     * Primero verifica que el código HTTP pertenezca
     * a la familia 2xx.
     *
     * Después revisa el campo "success" cuando existe.
     *
     * @param array $headers Encabezados recibidos desde la API.
     * @param mixed $payload Respuesta JSON convertida a PHP.
     *
     * @return bool True si la respuesta se considera exitosa.
     */
    private function isSuccessfulResponse(array $headers, mixed $payload): bool
    {
        /*
         * Obtiene la primera cabecera HTTP, que contiene
         * normalmente el código de estado.
         */
        $status = $headers[0] ?? '';

        /*
         * Solamente considera exitosos los códigos 2xx.
         */
        if (!preg_match('/\s(2\d{2})\s/', $status, $matches)) {
            return false;
        }

        /*
         * Si no existe "success", o no es false,
         * la respuesta se considera exitosa.
         */
        return !is_array($payload) || !isset($payload['success']) || $payload['success'] !== false;
    }

    /**
     * Busca un token JWT dentro de la respuesta de la API.
     *
     * Busca inicialmente diferentes nombres habituales:
     *
     * - token
     * - access_token
     * - accessToken
     * - jwt
     *
     * También soporta Authorization: Bearer ...
     * y búsquedas recursivas dentro de:
     *
     * - data
     * - usuario
     * - user
     * - result
     *
     * @param mixed $payload Respuesta procesada de la API.
     *
     * @return string|null Token encontrado o null.
     */
    private function findApiToken(mixed $payload): ?string
    {
        /*
         * Si la respuesta no es un array,
         * no hay token que buscar.
         */
        if (!is_array($payload)) {
            return null;
        }

        /*
         * Busca nombres comunes utilizados para representar
         * un token JWT.
         */
        foreach (['token', 'access_token', 'accessToken', 'jwt'] as $key) {
            if (isset($payload[$key]) && is_string($payload[$key]) && trim($payload[$key]) !== '') {
                return trim($payload[$key]);
            }
        }

        /*
         * Busca un token dentro de un campo Authorization.
         *
         * Se espera el formato:
         * Bearer TOKEN
         */
        foreach (['authorization', 'Authorization'] as $key) {
            if (isset($payload[$key]) && is_string($payload[$key])) {
                $authorization = trim($payload[$key]);

                if (preg_match('/^Bearer\s+(.+)$/i', $authorization, $matches) === 1) {
                    return trim($matches[1]);
                }
            }
        }

        /*
         * Busca recursivamente el token dentro de diferentes
         * estructuras habituales de respuesta.
         */
        foreach (['data', 'usuario', 'user', 'result'] as $key) {
            $token = $this->findApiToken($payload[$key] ?? null);

            if ($token !== null) {
                return $token;
            }
        }

        /*
         * No se encontró ningún token.
         */
        return null;
    }

    /**
     * Busca un JWT dentro de los encabezados HTTP.
     *
     * Específicamente busca:
     *
     * Authorization: Bearer TOKEN
     *
     * @param array<int, string> $headers Encabezados HTTP.
     *
     * @return string|null Token encontrado o null.
     */
    private function findAuthorizationToken(array $headers): ?string
    {
        /*
         * Recorre todos los encabezados recibidos.
         */
        foreach ($headers as $header) {
            /*
             * Ignora cualquier encabezado que no sea Authorization.
             */
            if (stripos($header, 'Authorization:') !== 0) {
                continue;
            }

            /*
             * Obtiene el contenido después de Authorization:.
             */
            $authorization = trim(substr($header, strlen('Authorization:')));

            /*
             * Comprueba que tenga el formato Bearer TOKEN.
             */
            if (preg_match('/^Bearer\s+(.+)$/i', $authorization, $matches) === 1) {
                return trim($matches[1]);
            }
        }

        /*
         * No se encontró un token Authorization.
         */
        return null;
    }
}
