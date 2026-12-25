# Instalación

Solo necesitas Docker con Compose y el puerto 8080 libre.

## Puesta en marcha

```bash
git clone https://github.com/KikeGonRam/DOCKER-LARAVEL-NGINX.git
cd DOCKER-LARAVEL-NGINX
docker compose up -d --build
docker compose exec php composer install
docker compose exec php cp .env.example .env
docker compose exec php php artisan key:generate
docker compose exec php php artisan migrate --seed
docker compose exec php php artisan storage:link
docker compose exec php chown -R www-data storage bootstrap/cache
```

| Paso | Para qué |
| --- | --- |
| `up -d --build` | Construye la imagen de PHP y arranca los tres servicios |
| `composer install` | Instala las dependencias en `laravel/vendor` |
| `cp` y `key:generate` | Crea la configuración local y su clave de cifrado |
| `migrate --seed` | Crea las tablas y añade 10 000 usuarios ficticios |
| `storage:link` | Permite que Nginx sirva las fotos subidas |
| `chown` | Deja que PHP escriba registros, vistas y fotos. Hace falta en Linux |

La aplicación queda en <http://localhost:8080>.

## Variables

`docker-compose.yml` da a PHP la conexión a MariaDB (`DB_*`), y manda sobre `laravel/.env`. En `.env` quedan:

| Variable | Para qué sirve | Valor de ejemplo |
| --- | --- | --- |
| `APP_KEY` | Clave de cifrado; la crea `key:generate` | vacía |
| `APP_URL` | Dirección base de la aplicación | `http://localhost:8080` |
| `APP_DEBUG` | Muestra el detalle de los errores | `true` |
| `SESSION_DRIVER`, `CACHE_STORE` | Dónde se guardan sesiones y caché | `database` |

## Comandos del día a día

| Comando | Qué hace |
| --- | --- |
| `docker compose logs -f` | Muestra los registros de los tres servicios |
| `docker compose exec php php artisan migrate:fresh --seed` | **Borra la base** y la rehace con datos ficticios |
| `docker compose down` | Detiene el entorno y conserva los datos |
| `docker compose down -v` | Lo detiene y **borra la base** |

## Problemas comunes

| Síntoma | Causa y solución |
| --- | --- |
| Error de `vendor/autoload.php` | Falta `composer install` |
| `No application encryption key` | Falta `key:generate` |
| `Permission denied` en `storage` | Repite el paso `chown` |
| Las fotos dan 404 | Falta `storage:link` |
| El puerto 8080 está ocupado | Cambia `"8080:80"` en `docker-compose.yml` y `APP_URL` en `.env` |
