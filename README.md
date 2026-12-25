# Laravel con Docker y Nginx

Entorno de desarrollo listo para usar con Nginx, PHP-FPM y MariaDB. Incluye una aplicación Laravel de ejemplo: un registro de usuarios con foto, buscador y gráficas.

[![CI](https://github.com/KikeGonRam/DOCKER-LARAVEL-NGINX/actions/workflows/ci.yml/badge.svg)](https://github.com/KikeGonRam/DOCKER-LARAVEL-NGINX/actions/workflows/ci.yml)
[![CodeQL](https://github.com/KikeGonRam/DOCKER-LARAVEL-NGINX/actions/workflows/codeql.yml/badge.svg)](https://github.com/KikeGonRam/DOCKER-LARAVEL-NGINX/actions/workflows/codeql.yml)

[Documentación](docs/README.md) · [Arquitectura](docs/referencia/ARQUITECTURA.md) · [Contribuir](CONTRIBUTING.md) · [Seguridad](SECURITY.md)

![Gráficas de usuarios por edad, año de nacimiento y mes de registro](docs/assets/capturas/graficas/01-graficas.png)

## Funcionalidades

- Tres servicios con un solo comando. PHP espera a que MariaDB esté lista.
- Alta, consulta, edición y baja de usuarios, con foto opcional.
- Buscador por nombre y apellidos, con páginas.
- Gráficas por rango de edad, año de nacimiento y mes de registro.
- 10 000 usuarios ficticios para probar con volumen.

## Arquitectura

```mermaid
flowchart LR
  navegador([<b>Navegador</b><br/>puerto 8080])
  subgraph compose [Docker Compose]
    nginx[<b>nginx</b><br/>archivos públicos]
    php[<b>php</b><br/>PHP-FPM y Laravel]
    db[(<b>mariadb</b><br/>usuarios)]
    nginx -->|FastCGI| php --> db
  end
  navegador -->|HTTP| nginx

  classDef grupo fill:none,stroke:#8c959f,stroke-dasharray:4 4
  classDef cliente fill:#0969da,stroke:#0a3069,color:#fff,rx:8,ry:8
  classDef entrada fill:#8250df,stroke:#512a97,color:#fff,rx:8,ry:8
  classDef logica fill:#1a7f37,stroke:#0f5323,color:#fff,rx:8,ry:8
  classDef dato fill:#bc4c00,stroke:#762c00,color:#fff,rx:8,ry:8
  class navegador cliente
  class nginx entrada
  class php logica
  class db dato
  class compose grupo
```

| Componente | Tecnología |
| --- | --- |
| Servidor web | Nginx 1.27 |
| Aplicación | PHP 8.3 y Laravel 12 |
| Datos | MariaDB 11.3 |
| Interfaz | Blade, Bootstrap 5 y Chart.js |

## Inicio rápido

Requisitos: Docker con Compose. Al terminar, abre <http://localhost:8080>. La [guía de instalación](docs/manual/INSTALACION.md) explica cada paso y los problemas comunes.

```bash
docker compose up -d --build
docker compose exec php composer install
docker compose exec php cp .env.example .env
docker compose exec php php artisan key:generate
docker compose exec php php artisan migrate --seed
docker compose exec php php artisan storage:link
docker compose exec php chown -R www-data storage bootstrap/cache
```

## Vista previa

| Listado | Alta |
| --- | --- |
| ![Listado de usuarios](docs/assets/capturas/usuarios/02-listado.png) | ![Formulario de alta](docs/assets/capturas/usuarios/03-alta.png) |

El [manual de uso](docs/manual/USO.md) muestra todas las pantallas.

## Pruebas

| Nivel | Comando | Qué comprueba |
| --- | --- | --- |
| UT, SIT y UAT | `docker compose exec php composer test` | Modelo, pantallas y un recorrido, con SQLite en memoria |
| Entorno | `bash docker/recorrido.sh` | Los tres servicios juntos, con MariaDB y fotos |

La [guía de pruebas](docs/referencia/PRUEBAS.md) incluye la matriz, la evidencia y lo que no se comprueba.

## Documentación

| Necesidad | Guía |
| --- | --- |
| Levantar el entorno y usar la aplicación | [Instalación](docs/manual/INSTALACION.md) y [uso](docs/manual/USO.md) |
| Servicios, capas y tablas | [Arquitectura](docs/referencia/ARQUITECTURA.md) y [base de datos](docs/referencia/BASE_DE_DATOS.md) |
| Por qué está hecho así y sus límites | [Decisiones](docs/referencia/DECISIONES.md) |
