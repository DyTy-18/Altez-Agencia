import './bootstrap';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// ---------- Revelado simple y lazo (CSS + IntersectionObserver) ----------
const observador = new IntersectionObserver((entradas) => {
    entradas.forEach((entrada) => {
        if (entrada.isIntersecting) {
            entrada.target.classList.add('visible');
            observador.unobserve(entrada.target);
        }
    });
}, { threshold: 0.2 });

document.querySelectorAll('.revelar, .lazo').forEach((el) => observador.observe(el));

// Texto que se enciende palabra por palabra: se parte aunque no haya animación
const textosPorPalabras = [...document.querySelectorAll('[data-palabras]')].map((el) => {
    el.innerHTML = el.textContent.trim().split(/\s+/)
        .map((p) => `<span class="inline-block">${p}</span>`).join(' ');
    return el;
});

// Un disparo al entrar en pantalla (sin scrub)
const alEntrar = (trigger, inicio = 'top 75%') => ({ trigger, start: inicio, toggleActions: 'play none none none' });

// Lo que se arma dentro de cada panel de «Cómo trabajamos». Devuelve una línea de tiempo en pausa:
// en escritorio la dispara el escenario fijo; en móvil, la entrada del panel en pantalla.
const armarPanel = (escena) => {
    const partes = (sel) => escena.querySelectorAll(sel);
    const lazos = [...partes('.lazo')];
    lazos.forEach((lazo) => { observador.unobserve(lazo); lazo.classList.remove('visible'); });

    const tl = gsap.timeline({ paused: true });
    tl.call(() => lazos.forEach((lazo) => lazo.classList.add('visible')), null, 0.2);
    if (partes('[data-chip]').length) tl.from(partes('[data-chip]'), { scale: 0, opacity: 0, duration: 0.45, stagger: 0.05, ease: 'back.out(2.5)' }, 0.1);
    if (partes('[data-linea]').length) tl.from(partes('[data-linea]'), { scaleX: 0, transformOrigin: 'left', duration: 0.6, stagger: 0.08, ease: 'power2.out' }, 0.1);
    if (partes('[data-toma]').length) tl.from(partes('[data-toma]'), { x: -20, opacity: 0, duration: 0.5, stagger: 0.15, ease: 'power3.out' }, 0.4);
    if (partes('[data-progreso]').length) tl.fromTo(partes('[data-progreso]'), { scaleX: 0 }, { scaleX: 1, duration: 2.4, ease: 'power1.inOut' }, 0.6);
    if (partes('[data-centro]').length) tl.from(partes('[data-centro]'), { scale: 0, rotation: -90, duration: 0.8, ease: 'back.out(1.8)' }, 0);
    if (partes('[data-nodo]').length) tl.from(partes('[data-nodo]'), { scale: 0.4, opacity: 0, duration: 0.6, stagger: 0.15, ease: 'back.out(2)' }, 0.3);
    if (partes('[data-metrica]').length) tl.from(partes('[data-metrica]'), { y: 30, opacity: 0, duration: 0.6, stagger: 0.12, ease: 'power3.out' }, 0.1);
    tl.from(partes('[data-aviso]'), { y: 26, scale: 0.85, opacity: 0, duration: 0.6, stagger: 0.25, ease: 'back.out(2)' }, 0.5);
    return tl;
};

// ---------- Animaciones (solo si el usuario no pidió reducir movimiento) ----------
const medios = gsap.matchMedia();

