@extends('layouts.app')

@section('contenido')

{{-- ============ PORTADA · titular + escena del kit (halo aqua, íconos 3D, lazo y avisos) ============ --}}
@php
    // Íconos de la escena: posición, tamaño y giro como en landing/panel-portada del kit.
    // raton: cuánto siguen al cursor; dispersar: hacia dónde se abren al bajar (en % de su tamaño).
    $iconos = [
        ['imagen' => 'icono-megafono', 'clases' => 'top-[26%] left-[22%] w-[46%] -rotate-[8deg] z-[3]', 'raton' => 14, 'dispersar' => [0, -10]],
        ['imagen' => 'icono-camara', 'clases' => 'top-[6%] right-[2%] w-[30%] rotate-[10deg] z-[3]', 'raton' => -22, 'dispersar' => [40, -60]],
        ['imagen' => 'icono-grafico', 'clases' => 'right-[4%] bottom-[12%] w-[27%] rotate-[6deg] z-[3]', 'raton' => 18, 'dispersar' => [50, 40]],
        ['imagen' => 'el-corazon', 'clases' => 'top-[6%] left-[6%] w-[19%] -rotate-[14deg] z-[3]', 'raton' => -28, 'dispersar' => [-60, -60]],
        ['imagen' => 'el-chispas', 'clases' => 'top-[12%] left-[44%] w-[13%] z-[3]', 'raton' => 32, 'dispersar' => [0, -120]],
        ['imagen' => 'el-like', 'clases' => 'bottom-[2%] -left-[4%] w-[22%] -rotate-[10deg] blur-[5px] z-[4]', 'raton' => 36, 'dispersar' => [-70, 60]],
    ];
@endphp
<section class="relative overflow-hidden" data-portada>
    <div class="contenedor grid items-center gap-y-6 pt-8 pb-16 md:grid-cols-12 md:gap-x-6 md:pt-12 md:pb-24">

        <div class="relative z-20 md:col-span-6" data-intro>
            <span class="altez-etiqueta block">Agencia de marketing digital · Bolivia</span>
            <h1 class="altez-h1 altez-display mt-5">
                <span class="block">Tus redes,</span><span class="altez-acento text-cereza">en orden.</span>
            </h1>
            <p class="altez-entradilla mt-6">Planificamos, grabamos, publicamos y medimos tu contenido cada mes, con un objetivo claro: que más clientes te escriban por WhatsApp.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a class="altez-boton altez-boton--principal max-sm:w-full max-sm:justify-center" href="#diagnostico" data-iman>Pide tu mini diagnóstico gratis</a>
                <a class="altez-boton altez-boton--secundario max-sm:w-full max-sm:justify-center" href="#planes" data-iman>Ver planes</a>
            </div>
            <p class="mt-5 text-sm"><span class="font-semibold">📍 Atendemos La Paz y Santa Cruz</span> <span class="opacity-65">· Te respondemos por WhatsApp · 76706369</span></p>
        </div>

        {{-- Escena: anillos, halo aqua, palabra en contorno, lazo, íconos y avisos --}}
        <div class="relative mx-auto aspect-square w-full max-w-[380px] max-md:mt-6 md:col-span-6 md:max-w-[560px]" aria-hidden="true" data-escena-portada>
            <div class="absolute inset-[-6%] rounded-full border-[1.5px] border-negro/10" data-anillo></div>
            <div class="absolute inset-[-16%] rounded-full border-[1.5px] border-negro/[.07]" data-anillo></div>
            <div class="absolute inset-[4%] rounded-full bg-[radial-gradient(circle_at_50%_45%,var(--color-aqua-luz)_0%,var(--color-aqua)_46%,var(--color-aqua-sombra)_100%)] shadow-[inset_0_-30px_80px_rgb(63_143_149/.45),0_40px_90px_rgb(63_143_149/.25)]" data-halo></div>
            <span class="palabra-contorno absolute top-1/2 left-1/2 z-[1] -translate-1/2 text-[clamp(5.5rem,15vw,14rem)]" data-palabra-portada>Redes</span>

            <svg class="lazo absolute inset-0 z-[2] h-full w-full overflow-visible" viewBox="0 0 600 600" fill="none">
                <defs><linearGradient id="lazo-portada" x1="0" x2="1"><stop offset="0" stop-color="#FF8A5C"/><stop offset="1" stop-color="#E8460C"/></linearGradient></defs>
                <path data-trazo pathLength="1" d="M-30 470 C 90 540, 230 380, 330 400 S 470 470, 560 150" stroke="url(#lazo-portada)" stroke-width="14" stroke-linecap="round"/>
                <polygon class="punta" points="538,150 576,104 588,162" fill="#E8460C"/>
            </svg>

            @foreach ($iconos as $icono)
                <img class="absolute {{ $icono['clases'] }} {{ $loop->even ? 'flota' : 'flota-lenta' }} drop-shadow-[0_18px_22px_rgb(27_27_31/.22)]" src="/img/3d/{{ $icono['imagen'] }}.webp" alt="" @if ($loop->first) fetchpriority="high" @endif
                     data-icono-portada data-raton="{{ $icono['raton'] }}" data-dispersar="{{ implode(',', $icono['dispersar']) }}">
            @endforeach

            <div class="aviso top-[42%] -left-[2%] z-[5] md:-left-[6%]" data-aviso><span class="aviso__icono aviso__icono--ok">✓</span><div>Guion aprobado<small>Video 3 de este mes</small></div></div>
            <div class="aviso -right-[1%] -bottom-[2%] z-[5]" data-aviso><span class="aviso__icono aviso__icono--hora">◷</span><div>Publicación programada<small>Jueves · 19:00</small></div></div>
        </div>
    </div>
