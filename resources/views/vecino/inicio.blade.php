@extends('layouts.app')

@section('title', 'Inicio del Vecino')

@section('content')
@php
    $resumen = $resumen ?? [
        'activas' => 2,
        'completadas' => 5,
        'puntos_verdes' => 5,
        'publicaciones' => 8,
    ];

    $ultimasSolicitudes = $ultimasSolicitudes ?? [
        [
            'codigo' => 'SOL-0104',
            'fecha' => '21/11/2026',
            'turno' => 'Mañana (08:00 a 12:00)',
            'direccion' => 'Av. 25 de Mayo 650 · B° Centro',
            'recolector' => 'Sin asignar aún',
            'estado' => 'Pendiente',
            'materiales' => ['Plástico (PET / envases)', 'Papel y cartón', 'Vidrio'],
        ],
        [
            'codigo' => 'SOL-0101',
            'fecha' => '18/11/2026',
            'turno' => 'Tarde (15:00 a 18:00)',
            'direccion' => 'Av. 25 de Mayo 650 · B° Centro',
            'recolector' => 'Carlos Gómez',
            'estado' => 'Asignada',
            'materiales' => ['Electrónicos pequeños', 'Metales / latas'],
        ],
        [
            'codigo' => 'SOL-0096',
            'fecha' => '12/11/2026',
            'turno' => 'Mañana (08:00 a 12:00)',
            'direccion' => 'Av. 25 de Mayo 650 · B° Centro',
            'recolector' => 'Carlos Gómez',
            'estado' => 'Completada',
            'materiales' => ['Papel y cartón', 'Vidrio'],
        ],
    ];

    $guiaCategorias = $guiaCategorias ?? [
        [
            'nombre' => 'Plástico (PET y envases)',
            'tip' => 'Enjuagá botellas y envases, sacales la tapa y aplastalos para reducir volumen.',
            'badge' => 'bg-green-100 text-green-800',
        ],
        [
            'nombre' => 'Papel y cartón',
            'tip' => 'Deben estar secos y limpios, sin restos de grasa o comida. Desarmá las cajas.',
            'badge' => 'bg-amber-100 text-amber-800',
        ],
        [
            'nombre' => 'Vidrio y aluminio',
            'tip' => 'Botellas, frascos y latas limpios. Si hay vidrio roto, envolvelo en cartón.',
            'badge' => 'bg-purple-100 text-purple-800',
        ],
        [
            'nombre' => 'Electrónicos y pilas',
            'tip' => 'Celulares en desuso, cables, cargadores y pilas en bolsa o caja cerrada.',
            'badge' => 'bg-blue-100 text-blue-800',
        ],
    ];

    $puntosDestacados = $puntosDestacados ?? [
        [
            'nombre' => 'Punto Verde Central (Plaza San Martín)',
            'direccion' => 'Av. 25 de Mayo y Mitre',
            'horario' => 'Lun a Sáb · 08:00 - 18:00 hs',
            'categoria' => 'Plásticos y Papel',
            'abierto' => true,
        ],
        [
            'nombre' => 'Instituto Pedagógico Provincial (IPP)',
            'direccion' => 'Av. Vilagi',
            'horario' => 'Lun a Vie · 08:00 - 19:00 hs',
            'categoria' => 'Electrónicos y Pilas',
            'abierto' => true,
        ],
        [
            'nombre' => 'Punto Verde Paseo Costanera',
            'direccion' => 'Plaza de la Costanera, Formosa',
            'horario' => 'Lun a Dom · 09:00 - 21:00 hs',
            'categoria' => 'Vidrio y Aluminio',
            'abierto' => true,
        ],
    ];

    $publicacionesRecientes = $publicacionesRecientes ?? [
        [
            'titulo' => 'Jornada de Ecocanje este sábado en Plaza San Martín',
            'autor' => 'Municipio · BarrioVerde',
            'fecha' => 'Hace 2 horas',
            'categoria' => 'Evento',
            'extracto' => 'Traé tus botellas PET y cartón limpio y llevate plantines y bolsas reutilizables.',
        ],
        [
            'titulo' => 'Tengo 3 cajas grandes de cartón listas para retirar o donar',
            'autor' => 'María López · B° San Martín',
            'fecha' => 'Ayer',
            'categoria' => 'Oferta de material',
            'extracto' => 'Están secas y plegadas, ideales para embalaje o reciclaje.',
        ],
        [
            'titulo' => 'Nuevo contenedor de pilas y pequeños RAEE en el IPP',
            'autor' => 'Equipo BarrioVerde',
            'fecha' => 'Hace 3 días',
            'categoria' => 'Novedad',
            'extracto' => 'Ya podés acercar cargadores, cables y pilas de lunes a viernes de 08:00 a 19:00 hs.',
        ],
    ];
@endphp

