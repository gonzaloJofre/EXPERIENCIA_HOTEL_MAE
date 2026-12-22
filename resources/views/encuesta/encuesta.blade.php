@extends('base.base')

@section('titulo', $titulo = 'Encuesta')

@section('link')
    <link rel="stylesheet" href="{{ asset('assets/css/encuesta.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/nps.css') }}">
@endsection

@section('contenido')

<div class="main-panel w-100">
    <div class="d-flex justify-content-center w-100 bg-light">
        <div class="card card-rounded bg-white encuesta-container">
            <div class="container px-0">
                {{-- Header logo Hotel MAE
                <div class="encuesta-header-logo">
                    <div class="encuesta-header-linea"></div>
                    <img src="{{ asset('assets/images/mae/logo_mae_azul.png') }}" alt="Hotel MAE" class="encuesta-logo">
                    <div class="encuesta-header-linea"></div>
                </div> --}}

                {{-- Encabezado Hotel MAE --}}
                    <div class="encuesta-identidad">
                        <div class="encuesta-header-logo">
                            <img src="{{ asset('assets/images/mae/logo_mae_azul.png') }}" alt="Hotel MAE" class="encuesta-logo">
                        </div>
                        <h2 class="encuesta-titulo-principal"> Encuesta de satisfacción</h2>
                        <p class="encuesta-descripcion-principal">
                            Queremos conocer cómo fue tu experiencia para seguir ofreciendo
                            un servicio de excelencia.
                        </p>
                    </div>
           

                {{-- Banner institucional --}}

                    <div class="encuesta-banner-mae">
                        <span class="banner-etiqueta">
                            HOTEL MAE · EXPERIENCIA DEL HUÉSPED
                        </span>
                        <h2>Tu experiencia nos importa</h2>
                        <p>Gracias por compartir tu opinión con nosotros.</p>
                    </div>

                {{-- Cierre bloque escondido --}}

                <form id="form-encuesta" method="POST">
                    @csrf
                    <div class="card-body encuesta-body">
                        {{-- Bienvenida y elección de secciones --}}
                        @php
                            $descripcionesCategorias = [
                                'Reserva y llegada'          => 'Esta sección evalúa la facilidad para gestionar su hospedaje y las primeras impresiones al llegar.',
                                'Habitación'                 => 'Esta sección evalúa la comodidad, limpieza y calidad de su habitación durante su estadía.',  
                                'Instalaciones'              => 'Esta sección evalúa la calidad de las instalaciones de Hotel MAE.',
                                'Restaurante, Bar & Quincho' => 'Esta sección evalúa la calidad de la atención, el servicio y su experiencia en nuestros espacios gastronómicos.',
                                'Atención del equipo'        => 'Evalúe la amabilidad, disposición y calidad de la atención de nuestro equipo.',
                                'Spa / Masajes'              => 'Esta sección evalúa la calidad del servicio, atención y experiencia en Spa y Masajes.',
                                'Eventos'                    => 'Evalúe la atención, organización y experiencia durante eventos realizados en Hotel MAE.',
                                'Recomendación NPS'          => 'Cuéntenos qué tan probable es que recomiende Hotel MAE a familiares, amigos o conocidos.',
                                'Oportunidades de mejora'    => 'Cuéntenos qué podríamos mejorar para ofrecerle una mejor experiencia.',
                                'Comentarios'                => 'Comparta cualquier comentario o sugerencia que quiera dejarnos sobre su estadía.',
                                'Información general'        => 'Ayúdenos a conocer algunos detalles sobre su estadía y visita a Hotel MAE.',
                                'Evaluación general'         => 'Evalúe de manera general el servicio en su estadía en el Hotel',
                                'Fidelización'               => 'Cuéntenos si volvería a elegir Hotel MAE en una próxima estadía.',
                                'Lo que más disfrutaste'     => 'Cuéntenos qué fue lo que más disfrutó de su experiencia en Hotel MAE.',
                            ];
                        @endphp
                        @if(false)
                            <div id="pantalla-seleccion">
                                <div class="seleccion-secciones">
                                    <h4 class="seleccion-titulo">
                                        ¿Qué deseas responder?
                                    </h4>
                                    <p class="seleccion-descripcion">
                                        Puedes responder toda la encuesta o únicamente las áreas que utilizaste durante tu estadía.
                                    </p>

                                    {{-- Encuesta completa --}}
                                    <div class="seleccion-opciones">
                                        @php
                                            $seccionesDisponibles = [
                                                'Experiencia' => [
                                                    'descripcion' => 'Evalúa la atención y los distintos momentos de tu experiencia en Hotel MAE.',
                                                    'icono' => 'mdi-star-outline'
                                                ],
                                                'Hotel' => [
                                                    'descripcion' => 'Evalúa tu habitación, instalaciones y satisfacción general durante tu estadía.',
                                                    'icono' => 'mdi-bed-outline'
                                                ],
                                                'Restaurante' => [
                                                    'descripcion' => 'Cuéntanos cómo fue tu experiencia con el desayuno durante tu estadía.',
                                                    'icono' => 'mdi-silverware-fork-knife'
                                                ],
                                            ];
                                        @endphp
                                        @foreach($seccionesDisponibles as $nombre => $datos)

                                            <label class="opcion-seccion">
                                                <input type="checkbox" class="categoria-check" value="{{ $nombre }}">
                                                <span class="opcion-contenido">
                                                    <span class="opcion-icono">
                                                        <i class="mdi {{ $datos['icono'] }}"></i>
                                                    </span>
                                                    <span class="opcion-texto">
                                                        {{-- <strong>{{ strtoupper($nombre) }}</strong> --}}
                                                        <strong>
                                                            {{ strtoupper($nombre) }}
                                                            @if($nombre === 'Restaurante')
                                                                (Revisar Pregunta)
                                                            @endif
                                                        </strong>
                                                        <small>{{ $datos['descripcion'] }}</small>
                                                    </span>
                                                </span>
                                            </label>

                                        @endforeach
                                    </div>

                                    <div class="text-center mt-4">
                                        <button type="button" id="btn-comenzar" class="btn btn-primary px-5 py-2">
                                            Comenzar encuesta
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                        {{-- Encuesta --}}
                        <div id="contenedor-encuesta">
                            {{-- Barra de progreso --}}
                            <div class="encuesta-progreso">
                                <div class="encuesta-progreso-fondo">
                                    <div id="progreso-barra" class="encuesta-progreso-barra" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Secciones --}}
                            @php
                                $categoriaActual = null;
                                $numeroPregunta = 0;

                                // Relación entre las evaluaciones y sus comentarios opcionales.
                                $comentariosRelacionados = [
                                     '¿Qué tan probable es que recomiendes Hotel MAE a un familiar o amigo?'
                                        => 'Comentario opcional: recomendación de Hotel MAE',

                                    '¿Cómo evaluarías tu experiencia durante el check-in?'
                                        => 'Comentario opcional: experiencia durante el check-in',

                                    '¿Cómo evaluarías la atención, amabilidad y el servicio recibido?'
                                        => 'Comentario opcional: atención, amabilidad y servicio recibido',

                                    '¿Cómo evaluarías la limpieza?'
                                        => 'Comentario opcional: limpieza',

                                    '¿Cómo evaluarías el Restaurante, Bar & Quincho?'
                                        => 'Comentario opcional: Restaurante, Bar & Quincho',

                                    '¿Cómo evaluarías el confort de tu habitación?'
                                        => 'Comentario opcional: confort de la habitación',

                                    '¿Cómo evaluarías el desayuno?'
                                        => 'Comentario opcional: desayuno',

                                    '¿Cómo evaluarías la relación calidad-precio?'
                                        => 'Comentario opcional: relación calidad-precio',

                                    '¿Cómo evaluarías las instalaciones y áreas comunes?'
                                        => 'Comentario opcional: instalaciones y áreas comunes',

                                    // '¿Qué tan satisfecho(a) quedaste con tu experiencia en Hotel MAE?'
                                    //     => 'Comentario opcional: satisfacción general de Hotel MAE',

                                    '¿Quieres recibir ofertas y promociones de Hotel MAE?'
                                        => 'Comentario opcional: ofertas y promociones de Hotel MAE',
                                ];

                                $descripcionesPreguntas = [
                                    '¿Qué tan probable es que recomiendes Hotel MAE a un familiar o amigo?'
                                        => 'Tu disposición a recomendar Hotel MAE.',

                                    '¿Cómo evaluarías tu experiencia durante el check-in?'
                                        => 'Tu llegada y proceso de check-in.',

                                    '¿Cómo evaluarías la atención, amabilidad y el servicio recibido?'
                                        => 'El trato del personal durante tu estadía.',

                                    '¿Cómo evaluarías la limpieza?'
                                        => 'La limpieza, comodidad y condiciones de tu habitación.',

                                    '¿Cómo evaluarías el Restaurante, Bar & Quincho?'
                                        => 'Tu experiencia en el restaurante, bar y quincho de Hotel MAE.',

                                    '¿Cómo evaluarías el confort de tu habitación?'
                                        => 'Tu habitación y sus comodidades.',

                                    '¿Cómo evaluarías el desayuno?'
                                        => 'La variedad y calidad del desayuno.',

                                    '¿Cómo evaluarías la relación calidad-precio?'
                                        => 'La relación entre el servicio recibido y el precio pagado.',

                                    '¿Cómo evaluarías las instalaciones y áreas comunes?'
                                        => 'Los espacios y servicios comunes del hotel.',

                                    '¿Qué tan satisfecho(a) quedaste con tu experiencia en Hotel MAE?'
                                        => 'Tu opinión general sobre tu estadía en Hotel MAE.',

                                    '¿Quieres recibir ofertas y promociones de Hotel MAE?'
                                        => 'Tu interés en recibir novedades y promociones.',
                                ];

                            @endphp

                            {{-- @foreach($preguntas as $pregunta) --}}
                            @php
                                $preguntasOrdenadas = $preguntas->reject(function ($pregunta){
                                        return in_array($pregunta->pregunta, [
                                            '¿Cómo evaluarías las instalaciones y áreas comunes?',
                                            '¿Cómo evaluarías el Restaurante, Bar & Quincho?',
                                            '¿Quieres recibir ofertas y promociones de Hotel MAE?'
                                        ]);
                                    });

                                // Buscar la pregunta de limpieza y confort
                                $indiceLimpieza = $preguntasOrdenadas->search(function ($pregunta){
                                    return $pregunta->pregunta === '¿Cómo evaluarías la limpieza?';
                                });

                                // Buscar la pregunta de instalaciones
                                $preguntaInstalaciones = $preguntas->firstWhere(
                                    'pregunta',
                                    '¿Cómo evaluarías las instalaciones y áreas comunes?'
                                );

                                // Insertar instalaciones inmediatamente después de limpieza
                                if ($indiceLimpieza !== false && $preguntaInstalaciones){
                                    $preguntasOrdenadas->splice($indiceLimpieza + 1, 0, [$preguntaInstalaciones]);
                                }

                                // Buscar desayuno.
                                $indiceDesayuno = $preguntasOrdenadas->search(function ($pregunta){
                                    return $pregunta->pregunta === '¿Cómo evaluarías el desayuno?';
                                });

                                // Insertar Restaurante después de desayuno
                                $preguntaRestaurante = $preguntas->firstWhere(
                                    'pregunta',
                                    '¿Cómo evaluarías el Restaurante, Bar & Quincho?'
                                );

                                if ($indiceDesayuno !== false && $preguntaRestaurante){
                                    $preguntasOrdenadas->splice($indiceDesayuno + 1, 0, [$preguntaRestaurante]);
                                }

                                // Agregar ofertas y promociones al final
                                $preguntaOfertas = $preguntas->firstWhere(
                                    'pregunta',
                                    '¿Quieres recibir ofertas y promociones de Hotel MAE?'
                                );

                                if ($preguntaOfertas){
                                    $preguntasOrdenadas->push($preguntaOfertas);
                                }
                            @endphp
                            @php
                                $encabezadoExperienciaMostrado = false;
                            @endphp
                            @foreach($preguntasOrdenadas as $pregunta)

                                @php
                                    $nombreCategoria = $pregunta->nombre_categoria;

                                    // Ocultar pregunta de satisfacción general.
                                    if ($pregunta->pregunta === '¿Qué tan satisfecho(a) quedaste con tu experiencia en Hotel MAE?'){
                                        continue;
                                    }

                                    // Ocultar pregunta de confort: se integrará con limpieza.
                                    if ($pregunta->pregunta === '¿Cómo evaluarías el confort de tu habitación?'){
                                        continue;
                                    }

                                    // Ocultar las demás preguntas de Restaurante,
                                    // pero permitir Restaurante, Bar & Quincho.
                                    if ($nombreCategoria === 'Restaurante' && $pregunta->pregunta !== '¿Cómo evaluarías el Restaurante, Bar & Quincho?'){
                                        continue;
                                    }

                                    // Los comentarios se muestran dentro de cada bloque de pregunta
                                    if (str_starts_with($pregunta->pregunta, 'Comentario opcional:')){
                                        continue;
                                    }

                                    $grupoEncuesta = match ($nombreCategoria){
                                        'Experiencia' => 'Experiencia',
                                        'Hotel' => 'Hotel',
                                        default => 'Experiencia',
                                    };
                                @endphp


                                @if($nombreCategoria !== $categoriaActual)

                                    @if($categoriaActual !== null)
                                        </div>
                                        </div>
                                    @endif

                                    @php
                                        $categoriaActual = $nombreCategoria;
                                        $descripcionCategoria = $descripcionesCategorias[$nombreCategoria] ?? 'Cuéntenos sobre su experiencia en Hotel MAE.';
                                    @endphp

                                    <div class="seccion-encuesta" data-categoria="{{ $nombreCategoria }}" data-grupo="{{ $grupoEncuesta }}">
                                        @if($nombreCategoria === 'Experiencia' && !$encabezadoExperienciaMostrado)
                                            <div class="seccion-header">
                                                <h3 class="seccion-titulo">Experiencia - Hotel</h3>
                                            </div>

                                            @php
                                                $encabezadoExperienciaMostrado = true;
                                            @endphp
                                        @endif

                                        <div class="seccion-contenido">

                                @endif

                                @php
                                    $numeroPregunta++;

                                    $htmlTipoPregunta = str_replace(
                                        ['__INDEX__', '__ID__'],
                                        [$numeroPregunta, $pregunta->id_pregunta],
                                        $pregunta->tipo_pregunta->etiqueta
                                    );

                                    // Preselección NPS desde el correo.
                                    if ((int) $pregunta->id_tipo_pregunta === 1 && $nps_preseleccionado !== null) {

                                        $valorNps = preg_quote((string) $nps_preseleccionado, '/');

                                        $htmlTipoPregunta = preg_replace(
                                            '/(<input\b[^>]*\bvalue=["\']' . $valorNps . '["\'][^>]*)(>)/i',
                                            '$1 checked$2',
                                            $htmlTipoPregunta,
                                            1
                                        );
                                    }

                                    // Buscar el comentario relacionado con esta evaluación.
                                    $textoComentario = $comentariosRelacionados[$pregunta->pregunta] ?? null;
                                    $preguntaComentario = $textoComentario ? $preguntas->firstWhere('pregunta', $textoComentario) : null;
                                @endphp
                                <!-- '¿Cómo evaluarías las instalaciones y áreas comunes?', -->
                                {{-- <div class="nps-form pregunta-encuesta {{ (int) $pregunta->id_tipo_pregunta === 4 ? 'pregunta-si-no' : '' }}" style="text-align: justify;"> --}}
                                    @php
                                        $preguntasSinCaritas = [
                                            
                                            '¿Qué tan satisfecho(a) quedaste con tu experiencia en Hotel MAE?'
                                        ];

                                        $ocultarCaritas = in_array($pregunta->pregunta, $preguntasSinCaritas);
                                    @endphp

                                    <div class="nps-form pregunta-encuesta {{ (int) $pregunta->id_tipo_pregunta === 4 ? 'pregunta-si-no' : '' }}
                                        {{ $ocultarCaritas ? 'pregunta-sin-caritas' : '' }}" style="text-align: justify;">
                                        {{-- @if(!in_array($pregunta->pregunta, [
                                            '¿Cómo evaluarías las instalaciones y áreas comunes?',
                                            '¿Qué tan satisfecho(a) quedaste con tu experiencia en Hotel MAE?'
                                        ])) --}}
                                        <div class="pregunta-titulo">
                                            {{ $numeroPregunta }}. -

                                            @if($pregunta->pregunta === '¿Cómo evaluarías la limpieza?')
                                                ¿Cómo evaluarías la limpieza y el confort de tu habitación?
                                            @else
                                                {{ $pregunta->pregunta }}
                                            @endif
                                        </div>

                                        @if(isset($descripcionesPreguntas[$pregunta->pregunta]))
                                            <p class="pregunta-descripcion">
                                                {{ $descripcionesPreguntas[$pregunta->pregunta] }}
                                            </p>
                                        @endif

                                        <div class="pregunta-respuesta">
                                            {!! $htmlTipoPregunta !!}
                                        </div>
                                    {{--@endif--}}

                                    {{-- Comentario opcional asociado a la evaluación --}}
                                    @if($preguntaComentario)

                                        <div class="comentario-opcional mt-3">
                                            <label for="comentario-{{ $preguntaComentario->id_pregunta }}">
                                                Comentario (opcional)
                                            </label>

                                            @php
                                                $htmlComentario = str_replace(
                                                    ['__INDEX__', '__ID__'],
                                                    [$numeroPregunta, $preguntaComentario->id_pregunta],
                                                    $preguntaComentario->tipo_pregunta->etiqueta
                                                );

                                                // Asegurar que el campo no sea obligatorio.
                                                $htmlComentario = preg_replace(
                                                    '/\srequired(\s|=|>)/i',
                                                    '$1',
                                                    $htmlComentario
                                                );
                                            @endphp

                                            <div data-comentario-opcional="true">
                                                {!! $htmlComentario !!}
                                            </div>
                                        </div>
                                    @endif
                                </div>

                            @endforeach

                            {{-- Cerrar la última sección --}}
                            @if($categoriaActual !== null)
                                </div>
                                </div>
                            @endif

                            {{-- navegación --}}
                            <div class="encuesta-navegacion text-center ">
                                <button id="btn-enviar" type="submit" class="disabled btn btn-mae-enviar">
                                    <i class="mdi mdi-creation ms-1"></i>&nbsp;&nbsp;
                                    <span class="spinner-border spinner-border-sm me-2 d-none" id="spinner"></span>
                                    Enviar Encuesta
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Footr --}}
<footer class="encuesta-footer">
    <div class="encuesta-footer-linea"></div>
    <div class="encuesta-footer-contenido">
        <img src="{{ asset('assets/images/mae/logo_mae_azul.png') }}" alt="Hotel MAE" class="encuesta-footer-logo">
        <div class="encuesta-footer-texto">
            Copyright © 2026 Hotel MAE
        </div>
    </div>
