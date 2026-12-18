<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    /**
     * LISTADO DE PROYECTOS
     */
    public function index(Request $request)
    {
        $proyectos = $this->obtenerProyectos();

        // Servicio enviado desde las tarjetas de inicio
        $servicio = $request->query('servicio');

        // Si viene un servicio, filtramos los proyectos
        if ($servicio) {
            $proyectos = array_filter($proyectos, function ($proyecto) use ($servicio) {
                return in_array($servicio, $proyecto['servicios'] ?? []);
            });
        }

        return view('proyectos', compact('proyectos', 'servicio'));
    }

    /**
     * DETALLE DEL PROYECTO
     */
    public function show($id)
    {
        $proyectos = $this->obtenerProyectos();

        abort_unless(isset($proyectos[$id]), 404);

        $proyecto = $proyectos[$id];

        return view('proyectos.show', compact('proyecto'));
    }

    /**
     * DATOS DE TODOS LOS PROYECTOS
     */
    private function obtenerProyectos()
    {
        return [

            1 => [

                'titulo' => 'Lote 306 Santa Maria',

                'categoria' => 'Residenciales',

                'tipo' => 'Instalaciones hidráulicas y montaje de equipos en cuarto de máquinas',

                'servicios' => [
                    'hidráulicas',
                    'Instalaciones',
                ],

                'ubicacion' => 'Santa Maria, Cabo San Lucas, Baja California Sur.',

                /*
                |--------------------------------------------------------------------------
                | IMAGEN PRINCIPAL
                |--------------------------------------------------------------------------
                */

                'imagen' => 'images\306,sta maria CSL\finalizacion-obra-fachada-en-obra.webp',

                /*
                |--------------------------------------------------------------------------
                | DESCRIPCIÓN
                |--------------------------------------------------------------------------
                */

                'descripcion' => 'Se realizó excavación por medios manuales para alojar líneas hidráulicas. Se tendió tubería de PVC Hidráulico Cédula 40 de 2" y 1-1/2", con sus respectivas conexiones, codos de 90° y 45°, Tees, válvulas de compuerta y válvula check antirretorno. La unión se realizó con limpiador y pegamento de alta presión para PVC. Se dejaron preparaciones para dren de fondo, desnatadores (skimmers) y boquillas de retorno.',

                /*
                |--------------------------------------------------------------------------
                | INFORMACIÓN GENERAL
                |--------------------------------------------------------------------------
                */

                'estado' => 'En proceso',

                'anio' => '01  Octubre  2025',

                /*
                |--------------------------------------------------------------------------
                | GALERÍA DEL PROYECTO
                |--------------------------------------------------------------------------
                |
                | Divide aquí las fotografías de cada proyecto.
                |
                | inicio  = fotografías al comenzar la obra
                | proceso = fotografías durante los trabajos
                | final   = fotografías del proyecto terminado
                |
                */

                'galeria' => [

                    /*
                    |--------------------------------------------------------------------------
                    | INICIO DEL PROYECTO
                    |--------------------------------------------------------------------------
                    */

                    'inicio' => [

                        'images\306,sta maria CSL\inicio-obra-area-de-trabajo.webp',
                        'images\306,sta maria CSL\inicio-obra-cimbra-inicial.webp',
                        'images\306,sta maria CSL\excavacion-inicial.webp',

                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | PROCESO DEL PROYECTO
                    |--------------------------------------------------------------------------
                    */

                    'proceso' => [

                        'images\306,sta maria CSL\proceso-obra-acabado-de-muro.webp',
                        'images\306,sta maria CSL\proceso-obra-acero-refuerzo-tuberias.webp',
                        'images\306,sta maria CSL\proceso-obra-acero-y-tuberias.webp',
                        'images\306,sta maria CSL\proceso-obra-amarre-acero.webp',
                        'images\306,sta maria CSL\proceso-obra-armado-acero.webp',
                        'images\306,sta maria CSL\proceso-obra-armado-acero-instalaciones.webp',
                        'images\306,sta maria CSL\proceso-obra-armado-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-armado-de-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-armado-losa-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-armado-muro-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-armado-muros.webp',
                        'images\306,sta maria CSL\proceso-obra-avance-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-avance-estructural.webp',
                        'images\306,sta maria CSL\proceso-obra-avance-excavacion.webp',
                        'images\306,sta maria CSL\proceso-obra-avance-muros-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-canalizacion-en-zanja.webp',
                        'images\306,sta maria CSL\proceso-obra-cimbra-de-muro.webp',
                        'images\306,sta maria CSL\proceso-obra-cimbra-e-instalaciones.webp',
                        'images\306,sta maria CSL\proceso-obra-cimbra-y-acero.webp',
                        'images\306,sta maria CSL\proceso-obra-cimentacion-colada.webp',
                        'images\306,sta maria CSL\proceso-obra-cimentacion-con-instalaciones.webp',
                        'images\306,sta maria CSL\proceso-obra-cimentacion-impermeabilizada.webp',
                        'images\306,sta maria CSL\proceso-obra-cimentacion-tuberias.webp',
                        'images\306,sta maria CSL\proceso-obra-colado-concreto.webp',
                        'images\306,sta maria CSL\proceso-obra-colado-concreto-personal.webp',
                        'images\306,sta maria CSL\proceso-obra-colado-de-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-colocacion-tuberias.webp',
                        'images\306,sta maria CSL\proceso-obra-conexion-de-tuberias.webp',
                        'images\306,sta maria CSL\proceso-obra-cuarto-de-instalaciones.webp',
                        'images\306,sta maria CSL\proceso-obra-estructura-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-estructura-concluida.webp',
                        'images\306,sta maria CSL\proceso-obra-estructura-de-concreto.webp',
                        'images\306,sta maria CSL\proceso-obra-excavacion-y-cimbra.webp',
                        'images\306,sta maria CSL\proceso-obra-instalaciones-en-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-instalaciones-en-muro.webp',
                        'images\306,sta maria CSL\proceso-obra-instalaciones-en-zanja.webp',
                        'images\306,sta maria CSL\proceso-obra-instalaciones-hidraulicas.webp',
                        'images\306,sta maria CSL\proceso-obra-instalaciones-hidrosanitarias.webp',
                        'images\306,sta maria CSL\proceso-obra-instalaciones-verticales.webp',
                        'images\306,sta maria CSL\proceso-obra-instalacion-tuberias.webp',
                        'images\306,sta maria CSL\proceso-obra-malla-de-refuerzo.webp',
                        'images\306,sta maria CSL\proceso-obra-mezcladora-concreto.webp',
                        'images\306,sta maria CSL\proceso-obra-muro-cimentacion-terminado.webp',
                        'images\306,sta maria CSL\proceso-obra-muro-de-concreto.webp',
                        'images\306,sta maria CSL\proceso-obra-muros-con-tuberias.webp',
                        'images\306,sta maria CSL\proceso-obra-muros-e-instalaciones.webp',
                        'images\306,sta maria CSL\proceso-obra-personal-en-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-trabajador-en-instalaciones.webp',
                        'images\306,sta maria CSL\proceso-obra-tuberias-en-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-trabajo-en-cimbra.webp',
                        'images\306,sta maria CSL\proceso-obra-trabajo-en-tuberias.webp',
                        'images\306,sta maria CSL\proceso-obra-trabajos-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-trabajos-encofrado.webp',
                        'images\306,sta maria CSL\proceso-obra-trabajos-instalaciones.webp',
                        'images\306,sta maria CSL\proceso-obra-tuberias-en-cimentacion.webp',
                        'images\306,sta maria CSL\proceso-obra-tuberias-en-losa.webp',
                        'images\306,sta maria CSL\proceso-obra-tuberias-y-cimbra.webp',
                        'images\306,sta maria CSL\proceso-obra-vaciado-de-concreto.webp',
                        'images\306,sta maria CSL\proceso-obra-vista-general-cimentacion.webp',

                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | FINAL DEL PROYECTO
                    |--------------------------------------------------------------------------
                    */

                    'final' => [

                        'images\306,sta maria CSL\finalizacion-obra-acabados-exteriores.webp',

                        'images\306,sta maria CSL\finalizacion-obra-cimentacion-terminada.webp',

                        'images\306,sta maria CSL\finalizacion-obra-fachada-en-obra.webp',

                        'images\306,sta maria CSL\finalizacion-obra-pasillo-terminado.webp',

                        'images\306,sta maria CSL\finalizacion-obra-patio-terminado.webp',

                    ],

                ],

            ],


            /*
            |--------------------------------------------------------------------------
            | SIGUIENTE PROYECTO
            |--------------------------------------------------------------------------
            |
            | Para agregar otro proyecto copia esta estructura:
            |
            */


            2 => [

                'titulo' => 'Atelier',

                'categoria' => 'Hoteles',

                'tipo' => 'Suministro e instalación de equipos de bombeo, instalación de red de tuberías, válvulas y conexiones.',

                'servicios' => [
                    'Instalaciones de bombeo',
                    'Suministro e instalación de equipos',
                    'Instalación de red de tuberías',
                ],

                'ubicacion' => 'Playa Mujeres',

                'imagen' => 'images\ATELIER_COSTA MUJERES\finalizacion-obra-equipos-filtracion.webp',

                'descripcion' => 'Las redes de tubería de acero aislada y PVC están instaladas, con sus válvulas y conexiones terminadas. ',

                'estado' => 'Completado',

                'anio' => '01  Agosto 2021',

                'galeria' => [

                    'inicio' => [
                        'images\ATELIER_COSTA MUJERES\inicio-obra-area-instalaciones.webp',
                        'images\ATELIER_COSTA MUJERES\inicio-obra-montaje-tuberias.webp',
                        'images\ATELIER_COSTA MUJERES\inicio-obra-preparacion-tuberias.webp',
                    ],

                    'proceso' => [
                        'images\ATELIER_COSTA MUJERES\proceso-obra-conexion-tuberia.webp',
                        'images\ATELIER_COSTA MUJERES\proceso-obra-conexion-valvula.webp',
                        'images\ATELIER_COSTA MUJERES\proceso-obra-instalacion-tuberia.webp',
                        'images\ATELIER_COSTA MUJERES\proceso-obra-instalacion-tuberias-pvc.webp',
                        'images\ATELIER_COSTA MUJERES\proceso-obra-montaje-instalaciones.webp',
                        'images\ATELIER_COSTA MUJERES\proceso-obra-montaje-lineas.webp',
                        'images\ATELIER_COSTA MUJERES\proceso-obra-supervision-instalaciones.webp',
                        'images\ATELIER_COSTA MUJERES\proceso-obra-trabajo-en-altura.webp',
                        'images\ATELIER_COSTA MUJERES\proceso-obra-valvula-tuberia.webp',
                    ],

                    'final' => [
                        'images\ATELIER_COSTA MUJERES\finalizacion-obra-bomba-tuberias.webp',
                        'images\ATELIER_COSTA MUJERES\finalizacion-obra-equipos-filtracion.webp',
                        'images\ATELIER_COSTA MUJERES\finalizacion-obra-equipos-presurizacion.webp',
                        'images\ATELIER_COSTA MUJERES\finalizacion-obra-red-tuberias.webp',
                        'images\ATELIER_COSTA MUJERES\finalizacion-obra-sistema-tratamiento.webp',
                    ],

                ],

            ],

            3 => [

                'titulo' => 'Plaza Anima',

                'categoria' => 'Otros',

                'tipo' => 'Instalaciones hidrosanitarias y suministro e instalación de equipos.',

                'servicios' => [
                    'instalaciones ',
                    'suministro e instalación de equipos',
                    'hidrosanitarias',
                ],

                'ubicacion' => 'Cabo del Sol, Cabo San Lucas, Baja California Sur.',

                'imagen' => 'images\CABO DEL SOL_PLAZA_ANIMA_CSL\finalizacion-obra-terminacion-obra.webp',

                'descripcion' => 'Se realizaron pruebas de funcionamiento, balanceo de aire y medición de temperatura de inyección (14°C - 16°C).
Termostatos operando correctamente, con control independiente por local.
Sistema sin fugas en ductos ni en red hidráulica.
Se entrega la plaza con sistema de aire acondicionado funcionando en condiciones óptimas, lista para operación comercial. Se anexan garantías de equipos, manuales de operación y carta de correcto funcionamiento.',

                'estado' => 'Completado',

                'anio' => '03  Diciembre  2025',

                'galeria' => [

                    'inicio' => [
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\inicio-obra-area-trabajo.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\inicio-obra-levantamiento-inicial.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\inicio-obra-preparacion-inicial.webp',
                    ],

                    'proceso' => [
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-avance-final.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-avance-instalaciones.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-avance-obra.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-avance-tuberias.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-conexion-equipos.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-conexion-instalaciones.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-detalle-instalacion.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-instalacion-equipos.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-instalaciones-en-proceso.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-instalaciones-interiores.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-instalacion-tuberias.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-montaje-instalaciones.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-montaje-tecnico.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-revision-instalaciones.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-trabajos-instalacion.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-trabajos-interiores.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-trabajos-tecnicos.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\proceso-obra-tuberias-en-proceso.webp',
                    ],

                    'final' => [
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\finalizacion-obra-acabados-finales.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\finalizacion-obra-detalle-final.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\finalizacion-obra-entrega-instalaciones.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\finalizacion-obra-instalaciones-terminadas.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\finalizacion-obra-instalacion-final.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\finalizacion-obra-obra-finalizada.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\finalizacion-obra-revision-final.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\finalizacion-obra-terminacion-obra.webp',
                        'images\CABO DEL SOL_PLAZA_ANIMA_CSL\finalizacion-obra-trabajo-finalizado.webp',
                    ],

                ],

            ],

             4 => [

                'titulo' => 'CBTIS',

                'categoria' => 'Escuelas',

                'tipo' => 'Suministro e instalación de válvulas de seccionamiento, electro niveles, interruptores de presión, check, pichanchas y conexiones necesarias.',

                'servicios' => [
                    'suministro e instalación de válvulas de seccionamiento',
                    'hidrosanitarias',
                ],

                'ubicacion' => 'Cancún, Quintana Roo.',

                'imagen' => 'images\CBTIS\inicio-obra-preparacion-inicial.webp',

                'descripcion' => 'Sistema hidroneumático instalado conforme a fotografía, con 3 tinacos interconectados y 2 bombas en arreglo dúplex operando correctamente. Red hidráulica sin fugas, con válvulas de seccionamiento operativas por tinaco. Se realizaron pruebas de arranque, presión y gasto, logrando presión constante en la red de 35 a 45 PSI. Bombas con giro correcto, sin vibración, con succión y descarga selladas. Azotea entregada limpia, sin daños a la impermeabilización',

                'estado' => 'Completado',

                'anio' => '31  agosto  2026',

                'galeria' => [

                    'inicio' => [
                        'images\CBTIS\inicio-obra-area-trabajo.webp',
                        'images\CBTIS\inicio-obra-preparacion-inicial.webp',
                    ],

                    'proceso' => [
                        'images\CBTIS\proceso-obra-avance-obra.webp',
                        'images\CBTIS\proceso-obra-instalaciones-en-proceso.webp',
                        'images\CBTIS\proceso-obra-trabajos-en-proceso.webp',
                    ],

                    'final' => [
                        'images\CBTIS\finalizacion-obra-acabados-finales.webp',
                        'images\CBTIS\finalizacion-obra-instalaciones-terminadas.webp',
                        'images\CBTIS\finalizacion-obra-trabajo-finalizado.webp',
                    ],

                ],

            ],

            5 => [

                'titulo' => 'Chambao',

                'categoria' => 'Restaurante',

                'tipo' => 'Instalaciones electricas y hidráulicas',

                'servicios' => [
                    'suministro e instalación de válvulas de seccionamiento',
                    'hidrosanitarias',
                ],

                'ubicacion' => 'San Jose del Cabo, Baja California Sur.',

                'imagen' => 'images\CHAMBAO_SJDC\finalizacion-obra-detalle-terminado.webp',

                'descripcion' => 'Red instalada sin fugas, con flujo correcto y registros operables. Trampa de grasa instalada y funcionando.
                Red pluvial instalada y probada, con coladeras libres y pasos en azotea impermeabilizados sin filtraciones.',

                'estado' => 'Completado',

                'anio' => '15  Abril  2023',

                'galeria' => [

                    'inicio' => [
                        'images\CHAMBAO_SJDC\inicio-obra-area-inicial.webp',
                        'images\CHAMBAO_SJDC\inicio-obra-condiciones-iniciales.webp',
                        'images\CHAMBAO_SJDC\inicio-obra-preparacion-area.webp',
                    ],

                    'proceso' => [
                        'images\CHAMBAO_SJDC\proceso-obra-avance-area.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-avance-componentes.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-avance-conexiones.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-avance-general.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-avance-instalaciones.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-avance-interior.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-avance-montaje.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-avance-tecnico.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-avance-trabajos.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-avance-tuberias.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-conexion-instalaciones.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-conexion-tuberias.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-detalle-area.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-detalle-componentes.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-detalle-conexiones.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-detalle-general.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-detalle-montaje.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-detalle-tecnico.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-detalle-trabajos.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-detalle-tuberias.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-evidencia-avance.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-evidencia-instalacion.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-instalacion-area.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-instalacion-componentes.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-instalacion-conexiones.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-instalaciones-en-proceso.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-instalaciones-interiores.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-instalacion-general.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-instalacion-interior.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-instalacion-tecnica.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-instalacion-tuberias.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-montaje-area.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-montaje-componentes.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-montaje-conexiones.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-montaje-general.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-montaje-instalaciones.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-montaje-interior.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-montaje-tecnico.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-montaje-tuberias.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-preparacion-instalaciones.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-revision-area.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-revision-componentes.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-revision-general.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-revision-instalaciones.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-revision-trabajos.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-revision-tuberias.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-trabajos-area.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-trabajos-en-proceso.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-trabajos-instalacion.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-trabajos-instalaciones.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-trabajos-interiores.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-trabajos-montaje.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-trabajos-tecnicos.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-trabajos-tuberias.webp',
                        'images\CHAMBAO_SJDC\proceso-obra-zona-trabajo.webp',
                    ],

                    'final' => [
                        'images\CHAMBAO_SJDC\finalizacion-obra-acabados-finales.webp',
                        'images\CHAMBAO_SJDC\finalizacion-obra-detalle-final.webp',
                        'images\CHAMBAO_SJDC\finalizacion-obra-detalle-terminado.webp',
                        'images\CHAMBAO_SJDC\finalizacion-obra-entrega-trabajos.webp',
                        'images\CHAMBAO_SJDC\finalizacion-obra-evidencia-final.webp',
                        'images\CHAMBAO_SJDC\finalizacion-obra-instalaciones-terminadas.webp',
                        'images\CHAMBAO_SJDC\finalizacion-obra-instalacion-final.webp',
                        'images\CHAMBAO_SJDC\finalizacion-obra-obra-finalizada.webp',
                        'images\CHAMBAO_SJDC\finalizacion-obra-revision-final.webp',
                        'images\CHAMBAO_SJDC\finalizacion-obra-revision-terminada.webp',
                        'images\CHAMBAO_SJDC\finalizacion-obra-terminacion-instalaciones.webp',
                        'images\CHAMBAO_SJDC\finalizacion-obra-trabajo-finalizado.webp',
                    ],

                ],

            ],


            6 => [

                'titulo' => 'Estero',

                'categoria' => 'Residencial',

                'tipo' => 'Instalaciones electricas y hidráulicas',

                'servicios' => [
                    'instalaciones hidráulicas',
                    'hidrosanitarias',
                    'instalaciones eléctricas'
                ],

                'ubicacion' => 'San Jose del Cabo, Baja California Sur.',

                'imagen' => 'images\ESTERO\finalizacion-obra-instalaciones-terminadas.webp',

                'descripcion' => ': Sistema sanitario instalado y funcionando en todos los departamentos, sin fugas y con ventilación operativa hasta azotea.
                Sistema hidráulico presurizado en toda la torre, con presión constante en todos los departamentos, pruebas hidrostáticas aprobadas y sin fugas.',

                'estado' => 'Completado',

                'anio' => '23  diciembre 2025',

                'galeria' => [

                    'inicio' => [
                        'images\ESTERO\inicio-obra-area-inicial.webp',
                        'images\ESTERO\inicio-obra-condiciones-iniciales.webp',
                        'images\ESTERO\inicio-obra-preparacion-area.webp',
                        'images\ESTERO\inicio-obra-zona-intervencion.webp',
                    ],

                    'proceso' => [
                        'images\ESTERO\proceso-obra-avance-instalaciones.webp',
                        'images\ESTERO\proceso-obra-avance-obra.webp',
                        'images\ESTERO\proceso-obra-avance-trabajos.webp',
                        'images\ESTERO\proceso-obra-avance-tuberias.webp',
                        'images\ESTERO\proceso-obra-conexion-equipos.webp',
                        'images\ESTERO\proceso-obra-conexion-instalaciones.webp',
                        'images\ESTERO\proceso-obra-detalle-conexiones.webp',
                        'images\ESTERO\proceso-obra-detalle-instalacion.webp',
                        'images\ESTERO\proceso-obra-detalle-tuberias.webp',
                        'images\ESTERO\proceso-obra-evidencia-21.webp',
                        'images\ESTERO\proceso-obra-evidencia-22.webp',
                        'images\ESTERO\proceso-obra-evidencia-23.webp',
                        'images\ESTERO\proceso-obra-evidencia-24.webp',
                        'images\ESTERO\proceso-obra-evidencia-25.webp',
                        'images\ESTERO\proceso-obra-evidencia-26.webp',
                        'images\ESTERO\proceso-obra-evidencia-27.webp',
                        'images\ESTERO\proceso-obra-evidencia-28.webp',
                        'images\ESTERO\proceso-obra-evidencia-29.webp',
                        'images\ESTERO\proceso-obra-evidencia-30.webp',
                        'images\ESTERO\proceso-obra-evidencia-31.webp',
                        'images\ESTERO\proceso-obra-evidencia-32.webp',
                        'images\ESTERO\proceso-obra-evidencia-33.webp',
                        'images\ESTERO\proceso-obra-instalacion-conexiones.webp',
                        'images\ESTERO\proceso-obra-instalacion-equipos.webp',
                        'images\ESTERO\proceso-obra-instalaciones-en-proceso.webp',
                        'images\ESTERO\proceso-obra-instalacion-tuberias.webp',
                        'images\ESTERO\proceso-obra-montaje-instalaciones.webp',
                        'images\ESTERO\proceso-obra-montaje-tecnico.webp',
                        'images\ESTERO\proceso-obra-montaje-tuberias.webp',
                        'images\ESTERO\proceso-obra-revision-instalaciones.webp',
                        'images\ESTERO\proceso-obra-trabajos-en-proceso.webp',
                        'images\ESTERO\proceso-obra-trabajos-interiores.webp',
                        'images\ESTERO\proceso-obra-trabajos-tecnicos.webp',
                    ],

                    'final' => [
                        'images\ESTERO\finalizacion-obra-acabados-finales.webp',
                        'images\ESTERO\finalizacion-obra-detalle-final.webp',
                        'images\ESTERO\finalizacion-obra-entrega-instalaciones.webp',
                        'images\ESTERO\finalizacion-obra-evidencia-11.webp',
                        'images\ESTERO\finalizacion-obra-evidencia-12.webp',
                        'images\ESTERO\finalizacion-obra-evidencia-13.webp',
                        'images\ESTERO\finalizacion-obra-evidencia-14.webp',
                        'images\ESTERO\finalizacion-obra-evidencia-final.webp',
                        'images\ESTERO\finalizacion-obra-instalaciones-terminadas.webp',
                        'images\ESTERO\finalizacion-obra-instalacion-final.webp',
                        'images\ESTERO\finalizacion-obra-obra-finalizada.webp',
                        'images\ESTERO\finalizacion-obra-revision-final.webp',
                        'images\ESTERO\finalizacion-obra-terminacion-obra.webp',
                        'images\ESTERO\finalizacion-obra-trabajo-finalizado.webp',

                    ],

                ],

            ],

//             7 => [

//                 'titulo' => 'Coyote',

//                 'categoria' => 'Departamentos',

//                 'tipo' => 'Instalaciones electricas, hidráulicas y sanitarias',

//                 'servicios' => [
//                     'instalaciones hidráulicas',
//                     'sanitarias',
//                     'instalaciones eléctricas'
//                 ],

//                 'ubicacion' => 'San Jose del Cabo, Baja California Sur.',

//                 'imagen' => 'images\DPTOS COYOTE\DEPTOS COYOTE FINALIZACION DE OBRA 001.webp',

//                 'descripcion' => ':Sistema hidráulico presurizado en toda la torre, con presión constante en todos los departamentos, pruebas hidrostáticas aprobadas y sin fugas.
//                 Sistema eléctrico energizado y operando en departamentos y áreas comunes, con tableros identificados, circuitos balanceados y pruebas eléctricas satisfactorias.
//                 ',

//                 'estado' => 'Completado',

//                 'anio' => '23  Diciembre 2024',

//                 'galeria' => [

//                     'inicio' => [
//                         'images\DPTOS COYOTE\DEPTOS COYOTE INICIO DE OBRA 001.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE INICIO DE OBRA 002.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE INICIO DE OBRA 003.webp',
//                     ],

//                     'proceso' => [
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 001.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 002.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 003.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 004.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 005.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 006.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 007.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 008.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 009.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 010.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 011.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 012.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 013.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 014.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 015.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 016.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 017.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 018.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 019.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 020.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 021.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 022.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 023.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 024.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 025.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 026.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 027.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 028.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 029.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 030.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 031.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 032.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 033.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 034.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 035.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 036.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 037.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 038.webP',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 039.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 040.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE PROCESO DE OBRA 041.webp',
//                     ],

//                     'final' => [
//                         'images\DPTOS COYOTE\DEPTOS COYOTE FINALIZACION DE OBRA 001.webp',
//                         'images\DPTOS COYOTE\DEPTOS COYOTE FINALIZACION DE OBRA 002.webp',

//                     ],

//                 ],

//             ],

//            8 => [

//                 'titulo' => 'Lavamatic',

//                 'categoria' => 'Otros',

//                 'tipo' => ' Instalación de circuitos eléctricos, cableado, instalación de equipos',

//                 'servicios' => [
//                     'instalaciones de equipos',
//                     'cableado',
//                     'instalaciones eléctricas',
//                 ],

//                 'ubicacion' => 'Cancún, Quintana Roo.',

//                 'imagen' => 'images\LAVANDERIA\LAVANDERIA FINALIZACION DE OBRA 006.webp',

//                 'descripcion' => 'Todos los equipos de lavandería (lavadoras y secadoras) energizados a 220V, probados con carga real y operando sin sobrecalentamiento ni caída de tensión.
// Circuitos de alumbrado y contactos de servicio funcionando al 100%.
// Tablero principal balanceado, identificado y con tierra física efectiva.
// Pruebas eléctricas aprobadas y local entregado limpio.
// ',

//                 'estado' => 'Completado',

//                 'anio' => '30 JUNIO 19',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\LAVANDERIA\LAVANDERIA INICIO DE OBRA 001.webp',

//                         'images\LAVANDERIA\LAVANDERIA INICIO DE OBRA 002.webp',

//                         'images\LAVANDERIA\LAVANDERIA INICIO DE OBRA 003.webp',

//                         'images\LAVANDERIA\LAVANDERIA INICIO DE OBRA 004.webp',

//                         'images\LAVANDERIA\LAVANDERIA INICIO DE OBRA 005.webp',

//                     ],

//                     'proceso' => [
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 001.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 002.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 003.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 004.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 005.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 006.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 007.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 008.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 009.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 010.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 011.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 012.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 013.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 014.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 015.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 016.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 017.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 018.webp',
//                         'images\LAVANDERIA\LAVANDERIA PROCESO DE OBRA 019.webp',

//                     ],

//                     'final' => [

//                         'images\LAVANDERIA\LAVANDERIA FINALIZACION DE OBRA 001.webp',

//                         'images\LAVANDERIA\LAVANDERIA FINALIZACION DE OBRA 002.webp',
//                         'images\LAVANDERIA\LAVANDERIA FINALIZACION DE OBRA 003.webp',
//                         'images\LAVANDERIA\LAVANDERIA FINALIZACION DE OBRA 004.webp',
//                         'images\LAVANDERIA\LAVANDERIA FINALIZACION DE OBRA 005.webp',

//                     ],

//                 ],

//             ],

//               9 => [

//                 'titulo' => 'ISSSTE',

//                 'categoria' => 'Hospitales',

//                 'tipo' => ' Instalaciones de alimentadores, transformadores y tableros.',

//                 'servicios' => [
//                     'instalaciones alimentadores',
//                     'instalaciones transformadores',
//                     'instalaciones tableros',
//                 ],

//                 'ubicacion' => 'San Jose del Cabo, Baja California Sur.',

//                 'imagen' => 'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 002.webp',

//                 'descripcion' => 'Todos los tableros generales y de distribución montados, peinados, identificados, balanceados y energizados con 220/127V y 480V según área.
// Sistema eléctrico principal del ISSSTE CSL operando de manera continua y estable. Se entregan protocolos de pruebas, reporte fotográfico, diagramas unifilares y garantías de equipos.
// Obra entregada a entera satisfacción del ISSSTE CSL para su operación inmediata.

// ',

//                 'estado' => 'Completado',

//                 'anio' => '31 Agosto 2024',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\ISSTE CSL\9.-ISSTE CSL INICIO DE OBRA 001.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL INICIO DE OBRA 002.webp',

//                     ],

//                     'proceso' => [

//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 001.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 002.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 003.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 004.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 005.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 006.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 007.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 008.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 009.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 010.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 011.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 012.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 013.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL PROCESO DE OBRA 014.webp',



//                     ],

//                     'final' => [

//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 001.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 002.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 003.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 004.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 005.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 006.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 007.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 008.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 009.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 010.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 011.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 012.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 013.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 014.webp',
//                         'images\ISSTE CSL\9.-ISSTE CSL FINALIZACION DE OBRA 015.webp',


//                     ],

//                 ],

//             ],

//               10 => [

//                 'titulo' => 'Hotel Unico',

//                 'categoria' => 'Hoteles',

//                 'tipo' => ' Instalación de suministro e instalación de equipos de bombeo y filtrado.',

//                 'servicios' => [
//                     'instalación suministro',
//                     'instalación equipos bombeo',
//                     'instalación equipos filtrado',
//                 ],

//                 'ubicacion' => 'Riviera Maya, Quintana Roo.',

//                 'imagen' => 'images\HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO\10.-HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO FINALIZACION DE OBRA 002.webp',

//                 'descripcion' => 'Instalación de bombas centrífugas para recirculación, filtros de arena de alto rendimiento, bombas para juegos y atracciones de parque acuático, sopladores, tableros eléctricos de control y fuerza, sistema de cloración y dosificación química automática.',

//                 'estado' => 'Completado',

//                 'anio' => '30 Diciembre 2011',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO\10.-HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO INICIO DE OBRA 001.webp',

//                     ],

//                     'proceso' => [

//                         'images\HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO\10.-HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO PROCESO DE OBRA 001.webp',
//                         'images\HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO\10.-HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO PROCESO DE OBRA 002.webp',

//                     ],

//                     'final' => [

//                         'images\HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO\10.-HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO FINALIZACION DE OBRA 001.webp',
//                         'images\HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO\10.-HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO FINALIZACION DE OBRA 002.webp',
//                         'images\HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO\10.-HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO FINALIZACION DE OBRA 003.webp',
//                         'images\HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO\10.-HOTEL UNICO_RIVERA_MAYA_AKUMAL_QUINTANA_ROO FINALIZACION DE OBRA 004.webp',

//                     ],

//                 ],

//             ],

//                           11 => [

//                 'titulo' => 'Lote 06 Sta Maria',

//                 'categoria' => 'Residencial',

//                 'tipo' => ' Ejecución de líneas hidráulicas principales de succión, retorno y suministro e instalación de accesorios empotrados en vaso de alberca.',

//                 'servicios' => [
//                     'instalación suministro',
//                     'instalación accesorios empotrados',

//                 ],

//                 'ubicacion' => 'Santa maria.',

//                 'imagen' => 'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA FINALIZACION DE OBRA 002.webp',

//                 'descripcion' => 'Se realizó montaje de equipos sobre base de concreto existente, nivelados y anclados. Se ejecutó interconexión hidráulica entre bomba-filtro-calentador-retorno mediante un cabezal de válvulas tipo bypass que permite aislar equipos para mantenimiento. Se instaló manómetro, mirilla de flujo y conexiones eléctricas al tablero de control.',

//                 'estado' => 'En proceso',

//                 'anio' => '01 Octubre 2025',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA INICIO DE OBRA 001.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA INICIO DE OBRA 002.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA INICIO DE OBRA 003.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA INICIO DE OBRA 004.webp',

//                     ],

//                     'proceso' => [
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 001.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 002.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 003.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 004.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 005.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 006.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 007.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 008.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 009.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 010.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 011.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 012.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 013.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 014.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 015.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 016.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 017.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 018.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 019.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA PROCESO DE OBRA 020.webp',


//                     ],

//                     'final' => [

//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA FINALIZACION DE OBRA 001.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA FINALIZACION DE OBRA 002.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA FINALIZACION DE OBRA 003.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA FINALIZACION DE OBRA 004.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA FINALIZACION DE OBRA 005.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA FINALIZACION DE OBRA 006.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA FINALIZACION DE OBRA 007.webp',
//                         'images\LOTE 06, STA MARIA\11.-LOTE 06, STA MARIA FINALIZACION DE OBRA 008.webp',


//                     ],

//                 ],

//             ],

//                     12 => [

//                 'titulo' => 'Lote 80 ',

//                 'categoria' => 'Residencial',

//                 'tipo' => ' Instalaciones sanitarias, hidráulicas, eléctricas y pluviales. ',

//                 'servicios' => [
//                     'instalación sanitarias',
//                     'instalación hidráulicas',
//                     'instalación eléctricas',
//                     'instalación pluviales'

//                 ],

//                 'ubicacion' => 'Playita San José del cabo.',

//                 'imagen' => 'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 009.webp',

//                 'descripcion' => 'Se recibe vivienda en obra negra con estructura, muros, losas y vasos de alberca y tinas frías en obra civil terminada para ejecución de instalaciones.',

//                 'estado' => 'Completado',

//                 'anio' => '23 diciembre 2025',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC INICIO DE OBRA 001.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC INICIO DE OBRA 002.webp',
//                     ],

//                     'proceso' => [

//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC PROCESO DE OBRA 001.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC PROCESO DE OBRA 002.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC PROCESO DE OBRA 003.webp',

//                     ],

//                     'final' => [
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 001.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 002.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 003.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 004.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 005.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 006.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 007.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 008.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 009.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 010.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 011.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 012.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 013.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 014.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 015.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 016.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 017.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 018.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 019.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 020.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 021.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 022.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 023.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 024.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 025.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 026.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 027.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 028.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 029.webp',
//                         'images\LOTE 80,PLAYITA SJDC\12.-LOTE 80,PLAYITA SJDC FINALIZACION DE OBRA 030.webp',

//                     ],

//                 ],

//             ],

//                                 13 => [

//                 'titulo' => 'Obra Pública',

//                 'categoria' => 'Obras públicas',

//                 'tipo' => '  Instalaciones sanitarias. ',

//                 'servicios' => [
//                     'instalación sanitarias',

//                 ],

//                 'ubicacion' => 'Colonia vista Hermosa, San José del Cabo.',

//                 'imagen' => 'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC FINALIZACION DE OBRA 006.webp',

//                 'descripcion' => 'Tubería instalada sin fisuras, con juntas herméticas y sin infiltraciones.
// Pruebas de hermeticidad y de mandril aprobadas en todos los tramos. Pozos de visita construidos, con tapas colocadas y medias cañas terminadas con flujo correcto.
// ',

//                 'estado' => 'Completado',

//                 'anio' => 'Noviembre 2025',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC INICIO DE OBRA 001.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC INICIO DE OBRA 002.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC INICIO DE OBRA 003.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC INICIO DE OBRA 004.webp',
//                     ],

//                     'proceso' => [
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 001.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 002.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 003.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 004.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 005.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 006.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 007.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 008.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 009.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 010.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 011.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 012.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 013.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 014.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 015.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC PROCESO DE OBRA 016.webp',

//                     ],

//                     'final' => [
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC FINALIZACION DE OBRA 003.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC FINALIZACION DE OBRA 004.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC FINALIZACION DE OBRA 005.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC FINALIZACION DE OBRA 006.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC FINALIZACION DE OBRA 007.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC FINALIZACION DE OBRA 008.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC FINALIZACION DE OBRA 009.webp',
//                         'images\OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC\13.-OBRA_PUBLICA_SANITARIA_GOBIERNO DE SJC FINALIZACION DE OBRA 010.webp',

//                     ],

//                 ],

//             ],

//             14 => [

//                 'titulo' => 'Querencia',

//                 'categoria' => 'Residencial',

//                 'tipo' => '  Instalaciones hidráulicas y PVC. ',

//                 'servicios' => [
//                     'instalación hidráulicas',
//                     'instalación PVC',

//                 ],

//                 'ubicacion' => 'San José del Cabo, Baja California Sur.',

//                 'imagen' => 'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC FINALIZACION DE OBRA 002.webp',

//                 'descripcion' => 'Instalación de desnatadores (skimmers) en perímetro, boquillas de retorno de 1.5" en muros, boquillas de aspiración para barredora, y caja de nivel.
// Tendido de red hidráulica perimetral al vaso con PVC cédula 40 de 2" y 2.5" desde cada accesorio hacia cuarto de máquinas, con pendiente y ahogada en losa y muros.
// ',

//                 'estado' => 'Completado',

//                 'anio' => '3 septiembre 2023',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC INICIO DE OBRA 001.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC INICIO DE OBRA 002.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC INICIO DE OBRA 003.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC INICIO DE OBRA 004.webp',
//                     ],

//                     'proceso' => [

//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC PROCESO DE OBRA 001.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC PROCESO DE OBRA 002.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC PROCESO DE OBRA 003.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC PROCESO DE OBRA 004.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC PROCESO DE OBRA 005.webp',

//                     ],

//                     'final' => [
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC FINALIZACION DE OBRA 003.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC FINALIZACION DE OBRA 004.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC FINALIZACION DE OBRA 005.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC FINALIZACION DE OBRA 006.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC FINALIZACION DE OBRA 007.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC FINALIZACION DE OBRA 008.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC FINALIZACION DE OBRA 009.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC FINALIZACION DE OBRA 010.webp',
//                         'images\QUERENCIA__SJDC\14.-QUERENCIA__SJDC FINALIZACION DE OBRA 011.webp',

//                     ],

//                 ],

//             ],

//                         15 => [

//                 'titulo' => 'Palmilla Park 19',

//                 'categoria' => 'Residencial',

//                 'tipo' => '  Instalaciones hidrosanitarias, pluviales, gas a servicios y tuberías para alberca. ',

//                 'servicios' => [
//                     'instalación hidrosanitarias',
//                     'instalación pluviales',
//                     'instalación gas a servicios',
//                     'instalación tuberías para alberca',

//                 ],

//                 'ubicacion' => 'San José del Cabo, Baja California Sur.',

//                 'imagen' => 'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 007.webp',

//                 'descripcion' => 'Se inició trazo y excavación para canalización de media tensión, instalación de ductería y registros. Se coló base de concreto para transformador de 15 KVA y se encuentra en proceso el suministro y montaje del equipo. Se ejecuta el tendido de alimentadores de media y baja tensión con cable de cobre THW-LS y XLP. Se realiza ranurado, instalación de tubería conduit, cajas, cableado de luminarias, contactos y salidas eléctricas.',

//                 'estado' => 'En proceso',

//                 'anio' => '28 Octubre 2025',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 INICIO DE OBRA 001.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 INICIO DE OBRA 002.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 INICIO DE OBRA 003.webp',
//                     ],

//                     'proceso' => [

//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 001.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 002.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 003.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 004.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 005.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 006.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 007.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 008.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 009.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 010.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 011.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 012.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 013.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 014.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 015.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 016.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 017.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 018.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 019.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 020.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 021.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 022.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 023.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 024.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 025.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 026.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 027.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 028.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 029.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 030.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 031.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 032.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 033.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 034.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 035.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 036.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 037.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 038.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 039.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 040.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 041.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 042.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 043.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 044.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 045.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 046.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 047.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 048.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 049.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 050.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 051.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 052.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 053.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 054.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 055.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 056.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 057.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 058.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 059.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 060.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 061.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 062.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 063.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 064.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 065.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 066.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 067.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 068.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 069.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 070.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 071.webp',
//                         'images\PALMILLA_PARK_19\15.-PALMILLA_PARK_19 PROCESO DE OBRA 072.webp',


//                     ],

//                 ],

//             ],

//              16 => [

//                 'titulo' => 'Westin Regina',

//                 'categoria' => 'Hoteles',

//                 'tipo' => ' Instalaciones sanitarias, pluviales, hidráulicas Y HVAC ',

//                 'servicios' => [
//                     'instalación pluviales',
//                     'instalación hidráulicas',
//                     'instalación sanitarias',


//                 ],

//                 'ubicacion' => 'Cancún, Quintana Roo.',

//                 'imagen' => 'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO FINALIZACION DE OBRA 003.webp',

//                 'descripcion' => 'Instalación de niples, coples, adaptadores y tuercas unión para mantenimiento futuro. Pruebas y puesta en marcha: Prueba hidrostática a 100 PSI durante 24 horas sin caída de presión, con manómetro certificado y reporte fotográfico. Purga de aire de toda la red. Apertura de válvulas, regulación de presión con reguladoras de 3/4" donde se requirió, verificación de flujo en todos los muebles sanitarios (WC, lavabos, regaderas). Verificación de recirculación de agua caliente con retorno funcionando y temperatura estable.',

//                 'estado' => 'Completado',

//                 'anio' => '25 MAYO 2019',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO INICIO DE OBRA 001.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO INICIO DE OBRA 002.webp',
//                     ],

//                     'proceso' => [
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 001.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 002.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 003.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 004.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 005.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 006.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 007.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 008.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 009.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 010.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 011.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 012.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 013.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 014.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 015.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 016.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 017.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 018.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 019.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO PROCESO DE OBRA 020.webp',

//                     ],

//                     'final' => [
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO FINALIZACION DE OBRA 001.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO FINALIZACION DE OBRA 002.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO FINALIZACION DE OBRA 003.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO FINALIZACION DE OBRA 004.webp',
//                         'images\WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO\16.-WESTIN_REGINA_ZONA HOTELERA, CANCUN_QUINTANA_ROO FINALIZACION DE OBRA 005.webp',

//                     ],

//                 ],

//             ],

//             17 => [

//                 'titulo' => 'Planet Hollywood',

//                 'categoria' => 'Hoteles',

//                 'tipo' => ' Instalaciones sanitarias, pluviales y hidráulicas.',

//                 'servicios' => [
//                     'instalación pluviales',
//                     'instalación hidráulicas',
//                     'instalación sanitarias',


//                 ],

//                 'ubicacion' => 'Cancún, Quintana Roo.',

//                 'imagen' => 'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 015.webp',

//                 'descripcion' => 'Instalación de válvulas de seccionamiento por núcleo de baños para mantenimiento sin afectar operación del hotel. Instalación de red de agua caliente y recirculación en PPR con aislamiento armaflex para baños públicos con agua caliente. Soportería en plafón con y abrazaderas tipo pera a cada 1.00 m. Conexionado a cisterna, hidroneumático y calderas centrales.',

//                 'estado' => 'Completado',

//                 'anio' => 'Diciembre 2021',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO INICIO DE OBRA 001.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO INICIO DE OBRA 002.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO INICIO DE OBRA 003.webp',
//                     ],

//                     'proceso' => [

//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO PROCESO DE OBRA 001.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO PROCESO DE OBRA 002.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO PROCESO DE OBRA 003.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO PROCESO DE OBRA 004.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO PROCESO DE OBRA 005.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO PROCESO DE OBRA 006.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO PROCESO DE OBRA 007.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO PROCESO DE OBRA 008.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO PROCESO DE OBRA 009.webp',


//                     ],

//                     'final' => [
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 001.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 002.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 003.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 004.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 005.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 006.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 007.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 008.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 009.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 010.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 011.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 012.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 013.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 014.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 015.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 016.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 017.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 018.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 019.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 020.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 021.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 022.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 023.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 024.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 025.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 026.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 027.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 028.webp',
//                         'images\PLANET HOLLYWOOD_QUINTAN_ROO\17.-PLANET HOLLYWOOD_QUINTAN_ROO FINALIZACION DE OBRA 029.webp',


//                     ],

//                 ],

//             ],


//             18 => [

//                 'titulo' => 'Royalton',

//                 'categoria' => 'Hoteles',

//                 'tipo' => ' Instalaciones hidráulica y PVC.',

//                 'servicios' => [
//                     'instalación hidráulica',
//                     'instalación PVC'
//                 ],

//                 'ubicacion' => 'Riviera Maya, Quintana Roo.',

//                 'imagen' => 'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 007.webp',

//                 'descripcion' => 'Suministro e instalación de todas las conexiones: codos 90°/45°, tees, coples, bushing, tuercas unión. Unión con pegamento. Prueba desde cero a 60 PSI.2. Soportería desde cero: Suministro e instalación de soportería completa desde cero: riel galvanizado 1-5/8", abrazaderas tipo pera, varilla roscada 3/8", taquetes expansivos. Anclaje a muros y losas, nivelación con láser a cada 1.20 m. Ninguna soportería existente, todo nuevo.',

//                 'estado' => 'Completado',

//                 'anio' => '15 02 2015',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO INICIO DE OBRA 001.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO INICIO DE OBRA 002.webp',
//                     ],

//                     'proceso' => [

//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO PROCESO DE OBRA 001.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO PROCESO DE OBRA 002.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO PROCESO DE OBRA 003.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO PROCESO DE OBRA 004.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO PROCESO DE OBRA 005.webp',

//                     ],

//                     'final' => [
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 003.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 004.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 005.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 006.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 007.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 008.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 009.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 010.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 011.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 012.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 013.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 014.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 015.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 016.webp',
//                         'images\ROYALTON_RIVERA_MAYA_QUINTANA_ROO\18.-ROYALTON_RIVERA_MAYA_QUINTANA_ROO FINALIZACION DE OBRA 017.webp',

//                     ],

//                 ],

//             ],

//               19 => [

//                 'titulo' => 'Rosa Negra',

//                 'categoria' => 'Restaurante',

//                 'tipo' => ' Instalaciones Eléctricas, PVC y hidrosanitario.',

//                 'servicios' => [
//                     'instalación eléctrica',
//                     'instalación PVC',
//                     'instalación hidrosanitario'
//                 ],

//                 'ubicacion' => 'Cabo San Lucas, Baja California Sur.',

//                 'imagen' => 'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 010.webp',

//                 'descripcion' => 'Trazo de rutas eléctricas por losa, muros y plafón. Ranurado controlado. Suministro y tendido de tubería Conduit galvanizado pared delgada y PVC pesado desde cero. Cableado con cobre THW-LS 12, 10, 8 y 6 AWG desde cero. Instalación de tableros de distribución QO Square D, interruptores termomagnéticos, centros de carga, contactos y apagadores en áreas de comensales, barra y cocina. Instalación de alumbrado arquitectónico, spots, tiras LED y luminarias decorativas. Acometida principal y puesta a tierra con varilla copperweld y sistema de tierras.',

//                 'estado' => 'Completado',

//                 'anio' => 'Diciembre 2021',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL INICIO DE OBRA 001.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL INICIO DE OBRA 002.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL INICIO DE OBRA 003.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL INICIO DE OBRA 004.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL INICIO DE OBRA 005.webp',
//                     ],

//                     'proceso' => [
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 002.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 003.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 004.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 005.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 006.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 007.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 008.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 009.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 010.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 011.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 012.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 013.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 014.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 015.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 016.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 017.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 018.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 019.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 020.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 021.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 022.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 023.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 024.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 025.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 026.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 027.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL PROCESO DE OBRA 028.webp',

//                     ],

//                     'final' => [
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 003.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 004.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 005.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 006.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 007.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 008.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 009.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 010.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 011.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 012.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 013.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 014.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 015.webp',
//                         'images\ROSA NEGRA_CSL\19.-ROSA NEGRA_CSL FINALIZACION DE OBRA 016.webp',

//                     ],

//                 ],

//             ],

//                 20 => [

//                 'titulo' => 'Nave Industrial',

//                 'categoria' => 'Otros',

//                 'tipo' => ' Instalaciones eléctricas y hidrosanitario.',

//                 'servicios' => [
//                     'instalación eléctrica',
//                     'instalación hidrosanitario'
//                 ],

//                 'ubicacion' => 'San Luis Potosí.',

//                 'imagen' => 'images\San Luis\20.-San Luis FINALIZACION DE OBRA 002.webp',

//                 'descripcion' => 'Cableado desde cero con cobre THW-LS / XHHW Condumex cal. 12, 10, 8, 4, 2, 2/0, 4/0 AWG. Instalación de subestación tipo pedestal 225-500 KVA, transformador seco, tablero principal I-Line y tableros derivados QO. Instalación de alumbrado industrial LED High Bay 200W a 8 mts de altura con fotocelda y control. Instalación de contactos industriales, fuerza 440V/220V para maquinaria. Sistema de tierras con malla de tierras y varillas copperweld delta, y puntas pararrayos en cubierta. Pruebas de aislamiento con megger, balanceo de cargas y peinado de tableros.
// Materiales: Charola galvanizada, conduit, cable THW-LS/XHHW, tableros Square D I-Line y QO, High Bay LED 200W, varillas copperweld, puntas pararrayos.',

//                 'estado' => 'Completado',

//                 'anio' => 'Diciembre 2019',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\San Luis\20.-San Luis INICIO DE OBRA 001.webp',
//                         'images\San Luis\20.-San Luis INICIO DE OBRA 002.webp',
//                         'images\San Luis\20.-San Luis INICIO DE OBRA 003.webp',
//                     ],

//                     'proceso' => [
//                         'images\San Luis\20.-San Luis PROCESO DE OBRA 002.webp',
//                         'images\San Luis\20.-San Luis PROCESO DE OBRA 003.webp',
//                         'images\San Luis\20.-San Luis PROCESO DE OBRA 004.webp',
//                         'images\San Luis\20.-San Luis PROCESO DE OBRA 005.webp',
//                         'images\San Luis\20.-San Luis PROCESO DE OBRA 006.webp',

//                     ],

//                     'final' => [
//                         'images\San Luis\20.-San Luis FINALIZACION DE OBRA 001.webp',
//                         'images\San Luis\20.-San Luis FINALIZACION DE OBRA 002.webp',

//                     ],

//                 ],

//             ],

//              21 => [

//                 'titulo' => 'Taboo & Mamazzita',

//                 'categoria' => 'Restaurante',

//                 'tipo' => ' Instalaciones eléctricas y hidrosanitario.',

//                 'servicios' => [
//                     'instalación eléctrica',
//                     'instalación hidrosanitario'
//                 ],

//                 'ubicacion' => 'Cabo San Lucas, Baja California Sur.',

//                 'imagen' => 'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 004.webp',

//                 'descripcion' => 'Ejecución desde cero de red hidráulica en PPR termofusionable 1", 3/4", 1/2" para agua fría y caliente con aislamiento armaflex. Red sanitaria en PVC sanitario 2", 4", 6" desde cero con pendiente 2% con nivel láser, desde muebles de baños y tarjas de cocina/bar hasta colector. Suministro e instalación de trampas de grasa de acero inoxidable de 60 GPM en cada cocina (Taboo y Mamacita), registros sanitarios, coladeras con trampa. Conexionado a cisterna y equipo hidroneumático y boiler. Prueba hidrostática 100 PSI / 24 hrs y prueba sanitaria con agua.',

//                 'estado' => 'Completado',

//                 'anio' => '20 Diciembre 2020',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO INICIO DE OBRA 001.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO INICIO DE OBRA 002.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO INICIO DE OBRA 003.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO INICIO DE OBRA 004.webp',
//                     ],

//                     'proceso' => [
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO PROCESO DE OBRA 002.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO PROCESO DE OBRA 003.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO PROCESO DE OBRA 004.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO PROCESO DE OBRA 005.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO PROCESO DE OBRA 006.webp',

//                     ],

//                     'final' => [
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 003.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 004.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 005.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 006.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 007.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 008.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 009.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 010.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 011.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 012.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 013.webp',
//                         'images\TABOO, MAMACITA_ MEDANO\21.-TABOO, MAMACITA_ MEDANO FINALIZACION DE OBRA 014.webp',

//                     ],

//                 ],

//             ],

//              22 => [

//                 'titulo' => 'Chavira',

//                 'categoria' => 'Residencial',

//                 'tipo' => ' Instalaciones eléctricas, hidrosanitario y pluvial.',

//                 'servicios' => [
//                     'instalación eléctrica',
//                     'instalación hidrosanitario',
//                     'Instalaciones pluvial'
//                 ],

//                 'ubicacion' => 'Cabo San Lucas, Baja California Sur.',

//                 'imagen' => 'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-018.webp',

//                 'descripcion' => 'Se instalaron chalupas, cajas de registro, luminarias, apagadores y contactos polarizados y aterrizados. Se ejecutó sistema de tierra física con varilla copperweld y peinado de tableros. Se balancearon cargas por fase.',

//                 'estado' => 'Completado',

//                 'anio' => 'Septiembre 2022',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\departamento_chavira\dpto-chavira-condiciones-iniciales-obra-001.webp',

//                     ],

//                     'proceso' => [
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-001.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-002.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-003.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-004.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-005.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-006.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-007.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-008.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-009.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-010.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-011.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-012.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-013.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-014.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-015.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-016.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-017.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-018.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-019.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-020.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-021.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-022.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-023.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-024.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-025.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-026.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-027.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-028.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-029.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-030.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-031.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-032.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-033.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-034.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-035.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-036.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-037.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-038.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-039.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-040.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-041.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-042.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-043.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-044.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-045.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-046.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-047.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-048.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-049.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-050.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-051.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-052.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-053.webp',
//                         'images\departamento_chavira\dpto-chavira-avance-instalaciones-obra-054.webp',
//                         'images\departamento_chavira\detalle-tuberias-armado-losa.webp',
//                         'images\departamento_chavira\instalaciones-armado-losa.webp',
//                         'images\departamento_chavira\instalaciones-empotradas-muro-01.webp',
//                         'images\departamento_chavira\instalaciones-empotradas-muro-02.webp',
//                         'images\departamento_chavira\instalacion-tablero-electrico-muro.webp',
//                         'images\departamento_chavira\montaje-tuberias-losa-01.webp',
//                         'images\departamento_chavira\montaje-tuberias-losa-02.webp',
//                         'images\departamento_chavira\preparacion-cimbra-armado.webp',
//                         'images\departamento_chavira\preparacion-instalaciones-muro-01.webp',
//                         'images\departamento_chavira\preparacion-instalaciones-muro-02.webp',
//                         'images\departamento_chavira\trabajos-armado-losa-01.webp',
//                         'images\departamento_chavira\trabajos-armado-losa-02.webp',
//                         'images\departamento_chavira\trabajos-instalaciones-empotradas.webp',
//                         'images\departamento_chavira\trabajos-instalaciones-muro.webp',
//                         'images\departamento_chavira\trabajos-losa-aligerada.webp',

//                     ],

//                     'final' => [
//                         'images\departamento_chavira\acceso-departamento-terminado.webp',
//                         'images\departamento_chavira\fachada-departamento-terminada-01.webp',
//                         'images\departamento_chavira\fachada-departamento-terminada-02.webp',
//                         'images\departamento_chavira\fachada-departamento-terminada-03.webp',


//                     ]

//                 ],

//             ],

//              23 => [

//                 'titulo' => 'Torre Santa Fe',

//                 'categoria' => 'Otros',

//                 'tipo' => ' Instalaciones hidráulica, sanitario y pluvial.',

//                 'servicios' => [
//                     'instalación sanitario',
//                     'instalación hidrosanitario',
//                     'Instalaciones pluvial'
//                 ],

//                 'ubicacion' => 'Ciudad de México.',

//                 'imagen' => 'images\torre_stf\torre-stf-detalle-instalaciones-obra-002.webp',

//                 'descripcion' => 'Se instalaron registros, coladeras con trampa, ventilación de 2" hasta azotea y preparación para W.C. suspendido y de piso. Pruebas de estanqueidad por nivel. Material: PVC , abrazaderas tipo pera y unicanal galvanizado.',

//                 'estado' => 'Completado',

//                 'anio' => 'Septiembre 2022',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\torre_stf\torre-stf-condiciones-iniciales-obra-001.webp',
//                         'images\torre_stf\torre-stf-condiciones-iniciales-obra-002.webp',
//                         'images\torre_stf\torre-stf-condiciones-iniciales-obra-003.webp',
//                         'images\torre_stf\torre-stf-condiciones-iniciales-obra-004.webp',
//                         'images\torre_stf\torre-stf-condiciones-iniciales-obra-005.webp',
//                         'images\torre_stf\torre-stf-condiciones-iniciales-obra-006.webp',
//                     ],

//                     'proceso' => [
//                         'images\torre_stf\torre-stf-avance-instalaciones-obra-001.webp',
//                         'images\torre_stf\torre-stf-avance-instalaciones-obra-002.webp',
//                         'images\torre_stf\torre-stf-avance-instalaciones-obra-003.webp',
//                         'images\torre_stf\torre-stf-avance-instalaciones-obra-004.webp',
//                         'images\torre_stf\torre-stf-avance-instalaciones-obra-005.webp',
//                         'images\torre_stf\torre-stf-avance-instalaciones-obra-006.webp',
//                         'images\torre_stf\torre-stf-avance-instalaciones-obra-007.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-001.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-002.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-003.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-004.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-005.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-006.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-007.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-008.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-009.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-010.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-011.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-012.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-013.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-014.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-015.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-016.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-017.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-018.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-019.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-020.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-021.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-022.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-023.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-024.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-025.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-026.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-027.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-028.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-029.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-030.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-031.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-032.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-033.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-034.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-035.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-036.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-037.webp',
//                         'images\torre_stf\torre-stf-detalle-instalaciones-obra-038.webp',



//                     ],

//                     'final' => [
//                         'images\torre_stf\torre-stf-obra-finalizada-001.webp',
//                         'images\torre_stf\torre-stf-obra-finalizada-002.webp',
//                         'images\torre_stf\torre-stf-obra-finalizada-003.webp',
//                         'images\torre_stf\torre-stf-obra-finalizada-004.webp',
//                         'images\torre_stf\torre-stf-obra-finalizada-005.webp',
//                         'images\torre_stf\torre-stf-obra-finalizada-006.webp',

//                     ],

//                 ],

//             ],

//              24 => [

//                 'titulo' => 'Lote 21 Costa Palma',

//                 'categoria' => 'Residencial',

//                 'tipo' => ' Instalaciones hidrosanitarias, pluvial y instalacion de equipos',

//                 'servicios' => [
//                     'instalación hidrosanitarias',
//                     'instalación de equipos',
//                     'Instalaciones pluvial'
//                 ],

//                 'ubicacion' => 'La ribera, baja california sur.',

//                 'imagen' => 'images\lote_21\ovv21-avance-instalaciones-obra-002.webp',

//                 'descripcion' => 'Instalaciones hidrosanitarias, pluviales, cuarto de sistema de filtrado con suministro e instalación de equipos, bombas y calentadores. ',

//                 'estado' => 'Completado',

//                 'anio' => 'Septiembre 2024',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\lote_21\ovv21-condiciones-iniciales-obra-001.webp',
//                         'images\lote_21\ovv21-condiciones-iniciales-obra-002.webp',
//                     ],

//                     'proceso' => [
//                         'images\lote_21\ovv21-avance-instalaciones-obra-001.webp',
//                         'images\lote_21\ovv21-avance-instalaciones-obra-002.webp',
//                         'images\lote_21\ovv21-avance-instalaciones-obra-003.webp',
//                         'images\lote_21\ovv21-avance-instalaciones-obra-004.webp',
//                         'images\lote_21\ovv21-avance-instalaciones-obra-005.webp',
//                         'images\lote_21\ovv21-avance-instalaciones-obra-006.webp',
//                         'images\lote_21\ovv21-avance-instalaciones-obra-007.webp',
//                         'images\lote_21\ovv21-avance-instalaciones-obra-008.webp',
//                         'images\lote_21\ovv21-avance-instalaciones-obra-009.webp',
//                     ],

//                     'final' => [
//                         'images\lote_21\ovv21-obra-finalizada-001.webp',
//                         'images\lote_21\ovv21-obra-finalizada-002.webp',
//                         'images\lote_21\ovv21-obra-finalizada-003.webp',

//                     ],

//                 ],

//             ],

//              25 => [

//                 'titulo' => 'Lote 27 Costa Palma',

//                 'categoria' => 'Residencial',

//                 'tipo' => ' Instalaciones hidrosanitarias, pluviales y suministros e instalaciones de equipos',

//                 'servicios' => [
//                     'instalación hidrosanitarias',
//                     'instalación de equipos',
//                     'Instalaciones pluvial'
//                 ],

//                 'ubicacion' => 'La ribera, baja california sur.',

//                 'imagen' => 'images\lote_27\ovv27-avance-instalaciones-obra-002.webp',

//                 'descripcion' => 'Se realizó puesta en marcha integral de todo el sistema: cebado de bombas, arranque de filtros, prueba de calentadores, verificación de flujo, temperatura y filtrado. ',

//                 'estado' => 'Completado',

//                 'anio' => 'Septiembre 2024',

//                 'galeria' => [

//                     'inicio' => [

//                         'images\lote_27\ovv27-condiciones-iniciales-obra-001.webp',
//                         'images\lote_27\ovv27-condiciones-iniciales-obra-002.webp',
//                     ],

//                     'proceso' => [
//                         'images\lote_27\ovv27-avance-instalaciones-obra-001.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-002.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-003.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-004.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-005.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-006.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-007.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-008.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-009.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-010.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-011.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-012.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-013.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-014.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-015.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-016.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-017.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-018.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-019.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-020.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-021.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-022.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-023.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-024.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-025.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-026.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-027.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-028.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-029.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-030.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-031.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-032.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-033.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-034.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-035.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-036.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-037.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-038.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-039.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-040.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-041.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-042.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-043.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-044.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-045.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-046.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-047.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-048.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-049.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-050.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-051.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-052.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-053.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-055.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-056.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-057.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-058.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-059.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-060.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-061.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-062.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-063.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-064.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-065.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-066.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-067.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-068.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-072.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-073.webp',
//                         'images\lote_27\ovv27-avance-instalaciones-obra-074.webp',
//                         'images\lote_27\conexion-tablero-electrico.webp',
//                         'images\lote_27\descarga-tanque-camion.webp',
//                         'images\lote_27\distribucion-tuberias-gas.webp',
//                         'images\lote_27\ensamble-conexiones-tuberias.webp',
//                         'images\lote_27\instalacion-tuberias-gas-muro.webp',
//                         'images\lote_27\izaje-tanque-grua.webp',
//                         'images\lote_27\montaje-bombas-cuarto-maquinas.webp',
//                         'images\lote_27\mueble-lavabo-griferia.webp',
//                         'images\lote_27\regulador-cilindro-gas.webp',
//                         'images\lote_27\tablero-distribucion-electrica.webp',
//                         'images\lote_27\trabajos-tableros-cuarto-maquinas.webp',
//                         'images\lote_27\valvula-empotrada-nicho.webp',
//                         'images\lote_27\alberca-escalones-01.webp',
//                         'images\lote_27\alberca-escalones-02.webp',
//                         'images\lote_27\bomba-circulacion-red-tuberias.webp',
//                         'images\lote_27\bomba-hidraulica-preparacion.webp',
//                     ],

//                     'final' => [
//                         'images\lote_27\ovv27-obra-finalizada-001.webp',
//                         'images\lote_27\ovv27-obra-finalizada-002.webp',
//                         'images\lote_27\ovv27-obra-finalizada-003.webp',
//                         'images\lote_27\ovv27-obra-finalizada-004.webp',
//                         'images\lote_27\ovv27-obra-finalizada-005.webp',
//                         'images\lote_27\ovv27-obra-finalizada-006.webp',
//                         'images\lote_27\ovv27-obra-finalizada-007.webp',
//                         'images\lote_27\ovv27-obra-finalizada-008.webp',
//                         'images\lote_27\ovv27-obra-finalizada-009.webp',
//                         'images\lote_27\ovv27-obra-finalizada-010.webp',
//                         'images\lote_27\ovv27-obra-finalizada-011.webp',
//                         'images\lote_27\ovv27-obra-finalizada-012.webp',
//                         'images\lote_27\ovv27-obra-finalizada-013.webp',
//                         'images\lote_27\ovv27-obra-finalizada-014.webp',
//                         'images\lote_27\ovv27-obra-finalizada-015.webp',
//                         'images\lote_27\ovv27-obra-finalizada-016.webp',
//                         'images\lote_27\ovv27-obra-finalizada-017.webp',
//                         'images\lote_27\ovv27-obra-finalizada-018.webp',
//                         'images\lote_27\ovv27-obra-finalizada-019.webp',
//                         'images\lote_27\ovv27-obra-finalizada-020.webp',
//                         'images\lote_27\ovv27-obra-finalizada-021.webp',

//                     ],

//                 ],

//             ],


        ];

    }
}