</section>

@include('partials.cinta', ['palabras' => config('altez.franja'), 'clases' => 'bg-negro text-crema'])

{{-- ============ SERVICIOS · dos áreas, índice editorial ============ --}}
<section id="servicios" class="relative scroll-mt-20 seccion">
    <div class="contenedor">
        <div class="grid items-end gap-6 md:grid-cols-12">
            <div class="md:col-span-7">
                <span class="altez-etiqueta opacity-60">Servicios</span>
                <h2 class="altez-h2 revelar mt-4">¿Qué hacemos<span class="altez-acento text-cereza">por tu marca?</span></h2>
            </div>
            <p class="altez-texto opacity-80 md:col-span-4 md:col-start-9" data-palabras>Dos áreas que trabajan juntas. Una hace que te vean; la otra, que te recuerden. Las dos empujan hacia lo mismo: que te escriban.</p>
        </div>

        @foreach (config('altez.areas') as $clave => $area)
            <div class="mt-20 border-t border-negro/10 pt-12 md:mt-28 md:pt-16" id="area-{{ $clave }}">

                {{-- Cabecera del área: nombre en grande, acento y cuántos servicios incluye --}}
                <div class="grid items-end gap-6 md:grid-cols-12">
                    <div class="min-w-0 md:col-span-7">
                        <p class="font-titulo text-[min(15vw,7rem)] leading-[.85] font-black whitespace-nowrap uppercase [font-stretch:62%]" data-area-nombre>{{ $area['nombre'] }}</p>
                        <p class="altez-acento mt-2 text-[clamp(1.75rem,3vw,2.75rem)] text-cereza">{{ $area['acento'] }}</p>
                    </div>
                    <div class="md:col-span-4 md:col-start-9">
                        <span class="inline-flex items-center gap-2 rounded-full bg-negro px-3.5 py-2 text-xs font-bold tracking-[.1em] text-crema uppercase">{{ count($area['servicios']) }} servicios</span>
                        <p class="mt-4 opacity-80">{{ $area['texto'] }}</p>
                    </div>
                </div>

                {{-- Tarjetas: cada servicio con su color, su pieza 3D y lo que hace. La primera va destacada. --}}
                <div class="mt-10 grid gap-4 sm:grid-cols-2 md:mt-12 md:gap-5 lg:grid-cols-3">
                    @foreach ($area['servicios'] as $s)
                        @php $t = config("altez.temas.{$s['tema']}"); $grande = $loop->first; @endphp
                        <a href="{{ route('servicio', $s['slug']) }}"
                           class="{{ $t['fondo'] }} {{ $t['texto'] }} group relative isolate flex min-h-[360px] flex-col overflow-hidden rounded-m p-6 shadow-[0_20px_50px_rgb(27_27_31/.10)] transition-[translate,box-shadow] duration-500 ease-altez hover:-translate-y-1.5 hover:shadow-[0_30px_70px_rgb(27_27_31/.18)] md:p-8 {{ $grande ? 'sm:col-span-2 lg:min-h-[400px]' : '' }}"
                           data-tarjeta>
                            {{-- La pieza 3D va entera dentro de la tarjeta: arriba a la derecha (o a la derecha en la destacada) y nunca pisa el texto --}}
                            <img class="pointer-events-none absolute -z-10 sombra-3d transition-transform duration-700 ease-altez group-hover:scale-110 group-hover:-rotate-6 top-6 right-6 h-36 w-auto max-w-[55%] object-contain md:h-40 {{ $grande ? 'sm:top-1/2 sm:right-10 sm:h-auto md:h-auto sm:w-[36%] sm:max-w-none sm:-translate-y-1/2' : '' }}"
                                 src="/img/3d/{{ $s['imagen'] }}.webp" alt="" loading="lazy">

                            <div class="mt-auto pt-40 md:pt-44 {{ $grande ? 'sm:max-w-[58%] sm:pt-0 md:pt-0' : '' }}">
                                <h3 class="font-bold tracking-tight {{ $grande ? 'text-3xl md:text-5xl' : 'text-2xl md:text-[28px]' }} leading-[1.05]">{{ $s['nombre'] }}</h3>
                                <p class="altez-acento mt-1.5 {{ $t['acento'] }} {{ $grande ? 'text-[26px] md:text-[34px]' : 'text-[22px]' }}">{{ $s['lema'] }}</p>
                                <p class="mt-4 text-[15px] leading-snug opacity-80 {{ $grande ? 'md:text-base' : '' }}">{{ $s['resumen'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ============ CÓMO TRABAJAMOS · escenario fijo: los cuatro pasos se arman uno tras otro al bajar ============ --}}
<section id="como-trabajamos" class="scroll-mt-20 border-t border-negro/10 pt-[var(--altez-seccion)]">
    <div class="contenedor">
        <span class="altez-etiqueta opacity-60">Cómo trabajamos</span>
        <h2 class="altez-h2 revelar mt-4">Un mes con ALTEZ<span class="altez-acento text-cereza">en cuatro pasos.</span></h2>
    </div>

    {{-- En escritorio el JS lo fija (clase .escenario-activo); en móvil o sin movimiento los pasos van uno debajo de otro --}}
    <div class="escenario" data-escenario>
        <div class="contenedor escenario__marco">
            <div class="escenario__pasos" data-pasos>
                @foreach (config('altez.pasos') as $paso)
                    <article class="grid items-center gap-8 py-12 md:grid-cols-12 md:gap-6 md:py-16" data-paso>
                        <div class="min-w-0 md:col-span-5" data-paso-texto>
                            <span class="inline-flex items-center gap-2.5 rounded-full bg-crema-luz py-2 pr-3.5 pl-2 text-[13px] font-bold tracking-[.1em] uppercase shadow-[0_4px_14px_rgb(27_27_31/.06)]">
                                <b class="grid size-[26px] place-items-center rounded-full bg-negro text-xs tracking-normal text-crema">0{{ $loop->iteration }}</b>{{ $paso['nombre'] }}
                            </span>
                            <h3 class="altez-h2 mt-6">{{ $paso['titulo'] }}<span class="altez-acento text-cereza">{{ $paso['acento'] }}</span></h3>
                            <p class="altez-texto mt-5">{{ $paso['texto'] }}</p>
                            <ul class="lista-check mt-6 text-base">
                                @foreach ($paso['lista'] as $item)
                                    <li data-item>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="min-w-0 md:col-span-7 md:col-start-6" data-paso-panel>
                            @include("partials.paneles.{$paso['panel']}")
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Indicador: qué paso estás viendo --}}
            <ol class="escenario__indicador" aria-hidden="true">
                @foreach (config('altez.pasos') as $paso)
                    <li class="flex-1" data-indicador>
                        <span class="flex items-center gap-2 text-xs font-bold tracking-widest uppercase opacity-40 transition" data-indicador-texto>0{{ $loop->iteration }} <span class="max-lg:hidden">{{ $paso['nombre'] }}</span></span>
                        <span class="mt-2 block h-1 overflow-hidden rounded-full bg-negro/10"><span class="block h-full origin-left scale-x-0 rounded-full bg-negro" data-indicador-barra></span></span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- ============ DATOS DEL SERVICIO (no son resultados) ============ --}}
