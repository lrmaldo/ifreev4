@extends('ayuda.layout')

@section('titulo', 'Cómo subir una campaña')
@section('descripcion', 'Paso a paso para publicar una imagen o un video en el portal cautivo de i-Free y elegir en qué zonas aparece.')

@section('contenido')
@php $dominio = parse_url(config('ifree.portal_url'), PHP_URL_HOST) ?: request()->getHost(); @endphp

<section class="portada">
    <span class="ceja">Manual · 7 pasos · 5 minutos</span>
    <h1>Cómo subir una campaña</h1>
    <p class="lead">Una <b>campaña</b> es la imagen o el video que la persona ve en el portal antes de conectarse. Aquí está cada pantalla del panel y la regla que decide en qué zonas aparece.</p>
    <div class="nota" style="max-width:680px;margin-top:24px">
        <b>Lo más importante:</b> una zona que <b>no tiene campañas asignadas</b> muestra <b>todas</b> las campañas activas de su cliente y las globales, <b>imágenes y videos</b>. Míralo animado en el <a href="#paso-5" style="color:var(--oro)">paso 5</a>.
    </div>
    <ol class="indice">
        <li><a href="#paso-1"><b>1</b> Nueva campaña</a></li>
        <li><a href="#paso-2"><b>2</b> Imagen o video</a></li>
        <li><a href="#paso-3"><b>3</b> Programación</a></li>
        <li><a href="#paso-4"><b>4</b> Zonas</a></li>
        <li><a href="#paso-5"><b>5</b> La regla</a></li>
        <li><a href="#paso-6"><b>6</b> Selección</a></li>
        <li><a href="#paso-7"><b>7</b> Revisión</a></li>
    </ol>
</section>

{{-- 1 --}}
<section class="paso" id="paso-1">
    <div>
        <span class="numero">1</span>
        <h2>Entra a Campañas y pulsa «Nueva campaña»</h2>
        <p>En el menú del panel abre <b>Campañas</b>. Ves todas las imágenes y videos con su estado; el botón <b>Nueva campaña</b> está arriba a la derecha.</p>
    </div>
    <div class="demo" data-guion='[["esperar", 500], ["clic", "#nc"], ["mostrar", "#nueva"], ["esperar", 900]]'>
        <div class="ventana">
            <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/campanas</span></div>
            <div class="ventana-cuerpo">
                <div class="m-titulo">Campañas <span class="m-boton" id="nc">＋ Nueva campaña</span></div>
                <div class="m-sub">Imágenes y videos del portal cautivo · 2 campañas</div>
                <div class="m-fila"><span>🖼 Promo fin de semana</span><span class="m-insignia">Activa</span></div>
                <div class="m-fila"><span>🎬 Video Sattlink</span><span class="m-insignia gris">Programada</span></div>
                <div class="aparece" id="nueva" style="position:absolute;inset:0;background:#fff;padding:16px;display:grid;gap:10px;align-content:start">
                    <div class="m-titulo">Nueva campaña</div>
                    <div class="m-sub">Contenido · Programación · Dónde se muestra</div>
                </div>
            </div>
        </div>
        @include('ayuda.cursor')
    </div>
</section>

