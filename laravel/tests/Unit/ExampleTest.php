<?php

namespace Tests\Unit;

use App\Models\Usuario;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_edad_completa_se_calcula_con_anios_meses_y_dias(): void
    {
        Carbon::setTestNow('2025-08-22');

        $usuario = new Usuario(['fecha_nacimiento' => '2000-06-20']);

        $this->assertSame('25 años, 2 meses, 2 días', $usuario->edad_completa);
    }

    public function test_el_modelo_solo_acepta_los_campos_declarados(): void
    {
        $usuario = new Usuario(['nombre' => 'Ana', 'rol' => 'admin']);

        $this->assertSame('Ana', $usuario->nombre);
        $this->assertNull($usuario->rol);
    }
}
