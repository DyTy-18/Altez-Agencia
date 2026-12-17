@extends('layouts.app')

@section('contenido')

{{-- ============ CABECERA DEL SERVICIO ============ --}}
<section class="contenedor pt-6 md:pt-10">
    <nav class="navegacion flex flex-wrap items-center gap-2 opacity-70" aria-label="Ruta">
        <a class="hover:text-cereza" href="{{ route('inicio') }}#servicios">Servicios</a>
        <span aria-hidden="true">/</span>
        <a class="hover:text-cereza" href="{{ route('inicio') }}#area-{{ $servicio['area'] }}">{{ $area['nombre'] }}</a>
    </nav>

    <div class="mt-8 grid gap-10 md:grid-cols-12 md:gap-6">
        <h1 class="altez-h1 altez-display min-w-0 md:col-span-8" data-intro>
            <span class="block">{{ $servicio['nombre'] }}</span><span class="altez-acento text-cereza">{{ $servicio['lema'] }}</span>
        </h1>
        <div class="flex flex-col items-start gap-6 md:col-span-4 md:self-end" data-intro>
            <span class="altez-etiqueta">Área de {{ mb_strtolower($area['nombre']) }}</span>
            <a class="altez-boton altez-boton--principal" href="{{ $enlaceWhatsapp }}" target="_blank" rel="noopener" data-iman>Quiero este servicio</a>
        </div>
    </div>
</section>

{{-- ============ ESCAPARATE: la pieza del servicio, con su propia animación ============ --}}
<section class="contenedor mt-12 md:mt-16">
    <div class="{{ $tema['fondo'] }} {{ $tema['texto'] }} relative grid h-[68svh] min-h-[440px] place-items-center overflow-hidden rounded-[44px]" data-escaparate>
        <span class="pointer-events-none absolute top-1/2 left-0 -translate-y-1/2 font-titulo text-[clamp(7rem,22vw,20rem)] leading-none font-black whitespace-nowrap uppercase opacity-10 [font-stretch:62%]" aria-hidden="true" data-marquesina>{{ $area['nombre'] }} · {{ $servicio['nombre'] }} ·</span>

        <img class="relative z-10 max-h-[78%] w-auto max-w-[70%] sombra-3d" src="/img/3d/{{ $servicio['imagen'] }}.webp" alt="" data-anim="{{ $servicio['anim'] }}">

        <img class="flota absolute top-[10%] right-[10%] z-20 w-[18%] max-w-40 rotate-12 sombra-3d" src="/img/3d/{{ $servicio['flotantes'][0] }}.webp" alt="" data-velocidad="0.5">
        <img class="flota-lenta absolute bottom-[12%] left-[10%] z-20 w-[14%] max-w-32 -rotate-12 sombra-3d" src="/img/3d/{{ $servicio['flotantes'][1] }}.webp" alt="" data-velocidad="0.3">
    </div>
</section>

<div class="mt-16 md:mt-24">
    @include('partials.cinta', ['palabras' => [['texto' => $servicio['nombre'], 'imagen' => $servicio['imagen']], $area['nombre']], 'clases' => $servicio['tema'] === 'negro' ? 'halo-aqua text-negro' : 'bg-negro text-crema', 'direccion' => 1])
</div>

{{-- ============ QUÉ ES · el texto se enciende con el scroll ============ --}}
<section class="contenedor seccion grid gap-6 md:grid-cols-12" data-enfoque>
    <span class="altez-etiqueta opacity-60 md:col-span-3">Qué es</span>
    <p class="text-[clamp(1.75rem,3.6vw,3.25rem)] leading-[1.15] font-semibold tracking-tight md:col-span-9" data-palabras>{{ $servicio['resumen'] }}</p>
</section>

{{-- ============ CÓMO LO TRABAJAMOS · tarjetas que se apilan ============ --}}
<section class="contenedor pb-[var(--altez-seccion)]">
    <div class="mb-12 grid gap-6 border-t border-negro/10 pt-12 md:mb-16 md:grid-cols-12 md:pt-16">
        <h2 class="altez-h2 revelar md:col-span-8">Un mes con ALTEZ<span class="altez-acento text-cereza">en cuatro pasos.</span></h2>
    </div>

    @php
        $estilos = [
            ['fondo' => 'halo-aqua text-negro', 'numero' => 'text-negro', 'acento' => 'text-cereza'],
            ['fondo' => 'bg-crema-luz text-negro shadow-tarjeta', 'numero' => 'text-cereza', 'acento' => 'text-cereza'],
            ['fondo' => 'halo-negro text-crema', 'numero' => 'text-aqua', 'acento' => 'text-aqua'],
            ['fondo' => 'halo-cereza text-crema', 'numero' => 'text-crema', 'acento' => 'text-crema'],
        ];
    @endphp
    <ol class="space-y-6">
        @foreach (config('altez.pasos') as $paso)
            @php $e = $estilos[$loop->index % 4]; @endphp
            <li class="sticky {{ $e['fondo'] }} grid min-h-[40svh] gap-6 overflow-hidden rounded-[44px] p-8 md:grid-cols-12 md:p-14" style="top: calc(6rem + {{ $loop->index }} * 1.5rem)" data-apilar>
                <span class="font-titulo text-[clamp(5rem,10vw,9rem)] leading-[.8] font-black [font-stretch:62%] {{ $e['numero'] }} md:col-span-4" data-numero>0{{ $loop->iteration }}</span>
                <div class="md:col-span-7 md:col-start-6 md:self-end">
                    <span class="altez-etiqueta opacity-70">{{ $paso['nombre'] }}</span>
                    <h3 class="mt-3 font-titulo text-[clamp(2rem,3.4vw,3rem)] leading-[.95] font-black uppercase [font-stretch:62%]">{{ $paso['titulo'] }} <span class="font-acento font-normal normal-case {{ $e['acento'] }}">{{ $paso['acento'] }}</span></h3>
                    <p class="mt-3 altez-entradilla opacity-85">{{ $paso['texto'] }}</p>
                </div>
            </li>
        @endforeach
    </ol>
</section>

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
    <a href="{{ route('servicio', $siguiente['slug']) }}" class="group {{ $temaSig['fondo'] }} {{ $temaSig['texto'] }} relative flex min-h-80 flex-col justify-between overflow-hidden rounded-[44px] p-8 md:col-span-6 md:col-start-7 md:p-10" data-enfoque>
        <span class="altez-etiqueta relative z-10 opacity-80">Siguiente servicio</span>
        <span class="relative z-10 max-w-[60%] font-titulo text-[clamp(2.5rem,5vw,4.5rem)] leading-[.92] font-black uppercase [font-stretch:62%]">{{ $siguiente['nombre'] }}<span class="ml-2 inline-block text-naranja transition duration-300 ease-altez group-hover:translate-x-2" aria-hidden="true">→</span></span>
        <img class="absolute -right-4 -bottom-4 w-2/5 max-w-56 sombra-3d transition duration-500 ease-altez group-hover:-translate-y-3 group-hover:rotate-[-6deg]" src="/img/3d/{{ $siguiente['imagen'] }}.webp" alt="" loading="lazy">
    </a>
</section>

@include('partials.contacto', [
    'enlace' => $enlaceWhatsapp,
    'texto' => "Cuéntanos de tu marca y qué necesitas en «{$servicio['nombre']}».",
])

@endsection
