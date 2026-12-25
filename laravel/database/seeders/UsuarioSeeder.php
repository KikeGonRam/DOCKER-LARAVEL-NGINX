<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

/** Usuarios ficticios, suficientes para notar cómo responden el listado y las gráficas. */
class UsuarioSeeder extends Seeder
{
    private const TOTAL = 10000;

    /** Se insertan por tandas para no agotar la memoria. */
    private const TANDA = 500;

    public function run(): void
    {
        $faker = Faker::create('es_ES');
        $fechas = ['created_at' => now(), 'updated_at' => now()];

        for ($creados = 0; $creados < self::TOTAL; $creados += self::TANDA) {
            Usuario::insert(array_map(fn () => [
                'nombre' => $faker->firstName(),
                'apellido_paterno' => $faker->lastName(),
                'apellido_materno' => $faker->lastName(),
                'fecha_nacimiento' => $faker->date('Y-m-d', '-18 years'),
                'foto' => null,
                ...$fechas,
            ], range(1, self::TANDA)));
        }
    }
}
