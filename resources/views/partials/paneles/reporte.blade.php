{{-- 04 · Medimos: reporte del mes (datos de ejemplo, sin cifras) --}}
<div class="panel-escena" data-panel>
    <div class="panel__fondo halo-cereza"></div>
    <div class="panel" data-panel-tarjeta>
        <div class="panel__barra"><span class="panel__titulo">Reporte del mes</span><span class="panel__etiqueta">Datos de ejemplo</span></div>
        <div class="panel__cuerpo">
            <div class="metricas">
                <div class="metrica" data-metrica><span>Alcance</span><b>—</b><small>personas</small></div>
                <div class="metrica" data-metrica><span>Mensajes por WhatsApp</span><b>—</b><small>conversaciones</small></div>
                <div class="metrica" data-metrica><span>Costo por mensaje</span><b>Bs —</b><small>promedio</small></div>
            </div>
            <div class="grafico">
                <div class="grafico__cab"><span>Mensajes por semana</span><span>Ilustrativo</span></div>
                <svg class="lazo" viewBox="0 0 600 170" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="lazo-reporte" x1="0" x2="1"><stop offset="0" stop-color="#FF8A5C"/><stop offset="1" stop-color="#E8460C"/></linearGradient>
                        <linearGradient id="area-reporte" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FF5A1F" stop-opacity=".18"/><stop offset="1" stop-color="#FF5A1F" stop-opacity="0"/></linearGradient>
                    </defs>
                    <g stroke="rgba(27,27,31,.08)"><line x1="0" y1="40" x2="600" y2="40"/><line x1="0" y1="85" x2="600" y2="85"/><line x1="0" y1="130" x2="600" y2="130"/></g>
                    <path class="punta" d="M10 140 C 90 150, 140 100, 210 110 S 330 130, 390 80 S 500 40, 560 30 L 560 170 L 10 170 Z" fill="url(#area-reporte)"/>
                    <path data-trazo pathLength="1" d="M10 140 C 90 150, 140 100, 210 110 S 330 130, 390 80 S 500 40, 560 30" fill="none" stroke="url(#lazo-reporte)" stroke-width="7" stroke-linecap="round"/>
                    <polygon class="punta" points="552,18 590,14 572,46" fill="#E8460C"/>
                </svg>
                <div class="grafico__semanas"><span>Semana 1</span><span>Semana 2</span><span>Semana 3</span><span>Semana 4</span></div>
            </div>
        </div>
    </div>
    <img class="icono3d -top-8 left-0 w-16 md:-left-7 -rotate-12 md:w-28" src="/img/3d/el-corazon.webp" alt="" loading="lazy" data-icono>
    <div class="aviso right-6 -bottom-1" data-aviso><span class="aviso__icono aviso__icono--reporte">▤</span><div>Reporte del mes listo<small>Resultados y qué ajustar</small></div></div>
</div>