{{-- 2 --}}
<section class="paso" id="paso-2">
    <div>
        <span class="numero">2</span>
        <h2>Elige imagen o video y sube el archivo</h2>
        <ul>
            <li><b>Imagen</b> (JPG, PNG, WebP o GIF, hasta 2 MB): entra al carrusel con las demás imágenes de la zona, en orden aleatorio.</li>
            <li><b>Video</b>: se reproduce completo antes de dar acceso.</li>
        </ul>
        <p>El <b>título</b> es opcional y se muestra en el portal. La <b>descripción</b> es interna y el <b>enlace</b> lleva a la página del anunciante.</p>
        <div class="nota"><b>Videos ligeros:</b> cada persona descarga el video antes de conectarse. Uno de 10 MB en un evento de 1,000 personas son casi 10 GB del enlace. Comprímelo a 2 o 3 MB; el panel te avisa si pasa de 5 MB.</div>
    </div>
    <div class="demo" data-guion='[["clic", "#v-video"], ["clic", "#v-archivo"], ["mostrar", "#v-listo"], ["clic", "#v-titulo"], ["escribir", "#v-titulo", "2x1 en café este fin"], ["esperar", 900]]'>
        <div class="ventana">
            <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/campanas/crear</span></div>
            <div class="ventana-cuerpo">
                <span class="m-etiqueta">Tipo</span>
                <div class="m-opciones">
                    <div class="m-opcion activo" data-grupo="tipo"><b>Imagen</b><small>En carrusel con las demás.</small></div>
                    <div class="m-opcion" data-grupo="tipo" id="v-video"><b>Video</b><small>Completo antes de dar acceso.</small></div>
                </div>
                <div class="m-archivo">
                    <span class="icono">🎬</span>
                    <div style="display:grid;gap:4px">
                        <span class="m-boton secundario" id="v-archivo" style="justify-self:start">⬆ Elegir archivo</span>
                        <span class="m-sub aparece" id="v-listo">promo-cafe.mp4 · 2.4 MB</span>
                    </div>
                </div>
                <div class="m-campo" id="v-titulo"><span class="m-etiqueta">Título <span class="m-sub">(opcional, se muestra en el portal)</span></span><div class="m-caja"><span class="m-valor" data-ph=""></span></div></div>
            </div>
        </div>
        @include('ayuda.cursor')
    </div>
</section>

{{-- 3 --}}
<section class="paso" id="paso-3">
    <div>
        <span class="numero">3</span>
        <h2>Decide cuándo se muestra</h2>
        <ul>
            <li><b>Publicada</b>: si la desmarcas, la campaña se guarda pero no sale en ningún portal.</li>
            <li><b>Siempre visible</b>: ignora fechas y días.</li>
            <li><b>Desde / Hasta</b>: al vencer deja de mostrarse sola.</li>
            <li><b>Días de la semana</b>: sin marcar ninguno, sale todos los días.</li>
            <li><b>Prioridad</b>: 1 es la más alta. Solo cuenta si la zona usa selección «Por prioridad» (paso 6).</li>
        </ul>
    </div>
    <div class="demo" data-guion='[["clic", "#p-desde"], ["escribir", "#p-desde", "12/12/2026"], ["clic", "#p-hasta"], ["escribir", "#p-hasta", "31/12/2026"], ["clic", "#p-sab"], ["clic", "#p-dom"], ["esperar", 900]]'>
        <div class="ventana">
            <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/campanas/crear</span></div>
            <div class="ventana-cuerpo">
                <div class="m-titulo">Programación</div>
                <div class="m-check activo">Publicada</div>
                <div class="m-check">Siempre visible <span class="m-sub">· ignora fechas y días</span></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <div class="m-campo" id="p-desde"><span class="m-etiqueta">Desde</span><div class="m-caja"><span class="m-valor" data-ph="dd/mm/aaaa"></span></div></div>
                    <div class="m-campo" id="p-hasta"><span class="m-etiqueta">Hasta</span><div class="m-caja"><span class="m-valor" data-ph="dd/mm/aaaa"></span></div></div>
                </div>
                <span class="m-etiqueta">Días de la semana <span class="m-sub">(sin marcar = todos)</span></span>
                <div style="display:flex;flex-wrap:wrap;gap:10px">
                    <span class="m-check">Lun</span><span class="m-check">Mar</span><span class="m-check">Mié</span><span class="m-check">Jue</span><span class="m-check">Vie</span><span class="m-check" id="p-sab">Sáb</span><span class="m-check" id="p-dom">Dom</span>
                </div>
            </div>
        </div>
        @include('ayuda.cursor')
    </div>
</section>