<div class="space-y-8">
    {{-- Bienvenida y funciones del portal --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 mb-3">
            Portal del Vecino · Formosa
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
            ¡Hola, {{ auth()->user()->name ?? 'Juan' }}! Gestioná tus reciclables y aportes en el barrio
        </h1>
        <p class="mt-2 text-sm sm:text-base text-gray-600 max-w-3xl">
            Desde este panel podés coordinar retiros a domicilio y revisar el estado de tus solicitudes, publicar materiales disponibles o novedades comunitarias, consultar cómo separar cada categoría y ubicar los puntos de recepción habilitados en la ciudad.
        </p>
    </div>

    {{-- Tarjetas de métricas rápidas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Solicitudes Activas</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $resumen['activas'] }}</p>
            <p class="mt-1 text-xs text-gray-500">Pendientes o asignadas a recolector</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Retiros Completados</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $resumen['completadas'] }}</p>
            <p class="mt-1 text-xs text-emerald-700">Aportes registrados en el programa</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Puntos de Recepción</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">{{ $resumen['puntos_verdes'] }}</p>
            <p class="mt-1 text-xs text-gray-500">Espacios habilitados en la ciudad</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Publicaciones Activas</p>
            <p class="mt-2 text-3xl font-bold text-purple-600">{{ $resumen['publicaciones'] }}</p>
            <p class="mt-1 text-xs text-gray-500">Novedades e intercambios vecinales</p>
        </div>
    </div>

    {{-- Fila 1: Solicitudes recientes + Guía de categorías --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Resumen de Solicitudes --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Resumen de tus solicitudes</h2>
                    <p class="text-xs text-gray-500">Estado, turno y recolector asignado de tus últimos retiros</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('solicitudes.create') }}"
                        class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition shadow-sm">
                        + Nueva solicitud de retiro
                    </a>
                </div>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach ($ultimasSolicitudes as $sol)
                    @php
                        $estadoClasses = match($sol['estado']) {
                            'Completada' => 'bg-emerald-100 text-emerald-800',
                            'Asignada' => 'bg-blue-100 text-blue-800',
                            default => 'bg-amber-100 text-amber-800',
                        };
                    @endphp
                    <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-gray-900">{{ $sol['codigo'] }}</span>
                                <span class="text-xs text-gray-500">· {{ $sol['fecha'] }} · {{ $sol['turno'] }}</span>
                            </div>
                            <p class="text-xs text-gray-600">
                                📍 {{ $sol['direccion'] }} · <span class="font-medium text-gray-700">Recolector:</span> {{ $sol['recolector'] }}
                            </p>
                            <div class="flex flex-wrap gap-1.5 pt-0.5">
                                @foreach ($sol['materiales'] as $mat)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $mat }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <span class="self-start sm:self-center inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $estadoClasses }}">
                            {{ $sol['estado'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Resumen de Guía de Categorías --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">Guía de categorías</h2>
                        <p class="text-xs text-gray-500">Cómo preparar cada material</p>
                    </div>
                </div>

                <div class="space-y-3">
                    @foreach ($guiaCategorias as $cat)
                        <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded {{ $cat['badge'] }}">
                                {{ $cat['nombre'] }}
                            </span>
                            <p class="text-xs text-gray-600 mt-1.5 leading-relaxed">
                                {{ $cat['tip'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Fila 2: Puntos de Recepción + Publicaciones de la comunidad --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Resumen de Puntos de Recepción --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Puntos de recepción habilitados</h2>
                    <p class="text-xs text-gray-500">Centros cercanos donde podés llevar tus reciclables</p>
                </div>
            </div>

            <div class="space-y-3">
                @foreach ($puntosDestacados as $punto)
                    <div class="p-3.5 rounded-xl border border-gray-100 bg-gray-50 flex items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">
                                    {{ $punto['categoria'] }}
                                </span>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900 mt-1.5">{{ $punto['nombre'] }}</h3>
                            <p class="text-xs text-gray-600 mt-0.5">{{ $punto['direccion'] }}</p>
                            <p class="text-xs text-gray-500 mt-1">🕒 {{ $punto['horario'] }}</p>
                        </div>

                        <span class="shrink-0 text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $punto['abierto'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $punto['abierto'] ? 'Abierto' : 'Cerrado' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Resumen de Publicaciones --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Publicaciones recientes</h2>
                    <p class="text-xs text-gray-500">Novedades, campañas y ofertas de reciclables en tu barrio</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('publications.create') }}"
                        class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition shadow-sm">
                        + Nueva publicación de material
                    </a>
                </div>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach ($publicacionesRecientes as $pub)
                    <div class="py-3.5 first:pt-0 last:pb-0">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold px-2 py-0.5 rounded bg-purple-100 text-purple-800">
                                {{ $pub['categoria'] }}
                            </span>
                            <span class="text-xs text-gray-400">{{ $pub['fecha'] }}</span>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900 mt-1.5">{{ $pub['titulo'] }}</h3>
                        <p class="text-xs text-gray-600 mt-1 line-clamp-2">{{ $pub['extracto'] }}</p>
                        <p class="text-xs text-gray-400 mt-1">Publicado por {{ $pub['autor'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection