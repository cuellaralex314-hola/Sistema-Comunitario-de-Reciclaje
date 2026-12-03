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

    <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($categorias as $categoria)
            <article class="tarjeta-categoria cartel flex flex-col overflow-hidden transition duration-150 hover:-translate-x-0.5 hover:-translate-y-0.5 hover:shadow-cartel-lg">
                {{-- Franja de color de la categoría --}}
                <div class="flex items-end justify-between gap-3 border-b-2 border-tinta p-5"
                    style="background-color: {{ $categoria->color_hex ?? '#D8F26B' }}">
                    <h2 class="text-2xl leading-tight font-black">{{ $categoria->nombre }}</h2>
                    <span class="text-5xl leading-none font-black opacity-80" aria-hidden="true">{{ mb_substr($categoria->nombre, 0, 1) }}</span>
                </div>

                <div class="flex flex-1 flex-col gap-4 p-5">
                    @if ($categoria->descripcion)
                        <p class="text-suave">{{ $categoria->descripcion }}</p>
                    @endif

                    @if ($categoria->instrucciones_preparacion)
                        <div class="rounded-xl border-2 border-tinta bg-lima p-3 text-sm">
                            <strong class="font-extrabold">Cómo prepararlo:</strong> {{ $categoria->instrucciones_preparacion }}
                        </div>
                    @endif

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
                        <div class="mt-auto border-t-2 border-dashed border-tinta/25 pt-4">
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
            </article>
        @endforeach
    </div>
</div>
@endsection
