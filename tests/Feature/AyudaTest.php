<?php

namespace Tests\Feature;

use Tests\TestCase;

class AyudaTest extends TestCase
{
    public function test_los_manuales_son_publicos()
    {
        $this->get('/ayuda')->assertOk()->assertSee('Cómo crear una zona')->assertSee('Cómo subir una campaña');
        $this->get('/ayuda/crear-zona')->assertOk()->assertSee('Instálalo en el MikroTik')->assertSee('data-guion', false);
    }

    public function test_el_manual_de_campanas_explica_la_regla_real()
    {
        $this->get('/ayuda/subir-campana')->assertOk()
            ->assertSee('no tiene campañas asignadas', false)
            ->assertSee('no sale en todas tus zonas', false);
    }
}
