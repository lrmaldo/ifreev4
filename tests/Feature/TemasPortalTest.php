<?php

namespace Tests\Feature;

use App\Livewire\Admin\Zonas\Form as FormularioZona;
use App\Models\User;
use App\Models\Zona;
use App\Support\TemasPortal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TemasPortalTest extends TestCase
{
    use RefreshDatabase;

    private function crearZona(array $datos = []): Zona
    {
        $zona = Zona::create(array_merge([
            'nombre' => 'Zona Colores', 'user_id' => User::factory()->create()->id, 'tipo_registro' => 'formulario',
            'tipo_autenticacion_mikrotik' => 'sin_autenticacion', 'segundos' => 15,
        ], $datos));
        $zona->campos()->create(['campo' => 'nombre', 'etiqueta' => 'Nombre', 'tipo' => 'text', 'obligatorio' => true, 'orden' => 1]);

        return $zona;
    }

    private function admin(): User
    {
        Role::create(['name' => 'admin']);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    private function portal(Zona $zona)
    {
        return $this->post('/login_formulario/' . $zona->id, ['mac' => 'AA:BB:CC:DD:EE:31'])->assertOk();
    }

    public function test_todos_los_temas_se_leen_bien()
    {
        foreach (TemasPortal::TEMAS as $clave => $tema) {
            $p = $tema['colores'];
            $v = TemasPortal::variables($p);
            $this->assertGreaterThanOrEqual(4.5, TemasPortal::contraste($p['texto'], $p['tarjeta']), "texto de {$clave}");
            $this->assertGreaterThanOrEqual(4.5, TemasPortal::contraste($v['--color-text-light'], $p['tarjeta']), "texto suave de {$clave}");
            $this->assertGreaterThanOrEqual(3, TemasPortal::contraste($v['--t-sobre-primario'], $p['primario']), "botón de {$clave}");
        }
    }

    public function test_un_tema_de_paleta_pinta_el_portal_con_sus_colores()
    {
        $this->portal($this->crearZona(['portal_tema' => 'bosque']))
            ->assertSee('class="tema-dinamico"', false)
            ->assertSee('--color-primary: #15803d;', false)
            ->assertSee('--t-sobre-primario: #ffffff;', false);
    }

    public function test_el_tema_personalizado_usa_los_colores_guardados()
    {
        $zona = $this->crearZona(['portal_tema' => 'personalizado', 'portal_colores' => [
            'primario' => '#0e7490', 'fondo' => '#ecfeff', 'tarjeta' => '#ffffff', 'texto' => '#083344',
        ]]);

        $this->portal($zona)->assertSee('--color-primary: #0e7490;', false)->assertSee('--color-background: #ecfeff;', false);
    }

    public function test_un_color_mal_formado_no_llega_al_css()
    {
        $zona = $this->crearZona(['portal_tema' => 'personalizado', 'portal_colores' => [
            'primario' => 'red;} body{display:none} .x{', 'fondo' => '#ecfeff', 'tarjeta' => '#ffffff', 'texto' => '#083344',
        ]]);

        $this->portal($zona)->assertDontSee('display:none} .x', false)->assertSee('--color-primary: #ff5e2c;', false);
    }

    public function test_los_temas_clasico_y_evento_no_cambian()
    {
        $this->portal($this->crearZona())->assertDontSee('body.tema-dinamico {', false);
        $this->assertSame('', TemasPortal::css($this->crearZona(['portal_tema' => 'evento'])));
    }

    public function test_guarda_un_tema_personalizado_legible()
    {
        $zona = $this->crearZona();

        Livewire::actingAs($this->admin())->test(FormularioZona::class, ['zonaId' => $zona->id])
            ->set('zona.portal_tema', 'personalizado')
            ->set('zona.portal_colores.primario', '#0E7490')
            ->set('zona.portal_colores.texto', '#083344')
            ->call('save')
            ->assertHasNoErrors();

        $zona->refresh();
        $this->assertSame('personalizado', $zona->portal_tema);
        $this->assertSame('#0e7490', $zona->portal_colores['primario']);
        $this->assertSame('#083344', $zona->portal_colores['texto']);
    }

    public function test_no_guarda_texto_ilegible()
    {
        $zona = $this->crearZona();

        Livewire::actingAs($this->admin())->test(FormularioZona::class, ['zonaId' => $zona->id])
            ->set('zona.portal_tema', 'personalizado')
            ->set('zona.portal_colores.texto', '#eeeeee')
            ->call('save')
            ->assertHasErrors(['zona.portal_colores.texto']);

        $this->assertSame('clasico', $zona->refresh()->portal_tema);
    }

    public function test_no_guarda_colores_mal_escritos()
    {
        $zona = $this->crearZona();

        Livewire::actingAs($this->admin())->test(FormularioZona::class, ['zonaId' => $zona->id])
            ->set('zona.portal_tema', 'personalizado')
            ->set('zona.portal_colores.primario', 'azul')
            ->call('save')
            ->assertHasErrors(['zona.portal_colores.primario']);
    }

    public function test_personalizado_parte_del_tema_que_estaba_elegido()
    {
        $zona = $this->crearZona();

        Livewire::actingAs($this->admin())->test(FormularioZona::class, ['zonaId' => $zona->id])
            ->set('zona.portal_tema', 'uva')
            ->set('zona.portal_tema', 'personalizado')
            ->assertSet('zona.portal_colores.primario', '#7e22ce');
    }

    public function test_cambiar_a_otro_tema_conserva_los_colores_personalizados()
    {
        $colores = ['primario' => '#0e7490', 'fondo' => '#ecfeff', 'tarjeta' => '#ffffff', 'texto' => '#083344'];
        $zona = $this->crearZona(['portal_tema' => 'personalizado', 'portal_colores' => $colores]);

        Livewire::actingAs($this->admin())->test(FormularioZona::class, ['zonaId' => $zona->id])
            ->set('zona.portal_tema', 'oceano')
            ->call('save')
            ->assertHasNoErrors();

        $zona->refresh();
        $this->assertSame('oceano', $zona->portal_tema);
        $this->assertSame($colores, $zona->portal_colores);
    }
}
