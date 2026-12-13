@extends('ayuda.layout')

@section('titulo', 'Cómo crear una zona')
@section('descripcion', 'Paso a paso para dar de alta un hotspot en i-Free: datos, registro, autenticación del MikroTik, apariencia del portal e instalación.')

@section('contenido')
@php $dominio = parse_url(config('ifree.portal_url'), PHP_URL_HOST) ?: request()->getHost(); @endphp

<section class="portada">
    <span class="ceja">Manual · 8 pasos · 10 minutos</span>
    <h1>Cómo crear una zona en i-Free</h1>
    <p class="lead">Una <b>zona</b> es un hotspot: un MikroTik con su portal cautivo, sus campañas y sus métricas. Aquí ves cada pantalla tal como aparece en el panel, desde el alta hasta que el primer celular se conecta.</p>
    <ol class="indice">
        <li><a href="#paso-1"><b>1</b> Nueva zona</a></li>
        <li><a href="#paso-2"><b>2</b> Datos generales</a></li>
        <li><a href="#paso-3"><b>3</b> Registro</a></li>
        <li><a href="#paso-4"><b>4</b> Autenticación</a></li>
        <li><a href="#paso-5"><b>5</b> Apariencia</a></li>
        <li><a href="#paso-6"><b>6</b> Formulario</a></li>
        <li><a href="#paso-7"><b>7</b> MikroTik</a></li>
        <li><a href="#paso-8"><b>8</b> Prueba</a></li>
    </ol>
</section>

{{-- 1 --}}
<section class="paso" id="paso-1">
    <div>
        <span class="numero">1</span>
        <h2>Entra a Zonas y pulsa «Nueva zona»</h2>
        <p>En el menú del panel abre <b>Zonas</b>. Ahí están todos tus hotspots; el botón <b>Nueva zona</b> está arriba a la derecha.</p>
    </div>
    <div class="demo" data-guion='[["esperar", 500], ["clic", "#nz"], ["mostrar", "#nueva"], ["esperar", 900]]'>
        <div class="ventana">
            <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/zonas</span></div>
            <div class="ventana-cuerpo">
                <div class="m-titulo">Zonas <span class="m-boton" id="nz">＋ Nueva zona</span></div>
                <div class="m-sub">Hotspots, su portal cautivo y sus campañas · 2 zonas</div>
                <div class="m-fila"><span>Plaza Norte</span><span class="m-insignia">Formulario</span></div>
                <div class="m-fila"><span>Hotel Centro</span><span class="m-insignia gris">Sin registro</span></div>
                <div class="aparece" id="nueva" style="position:absolute;inset:0;background:#fff;padding:16px;display:grid;gap:10px;align-content:start">
                    <div class="m-titulo">Nueva zona</div>
                    <div class="m-sub">Datos generales · Registro y acceso · Apariencia · Telegram</div>
                    <div class="m-campo"><span class="m-etiqueta">Nombre</span><div class="m-caja"><span class="m-valor" data-ph="Ej. EXPO MX-ISP 2026"></span></div></div>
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
        <h2>Ponle nombre y, si quieres, una URL propia</h2>
        <p><b>Nombre</b> es como la verás en el panel y en los reportes.</p>
        <p><b>ID personalizado</b> es opcional: cambia la dirección a la que apunta el MikroTik (solo letras, números y guiones). Sirve para conservar la URL de un MikroTik que ya estaba configurado. Si lo dejas vacío se usa el número de la zona.</p>
    </div>
    <div class="demo" data-guion='[["clic", "#c-nombre"], ["escribir", "#c-nombre", "Parque Central"], ["clic", "#c-id"], ["escribir", "#c-id", "parque-central"], ["mostrar", "#c-url"], ["esperar", 800]]'>
        <div class="ventana">
            <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/zonas/crear</span></div>
            <div class="ventana-cuerpo">
                <div class="m-titulo">Datos generales</div>
                <div class="m-campo" id="c-nombre"><span class="m-etiqueta">Nombre</span><div class="m-caja"><span class="m-valor" data-ph="Ej. EXPO MX-ISP 2026"></span></div></div>
                <div class="m-campo" id="c-id"><span class="m-etiqueta">ID personalizado para la URL <span class="m-sub">(opcional)</span></span><div class="m-caja"><span class="m-valor" data-ph="ej. expo-mx-isp"></span></div>
                    <div class="m-ayuda">El MikroTik apuntará a <span class="aparece" id="c-url" style="display:inline-block;font-family:ui-monospace,Menlo,monospace;color:#18181b">{{ $dominio }}/login_formulario/parque-central</span></div>
                </div>
            </div>
        </div>
        @include('ayuda.cursor')
    </div>
