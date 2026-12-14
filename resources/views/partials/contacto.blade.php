{{-- Cierre: mini diagnóstico gratis. $enlace: WhatsApp con su mensaje; $texto: frase de apoyo. Sobre cereza todo va en crema. --}}
<section id="diagnostico" class="scroll-mt-24 seccion">
    <div class="contenedor">
        <div class="halo-cereza relative grid min-h-[520px] items-center gap-10 overflow-hidden rounded-[32px] px-6 pt-12 pb-72 text-crema md:grid-cols-12 md:gap-6 md:rounded-[44px] md:px-20 md:py-24" data-escaparate>
            {{-- Grilla inclinada de piezas que corre detrás, a lo Studio.Design. El degradado deja el texto limpio. --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true" data-grilla>
                <div class="absolute -right-[8%] -bottom-[70%] flex h-[150%] w-[110%] -rotate-[28deg] gap-4 max-md:left-[-10%] md:-top-[45%] md:right-[-14%] md:bottom-auto md:h-[200%] md:w-[64%] md:gap-5">
                    @php
                        $columnas = [
                            [['aqua', 'icono-megafono'], ['negro', 'el-corazon'], ['crema', 'icono-grafico'], ['aqua', 'el-like']],
                            [['crema', 'el-burbuja-aqua'], ['aqua', 'icono-camara'], ['negro', 'el-estrella'], ['crema', 'icono-pincel']],
                            [['negro', 'el-chispas'], ['crema', 'el-corazon'], ['aqua', 'el-burbuja-crema'], ['negro', 'el-flecha-curva']],
                        ];
                    @endphp
                    @foreach ($columnas as $piezas)
                        <div class="flex-1" data-columna data-direccion="{{ $loop->even ? 1 : -1 }}">
                            @for ($vuelta = 0; $vuelta < 2; $vuelta++)
                                @foreach ($piezas as [$color, $imagen])
                                    <div class="halo-{{ $color }} mb-4 grid aspect-[4/5] place-items-center rounded-m md:mb-5"><img class="w-1/2 sombra-3d" src="/img/3d/{{ $imagen }}.webp" alt="" loading="lazy"></div>
                                @endforeach
                            @endfor
                        </div>
                    @endforeach
                </div>
                <div class="absolute inset-0 bg-gradient-to-b from-cereza from-45% via-cereza/70 via-60% to-transparent md:bg-gradient-to-r md:from-cereza-sombra/95 md:from-25% md:via-cereza/80 md:via-55% md:to-cereza/0"></div>
            </div>

            <div class="relative z-10 md:col-span-6">
                <span class="altez-etiqueta opacity-80">Mini diagnóstico gratis</span>
                <h2 class="altez-h2 revelar mt-4">¿Qué le falta<br>a tu marca?<span class="altez-acento">Te lo decimos gratis.</span></h2>
                <p class="altez-entradilla mt-6">{{ $texto ?? 'Escríbenos por WhatsApp con el nombre de tu negocio. Revisamos tus redes y te decimos qué mejorar, sin costo y sin compromiso.' }}</p>
                <a class="altez-boton altez-boton--whatsapp mt-8 max-md:w-full max-md:justify-center" href="{{ $enlace ?? $wa('Hola ALTEZ, quiero mi mini diagnóstico gratis') }}" target="_blank" rel="noopener">Pedir mi mini diagnóstico →</a>
                <p class="mt-5 text-sm opacity-80">Y antes de firmar un plan, editamos una pieza de muestra con tu material, sin costo.</p>
            </div>

        </div>
    </div>
</section>
