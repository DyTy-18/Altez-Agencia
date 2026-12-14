{{-- 03 · Conectamos: cuentas conectadas (ejemplo) --}}
@php
    $nodos = [
        ['x' => 22, 'y' => 22, 'logo' => 'IG', 'color' => 'linear-gradient(135deg,#F58529,#DD2A7B 55%,#8134AF)', 'nombre' => 'Instagram', 'estado' => 'Conectado'],
        ['x' => 78, 'y' => 22, 'logo' => 'f', 'color' => '#1877F2', 'nombre' => 'Facebook', 'estado' => 'Conectado'],
        ['x' => 22, 'y' => 78, 'logo' => 'W', 'color' => '#25D366', 'nombre' => 'WhatsApp Business', 'estado' => 'Conectado'],
        ['x' => 78, 'y' => 78, 'logo' => '∞', 'color' => '#0866FF', 'nombre' => 'Cuenta publicitaria', 'estado' => 'Conectada'],
    ];
@endphp
<div class="panel-escena" data-panel>
    <div class="panel__fondo halo-negro"></div>
    <div class="panel" data-panel-tarjeta>
        <div class="panel__barra"><span class="panel__titulo">Cuentas conectadas</span><span class="panel__etiqueta">Ejemplo</span></div>
        <div class="red">
            <svg class="lazo" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                @foreach ($nodos as $n)
                    <path data-trazo pathLength="1" d="M50 50 C {{ 50 + ($n['x'] - 50) * .2 }} {{ 50 + ($n['y'] - 50) * .6 }}, {{ 50 + ($n['x'] - 50) * .6 }} {{ $n['y'] }}, {{ $n['x'] }} {{ $n['y'] }}" fill="none" stroke="#FF5A1F" stroke-width="3" stroke-linecap="round" vector-effect="non-scaling-stroke" style="transition-delay: {{ $loop->index * 150 }}ms"/>
                @endforeach
            </svg>
            <div class="centro" data-centro><img src="/img/logo/altez-simbolo-fondo-oscuro.svg" alt="ALTEZ"></div>
            @foreach ($nodos as $n)
                <div class="nodo" style="left: {{ $n['x'] }}%; top: {{ $n['y'] }}%" data-nodo>
                    <span class="nodo__logo" style="background: {{ $n['color'] }}">{{ $n['logo'] }}</span>
                    <div><b>{{ $n['nombre'] }}</b><small>{{ $n['estado'] }}</small></div>
                </div>
            @endforeach
        </div>
    </div>
    <img class="icono3d -top-12 right-1 w-14 md:-top-16 md:-right-10 rotate-[10deg] md:w-28" src="/img/3d/el-burbuja-aqua.webp" alt="" loading="lazy" data-icono>
    <div class="aviso bottom-0.5 left-1/2 -translate-x-1/2" data-aviso><span class="aviso__icono aviso__icono--candado">🔒</span><div>Las cuentas siguen siendo tuyas<small>Acceso como socio, no como dueño</small></div></div>
</div>
