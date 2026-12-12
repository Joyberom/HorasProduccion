<?php

declare(strict_types=1);

/**
 * Punto de entrada principal de la aplicación.
 *
 * Responsabilidades:
 * - Cargar la configuración e inicialización de la aplicación.
 * - Registrar las rutas disponibles.
 * - Asociar métodos HTTP con acciones del controlador.
 * - Gestionar rutas inexistentes.
 * - Centralizar el manejo de excepciones no controladas.
 *
 * El archivo actúa como Front Controller dentro de la arquitectura
 * de la aplicación, delegando el procesamiento de las solicitudes
 * al sistema de enrutamiento y a PageController.
 */

require_once __DIR__ . '/bootstrap.php';

use App\Controllers\PageController;
use App\Core\Router;

$router = new Router();

/**
 * --------------------------------------------------------------------------
 * Ruta raíz
 * --------------------------------------------------------------------------
 *
 * Redirige la URL raíz hacia el dashboard principal.
 *
 * Se utiliza una redirección HTTP en lugar de procesar directamente
 * el dashboard, manteniendo una única ruta de acceso para esta sección.
 */
$router->get('/', static function (): never {
    header('Location: /Produccion/dashboard');
    exit;
});

/**
 * --------------------------------------------------------------------------
 * Autenticación
 * --------------------------------------------------------------------------
 *
 * Endpoints relacionados con la autenticación y la sesión del usuario.
 *
 * GET  /login          -> Interfaz de inicio de sesión.
 * GET  /api/auth/me    -> Información del usuario autenticado.
 * POST /api/auth/login -> Autenticación de usuario.
 * POST /api/auth/refresh -> Renovación de cookies de autenticación.
 * POST /api/auth/logout -> Cierre de sesión.
 *
 * Los endpoints de autenticación utilizan métodos HTTP de acuerdo
 * con la naturaleza de cada operación.
 */

/*Login */
$router->get('/login', [PageController::class, 'login']);
$router->get('/api/auth/me', [PageController::class, 'authMeApi']);
$router->post('/api/auth/login', [PageController::class, 'authLoginApi']);
$router->post('/api/auth/refresh', [PageController::class, 'authRefreshApi']);
$router->post('/api/auth/logout', [PageController::class, 'authLogoutApi']);

/**
 * --------------------------------------------------------------------------
 * Dashboard
 * --------------------------------------------------------------------------
 *
 * Página principal de la aplicación después de la autenticación.
 */
$router->get('/dashboard', [PageController::class, 'dashboard']);

/**
 * --------------------------------------------------------------------------
 * Horas Hombre
 * --------------------------------------------------------------------------
 *
 * Gestiona las operaciones CRUD relacionadas con los registros
 * de horas hombre.
 *
 * GET    -> Consulta registros.
 * POST   -> Crea registros.
 * PUT    -> Actualiza registros.
 * DELETE -> Elimina registros.
 *
 * La interfaz web se mantiene separada del endpoint API.
 */

/* Horas Hombre*/
$router->get('/horas-hombre', [PageController::class, 'horasHombre']);
$router->get('/api/horas-hombre', [PageController::class, 'horasHombreApi']);
$router->post('/api/horas-hombre', [PageController::class, 'horasHombreApi']);
$router->put('/api/horas-hombre', [PageController::class, 'horasHombreApi']);
$router->delete('/api/horas-hombre', [PageController::class, 'horasHombreApi']);
$router->get('/api/horas-hombre-reporte-sap', [PageController::class, 'horasHombreReporteSapApi']);
$router->post('/api/alertas-diarias/enviar', [PageController::class, 'sendAlertasDiariasReportApi']);

/**
 * --------------------------------------------------------------------------
 * Horas de inspector
 * --------------------------------------------------------------------------
 */
$router->get('/api/inspectores', [PageController::class, 'inspectoresApi']);
$router->post('/api/inspectores', [PageController::class, 'inspectoresApi']);
$router->put('/api/inspectores', [PageController::class, 'inspectoresApi']);
$router->delete('/api/inspectores', [PageController::class, 'inspectoresApi']);
$router->get('/api/horas-inspector', [PageController::class, 'horasInspectorApi']);
$router->post('/api/horas-inspector', [PageController::class, 'horasInspectorApi']);
$router->put('/api/horas-inspector', [PageController::class, 'horasInspectorApi']);
$router->delete('/api/horas-inspector', [PageController::class, 'horasInspectorApi']);
$router->get('/api/horas-inspector-reporte', [PageController::class, 'horasInspectorReporteApi']);
$router->post('/api/horas-inspector/foto', [PageController::class, 'uploadHorasInspectorPhotoApi']);
$router->post('/api/horas-inspector/foto/eliminar', [PageController::class, 'deleteHorasInspectorPhotoApi']);
$router->get('/api/fotos-horas-inspector', [PageController::class, 'fotosHorasInspectorApi']);
$router->post('/api/fotos-horas-inspector', [PageController::class, 'fotosHorasInspectorApi']);
$router->delete('/api/fotos-horas-inspector', [PageController::class, 'fotosHorasInspectorApi']);

