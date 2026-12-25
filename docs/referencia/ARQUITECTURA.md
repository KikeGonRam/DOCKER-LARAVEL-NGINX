# Arquitectura

Tres contenedores en una red propia. Solo Nginx publica un puerto.

## Servicios y capas

```mermaid
flowchart TB
  navegador([<b>Navegador</b>])
  subgraph gWeb [Contenedor nginx]
    nginx[<b>default.conf</b><br/>sirve public y reenvía PHP]
  end
  subgraph gPhp [Contenedor php]
    direction LR
    rutas[<b>routes/web.php</b><br/>método y ruta] --> control[<b>Controllers</b><br/>vista o redirección]
    pedido[<b>Requests</b><br/>validación] --> control
    control --> serv[<b>Services/Usuario</b><br/>consultas, fotos y totales]
    serv --> modelo[<b>Models</b><br/>Usuario]
  end
  subgraph gDatos [Datos]
    direction LR
    db[(<b>mariadb</b><br/>volumen mariadb_data)]
    fotos[(<b>storage/app/public</b><br/>fotos)]
  end
  navegador -->|HTTP 8080| nginx
  nginx -->|FastCGI 9000| rutas
  modelo --> db
  serv --> fotos

  classDef grupo fill:none,stroke:#8c959f,stroke-dasharray:4 4
  classDef cliente fill:#0969da,stroke:#0a3069,color:#fff,rx:8,ry:8
  classDef entrada fill:#8250df,stroke:#512a97,color:#fff,rx:8,ry:8
  classDef logica fill:#1a7f37,stroke:#0f5323,color:#fff,rx:8,ry:8
  classDef dato fill:#bc4c00,stroke:#762c00,color:#fff,rx:8,ry:8
  class navegador cliente
  class nginx,rutas,pedido,control entrada
  class serv,modelo logica
  class db,fotos dato
  class gWeb,gPhp,gDatos grupo
```

| Carpeta | Responsabilidad |
| --- | --- |
| `docker/php/` | Imagen de PHP-FPM con GD, `pdo_mysql` y Composer |
| `docker/nginx/` | Sitio de Nginx |
| `docker/recorrido.sh` | Comprueba los tres servicios juntos |
| `laravel/app/Http/Controllers/` | Traduce entre HTTP y el servicio |
| `laravel/app/Http/Requests/` | Qué datos se aceptan |
| `laravel/app/Services/Usuario/` | Búsqueda, cambios, fotos y totales de las gráficas |
| `laravel/app/Models/` | Campos, edad y dirección de la foto |
| `laravel/resources/views/` | `usuarios/` por pantalla y `components/` compartidos |
| `laravel/public/js/graficas.js` | Dibuja las gráficas con los datos que trae la página |

## Recorrido de una petición

Alta de un usuario con foto:

```mermaid
sequenceDiagram
  autonumber
  actor P as Persona
  box rgba(130, 80, 223, 0.25) Entrada
    participant N as nginx
    participant R as UsuarioRequest
    participant C as UsuarioController
  end
  box rgba(26, 127, 55, 0.25) Reglas
    participant S as UsuarioService
  end
  box rgba(188, 76, 0, 0.25) Datos
    participant D as mariadb y storage
  end
  P->>N: POST /usuarios
  N->>R: FastCGI
  alt datos no válidos
    R-->>P: vuelve al formulario con los avisos
  else datos válidos
    R->>C: validated()
    C->>S: crear(datos)
    S->>D: guarda la foto
    S->>D: inserta el usuario
    C-->>P: redirige al listado con el aviso
  end
```