</footer>

@endsection

@section('script')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.23.0/dist/sweetalert2.all.min.js"></script>
<script src="{{ asset('assets/js/validador.js') }}"></script>

<script>

// document.addEventListener('DOMContentLoaded', function(){

//     const pantallaSeleccion = document.getElementById('pantalla-seleccion');
//     const btnComenzar = document.getElementById('btn-comenzar');
//     const contenedorEncuesta =  document.getElementById('contenedor-encuesta');
//     const seccionesEncuesta = document.querySelectorAll('.seccion-encuesta');
//     const btnAnterior = document.getElementById('btn-anterior');
//     const btnContinuar = document.getElementById('btn-continuar');
//     const btnEnviar = document.getElementById('btn-enviar');
//     const progresoBarra = document.getElementById('progreso-barra');

//     // Selección de áreas
//     // const opcionesSeccion = document.querySelectorAll('.opcion-seccion');
//     // const opcionTodas = document.querySelector('.opcion-principal');
//     // const inputTodas = opcionTodas.querySelector('input');
//     // const opcionesCategorias = document.querySelectorAll('.categoria-check');

//     const opcionesCategorias = document.querySelectorAll('.categoria-check');

//     // Permitir seleccionar Sí/No haciendo clic en cualquier parte de la tarjeta.
//     $(document).on('click', '.pregunta-si-no .form-check', function (event) {

