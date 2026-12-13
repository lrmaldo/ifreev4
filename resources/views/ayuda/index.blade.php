@extends('ayuda.layout')

@section('titulo', 'Centro de ayuda')
@section('descripcion', 'Manuales animados de i-Free: cómo crear una zona y cómo subir una campaña al portal cautivo.')

@section('contenido')
<section class="portada">
    <span class="ceja">Centro de ayuda</span>
    <h1>Aprende i-Free en minutos</h1>
    <p class="lead">Manuales paso a paso con las pantallas reales del panel. Puedes mandarle el link a tu cliente o guardarlos como PDF desde el navegador.</p>
</section>
<section class="manuales">
    <a href="{{ route('ayuda.zona') }}">
        <span class="ceja">8 pasos · 10 min</span>
        <h2>Cómo crear una zona</h2>
        <p>Alta del hotspot, registro, autenticación, apariencia, formulario e instalación en el MikroTik.</p>
        <span class="ir">Ver manual →</span>
    </a>
    <a href="{{ route('ayuda.campana') }}">
        <span class="ceja">7 pasos · 5 min</span>
        <h2>Cómo subir una campaña</h2>
        <p>Imagen o video, programación, zonas y la regla que decide qué ve cada portal.</p>
        <span class="ir">Ver manual →</span>
    </a>
</section>
<style>
    .manuales { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; padding-bottom: 80px; }
    .manuales a { text-decoration: none; padding: 28px; border-radius: 20px; background: var(--tinta-2); border: 1px solid var(--linea); display: grid; gap: 12px; transition: border-color .2s, transform .2s; }
    .manuales a:hover { border-color: var(--naranja-2); transform: translateY(-2px); }
    .manuales h2 { font-size: 26px; }
    .manuales p { color: var(--suave); margin: 0; }
    .manuales .ir { color: var(--naranja-2); font-weight: 600; }
</style>
@endsection
