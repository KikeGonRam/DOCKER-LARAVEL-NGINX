<?php

namespace App\Services\Usuario;

use App\Models\Usuario;
use Illuminate\Support\Collection;

/** Totales de las gráficas. Las consultas valen para MariaDB y para SQLite, que usan las pruebas. */
class EstadisticasService
{
    /** Años cumplidos, ambos incluidos. */
    private const RANGOS = [
        '0-10' => [null, 10],
        '11-17' => [11, 17],
        '18-25' => [18, 25],
        '26-35' => [26, 35],
        '36-50' => [36, 50],
        '51+' => [51, null],
    ];

    /** @return array<string, int> usuarios por rango de edad */
    public function porEdad(): array
    {
        return array_map(function (array $rango) {
            [$desde, $hasta] = $rango;

            return Usuario::query()
                ->when($desde !== null, fn ($consulta) => $consulta->where('fecha_nacimiento', '<=', $this->haceAnios($desde)))
                ->when($hasta !== null, fn ($consulta) => $consulta->where('fecha_nacimiento', '>', $this->haceAnios($hasta + 1)))
                ->count();
        }, self::RANGOS);
    }

    /** @return Collection<int, int> usuarios por año de nacimiento */
    public function porAnio(): Collection
    {
        return $this->agrupar('SUBSTR(fecha_nacimiento, 1, 4)');
    }

    /** @return Collection<string, int> usuarios registrados por mes, como 2025-08 */
    public function porMes(): Collection
    {
        return $this->agrupar('SUBSTR(created_at, 1, 7)');
    }

    private function agrupar(string $grupo): Collection
    {
        return Usuario::query()
            ->selectRaw("{$grupo} as grupo, COUNT(*) as total")
            ->groupBy('grupo')
            ->orderBy('grupo')
            ->pluck('total', 'grupo');
    }

    /** Quien nació ese día cumple hoy esos años. */
    private function haceAnios(int $anios): string
    {
        return today()->subYearsNoOverflow($anios)->toDateString();
    }
}
