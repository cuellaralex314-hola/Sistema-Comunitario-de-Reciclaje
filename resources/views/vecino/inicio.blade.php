@extends('layouts.app')

@section('title', 'Inicio del Vecino')

@section('content')
<div class="space-y-8">
    {{-- Bienvenida y funciones del portal --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 mb-3">
            Portal del Vecino · Formosa
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
            ¡Hola, {{ auth()->user()->name }}! Gestioná tus reciclables y aportes en el barrio
        </h1>
        <p class="mt-2 text-sm sm:text-base text-gray-600 max-w-3xl">
            Desde este panel podés coordinar retiros a domicilio y revisar el estado de tus solicitudes, publicar materiales disponibles, consultar cómo separar cada categoría y ubicar los puntos de recepción habilitados en la ciudad.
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
            <p class="mt-1 text-xs text-gray-500">Tus materiales disponibles para retirar</p>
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
                @forelse ($ultimasSolicitudes as $sol)
                    @php
                        [$estadoTexto, $estadoClases] = match ($sol->estado) {
                            \App\Enums\EstadoSolicitud::Pendiente => ['Pendiente', 'bg-amber-100 text-amber-800'],
                            \App\Enums\EstadoSolicitud::EnProceso => ['Asignada', 'bg-blue-100 text-blue-800'],
                            \App\Enums\EstadoSolicitud::Completada => ['Completada', 'bg-emerald-100 text-emerald-800'],
                            \App\Enums\EstadoSolicitud::Cancelada => ['Cancelada', 'bg-gray-100 text-gray-700'],
                            \App\Enums\EstadoSolicitud::Rechazada => ['Rechazada', 'bg-red-100 text-red-800'],
                        };
                    @endphp
                    <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-gray-900">SOL-{{ str_pad($sol->id, 4, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-xs text-gray-500">· {{ $sol->fecha_preferida->format('d/m/Y') }} · {{ ucfirst($sol->franja_horaria) }}</span>
                            </div>
                            <p class="text-xs text-gray-600">
                                📍 {{ $sol->direccion }}{{ $sol->barrio ? ' · B° '.$sol->barrio->nombre : '' }} · <span class="font-medium text-gray-700">Recolector:</span> {{ $sol->recolector?->name ?? 'Sin asignar' }}
                            </p>
                            <div class="flex flex-wrap gap-1.5 pt-0.5">
                                @foreach ($sol->materiales as $material)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $material->categoria->nombre }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <span class="self-start sm:self-center inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $estadoClases }}">
                            {{ $estadoTexto }}
                        </span>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-gray-500">Todavía no pediste ningún retiro.</p>
                @endforelse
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
                    @forelse ($categorias as $categoria)
                        <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded text-gray-800" style="background-color: {{ $categoria->color_hex }}22">
                                {{ $categoria->nombre }}
                            </span>
                            <p class="text-xs text-gray-600 mt-1.5 leading-relaxed">
                                {{ $categoria->instrucciones_preparacion }}
                            </p>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-gray-500">Todavía no hay categorías cargadas.</p>
                    @endforelse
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
                    <p class="text-xs text-gray-500">Centros donde podés llevar tus reciclables</p>
                </div>
            </div>

            <div class="space-y-3">
                @forelse ($puntos as $punto)
                    <div class="p-3.5 rounded-xl border border-gray-100 bg-gray-50 flex items-start justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-1">
                                @foreach ($punto->categorias as $categoria)
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">{{ $categoria->nombre }}</span>
                                @endforeach
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900 mt-1.5">{{ $punto->nombre }}</h3>
                            <p class="text-xs text-gray-600 mt-0.5">{{ $punto->direccion }}</p>
                            <p class="text-xs text-gray-500 mt-1">🕒 {{ $punto->horario ?: 'Horario a confirmar' }}</p>
                        </div>

                        @php
                            $abierto = $punto->estaAbierto();
                        @endphp
                        <span @class([
                            'shrink-0 text-xs font-semibold px-2.5 py-0.5 rounded-full',
                            'bg-gray-100 text-gray-600' => $abierto === null,
                            'bg-green-100 text-green-700' => $abierto === true,
                            'bg-red-100 text-red-700' => $abierto === false,
                        ])>
                            {{ $abierto === null ? 'Ver horario' : ($abierto ? 'Abierto' : 'Cerrado') }}
                        </span>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-gray-500">Todavía no hay puntos de recepción cargados.</p>
                @endforelse
            </div>
        </div>

        {{-- Resumen de Publicaciones --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Publicaciones recientes</h2>
                    <p class="text-xs text-gray-500">Últimos materiales ofrecidos por la comunidad</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('publications.create') }}"
                        class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition shadow-sm">
                        + Nueva publicación de material
                    </a>
                </div>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse ($publicaciones as $publicacion)
                    <div class="py-3.5 first:pt-0 last:pb-0">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold px-2 py-0.5 rounded bg-purple-100 text-purple-800">
                                {{ $publicacion->categoria->nombre }}
                            </span>
                            <span class="text-xs text-gray-400">{{ $publicacion->created_at->locale('es')->diffForHumans() }}</span>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900 mt-1.5">{{ $publicacion->descripcion }}</h3>
                        <p class="text-xs text-gray-600 mt-1">{{ (float) $publicacion->cantidad }} {{ $publicacion->unidad }}</p>
                        <p class="text-xs text-gray-400 mt-1">Publicado por {{ $publicacion->vecino->name }}{{ $publicacion->vecino->barrio ? ' · B° '.$publicacion->vecino->barrio->nombre : '' }}</p>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-gray-500">Todavía no hay materiales publicados.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection