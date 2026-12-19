<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Proyectos modernos desarrollados con calidad, innovación y precisión.">

   <title>@yield('titulo', 'CABOMEP Solutions')</title>

<link rel="icon"
      type="image/webp"
      href="{{ asset('images/logos/isotipo-512.webp') }}">

@vite([
    'resources/css/app.css',
    'resources/js/app.js',
])

    <link rel="preconnect" href="https://unpkg.com">

    <link
        href="https://unpkg.com/aos@2.3.1/dist/aos.css"
        rel="stylesheet">
</head>

<body class="bg-white text-[#000000] antialiased">

    {{-- Barra decorativa superior --}}
    <div class="h-1 bg-[#FFB400]"></div>

    {{-- Navegación --}}
    <header id="cm-header" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-black/10 shadow-sm">

        <nav class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">

            <div class="flex items-center justify-between h-20">

                {{-- Logotipo --}}
<a href="{{ url('/') }}" class="group inline-flex items-center">
<svg id="cm-tree" aria-hidden="true" focusable="false" style="display:none" viewBox="0 0 56 68" fill="none"><path d="M28 12V65" stroke="#ad7100" stroke-width="2"/><path d="M20.0 24.0v-3H23l5 -5 5 5H36.0v3" stroke="#c58100" stroke-width="1.7" stroke-linejoin="round"/><circle cx="20.0" cy="24.0" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:0.12s"/><circle cx="36.0" cy="24.0" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:-0.12s"/><path d="M16.8 31.5v-3H23l5 -5 5 5H39.2v3" stroke="#c58100" stroke-width="1.7" stroke-linejoin="round"/><circle cx="16.8" cy="31.5" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:-0.11000000000000001s"/><circle cx="39.2" cy="31.5" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:-0.35s"/><path d="M13.6 39.0v-3H23l5 -5 5 5H42.4v3" stroke="#c58100" stroke-width="1.7" stroke-linejoin="round"/><circle cx="13.6" cy="39.0" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:-0.34s"/><circle cx="42.4" cy="39.0" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:-0.5800000000000001s"/><path d="M10.399999999999999 46.5v-3H23l5 -5 5 5H45.6v3" stroke="#c58100" stroke-width="1.7" stroke-linejoin="round"/><circle cx="10.399999999999999" cy="46.5" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:-0.5700000000000001s"/><circle cx="45.6" cy="46.5" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:-0.81s"/><path d="M7.199999999999999 54.0v-3H23l5 -5 5 5H48.8v3" stroke="#c58100" stroke-width="1.7" stroke-linejoin="round"/><circle cx="7.199999999999999" cy="54.0" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:-0.8s"/><circle cx="48.8" cy="54.0" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:-1.04s"/><path d="M4.0 61.5v-3H23l5 -5 5 5H52.0v3" stroke="#c58100" stroke-width="1.7" stroke-linejoin="round"/><circle cx="4.0" cy="61.5" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:-1.0300000000000002s"/><circle cx="52.0" cy="61.5" r="2.1" fill="#ffb400" stroke="#975800" stroke-width=".6" style="animation-delay:-1.27s"/><polygon points="28,1 30,6 36,6 31,10 33,16 28,13 23,16 25,10 20,6 26,6" fill="#ffb400" stroke="#ae6e00"/></svg>
    <img
        src="{{ asset('images/logos/LOGO-FINAL-HORIZONTAL.webp') }}"
        alt="CABOMEP Solutions"
        class="h-14 sm:h-16 w-auto transition-transform duration-300 group-hover:scale-105">