medios.add('(prefers-reduced-motion: no-preference)', () => {
    // ---------- Portada ----------
    gsap.from('[data-intro] > *', { y: 50, opacity: 0, filter: 'blur(10px)', duration: 1.1, stagger: 0.1, ease: 'power3.out' });

    const escena = document.querySelector('[data-escena-portada]');
    if (!escena) return;
    const iconos = escena.querySelectorAll('[data-icono-portada]');

    // Entrada: el halo se abre, los anillos aparecen y los íconos saltan uno tras otro
    gsap.timeline({ delay: 0.15 })
        .from(escena.querySelector('[data-halo]'), { scale: 0.5, opacity: 0, duration: 1.2, ease: 'expo.out' })
        .from(escena.querySelectorAll('[data-anillo]'), { scale: 0.7, opacity: 0, duration: 1.2, stagger: 0.15, ease: 'expo.out' }, 0.1)
        .from(escena.querySelector('[data-palabra-portada]'), { opacity: 0, letterSpacing: '0.3em', duration: 1.4, ease: 'power3.out' }, 0.2)
        .from(iconos, { scale: 0, rotation: -35, opacity: 0, duration: 0.9, stagger: 0.09, ease: 'back.out(1.8)' }, 0.35)
        .from(escena.querySelectorAll('[data-aviso]'), { y: 26, scale: 0.85, opacity: 0, duration: 0.6, stagger: 0.3, ease: 'back.out(2)' }, 1.1);

    // Los anillos respiran (los íconos flotan con CSS, sobre la propiedad translate, para no chocar con el cursor ni el scroll)
    gsap.to(escena.querySelectorAll('[data-anillo]'), { scale: 1.04, duration: 3.2, ease: 'sine.inOut', yoyo: true, repeat: -1, stagger: 0.8 });

    // Al bajar: el halo crece y los íconos se abren hacia afuera, cada uno en su dirección
    const salida = { trigger: '[data-portada]', start: 'top top', end: 'bottom top', scrub: 0.6 };
    gsap.to(escena.querySelector('[data-halo]'), { scale: 1.18, ease: 'none', scrollTrigger: salida });
    gsap.to(escena.querySelector('[data-palabra-portada]'), { xPercent: -30, ease: 'none', scrollTrigger: salida });
    iconos.forEach((el) => {
        const [x, y] = el.dataset.dispersar.split(',').map(Number);
        gsap.to(el, { xPercent: x, yPercent: y, rotation: x / 3, ease: 'none', scrollTrigger: salida });
    });
});

// La escena de la portada sigue al cursor (cada pieza con su intensidad)
medios.add('(prefers-reduced-motion: no-preference) and (pointer: fine)', () => {
    const escena = document.querySelector('[data-escena-portada]');
    const portada = document.querySelector('[data-portada]');
    if (!escena || !portada) return;
    const piezas = [...escena.querySelectorAll('[data-raton]')].map((el) => ({
        fuerza: parseFloat(el.dataset.raton),
        x: gsap.quickTo(el, 'x', { duration: 0.9, ease: 'power3' }),
        y: gsap.quickTo(el, 'y', { duration: 0.9, ease: 'power3' }),
    }));
    const mover = (e) => {
        const r = escena.getBoundingClientRect();
        const dx = (e.clientX - (r.left + r.width / 2)) / r.width;
        const dy = (e.clientY - (r.top + r.height / 2)) / r.height;
        piezas.forEach((p) => { p.x(dx * p.fuerza); p.y(dy * p.fuerza); });
    };
    portada.addEventListener('pointermove', mover);
    return () => portada.removeEventListener('pointermove', mover);
});

