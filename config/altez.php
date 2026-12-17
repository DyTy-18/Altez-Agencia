<?php

// Textos finales del kit (landing/textos-landing.md). Contacto confirmado: WhatsApp e Instagram.
// LinkedIn figura en los textos finales, pero el LEEME dice que aún no está confirmado.
// Los textos propios de cada servicio (lema y resumen) son BORRADOR: deben validarse con ALTEZ.
return [
    // Dominio oficial: de aquí salen canonical, og:url y el sitemap (www redirige aquí desde .htaccess).
    'sitio' => 'https://altez.site',
    // Google Tag Manager. El layout no lo carga en localhost, así las pruebas locales no ensucian Analytics.
    'gtm' => 'GTM-W8G8ZD59',

    'telefono' => '+591 76706369',
    'email' => 'altezagencia@gmail.com',

    'whatsapp' => 'https://wa.me/59176706369',
    'instagram' => 'https://instagram.com/altez.agencia',
    'facebook' => 'https://www.facebook.com/altez.agencia',
    'linkedin' => 'https://www.linkedin.com/company/altez-agencia',

    // Pendiente de confirmar por la directora. En false se muestra «Precio por WhatsApp».
    'mostrar_precios' => true,

    'menu' => [
        ['texto' => 'Servicios', 'href' => '/#servicios'],
        ['texto' => 'Cómo trabajamos', 'href' => '/#como-trabajamos'],
        ['texto' => 'Planes', 'href' => '/#planes'],
    ],

    // Colores de cada pieza según las reglas del kit: sobre aqua/crema texto negro y serif cereza;
    // sobre negro serif aqua; sobre cereza todo crema.
    'temas' => [
        'aqua' => ['fondo' => 'halo-aqua', 'texto' => 'text-negro', 'acento' => 'text-cereza', 'boton' => 'altez-boton--principal'],
        'crema' => ['fondo' => 'halo-crema', 'texto' => 'text-negro', 'acento' => 'text-cereza', 'boton' => 'altez-boton--principal'],
        'negro' => ['fondo' => 'halo-negro', 'texto' => 'text-crema', 'acento' => 'text-aqua', 'boton' => 'altez-boton--principal altez-boton--invertido'],
        'cereza' => ['fondo' => 'halo-cereza', 'texto' => 'text-crema', 'acento' => 'text-crema', 'boton' => 'altez-boton--principal altez-boton--invertido'],
    ],

    'franja' => [
        ['texto' => 'Estrategia', 'imagen' => 'icono-grafico'],
        ['texto' => 'Video', 'imagen' => 'icono-camara'],
        ['texto' => 'Publicidad en Meta', 'imagen' => 'icono-megafono'],
        ['texto' => 'Diseño', 'imagen' => 'icono-pincel'],
        ['texto' => 'Community', 'imagen' => 'el-burbuja-aqua'],
    ],

    // Un mes con ALTEZ en cuatro pasos. panel: vista parcial en resources/views/partials/paneles.
    'pasos' => [
        [
            'nombre' => 'Planificamos', 'titulo' => 'Un plan', 'acento' => 'para todo el mes.', 'panel' => 'calendario',
            'texto' => 'Definimos temas, fechas y objetivos del mes. Cada video tiene su guion, y tú lo apruebas antes de grabar.',
            'lista' => ['Calendario de contenido con fechas de publicación', 'Guiones aprobados antes de la grabación', 'Fechas de temporada y promociones de tu negocio'],
        ],
        [
            'nombre' => 'Grabamos y editamos', 'titulo' => 'Del guion', 'acento' => 'al video listo.', 'panel' => 'video',
            'texto' => 'En la sesión de grabación, el filmmaker se queda hasta terminar lo planificado. Luego editamos y te entregamos en 5 días hábiles, con 1 ronda de correcciones.',
            'lista' => ['Videos verticales de 15 a 30 s para TikTok, Instagram y Facebook', 'Ritmo rápido y llamado a comprar o escribir', 'El material es tuyo, sin límite de tiempo'],
        ],
        [
            'nombre' => 'Conectamos', 'titulo' => 'Tus cuentas,', 'acento' => 'conectadas y tuyas.', 'panel' => 'cuentas',
            'texto' => 'Conectamos Instagram, Facebook, WhatsApp Business y tu cuenta publicitaria para publicar, responder y medir sin desorden.',
            'lista' => ['Entramos como socio, sin pedirte contraseñas', 'Los anuncios llevan los mensajes a tu WhatsApp', 'Si un día dejamos de trabajar juntos, todo queda contigo'],
        ],
        [
            'nombre' => 'Medimos', 'titulo' => 'Cada mes,', 'acento' => 'cuentas claras.', 'panel' => 'reporte',
            'texto' => 'Te mandamos un reporte con lo que pasó en el mes: cuánta gente te vio, cuántos mensajes llegaron por WhatsApp y cuánto costó cada uno. Y qué vamos a ajustar.',
            'lista' => ['Alcance, mensajes y costo por mensaje', 'Qué funcionó y qué cambiamos el mes siguiente', 'En lenguaje simple, sin tablas imposibles'],
        ],
    ],

    // Datos del servicio, no resultados. contar: número que se anima al entrar.
    'datos' => [
        ['valor' => '15–30', 'contar' => null, 'unidad' => 's', 'texto' => 'Duración de cada video para redes'],
        ['valor' => '5', 'contar' => 5, 'unidad' => 'días', 'texto' => 'hábiles para entregarte la edición'],
        ['valor' => '1', 'contar' => 1, 'unidad' => 'ronda', 'texto' => 'de correcciones incluida en cada video'],
        ['valor' => 'Cada', 'contar' => null, 'unidad' => 'mes', 'texto' => 'Un reporte con resultados y qué ajustar'],
    ],

    // Copiados tal cual del catálogo 2027.
    'planes' => [
        ['nombre' => 'Impulso', 'para' => 'Para empezar a publicar con contenido propio.', 'precio' => 'Bs 1.990', 'resumen' => '6 videos al mes', 'destacado' => false,
            'incluye' => ['De 15 a 30 s cada uno', '1 sesión de grabación', 'Estrategia mensual y guiones', 'Publicación en TikTok e Instagram', '2 artes gráficos', 'Reporte mensual']],
        ['nombre' => 'Crecimiento', 'para' => 'Para crecer más rápido, con anuncios.', 'precio' => 'Bs 3.490', 'resumen' => '10 videos al mes', 'destacado' => true,
            'incluye' => ['De 15 a 30 s cada uno', '2 sesiones de grabación', 'TikTok, Instagram y Facebook', '4 artes gráficos', 'Atención de comentarios y mensajes', '1 campaña en Meta Ads', 'Reporte y reunión mensual']],
        ['nombre' => 'Ventas', 'para' => 'Para vender directo por redes.', 'precio' => 'Bs 5.490', 'resumen' => '12 videos al mes', 'destacado' => false,
            'incluye' => ['Todo lo de Crecimiento', 'De 15 a 30 s cada uno', '2 sesiones de grabación', '6 artes gráficos', 'Hasta 3 campañas en Meta y TikTok Ads', '15 fotos de producto editadas', 'Reporte cada 15 días']],
    ],

    // anim: cómo se mueve la pieza principal al hacer scroll en su página
    // (orbita, zoom, inclinar, deslizar, rebote). Solo íconos 3D: el kit prohíbe personajes en la web.
    'areas' => [
        'marketing' => [
            'nombre' => 'Marketing',
            'acento' => 'que te vean y te escriban.',
            'texto' => 'Planificamos, publicamos y pautamos para que tus redes trabajen por tu negocio.',
            'imagen' => 'icono-megafono',
            'tema' => 'aqua',
            'servicios' => [
                ['slug' => 'calendario-de-contenido', 'nombre' => 'Calendario de contenido', 'lema' => 'cada post, con un porqué.', 'resumen' => 'Planificamos qué publicar, cuándo y para qué. Un calendario mensual alineado a tus objetivos, para que tus redes dejen de improvisar.', 'imagen' => 'icono-grafico', 'flotantes' => ['el-estrella', 'el-chispas'], 'tema' => 'aqua', 'anim' => 'deslizar'],
                ['slug' => 'diagnostico-de-redes', 'nombre' => 'Diagnóstico de redes', 'lema' => 'antes de mover, mirar.', 'resumen' => 'Revisamos tus perfiles, tu contenido y tu publicidad para encontrar qué funciona, qué no y dónde están las oportunidades.', 'imagen' => 'el-like', 'flotantes' => ['el-chispas', 'el-estrella'], 'tema' => 'negro', 'anim' => 'zoom'],
                ['slug' => 'campanas-en-meta', 'nombre' => 'Campañas en Meta', 'lema' => 'anuncios que terminan en WhatsApp.', 'resumen' => 'Creamos, segmentamos y optimizamos campañas en Facebook e Instagram con un objetivo claro: que más clientes te escriban.', 'imagen' => 'icono-megafono', 'flotantes' => ['el-like', 'el-burbuja-aqua'], 'tema' => 'crema', 'anim' => 'inclinar'],
                ['slug' => 'gestion-de-redes-sociales', 'nombre' => 'Gestión de redes sociales', 'lema' => 'tus redes, siempre activas.', 'resumen' => 'Nos encargamos de publicar, ordenar y mantener tus perfiles al día, con una línea constante y reconocible.', 'imagen' => 'el-burbuja-aqua', 'flotantes' => ['el-estrella', 'el-burbuja-crema'], 'tema' => 'cereza', 'anim' => 'rebote'],
                ['slug' => 'community-manager', 'nombre' => 'Community manager', 'lema' => 'cada mensaje, bien respondido.', 'resumen' => 'Respondemos comentarios y mensajes con el tono de tu marca, para que ninguna consulta se quede sin respuesta.', 'imagen' => 'el-burbuja-crema', 'flotantes' => ['el-corazon', 'el-like'], 'tema' => 'aqua', 'anim' => 'orbita'],
            ],
        ],
        'diseno' => [
            'nombre' => 'Diseño',
            'acento' => 'que te recuerden.',
            'texto' => 'Le damos forma, estilo y movimiento a tu marca: de la identidad al video.',
            'imagen' => 'icono-pincel',
            'tema' => 'cereza',
            'servicios' => [
                ['slug' => 'branding', 'nombre' => 'Branding', 'lema' => 'una marca que se recuerda.', 'resumen' => 'Construimos la identidad de tu marca: nombre, logo, colores y la forma en que habla, para que se reconozca en cualquier lugar.', 'imagen' => 'el-estrella', 'flotantes' => ['el-chispas', 'el-corazon-chico'], 'tema' => 'negro', 'anim' => 'orbita'],
                ['slug' => 'look-and-feel', 'nombre' => 'Look and feel', 'lema' => 'un estilo, en todas partes.', 'resumen' => 'Definimos el estilo visual de tu marca para que cada post, anuncio y pieza se vea igual de bien y se sienta tuyo.', 'imagen' => 'el-corazon', 'flotantes' => ['el-burbuja-aqua', 'el-estrella'], 'tema' => 'crema', 'anim' => 'rebote'],
                ['slug' => 'direccion-creativa', 'nombre' => 'Dirección creativa', 'lema' => 'la idea antes que la pieza.', 'resumen' => 'Pensamos el concepto detrás de tus campañas y cuidamos que cada pieza lo cuente de la misma manera.', 'imagen' => 'flecha', 'flotantes' => ['el-chispas', 'el-estrella'], 'tema' => 'aqua', 'anim' => 'deslizar'],
                ['slug' => 'desarrollo-de-piezas-graficas', 'nombre' => 'Desarrollo de piezas gráficas', 'lema' => 'diseño listo para publicar.', 'resumen' => 'Diseñamos posts, historias, anuncios y materiales impresos con la línea gráfica de tu marca.', 'imagen' => 'icono-pincel', 'flotantes' => ['el-burbuja-crema', 'el-estrella'], 'tema' => 'cereza', 'anim' => 'inclinar'],
                ['slug' => 'grabacion', 'nombre' => 'Grabación', 'lema' => 'tu marca, frente a cámara.', 'resumen' => 'Grabamos contenido en video para redes: tus productos, tu espacio, tu equipo y tus procesos.', 'imagen' => 'icono-camara', 'flotantes' => ['el-corazon', 'el-chispas'], 'tema' => 'aqua', 'anim' => 'zoom'],
                ['slug' => 'edicion-de-video', 'nombre' => 'Edición de video', 'lema' => 'reels que se quedan.', 'resumen' => 'Editamos tus videos con ritmo, subtítulos y el estilo de tu marca, listos para publicar en redes.', 'imagen' => 'el-flecha-curva', 'flotantes' => ['el-like', 'el-corazon-chico'], 'tema' => 'negro', 'anim' => 'deslizar'],
                ['slug' => 'animacion', 'nombre' => 'Animación', 'lema' => 'ideas que se mueven.', 'resumen' => 'Damos vida a íconos y escenas para explicar tu producto o contar tu historia.', 'imagen' => 'el-chispas', 'flotantes' => ['el-corazon', 'el-burbuja-aqua'], 'tema' => 'crema', 'anim' => 'rebote'],
                ['slug' => 'motion-graphics', 'nombre' => 'Motion graphics', 'lema' => 'textos y gráficos en movimiento.', 'resumen' => 'Animamos tipografías, gráficos y logos para que tus mensajes se entiendan rápido y llamen la atención.', 'imagen' => 'el-burbuja-crema', 'flotantes' => ['el-estrella', 'el-chispas'], 'tema' => 'cereza', 'anim' => 'orbita'],
            ],
        ],
    ],
];
