<?php

namespace App\Services\Usuario;

use App\Models\Usuario;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

/** Consultas y cambios de los usuarios, con su foto. */
class UsuarioService
{
    private const POR_PAGINA = 5;

    /** @return LengthAwarePaginator<int, Usuario> */
    public function pagina(string $busqueda): LengthAwarePaginator
    {
        return Usuario::query()
            ->when($busqueda !== '', fn (Builder $consulta) => $consulta->whereAny(
                ['nombre', 'apellido_paterno', 'apellido_materno'], 'like', "%{$busqueda}%",
            ))
            ->orderByDesc('created_at')
            ->paginate(self::POR_PAGINA)
            ->withQueryString();
    }

    /** @param array<string, mixed> $datos ya validados */
    public function crear(array $datos): void
    {
        Usuario::create($this->guardarFoto($datos));
    }

    /** @param array<string, mixed> $datos ya validados */
    public function actualizar(Usuario $usuario, array $datos): void
    {
        $anterior = $usuario->foto;
        $usuario->update($this->guardarFoto($datos));

        if ($usuario->wasChanged('foto')) {
            $this->borrarFoto($anterior);
        }
    }

    public function eliminar(Usuario $usuario): void
    {
        $usuario->delete();
        $this->borrarFoto($usuario->foto);
    }

    /** Sin foto nueva se conserva la que hubiera. */
    private function guardarFoto(array $datos): array
    {
        if (isset($datos['foto'])) {
            $datos['foto'] = $datos['foto']->store('fotos', 'public');
        } else {
            unset($datos['foto']);
        }

        return $datos;
    }

    private function borrarFoto(?string $ruta): void
    {
        if ($ruta) {
            Storage::disk('public')->delete($ruta);
        }
    }
}