medios.add('(prefers-reduced-motion: no-preference)', () => {
    // Paralaje: cada pieza se mueve a su propia velocidad
    gsap.utils.toArray('[data-velocidad]').forEach((el) => {
        const v = parseFloat(el.dataset.velocidad);
        gsap.to(el, {
            yPercent: -v * 100,
            ease: 'none',
            scrollTrigger: { trigger: el.closest('section') ?? el, start: 'top bottom', end: 'bottom top', scrub: true },
        });
    });

    // Enfoque: los bloques entran desenfocados y en gris, y se aclaran al subir (como en Studio.Design)
    gsap.utils.toArray('[data-enfoque]').forEach((el) => {
        gsap.fromTo(el, { opacity: 0.3, scale: 0.97, filter: 'blur(14px) grayscale(1)' }, {
            opacity: 1, scale: 1, filter: 'blur(0px) grayscale(0)', ease: 'none',
            scrollTrigger: { trigger: el, start: 'top 98%', end: 'top 60%', scrub: true },
        });
    });

    // Cintas que corren según el scroll; sus íconos giran a la vez
    gsap.utils.toArray('[data-cinta]').forEach((cinta) => {
        const pista = cinta.querySelector('[data-cinta-pista]');
        const dir = parseFloat(pista.dataset.direccion || -1);
        const scrollTrigger = { trigger: cinta, start: 'top bottom', end: 'bottom top', scrub: 0.6 };
        gsap.fromTo(pista, { xPercent: dir < 0 ? 0 : -25 }, { xPercent: dir < 0 ? -25 : 0, ease: 'none', scrollTrigger });
        gsap.fromTo(cinta.querySelectorAll('[data-cinta-icono]'), { rotation: -25 }, { rotation: 25, ease: 'none', scrollTrigger });
    });

    // Palabras que pasan de tenues a plenas
    textosPorPalabras.forEach((el) => {
        gsap.fromTo(el.children, { opacity: 0.15 }, {
            opacity: 1, stagger: 0.08, ease: 'none',
            scrollTrigger: { trigger: el, start: 'top 85%', end: 'bottom 45%', scrub: true },
        });
    });

    // ---------- Servicios ----------
    gsap.utils.toArray('[data-area-nombre]').forEach((el) => {
        el.innerHTML = [...el.textContent.trim()].map((l) => `<span class="inline-block">${l}</span>`).join('');
        gsap.fromTo(el.children, { yPercent: 110, opacity: 0 }, {
            yPercent: 0, opacity: 1, stagger: 0.05, duration: 0.8, ease: 'power4.out',
            scrollTrigger: alEntrar(el, 'top 85%'),
        });
    });
    gsap.utils.toArray('[data-girar]').forEach((el) => {
        gsap.fromTo(el, { rotation: -14 }, {
            rotation: 14, ease: 'none',
            scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true },
        });
    });
    ScrollTrigger.batch('[data-tarjeta]', {
        start: 'top 92%',
        once: true,
        // fromTo y no from: si se dispara dos veces, from tomaría la opacidad 0 como destino y la tarjeta quedaría invisible
        onEnter: (tarjetas) => gsap.fromTo(tarjetas, { y: 60, opacity: 0, scale: 0.96 }, { y: 0, opacity: 1, scale: 1, duration: 0.8, stagger: 0.08, ease: 'power3.out', overwrite: true, clearProps: 'transform,opacity' }),
    });

    // ---------- Datos, ciudades y planes ----------
    gsap.from('[data-dato]', { y: 40, opacity: 0, duration: 0.7, stagger: 0.1, ease: 'power3.out', scrollTrigger: alEntrar('[data-dato]', 'top 85%') });
    gsap.utils.toArray('[data-contar]').forEach((el) => {
        const meta = { valor: 0 };
        gsap.to(meta, {
            valor: parseFloat(el.dataset.contar), duration: 1.4, ease: 'power2.out',
            onUpdate: () => { el.textContent = Math.round(meta.valor); },
            scrollTrigger: alEntrar(el, 'top 85%'),
        });
    });

    const ciudades = document.querySelector('[data-ciudades]');
    if (ciudades) {
        gsap.timeline({ scrollTrigger: alEntrar(ciudades) })
            .from(ciudades.querySelectorAll('[data-pin]'), { y: -90, opacity: 0, duration: 0.9, stagger: 0.2, ease: 'bounce.out' })
            .from(ciudades.querySelectorAll('[data-ciudad] b, [data-ciudad] small'), { y: 14, opacity: 0, duration: 0.4, stagger: 0.08 }, '-=0.4')
            .fromTo(ciudades.querySelector('[data-ruta]'), { clipPath: 'inset(0 100% 0 0)' }, { clipPath: 'inset(0 0% 0 0)', duration: 1, ease: 'power2.inOut' }, '-=0.2');
    }

    ScrollTrigger.batch('[data-plan]', {
        start: 'top 88%',
        once: true,
        onEnter: (planes) => gsap.from(planes, { y: 110, rotation: 2, opacity: 0, duration: 0.9, stagger: 0.14, ease: 'power3.out' }),
    });

    // ---------- Mini diagnóstico: columnas inclinadas que corren sin fin, en sentidos opuestos ----------
    gsap.utils.toArray('[data-columna]').forEach((col) => {
        const baja = parseFloat(col.dataset.direccion) > 0;
        gsap.fromTo(col, { yPercent: baja ? -50 : 0 }, { yPercent: baja ? 0 : -50, duration: 28, ease: 'none', repeat: -1 });
    });

    // ---------- Páginas de servicio ----------
    gsap.utils.toArray('[data-escaparate]').forEach((el) => {
        gsap.fromTo(el, { scale: 0.9, borderRadius: '80px' }, {
            scale: 1, borderRadius: '44px', ease: 'none',
            scrollTrigger: { trigger: el, start: 'top bottom', end: 'top 35%', scrub: true },
        });
    });
    gsap.utils.toArray('[data-marquesina]').forEach((el) => {
        gsap.fromTo(el, { xPercent: 0 }, {
            xPercent: -35, ease: 'none',
            scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true },
        });
    });

    // La animación propia de cada servicio
    const variantes = {
        orbita: { from: { rotation: -24, y: 40 }, to: { rotation: 24, y: -40, ease: 'none' } },
        zoom: { from: { scale: 0.7 }, to: { scale: 1.2, ease: 'none' } },
        inclinar: { from: { rotation: 14, xPercent: -12 }, to: { rotation: -10, xPercent: 12, ease: 'none' } },
        deslizar: { from: { xPercent: -30 }, to: { xPercent: 22, ease: 'none' } },
        rebote: { from: { yPercent: -45 }, to: { yPercent: 0, ease: 'bounce.out' } },
    };
    gsap.utils.toArray('[data-anim]').forEach((el) => {
        const v = variantes[el.dataset.anim];
        if (!v) return;
        gsap.fromTo(el, v.from, {
            ...v.to,
            scrollTrigger: { trigger: el.closest('[data-escaparate]') ?? el, start: 'top 90%', end: 'bottom 20%', scrub: 0.8 },
        });
    });

    // Tarjetas apiladas: la de atrás se encoge cuando llega la siguiente; el número entra de lado
    const apiladas = gsap.utils.toArray('[data-apilar]');
    apiladas.forEach((el, i) => {
        gsap.from(el.querySelector('[data-numero]'), { xPercent: -60, opacity: 0, duration: 0.8, ease: 'power3.out', scrollTrigger: alEntrar(el, 'top 80%') });
        const siguiente = apiladas[i + 1];
        if (!siguiente) return;
        gsap.fromTo(el, { scale: 1, filter: 'brightness(1)' }, {
            scale: 0.94, filter: 'brightness(0.88)', ease: 'none',
            scrollTrigger: { trigger: siguiente, start: 'top 85%', end: 'top 20%', scrub: true },
        });
    });
});

