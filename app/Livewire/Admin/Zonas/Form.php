<?php

namespace App\Livewire\Admin\Zonas;

use App\Models\Zona;
use App\Support\TemasPortal;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Página para crear o editar una zona (reemplaza el modal del listado).
 */
#[Layout('components.layouts.app')]
class Form extends Component
{
    public ?Zona $zonaModelo = null;

    public array $zona = [];

    /** Si el usuario ya movió algún color del tema personalizado en esta pantalla. */
    public bool $coloresEditados = false;

    public function mount($zonaId = null): void
    {
        if ($zonaId) {
            $this->zonaModelo = Zona::findOrFail($zonaId);

            if (!Auth::user()->hasRole('admin') && (int) $this->zonaModelo->user_id !== (int) Auth::id()) {
                abort(403);
            }
        }

        $z = $this->zonaModelo;
        $this->zona = [
            'nombre' => $z->nombre ?? '',
            'id_personalizado' => $z->id_personalizado ?? '',
            'segundos' => $z->segundos ?? 15,
            'tipo_registro' => $z->tipo_registro ?? 'formulario',
            'login_sin_registro' => (bool) ($z->login_sin_registro ?? false),
            'tipo_autenticacion_mikrotik' => $z->tipo_autenticacion_mikrotik ?? 'usuario_password',
            'script_head' => $z->script_head ?? '',
            'script_body' => $z->script_body ?? '',
            'telegram_resumen_minutos' => $z->telegram_resumen_minutos ?? '',
            'portal_tema' => $z->portal_tema ?? 'clasico',
            'portal_colores' => TemasPortal::paleta(TemasPortal::PERSONALIZADO, $z?->portal_colores ?: TemasPortal::paleta($z->portal_tema ?? 'clasico')),
            'portal_mensaje' => $z->portal_mensaje ?? '',
            'portal_marca_evento' => (bool) ($z->portal_marca_evento ?? false),
            'portal_rifa' => (bool) ($z->portal_rifa ?? false),
            'portal_socios' => (bool) ($z->portal_socios ?? false),
        ];
    }

    protected function rules(): array
    {
        $unico = 'unique:zonas,id_personalizado' . ($this->zonaModelo ? ',' . $this->zonaModelo->id : '');

        return [
            'zona.nombre' => 'required|string|max:255',
            'zona.id_personalizado' => "nullable|string|max:50|{$unico}|regex:/^[a-zA-Z0-9_-]+$/|not_in:admin,login,register,dashboard",
            'zona.segundos' => 'required|integer|min:5',
            'zona.tipo_registro' => 'required|string|in:formulario,redes,sin_registro',
            'zona.login_sin_registro' => 'boolean',
            'zona.tipo_autenticacion_mikrotik' => 'required|string|in:pin,usuario_password,sin_autenticacion',
            'zona.script_head' => 'nullable|string',
            'zona.script_body' => 'nullable|string',
            'zona.telegram_resumen_minutos' => 'nullable|integer|in:5,10,15,30,60',
            'zona.portal_tema' => 'required|in:' . implode(',', TemasPortal::claves()),
            'zona.portal_colores' => 'array',
            'zona.portal_colores.*' => ['required_if:zona.portal_tema,' . TemasPortal::PERSONALIZADO, 'nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'zona.portal_mensaje' => 'nullable|string|max:160',
            'zona.portal_marca_evento' => 'boolean',
            'zona.portal_rifa' => 'boolean',
            'zona.portal_socios' => 'boolean',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'zona.nombre' => 'nombre',
            'zona.id_personalizado' => 'ID personalizado',
            'zona.segundos' => 'segundos',
            'zona.portal_mensaje' => 'mensaje de bienvenida',
            'zona.portal_colores.primario' => 'color principal',
            'zona.portal_colores.fondo' => 'fondo de la página',
            'zona.portal_colores.tarjeta' => 'fondo del formulario',
            'zona.portal_colores.texto' => 'color del texto',
        ];
    }

    protected function messages(): array
    {
        return ['zona.portal_colores.*.regex' => 'Usa un color en formato #RRGGBB.'];
    }

    /**
     * Al pasar a "Personalizado" sin haber tocado colores, se parte del tema que estaba elegido
     * (salvo que la zona ya tenga colores personalizados guardados).
     */
    public function updatingZona($valor, $clave): void
    {
        if ($clave === 'portal_tema' && $valor === TemasPortal::PERSONALIZADO
            && !$this->coloresEditados && empty($this->zonaModelo?->portal_colores)) {
            $this->zona['portal_colores'] = TemasPortal::paleta($this->zona['portal_tema'] ?? 'clasico');
        }
    }

    public function updatedZona($valor, $clave): void
    {
        if (str_starts_with((string) $clave, 'portal_colores.')) {
            $this->coloresEditados = true;
        }
    }

    public function save()
    {
        $this->validate();

        $datos = $this->zona;
        if ($datos['portal_tema'] === TemasPortal::PERSONALIZADO) {
            $datos['portal_colores'] = array_map('strtolower', TemasPortal::paleta(TemasPortal::PERSONALIZADO, $datos['portal_colores'] ?? []));
            $contraste = TemasPortal::contraste($datos['portal_colores']['texto'], $datos['portal_colores']['tarjeta']);
            if ($contraste < TemasPortal::CONTRASTE_MINIMO) {
                $this->addError('zona.portal_colores.texto', "El texto casi no se lee sobre el fondo del formulario (contraste {$contraste}:1, mínimo 4.5:1). Oscurece el texto o aclara el fondo.");

                return null;
            }
        } else {
            unset($datos['portal_colores']); // se conservan los colores personalizados guardados
        }
        $datos['telegram_resumen_minutos'] = $datos['telegram_resumen_minutos'] ?: null;
        $datos['portal_mensaje'] = trim($datos['portal_mensaje'] ?? '') ?: null;
        $datos['id_personalizado'] = trim($datos['id_personalizado'] ?? '') ?: null;
        // Los logos del evento solo aplican al tema evento
        $datos['portal_marca_evento'] = $datos['portal_tema'] === 'evento' && $datos['portal_marca_evento'];

        if ($this->zonaModelo) {
            $this->zonaModelo->update($datos);
            session()->flash('message', "Zona \"{$this->zonaModelo->nombre}\" actualizada.");
        } else {
            $nueva = new Zona($datos);
            $nueva->user_id = Auth::id();
            $nueva->save();
            session()->flash('message', "Zona \"{$nueva->nombre}\" creada. Agrega sus campos de formulario y asígnale campañas.");
        }

        return $this->redirectRoute('admin.zonas.index', navigate: true);
    }

    public function render()
    {
        $paleta = TemasPortal::paleta($this->zona['portal_tema'] ?? 'clasico', $this->zona['portal_colores'] ?? []);

        return view('livewire.admin.zonas.form', [
            'temas' => TemasPortal::TEMAS,
            'paleta' => $paleta,
            'estiloTema' => TemasPortal::estiloEnLinea($paleta),
            'contrasteTexto' => TemasPortal::contraste($paleta['texto'], $paleta['tarjeta']),
            'tipoRegistroOptions' => (new Zona)->getTipoRegistroOptions(),
            'tipoAutenticacionMikrotikOptions' => (new Zona)->getTipoAutenticacionMikrotikOptions(),
        ])->title($this->zonaModelo ? "Editar zona · {$this->zonaModelo->nombre}" : 'Nueva zona');
    }
}
