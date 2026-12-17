<!DOCTYPE html>
@php
    // Siempre el dominio oficial, aunque la visita llegue por www o por otra URL.
    $sitio = config('altez.sitio');
    $canonical = $sitio.(request()->getPathInfo() === '/' ? '/' : request()->getPathInfo());
    $titulo ??= 'Agencia de marketing digital en La Paz y Santa Cruz | ALTEZ';
    $descripcion ??= 'Agencia de marketing digital en Bolivia. Videos para redes, publicidad en Facebook e Instagram, diseño y community manager en La Paz y Santa Cruz. Pide tu diagnóstico gratis.';
    $ogTitulo ??= 'ALTEZ · Tus redes, en orden';
    $ogDescripcion ??= 'Planificamos, grabamos, publicamos y medimos el contenido de tu marca cada mes. Agencia de marketing digital en La Paz y Santa Cruz, Bolivia.';
@endphp
<!DOCTYPE html>
<html lang="es-BO">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php $gtm = in_array(request()->getHost(), ['localhost', '127.0.0.1']) ? null : config('altez.gtm'); @endphp
    @if ($gtm)
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $gtm }}');</script>
    @endif
    <title>{{ $titulo }}</title>
    <meta name="description" content="{{ $descripcion }}">
    <link rel="canonical" href="{{ $canonical }}">

    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon-32.png" sizes="32x32">
    <link rel="apple-touch-icon" href="/favicon-180.png">
    <meta name="theme-color" content="#1B1B1F">

    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:site_name" content="ALTEZ">
    <meta property="og:locale" content="es_BO">
    <meta property="og:title" content="{{ $ogTitulo }}">
    <meta property="og:description" content="{{ $ogDescripcion }}">
    <meta property="og:image" content="{{ $sitio }}/og-image-1200x630.png">
    <meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="ALTEZ, agencia de marketing digital">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitulo }}">
    <meta name="twitter:description" content="{{ $ogDescripcion }}">
    <meta name="twitter:image" content="{{ $sitio }}/og-image-1200x630.png">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    @if ($gtm)
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtm }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 altez-boton altez-boton--invertido">Saltar al contenido</a>

    @include('partials.cabecera')

    <main id="contenido">
        @yield('contenido')
    </main>

    @include('partials.pie')
</body>
</html>