//         if ($(event.target).is('input')) {
//             return;
//         }

//         let radio = $(this).find('input[type="radio"]').first();

//         if (radio.length && !radio.prop('checked')) {
//             radio.prop('checked', true);
//             radio.trigger('change');
//         }
//     });

//     // Seleccionar la alternativa al hacer clic en cualquier parte
//     // de la tarjeta de una carita.
//     document.querySelectorAll('.caras > div').forEach(function(card) {

//         card.addEventListener('click', function(event) {

//             // Los clics sobre el radio o su label mantienen
//             // el comportamiento nativo del navegador.
//             if (
//                 event.target.closest('input') ||
//                 event.target.closest('label')
//             ) {
//                 return;
//             }

//             const radio = card.querySelector('input[type="radio"]');

//             if (radio && !radio.checked) {
//                 radio.checked = true;
//                 radio.dispatchEvent(new Event('change', {
//                     bubbles: true
//                 }));
//             }
//         });

//     });

//     // Actualizar apariencia de las cajas seleccionadas
//     opcionesCategorias.forEach(function(checkbox) {

//         checkbox.addEventListener('change', function() {
//             const tarjeta = checkbox.closest('.opcion-seccion');
//             tarjeta.classList.toggle('seleccionada', checkbox.checked);
//         });
//     });

