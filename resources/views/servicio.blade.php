@extends('layouts.app')

@section('contenido')

{{-- ============ CABECERA · titular a la izquierda, la pieza del servicio a la derecha (como la portada) ============ --}}
<section class="contenedor grid items-center gap-y-10 pt-6 pb-16 md:grid-cols-12 md:gap-x-6 md:pt-10 md:pb-24">
    <div class="min-w-0 md:col-span-6" data-intro>
        <nav class="navegacion flex flex-wrap items-center gap-2 opacity-70" aria-label="Ruta">
            <a class="hover:text-cereza" href="{{ route('inicio') }}#servicios">Servicios</a>
            <span aria-hidden="true">/</span>
            <a class="hover:text-cereza" href="{{ route('inicio') }}#area-{{ $servicio['area'] }}">{{ $area['nombre'] }}</a>
        </nav>
        <h1 class="altez-h1 mt-8 text-[clamp(2.75rem,6vw,5.75rem)] [overflow-wrap:anywhere]">
            <span class="block">{{ $servicio['nombre'] }}</span><span class="altez-acento mt-1 text-[clamp(2rem,4.2vw,4rem)] text-cereza">{{ $servicio['lema'] }}</span>
        </h1>
        <p class="altez-entradilla mt-6 opacity-85">{{ $servicio['resumen'] }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a class="altez-boton altez-boton--principal max-sm:w-full max-sm:justify-center" href="{{ $enlaceWhatsapp }}" target="_blank" rel="noopener" data-iman>Quiero este servicio</a>
            @if ($servicio['incluye'])
                <a class="altez-boton altez-boton--secundario max-sm:w-full max-sm:justify-center" href="#incluye" data-iman>Qué incluye</a>
            @endif
        </div>
    </div>

    {{-- Escaparate: halo del color del servicio, la pieza con su animación propia y un aviso --}}
    <div class="relative md:col-span-6">
        <div class="{{ $tema['fondo'] }} relative grid aspect-square max-h-[560px] w-full place-items-center overflow-hidden rounded-[44px] md:aspect-[5/6]" data-escaparate>
            <img class="relative z-10 w-[62%] sombra-3d" src="/img/3d/{{ $servicio['imagen'] }}.webp" alt="" fetchpriority="high" data-anim="{{ $servicio['anim'] }}">
            <img class="flota absolute top-[8%] right-[8%] z-20 w-[20%] rotate-12 sombra-3d" src="/img/3d/{{ $servicio['flotantes'][0] }}.webp" alt="" data-velocidad="0.4">
            <img class="flota-lenta absolute bottom-[10%] left-[8%] z-20 w-[15%] -rotate-12 sombra-3d" src="/img/3d/{{ $servicio['flotantes'][1] }}.webp" alt="" data-velocidad="0.25">
        </div>
        @if ($servicio['incluye'])
            <div class="aviso bottom-[6%] -left-2 md:-left-8" aria-hidden="true"><span class="aviso__icono aviso__icono--ok">✓</span><div>{{ $servicio['incluye'][0]['titulo'] }}<small>Incluido en el servicio</small></div></div>
        @endif
    </div>
</section>

@include('partials.cinta', ['palabras' => [['texto' => $servicio['nombre'], 'imagen' => $servicio['imagen']], $area['nombre']], 'clases' => $servicio['tema'] === 'negro' ? 'halo-aqua text-negro' : 'bg-negro text-crema', 'direccion' => 1])

{{-- ============ QUÉ INCLUYE · una tarjeta por entregable ============ --}}
@if ($servicio['incluye'])
<section id="incluye" class="contenedor seccion scroll-mt-20">
    <span class="altez-etiqueta opacity-60">Qué incluye</span>
    <h2 class="altez-h2 revelar mt-4">Lo que<span class="altez-acento text-cereza">te llevas.</span></h2>

    <ul class="mt-10 grid gap-4 sm:grid-cols-2 md:mt-14 md:gap-5 lg:grid-cols-4">
        @foreach ($servicio['incluye'] as $item)
            <li class="flex flex-col rounded-m bg-crema-luz p-6 shadow-[0_20px_50px_rgb(27_27_31/.08)] md:p-7" data-tarjeta>
                <span class="font-titulo text-4xl leading-none font-black text-cereza [font-stretch:62%]">0{{ $loop->iteration }}</span>
                <h3 class="altez-h3 mt-8">{{ $item['titulo'] }}</h3>
                <p class="mt-2 text-[15px] leading-snug opacity-75">{{ $item['texto'] }}</p>
            </li>
        @endforeach
    </ul>
</section>
@endif

{{-- ============ PARA QUIÉN ES ============ --}}
@if ($servicio['para'])
<section class="contenedor">
    <div class="halo-negro grid gap-8 rounded-[44px] p-8 text-crema md:grid-cols-12 md:gap-6 md:p-14">
        <h2 class="altez-h2 md:col-span-5">¿Es para ti?<span class="altez-acento text-aqua">si te pasa esto:</span></h2>
        <ul class="lista-check text-lg md:col-span-6 md:col-start-7 md:self-center md:text-xl">
            @foreach ($servicio['para'] as $linea)
                <li>{{ $linea }}</li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- ============ CÓMO LO TRABAJAMOS · pasos propios del servicio ============ --}}