<section class="pt-10 pb-[var(--altez-seccion)]" aria-label="Datos del servicio">
    <div class="contenedor">
        <ul class="grid grid-cols-2 border-t-2 border-negro md:grid-cols-4" data-enfoque>
            @foreach (config('altez.datos') as $dato)
                <li class="border-negro/15 py-6 pr-4 max-md:border-b max-md:even:border-l max-md:even:pl-4 md:pt-7 md:pr-6 md:[&+li]:border-l md:[&+li]:pl-6" data-dato>
                    <b class="block font-titulo text-[40px] leading-[.95] font-black uppercase [font-stretch:62%] md:text-[56px]">
                        <span @if ($dato['contar']) data-contar="{{ $dato['contar'] }}" @endif>{{ $dato['valor'] }}</span>
                        <em class="font-acento font-normal normal-case text-cereza">{{ $dato['unidad'] }}</em>
                    </b>
                    <span class="mt-2.5 block text-[15px] leading-snug opacity-75">{{ $dato['texto'] }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ============ DOS CIUDADES ============ --}}
<section class="pb-[var(--altez-seccion)]" aria-label="Ciudades">
    <div class="contenedor">
        <div class="grid items-center gap-8 rounded-[32px] bg-crema-luz px-6 py-9 shadow-[0_30px_80px_rgb(27_27_31/.08)] md:grid-cols-2 md:gap-12 md:rounded-[44px] md:px-16 md:py-14" data-enfoque>
            <div>
                <span class="altez-etiqueta opacity-60">Dónde trabajamos</span>
                <h2 class="altez-h2 revelar mt-3">Dos ciudades,<span class="altez-acento text-cereza">un mismo equipo.</span></h2>
                <p class="altez-texto mt-5">Atendemos negocios en La Paz y en Santa Cruz. Si tienes sedes en las dos, armamos un solo plan con contenido para cada ciudad.</p>
            </div>
            <div class="halo-aqua relative h-48 rounded-m text-negro md:h-56" data-ciudades>
                <svg class="absolute inset-0 h-full w-full" viewBox="0 0 520 200" preserveAspectRatio="none" aria-hidden="true" data-ruta>
                    <path d="M160 60 C 220 10, 300 10, 360 60" fill="none" stroke="#FF5A1F" stroke-width="6" stroke-linecap="round" stroke-dasharray="2 14"/>
                </svg>
                @foreach ([['La Paz', 'LPZ', 'left-[4%]'], ['Santa Cruz', 'SCZ', 'right-[4%]']] as [$ciudad, $codigo, $lado])
                    <div class="absolute top-1/2 {{ $lado }} z-10 flex w-2/5 -translate-y-1/2 flex-col items-center gap-1.5" data-ciudad>
                        <svg class="h-[57px] w-11 drop-shadow-[0_12px_12px_rgb(27_27_31/.28)] md:h-[70px] md:w-[54px]" viewBox="0 0 40 52" aria-hidden="true" data-pin>
                            <defs><radialGradient id="pin-{{ $codigo }}" cx=".35" cy=".3" r=".8"><stop offset="0" stop-color="#FFB08F"/><stop offset=".5" stop-color="#FF5A1F"/><stop offset="1" stop-color="#B83A0C"/></radialGradient></defs>
                            <path d="M20 2C10 2 3 9.6 3 19c0 12.5 17 31 17 31s17-18.5 17-31C37 9.6 30 2 20 2z" fill="url(#pin-{{ $codigo }})"/><circle cx="20" cy="19" r="6.5" fill="#F7EFE3"/>
                        </svg>
                        <b class="font-titulo text-[26px] leading-none font-black uppercase [font-stretch:62%] md:text-[34px]">{{ $ciudad }}</b>
                        <small class="rounded-full bg-negro px-2.5 py-1.5 text-xs font-bold tracking-widest text-crema">{{ $codigo }}</small>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============ PLANES · banda aqua ============ --}}
