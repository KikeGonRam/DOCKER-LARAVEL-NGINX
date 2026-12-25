<?php

namespace Tests\SIT;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GraficasTest extends TestCase
{
    use RefreshDatabase;

    private function nacido(string $fecha): void
    {
        Usuario::create(['nombre' => 'Ana', 'apellido_paterno' => 'Lopez', 'apellido_materno' => 'Diaz', 'fecha_nacimiento' => $fecha]);
    }

    public function test_cuenta_por_edad_anio_y_mes(): void
    {
        $this->travelTo('2026-03-15');
        // El día que cumple 11 cambia de rango; el día anterior, no.
        foreach (['2015-03-16', '2015-03-15', '2008-03-16', '2008-03-15', '1975-03-16', '1975-03-15'] as $fecha) {
            $this->nacido($fecha);
        }
        $this->travelTo('2026-04-01');
        $this->nacido('2000-01-01');
        $this->travelTo('2026-03-15');

        $this->get(route('usuarios.graficas'))->assertOk()
            ->assertViewHas('rangos', ['0-10' => 1, '11-17' => 2, '18-25' => 1, '26-35' => 1, '36-50' => 1, '51+' => 1])
            ->assertViewHas('porAnio', fn ($anios) => $anios->all() === [1975 => 2, 2000 => 1, 2008 => 2, 2015 => 2])
            ->assertViewHas('porMes', fn ($meses) => $meses->all() === ['2026-03' => 6, '2026-04' => 1]);
    }

    public function test_quien_nacio_un_29_de_febrero_cumple_el_1_de_marzo(): void
    {
        $this->nacido('2008-02-29');

        $this->travelTo('2026-02-28');
        $this->get(route('usuarios.graficas'))->assertViewHas('rangos', fn ($rangos) => $rangos['11-17'] === 1);
        $this->travelTo('2026-03-01');
        $this->get(route('usuarios.graficas'))->assertViewHas('rangos', fn ($rangos) => $rangos['18-25'] === 1);
    }

    public function test_sin_usuarios_tambien_se_muestra(): void
    {
        $this->get(route('usuarios.graficas'))->assertOk()->assertSee('data-totales="[0,0,0,0,0,0]"', false);
    }
}