//     //Variables para la navegación 
//     let seccionesSeleccionadas = [];
//     let seccionActual = 0;

//     // Comenzar encuesta
//     // btnComenzar.addEventListener('click', function(){

//     //     seccionesSeleccionadas = [];

//     //     if(inputTodas.checked){
//     //         seccionesEncuesta.forEach(function(seccion){
//     //             seccionesSeleccionadas.push(seccion);
//     //         });
//     //     }
//     //     else{
//     //         seccionesEncuesta.forEach(function(seccion){
//     //             const categoria = seccion.dataset.categoria;
//     //             const checkbox = document.querySelector('.categoria-check[value="' + CSS.escape(categoria) + '"]');

//     //             if(checkbox && checkbox.checked){
//     //                 seccionesSeleccionadas.push(seccion);
//     //             }
//     //         });
//     //     }

//     //     // validación 
//     //     if(seccionesSeleccionadas.length === 0){

//     //         Swal.fire({
//     //             icon:'warning',
//     //             title:'Selecciona una sección',
//     //             text:'Debes seleccionar al menos un área para comenzar.'
//     //         });
//     //         return;
//     //     }

//     //     // Ocultar selección
//     //     pantallaSeleccion.style.display = 'none';

//     //     //Mostrar encuesta
//     //     contenedorEncuesta.style.display = 'block';

