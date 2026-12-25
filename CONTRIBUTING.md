# Cómo contribuir

1. Crea una rama desde `main` actualizado, por ejemplo `fix/foto-al-editar`.
2. Limita el cambio a un problema y sigue las capas descritas en la
   [arquitectura](docs/referencia/ARQUITECTURA.md).
3. Si cambia el comportamiento, añade una prueba del caso y de un error relevante.
4. Con los contenedores en marcha, ejecuta lo mismo que el CI:

   ```bash
   docker compose exec php composer lint
   docker compose exec php composer test
   docker compose exec php composer audit
   bash docker/recorrido.sh
   ```

5. Abre un PR a `main` en español: qué fallaba, qué cambia y cómo lo comprobaste.

No subas archivos `.env`, contraseñas, volcados de bases reales ni datos personales.
Para capturas y pruebas usa datos ficticios.
