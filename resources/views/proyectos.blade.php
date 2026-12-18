@extends('layout')

@section('contenido')

<section class="relative overflow-hidden py-16 md:py-20 bg-gray-100">

    <!-- DECORACIÓN DE FONDO -->
    <div class="absolute -top-28 -right-24 w-72 h-72 bg-yellow-500/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-32 -left-24 w-80 h-80 bg-yellow-500/10 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- ENCABEZADO -->
        <div class="mb-10 md:mb-12">

            <span
                class="inline-block text-sm font-bold uppercase tracking-[0.25em] text-[#FFB400] mb-3"
                data-aos="fade-down"
                data-aos-duration="700"
            >
                Nuestro trabajo
            </span>

            <h1
                class="text-3xl md:text-5xl font-bold text-gray-900 mb-4"
                data-aos="fade-right"
                data-aos-delay="100"
            >
                PROYECTOS
            </h1>

            <div
                class="w-20 h-1 bg-[#FFB400] rounded-full mb-5"
                data-aos="zoom-in"
                data-aos-delay="200"
            ></div>

            <p
                class="text-gray-600 max-w-2xl text-base md:text-lg leading-relaxed"
                data-aos="fade-up"
                data-aos-delay="300"
            >
                Explora nuestros proyectos en construcción, Instalaciones,
                sistemas eléctricos y soluciones hidrosanitarias.
            </p>

        </div>

        <!-- FILTROS -->
        <div
            class="flex flex-wrap gap-3 mb-12"
            data-aos="fade-up"
            data-aos-delay="350"
        >

            <button class="filtro active" data-filtro="todo">
                General
            </button>

            <button class="filtro" data-filtro="Hoteles">
                Hoteles
            </button>

            <button class="filtro" data-filtro="Residencial">
                Residencial
            </button>

            <button class="filtro" data-filtro="Restaurante">
                Restaurante
            </button>

            <button class="filtro" data-filtro="Escuelas">
                Escuelas
            </button>

            <button class="filtro" data-filtro="Hospital">
                Hospital
            </button>

            <button class="filtro" data-filtro="Obras Publicas">
                Obras Publicas
            </button>

            <button class="filtro" data-filtro="Otros">
                Otros
            </button>

        </div>

        <!-- GRID -->
        <div
            id="proyectosGrid"
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8"
        >

            <!-- CARD 1 -->
            <div
                class="proyecto"
                data-categoria="Residencial"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 1) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\306,sta maria CSL\finalizacion-obra-fachada-en-obra.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Residencial
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                            Instalaciones hidráulicas y montaje de equipos en cuarto de máquinas
                        </span>

                        <h3>
                            Lote 306 Santa Maria
                        </h3>

                        <p>
                            Santa Maria, Cabo San Lucas, Baja California Sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 2 -->
            <div
                class="proyecto"
                data-categoria="Hoteles"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 2) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\ATELIER_COSTA MUJERES\finalizacion-obra-equipos-filtracion.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Otros
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Suministro e instalación de equipos de bombeo, instalación de red de tuberías, válvulas y conexiones.
                        </span>

                        <h3>
                            Atelier
                        </h3>

                        <p>
                           Playa Mujeres
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 3 -->
            <div
                class="proyecto"
                data-categoria="Otros"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 3) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\CABO DEL SOL_PLAZA_ANIMA_CSL\finalizacion-obra-terminacion-obra.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Otros
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalaciones hidrosanitarias y suministro e instalación de equipos.
                        </span>

                        <h3>
                            Plaza Anima
                        </h3>

                        <p>
                           Cabo del Sol, Cabo San Lucas, Baja California Sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

             <!-- CARD 4 -->
            <div
                class="proyecto"
                data-categoria="Escuelas"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 4) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\CBTIS\inicio-obra-preparacion-inicial.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Escuelas
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Suministro e instalación de válvulas de seccionamiento, electro niveles, interruptores de presión, check, pichanchas y conexiones necesarias.
                        </span>

                        <h3>
                            CBTIS
                        </h3>

                        <p>
                           Cancún, Quintana Roo.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

                     <!-- CARD 5 -->
            <div
                class="proyecto"
                data-categoria="Restaurante"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 5) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\CHAMBAO_SJDC\finalizacion-obra-detalle-terminado.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Restaurante
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalaciones electricas y hidráulicas
                        </span>

                        <h3>
                            Chambao
                        </h3>

                        <p>
                           San Jose del Cabo, Baja California Sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 6 -->
            <div
                class="proyecto"
                data-categoria="Residencial"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 6) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\ESTERO\finalizacion-obra-instalaciones-terminadas.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Residencial
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalaciones electricas, hidráulicas y sanitaria.
                        </span>

                        <h3>
                            Estero
                        </h3>

                        <p>
                           San Jose del Cabo, Baja California Sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              {{-- <!-- CARD 7 -->
            <div
                class="proyecto"
                data-categoria="Departamentos"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 7) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\DPTOS COYOTE\DEPTOS COYOTE FINALIZACION DE OBRA 001.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Departamentos
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalaciones electricas, hidráulicas y sanitaria.
                        </span>

                        <h3>
                            Coyote
                        </h3>

                        <p>
                           San Jose del Cabo, Baja California Sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 8 -->
            <div
                class="proyecto"
                data-categoria="Otros"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 8) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\LAVANDERIA\LAVANDERIA FINALIZACION DE OBRA 006.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Otros
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalación de circuitos eléctricos, cableado, instalación de equipos
                        </span>

                        <h3>
                            Lavamatic
                        </h3>

                        <p>
                           Cancún, Quintana Roo.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 9 -->
            <div
                class="proyecto"
                data-categoria="Hospital"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 9) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 002.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Hospital
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalaciones de alimentadores, transformadores y tableros.
                        </span>

                        <h3>
                            ISSSTE
                        </h3>

                        <p>
                           San Jose del Cabo, Baja California Sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 10 -->
            <div
                class="proyecto"
                data-categoria="Hoteles"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 10) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO\10.-HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO FINALIZACION DE OBRA 002.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Hoteles
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                        Instalación de suministro e instalación de equipos de bombeo y filtrado.
                        </span>

                        <h3>
                            Hotel Unico
                        </h3>

                        <p>
                           Riviera Maya, Quintana Roo.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 11 -->
            <div
                class="proyecto"
                data-categoria="Residencial"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 11) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA FINALIZACION DE OBRA 002.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Residencial
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Ejecución de líneas hidráulicas principales de succión, retorno y suministro e instalación de accesorios empotrados en vaso de alberca.
                        </span>

                        <h3>
                            Lote 06 Sta Maria
                        </h3>

                        <p>
                           Santa maria.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 12 -->
            <div
                class="proyecto"
                data-categoria="Residencial"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 12) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 009.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Residencial
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                          Instalaciones sanitarias, hidráulicas, eléctricas y pluviales.
                        </span>

                        <h3>
                            Lote 80
                        </h3>

                        <p>
                          Playita San José del cabo.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 13 -->
            <div
                class="proyecto"
                data-categoria="Obras Publicas"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 13) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC FINALIZACION DE OBRA 006.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Obras Publicas
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalaciones sanitarias.
                        </span>

                        <h3>
                            Obra Pública
                        </h3>

                        <p>
                           Colonia vista Hermosa, San José del Cabo.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 14 -->
            <div
                class="proyecto"
                data-categoria="Residencial"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 14) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC FINALIZACION DE OBRA 002.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Residencial
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalaciones hidráulicas y PVC.
                        </span>

                        <h3>
                            Querencia
                        </h3>

                        <p>
                           San Jose del Cabo, Baja California Sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 15 -->
            <div
                class="proyecto"
                data-categoria="Residencial"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 15) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 007.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Residencial
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalaciones hidrosanitarias, pluviales, gas a servicios y tuberías para alberca.
                        </span>

                        <h3>
                            Palmilla Park 19
                        </h3>

                        <p>
                           San Jose del Cabo, Baja California Sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 16 -->
            <div
                class="proyecto"
                data-categoria="Hoteles"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 16) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO FINALIZACION DE OBRA 003.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                      Hoteles
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                            Instalaciones sanitarias, pluviales, hidráulicas Y HVAC
                        </span>

                        <h3>
                            Westin Regina
                        </h3>

                        <p>
                           Cancún, Quintana Roo.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 17 -->
            <div
                class="proyecto"
                data-categoria="Hoteles"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 17) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 015.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Hoteles
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                            Instalaciones sanitarias, pluviales y hidráulicas.
                        </span>

                        <h3>
                            Planet Hollywood
                        </h3>

                        <p>
                           Cancún, Quintana Roo.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 18 -->
            <div
                class="proyecto"
                data-categoria="Hoteles"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 18) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 007.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Hoteles
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                          Instalaciones hidráulica y PVC.
                        </span>

                        <h3>
                            Royalton
                        </h3>

                        <p>
                           Rivera maya, Quintana Roo.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 19 -->
            <div
                class="proyecto"
                data-categoria="Restaurante"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 19) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 010.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Restaurante
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                          Instalaciones Eléctricas, PVC y hidrosanitario.
                        </span>

                        <h3>
                            Rosa Negra
                        </h3>

                        <p>
                           Cabo San Lucas, Baja California Sur
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 20 -->
            <div
                class="proyecto"
                data-categoria="Otros"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 20) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\San Luis\20.-San Luis FINALIZACION DE OBRA 002.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                        Otros
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalaciones eléctricas y hidrosanitario.
                        </span>

                        <h3>
                            Nave Industrial
                        </h3>

                        <p>
                           San Luis Potosí.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

              <!-- CARD 21 -->
            <div
                class="proyecto"
                data-categoria="Restaurante"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 21) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 004.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                       restaurante
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalaciones electricas, hidráulicas y sanitaria.
                        </span>

                        <h3>
                            Taboo & Mamazzita
                        </h3>

                        <p>
                           Cabo San Lucas, Baja California Sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

             <!-- CARD 22 -->
            <div
                class="proyecto"
                data-categoria="Residencial"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 22) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-018.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                       Residencial
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                            Instalaciones eléctricas, hidrosanitario y pluvial.
                        </span>

                        <h3>
                            Chavira
                        </h3>

                        <p>
                           Cabo San Lucas, Baja California Sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

             <!-- CARD 23 -->
            <div
                class="proyecto"
                data-categoria="Otros"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 23) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\torre_stf\torre-stf-detalle-instalaciones-obra-002.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                       Otros
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                          Instalaciones hidráulica, sanitario y pluvial.
                        </span>

                        <h3>
                            Torre Santa Fe
                        </h3>

                        <p>
                          Ciudad de México.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

             <!-- CARD 24 -->
            <div
                class="proyecto"
                data-categoria="Residencial"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 24) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\lote_21\ovv21-avance-instalaciones-obra-002.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                       Residencial
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                           Instalaciones electricas, hidráulicas y sanitaria.
                        </span>

                        <h3>
                            Lote 21 Costa Palma
                        </h3>

                        <p>
                         La ribera, baja california sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div>

             <!-- CARD 25 -->
            <div
                class="proyecto"
                data-categoria="Residencial"
                data-aos="fade-up"
                data-aos-delay="100"
            >
                <a
                    href="{{ route('proyectos.show', 25) }}"
                    class="proyecto-card group"
                >

                    <img
                        src="{{ asset('images\lote_27\ovv27-avance-instalaciones-obra-002.webp') }}"
                        alt="Skyline Luxury Apartments"
                        class="proyecto-img"
                    >

                    <div class="proyecto-overlay"></div>

                    <div class="proyecto-brillo"></div>

                    <span class="proyecto-badge">
                      Residencial
                    </span>

                    <div class="proyecto-info">

                        <span class="proyecto-categoria">
                          Instalaciones hidrosanitarias, pluviales y suministros e instalaciones de equipos
                        </span>

                        <h3>
                            Lote 27 Costa Palma
                        </h3>

                        <p>
                           La ribera, baja california sur.
                        </p>

                        <span class="proyecto-enlace">
                            Ver proyecto
                            <span>→</span>
                        </span>

                    </div>

                </a>
            </div> --}}




        </div>

        <!-- MENSAJE SIN RESULTADOS -->
        <div
            id="sinResultados"
            class="hidden text-center bg-white rounded-2xl py-14 px-6 shadow-sm"
        >
            <p class="text-gray-500">
                No hay proyectos disponibles en esta categoría.
            </p>
        </div>

    </div>

</section>


@endsection