</section>

{{-- 3 --}}
<section class="paso" id="paso-3">
    <div>
        <span class="numero">3</span>
        <h2>Decide qué le pides a la persona</h2>
        <ul>
            <li><b>Formulario</b>: nombre, teléfono, correo o los campos que quieras. Es el que da datos para prospectar y para la rifa.</li>
            <li><b>Redes Sociales</b>: entra con su cuenta.</li>
            <li><b>Sin Registro</b>: ve la publicidad y se conecta.</li>
        </ul>
        <p>Con <b>«No quiero registrarme»</b> la persona puede conectarse sin llenar el formulario.</p>
        <div class="nota"><b>Para la rifa</b>, el formulario necesita un campo de tipo <b>Teléfono</b>. Los campos se agregan después de guardar (paso 6).</div>
    </div>
    <div class="demo" data-guion='[["clic", "#r-form"], ["mostrar", "#r-aviso"], ["clic", "#r-no"], ["esperar", 900]]'>
        <div class="ventana">
            <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/zonas/crear</span></div>
            <div class="ventana-cuerpo">
                <div class="m-titulo">Registro y acceso</div>
                <span class="m-etiqueta">Tipo de registro</span>
                <div class="m-opciones">
                    <div class="m-opcion" data-grupo="reg" id="r-form"><b>Formulario</b><small>Pide datos</small></div>
                    <div class="m-opcion" data-grupo="reg"><b>Redes Sociales</b><small>Con su cuenta</small></div>
                    <div class="m-opcion activo" data-grupo="reg"><b>Sin Registro</b><small>Solo publicidad</small></div>
                </div>
                <div class="m-ayuda aparece" id="r-aviso">Para la rifa, el formulario necesita un campo de tipo <b>Teléfono</b>. Los campos se agregan después de guardar la zona.</div>
                <div class="m-check" id="r-no">Mostrar el botón "No quiero registrarme"</div>
            </div>
        </div>
        @include('ayuda.cursor')
    </div>
</section>

{{-- 4 --}}
<section class="paso" id="paso-4">
    <div>
        <span class="numero">4</span>
        <h2>Elige cómo conecta el MikroTik</h2>
        <ul>
            <li><b>Sin Autenticación</b>: conecta solo al terminar la cuenta regresiva. Es el más común para WiFi gratis.</li>
            <li><b>PIN</b>: la persona escribe un PIN (un usuario del hotspot).</li>
            <li><b>Usuario y Contraseña</b>: usuarios creados en el MikroTik.</li>
        </ul>
        <p>La <b>cuenta regresiva</b> son los segundos que se muestra la campaña antes de dar acceso (mínimo 5). Entre 10 y 15 segundos funciona bien.</p>
        <div class="nota"><b>Sin Autenticación</b> usa el <i>trial</i> del MikroTik: hay que activarlo en el perfil del hotspot (paso 7).</div>
    </div>
    <div class="demo" data-guion='[["clic", "#a-sin"], ["clic", "#a-seg"], ["escribir", "#a-seg", "15"], ["esperar", 900]]'>
        <div class="ventana">
            <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/zonas/crear</span></div>
            <div class="ventana-cuerpo">
                <span class="m-etiqueta">Autenticación en el MikroTik</span>
                <div class="m-opciones">
                    <div class="m-opcion" data-grupo="auth"><b>PIN</b><small>Pide un PIN (usuario del MikroTik).</small></div>
                    <div class="m-opcion" data-grupo="auth"><b>Usuario y Contraseña</b><small>Creados en el MikroTik.</small></div>
                    <div class="m-opcion" data-grupo="auth" id="a-sin"><b>Sin Autenticación</b><small>Conecta al terminar la cuenta regresiva.</small></div>
                </div>
                <div class="m-campo" id="a-seg" style="max-width:220px"><span class="m-etiqueta">Cuenta regresiva</span><div class="m-caja" style="display:flex;justify-content:space-between"><span class="m-valor" data-ph="5"></span><span class="m-sub">segundos</span></div></div>
            </div>
        </div>
        @include('ayuda.cursor')
    </div>
