# Decisiones y límites

## Decisiones

| Decisión | Motivo |
| --- | --- |
| El código se monta como volumen y no se copia en la imagen | Es un entorno de desarrollo: los cambios se ven sin reconstruir |
| MariaDB no publica su puerto | Solo la usa PHP |
| Nginx acepta envíos de hasta 8 MB | Su límite de 1 MB rechazaba fotos que la aplicación admite. El límite real, 2 MB, lo explica Laravel |
| Las pruebas fijan SQLite en `phpunit.xml` con `<server>` | El contenedor define `DB_CONNECTION=mysql`; con `<env>` las pruebas borraban la base de desarrollo |
| Las gráficas agrupan con `SUBSTR` y límites de fecha | Funciona igual en MariaDB y en SQLite, así que se pueden probar |
| Alta y edición comparten vista | Tienen los mismos campos |
| Sin Vite ni npm | Bootstrap y Chart.js llegan por CDN con versión fija, y el único script propio no necesita compilarse |

## Límites conocidos

- No hay inicio de sesión. Consulta [SECURITY](../../SECURITY.md).
- Sin Internet, las páginas se ven sin estilos y sin gráficas.
- La fecha de nacimiento admite fechas futuras.
- No sirve para producción: monta el código, muestra los errores y usa contraseñas de ejemplo.
