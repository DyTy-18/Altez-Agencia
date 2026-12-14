<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titulo ?? 'ALTEZ · Agencia de marketing digital en La Paz y Santa Cruz' }}</title>
    <meta name="description" content="{{ $descripcion ?? 'Planificamos, grabamos, publicamos y medimos el contenido de tu marca cada mes. Agencia de marketing digital en La Paz y Santa Cruz, Bolivia.' }}">

    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon-32.png" sizes="32x32">
    <link rel="apple-touch-icon" href="/favicon-180.png">
    <meta name="theme-color" content="#1B1B1F">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $titulo ?? 'ALTEZ · Tus redes, en orden' }}">
    <meta property="og:description" content="{{ $descripcion ?? 'Planificamos, grabamos, publicamos y medimos el contenido de tu marca cada mes. Agencia de marketing digital en La Paz y Santa Cruz, Bolivia.' }}">
    <meta property="og:image" content="{{ url('/og-image-1200x630.png') }}">
    <meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ url('/og-image-1200x630.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 altez-boton altez-boton--invertido">Saltar al contenido</a>

    @include('partials.cabecera')

    <main id="contenido">
        @yield('contenido')
    </main>

    @include('partials.pie')
</body>
</html>
