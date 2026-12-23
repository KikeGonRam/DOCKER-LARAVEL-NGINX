# Laravel con Docker y Nginx

[![CI](https://github.com/KikeGonRam/DOCKER-LARAVEL-NGINX/actions/workflows/ci.yml/badge.svg)](https://github.com/KikeGonRam/DOCKER-LARAVEL-NGINX/actions/workflows/ci.yml)
[![CodeQL](https://github.com/KikeGonRam/DOCKER-LARAVEL-NGINX/actions/workflows/codeql.yml/badge.svg)](https://github.com/KikeGonRam/DOCKER-LARAVEL-NGINX/actions/workflows/codeql.yml)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)

Entorno de desarrollo reproducible para una aplicacion Laravel: Nginx como servidor web, PHP-FPM para ejecutar la aplicacion y MariaDB como base de datos, todo orquestado con Docker Compose. La aplicacion incluida es un CRUD de usuarios con fotografia, buscador, paginacion y una pantalla de graficas.

## Arquitectura

```
navegador --> nginx (:8080) --> php-fpm (:9000, Laravel) --> mariadb (:3306)
```

| Servicio  | Imagen / Dockerfile  | Funcion                                          |
|-----------|----------------------|--------------------------------------------------|
| `nginx`   | `nginx:1.27-alpine`  | Sirve `laravel/public` y reenvia PHP a `php:9000` |
| `php`     | `Dockerfile` (PHP 8.3-FPM) | Ejecuta Laravel; trae Composer, GD y `pdo_mysql` |
| `mariadb` | `mariadb:11.3`       | Base de datos, con healthcheck y volumen propio  |

El servicio `php` espera a que MariaDB este sano antes de arrancar y recibe la conexion a la base por variables de entorno (`DB_HOST=mariadb`, etc.), asi que no hace falta editar `laravel/.env` para usar Docker.

## Estructura

```
.
├── docker-compose.yml     # Nginx + PHP-FPM + MariaDB
├── Dockerfile             # Imagen PHP con extensiones y Composer
├── nginx/nginx.conf       # Virtual host que apunta a laravel/public
└── laravel/               # Aplicacion Laravel 12
    ├── app/Http/Controllers/UsuarioController.php   # CRUD con validacion y fotos
    ├── app/Http/Controllers/GraficasController.php  # Estadisticas por edad, anio y mes
    ├── app/Models/Usuario.php                       # edad_completa y foto_url
    ├── database/seeders/UsuarioSeeder.php           # 10 000 usuarios de prueba
    └── tests/                                       # PHPUnit (SQLite en memoria)
```

## Puesta en marcha

Requisitos: Docker y Docker Compose.

```bash
git clone https://github.com/KikeGonRam/DOCKER-LARAVEL-NGINX.git
cd DOCKER-LARAVEL-NGINX

# 1. Levantar los contenedores
docker compose up -d --build

# 2. Instalar dependencias y preparar Laravel
docker compose exec php composer install
docker compose exec php cp .env.example .env
docker compose exec php php artisan key:generate
docker compose exec php php artisan migrate --seed
docker compose exec php php artisan storage:link
```

La aplicacion queda en <http://localhost:8080>.

| Ruta                 | Contenido                                   |
|----------------------|---------------------------------------------|
| `/usuarios`          | Listado con buscador y paginacion de 5      |
| `/usuarios/create`   | Alta de usuario con fotografia opcional     |
| `/usuarios/graficas` | Usuarios por rango de edad, anio y mes      |

El sembrado crea 10 000 usuarios ficticios (Faker en espanol), util para probar el rendimiento del listado y de las graficas.

## Pruebas

Las pruebas usan SQLite en memoria, por lo que no necesitan la base de datos de Docker:

```bash
docker compose exec php php artisan test
```

Cubren el CRUD completo (listado, busqueda, alta, validacion, subida y borrado de fotos, rechazo de archivos que no son imagen) y los accesores del modelo. La pantalla de graficas usa SQL propio de MariaDB (`TIMESTAMPDIFF`, `DATE_FORMAT`), por eso se verifica a mano dentro del entorno Docker y no en la suite.

Estilo de codigo con Laravel Pint:

```bash
docker compose exec php vendor/bin/pint --test
```

## Integracion continua

El workflow [`ci.yml`](.github/workflows/ci.yml) se ejecuta en cada push y pull request a `main`:

1. Instala dependencias con Composer, prepara el entorno y revisa el estilo con Pint.
2. Ejecuta la suite de PHPUnit.
3. Audita las dependencias con `composer audit`.
4. Valida `docker-compose.yml` y construye la imagen PHP.

Ademas, [CodeQL](.github/workflows/codeql.yml) analiza el codigo y Dependabot mantiene al dia Composer, la imagen base y las Actions.

## Notas de seguridad

- Las credenciales de `docker-compose.yml` (`root`, `secret`) son solo para desarrollo local; no uses este compose tal cual en produccion.
- El puerto de MariaDB no se publica fuera de la red de Docker.
- `laravel/.env` esta ignorado por git; el repositorio solo trae `.env.example`.
- Las fotografias se validan como imagen (maximo 2 MB) antes de guardarse en `storage/app/public`.

## Licencia

Laravel se distribuye bajo licencia MIT; ver `laravel/composer.json`.