</section>

{{-- 5 --}}
<section class="paso" id="paso-5">
    <div>
        <span class="numero">5</span>
        <h2>Dale la apariencia del lugar</h2>
        <p><b>Tema</b>: hay 7 listos (Clásico, Evento, Bosque, Océano, Uva, Noche y Carbón) y <b>Personalizado</b>, donde eliges el color principal, los fondos y el texto de tu marca. El teléfono de la izquierda del formulario cambia al momento, y si el texto no se lee bien el panel te avisa.</p>
        <p><b>Mensaje de bienvenida</b>: una línea arriba del portal, por ejemplo «Bienvenido · WiFi cortesía de Parque Central».</p>
        <p>Al final pulsa <b>Guardar cambios</b>. «Ver vista previa» muestra lo guardado, así que guarda primero.</p>
    </div>
    <div class="demo" data-guion='[["clic", "#t-evento"], ["clase", "#cel", "tema-evento"], ["clic", "#t-msg"], ["escribir", "#t-msg", "WiFi del Parque Central"], ["escribir", "#cel-msg", "WiFi del Parque Central"], ["clic", "#t-guardar"], ["mostrar", "#t-ok"], ["esperar", 900]]'>
        <div style="display:grid;grid-template-columns:minmax(0,1fr) 190px;gap:16px;align-items:center">
            <div class="ventana">
                <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/zonas/crear</span></div>
                <div class="ventana-cuerpo">
                    <span class="m-etiqueta">Tema</span>
                    <div class="m-opciones">
                        <div class="m-opcion activo" data-grupo="tema"><b>Clásico</b><small>Naranja sobre claro</small></div>
                        <div class="m-opcion" data-grupo="tema" id="t-evento"><b>Evento</b><small>Azul marino y dorado</small></div>
                    </div>
                    <div class="m-campo" id="t-msg"><span class="m-etiqueta">Mensaje de bienvenida</span><div class="m-caja"><span class="m-valor" data-ph="Ej. Bienvenido · WiFi cortesía de…"></span></div></div>
                    <div class="m-pie"><span class="m-insignia aparece" id="t-ok" style="align-self:center">Zona guardada</span><span class="m-boton" id="t-guardar">Guardar cambios</span></div>
                </div>
            </div>
            <div class="celular" id="cel">
                <div class="pantalla-cel">
                    <div class="cel-cabecera"><span class="m-valor" id="cel-msg" data-ph="Bienvenido"></span></div>
                    <div class="cel-cuerpo">
                        <div class="cel-anuncio">Tu anuncio</div>
                        <div class="cel-campo"></div>
                        <div class="cel-campo"></div>
                        <div class="cel-boton">Conectar</div>
                    </div>
                </div>
            </div>
        </div>
        @include('ayuda.cursor')
    </div>
</section>

