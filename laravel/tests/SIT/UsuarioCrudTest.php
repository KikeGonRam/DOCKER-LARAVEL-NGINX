<?php

namespace Tests\SIT;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * CRUD de usuarios sobre SQLite en memoria (ver phpunit.xml).
 */
class UsuarioCrudTest extends TestCase
{
    use RefreshDatabase;

    private function datosValidos(array $extra = []): array
    {
        return array_merge([
            'nombre' => 'Ana',
            'apellido_paterno' => 'Lopez',
            'apellido_materno' => 'Diaz',
            'fecha_nacimiento' => '2000-05-17',
        ], $extra);
    }

    private function crearUsuario(string $nombre = 'Ana'): Usuario
    {
        return Usuario::create($this->datosValidos(['nombre' => $nombre]));
    }

    public function test_el_listado_pagina_de_cinco_en_cinco(): void
    {
        foreach (range(1, 7) as $i) {
            $this->crearUsuario("Persona{$i}");
        }

        $this->get(route('usuarios.index'))
            ->assertOk()
            ->assertViewHas('usuarios', fn ($usuarios) => $usuarios->count() === 5 && $usuarios->total() === 7);
    }

    public function test_el_buscador_filtra_por_nombre_o_apellidos(): void
    {
        $this->crearUsuario('Carlos');
        $this->crearUsuario('Beatriz');

        $this->get(route('usuarios.index', ['search' => 'Carl']))
            ->assertOk()
            ->assertViewHas('usuarios', fn ($usuarios) => $usuarios->total() === 1
                && $usuarios->first()->nombre === 'Carlos');
    }

    public function test_crear_usuario_con_datos_validos(): void
    {
        $this->post(route('usuarios.store'), $this->datosValidos())
            ->assertRedirect(route('usuarios.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('usuarios', ['nombre' => 'Ana', 'foto' => null]);
    }

    public function test_crear_usuario_exige_los_campos_obligatorios(): void
    {
        $this->post(route('usuarios.store'), [])
            ->assertSessionHasErrors(['nombre', 'apellido_paterno', 'apellido_materno', 'fecha_nacimiento']);

        $this->assertDatabaseCount('usuarios', 0);
    }

    public function test_crear_usuario_guarda_la_foto_en_el_disco_publico(): void
    {
        Storage::fake('public');

        $this->post(route('usuarios.store'), $this->datosValidos([
            'foto' => UploadedFile::fake()->image('foto.png'),
        ]))->assertRedirect(route('usuarios.index'));

        $usuario = Usuario::firstOrFail();
        Storage::disk('public')->assertExists($usuario->foto);
    }

    public function test_rechaza_archivos_que_no_son_imagen(): void
    {
        Storage::fake('public');

        $this->post(route('usuarios.store'), $this->datosValidos([
            'foto' => UploadedFile::fake()->create('script.php', 10, 'text/x-php'),
        ]))->assertSessionHasErrors('foto');
    }

    public function test_actualizar_usuario(): void
    {
        $usuario = $this->crearUsuario();

        $this->put(route('usuarios.update', $usuario), $this->datosValidos(['nombre' => 'Mariana']))
            ->assertRedirect(route('usuarios.index'));

        $this->assertDatabaseHas('usuarios', ['id' => $usuario->id, 'nombre' => 'Mariana']);
    }

    public function test_eliminar_usuario_borra_tambien_su_foto(): void
    {
        Storage::fake('public');
        $this->post(route('usuarios.store'), $this->datosValidos([
            'foto' => UploadedFile::fake()->image('foto.png'),
        ]));
        $usuario = Usuario::firstOrFail();
        $ruta = $usuario->foto;

        $this->delete(route('usuarios.destroy', $usuario))
            ->assertRedirect(route('usuarios.index'));

        $this->assertDatabaseMissing('usuarios', ['id' => $usuario->id]);
        Storage::disk('public')->assertMissing($ruta);
    }

    public function test_foto_url_usa_la_imagen_por_defecto_sin_foto(): void
    {
        $usuario = $this->crearUsuario();

        $this->assertStringEndsWith('images/default-user.png', $usuario->foto_url);
    }

    public function test_los_errores_se_explican_y_no_se_pierde_lo_escrito(): void
    {
        $this->followingRedirects()->from(route('usuarios.create'))
            ->post(route('usuarios.store'), $this->datosValidos(['nombre' => str_repeat('a', 256), 'fecha_nacimiento' => 'ayer no']))
            ->assertSee('Usa como máximo 255 caracteres.')
            ->assertSee('El campo fecha de nacimiento no es una fecha válida.')
            ->assertSee('value="Lopez"', false);
    }

    public function test_cambiar_la_foto_borra_la_anterior_y_editar_sin_foto_la_conserva(): void
    {
        $disco = Storage::fake('public');
        $this->post(route('usuarios.store'), $this->datosValidos(['foto' => UploadedFile::fake()->image('a.png')]));
        $usuario = Usuario::sole();
        $primera = $usuario->foto;

        $this->put(route('usuarios.update', $usuario), $this->datosValidos());
        $this->assertSame($primera, $usuario->refresh()->foto);

        $this->put(route('usuarios.update', $usuario), $this->datosValidos(['foto' => UploadedFile::fake()->image('b.png')]));
        $disco->assertMissing($primera);
        $disco->assertExists($usuario->refresh()->foto);
    }

    public function test_un_usuario_inexistente_da_404(): void
    {
        $this->get('/usuarios/99')->assertNotFound();
    }
}
