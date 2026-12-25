<?php

namespace Tests\SIT;

use Tests\TestCase;

class PortadaTest extends TestCase
{
    public function test_la_portada_enlaza_el_listado_y_las_graficas(): void
    {
        $this->get('/')->assertOk()
            ->assertSee(route('usuarios.index'))
            ->assertSee(route('usuarios.graficas'));
    }

    /** Dentro del contenedor hay variables de MariaDB: phpunit.xml debe imponerse para no vaciarla. */
    public function test_las_pruebas_no_tocan_la_base_de_desarrollo(): void
    {
        $this->assertSame(['sqlite', ':memory:'], [config('database.default'), config('database.connections.sqlite.database')]);
    }
}