{{-- 6 --}}
<section class="paso" id="paso-6">
    <div>
        <span class="numero">6</span>
        <h2>Arma el formulario</h2>
        <p>Solo si elegiste <b>Formulario</b>. En la lista de zonas abre el menú <b>⋯</b> y entra a <b>Campos del formulario</b>.</p>
        <ul>
            <li><b>Texto</b> con «nombre» en el campo: pide nombre y apellido.</li>
            <li><b>Teléfono</b>: 10 dígitos, sin lada. Es el que usa la rifa.</li>
            <li><b>Correo</b>: avisa si escriben «gmial.com» en vez de «gmail.com».</li>
            <li><b>Seleccionar</b>: lista de opciones. Con <b>«Cargar estados de México»</b> se llenan los 32 estados más «Fuera de México».</li>
        </ul>
    </div>
    <div class="demo" data-guion='[["clic", "#f-menu"], ["mostrar", "#f-lista-menu"], ["clic", "#f-campos"], ["ocultar", "#f-lista-menu"], ["mostrar", "#f-panel"], ["mostrar", "#f-1"], ["mostrar", "#f-2"], ["mostrar", "#f-3"], ["mostrar", "#f-4"], ["clic", "#f-estados"], ["mostrar", "#f-ok"], ["esperar", 900]]'>
        <div class="ventana">
            <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/zonas</span></div>
            <div class="ventana-cuerpo">
                <div class="m-fila"><span><b>Parque Central</b> <span class="m-sub">parque-central</span></span><span class="m-boton secundario" id="f-menu">⋯</span></div>
                <div class="m-menu aparece" id="f-lista-menu" style="top:58px">
                    <div>Editar</div><div>Selección de campañas</div><div id="f-campos">Campos del formulario</div><div>Respuestas</div><div>Descargar login.html</div>
                </div>
                <div class="aparece" id="f-panel" style="display:grid;gap:8px">
                    <div class="m-titulo">Campos del formulario</div>
                    <div class="m-fila aparece" id="f-1"><span>Nombre completo</span><span class="m-insignia gris">Texto</span></div>
                    <div class="m-fila aparece" id="f-2"><span>Teléfono</span><span class="m-insignia gris">Teléfono</span></div>
                    <div class="m-fila aparece" id="f-3"><span>Correo</span><span class="m-insignia gris">Correo</span></div>
                    <div class="m-fila aparece" id="f-4"><span>Estado</span><span style="display:flex;gap:6px;align-items:center"><span class="m-insignia aparece" id="f-ok">33 opciones</span><span class="m-boton secundario" id="f-estados">Cargar estados de México</span></span></div>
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
        <h2>Instálalo en el MikroTik</h2>
        <ul>
            <li>Desde el menú <b>⋯</b> de la zona descarga <b>login.html</b> y <b>alogin.html</b>.</li>
            <li>En Winbox abre <b>Files</b> y súbelos a la carpeta <code>hotspot/</code>, reemplazando los que hay.</li>
            <li>En <b>IP → Hotspot → Walled Garden</b> permite <code>{{ $dominio }}</code> para HTTP, y en <b>Walled Garden IP</b> para HTTPS.</li>
            <li>Si elegiste <b>Sin Autenticación</b>, activa <code>trial</code> en el perfil del servidor hotspot (login-by). Con PIN o usuario, crea los usuarios del hotspot.</li>
        </ul>
        <div class="nota verde"><b>Tiene respaldo:</b> si el servidor de i-Free no responde en unos segundos, el login.html conecta directo con el trial del MikroTik (si está activo) y nadie se queda sin internet.</div>
        <p>El menú ⋯ también tiene <b>Instrucciones de instalación</b> con estos pasos y la URL exacta de tu zona.</p>
    </div>
    <div class="demo" data-guion='[["clic", "#m-menu"], ["mostrar", "#m-lista"], ["clic", "#m-login"], ["clic", "#m-alogin"], ["ocultar", "#m-lista"], ["mostrar", "#m-winbox"], ["mostrar", "#m-a1"], ["mostrar", "#m-a2"], ["mostrar", "#m-wg"], ["esperar", 900]]'>
        <div class="ventana">
            <div class="ventana-barra"><i></i><i></i><i></i><span>{{ $dominio }}/admin/zonas</span></div>
            <div class="ventana-cuerpo">
                <div class="m-fila"><span><b>Parque Central</b></span><span class="m-boton secundario" id="m-menu">⋯</span></div>
                <div class="m-menu aparece" id="m-lista" style="top:58px">
                    <div>Campos del formulario</div><div id="m-login">Descargar login.html</div><div id="m-alogin">Descargar alogin.html</div><div>Instrucciones de instalación</div>
                </div>
                <div class="aparece" id="m-winbox" style="display:grid;gap:6px;background:#f4f4f5;border-radius:10px;padding:10px">
                    <div class="m-sub"><b style="color:#18181b">Winbox</b> · Files</div>
                    <div class="m-fila" style="background:#fff"><span class="m-sub">hotspot/</span><span class="m-insignia gris">carpeta</span></div>
                    <div class="m-fila aparece" id="m-a1" style="background:#fff"><span class="m-sub">hotspot/login.html</span><span class="m-insignia">subido</span></div>
                    <div class="m-fila aparece" id="m-a2" style="background:#fff"><span class="m-sub">hotspot/alogin.html</span><span class="m-insignia">subido</span></div>
                    <div class="m-fila aparece" id="m-wg" style="background:#fff"><span class="m-sub">Walled Garden · {{ $dominio }}</span><span class="m-insignia">allow</span></div>
                </div>
            </div>
        </div>
        @include('ayuda.cursor')
    </div>
