# Seguridad

Las correcciones se hacen sobre `main`; no hay versiones anteriores con soporte.

## Avisar de un fallo

No abras un issue con los detalles. Escribe en privado al dueño del repositorio,
[KikeGonRam](https://github.com/KikeGonRam), e incluye el commit afectado, los pasos
para reproducirlo con datos ficticios y el impacto que ves.

Si encuentras una credencial, indica dónde está sin copiar su valor.

## Límites conocidos

- No hay inicio de sesión: quien llegue al puerto 8080 puede ver, cambiar y borrar usuarios.
- Las contraseñas de `docker-compose.yml` son públicas y solo sirven para desarrollo. El puerto de
  MariaDB no se publica fuera de la red de Docker.
- No publiques este entorno en Internet tal como está.