//     //     seccionActual = 0;
//     //     mostrarSeccion();

//     // });

//     btnComenzar.addEventListener('click', function() {

//         seccionesSeleccionadas = [];

//         // Obtener las cajas seleccionadas
//         const categoriasElegidas = Array.from(opcionesCategorias).filter(checkbox => checkbox.checked).map(checkbox => checkbox.value);

//         // Validar la selección
//         if(categoriasElegidas.length === 0) {

//             Swal.fire({
//                 icon: 'warning',
//                 title: 'Selecciona una sección',
//                 text: 'Debes seleccionar al menos un área para comenzar.'
//             });

//             return;
//         }

//         // Construir las secciones en orden
//         seccionesEncuesta.forEach(function(seccion) {

//             if(categoriasElegidas.includes(seccion.dataset.grupo)) {
//                 seccionesSeleccionadas.push(seccion);
//             }

//         });

//         if(seccionesSeleccionadas.length === 0) {
//             Swal.fire({
//                 icon: 'error',
//                 title: 'No hay preguntas disponibles',
//                 text: 'No encontramos preguntas para las secciones seleccionadas.'
//             });
//             return;
//         }

//         // Deshabilitar preguntas de grupos que no fueron seleccionados
//         seccionesEncuesta.forEach(function(seccion) {