</a>

                {{-- Navegación de escritorio --}}
                <div class="cm-desktop hidden md:flex items-center gap-1">

                    <a href="/"
                       class="group relative px-4 py-3 text-sm font-semibold text-[#000000]
                              transition-colors duration-300 hover:text-[#FFB400]">

                        Inicio

                        <span class="absolute bottom-1 left-4 right-4 h-0.5 bg-[#FFB400]
                                     scale-x-0 origin-left transition-transform duration-300
                                     group-hover:scale-x-100">
                        </span>
                    </a>

                    <a href="/proyectos"
                       class="group relative px-4 py-3 text-sm font-semibold text-[#000000]
                              transition-colors duration-300 hover:text-[#FFB400]">

                        Proyectos

                        <span class="absolute bottom-1 left-4 right-4 h-0.5 bg-[#FFB400]
                                     scale-x-0 origin-left transition-transform duration-300
                                     group-hover:scale-x-100">
                        </span>
                    </a>

                    <a href="/quienes-somos"
                       class="group relative px-4 py-3 text-sm font-semibold text-[#000000]
                              transition-colors duration-300 hover:text-[#FFB400]">

                        Quiénes somos

                        <span class="absolute bottom-1 left-4 right-4 h-0.5 bg-[#FFB400]
                                     scale-x-0 origin-left transition-transform duration-300
                                     group-hover:scale-x-100">
                        </span>
                    </a>

                    <a href="/contacto"
                       class="ml-4 inline-flex items-center gap-2 bg-[#FFB400] text-[#000000]
                              px-6 py-3 rounded-sm text-sm font-bold shadow-md
                              transition-all duration-300 hover:bg-[#000000]
                              hover:text-[#FFB400] hover:-translate-y-0.5">

                        Contáctanos

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-4 h-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                        </svg>
                    </a>
                </div>

                {{-- Botón móvil --}}
                <button
                    id="menu-btn" aria-controls="menu"
                    type="button"
                    class="md:hidden w-11 h-11 flex items-center justify-center
                           bg-[#000000] text-[#FFB400] rounded-sm shadow-md
                           transition-transform duration-300 active:scale-95"
                    aria-label="Abrir menú"
                    aria-expanded="false">

                    <svg id="menu-icon"
                         xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>

                    <svg id="close-icon"
                         xmlns="http://www.w3.org/2000/svg"
                         class="hidden w-6 h-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>

            </div>

            {{-- Menú móvil --}}
            <div id="menu"
                 class="hidden md:hidden border-t border-black/10 py-5">

                <div class="flex flex-col gap-2">

                    <a href="/"
                       class="px-4 py-3 font-semibold text-[#000000]
                              border-l-4 border-transparent
                              hover:border-[#FFB400] hover:bg-[#FFB400]/10
                              transition-all duration-300">
                        Inicio
                    </a>

                    <a href="/proyectos"
                       class="px-4 py-3 font-semibold text-[#000000]
                              border-l-4 border-transparent
                              hover:border-[#FFB400] hover:bg-[#FFB400]/10
                              transition-all duration-300">
                        Proyectos
                    </a>

                    <a href="/quienes-somos"
                       class="px-4 py-3 font-semibold text-[#000000]
                              border-l-4 border-transparent
                              hover:border-[#FFB400] hover:bg-[#FFB400]/10
                              transition-all duration-300">
                        Quiénes somos
                    </a>

                    <a href="/contacto"
                       class="mt-2 text-center bg-[#FFB400] text-[#000000]
                              px-5 py-3 font-bold rounded-sm
                              hover:bg-[#000000] hover:text-[#FFB400]
                              transition-colors duration-300">
                        Contáctanos
                    </a>

                </div>
            </div>

        </nav>
    <div id="cm-lights" hidden aria-hidden="true"></div>
    </header>

    {{-- Contenido de las vistas --}}
    <main class="min-h-[60vh]">
        @yield('contenido')
    </main>

    {{-- Footer --}}
    <footer class="relative mt-20 bg-[#000000] text-white overflow-hidden">

        {{-- Decoración --}}
        <div class="absolute top-0 right-0 w-64 h-64 bg-[#FFB400]/10 rounded-full blur-3xl"></div>

        <div class="h-1 bg-[#FFB400]"></div>

        <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-16">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

                {{-- Marca --}}
                <div class="lg:col-span-2">

<a href="{{ url('/') }}" class="inline-flex items-center">
    <img
        src="{{ asset('images/logos/LOGO FINAL HORIZONTAL FONDO NEGRO (1).webp') }}"
        alt="CABOMEP Solutions"
        class="h-20 w-auto">
</a>
                </div>

                {{-- Navegación --}}
                <div>

                    <h3 class="text-[#FFB400] font-bold uppercase tracking-wider text-sm mb-6">
                        Navegación
                    </h3>

                    <ul class="space-y-4 text-sm">

                        <li>
                            <a href="/"
                               class="inline-flex items-center gap-2 text-[#707070]
                                      hover:text-white hover:translate-x-1
                                      transition-all duration-300">
                                <span class="text-[#FFB400]">—</span>
                                Inicio
                            </a>
                        </li>

                        <li>
                            <a href="/proyectos"
                               class="inline-flex items-center gap-2 text-[#707070]
                                      hover:text-white hover:translate-x-1
                                      transition-all duration-300">
                                <span class="text-[#FFB400]">—</span>
                                Proyectos
                            </a>
                        </li>

                        <li>
                            <a href="/quienes-somos"
                               class="inline-flex items-center gap-2 text-[#707070]
                                      hover:text-white hover:translate-x-1
                                      transition-all duration-300">
                                <span class="text-[#FFB400]">—</span>
                                Quiénes somos
                            </a>
                        </li>

                        <li>
                            <a href="/contacto"
                               class="inline-flex items-center gap-2 text-[#707070]
                                      hover:text-white hover:translate-x-1
                                      transition-all duration-300">
                                <span class="text-[#FFB400]">—</span>
                                Contacto
                            </a>
                        </li>

                    </ul>
                </div>

                {{-- Contacto --}}
                <div>

                    <h3 class="text-[#FFB400] font-bold uppercase tracking-wider text-sm mb-6">
                        Contacto
                    </h3>

                    <div class="space-y-5 text-sm">

                        <!-- UBICACIÓN 1 -->
<a href="https://maps.app.goo.gl/YyGTGmVkieefBVQV8"
   target="_blank"
   rel="noopener noreferrer"
   class="flex items-start gap-3 group">

    <div class="w-9 h-9 shrink-0 bg-[#FFB400]/10
                flex items-center justify-center text-[#FFB400] rounded-sm
                group-hover:bg-[#FFB400]/20 transition">
        📍
    </div>

    <div>
        <span class="block text-white font-semibold mb-1
                     group-hover:text-[#FFB400] transition">
            Ubicación
        </span>

        <span class="text-[#707070] group-hover:text-white transition">
            Cancún, Q.R.
        </span>
    </div>
</a>


<!-- UBICACIÓN 2 -->
<a href="https://maps.google.com/?q=23.106812,-109.725166"
   target="_blank"
   rel="noopener noreferrer"
   class="flex items-start gap-3 group mt-4">

    <div class="w-9 h-9 shrink-0 bg-[#FFB400]/10
                flex items-center justify-center text-[#FFB400] rounded-sm
                group-hover:bg-[#FFB400]/20 transition">
        📍
    </div>

    <div>
        <span class="block text-white font-semibold mb-1
                     group-hover:text-[#FFB400] transition">
            Ubicación 2
        </span>

        <span class="text-[#707070] group-hover:text-white transition">
            San José del Cabo, B.C.S., México
        </span>
    </div>
</a>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 shrink-0 bg-[#FFB400]/10
                                        flex items-center justify-center text-[#FFB400] rounded-sm">
                                📞
                            </div>

                            <div>
                                <span class="block text-white font-semibold mb-1">
                                    Teléfono
                                </span>

                                <a
                                    href="tel:+5219981362855"
                                    class="block
                                           hover:text-[#FDB000]
                                           transition-colors
                                           duration-300"
                                >
                                    +52 1 998 136 2855
                                </a>

                                <a
                                    href="tel:+526242442501"
                                    class="block
                                           hover:text-[#FDB000]
                                           transition-colors
                                           duration-300"
                                >
                                    +52 624 244 2501
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 shrink-0 bg-[#FFB400]/10
                                        flex items-center justify-center text-[#FFB400] rounded-sm">
                                ✉
                            </div>

                            <div>
                                <span class="block text-white font-semibold mb-1">
                                    Correo
                                </span>

                                <a href="mailto:ventasycotizaciones@cabomepsolutions.com"
                                   class="text-[#707070] hover:text-[#FFB400] transition-colors break-all">
                                    ventasycotizaciones@cabomepsolutions.com
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- Derechos --}}
        <div class="relative border-t border-white/10">

            <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-5
                        flex flex-col sm:flex-row items-center justify-between gap-3">

                <p class="text-xs text-[#707070]">
                    © {{ date('Y') }} MiSitio. Todos los derechos reservados.
                </p>

                <p class="text-xs text-[#707070]">
                    Diseñado con
                    <span class="text-[#FFB400] font-semibold">calidad y precisión</span>
                </p>
            </div>

        </div>
    </footer>

    {{-- WhatsApp --}}
    <div class="cm-social">

        {{-- Mensaje --}}
        <div id="whatsapp-text"
             class="hidden opacity-0 bg-[#000000] text-white
                    px-5 py-3 rounded-sm shadow-2xl
                    border-l-4 border-[#FFB400]
                    transition-opacity duration-500">

            <span class="block text-sm font-bold text-[#FFB400]">
                ¿Necesitas ayuda?
            </span>

            <span class="text-xs text-white/70">
                Chatea con nosotros
            </span>
        </div>

        {{-- Botón --}}
        <a href="https://wa.me/9981362855?text=Hola,%20quiero%20información"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Contactar por WhatsApp"
           class="relative w-14 h-14 bg-[#FFB400] text-[#000000]
                  flex items-center justify-center rounded-full shadow-2xl
                  transition-all duration-300 hover:bg-[#000000]
                  hover:text-[#FFB400] hover:-translate-y-1">

            <span class="absolute inset-0 rounded-full border-2 border-[#FFB400]
                         animate-ping opacity-20">
            </span>

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="relative w-7 h-7"
                 fill="currentColor"
                 viewBox="0 0 24 24">

                <path d="M20.52 3.48A11.79 11.79 0 0012.01 0C5.38 0 .02 5.36.02 11.99c0 2.11.55 4.17 1.6 6l-1.7 6.21 6.36-1.67a11.94 11.94 0 005.72 1.46h.01c6.63 0 12-5.36 12-11.99 0-3.2-1.25-6.21-3.49-8.52z" />
            </svg>
        </a>


{{-- FACEBOOK FLOTANTE --}}
<a
    href="https://www.facebook.com/share/1DgyfTbESy/"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Visitar Facebook de CABOMEP Solutions"
    title="Síguenos en Facebook"
    class="cm-facebook
           w-14 h-14 rounded-full
           flex items-center justify-center
           shadow-xl transition-all duration-300
           hover:-translate-y-1 hover:scale-105"
    style="background-color: #1877F2;"
>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        width="27"
        height="27"
        viewBox="0 0 24 24"
        fill="white"
        aria-hidden="true"
    >
        <path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.77l-.44 2.89h-2.33v6.99A10 10 0 0 0 22 12z"/>
    </svg>
</a>


    </div>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
             * Animaciones AOS
             */
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 900,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 80,
                    anchorPlacement: 'top-bottom'
                });
            }

            /*
             * Menú móvil
             */
            const menuButton = document.getElementById('menu-btn');
            const menu = document.getElementById('menu');
            const menuIcon = document.getElementById('menu-icon');
            const closeIcon = document.getElementById('close-icon');

            function setMenu(open) {
                menu.classList.toggle('hidden', !open);
                menuButton.setAttribute('aria-expanded', String(open));
                menuButton.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
                menuIcon.classList.toggle('hidden', open);
                closeIcon.classList.toggle('hidden', !open);
            }
            menuButton.addEventListener('click', () => setMenu(menu.classList.contains('hidden')));
            menu.addEventListener('click', e => { if (e.target.closest('a')) setMenu(false); });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
                    setMenu(false);
                    menuButton.focus();
                }
            });
            window.matchMedia('(min-width:1024px)').addEventListener('change', () => setMenu(false));

            /*
             * Mensaje de WhatsApp
             */
            const whatsappText = document.getElementById('whatsapp-text');

            function mostrarMensajeWhatsApp() {
                if (!whatsappText) {
                    return;
                }

                whatsappText.classList.remove('hidden');

                requestAnimationFrame(function () {
                    whatsappText.classList.remove('opacity-0');
                    whatsappText.classList.add('opacity-100');
                });

                setTimeout(function () {
                    whatsappText.classList.remove('opacity-100');
                    whatsappText.classList.add('opacity-0');

                    setTimeout(function () {
                        whatsappText.classList.add('hidden');
                    }, 500);

                }, 5000);
            }

            setTimeout(mostrarMensajeWhatsApp, 1000);
            setInterval(mostrarMensajeWhatsApp, 20000);
        });
    </script>

<!-- CABOMEP | Temporada 2026–2027 -->
<style>
#cm-tree{height:clamp(40px,5vw,60px);width:auto;flex:none;margin-right:6px;pointer-events:none}
#cm-tree circle,#cm-tree polygon{animation:cmGlow 1s ease-in-out infinite alternate;filter:drop-shadow(0 0 1.5px #ffbe36)}
@media(prefers-reduced-motion:reduce){#cm-tree *{animation:none}}
#cm-lights,#cm-season{pointer-events:none;position:absolute;left:0;width:100%;overflow:hidden;user-select:none}
#cm-lights{top:100%;height:22px;display:flex;justify-content:space-around;background:linear-gradient(#252017 1px,transparent 1px)}
#cm-lights[hidden],#cm-season[hidden]{display:none}
#cm-lights i{width:6px;height:9px;border-radius:2px 2px 60% 60%;background:currentColor;box-shadow:0 0 7px currentColor,0 0 14px currentColor;animation:cmGlow 2.8s ease-in-out infinite alternate}
#cm-season{top:0;height:100%;z-index:5;color:#fff5cc}
#cm-season canvas{width:100%;height:100%;display:block}
#cm-season svg{position:absolute;left:4%;bottom:15%;width:clamp(96px,16vw,254px);max-height:44%;filter:drop-shadow(0 1px 3px #140e04) drop-shadow(0 0 5px #ffb40088)}
#cm-season path[move]{stroke-dasharray:1;animation:cmTrace 2.4s ease-out both}
#cm-season circle,#cm-season polygon{animation:cmGlow 1.8s ease-in-out infinite alternate}
#cm-season output{position:absolute;bottom:11%;left:4%;font:600 clamp(14px,2vw,24px) system-ui;letter-spacing:.08em;text-shadow:0 1px 5px #000;background:#1119;border-radius:6px;padding:5px 10px}
#cm-season output:empty{display:none}

#cm-lights{height:55px;background:linear-gradient(#221b1380,transparent 88%)}
#cm-lights i{position:relative;margin-top:var(--drop);width:9px;height:14px;border-radius:4px 4px 60% 60%;background:radial-gradient(ellipse at 42% 38%,white 15%,currentColor 65%);box-shadow:0 0 2px #26190099,0 0 7px currentColor,0 0 15px currentColor;animation-duration:1.35s}
#cm-lights i:before{content:'';position:absolute;bottom:100%;left:4px;width:1px;height:var(--drop);background:#30281e}
#cm-lights i:after{content:'';position:absolute;top:-4px;left:1px;width:7px;height:5px;background:#463726;border-radius:2px}
#cm-season svg{width:clamp(110px,19vw,305px);bottom:17%;left:3%;filter:drop-shadow(0 0 2px black) drop-shadow(0 2px 3px #130b00) drop-shadow(0 0 9px #ffb400b0)}
#cm-season circle{filter:drop-shadow(0 0 4px #ffbf00)}
#cm-season polygon{filter:drop-shadow(0 0 7px #ffdc65);animation-duration:.85s}
#cm-season .pulse{stroke-dasharray:.24 .76;animation:cmPulse 2.1s linear infinite}
@keyframes cmPulse{from{stroke-dashoffset:.24}to{stroke-dashoffset:-.76}}
@media(max-width:640px){#cm-season svg{width:24vw;bottom:21%}#cm-lights i{width:7px;height:11px}}
@media(prefers-reduced-motion:reduce){#cm-season .pulse{animation:none}}
@keyframes cmGlow{from{opacity:.45}to{opacity:1}}
@keyframes cmTrace{from{stroke-dashoffset:1}to{stroke-dashoffset:0}}
@media(max-width:640px){#cm-lights i:nth-child(even){display:none}#cm-season svg{bottom:21%}#cm-season output{bottom:16%}}
@media(prefers-reduced-motion:reduce){#cm-lights i,#cm-season *{animation:none!important}}

#cm-header nav>div:first-child{display:flex;align-items:center;justify-content:space-between;gap:12px;height:80px}
#cm-header nav>div:first-child>a{display:flex;align-items:center;min-width:0;max-width:36%}
#cm-header img{width:auto;min-width:0;max-width:100%;height:auto;max-height:64px;object-fit:contain}
#cm-header .cm-desktop{display:flex;white-space:nowrap}
#menu-btn,#menu{display:none}
body>footer .grid>* ,body>footer .flex>*{min-width:0;overflow-wrap:anywhere}

.cm-social{
 --size:56px; --edge:20px;
 position:fixed; z-index:50; display:flex; flex-direction:column-reverse;
 align-items:center; gap:20px;
 right:calc(var(--edge) + env(safe-area-inset-right,0px));
 bottom:calc(var(--edge) + env(safe-area-inset-bottom,0px));
}
.cm-social>a{display:flex;position:relative;align-items:center;justify-content:center;width:var(--size);height:var(--size);border-radius:50%}
.cm-social>a>svg{width:50%;height:50%}
.cm-social #whatsapp-text{position:absolute;right:calc(100% + 14px);bottom:calc(var(--size) / 2);transform:translateY(50%);width:max-content}
.cm-social .animate-ping{animation:cmSocialPulse 2s ease-out infinite;pointer-events:none}
@keyframes cmSocialPulse{from{transform:scale(1);opacity:.4}to{transform:scale(1.32);opacity:0}}
@media(max-width:680px),(max-height:480px){
 .cm-social{--size:48px;--edge:14px;gap:16px}
}
@media(prefers-reduced-motion:reduce){.cm-social .animate-ping{animation:none}}
body>footer img{max-width:100%;height:auto;max-height:80px;object-fit:contain}
body>footer .grid{grid-template-columns:minmax(0,1.5fr) minmax(0,1fr) minmax(0,1.5fr);gap:32px}
body>footer .grid>div:first-child{grid-column:auto}
@media(max-width:1023.98px){
 #cm-header .cm-desktop{display:none}
 #cm-header nav>div:first-child>a{max-width:min(340px,calc(100% - 56px))}
 #menu-btn{display:flex;flex:0 0 44px;height:44px}
 #menu:not(.hidden){display:block;max-height:calc(100vh - 90px);max-height:calc(100dvh - 90px);overflow-y:auto;overscroll-behavior:contain}
 #menu a{display:block;min-height:44px}
 #cm-header{z-index:60}
 body>footer .grid{grid-template-columns:1fr 1.5fr}
 body>footer .grid>div:first-child{grid-column:1/-1}
 #cm-lights i:nth-child(even){display:none}
}
@media(max-width:680px){
 #cm-header nav{padding-inline:14px}
 #cm-header nav>div:first-child{height:68px}
 #cm-header img{max-height:clamp(38px,12vw,52px)}
 #cm-tree{height:clamp(32px,10vw,44px);margin-right:4px}
 #cm-lights{height:37px}
 #cm-lights i{margin-top:calc(var(--drop)*.65);width:7px;height:10px}
 #cm-lights i:before{left:3px}
 #cm-lights i:after{left:0}
 body>footer .grid{grid-template-columns:minmax(0,1fr);gap:24px}
 body>footer .py-16{padding-block:36px}
 body>footer>div:last-child{text-align:center;padding-bottom:calc(70px + env(safe-area-inset-bottom))}
 #whatsapp-text{display:none}
}
@media(max-width:480px){#cm-lights i:nth-child(4n+3){display:none}}
</style>
<script>
(() => {
    // Cambiar auto por navidad, cierre, cuenta, fiesta, enero u off para probar.
    const modo = 'auto';
    const midnight = Date.parse('2027-01-01T00:00:00-05:00');
    function season(now) {
        const d=(now-midnight)/86400000;
        if(d < -31 || d >= 31) return 'off';
        return d < -6 ? 'navidad' : d < -1 ? 'cierre' : d < 0 ? 'cuenta' : d < 6 ? 'fiesta' : 'enero';
    }
    const lights=document.getElementById('cm-lights');
    for(let i=0;i<48;i++){
        const bulb=document.createElement('i');
        bulb.style.setProperty('--drop', (7+17*Math.sin(Math.PI*i/8)**2)+'px');
        bulb.style.color=['#ffb400','#fff6da','#ffc859','#fff'][i%4];
        bulb.style.animationDelay=-i*.24+'s';
        lights.append(bulb);
    }
    const panel=document.getElementById('cm-season');
    const canvas=panel?.querySelector('canvas'),ctx=canvas?.getContext('2d');
    const art=panel?.querySelector('svg'),label=panel?.querySelector('output');
    const motion=matchMedia('(prefers-reduced-motion: reduce)');
    let current,visible=false,frame,last=0,t=0,w,h;
    function circuit(shape){
        art.replaceChildren();
        function add(tag,attributes){
            const el=document.createElementNS('http://www.w3.org/2000/svg',tag);
            for(const [key,val] of Object.entries(attributes)) el.setAttribute(key,val);
            art.append(el);
            return el;
        }
        const line=(d,delay)=>{
            add('path',{d,stroke:'#261800',fill:'none','stroke-width':5,opacity:.78});
            add('path',{d,stroke:'#ffce61','stroke-width':3.2,fill:'none',pathLength:1,move:'','stroke-linejoin':'round'}).style.animationDelay=delay+'s';
            add('path',{d,stroke:'white','stroke-width':2.4,fill:'none',pathLength:1,class:'pulse'}).style.animationDelay=delay+'s';
        };
        const node=(x,y,i)=>add('circle',{cx:x,cy:y,r:4.3,fill:'#fff7dc'}).style.animationDelay=-i*.31+'s';
        if(shape!=='navidad'){
            art.setAttribute('viewBox','0 0 200 88');
            const two='m0 10 h28 l6 6 v15 l-6 6 h-22 l-6 6 v19 h34';
            [two,'m6 10 h22 l6 6 v40 l-6 6 h-22 l-6 -6 v-40 z',two,'m0 10 h34 v14 l-23 23 v15'].forEach((d,i)=>{
                const x=7+i*50; line('M'+x+' 0 '+d,i*.2);node(x+(i===1?6:0),10,i);
            });
            line('M6 78 H70 L76 72 H192',.45);node(192,72,2);
        }
    }
    const dots=Array.from({length:150},()=>[Math.random(),Math.random(),Math.random()]);
    function paint(){
        ctx.clearRect(0,0,w,h);
        ctx.lineWidth=2.2;
        for(const side of [0,1]){
            ctx.save();if(side){ctx.translate(w,0);ctx.scale(-1,1)}
            for(let j=0;j<3;j++){
                const y=h*(.22+j*.038+side*.34),x=w*(.055+j*.018);
                ctx.beginPath();ctx.moveTo(0,y);ctx.lineTo(x,y);ctx.lineTo(x+22,y-22);ctx.lineTo(x+22,y-62);
                ctx.strokeStyle='#ffd579ba';ctx.stroke();
                ctx.setLineDash([38,500]);ctx.lineDashOffset=25-((t*96+j*42)%340);
                ctx.shadowColor="#ffb400";ctx.shadowBlur=9;ctx.strokeStyle="#fff5c9";ctx.stroke();ctx.setLineDash([]);
                ctx.fillStyle='#ffcb55';ctx.beginPath();ctx.arc(x+22,y-62,4,0,7);ctx.fill();
            }
            ctx.restore();
        }
        dots.slice(0,w<640?56:150).forEach(([a,b,c],i)=>{
            const p=(b+t*(.04+c*.06))%1;
            const x=a*w+14*Math.sin(t+a*45), y=h*(current==='navidad'?p:1-p);
            if(x>w*.245 && x<w*.755 && y>h*.25 && y<h*.8)return;
            const r=(w<640?.7:1)*(1+c*2.4);
            ctx.globalAlpha=Math.sin(p*Math.PI)*(.74+.26*Math.sin(3*t+i));
            ctx.fillStyle=i%2?'#fff':'#ffcc58';
            ctx.beginPath();
            if(i%5===0){
                for(let k=0;k<8;k++){
                    const angle=k*Math.PI/4, len=r*(k%2?.64:3.25);
                    ctx.lineTo(x+len*Math.cos(angle),y+len*Math.sin(angle));
                }
                ctx.closePath();
            }else ctx.arc(x,y,r,0,7);
            ctx.fill();
        });
        if(current==='fiesta')for(let j=0;j<2;j++){
            const p=(t/4+.18+j*.5)%1;
            ctx.globalAlpha=(1-p)**2;ctx.fillStyle=j?'#fff':'#ffcc62';
            for(let k=0;k<52;k++){
                const radius=Math.min(w,h)*.18*Math.sqrt(p)*(1+k%3*.15);
                ctx.fillRect(w*(j?.79:.23)+radius*Math.cos(k*2.4),h*(.24+p*p*.18)+radius*Math.sin(k*2.4),3,3);
            }
        }
        ctx.globalAlpha=1;
    }
    function loop(now){
        if(now-last>=33){t+=Math.min(.08,(now-last)/1000);last=now;paint()}
        frame=requestAnimationFrame(loop);
    }
    function refresh(){
        cancelAnimationFrame(frame);
        if(!ctx||!visible||current==='off'||document.hidden)return;
        w=panel.clientWidth;h=panel.clientHeight;
        const scale=Math.min(devicePixelRatio,1.5);
        canvas.width=w*scale;canvas.height=h*scale;ctx.setTransform(scale,0,0,scale,0,0);
        paint();last=performance.now();
        if(!motion.matches)frame=requestAnimationFrame(loop);
    }
    function update(){
        const now=Date.now(),next=modo==='auto'?season(now):modo;
        if(next!==current){
            current=next;
            document.getElementById('cm-tree').style.display=next==='navidad'?'block':'none';
            lights.hidden=!['navidad','cierre','cuenta','fiesta'].includes(next);
            if(panel){
                panel.hidden=next==='off';label.textContent='';
                if(!panel.hidden)circuit(next);
                refresh();
            }
        }
        if(panel&&current==='cuenta'){
            const seconds=modo==='auto'?Math.max(0,Math.ceil((midnight-now)/1000)):86400-Math.floor(now/1000)%86400;
            label.textContent=[Math.floor(seconds/3600),Math.floor(seconds/60)%60,seconds%60].map(v=>String(v).padStart(2,'0')).join(':');
        }
    }
    if(panel){
        new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;refresh()}).observe(panel.parentElement);
        new ResizeObserver(refresh).observe(panel.parentElement);
        motion.addEventListener('change',refresh);
    }
    document.addEventListener('visibilitychange',()=>{update();refresh()});
    update();setInterval(update,1000);
})();
</script>
</body>

</html>
