@extends('layouts.app')

@section('title', 'Guía de Categorías de Reciclaje')

@section('content')
@php
    // Ícono de cada tarjeta según el slug; las categorías sin ícono propio usan ♻️.
    $iconos = [
        'plasticos' => '♻️',
        'papel-carton' => '📦',
        'vidrio' => '🍾',
        'metales' => '🥫',
        'organicos' => '🌿',
        'electronicos-pilas' => '🔌',
        'aceite-vegetal' => '🫗',
        'tetra-brik' => '🧃',
        'telgopor' => '🧊',
        'bolsas-film' => '🛍️',
        'textiles' => '👕',
        'madera-poda' => '🪵',
        'neumaticos' => '🛞',
        'medicamentos' => '💊',
    ];
@endphp

<div class="space-y-8">
    <div class="text-center max-w-2xl mx-auto space-y-4">
        <h1 class="text-3xl font-bold text-gray-900">Guía de Categorías y Residuos</h1>
        <p class="text-gray-600">Consulta los materiales aceptados, sus condiciones de entrega y ubica cómo clasificarlos.</p>

        <form id="form-buscar-categoria" method="GET" action="{{ route('categories.index') }}" class="flex gap-2 max-w-lg mx-auto pt-2">
            <input
                id="input-buscar-categoria"
                type="text"
                name="search"
                placeholder="Buscar material (ej. botellas, cartón, pilas)..."
                value="{{ $search }}"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
            >
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2 rounded-lg transition">
                Buscar
            </button>
        </form>
    </div>

    @if ($categorias->isEmpty())
        <p role="status" class="text-center text-gray-600">
            @if ($search !== '')
                No se encontraron categorías ni artículos para «{{ $search }}».
            @else
                Todavía no hay categorías cargadas en la guía.
            @endif
        </p>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($categorias as $categoria)
            <article class="tarjeta-categoria bg-white rounded-lg shadow-sm border border-gray-100 p-6 space-y-3">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center font-bold text-xl"
                    style="background-color: {{ $categoria->color_hex }}33" aria-hidden="true">
                    {{ $iconos[$categoria->slug] ?? '♻️' }}
                </div>

                <h3 class="text-xl font-semibold text-gray-800">{{ $categoria->nombre }}</h3>

                @if ($categoria->descripcion)
                    <p class="text-sm text-gray-600">{{ $categoria->descripcion }}</p>
                @endif

                @if ($categoria->instrucciones_preparacion)
                    <div class="text-gray-800 p-3 rounded-md text-xs" style="background-color: {{ $categoria->color_hex }}20">
                        <strong>Condición:</strong> {{ $categoria->instrucciones_preparacion }}
                    </div>
                @endif

                @if ($categoria->articulos->isNotEmpty())
                    <ul class="list-disc pl-5 text-sm text-gray-700">
                        @foreach ($categoria->articulos as $articulo)
                            <li>{{ $articulo->nombre }}</li>
                        @endforeach
                    </ul>
                @endif

                @if ($categoria->puntosRecepcion->isNotEmpty())
                    <div class="space-y-2">
                        <h4 class="text-sm font-semibold text-gray-800">Puntos de recepción</h4>
                        @foreach ($categoria->puntosRecepcion as $punto)
                            <div class="text-sm text-gray-600">
                                <p class="font-medium text-gray-800">{{ $punto->nombre }}</p>
                                <p>{{ $punto->direccion }}</p>
                                @if ($punto->horario)
                                    <p>{{ $punto->horario }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>
        @endforeach
    </div>
</div>
@endsection
