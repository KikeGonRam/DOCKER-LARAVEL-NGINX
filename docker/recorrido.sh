#!/usr/bin/env bash
# Recorre la aplicación ya levantada con Docker Compose. Crea y borra un usuario de prueba.
set -euo pipefail

web=${WEB:-http://localhost:8080}
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT

pide() { curl -sS -b "$tmp/galletas" -c "$tmp/galletas" "$@"; }
total() { docker compose exec -T php php artisan tinker --execute 'echo App\Models\Usuario::count();' | tr -dc '0-9'; }
bien() { echo "bien: $1"; }
# contiene <texto> <dirección> <qué se comprueba>
contiene() { pide -f "$web$2" > "$tmp/pagina"; grep -q -- "$1" "$tmp/pagina" || { echo "FALLA: $3"; exit 1; }; bien "$3"; }
# envia <ruta> <código esperado> <campos...>
envia() {
  local ruta=$1 esperado=$2 token codigo; shift 2
  token=$(pide -f "$web/usuarios/create" | grep -o 'name="_token" value="[^"]*"' | head -1 | cut -d'"' -f4)
  codigo=$(pide -o /dev/null -w '%{http_code}' -F "_token=$token" "$@" "$web$ruta")
  [ "$codigo" = "$esperado" ] || { echo "FALLA: $ruta respondió $codigo y se esperaba $esperado"; exit 1; }
}

contiene 'Registro de usuarios' / 'portada'
contiene 'Mostrando' /usuarios 'listado con datos de MariaDB'
contiene 'data-tipo="doughnut"' /usuarios/graficas 'gráficas con las consultas en MariaDB'

antes=$(total)
# Imagen de unos 1,9 MB: por encima del límite que Nginx trae por defecto.
base64 -d <<< 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==' > "$tmp/foto.png"
head -c 1900000 /dev/zero >> "$tmp/foto.png"
envia /usuarios 302 -F nombre=Recorrido -F apellido_paterno=Prueba -F apellido_materno=Compose \
  -F fecha_nacimiento=2000-05-17 -F "foto=@$tmp/foto.png;type=image/png"
contiene 'storage/fotos/' '/usuarios?search=Recorrido' 'alta con una foto de 1,9 MB'
foto=$(grep -o '/storage/fotos/[^"]*' "$tmp/pagina" | head -1)
[ "$(pide -o /dev/null -w '%{http_code}' "$web$foto")" = 200 ]; bien 'Nginx sirve la foto'

id=$(grep -o '/usuarios/[0-9]*/edit' "$tmp/pagina" | head -1 | tr -dc '0-9')
envia "/usuarios/$id" 302 -F _method=DELETE
[ "$(pide -o /dev/null -w '%{http_code}' "$web/usuarios/$id")" = 404 ]; bien 'baja'
# Sin archivo responde Laravel, con 403: esa dirección también es la de su disco privado.
[ "$(pide -o /dev/null -w '%{http_code}' "$web$foto")" != 200 ]; bien 'la foto se borra con su usuario'

docker compose exec -T php php artisan test
[ "$(total)" = "$antes" ]; bien "las pruebas no tocan MariaDB: siguen $antes usuarios"