</section>

{{-- 8 --}}
<section class="paso" id="paso-8">
    <div>
        <span class="numero">8</span>
        <h2>Pruébalo con tu celular</h2>
        <p>Conéctate al WiFi: debe abrir el portal, mostrar la campaña, contar los segundos y conectarte.</p>
        <p>Sin ir al lugar puedes revisarlo desde el menú <b>⋯</b>: <b>Portal</b>, <b>Con imágenes</b> y <b>Con video</b> abren la vista previa. Esos links también sirven para enseñárselo a un cliente.</p>
        <p>Desde ese mismo menú: <b>Respuestas</b> (quién se registró) y <b>Vincular Telegram</b> (avisos de cada registro).</p>
    </div>
    <div class="demo" data-guion='[["esperar", 400], ["clic", "#p-btn"], ["mostrar", "#p-3"], ["esperar", 650], ["mostrar", "#p-2"], ["esperar", 650], ["mostrar", "#p-1"], ["esperar", 650], ["mostrar", "#p-ok"], ["esperar", 1200]]'>
        <div class="celular" style="width:220px">
            <div class="pantalla-cel" style="min-height:380px">
                <div class="cel-cabecera">WiFi del Parque Central</div>
                <div class="cel-cuerpo">
                    <div class="cel-anuncio" style="height:120px">Tu anuncio</div>
                    <div class="cel-campo"></div>
                    <div class="cel-campo"></div>
                    <div class="cel-boton" id="p-btn">Conectar</div>
                </div>
                <div class="aparece" id="p-3" style="position:absolute;inset:0;display:grid;place-items:center;background:rgba(15,23,42,.88);color:#fff;font-size:54px;font-weight:700">3</div>
                <div class="aparece" id="p-2" style="position:absolute;inset:0;display:grid;place-items:center;background:rgba(15,23,42,.92);color:#fff;font-size:54px;font-weight:700">2</div>
                <div class="aparece" id="p-1" style="position:absolute;inset:0;display:grid;place-items:center;background:rgba(15,23,42,.96);color:#fff;font-size:54px;font-weight:700">1</div>
                <div class="aparece" id="p-ok" style="position:absolute;inset:0;display:grid;place-items:center;align-content:center;gap:6px;background:#10b981;color:#fff;font-size:16px;font-weight:700;text-align:center"><span style="font-size:40px">✓</span>¡Conectado!</div>
            </div>
        </div>
        @include('ayuda.cursor')
    </div>
</section>

<section class="final">
    <span class="ceja">Siguiente</span>
    <h2>Tu zona está lista. Ahora súbele publicidad.</h2>
    <p>Sin campañas asignadas, la zona muestra las campañas activas de su cliente y las globales. El siguiente manual explica cómo controlarlo.</p>
    <div class="botones">
        <a class="btn" href="{{ route('ayuda.campana') }}">Cómo subir una campaña →</a>
        <a class="btn sec" href="{{ route('dashboard') }}">Ir al panel</a>
    </div>
</section>
@endsection
