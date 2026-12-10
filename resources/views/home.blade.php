@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="space-y-20 pb-8">

    {{-- Portada: titular grande con "verde" resaltado como un cartel --}}
    <section class="flex flex-wrap items-center gap-12 pt-6">
        <div class="min-w-0 flex-[1_1_520px]">
            <p class="mb-6 inline-block -rotate-2 rounded-lg bg-tinta px-3.5 py-2 text-sm font-extrabold tracking-widest text-lima uppercase">
                Formosa capital · Reciclaje comunitario
            </p>
            <h1 class="text-5xl leading-[0.92] font-black tracking-[-0.045em] sm:text-7xl lg:text-8xl">
                Tu barrio,<br>
                más <span class="inline-block -rotate-[1.5deg] rounded-2xl border-2 border-tinta bg-lima px-3">verde</span><br>
                cuadra por cuadra.
            </h1>
            <p class="mt-8 max-w-xl text-lg leading-relaxed text-suave sm:text-xl">
                Separá en casa, pedí que lo pasen a buscar y enterate al toque cuando el recolector está en camino.
            </p>
            <div class="mt-9 flex flex-wrap gap-4">
                @auth
                    @can('create', \App\Models\SolicitudRetiro::class)
                        <a href="{{ route('solicitudes.create') }}" class="btn-cartel bg-marca text-lg text-white hover:bg-marca-oscuro">Pedir un retiro</a>
                    @endcan
                @else
                    <a href="{{ route('register') }}" class="btn-cartel bg-marca text-lg text-white hover:bg-marca-oscuro">Sumate ya</a>
                @endauth
                <a href="#puntos" class="btn-cartel bg-white text-lg">¿Dónde llevo mis residuos?</a>
            </div>
        </div>

        <div class="grid min-w-0 flex-[1_1_360px] grid-cols-2 gap-4">
            <div class="col-span-2 rounded-[22px] border-2 border-tinta bg-marca p-6 text-white shadow-cartel">
                <p class="text-sm font-extrabold tracking-widest text-lima uppercase">Así de simple</p>
                <p class="mt-2 text-2xl leading-tight font-extrabold sm:text-3xl">Publicás · Pedís el retiro · Te avisamos</p>
            </div>
            <div class="cartel p-6">
                <p class="text-5xl leading-none font-black">{{ $totalCategorias }}</p>
                <p class="mt-2 font-semibold">categorías para separar</p>
            </div>
            <div class="rounded-[22px] border-2 border-tinta bg-lima p-6 shadow-cartel">
                <p class="text-5xl leading-none font-black">{{ $totalPuntos }}</p>
                <p class="mt-2 font-semibold">puntos verdes en la ciudad</p>
            </div>
        </div>
    </section>

    {{-- Guía: tarjetas que giran en 3D al tocarlas --}}
    <section id="guia" aria-labelledby="titulo-guia">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 id="titulo-guia" class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-6xl">Guía rápida de separación</h2>
            <p class="text-lg font-medium text-suave">Tocá una tarjeta para darla vuelta.</p>
        </div>

        <div class="mt-10 grid grid-cols-[repeat(auto-fill,minmax(240px,1fr))] gap-6">
            @forelse ($categorias as $categoria)
                @include('partials.tarjeta-categoria', ['categoria' => $categoria])
            @empty
                <p class="cartel col-span-full p-6 text-center font-semibold">Todavía no hay categorías cargadas.</p>
            @endforelse
        </div>

        @if ($totalCategorias > $categorias->count())
            <a href="{{ route('categories.index') }}" class="btn-cartel mt-8 bg-white">Ver las {{ $totalCategorias }} categorías</a>
        @endif
    </section>

    {{-- Puntos verdes con filtro "Abiertos ahora" --}}
    <section id="puntos" aria-labelledby="titulo-puntos">
        <div class="flex flex-wrap items-end justify-between gap-5">
            <h2 id="titulo-puntos" class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-6xl">Puntos verdes</h2>
            <div class="flex gap-2.5" role="group" aria-label="Filtrar puntos" data-filtro-puntos="lista-puntos">
                <button type="button" data-filtro="todos" aria-pressed="true"
                    class="min-h-11 rounded-xl border-2 border-tinta px-4 font-extrabold aria-pressed:bg-tinta aria-pressed:text-lima bg-white">Todos</button>
                <button type="button" data-filtro="abiertos" aria-pressed="false"
                    class="min-h-11 rounded-xl border-2 border-tinta px-4 font-extrabold aria-pressed:bg-tinta aria-pressed:text-lima bg-white">Abiertos ahora</button>
            </div>
        </div>

        <div id="lista-puntos" class="mt-9 flex flex-col gap-4">
            @forelse ($puntos as $punto)
                @php($abierto = $punto->estaAbierto())
                <article data-abierto="{{ $abierto ? '1' : '0' }}"
                    class="cartel flex flex-wrap items-center gap-5 px-6 py-5 transition duration-150 hover:-translate-x-0.5 hover:-translate-y-0.5 hover:shadow-cartel-lg">
                    <span @class([
                        'h-4.5 w-4.5 shrink-0 rounded-full border-2 border-tinta',
                        'bg-marca' => $abierto === true,
                        'bg-papel' => $abierto !== true,
                    ]) aria-hidden="true"></span>
                    <div class="min-w-0 flex-[1_1_300px]">
                        <h3 class="text-xl font-extrabold">{{ $punto->nombre }}</h3>
                        <p class="mt-1 text-suave">{{ $punto->direccion }}</p>
                    </div>
                    <p class="flex-[0_1_300px] font-semibold">{{ $punto->horario ?: 'Horario a confirmar' }}</p>
                    <span @class([
                        'rounded-lg border-2 border-tinta px-3.5 py-1.5 text-sm font-extrabold',
                        'bg-lima' => $abierto === true,
                        'bg-papel' => $abierto !== true,
                    ])>{{ $abierto === null ? 'Ver horario' : ($abierto ? 'Abierto ahora' : 'Cerrado') }}</span>
                </article>
            @empty
                <p class="cartel p-6 text-center font-semibold">Todavía no hay puntos de recepción cargados.</p>
            @endforelse
        </div>
        <p id="lista-puntos-vacio" class="mt-5 hidden text-lg font-semibold">Ahora no hay puntos abiertos. Probá con «Todos».</p>

        <a href="{{ route('puntos-verdes.index') }}" class="btn-cartel mt-8 bg-white">Ver el mapa completo</a>
    </section>
</div>
@endsection
