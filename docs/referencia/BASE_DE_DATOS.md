# Base de datos

MariaDB 11.3, en el volumen `mariadb_data`. Las tablas se crean con las migraciones de `laravel/database/migrations`.

```mermaid
erDiagram
  usuarios {
    bigint id PK
    varchar nombre
    varchar apellido_paterno
    varchar apellido_materno
    date fecha_nacimiento
    varchar foto "opcional: ruta en storage/app/public"
    timestamp created_at
    timestamp updated_at
  }
  sessions {
    varchar id PK
    longtext payload
    int last_activity
  }
  cache {
    varchar key PK
    mediumtext value
    int expiration
  }
```

- `usuarios` es la única tabla propia y no se relaciona con las demás.
- `sessions` y `cache` las usa Laravel. También crea `users`, `password_reset_tokens`, `cache_locks` y las de colas, que esta aplicación no usa.
- La edad no se guarda: se calcula con `fecha_nacimiento`.

## Datos de ejemplo

`UsuarioSeeder` añade 10 000 personas ficticias mayores de edad, en tandas de 500. Cada vez que se ejecuta suma otras 10 000. Para empezar de cero usa `migrate:fresh --seed`, que borra la base.
