# Despliegue con Docker Compose

## Requisitos

- Docker Engine con Docker Compose v2.
- Un archivo `.env` de despliegue en la raíz del proyecto. No se copia dentro de la imagen.
- El certificado CA que valida la API, legible por el host Docker.
- La web y la API comparten la red privada Docker `horashombre-internal`.
- La web llama a la API mediante `http://api`; la API no tiene ruta pública en Traefik.

## Preparación

Coloque el certificado CA en `certs/produccion-api.pem`, o defina
`API_CERT_HOST_PATH` con la ruta absoluta al certificado en el host Docker.
Compose lo monta como solo lectura en `/run/certs/produccion-api.pem`.
La aplicación recibe esa ruta mediante `API_CA_FILE`.

Revise en `.env` al menos `BASE_HOST`, `APP_TIMEZONE`, `APP_DEBUG`,
`SESSION_SECURE` y las credenciales que utilice el entorno. `API_BASE_URL` se
define como `http://api` en Compose y no debe apuntar al dominio público de la API.
No publique el `.env` ni incluya secretos en la imagen.

## Inicio

Desde la raíz del proyecto:

```sh
docker compose up -d --build
```

La aplicación queda disponible en `http://localhost:8080/Produccion/`. La API
solo puede ser llamada por servicios conectados a `horashombre-internal`;
Swagger y las llamadas externas directas a la API dejan de estar disponibles.
Se puede cambiar el puerto publicado configurando `APP_PORT` en el entorno
o en el archivo `.env`.

## Operación

```sh
docker compose logs -f produccion
docker compose down
```

Las imágenes de perfil se guardan en el volumen persistente `uploads`.
`docker compose down` conserva ese volumen; para eliminarlo explícitamente se
requiere `docker compose down -v`.
