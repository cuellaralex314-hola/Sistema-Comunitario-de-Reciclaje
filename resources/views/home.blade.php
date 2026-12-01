@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="space-y-8">
    {{-- Banner principal --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 mb-3">
                    BarrioVerde · Formosa
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                    Reciclaje comunitario y puntos verdes en tu barrio
                </h1>
                <p class="mt-2 text-sm sm:text-base text-gray-600 max-w-3xl">
                    BarrioVerde conecta a vecinos, puntos de recepción y recolección comunitaria en Formosa. Consultá qué materiales separar según su categoría, ubicá los centros habilitados en el mapa, coordiná retiros a domicilio y compartí publicaciones con tu comunidad.
                </p>
            </div>
        </div>
    </div>

    {{-- Resumen de Guía y Puntos de Recepción --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Resumen de la guía</h2>
            <p class="text-xs text-gray-500 mt-0.5 mb-4">Principales materiales para separar en casa</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @forelse ($categorias as $categoria)
                    <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded text-gray-800" style="background-color: {{ $categoria->color_hex }}22">
                            {{ $categoria->nombre }}
                        </span>
                        <p class="text-xs text-gray-600 mt-1.5">{{ $categoria->instrucciones_preparacion }}</p>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-gray-500">Todavía no hay categorías cargadas.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Resumen de puntos de recepción</h2>
            <p class="text-xs text-gray-500 mt-0.5 mb-4">Algunos espacios activos en Formosa</p>

            <div class="space-y-3">
                @forelse ($puntos as $punto)
                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $punto->nombre }}</p>
                            <p class="text-xs text-gray-500">{{ $punto->direccion }} · {{ $punto->horario ?: 'Horario a confirmar' }}</p>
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
    </div>
</div>
@endsection