<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../Config/Cors.php';
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../Config/ConfigDb.php';
require_once __DIR__ . '/../Config/TokenManager.php';
require_once __DIR__ . '/../Config/AuthMiddleware.php';
require_once __DIR__ . '/../Controller/API/Auth/AuthController.php';
require_once __DIR__ . '/../Models/API/ModelUsuarios.php';
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
$route = trim(str_replace($base, '', $uri), '/');

/*
|--------------------------------------------------------------------------
| LOGIN (pública)
|--------------------------------------------------------------------------
*/
if ($route === 'auth/login' && $method === 'POST') {
    AuthController::login();
    exit;
}

/*
|--------------------------------------------------------------------------
| REFRESH (pública: usa exclusivamente el refresh token)
|--------------------------------------------------------------------------
*/
if ($route === 'auth/refresh' && $method === 'POST') {
    AuthController::refresh();
    exit;
}

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
if ($route === 'auth/logout' && $method === 'POST') {
    AuthController::logout();
    exit;
}

/*
|--------------------------------------------------------------------------
| AUTH/ME 
|--------------------------------------------------------------------------
*/
if ($route === 'auth/me' && $method === 'GET') {
    $identidad = AuthMiddleware::autenticar();
    $usuario = (new ModelUsuarios())->mdlObtenerUsuarioPorId((int) $identidad['idUsuario']);

    if (!$usuario) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Usuario no encontrado',
        ]);
        exit;
    }

    // Mantener el contrato histórico del frontend y agregar las fechas actuales.
    $usuarioRespuesta = [
        'idUsuario'  => $usuario['idUsuario'],
        'usuario'    => $usuario['Usuario'],
        'nombre'     => $usuario['Nombre'],
        'rol'        => $usuario['Rol'],
        'Imagen'     => $usuario['Imagen'],
        'idEmpleado' => $usuario['idEmpleado'],
        'Fecha_F1'   => $usuario['Fecha_F1'],
        'Fecha_F2'   => $usuario['Fecha_F2'],
    ];

    echo json_encode([
        'success' => true,
        'usuario' => $usuarioRespuesta,
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| MAQUINARIA 
|--------------------------------------------------------------------------
*/
if ($route === 'maquinaria') {
    require __DIR__ . '/../Controller/API/Maquinaria/MaquinariaController.php';
    exit;
}


/*
|--------------------------------------------------------------------------
| PROYECTOS 
|--------------------------------------------------------------------------
*/
if ($route === 'proyectos') {
    require __DIR__ . '/../Controller/API/Proyectos/ProyectosController.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| LABORES 
|--------------------------------------------------------------------------
*/
if ($route === 'labores') {
    require __DIR__ . '/../Controller/API/Labores/LaboresController.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| EMPLEADOS 
|--------------------------------------------------------------------------
*/
if ($route === 'empleados') {
    require __DIR__ . '/../Controller/API/Empleados/EmpleadosController.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| USUARIOS
|--------------------------------------------------------------------------
*/
if ($route === 'usuarios') {
    require __DIR__ . '/../Controller/API/Usuarios/UsuariosController.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| CARGOS
|--------------------------------------------------------------------------
*/
if ($route === 'cargos') {
    require __DIR__ . '/../Controller/API/Cargos/CargosController.php';
    exit;
}


/*
|--------------------------------------------------------------------------
| HORAS HOMBRE
|--------------------------------------------------------------------------
*/
if ($route === 'horas-hombre') {
    require __DIR__ . '/../Controller/API/HorasHombre/HorasHombreController.php';
    exit;
}


/*
|--------------------------------------------------------------------------
| HORAS MAQUINA
|--------------------------------------------------------------------------
*/
if ($route === 'horas-maquina') {
    require __DIR__ . '/../Controller/API/HorasMaquina/HorasMaquinaController.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| INSPECTORES
|--------------------------------------------------------------------------
*/
if ($route === 'inspectores') {
    require __DIR__ . '/../Controller/API/Inspectores/InspectoresController.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| HORAS INSPECTOR ASME
|--------------------------------------------------------------------------
*/
if ($route === 'horas-inspector') {
    require __DIR__ . '/../Controller/API/HorasInspector/HorasInspectorController.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| FOTOS HORAS INSPECTOR ASME
|--------------------------------------------------------------------------
*/
if ($route === 'fotos-horas-inspector') {
    require __DIR__ . '/../Controller/API/HorasInspector/FotosHorasInspectorController.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| PARAMETROS PARA FORMULARIOS
|--------------------------------------------------------------------------
*/
if ($route === 'parametros') {
    require __DIR__ . '/../Controller/API/Parametros/ParametrosController.php';
    exit;
}



/*
|--------------------------------------------------------------------------
| REPORTE HORAS HOMBRE
|--------------------------------------------------------------------------
*/
if ($route === 'horas-hombre-reporte') {
    require __DIR__ . '/../Controller/API/Reportes/HorasHombreReporteController.php';
    exit;
}

/*
|---------------------------------------------------------------------------
| CONTROL DIARIO DE HORAS
|---------------------------------------------------------------------------
*/
if ($route === 'control-horas') {
    require __DIR__ . '/../Controller/API/Reportes/ControlHorasController.php';
    exit;
}

/*
|---------------------------------------------------------------------------
| NOVEDADES DE PERSONAL
|---------------------------------------------------------------------------
*/
if ($route === 'novedades') {
    require __DIR__ . '/../Controller/API/Novedades/NovedadesController.php';
    exit;
}

/*
|---------------------------------------------------------------------------
| CATÁLOGO DE NOVEDADES
|---------------------------------------------------------------------------
*/
if ($route === 'catalogo-novedades') {
    require __DIR__ . '/../Controller/API/Novedades/CatalogoNovedadesController.php';
    exit;
}

/*
|---------------------------------------------------------------------------
| CATÁLOGO DE ACTIVIDADES
|---------------------------------------------------------------------------
*/
if ($route === 'catalogo-actividades') {
    require __DIR__ . '/../Controller/API/Catalogos/CatalogoActividadesController.php';
    exit;
}

/*
|---------------------------------------------------------------------------
| ACTIVIDADES DE INSPECTOR
|---------------------------------------------------------------------------
*/
if ($route === 'actividades-inspector') {
    require __DIR__ . '/../Controller/API/Catalogos/ActividadesInspectorController.php';
    exit;
}

/*
|---------------------------------------------------------------------------
| HORARIOS LABORALES
|---------------------------------------------------------------------------
*/
if ($route === 'horarios-laborales') {
    require __DIR__ . '/../Controller/API/Horarios/HorariosController.php';
    exit;
}

/*
|---------------------------------------------------------------------------
| FESTIVOS
|---------------------------------------------------------------------------
*/
if ($route === 'festivos') {
    require __DIR__ . '/../Controller/API/Festivos/FestivosController.php';
    exit;
}



/*
|--------------------------------------------------------------------------
| REPORTE HORAS MAQUINA
|--------------------------------------------------------------------------
*/

if ($route === 'horas-maquina-reporte') {

    require __DIR__ . '/../Controller/API/Reportes/HorasMaquinaReporteController.php';

    exit;
}

/*
|--------------------------------------------------------------------------
| REPORTE HORAS INSPECTOR ASME
|--------------------------------------------------------------------------
*/
if ($route === 'horas-inspector-reporte') {
    require __DIR__ . '/../Controller/API/Reportes/HorasInspectorReporteController.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| Ruta no encontrada
|--------------------------------------------------------------------------
*/
http_response_code(404);
echo json_encode([
    'success' => false,
    'message' => 'Endpoint no encontrado',
]);