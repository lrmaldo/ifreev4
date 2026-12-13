@php
    $dominio = parse_url(config('ifree.portal_url'), PHP_URL_HOST) ?: request()->getHost();
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · Ayuda i-Free</title>
    <meta name="description" content="@yield('descripcion')">
    <meta property="og:title" content="@yield('titulo') · i-Free by Sattlink">
    <meta property="og:description" content="@yield('descripcion')">
    <meta property="og:image" content="{{ asset('img/Logo i-Free.png') }}">
    <meta name="theme-color" content="#0b0f19">
    <link rel="icon" href="{{ asset('img/Logo i-Free.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    <style>
        :root {
            --tinta: #0b0f19; --tinta-2: #121a2c; --tinta-3: #1b2540; --linea: rgba(255,255,255,.09);
            --texto: #f3f5fa; --suave: #a9b3c9; --naranja: #ff3f00; --naranja-2: #ff8a55; --oro: #ffb020; --verde: #2fd38a;
            /* Pantallas simuladas: imitan el panel de i-Free (claro, botones índigo) */
            --ui-fondo: #ffffff; --ui-gris: #f4f4f5; --ui-linea: #e4e4e7; --ui-texto: #18181b; --ui-suave: #71717a; --ui-indigo: #4f46e5;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; background: var(--tinta); color: var(--texto); font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; line-height: 1.55; -webkit-font-smoothing: antialiased; }
        a { color: inherit; }
        .contenedor { width: min(1120px, 100% - 32px); margin-inline: auto; }
        h1, h2, h3 { margin: 0; line-height: 1.1; letter-spacing: -.02em; }
        .ceja { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--naranja-2); }
        .ceja::before { content: ''; width: 18px; height: 2px; background: currentColor; border-radius: 2px; }

        /* Barra superior */
        .barra { position: sticky; top: 0; z-index: 20; background: rgba(11,15,25,.82); backdrop-filter: blur(10px); border-bottom: 1px solid var(--linea); }
        .barra .contenedor { display: flex; align-items: center; justify-content: space-between; gap: 16px; height: 60px; }
        .marca { display: flex; align-items: center; gap: 10px; text-decoration: none; font-weight: 600; }
        .marca img { height: 26px; filter: brightness(0) invert(1); }
        .marca span { color: var(--suave); font-weight: 500; font-size: 14px; }
        .barra nav { display: flex; gap: 6px; flex-wrap: wrap; }
        .barra nav a { text-decoration: none; font-size: 14px; color: var(--suave); padding: 6px 10px; border-radius: 8px; }
        .barra nav a:hover, .barra nav a[aria-current] { color: var(--texto); background: var(--tinta-3); }

        /* Portada */
        .portada { padding: 72px 0 40px; }
        .portada h1 { font-size: clamp(34px, 5.4vw, 60px); margin-top: 14px; max-width: 820px; }
        .portada .lead { color: var(--suave); font-size: clamp(16px, 1.7vw, 19px); max-width: 680px; margin: 18px 0 0; }
        .indice { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 28px; padding: 0; list-style: none; counter-reset: paso; }
        .indice a { display: inline-flex; gap: 8px; align-items: center; text-decoration: none; font-size: 14px; padding: 8px 12px; border: 1px solid var(--linea); border-radius: 999px; color: var(--suave); }
        .indice a:hover { color: var(--texto); border-color: var(--naranja-2); }
        .indice a b { color: var(--naranja-2); font-weight: 600; }

        /* Pasos */
        .paso { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 6fr); gap: 48px; align-items: center; padding: 64px 0; border-top: 1px solid var(--linea); }
        .paso .numero { display: inline-grid; place-items: center; width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, var(--naranja), var(--oro)); color: #160800; font-weight: 700; }
        .paso h2 { font-size: clamp(24px, 3vw, 34px); margin-top: 16px; }
        .paso p { color: var(--suave); margin: 14px 0 0; }
        .paso ul { color: var(--suave); margin: 14px 0 0; padding-left: 20px; }
        .paso li { margin-top: 6px; }
        .paso b, .paso strong { color: var(--texto); font-weight: 600; }
        .paso code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .9em; background: var(--tinta-3); padding: 2px 6px; border-radius: 6px; color: var(--texto); }
        .nota { margin-top: 18px; padding: 14px 16px; border-radius: 14px; background: rgba(255,176,32,.08); border: 1px solid rgba(255,176,32,.28); color: #ffe2a8; font-size: 15px; }
        .nota b { color: var(--oro); }
        .nota.verde { background: rgba(47,211,138,.08); border-color: rgba(47,211,138,.3); color: #c8f5df; }
        .nota.verde b { color: var(--verde); }

        .ventana b, .ventana strong, .celular b { color: inherit; }

        /* Demo animada */
        .demo { position: relative; border-radius: 18px; background: var(--tinta-2); border: 1px solid var(--linea); padding: 18px; box-shadow: 0 30px 60px -30px rgba(0,0,0,.7); overflow: hidden; }
        .ventana { background: var(--ui-fondo); color: var(--ui-texto); border-radius: 12px; overflow: hidden; font-size: 13px; line-height: 1.4; }
        .ventana-barra { display: flex; align-items: center; gap: 6px; padding: 9px 12px; background: var(--ui-gris); border-bottom: 1px solid var(--ui-linea); }
        .ventana-barra i { width: 9px; height: 9px; border-radius: 50%; background: #d4d4d8; }
        .ventana-barra span { margin-left: 8px; flex: 1; background: #fff; border: 1px solid var(--ui-linea); border-radius: 6px; padding: 3px 8px; color: var(--ui-suave); font-size: 11px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .ventana-cuerpo { padding: 16px; display: grid; gap: 12px; position: relative; min-height: 250px; align-content: start; }
        .m-titulo { font-size: 16px; font-weight: 600; display: flex; justify-content: space-between; align-items: center; gap: 8px; }
        .m-sub { color: var(--ui-suave); font-size: 12px; }
        .m-etiqueta { font-weight: 500; font-size: 12px; margin-bottom: 4px; display: block; }
        .m-campo .m-caja { border: 1px solid #d4d4d8; border-radius: 8px; padding: 7px 10px; min-height: 32px; transition: border-color .2s, box-shadow .2s; }
        .m-campo.enfoque .m-caja { border-color: var(--ui-indigo); box-shadow: 0 0 0 3px rgba(79,70,229,.18); }
        .m-valor:empty::before { content: attr(data-ph); color: #a1a1aa; }
        .m-campo.enfoque .m-valor::after { content: '|'; color: var(--ui-indigo); animation: parpadeo 1s steps(1) infinite; margin-left: 1px; }
        .m-ayuda { color: var(--ui-suave); font-size: 11px; margin-top: 4px; }
        .m-ayuda .m-valor { font-family: ui-monospace, Menlo, monospace; color: var(--ui-texto); }
        .m-opciones { display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 8px; }
        .m-opcion { border: 1px solid var(--ui-linea); border-radius: 10px; padding: 9px 10px; transition: border-color .2s, background .2s, box-shadow .2s; }
        .m-opcion b { display: block; font-weight: 600; font-size: 12px; }
        .m-opcion small { color: var(--ui-suave); font-size: 11px; }
        .m-opcion.activo { border-color: var(--ui-indigo); background: #eef2ff; box-shadow: 0 0 0 1px var(--ui-indigo); }
        .m-check { display: flex; gap: 8px; align-items: center; font-size: 12px; }
        .m-check::before { content: ''; width: 15px; height: 15px; border-radius: 4px; border: 1px solid #a1a1aa; flex: none; transition: background .2s; }
        .m-check.activo::before { background: var(--ui-indigo) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='white'%3E%3Cpath d='M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z'/%3E%3C/svg%3E") center/11px no-repeat; border-color: var(--ui-indigo); }
        .m-boton { display: inline-flex; align-items: center; justify-content: center; gap: 6px; border-radius: 8px; padding: 7px 12px; font-weight: 600; font-size: 12px; background: var(--ui-indigo); color: #fff; transition: transform .15s, filter .15s; white-space: nowrap; }
        .m-boton.secundario { background: #fff; color: var(--ui-texto); border: 1px solid #d4d4d8; }
        .m-boton.activo { transform: scale(.94); filter: brightness(1.15); }
        .m-fila { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 8px 10px; border: 1px solid var(--ui-linea); border-radius: 8px; }
        .m-fila .m-sub { font-family: ui-monospace, Menlo, monospace; }
        .m-insignia { display: inline-block; font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 999px; background: #ecfdf5; color: #047857; }
        .m-insignia.gris { background: var(--ui-gris); color: var(--ui-suave); }
        .m-pie { display: flex; justify-content: flex-end; gap: 8px; padding-top: 4px; }
        .m-menu { position: absolute; right: 16px; width: 200px; background: #fff; border: 1px solid var(--ui-linea); border-radius: 10px; box-shadow: 0 12px 30px rgba(0,0,0,.18); padding: 4px; z-index: 3; }
        .m-menu div { padding: 6px 9px; border-radius: 6px; font-size: 12px; }
        .m-menu div.activo, .m-menu div.brillo { background: #eef2ff; color: var(--ui-indigo); }
        .m-archivo { display: flex; align-items: center; gap: 10px; border: 1px dashed #a1a1aa; border-radius: 10px; padding: 10px; }
        .m-archivo .icono { width: 44px; height: 32px; border-radius: 6px; background: var(--ui-gris); display: grid; place-items: center; color: var(--ui-suave); font-size: 16px; flex: none; }

        /* Apariciones */
        .aparece { opacity: 0; transform: translateY(6px); transition: opacity .35s, transform .35s; pointer-events: none; }
        .aparece.visible { opacity: 1; transform: none; }
        .brillo { animation: brillo 1.4s ease-out 2; }

        /* Cursor */
        .cursor { position: absolute; left: 0; top: 0; width: 22px; height: 22px; z-index: 10; opacity: 0; pointer-events: none; transition: transform .7s cubic-bezier(.45,.05,.25,1), opacity .3s; filter: drop-shadow(0 2px 3px rgba(0,0,0,.35)); }
        .cursor::after { content: ''; position: absolute; left: -9px; top: -9px; width: 18px; height: 18px; border-radius: 50%; background: rgba(255,63,0,.45); opacity: 0; transform: scale(.3); }
        .cursor.clic::after { animation: onda .45s ease-out; }

        /* Celular */
        .celular { width: 190px; margin-inline: auto; border-radius: 28px; background: #05070d; padding: 9px; border: 1px solid #2a3350; }
        .celular .pantalla-cel { border-radius: 20px; overflow: hidden; min-height: 330px; background: #f9fafb; color: #1f2937; transition: background .4s, color .4s; font-size: 11px; position: relative; }
        .cel-cabecera { padding: 14px 12px 10px; text-align: center; font-weight: 700; background: #ff5e2c; color: #fff; transition: background .4s; }
        .cel-cuerpo { padding: 12px; display: grid; gap: 8px; }
        .cel-campo { height: 24px; border-radius: 6px; border: 1px solid #e5e7eb; background: #fff; transition: background .4s, border-color .4s; }
        .cel-boton { height: 28px; border-radius: 8px; background: #ff5e2c; color: #fff; font-weight: 700; display: grid; place-items: center; transition: background .4s; }
        .cel-anuncio { height: 92px; border-radius: 10px; background: linear-gradient(135deg, #ffd3c2, #ffb69e); display: grid; place-items: center; font-weight: 700; color: #7a2a10; }
        .tema-evento .pantalla-cel { background: #071229; color: #fff; }
        .tema-evento .cel-cabecera { background: #0b1a3d; color: #f5b82e; }
        .tema-evento .cel-campo { background: #15295a; border-color: rgba(255,255,255,.18); }
        .tema-evento .cel-boton { background: linear-gradient(#ffd75a, #e0922e); color: #1a1300; }

        /* Llamado final */
        .final { margin: 40px 0 80px; padding: 40px; border-radius: 24px; background: radial-gradient(120% 140% at 100% 0%, rgba(255,63,0,.22), transparent 55%), var(--tinta-2); border: 1px solid var(--linea); display: grid; gap: 18px; }
        .final h2 { font-size: clamp(24px, 3vw, 34px); }
        .final p { color: var(--suave); margin: 0; }
        .botones { display: flex; flex-wrap: wrap; gap: 10px; }
        .btn { display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-weight: 600; padding: 12px 18px; border-radius: 12px; background: var(--naranja); color: #fff; }
        .btn.sec { background: transparent; border: 1px solid var(--linea); color: var(--texto); }
        footer { border-top: 1px solid var(--linea); padding: 28px 0 40px; color: var(--suave); font-size: 14px; }

        @keyframes parpadeo { 50% { opacity: 0; } }
        @keyframes onda { from { opacity: 1; transform: scale(.3); } to { opacity: 0; transform: scale(2.2); } }
        @keyframes brillo { 0% { box-shadow: 0 0 0 0 rgba(255,63,0,.55); } 100% { box-shadow: 0 0 0 10px rgba(255,63,0,0); } }

        @media (max-width: 860px) {
            .paso { grid-template-columns: 1fr; gap: 28px; padding: 48px 0; }
            .barra nav { display: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
        @media print {
            @page { size: A4; margin: 14mm; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            *, *::before, *::after { transition: none !important; animation: none !important; }
            .barra, .cursor, .final .botones { display: none !important; }
            .paso, .final, .tabla-casos div { break-inside: avoid; }
            .paso { padding: 28px 0; gap: 24px; }
            .portada { padding-top: 10px; }
        }
    </style>
</head>
<body>
    <header class="barra">
        <div class="contenedor">
            <a class="marca" href="{{ route('ayuda') }}"><img src="{{ asset('img/Logo i-Free.png') }}" alt="i-Free"><span>Centro de ayuda</span></a>
            <nav aria-label="Manuales">
                <a href="{{ route('ayuda.zona') }}" @if (request()->routeIs('ayuda.zona')) aria-current="page" @endif>Crear una zona</a>
                <a href="{{ route('ayuda.campana') }}" @if (request()->routeIs('ayuda.campana')) aria-current="page" @endif>Subir una campaña</a>
            </nav>
        </div>
    </header>

    <main class="contenedor">
        @yield('contenido')
    </main>

    <footer>
        <div class="contenedor">i-Free by Sattlink · Portal cautivo con publicidad y métricas para hotspots MikroTik.</div>
    </footer>

    <script>
    // Cada .demo[data-guion] reproduce su guion en bucle mientras está a la vista.
    // Acciones: ["clic", sel] ["ir", sel] ["escribir", sel, texto] ["mostrar", sel] ["ocultar", sel]
    //           ["clase", sel, clase] ["quitar", sel, clase] ["esperar", ms]
    (() => {
        const reducido = matchMedia('(prefers-reduced-motion: reduce)').matches;
        const espera = (ms) => new Promise((r) => setTimeout(r, ms));
        const demos = [];

        document.querySelectorAll('[data-guion]').forEach((demo) => {
            const inicial = demo.innerHTML;
            const guion = JSON.parse(demo.dataset.guion);
            const estado = { gen: 0, visible: false };

            const cursor = () => demo.querySelector('.cursor');
            const mover = (el, inst) => {
                const c = cursor();
                if (!c || !el) return;
                const d = demo.getBoundingClientRect(), r = el.getBoundingClientRect();
                c.style.transition = inst ? 'none' : '';
                c.style.transform = `translate(${r.left - d.left + Math.min(r.width / 2, 36)}px, ${r.top - d.top + r.height / 2}px)`;
                c.style.opacity = 1;
            };
            const pulsar = (el) => {
                const c = cursor();
                if (c) { c.classList.remove('clic'); void c.offsetWidth; c.classList.add('clic'); }
                if (el.dataset.grupo) {
                    demo.querySelectorAll(`[data-grupo="${el.dataset.grupo}"]`).forEach((o) => o.classList.toggle('activo', o === el));
                } else if (el.classList.contains('m-boton') || el.closest('.m-menu')) {
                    el.classList.add('activo');
                    setTimeout(() => el.classList.remove('activo'), 260);
                } else {
                    el.classList.toggle('activo');
                }
                if (el.dataset.abre) demo.querySelector(el.dataset.abre)?.classList.add('visible');
                if (el.dataset.cierra) demo.querySelector(el.dataset.cierra)?.classList.remove('visible');
            };

            async function correr(inst) {
                const mio = ++estado.gen;
                demo.innerHTML = inicial;
                const vivo = () => mio === estado.gen;
                const t = (ms) => (inst ? Promise.resolve() : espera(ms));
                for (const [accion, sel, valor] of guion) {
                    if (!vivo()) return;
                    const el = typeof sel === 'string' ? demo.querySelector(sel) : null;
                    switch (accion) {
                        case 'ir': mover(el, inst); await t(750); break;
                        case 'clic': mover(el, inst); await t(750); if (el) pulsar(el); await t(380); break;
                        case 'escribir': {
                            if (!el) break;
                            const v = el.querySelector('.m-valor') || el;
                            const campo = el.closest('.m-campo') || el;
                            campo.classList.add('enfoque');
                            v.textContent = '';
                            if (inst) { v.textContent = valor; } else { for (const ch of valor) { if (!vivo()) return; v.textContent += ch; await t(55); } }
                            campo.classList.remove('enfoque');
                            await t(250);
                            break;
                        }
                        case 'mostrar': el?.classList.add('visible'); await t(420); break;
                        case 'ocultar': el?.classList.remove('visible'); await t(300); break;
                        case 'clase': el?.classList.add(valor); await t(380); break;
                        case 'quitar': el?.classList.remove(valor); break;
                        case 'esperar': await t(sel); break;
                    }
                }
                if (inst) { const c = cursor(); if (c) c.style.opacity = 0; return; }
                await espera(2800);
                if (vivo() && estado.visible) correr(false);
            }

            demos.push({ demo, estado, correr });
        });

        if (reducido || !('IntersectionObserver' in window)) {
            demos.forEach((d) => d.correr(true));
        } else {
            const io = new IntersectionObserver((entradas) => entradas.forEach((e) => {
                const d = demos.find((x) => x.demo === e.target);
                const antes = d.estado.visible;
                d.estado.visible = e.isIntersecting;
                if (e.isIntersecting && !antes) d.correr(false);
            }), { threshold: 0.35 });
            demos.forEach((d) => io.observe(d.demo));
        }

        // Al imprimir o guardar como PDF, cada pantalla queda en su estado final.
        addEventListener('beforeprint', () => demos.forEach((d) => d.correr(true)));
        addEventListener('afterprint', () => demos.forEach((d) => d.estado.visible && d.correr(false)));
    })();
    </script>
</body>
</html>
