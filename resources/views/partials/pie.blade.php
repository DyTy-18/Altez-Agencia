<footer class="bg-negro text-crema">
    <div class="contenedor grid gap-12 pt-16 pb-12 md:grid-cols-12 md:pt-20">
        <div class="md:col-span-4">
            <img src="/img/logo/altez-logo-horizontal-fondo-oscuro.svg" alt="ALTEZ" width="147" height="40" class="h-10 w-auto">
            <p class="mt-4 text-sm opacity-60">Agencia de marketing digital<br>La Paz · Santa Cruz, Bolivia</p>
            <a class="altez-boton altez-boton--whatsapp mt-8 !px-5 !py-3.5 !text-[15px]" href="{{ $whatsapp }}" target="_blank" rel="noopener">WhatsApp 76706369</a>
        </div>

        <div class="grid grid-cols-2 gap-10 md:col-span-8 lg:grid-cols-4">
            @foreach (config('altez.areas') as $areaPie)
                <div>
                    <p class="altez-etiqueta mb-4 opacity-50">{{ $areaPie['nombre'] }}</p>
                    <ul class="navegacion space-y-2.5">
                        @foreach ($areaPie['servicios'] as $servicioPie)
                            <li><a class="transition hover:text-aqua" href="{{ route('servicio', $servicioPie['slug']) }}">{{ $servicioPie['nombre'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            <div>
                <p class="altez-etiqueta mb-4 opacity-50">Redes</p>
                <ul class="navegacion space-y-2.5">
                    <li><a class="transition hover:text-aqua" href="{{ $instagram }}" target="_blank" rel="noopener">Instagram @altez.agencia</a></li>
                    <li><a class="transition hover:text-aqua" href="{{ $facebook }}" target="_blank" rel="noopener">Facebook · ALTEZ Agencia</a></li>
                    <li><a class="transition hover:text-aqua" href="{{ $linkedin }}" target="_blank" rel="noopener">LinkedIn · ALTEZ</a></li>
                </ul>
            </div>
            <div>
                <p class="altez-etiqueta mb-4 opacity-50">Navegación</p>
                <ul class="navegacion space-y-2.5">
                    @foreach ($menu as $item)
                        <li><a class="transition hover:text-aqua" href="{{ $item['href'] }}">{{ $item['texto'] }}</a></li>
                    @endforeach
                    <li><a class="transition hover:text-aqua" href="/#diagnostico">Mini diagnóstico</a></li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Socio tecnológico: logo de DyTy en su versión para fondos oscuros --}}
    <div class="contenedor flex flex-wrap items-center gap-4 border-t border-crema/[.12] py-6">
        <span class="altez-etiqueta opacity-50">Socio tecnológico</span>
        <a class="inline-flex items-center transition hover:-translate-y-0.5 hover:opacity-80" href="https://dyty.dev" target="_blank" rel="noopener" aria-label="DyTy, socio tecnológico">
            <img src="/img/logo/dyty-logotipo-oscuro.png" alt="DyTy" width="64" height="24" class="h-6 w-auto" loading="lazy">
        </a>
    </div>

    <div class="contenedor flex flex-wrap justify-between gap-2 border-t border-crema/[.12] py-6 text-[13px] opacity-50">
        <span>© {{ date('Y') }} ALTEZ · Agencia de marketing digital</span>
        <span>{{ config('altez.mostrar_precios') ? 'Precios en bolivianos' : 'La Paz · Santa Cruz' }}</span>
    </div>
</footer>
