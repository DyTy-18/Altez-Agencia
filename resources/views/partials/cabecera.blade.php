{{-- Barra flotante translúcida: deja ver, desenfocado y con más color, lo que pasa por debajo --}}
<header class="sticky top-0 z-50 px-2.5 pt-2.5 md:px-4 md:pt-3" data-cabecera>
    <div class="cabecera__barra mx-auto flex h-14 max-w-[1400px] items-center justify-between gap-6 rounded-[16px] border border-crema-luz/60 bg-crema/60 pr-2 pl-4 backdrop-blur-xl backdrop-saturate-[1.8] md:h-[60px] md:pl-6" data-cabecera-barra>
        <a href="{{ route('inicio') }}" aria-label="ALTEZ, inicio">
            <img src="/img/logo/altez-logo-horizontal-fondo-claro.svg" alt="ALTEZ" width="132" height="36" class="h-7 w-auto md:h-8">
        </a>

        <nav class="ml-auto hidden items-center gap-8 md:flex" aria-label="Principal">
            @foreach ($menu as $item)
                <a href="{{ $item['href'] }}" class="navegacion font-semibold opacity-80 transition hover:text-cereza hover:opacity-100">{{ $item['texto'] }}</a>
            @endforeach
        </nav>
        <a href="{{ $wa('Hola ALTEZ, quiero información') }}" class="altez-boton altez-boton--principal !rounded-[12px] !px-4 !py-3 !text-sm max-md:ml-auto md:!px-5 md:!text-[15px]" target="_blank" rel="noopener">Escríbenos</a>

        <button type="button" class="grid size-10 shrink-0 place-items-center rounded-[12px] bg-negro text-crema md:hidden" aria-label="Abrir menú" aria-expanded="false" aria-controls="menu-movil" data-menu-boton>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
        </button>
    </div>

    <nav id="menu-movil" class="absolute inset-x-2.5 top-full hidden pt-2 md:hidden" aria-label="Móvil" data-menu>
        <div class="flex flex-col gap-1 rounded-m bg-negro p-6 text-crema shadow-flotante">
            @foreach ($menu as $item)
                <a href="{{ $item['href'] }}" class="py-2 text-lg font-semibold">{{ $item['texto'] }}</a>
            @endforeach
            <a href="{{ $whatsapp }}" class="altez-boton altez-boton--whatsapp mt-3 justify-center" target="_blank" rel="noopener">WhatsApp 76706369</a>
        </div>
    </nav>
</header>
