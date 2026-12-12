# Autenticación, renovación e inactividad

## Objetivo

El frontend mantiene la sesión mientras el usuario trabaja, renueva
periódicamente los tokens y cierra la sesión después de 60 minutos sin
actividad. Al iniciar sesión de nuevo, se recupera la pantalla que estaba
abierta.

## Archivos involucrados

### `app/Controllers/PageController.php`

Este es el proxy central entre `Produccion` y la API `HorasProduccion`.

- Envía el access token guardado en `$_SESSION['api_token']`.
- La cookie de sesión PHP usa `Path=/` para funcionar tanto con rutas en la
  raíz como con las rutas compatibles bajo `/Produccion/`.
- Envía las cookies de autenticación guardadas en `$_SESSION['api_cookies']`.
- Cuando una solicitud protegida recibe `401`, llama una sola vez a
  `auth/refresh`.
- Guarda las nuevas cookies emitidas por la API.
- Repite la solicitud original una sola vez.
- No intenta renovar las rutas `auth/login`, `auth/refresh` ni `auth/logout`.
- Si la renovación falla, limpia las credenciales de la sesión PHP y devuelve
  `401`.

### `Index.php`

Expone la ruta del proxy para renovación manual o explícita:

```http
POST /Produccion/api/auth/refresh
```

La ruta es atendida por `PageController::authRefreshApi()` y se comunica con:

```http
POST /HorasProduccion/API/auth/refresh
```

### `Views/dashboard/index.php`

Al cargar el dashboard se inicia un contador de inactividad y se renueva la
sesión inmediatamente:

```javascript
const idleLimitMs = 60 * 60 * 1000;
```

El contador se reinicia con estas actividades:

- Movimiento del mouse.
- Clic.
- Teclado.
- Scroll.
- Toque en pantalla.
- Escritura o cambios en formularios y entrada a un campo.

Mientras el dashboard está visible, el frontend llama a
`POST /Produccion/api/auth/refresh` cada 10 minutos. Al volver a la pestaña,
renueva inmediatamente si ya venció el intervalo. Si la API indica `401`, se
guarda la ruta actual y se redirige al login; ante un error temporal se registra
el error y se reintenta en un minuto.

Cuando se cumplen 60 minutos sin actividad:

1. Se guarda la ruta actual en `sessionStorage`.
2. Se llama a `POST /Produccion/api/auth/logout`.
3. Se redirige al usuario a `/Produccion/login`.

La ruta guardada utiliza la clave:

```text
produccion.redirectAfterLogin
```

El valor incluye la ruta, los parámetros de consulta y el hash actual, por
ejemplo:

```text
/Produccion/dashboard?page=horas-hombre
```

### `Views/pages/login.php`

Después de un login exitoso:

1. Lee `produccion.redirectAfterLogin`.
2. Valida que la ruta sea interna y comience por `/dashboard` o
   `/Produccion/dashboard`.
3. Elimina el valor guardado.
4. Redirige a la pantalla anterior.

Si no existe una ruta guardada, redirige al dashboard principal.

## Flujo de renovación del token

```text
Solicitud del usuario
        |
        v
API responde 200 ------> Continúa normalmente
        |
        v
API responde 401
        |
        v
POST /auth/refresh
        |
   +----+----+
   |         |
Éxito     Error
   |         |
Nuevas    Limpia sesión
cookies   y devuelve 401
   |
Reintenta la solicitud original
```

La renovación proactiva, la renovación por `401` y el control de inactividad
son mecanismos diferentes:

- La renovación proactiva mantiene vigente la sesión mientras el usuario
  trabaja, incluso cuando está llenando un formulario que todavía no envía.
- La renovación por `401` es una protección adicional cuando el usuario realiza
  una solicitud y el access token expiró.
- El cierre por inactividad ocurre aunque el usuario no haga solicitudes,
  después de 60 minutos sin interacción con la página.

## Parámetros actuales

Los tiempos de los tokens se configuran en la API:

- Access token: `JWT_EXPIRATION=900` segundos (15 minutos).
- Refresh token: `JWT_REFRESH_EXPIRATION=604800` segundos (7 días).
- Inactividad del frontend: `60 * 60 * 1000` milisegundos (60 minutos).
- Renovación proactiva del frontend: al cargar el dashboard y cada 10 minutos
  mientras esté visible; si falla temporalmente, reintenta en un minuto.

El tiempo de inactividad se controla en el navegador y no depende de que el
access token se haya vencido. La renovación requiere que el refresh token
almacenado por la API siga siendo válido y que la API esté disponible.
