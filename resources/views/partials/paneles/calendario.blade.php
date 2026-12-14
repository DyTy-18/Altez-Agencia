{{-- 01 · Planificamos: calendario de contenido (ejemplo) --}}
@php
    $chips = [2 => ['reel', 'Reel · Promo'], 4 => ['carrusel', 'Carrusel'], 6 => ['historia', 'Historias'], 8 => ['grabacion', 'Grabación'], 9 => ['reel', 'Reel'], 11 => ['anuncio', 'Anuncio'], 13 => ['carrusel', 'Carrusel'], 16 => ['reel', 'Reel'], 18 => ['historia', 'Historias'], 20 => ['reel', 'Reel'], 22 => ['grabacion', 'Grabación'], 23 => ['reel', 'Reel'], 25 => ['carrusel', 'Carrusel'], 27 => ['anuncio', 'Anuncio'], 30 => ['reel', 'Reel']];
@endphp
<div class="panel-escena" data-panel>
    <div class="panel__fondo halo-aqua"></div>
    <div class="panel" data-panel-tarjeta>
        <div class="panel__barra"><span class="panel__titulo">Calendario de contenido</span><span class="panel__etiqueta">Ejemplo</span></div>
        <div class="panel__cuerpo">
            <div class="cal">
                @foreach (['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $dia)
                    <div class="cal__dia">{{ $dia }}</div>
                @endforeach
                <div class="cal__celda cal__celda--fuera"></div><div class="cal__celda cal__celda--fuera"></div>
                @for ($d = 1; $d <= 30; $d++)
                    <div class="cal__celda">{{ $d }}@isset($chips[$d])<span class="chip chip--{{ $chips[$d][0] }}" data-chip>{{ $chips[$d][1] }}</span>@endisset</div>
                @endfor
                <div class="cal__celda cal__celda--fuera"></div><div class="cal__celda cal__celda--fuera"></div><div class="cal__celda cal__celda--fuera"></div>
            </div>
            <div class="leyenda">
                <span><i class="bg-aqua"></i>Reel</span>
                <span><i class="bg-[#F6D5C4]"></i>Carrusel</span>
                <span><i class="bg-[#EFE3F7]"></i>Historia</span>
                <span><i class="bg-[#FBD3DA]"></i>Anuncio</span>
                <span><i class="bg-negro"></i>Grabación</span>
            </div>
        </div>
    </div>
    <img class="icono3d -top-14 right-1 w-14 md:-right-10 rotate-[8deg] md:-top-20 md:w-28" src="/img/3d/icono-grafico.webp" alt="" loading="lazy" data-icono>
    <div class="aviso top-[28%] -left-2" data-aviso><span class="aviso__icono aviso__icono--ok">✓</span><div>Guion aprobado<small>Reel «Promo de temporada»</small></div></div>
    <div class="aviso right-1.5 bottom-1" data-aviso><span class="aviso__icono aviso__icono--hora">◷</span><div>Grabación martes 10:00<small>Sesión del mes</small></div></div>
</div>