/**
 * --------------------------------------------------------------------------
 * Horas Máquina
 * --------------------------------------------------------------------------
 *
 * Endpoints CRUD para la gestión de horas asociadas a maquinaria.
 */

/* Horas Máquina */
$router->get('/api/horas-maquina', [PageController::class, 'horasMaquinaApi']);
$router->post('/api/horas-maquina', [PageController::class, 'horasMaquinaApi']);
$router->put('/api/horas-maquina', [PageController::class, 'horasMaquinaApi']);
$router->delete('/api/horas-maquina', [PageController::class, 'horasMaquinaApi']);

/**
 * --------------------------------------------------------------------------
 * Empleados
 * --------------------------------------------------------------------------
 *
 * Endpoints CRUD para la administración de empleados.
 */

/* Empleados */
$router->get('/api/empleados', [PageController::class, 'empleadosApi']);
$router->post('/api/empleados', [PageController::class, 'empleadosApi']);
$router->put('/api/empleados', [PageController::class, 'empleadosApi']);
$router->delete('/api/empleados', [PageController::class, 'empleadosApi']);

/**
 * --------------------------------------------------------------------------
 * Maquinaria
 * --------------------------------------------------------------------------
 *
 * Endpoints CRUD para la administración del catálogo de maquinaria.
 */

/* Maquinaria */
$router->get('/api/maquinaria', [PageController::class, 'maquinariaApi']);
$router->post('/api/maquinaria', [PageController::class, 'maquinariaApi']);
$router->put('/api/maquinaria', [PageController::class, 'maquinariaApi']);
$router->delete('/api/maquinaria', [PageController::class, 'maquinariaApi']);

/**
 * --------------------------------------------------------------------------
 * Proyectos
 * --------------------------------------------------------------------------
 *
 * Endpoints CRUD para la administración de proyectos.
 *
 * La misma acción del controlador recibe las diferentes operaciones
 * HTTP y determina el comportamiento correspondiente.
 */

/* Proyectos */
$router->get('/api/proyectos', [PageController::class, 'proyectosApi']);
$router->post('/api/proyectos', [PageController::class, 'proyectosApi']);
$router->put('/api/proyectos', [PageController::class, 'proyectosApi']);
$router->delete('/api/proyectos', [PageController::class, 'proyectosApi']);
$router->get('/api/parametros/proyectos', [PageController::class, 'proyectosCatalogoApi']);
$router->get('/api/parametros/proyectos-activos', [PageController::class, 'proyectosActivosCatalogoApi']);
$router->get('/api/parametros/empleados', [PageController::class, 'empleadosCatalogoApi']);

/**
 * --------------------------------------------------------------------------
 * Labores
 * --------------------------------------------------------------------------
 *
 * Endpoints CRUD para la administración del catálogo de labores.
 */

/*Labores */
$router->get('/api/labores', [PageController::class, 'laboresApi']);
$router->post('/api/labores', [PageController::class, 'laboresApi']);
$router->put('/api/labores', [PageController::class, 'laboresApi']);
$router->delete('/api/labores', [PageController::class, 'laboresApi']);

/**
 * --------------------------------------------------------------------------
 * Usuarios
 * --------------------------------------------------------------------------
 *
 * Endpoints CRUD para la administración de usuarios del sistema.
 */

/* Usuarios */
$router->get('/api/usuarios', [PageController::class, 'usuariosApi']);
$router->post('/api/usuarios', [PageController::class, 'usuariosApi']);
$router->put('/api/usuarios', [PageController::class, 'usuariosApi']);
$router->delete('/api/usuarios', [PageController::class, 'usuariosApi']);

/**
 * --------------------------------------------------------------------------
 * Cargos
 * --------------------------------------------------------------------------
 *
 * Endpoints CRUD para la administración del catálogo de cargos.
 */

/* Cargos */
$router->get('/api/cargos', [PageController::class, 'cargosApi']);
$router->post('/api/cargos', [PageController::class, 'cargosApi']);
$router->put('/api/cargos', [PageController::class, 'cargosApi']);
$router->delete('/api/cargos', [PageController::class, 'cargosApi']);

/**
 * --------------------------------------------------------------------------
 * Novedades, horarios laborales y reportes de novedades
 * --------------------------------------------------------------------------
 */