// ---------- Cómo trabajamos en escritorio: escenario fijo que arma un paso tras otro ----------
medios.add('(min-width: 768px) and (prefers-reduced-motion: no-preference)', () => {
    const escenario = document.querySelector('[data-escenario]');
    if (!escenario) return;
    escenario.classList.add('escenario-activo');

    const pasos = gsap.utils.toArray('[data-paso]', escenario);
    const armados = pasos.map((p) => armarPanel(p.querySelector('[data-panel]')));
    const barras = gsap.utils.toArray('[data-indicador-barra]', escenario);
    const etiquetas = gsap.utils.toArray('[data-indicador-texto]', escenario);
    const partesDe = (p) => [p.querySelector('[data-paso-texto]'), p.querySelector('[data-paso-panel]')];

    pasos.slice(1).forEach((p) => gsap.set(partesDe(p), { autoAlpha: 0 }));
    gsap.set(etiquetas[0], { opacity: 1 });

    const tramo = 1.5;
    const tl = gsap.timeline({
        scrollTrigger: {
            trigger: escenario, start: 'top top', end: () => `+=${window.innerHeight * pasos.length * 0.9}`,
            pin: true, scrub: 0.7, invalidateOnRefresh: true,
            onEnter: () => armados[0].play(),
        },
    });

    pasos.forEach((p, i) => {
        tl.to(barras[i], { scaleX: 1, duration: tramo, ease: 'none' }, i * tramo);
        const siguiente = pasos[i + 1];
        if (!siguiente) return;
        const [texto, panel] = partesDe(p);
        const [textoSig, panelSig] = partesDe(siguiente);
        const cambio = i * tramo + tramo * 0.7;
        tl.to(texto, { y: -50, autoAlpha: 0, filter: 'blur(10px)', duration: 0.4 }, cambio)
            .to(panel, { y: -90, scale: 0.9, rotation: -3, autoAlpha: 0, filter: 'blur(6px) grayscale(1)', duration: 0.4 }, cambio)
            .fromTo(textoSig, { y: 60, autoAlpha: 0, filter: 'blur(10px)' }, { y: 0, autoAlpha: 1, filter: 'blur(0px)', duration: 0.4 }, cambio + 0.25)
            .fromTo(panelSig, { y: 160, scale: 0.92, rotation: 4, autoAlpha: 0, filter: 'blur(6px) grayscale(1)' }, { y: 0, scale: 1, rotation: 0, autoAlpha: 1, filter: 'blur(0px) grayscale(0)', duration: 0.5 }, cambio + 0.25)
            .to(etiquetas[i], { opacity: 0.4, duration: 0.2 }, cambio + 0.25)
            .to(etiquetas[i + 1], { opacity: 1, duration: 0.2 }, cambio + 0.25)
            .call(() => armados[i + 1].play(), null, cambio + 0.6);
    });

    return () => {
        escenario.classList.remove('escenario-activo');
        armados.forEach((a) => a.progress(1).kill());
    };
});

