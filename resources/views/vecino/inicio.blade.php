@extends('layouts.app')

@section('title', 'Inicio del Vecino')

@section('content')
<div class="space-y-12 pb-8">

    {{-- Saludo y acciones principales --}}
    <section class="flex flex-wrap items-end justify-between gap-6 pt-4">
        <div class="min-w-0 flex-[1_1_520px]">
            <p class="mb-4 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">
                Portal del vecino · Formosa
            </p>
            <h1 class="text-4xl leading-[0.95] font-black tracking-[-0.04em] sm:text-6xl">
                ¡Hola, <span class="inline-block -rotate-1 rounded-xl border-2 border-tinta bg-lima px-2">{{ auth()->user()->name }}</span>!
            </h1>
            <p class="mt-5 max-w-2xl text-lg text-suave">
                Coordiná retiros a domicilio, publicá lo que separaste y seguí el estado de cada solicitud.
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('solicitudes.create') }}" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro">+ Pedir un retiro</a>
            <a href="{{ route('publications.create') }}" class="btn-cartel bg-white">+ Publicar material</a>
        </div>
    </section>

    {{-- Métricas: cada tarjeta con su color de cartel --}}
    <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4" aria-label="Tu resumen">
        <div class="rounded-[22px] border-2 border-tinta bg-lima p-5 shadow-cartel">
            <p class="text-sm font-extrabold tracking-wider uppercase">Solicitudes activas</p>
            <p class="mt-2 text-5xl leading-none font-black">{{ $resumen['activas'] }}</p>
            <p class="mt-2 text-sm font-medium">Pendientes o asignadas a recolector</p>
        </div>
        <div class="rounded-[22px] border-2 border-tinta bg-marca p-5 text-white shadow-cartel">
            <p class="text-sm font-extrabold tracking-wider uppercase">Retiros completados</p>
            <p class="mt-2 text-5xl leading-none font-black">{{ $resumen['completadas'] }}</p>
            <p class="mt-2 text-sm font-medium">Aportes registrados en el programa</p>
        </div>
        <div class="cartel p-5">
            <p class="text-sm font-extrabold tracking-wider uppercase">Puntos de recepción</p>
            <p class="mt-2 text-5xl leading-none font-black">{{ $resumen['puntos_verdes'] }}</p>
            <p class="mt-2 text-sm font-medium text-suave">Espacios habilitados en la ciudad</p>
        </div>
        <div class="cartel p-5">
            <p class="text-sm font-extrabold tracking-wider uppercase">Publicaciones activas</p>
            <p class="mt-2 text-5xl leading-none font-black">{{ $resumen['publicaciones'] }}</p>
            <p class="mt-2 text-sm font-medium text-suave">Tus materiales disponibles para retirar</p>
        </div>
    </section>

    {{-- Últimas solicitudes --}}
    <section class="cartel p-6 sm:p-8" aria-labelledby="titulo-solicitudes">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="titulo-solicitudes" class="text-2xl font-black tracking-tight sm:text-3xl">Tus solicitudes</h2>
                <p class="text-suave">Estado, turno y recolector de tus últimos retiros</p>
            </div>
            <a href="{{ route('solicitudes.index') }}" class="font-bold underline underline-offset-4 hover:text-marca">Ver todas</a>
        </div>

        <div class="space-y-4">
            @forelse ($ultimasSolicitudes as $sol)
                @php
                    [$estadoTexto, $estadoClases, $etapa] = match ($sol->estado) {
                        \App\Enums\EstadoSolicitud::Pendiente => ['Pendiente', 'bg-amber-200', 1],
                        \App\Enums\EstadoSolicitud::EnProceso => ['Asignada', 'bg-sky-200', 2],
                        \App\Enums\EstadoSolicitud::Completada => ['Completada', 'bg-lima', 3],
                        \App\Enums\EstadoSolicitud::Cancelada => ['Cancelada', 'bg-papel', 0],
                        \App\Enums\EstadoSolicitud::Rechazada => ['Rechazada', 'bg-red-200', 0],
                    };
                @endphp
                <article class="rounded-2xl border-2 border-tinta p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 space-y-1.5">
                            <p class="text-lg font-extrabold">
                                SOL-{{ str_pad($sol->id, 4, '0', STR_PAD_LEFT) }}
                                <span class="text-sm font-semibold text-suave">· {{ $sol->fecha_preferida->format('d/m/Y') }} · {{ ucfirst($sol->franja_horaria) }}</span>
                            </p>
                            <p class="text-sm text-suave">
                                {{ $sol->direccion }}{{ $sol->barrio ? ' · B° '.$sol->barrio->nombre : '' }} ·
                                <span class="font-bold text-tinta">Recolector:</span> {{ $sol->recolector?->name ?? 'Sin asignar' }}
                            </p>
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                @foreach ($sol->materiales as $material)
                                    <span class="rounded-md border-2 border-tinta bg-white px-2 py-0.5 text-xs font-bold">{{ $material->categoria->nombre }}</span>
                                @endforeach
                            </div>
                        </div>
                        <span class="rounded-lg border-2 border-tinta px-3 py-1 text-sm font-extrabold {{ $estadoClases }}">{{ $estadoTexto }}</span>
                    </div>

                    {{-- Barra de avance: Pendiente → Asignada → Completada --}}
                    @if ($etapa > 0)
                        <div class="mt-4 flex gap-1.5" aria-hidden="true">
                            @for ($i = 1; $i <= 3; $i++)
                                <span @class(['h-2.5 flex-1 rounded-full border-2 border-tinta', 'bg-marca' => $i <= $etapa, 'bg-white' => $i > $etapa])></span>
                            @endfor
                        </div>
                    @endif
                </article>
            @empty
                <p class="rounded-2xl border-2 border-dashed border-tinta p-8 text-center font-semibold">Todavía no pediste ningún retiro.</p>
            @endforelse
        </div>
    </section>

    {{-- Guía: las mismas tarjetas que giran de la portada --}}
    <section aria-labelledby="titulo-guia">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <h2 id="titulo-guia" class="text-2xl font-black tracking-tight sm:text-3xl">¿Cómo lo separo?</h2>
            <a href="{{ route('categories.index') }}" class="font-bold underline underline-offset-4 hover:text-marca">Guía completa</a>
        </div>
        <div class="grid grid-cols-[repeat(auto-fill,minmax(220px,1fr))] gap-6">
            @forelse ($categorias as $categoria)
                @include('partials.tarjeta-categoria', ['categoria' => $categoria])
            @empty
                <p class="cartel col-span-full p-6 text-center font-semibold">Todavía no hay categorías cargadas.</p>
            @endforelse
        </div>
    </section>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        {{-- Puntos de recepción --}}
        <section class="cartel p-6 sm:p-8" aria-labelledby="titulo-puntos">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <h2 id="titulo-puntos" class="text-2xl font-black tracking-tight">Puntos de recepción</h2>
                <a href="{{ route('puntos-verdes.index') }}" class="font-bold underline underline-offset-4 hover:text-marca">Ver mapa</a>
            </div>
            <div class="space-y-3">
                @forelse ($puntos as $punto)
                    @php($abierto = $punto->estaAbierto())
                    <div class="flex items-start justify-between gap-3 rounded-2xl border-2 border-tinta p-4">
                        <div class="min-w-0">
                            <h3 class="font-extrabold">{{ $punto->nombre }}</h3>
                            <p class="text-sm text-suave">{{ $punto->direccion }}</p>
                            <p class="mt-1 text-sm font-semibold">{{ $punto->horario ?: 'Horario a confirmar' }}</p>
                            @if ($punto->categorias->isNotEmpty())
                                <div class="mt-2 flex flex-wrap gap-1">
                                    @foreach ($punto->categorias as $categoria)
                                        <span class="rounded-md bg-papel px-2 py-0.5 text-xs font-bold">{{ $categoria->nombre }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <span @class([
                            'shrink-0 rounded-lg border-2 border-tinta px-2.5 py-1 text-xs font-extrabold',
                            'bg-lima' => $abierto === true,
                            'bg-papel' => $abierto !== true,
                        ])>{{ $abierto === null ? 'Ver horario' : ($abierto ? 'Abierto' : 'Cerrado') }}</span>
                    </div>
                @empty
                    <p class="py-6 text-center font-semibold">Todavía no hay puntos de recepción cargados.</p>
                @endforelse
            </div>
        </section>

        {{-- Publicaciones de la comunidad (sin dirección: es un dato privado) --}}
        <section class="cartel p-6 sm:p-8" aria-labelledby="titulo-publicaciones">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="titulo-publicaciones" class="text-2xl font-black tracking-tight">Publicaciones recientes</h2>
                    <p class="text-sm text-suave">Lo último que ofreció la comunidad</p>
                </div>
            </div>
            <div class="space-y-3">
                @forelse ($publicaciones as $publicacion)
                    <div class="rounded-2xl border-2 border-tinta p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-md border-2 border-tinta bg-lima px-2 py-0.5 text-xs font-extrabold">{{ $publicacion->categoria->nombre }}</span>
                            <span class="text-xs font-semibold text-suave">{{ $publicacion->created_at->locale('es')->diffForHumans() }}</span>
                        </div>
                        <h3 class="mt-2 font-extrabold">{{ $publicacion->descripcion }}</h3>
                        <p class="text-sm">{{ (float) $publicacion->cantidad }} {{ $publicacion->unidad }}</p>
                        <p class="mt-1 text-xs font-medium text-suave">Publicado por {{ $publicacion->vecino->name }}{{ $publicacion->vecino->barrio ? ' · B° '.$publicacion->vecino->barrio->nombre : '' }}</p>
                    </div>
                @empty
                    <p class="py-6 text-center font-semibold">Todavía no hay materiales publicados.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