$router->get('/api/catalogo-novedades', [PageController::class, 'catalogoNovedadesApi']);
$router->post('/api/catalogo-novedades', [PageController::class, 'catalogoNovedadesApi']);
$router->put('/api/catalogo-novedades', [PageController::class, 'catalogoNovedadesApi']);
$router->delete('/api/catalogo-novedades', [PageController::class, 'catalogoNovedadesApi']);
$router->get('/api/catalogo-actividades', [PageController::class, 'catalogoActividadesApi']);
$router->post('/api/catalogo-actividades', [PageController::class, 'catalogoActividadesApi']);
$router->put('/api/catalogo-actividades', [PageController::class, 'catalogoActividadesApi']);
$router->delete('/api/catalogo-actividades', [PageController::class, 'catalogoActividadesApi']);
$router->get('/api/actividades-inspector', [PageController::class, 'actividadesInspectorApi']);
$router->post('/api/actividades-inspector', [PageController::class, 'actividadesInspectorApi']);
$router->put('/api/actividades-inspector', [PageController::class, 'actividadesInspectorApi']);
$router->delete('/api/actividades-inspector', [PageController::class, 'actividadesInspectorApi']);
$router->get('/api/horarios-laborales', [PageController::class, 'horariosLaboralesApi']);
$router->post('/api/horarios-laborales', [PageController::class, 'horariosLaboralesApi']);
$router->put('/api/horarios-laborales', [PageController::class, 'horariosLaboralesApi']);
$router->delete('/api/horarios-laborales', [PageController::class, 'horariosLaboralesApi']);
$router->get('/api/festivos', [PageController::class, 'festivosApi']);
$router->post('/api/festivos', [PageController::class, 'festivosApi']);
$router->put('/api/festivos', [PageController::class, 'festivosApi']);
$router->delete('/api/festivos', [PageController::class, 'festivosApi']);
$router->get('/api/novedades', [PageController::class, 'novedadesApi']);
$router->post('/api/novedades', [PageController::class, 'novedadesApi']);
$router->put('/api/novedades', [PageController::class, 'novedadesApi']);
$router->delete('/api/novedades', [PageController::class, 'novedadesApi']);

/**
 * --------------------------------------------------------------------------
 * Imagen de Perfil
 * --------------------------------------------------------------------------
 *
 * Endpoint utilizado para registrar o actualizar la imagen de perfil
 * asociada al usuario.
 *
 * POST se utiliza debido a que la operación implica el envío de datos
 * hacia el servidor.
 */

/* Imagen de Perfil */
$router->get('/api/profile-image', [PageController::class, 'profileImageApi']);
$router->post('/api/profile-image', [PageController::class, 'profileImageApi']);

/**
 * --------------------------------------------------------------------------
 * Manejo de rutas no encontradas
 * --------------------------------------------------------------------------
 *
 * Define el comportamiento global para solicitudes cuyo endpoint
 * no se encuentre registrado en el Router.
 *
 * Se diferencia entre:
 *
 * 1. Solicitudes web:
 *    Se muestra la página personalizada de recurso no encontrado.
 *
 * 2. Solicitudes API:
 *    Se devuelve una respuesta JSON con HTTP 404.
 *
 * Esta separación permite mantener respuestas apropiadas para cada
 * tipo de consumidor.
 */
$router->setNotFound(static function (\App\Core\Request $request): void {

    /**
     * Las rutas que no pertenecen a la API utilizan el controlador
     * para mostrar la página personalizada de "No encontrado".
     */
    if (!str_starts_with($request->path(), '/api/')) {
        (new PageController())->dashboardNotFound($request);
        return;
    }

    /**
     * Las rutas API inexistentes responden utilizando el código
     * HTTP estándar 404 Not Found.
     */
    http_response_code(404);

    /**
     * Se establece explícitamente el tipo de contenido para que
     * los clientes API interpreten correctamente la respuesta.
     */
    header('Content-Type: application/json; charset=utf-8');

    /**
     * Estructura estándar de respuesta para un endpoint inexistente.
     */
    echo json_encode([
        'success' => false,
        'message' => 'Endpoint no encontrado',
    ]);
});

/**
 * --------------------------------------------------------------------------
 * Despacho de la solicitud
 * --------------------------------------------------------------------------
 *
 * Ejecuta el Router utilizando:
 *
 * - REQUEST_METHOD: método HTTP utilizado por el cliente.
 * - REQUEST_URI: URI solicitada.
 *
 * Se utilizan valores predeterminados para evitar errores cuando
 * las variables de servidor no estén disponibles.
 *
 * Toda la ejecución se encuentra dentro de un bloque try/catch para
 * evitar que una excepción no controlada exponga información técnica
 * directamente al usuario.
 */
try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $exception) {

    /**
     * Registra la excepción completa en el log del servidor.
     *
     * El registro permite realizar diagnóstico sin exponer detalles
     * internos de la aplicación al cliente.
     */
    error_log((string) $exception);

    /**
     * Error interno del servidor.
     */
    http_response_code(500);

    /**
     * Durante desarrollo puede habilitarse APP_DEBUG para mostrar
     * información adicional del error.
     *
     * En producción, APP_DEBUG debe permanecer deshabilitado para
     * evitar revelar información sensible de la aplicación.
     */
    if (filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
        echo '<h1>Error interno</h1><pre>' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        echo '<h1>Error interno del servidor</h1>';
    }
}
