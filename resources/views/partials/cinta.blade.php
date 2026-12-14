{{-- Cinta de palabras que se desplaza con el scroll. $palabras: textos o ['texto', 'imagen'], $clases (fondo y color), $direccion (1 o -1) --}}
<div class="overflow-hidden py-5 md:py-7 {{ $clases ?? 'halo-aqua text-negro' }}" data-cinta aria-hidden="true">
    <div class="flex w-max items-center gap-8 whitespace-nowrap md:gap-12" data-cinta-pista data-direccion="{{ $direccion ?? -1 }}">
        @for ($i = 0; $i < 4; $i++)
            @foreach ($palabras as $palabra)
                @php $palabra = is_array($palabra) ? $palabra : ['texto' => $palabra]; @endphp
                <span class="flex items-center gap-4">
                    @isset($palabra['imagen'])
                        <img class="size-12 object-contain md:size-16" src="/img/3d/{{ $palabra['imagen'] }}.webp" alt="" loading="lazy" data-cinta-icono>
                    @endisset
                    <span class="font-titulo text-5xl leading-none font-black uppercase [font-stretch:62%] md:text-7xl">{{ $palabra['texto'] }}</span>
                </span>
                <span class="size-3 shrink-0 rounded-full bg-naranja md:size-4"></span>
            @endforeach
        @endfor
    </div>
</div>
