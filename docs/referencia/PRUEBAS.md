# Pruebas

## Niveles

| Nivel | Pruebas | Comando | Necesita |
| --- | --- | --- | --- |
| UT · `laravel/tests/UT` | 2 | `docker compose exec php composer test` | nada |
| SIT · `laravel/tests/SIT` | 17 | el mismo | nada: SQLite en memoria |
| UAT · `laravel/tests/UAT` | 1 recorrido | el mismo | nada: SQLite en memoria |
| Entorno · `docker/recorrido.sh` | 8 comprobaciones | `bash docker/recorrido.sh` | los tres servicios y los datos de ejemplo |

Para un solo nivel: `docker compose exec php php artisan test --testsuite=SIT`.

## Qué cubre cada archivo

| Funcionalidad | Nivel | Archivo |
| --- | --- | --- |
| Cálculo de la edad y campos permitidos | UT | `UsuarioTest.php` |
| Listado, búsqueda, alta, edición y baja | SIT | `UsuarioCrudTest.php` |
| Fotos: guardar, cambiar, borrar y rechazar otros archivos | SIT | `UsuarioCrudTest.php` |
| Avisos del formulario y 404 | SIT | `UsuarioCrudTest.php` |
| Totales de las gráficas, con cumpleaños y 29 de febrero | SIT | `GraficasTest.php` |
| Portada, y que las pruebas no usan MariaDB | SIT | `PortadaTest.php` |
| Alta, búsqueda, corrección y baja de una persona | UAT | `RegistroTest.php` |
| Nginx, PHP y MariaDB juntos, con una foto de 1,9 MB | Entorno | `docker/recorrido.sh` |

## Evidencia

Ejecución local del 24 de diciembre de 2026:

```text
Tests:    20 passed (59 assertions)
```


## Qué no se comprueba

- `graficas.js` no tiene pruebas automáticas. Las gráficas se revisaron en Edge al hacer las capturas.
- Otros navegadores, ni cuántas personas a la vez soporta el entorno.
- El entorno se prueba en Linux. En Windows y macOS no hay comprobación automática.
