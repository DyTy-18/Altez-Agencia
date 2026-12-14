{{-- 02 · Grabamos y editamos: del guion al video (ejemplo) --}}
<div class="panel-escena" data-panel>
    <div class="panel__fondo halo-crema"></div>
    <div class="panel" data-panel-tarjeta>
        <div class="panel__barra"><span class="panel__titulo">Video · Reel de producto</span><span class="panel__etiqueta">Ejemplo</span></div>
        <div class="panel__cuerpo">
            <div class="proceso">
                <div class="etapa">
                    <div class="etapa__cab">Guion <span class="estado estado--listo">Listo</span></div>
                    <div class="guion"><b>Gancho · 0–3 s</b><div class="linea w-[92%]" data-linea></div><div class="linea w-[70%]" data-linea></div></div>
                    <div class="guion"><b>Beneficio</b><div class="linea w-[88%]" data-linea></div><div class="linea w-[60%]" data-linea></div></div>
                    <div class="guion"><b>Cierre</b>Escríbenos por WhatsApp</div>
                </div>
                <div class="etapa">
                    <div class="etapa__cab">Grabación <span class="estado estado--listo">Listo</span></div>
                    @foreach (['Toma 1 · Producto', 'Toma 2 · Detalle', 'Toma 3 · Uso', 'Toma 4 · Cierre'] as $toma)
                        <div class="toma" data-toma><i></i>{{ $toma }}</div>
                    @endforeach
                </div>
                <div class="etapa etapa--video">
                    <div class="etapa__cab">Edición <span class="estado estado--curso">En curso</span></div>
                    <div class="vertical halo-aqua"><img src="/img/3d/icono-camara.webp" alt="" loading="lazy" data-vertical-icono><span class="vertical__play">▶</span><span class="vertical__tiempo"><i data-progreso></i></span></div>
                </div>
            </div>
        </div>
    </div>
    <img class="icono3d -bottom-6 left-0 w-20 md:-left-7 -rotate-[10deg] md:w-32" src="/img/3d/icono-camara.webp" alt="" loading="lazy" data-icono>
    <div class="aviso -top-3.5 right-9" data-aviso><span class="aviso__icono aviso__icono--hora">◷</span><div>Entrega en 5 días hábiles<small>Edición en curso</small></div></div>
    <div class="aviso right-4 bottom-1.5" data-aviso><span class="aviso__icono aviso__icono--ok">✓</span><div>1 ronda de correcciones<small>Incluida en cada video</small></div></div>
</div>