// ---------- Cómo trabajamos en móvil: cada panel se arma al entrar ----------
medios.add('(max-width: 767px) and (prefers-reduced-motion: no-preference)', () => {
    gsap.utils.toArray('[data-paso-texto]').forEach((el) => {
        gsap.from(el.querySelectorAll('[data-item]'), { x: -24, opacity: 0, stagger: 0.1, duration: 0.6, ease: 'power3.out', scrollTrigger: alEntrar(el) });
    });
    gsap.utils.toArray('[data-panel]').forEach((escena) => {
        const recorrido = { trigger: escena, start: 'top bottom', end: 'top 35%', scrub: 0.8 };
        gsap.fromTo(escena.querySelector('[data-panel-tarjeta]'), { y: 100, rotation: 3, scale: 0.92 }, { y: 0, rotation: 0, scale: 1, ease: 'none', scrollTrigger: recorrido });
        gsap.fromTo(escena.querySelector('[data-icono]'), { y: 50, rotation: -30 }, {
            y: -20, rotation: 20, ease: 'none',
            scrollTrigger: { trigger: escena, start: 'top bottom', end: 'bottom top', scrub: true },
        });
        const armado = armarPanel(escena);
        ScrollTrigger.create({ ...alEntrar(escena, 'top 65%'), onEnter: () => armado.play() });
    });
});

// Sin animaciones: lo que el panel dibuja debe verse completo
medios.add('(prefers-reduced-motion: reduce)', () => {
    document.querySelectorAll('[data-panel] .lazo').forEach((l) => l.classList.add('visible'));
});

// ---------- Efectos con el mouse (solo con puntero fino y sin reducir movimiento) ----------
medios.add('(prefers-reduced-motion: no-preference) and (pointer: fine)', () => {
    const conPuntero = (el, mover, soltar) => {
        el.addEventListener('pointermove', mover);
        el.addEventListener('pointerleave', soltar);
        return () => { el.removeEventListener('pointermove', mover); el.removeEventListener('pointerleave', soltar); };
    };

    // Botones magnéticos
    const limpiar = [...document.querySelectorAll('[data-iman]')].map((el) => {
        const x = gsap.quickTo(el, 'x', { duration: 0.4, ease: 'power3' });
        const y = gsap.quickTo(el, 'y', { duration: 0.4, ease: 'power3' });
        return conPuntero(el, (e) => {
            const r = el.getBoundingClientRect();
            x((e.clientX - r.left - r.width / 2) * 0.25);
            y((e.clientY - r.top - r.height / 2) * 0.35);
        }, () => { x(0); y(0); });
    });

    // Paneles que se inclinan en 3D hacia el cursor
    document.querySelectorAll('[data-panel]').forEach((el) => {
        gsap.set(el, { transformPerspective: 1200 });
        const rx = gsap.quickTo(el, 'rotationX', { duration: 0.6, ease: 'power3' });
        const ry = gsap.quickTo(el, 'rotationY', { duration: 0.6, ease: 'power3' });
        limpiar.push(conPuntero(el, (e) => {
            const r = el.getBoundingClientRect();
            ry(((e.clientX - r.left) / r.width - 0.5) * 8);
            rx(-((e.clientY - r.top) / r.height - 0.5) * 8);
        }, () => { rx(0); ry(0); }));
    });

    return () => limpiar.forEach((fn) => fn());
});

// ---------- Cabecera flotante: gana sombra al despegarse del borde ----------
const barra = document.querySelector('[data-cabecera-barra]');
const sombrear = () => barra?.classList.toggle('shadow-[0_10px_34px_rgb(27_27_31/.12)]', window.scrollY > 10);
window.addEventListener('scroll', sombrear, { passive: true });
sombrear();

// ---------- Menú móvil ----------
const boton = document.querySelector('[data-menu-boton]');
const menu = document.querySelector('[data-menu]');
boton?.addEventListener('click', () => {
    const abierto = boton.getAttribute('aria-expanded') === 'true';
    boton.setAttribute('aria-expanded', String(!abierto));
    menu.classList.toggle('hidden', abierto);
});
menu?.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => {
    boton.setAttribute('aria-expanded', 'false');
    menu.classList.add('hidden');
}));
