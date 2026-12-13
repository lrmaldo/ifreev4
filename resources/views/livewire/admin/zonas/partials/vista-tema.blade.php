{{-- Vista aproximada del portal con el tema elegido; cambia al momento, sin guardar. Estilos en línea a propósito (no depende de compilar Tailwind). --}}
<div class="mt-5" style="{{ $estiloTema }}" aria-label="Vista aproximada del portal">
    <div style="width:210px;max-width:100%;border-radius:28px;background:#05070d;padding:8px;box-shadow:0 18px 30px -18px rgba(0,0,0,.6)">
        <div style="border-radius:21px;overflow:hidden;background:var(--color-background);padding:12px 10px;min-height:320px;transition:background .3s">
            <div style="border-radius:12px;overflow:hidden;background:var(--t-tarjeta);border:1px solid var(--color-border);transition:background .3s">
                <div style="background:var(--color-primary);color:var(--t-sobre-primario);text-align:center;font-size:11px;font-weight:600;padding:8px 6px;transition:background .3s">{{ \Illuminate\Support\Str::limit($zona['nombre'] ?: 'Tu zona', 28) }}</div>
                <div style="padding:10px;display:grid;gap:7px;font-size:10px;font-family:system-ui,sans-serif">
                    <div style="height:78px;border-radius:8px;background:var(--color-primary-light);color:var(--color-primary);display:grid;place-items:center;font-weight:700;font-size:12px">Tu anuncio</div>
                    <div style="color:var(--color-text);text-align:center;font-weight:600">{{ \Illuminate\Support\Str::limit($zona['portal_mensaje'] ?: 'Bienvenido', 40) }}</div>
                    <div style="color:var(--color-text-light)">Nombre completo</div>
                    <div style="height:22px;border-radius:6px;background:var(--t-campo);border:1px solid var(--color-border);color:var(--color-text);padding:3px 6px">Ana López</div>
                    <div style="color:var(--color-text-light)">Teléfono</div>
                    <div style="height:22px;border-radius:6px;background:var(--t-campo);border:1px solid var(--color-border)"></div>
                    <div style="height:28px;border-radius:8px;background:var(--color-primary);color:var(--t-sobre-primario);display:grid;place-items:center;font-weight:700;font-size:11px;margin-top:2px">Conectar</div>
                </div>
            </div>
        </div>
    </div>
    <p class="mt-2 text-xs text-zinc-400">Vista aproximada: cambia al momento. «Ver vista previa» muestra el portal real ya guardado.</p>
</div>