{{-- 4 --}}
<section class="paso" id="paso-4">
    <div>
        <span class="numero">4</span>
        <h2>Elige el cliente y las zonas</h2>
        <p><b>Cliente</b>: de quién es la campaña. <b>Global (Sattlink / i-Free)</b> sirve para campañas propias que pueden salir en cualquier zona.</p>
        <p><b>Zonas</b>: marca los portales donde quieres que salga. Usa <b>Todas</b> o <b>Ninguna</b> para ir rápido, y el buscador si tienes muchas.</p>
        <p>Pulsa <b>Guardar</b> y la campaña queda publicada.</p>
    </div>
    <div class="demo" data-guion='[["clic", "#z-1"], ["clic", "#z-2"], ["ocultar", "#z-cero"], ["mostrar", "#z-dos"], ["clic", "#z-guardar"], ["mostrar", "#z-ok"], ["esperar", 900]]'>
        <div class="ventana">
            <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/campanas/crear</span></div>
            <div class="ventana-cuerpo">
                <div class="m-titulo">Dónde se muestra</div>
                <div class="m-campo"><span class="m-etiqueta">Cliente</span><div class="m-caja" style="display:flex;justify-content:space-between"><span>Café La Plaza</span><span class="m-sub">▾</span></div></div>
                <div class="m-sub" style="display:flex;justify-content:space-between"><span><b style="color:#18181b">Zonas</b></span><span style="color:#4f46e5">Todas · Ninguna</span></div>
                <div class="m-fila"><span class="m-check" id="z-1">Parque Central</span><span class="m-sub">parque-central</span></div>
                <div class="m-fila"><span class="m-check" id="z-2">Plaza Norte</span><span class="m-sub">12</span></div>
                <div class="m-fila"><span class="m-check">Hotel Centro</span><span class="m-sub">14</span></div>
                <div class="m-pie" style="align-items:center;justify-content:space-between">
                    <span class="m-sub" style="position:relative;min-width:140px"><span class="aparece visible" id="z-cero" style="position:absolute;left:0;top:-8px">Sin zonas asignadas.</span><span class="aparece" id="z-dos" style="position:absolute;left:0;top:-8px">Se mostrará en 2 zonas.</span></span>
                    <span style="display:flex;gap:8px;align-items:center"><span class="m-insignia aparece" id="z-ok">Guardada</span><span class="m-boton" id="z-guardar">Guardar</span></span>
                </div>
            </div>
        </div>
        @include('ayuda.cursor')
    </div>
</section>