//             const grupoSeleccionado = categoriasElegidas.includes(seccion.dataset.grupo);

//             seccion.querySelectorAll('input, textarea, select').forEach(function(campo) {
//                 campo.disabled = !grupoSeleccionado;
//             });

//         });

//         pantallaSeleccion.style.display = 'none';
//         contenedorEncuesta.style.display = 'block';

//         seccionActual = 0;
//         mostrarSeccion();

//     });


    
//     // Mostrar sección escogida
//     function mostrarSeccion(){

//         // Ocultamos todas las secciones.
//         seccionesEncuesta.forEach(function(seccion){
//             seccion.style.display = 'none';
//         });

//         // Obtenemos la sección actual.
//         const seccion = seccionesSeleccionadas[seccionActual];

//         if(!seccion){
//             return;
//         }

//         seccion.style.display = 'block';

//         //Progreso
//         const total = seccionesSeleccionadas.length;
//         const progreso = ((seccionActual + 1) / total) * 100;

//         progresoBarra.style.width = progreso + '%';
//         progresoBarra.setAttribute('aria-valuenow', progreso);

//         //Btn anterior
//         if(seccionActual === 0){
//             btnAnterior.style.display = 'none';
//         }else{
//             btnAnterior.style.display = 'inline-block';
//         }

