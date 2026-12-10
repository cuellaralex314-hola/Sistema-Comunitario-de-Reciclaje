@extends('layouts.app')

@section('title', 'Guía de Categorías de Reciclaje')

@section('content')
<div class="space-y-10 py-4">
    {{-- Encabezado con buscador --}}
    <div class="mx-auto max-w-3xl space-y-5 text-center">
        <p class="inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Guía completa</p>
        <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-6xl">Guía de Categorías y Residuos</h1>
        <p class="text-lg text-suave">Buscá un material y fijate en qué bolsa va, cómo prepararlo y dónde llevarlo.</p>

        <form id="form-buscar-categoria" method="GET" action="{{ route('categories.index') }}" role="search" class="mx-auto flex max-w-xl gap-3 pt-2">
            <label for="input-buscar-categoria" class="sr-only">Buscar material</label>
            <input id="input-buscar-categoria" type="text" name="search" value="{{ $search }}"
                placeholder="Ej. botellas, cartón, pilas…" class="campo flex-1">
            <button type="submit" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro">Buscar</button>
        </form>
        @if ($search !== '')
            <a href="{{ route('categories.index') }}" class="inline-block font-bold underline underline-offset-4 hover:text-marca">Ver todas las categorías</a>
        @endif
    </div>

    @if ($categorias->isEmpty())
        <p role="status" class="cartel mx-auto max-w-xl p-6 text-center font-semibold">
            @if ($search !== '')
                No se encontraron categorías ni artículos para «{{ $search }}».
            @else
                Todavía no hay categorías cargadas en la guía.
            @endif
        </p>
    @endif

    @if ($categorias->isNotEmpty())
        <p class="text-center font-semibold text-suave">Tocá una tarjeta para ver los pasos. Abajo de cada una está qué va y dónde llevarlo.</p>
    @endif

    <div class="grid grid-cols-1 items-start gap-x-7 gap-y-9 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($categorias as $categoria)
            <article class="tarjeta-categoria space-y-3">
                {{-- Tarjeta ilustrada que gira (frente: dibujo; dorso: 3 pasos) --}}
                @include('partials.tarjeta-categoria', ['categoria' => $categoria, 'alto' => 'h-[23rem]', 'conDescripcion' => true])

                {{-- Detalle desplegable: qué artículos van y dónde llevarlos. Si hay búsqueda, viene abierto. --}}
                @if ($categoria->articulos->isNotEmpty() || $categoria->puntosRecepcion->isNotEmpty())
                    <details class="cartel group/det overflow-hidden" @if ($search !== '') open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 font-extrabold [&::-webkit-details-marker]:hidden">
                            <span>Qué va y dónde llevarlo</span>
                            <span class="grid size-7 place-items-center rounded-full border-2 border-tinta bg-lima text-lg leading-none transition-transform group-open/det:rotate-45" aria-hidden="true">+</span>
                        </summary>

                        <div class="space-y-4 border-t-2 border-tinta px-4 py-4">
                            @if ($categoria->articulos->isNotEmpty())
                                <div>
                                    <h3 class="mb-2 text-sm font-extrabold tracking-wider uppercase">Qué va acá</h3>
                                    <ul class="flex flex-wrap gap-1.5">
                                        @foreach ($categoria->articulos as $articulo)
                                            <li class="rounded-md bg-papel px-2 py-1 text-sm font-semibold">{{ $articulo->nombre }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if ($categoria->puntosRecepcion->isNotEmpty())
                                <div class="border-t-2 border-dashed border-tinta/25 pt-4">
                                    <h3 class="mb-2 text-sm font-extrabold tracking-wider uppercase">Puntos de recepción</h3>
                                    <div class="space-y-2.5">
                                        @foreach ($categoria->puntosRecepcion as $punto)
                                            <div class="text-sm">
                                                <p class="font-bold">{{ $punto->nombre }}</p>
                                                <p class="text-suave">{{ $punto->direccion }}</p>
                                                @if ($punto->horario)
                                                    <p class="text-suave">{{ $punto->horario }}</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </details>
                @endif
            </article>
        @endforeach
    </div>
</div>
@endsection
