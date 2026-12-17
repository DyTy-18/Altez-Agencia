{{-- Datos estructurados de la agencia (Schema.org), solo en la portada. Si se ocultan los precios, salen sin precio. --}}
@php
    $sitio = config('altez.sitio');
    $conPrecios = config('altez.mostrar_precios');
    $resumenPlanes = [
        'Impulso' => '6 videos al mes, 1 sesión de grabación, estrategia y guiones, 2 artes gráficos y reporte mensual.',
        'Crecimiento' => '10 videos al mes, 2 sesiones de grabación, 4 artes gráficos, atención de comentarios y mensajes, 1 campaña en Meta Ads y reunión mensual.',
        'Ventas' => '12 videos al mes, 2 sesiones de grabación, 6 artes gráficos, hasta 3 campañas en Meta y TikTok Ads, 15 fotos de producto y reporte cada 15 días.',
    ];
    $precioNumero = fn (string $precio) => preg_replace('/\D/', '', $precio);

    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        '@id' => "{$sitio}/#organizacion",
        'name' => 'ALTEZ',
        'alternateName' => 'ALTEZ Agencia',
        'description' => 'Agencia de marketing digital: videos para redes, publicidad en Meta, diseño, branding y community manager.',
        'url' => "{$sitio}/",
        'logo' => "{$sitio}/img/logo/altez-logo-horizontal-fondo-claro.svg",
        'image' => "{$sitio}/og-image-1200x630.png",
        'telephone' => config('altez.telefono'),
        'email' => config('altez.email'),
        'priceRange' => $conPrecios ? 'Bs 1.990 – Bs 5.490' : null,
        'currenciesAccepted' => 'BOB',
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'La Paz', 'addressCountry' => 'BO'],
        'areaServed' => [
            ['@type' => 'City', 'name' => 'La Paz'],
            ['@type' => 'City', 'name' => 'Santa Cruz de la Sierra'],
            ['@type' => 'Country', 'name' => 'Bolivia'],
        ],
        'sameAs' => [config('altez.instagram'), config('altez.facebook'), config('altez.linkedin')],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => config('altez.telefono'),
            'contactType' => 'customer service',
            'availableLanguage' => 'Spanish',
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Planes mensuales',
            'itemListElement' => collect(config('altez.planes'))->map(fn ($plan) => array_filter([
                '@type' => 'Offer',
                'name' => "Plan {$plan['nombre']}",
                'price' => $conPrecios ? $precioNumero($plan['precio']) : null,
                'priceCurrency' => $conPrecios ? 'BOB' : null,
                'description' => $resumenPlanes[$plan['nombre']] ?? $plan['resumen'],
            ]))->all(),
        ],
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