//         // última seccion
//         if(seccionActual === total - 1){

//             btnContinuar.style.display = 'none';
//             btnEnviar.style.display = 'inline-block';

//         }else{

//             btnContinuar.style.display = 'inline-block';
//             btnEnviar.style.display = 'none';

//         }

//         //Scroll volver arriba 
//         window.scrollTo({
//             top: 0,
//             behavior: 'smooth'
//         });

//     }

//     btnContinuar.addEventListener('click', function(){

//         const seccion = seccionesSeleccionadas[seccionActual];

//         /*Validar la sección actual*/
//         if(!validarSeccion(seccion)){
//             return;
//         }

//         /*Si está completo... continuar*/
//         if(seccionActual < seccionesSeleccionadas.length - 1){
//             seccionActual++;
//             mostrarSeccion();
//         }
//     });

//     //Anterior a la sección actual
//     btnAnterior.addEventListener('click', function(){
//         if(seccionActual > 0){
//             seccionActual--;
//             mostrarSeccion();
//         }
//     });
// });


document.addEventListener('DOMContentLoaded', function() {

    // Mostrar todas las secciones de la encuesta.
    document.querySelectorAll('.seccion-encuesta').forEach(function(seccion) {
        seccion.style.display = 'block';
    });

    // Permitir seleccionar Sí/No haciendo clic en cualquier parte de la tarjeta.
    $(document).on('click', '.pregunta-si-no .form-check', function(event) {

        if ($(event.target).is('input')) {
            return;
        }

        let radio = $(this).find('input[type="radio"]').first();

        if (radio.length && !radio.prop('checked')) {
            radio.prop('checked', true);
            radio.trigger('change');
        }
    });

    // Seleccionar una alternativa al hacer clic en cualquier parte de la carita.
    document.querySelectorAll('.caras > div').forEach(function(card) {

        card.addEventListener('click', function(event) {

            if (event.target.closest('input') || event.target.closest('label')) {
                return;
            }

            const radio = card.querySelector('input[type="radio"]');

            if (radio && !radio.checked){

                radio.checked = true;
                radio.dispatchEvent(new Event('change', {
                    bubbles: true
                }));
            }
        });

    });

});


</script>

@endsection