{{-- 5: la regla --}}
<section class="paso" id="paso-5">
    <div>
        <span class="numero">5</span>
        <h2>La regla: qué campañas ve cada zona</h2>
        <p>Cada vez que alguien abre el portal, i-Free revisa la zona:</p>
        <ul>
            <li><b>Si la zona tiene campañas asignadas</b>, muestra solo esas.</li>
            <li><b>Si la zona no tiene ninguna</b>, muestra <b>todas</b> las campañas activas de su cliente y las globales de Sattlink, <b>imágenes y videos</b>.</li>
        </ul>
        <div class="nota"><b>Ojo:</b> una campaña que guardas <b>sin elegir zonas</b> no sale en todas tus zonas. Solo aparece en las zonas que no tienen ninguna campaña asignada. Si una zona ya tiene campañas, asígnasela a esa zona.</div>
    </div>
    <div class="demo" data-guion='[["esperar", 600], ["mostrar", "#r-paso1"], ["mostrar", "#a-1"], ["clase", "#zona-a", "brillo"], ["esperar", 900], ["mostrar", "#r-paso2"], ["mostrar", "#b-1"], ["mostrar", "#b-2"], ["mostrar", "#b-3"], ["mostrar", "#b-4"], ["clase", "#zona-b", "brillo"], ["esperar", 1500]]'>
        <div style="display:grid;gap:14px;font-size:13px">
            <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px">
                <div class="regla-camp" style="--c:#ff8a55">🖼 Promo café<small>Asignada a Parque Central</small></div>
                <div class="regla-camp" style="--c:#ffb020">🎬 Video café<small>Sin zonas</small></div>
                <div class="regla-camp" style="--c:#9b7bff">🖼 Menú del día<small>Sin zonas</small></div>
                <div class="regla-camp" style="--c:#3fa7ff">🎬 Sattlink<small>Global</small></div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="regla-zona" id="zona-a">
                    <b>Parque Central</b>
                    <small>Tiene 1 campaña asignada</small>
                    <div class="regla-slots">
                        <span class="aparece regla-chip" id="a-1" style="--c:#ff8a55">🖼 Promo café</span>
                    </div>
                    <p class="aparece" id="r-paso1">Muestra <b>solo</b> la asignada.</p>
                </div>
                <div class="regla-zona" id="zona-b">
                    <b>Plaza Norte</b>
                    <small>Sin campañas asignadas</small>
                    <div class="regla-slots">
                        <span class="aparece regla-chip" id="b-1" style="--c:#ff8a55">🖼 Promo café</span>
                        <span class="aparece regla-chip" id="b-2" style="--c:#ffb020">🎬 Video café</span>
                        <span class="aparece regla-chip" id="b-3" style="--c:#9b7bff">🖼 Menú del día</span>
                        <span class="aparece regla-chip" id="b-4" style="--c:#3fa7ff">🎬 Sattlink</span>
                    </div>
                    <p class="aparece" id="r-paso2">Muestra <b>todas</b>: las del cliente y las globales.</p>
                </div>
            </div>
        </div>
    </div>
    <style>
        .regla-camp { border-radius: 12px; padding: 10px; background: var(--tinta-3); border: 1px solid var(--linea); border-top: 3px solid var(--c); font-weight: 600; display: grid; gap: 4px; }
        .regla-camp small { color: var(--suave); font-weight: 400; font-size: 11px; }
        .regla-zona { border-radius: 14px; padding: 14px; background: var(--tinta-3); border: 1px solid var(--linea); display: grid; gap: 8px; align-content: start; min-height: 230px; }
        .regla-zona small { color: var(--suave); }
        .regla-zona p { margin: 0; color: var(--suave); font-size: 13px; }
        .regla-zona p b { color: var(--texto); }
        .regla-slots { display: grid; gap: 6px; }
        .regla-chip { display: block; padding: 7px 10px; border-radius: 8px; background: rgba(255,255,255,.05); border-left: 3px solid var(--c); font-weight: 600; }
        @media (max-width: 560px) { #paso-5 .demo > div > div:first-child { grid-template-columns: 1fr 1fr !important; } }
    </style>
</section>

<section style="padding:8px 0 56px">
    <h3 style="font-size:22px;margin-bottom:16px">¿Qué quieres lograr?</h3>
    <div class="tabla-casos">
        <div><b>Que salga en una sola zona</b><span>Asígnala solo a esa zona.</span></div>
        <div><b>Que salga en todas tus zonas</b><span>En «Dónde se muestra» pulsa <b>Todas</b>.</span></div>
        <div><b>Que una zona nueva muestre de todo sin configurar nada</b><span>No le asignes campañas: mostrará todas las del cliente y las globales, imágenes y videos.</span></div>
        <div><b>Que una zona solo muestre lo de un anunciante</b><span>Asígnale sus campañas. Con al menos una asignada, la zona deja de mostrar las demás.</span></div>
    </div>
    <style>
        .tabla-casos { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px; }
        .tabla-casos div { padding: 16px; border-radius: 14px; background: var(--tinta-2); border: 1px solid var(--linea); display: grid; gap: 6px; }
        .tabla-casos span { color: var(--suave); font-size: 15px; }
        .tabla-casos span b { color: var(--texto); }
    </style>
</section>

{{-- 6 --}}
<section class="paso" id="paso-6">
    <div>
        <span class="numero">6</span>
        <h2>Elige cómo se reparten en cada zona</h2>
        <p>En la lista de zonas, menú <b>⋯</b> → <b>Selección de campañas</b>:</p>
        <ul>
            <li><b>Alternancia automática</b> (recomendado): si una persona vio un video, la siguiente vez ve imágenes, y al revés.</li>
            <li><b>Por prioridad</b>: muestra la campaña con prioridad más alta (el número más bajo).</li>
            <li><b>Solo videos</b> o <b>Solo imágenes</b>: si no hay de ese tipo, muestra el otro.</li>
        </ul>
    </div>
    <div class="demo" data-guion='[["clic", "#s-menu"], ["mostrar", "#s-lista"], ["clic", "#s-sel"], ["ocultar", "#s-lista"], ["mostrar", "#s-panel"], ["clic", "#s-alt"], ["mostrar", "#s-desc"], ["esperar", 900]]'>
        <div class="ventana">
            <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/zonas</span></div>
            <div class="ventana-cuerpo">
                <div class="m-fila"><span><b>Plaza Norte</b></span><span class="m-boton secundario" id="s-menu">⋯</span></div>
                <div class="m-menu aparece" id="s-lista" style="top:58px">
                    <div>Editar</div><div id="s-sel">Selección de campañas</div><div>Campos del formulario</div><div>Respuestas</div>
                </div>
                <div class="aparece" id="s-panel" style="display:grid;gap:8px">
                    <div class="m-titulo">Selección de campañas</div>
                    <div class="m-opciones">
                        <div class="m-opcion" data-grupo="sel" id="s-alt"><b>Alternancia automática</b><small>Recomendado</small></div>
                        <div class="m-opcion activo" data-grupo="sel"><b>Por prioridad</b><small>1 = la más alta</small></div>
                    </div>
                    <div class="m-opciones">
                        <div class="m-opcion" data-grupo="sel"><b>Solo videos</b></div>
                        <div class="m-opcion" data-grupo="sel"><b>Solo imágenes</b></div>
                    </div>
                    <div class="m-ayuda aparece" id="s-desc">El sistema alternará automáticamente entre videos e imágenes.</div>
                </div>
            </div>
        </div>
        @include('ayuda.cursor')
    </div>
</section>

{{-- 7 --}}
<section class="paso" id="paso-7">
    <div>
        <span class="numero">7</span>
        <h2>Revísala antes de que la vea tu cliente</h2>
        <p>En el menú <b>⋯</b> de la zona: <b>Con imágenes</b> abre el portal con el carrusel y <b>Con video</b> con el video. No hace falta estar conectado al hotspot.</p>
        <p>Si no aparece, revisa en orden:</p>
        <ul>
            <li>¿Está <b>Publicada</b> y dentro de sus fechas y días?</li>
            <li>¿La zona tiene <b>otras campañas asignadas</b>? Entonces asígnale también esta.</li>
            <li>¿Es de <b>otro cliente</b>? Las campañas de un cliente no salen en zonas de otro, salvo que se las asignes.</li>
        </ul>
    </div>
    <div class="demo" data-guion='[["esperar", 400], ["mostrar", "#c-img2"], ["esperar", 900], ["mostrar", "#c-img3"], ["esperar", 900], ["clase", "#c-dot2", "on"], ["esperar", 300], ["clase", "#c-dot3", "on"], ["esperar", 1200]]'>
        <div class="celular" style="width:220px">
            <div class="pantalla-cel" style="min-height:380px">
                <div class="cel-cabecera">WiFi de Plaza Norte</div>
                <div class="cel-cuerpo">
                    <div style="position:relative;height:150px;border-radius:10px;overflow:hidden">
                        <div class="cel-anuncio" style="position:absolute;inset:0;height:auto">🖼 Promo café</div>
                        <div class="cel-anuncio aparece" id="c-img2" style="position:absolute;inset:0;height:auto;background:linear-gradient(135deg,#e9d5ff,#c4b5fd);color:#4c1d95">🖼 Menú del día</div>
                        <div class="cel-anuncio aparece" id="c-img3" style="position:absolute;inset:0;height:auto;background:linear-gradient(135deg,#bae6fd,#7dd3fc);color:#0c4a6e">🖼 Sattlink</div>
                    </div>
                    <div style="display:flex;justify-content:center;gap:5px"><i class="punto on"></i><i class="punto" id="c-dot2"></i><i class="punto" id="c-dot3"></i></div>
                    <div class="cel-campo"></div>
                    <div class="cel-boton">Conectar</div>
                </div>
            </div>
        </div>
        <style>.punto { width: 6px; height: 6px; border-radius: 50%; background: #d1d5db; transition: background .3s; } .punto.on { background: #ff5e2c; }</style>
    </div>
</section>

<section class="final">
    <span class="ceja">Listo</span>
    <h2>Tu campaña ya está en el portal.</h2>
    <p>¿Aún no tienes la zona? Empieza por el manual de zonas.</p>
    <div class="botones">
        <a class="btn" href="{{ route('ayuda.zona') }}">Cómo crear una zona →</a>
        <a class="btn sec" href="{{ route('dashboard') }}">Ir al panel</a>
    </div>
</section>
@endsection