@if ($servicio['pasos'])
<section class="contenedor seccion">
    <span class="altez-etiqueta opacity-60">Paso a paso</span>
    <h2 class="altez-h2 revelar mt-4">Cómo lo<span class="altez-acento text-cereza">trabajamos.</span></h2>

    <ol class="mt-10 grid gap-x-6 gap-y-10 sm:grid-cols-2 md:mt-14 {{ count($servicio['pasos']) === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-4' }}">
        @foreach ($servicio['pasos'] as $paso)
            <li class="revelar border-t-2 border-negro pt-5" style="transition-delay: {{ $loop->index * 90 }}ms">
                <span class="altez-etiqueta text-cereza">Paso 0{{ $loop->iteration }}</span>
                <h3 class="altez-h3 mt-3">{{ $paso['titulo'] }}</h3>
                <p class="mt-2 opacity-75">{{ $paso['texto'] }}</p>
            </li>
        @endforeach
    </ol>
</section>
@endif

{{-- ============ PREGUNTAS FRECUENTES ============ --}}
@if ($servicio['preguntas'])
<section class="contenedor grid gap-8 border-t border-negro/10 pt-12 pb-[var(--altez-seccion)] md:grid-cols-12 md:gap-6 md:pt-16">
    <div class="md:col-span-4">
        <span class="altez-etiqueta opacity-60">Dudas</span>
        <h2 class="altez-h2 revelar mt-4">Preguntas<span class="altez-acento text-cereza">frecuentes.</span></h2>
    </div>
    <div class="md:col-span-7 md:col-start-6">
        @foreach ($servicio['preguntas'] as $pregunta)
            <details class="group border-b border-negro/10 first:border-t" @if ($loop->first) open @endif>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-5 text-lg font-semibold md:text-xl [&::-webkit-details-marker]:hidden">
                    {{ $pregunta['p'] }}
                    <span class="grid size-9 flex-none place-items-center rounded-full bg-negro text-crema transition duration-300 ease-altez group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="altez-texto pb-6 opacity-80">{{ $pregunta['r'] }}</p>
            </details>
        @endforeach
    </div>
</section>
@endif

{{-- ============ MÁS DEL ÁREA + SIGUIENTE ============ --}}
<section class="contenedor grid gap-12 border-t border-negro/10 pt-12 md:grid-cols-12 md:gap-6 md:pt-16">
    <div class="md:col-span-5">
        <p class="altez-etiqueta opacity-60">Más de {{ mb_strtolower($area['nombre']) }}</p>
        <ul class="mt-6">
            @foreach ($hermanos as $h)
                <li class="revelar border-b border-negro/10 first:border-t" style="transition-delay: {{ $loop->index * 60 }}ms">
                    <a class="group flex items-center justify-between gap-4 py-4 text-lg font-semibold" href="{{ route('servicio', $h['slug']) }}">
                        <span class="transition duration-300 ease-altez group-hover:translate-x-1.5 group-hover:text-cereza">{{ $h['nombre'] }}</span>
                        <span class="text-naranja" aria-hidden="true">↗</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    @php $temaSig = config("altez.temas.{$siguiente['tema']}"); @endphp
    <a href="{{ route('servicio', $siguiente['slug']) }}" class="group {{ $temaSig['fondo'] }} {{ $temaSig['texto'] }} relative flex min-h-80 flex-col justify-between overflow-hidden rounded-[44px] p-8 md:col-span-6 md:col-start-7 md:p-10">
        <span class="altez-etiqueta relative z-10 opacity-80">Siguiente servicio</span>
        <span class="relative z-10 max-w-[60%]">
            <span class="block text-[clamp(1.75rem,3vw,2.5rem)] leading-[1.05] font-bold tracking-tight">{{ $siguiente['nombre'] }}</span>
            <span class="altez-acento mt-1 text-[clamp(1.5rem,2.4vw,2rem)] {{ $temaSig['acento'] }}">{{ $siguiente['lema'] }}</span>
            <span class="mt-5 inline-block text-2xl text-naranja transition duration-300 ease-altez group-hover:translate-x-2" aria-hidden="true">→</span>
        </span>
        <img class="absolute top-1/2 right-6 w-2/5 max-w-56 -translate-y-1/2 sombra-3d transition duration-500 ease-altez group-hover:rotate-[-6deg] group-hover:scale-105" src="/img/3d/{{ $siguiente['imagen'] }}.webp" alt="" loading="lazy">
    </a>
</section>

@include('partials.contacto', [
    'enlace' => $enlaceWhatsapp,
    'texto' => "Cuéntanos de tu marca y qué necesitas en «{$servicio['nombre']}».",
])

@endsection
