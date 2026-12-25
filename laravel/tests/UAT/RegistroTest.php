<?php

namespace Tests\UAT;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistroTest extends TestCase
{
    use RefreshDatabase;

    public function test_alta_busqueda_correccion_y_baja_de_una_persona(): void
    {
        $persona = ['nombre' => 'Ana', 'apellido_paterno' => 'Lopez', 'apellido_materno' => 'Diaz', 'fecha_nacimiento' => '2000-05-17'];

        $this->get('/usuarios')->assertSee('No se encontraron usuarios');
        $this->followingRedirects()->post('/usuarios', $persona)
            ->assertSee('Usuario creado correctamente')->assertSee('Ana Lopez');

        $this->get('/usuarios?search=diaz')->assertSee('Ana Lopez');
        $this->get('/usuarios?search=nadie')->assertDontSee('Ana Lopez');
        $this->get('/usuarios/1')->assertSee('2000-05-17');

        $this->followingRedirects()->put('/usuarios/1', ['nombre' => 'Mariana'] + $persona)
            ->assertSee('Usuario actualizado correctamente')->assertSee('Mariana Lopez');
        $this->followingRedirects()->delete('/usuarios/1')
            ->assertSee('Usuario eliminado correctamente')->assertDontSee('Mariana Lopez');
    }
}