<section id="planes" class="relative scroll-mt-16 overflow-hidden bg-[radial-gradient(ellipse_at_50%_0%,var(--color-aqua-luz),var(--color-aqua)_45%,var(--color-aqua-sombra)_130%)] seccion">
    {{-- Piezas 3D alrededor de los planes: grandes, nítidas y con paralaje suave para que no se salgan de la banda.
         Las de los costados solo en pantallas anchas, donde hay aire a los lados de las tarjetas. --}}
    @php
        $piezasPlanes = [
            ['imagen' => 'el-estrella', 'clases' => 'top-24 left-[4%] w-20 -rotate-12 md:top-28 md:w-40', 'velocidad' => 0.25],
            ['imagen' => 'el-burbuja-crema', 'clases' => 'top-20 right-[4%] w-24 rotate-[10deg] md:top-24 md:w-44', 'velocidad' => 0.3],
            ['imagen' => 'icono-megafono', 'clases' => 'top-[36%] left-[1%] w-52 -rotate-[10deg] max-xl:hidden', 'velocidad' => 0.4],
            ['imagen' => 'el-corazon', 'clases' => 'top-[40%] right-[2%] w-40 rotate-[12deg] max-xl:hidden', 'velocidad' => 0.45],
            ['imagen' => 'el-chispas', 'clases' => 'bottom-[18%] left-[5%] w-28 max-xl:hidden', 'velocidad' => 0.2],
            ['imagen' => 'el-like', 'clases' => 'bottom-[14%] right-[5%] w-36 -rotate-[8deg] max-xl:hidden', 'velocidad' => 0.3],
        ];
    @endphp
    @foreach ($piezasPlanes as $pieza)
        <img class="icono3d {{ $pieza['clases'] }} {{ $loop->even ? 'flota' : 'flota-lenta' }} drop-shadow-[0_24px_30px_rgb(27_27_31/.28)]" src="/img/3d/{{ $pieza['imagen'] }}.webp" alt="" loading="lazy" data-velocidad="{{ $pieza['velocidad'] }}">
    @endforeach

    <div class="contenedor relative z-10">
        <div class="mx-auto mb-14 max-w-3xl text-center">
            <span class="altez-etiqueta">Planes mensuales</span>
            <h2 class="altez-h2 revelar mt-4">Contenido<span class="altez-acento text-cereza">todos los meses.</span></h2>
            <p class="altez-entradilla mx-auto mt-5">Elige según cuánto quieres crecer.</p>
        </div>

        <div class="grid items-stretch gap-7 md:grid-cols-3 md:gap-6">
            @foreach (config('altez.planes') as $plan)
                @php $d = $plan['destacado']; @endphp
                <div class="relative flex flex-col rounded-m px-6 pt-8 pb-6 md:px-7 {{ $d ? 'bg-negro text-crema shadow-[0_34px_80px_rgb(27_27_31/.35)] max-md:order-first md:-translate-y-4' : 'bg-crema shadow-[0_24px_60px_rgb(27_27_31/.16)]' }}" data-plan>
                    @if ($d)
                        <span class="absolute -top-3.5 left-7 rounded-full bg-cereza px-3.5 py-2 text-xs font-bold tracking-[.08em] text-crema uppercase">Recomendado</span>
                    @endif
                    <h3 class="font-titulo text-[44px] leading-none font-black uppercase [font-stretch:62%]">{{ $plan['nombre'] }}</h3>
                    <p class="altez-acento mt-2 mb-5 text-[22px] leading-tight {{ $d ? 'text-aqua' : 'text-cereza' }}">{{ $plan['para'] }}</p>
                    <div class="border-b border-[rgb(127_127_127/.25)] pb-5">
                        @if (config('altez.mostrar_precios'))
                            <b class="font-titulo text-6xl leading-none font-black [font-stretch:62%]">{{ $plan['precio'] }}</b> <span class="text-[15px] opacity-65">/ mes</span>
                        @else
                            <span class="font-semibold">Precio por WhatsApp</span>
                        @endif
                    </div>
                    <p class="mt-5 mb-3 text-[15px] font-bold">{{ $plan['resumen'] }}</p>
                    <ul class="lista-flecha mb-7 flex-1">
                        @foreach ($plan['incluye'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                    <a class="altez-boton w-full justify-center {{ $d ? 'altez-boton--principal altez-boton--invertido' : 'altez-boton--secundario' }}" href="{{ $wa("Hola ALTEZ, me interesa el plan {$plan['nombre']}") }}" target="_blank" rel="noopener">Quiero este plan</a>
                </div>
            @endforeach
        </div>

        <div class="mt-11 flex flex-wrap justify-center gap-x-3.5 gap-y-2.5 text-center text-sm font-medium max-md:flex-col">
            <span class="rounded-full bg-crema-luz/55 px-4 py-2.5">10 % menos con contrato de 3 meses</span>
            <span class="rounded-full bg-crema-luz/55 px-4 py-2.5">El presupuesto de anuncios se paga aparte a Meta o TikTok (recomendado desde Bs 300/mes)</span>
        </div>

        <div class="mx-auto mt-6 flex max-w-[980px] items-center gap-6 rounded-m border-2 border-negro bg-crema px-6 py-5 shadow-[0_20px_50px_rgb(27_27_31/.16)] max-md:flex-col max-md:text-center" data-plan>
            <img class="w-[76px] flex-none" src="/img/3d/el-burbuja-aqua.webp" alt="" loading="lazy" data-girar>
            <div class="flex-1">
                <b class="block text-xl leading-snug">¿Necesitas algo distinto? <em class="font-acento text-[1.15em] font-normal text-cereza">Pregunta por un paquete personalizado.</em></b>
                <span class="mt-1.5 block text-[15px] opacity-75">¿Tienes sedes en La Paz y Santa Cruz? Armamos un plan para las dos ciudades.</span>
            </div>
            <a class="altez-boton altez-boton--principal max-md:w-full max-md:justify-center" href="{{ $wa('Hola ALTEZ, quiero preguntar por un paquete personalizado') }}" target="_blank" rel="noopener">Preguntar por WhatsApp</a>
        </div>
    </div>
</section>

@include('partials.contacto')

@endsection
