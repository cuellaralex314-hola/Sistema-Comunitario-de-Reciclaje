@extends('layouts.app')

@section('title', 'Sugerencias de puntos verdes — BarrioVerde')

@section('content')
<div class="mx-auto max-w-7xl py-4">
    @include('admin.partials.menu')

    <div class="mb-8">
        <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Administración</p>
        <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Sugerencias de puntos verdes</h1>
        <p class="mt-3 text-lg text-suave">Lugares que propusieron los vecinos desde el mapa. Revisalos y, si corresponde, crealos como punto.</p>
    </div>

    <form method="GET" action="{{ route('admin.sugerencias.index') }}" class="cartel mb-8 flex flex-wrap items-center gap-1.5 p-4" aria-label="Filtrar sugerencias por estado">
        @foreach (\App\Models\SugerenciaPunto::ESTADOS as $valor => $texto)
            <button type="submit" name="estado" value="{{ $valor }}"
                @if ($estado === $valor) aria-pressed="true" @endif
                @class([
                    'inline-flex min-h-11 items-center gap-2 rounded-xl border-2 border-tinta px-3.5 text-sm font-extrabold transition',
                    'bg-tinta text-lima' => $estado === $valor,
                    'bg-white hover:-translate-y-0.5 hover:shadow-cartel-sm' => $estado !== $valor,
                ])>
                {{ $texto }}s
                <span class="rounded-md bg-papel px-1.5 text-xs text-tinta">{{ $totales[$valor] ?? 0 }}</span>
            </button>
        @endforeach
    </form>

    <div class="space-y-4">
        @forelse ($sugerencias as $sugerencia)
            <article class="cartel p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0 space-y-1.5">
                        <h2 class="text-xl font-black">{{ $sugerencia->nombre }}</h2>
                        <p class="font-semibold">{{ $sugerencia->direccion }}</p>
                        <p class="text-sm"><strong class="font-extrabold">Recibe:</strong> {{ $sugerencia->materiales }}</p>
                        @if ($sugerencia->horarios)
                            <p class="text-sm"><strong class="font-extrabold">Horarios:</strong> {{ $sugerencia->horarios }}</p>
                        @endif
                        <p class="text-xs text-suave">
                            Enviada por {{ $sugerencia->usuario?->name }} {{ $sugerencia->usuario?->apellido }}
                            · {{ $sugerencia->created_at->format('d/m/Y H:i') }}
                            @if ($sugerencia->revisada_at)
                                · {{ \App\Models\SugerenciaPunto::ESTADOS[$sugerencia->estado] }} el {{ $sugerencia->revisada_at->format('d/m/Y') }}
                            @endif
                        </p>
                    </div>

                    <div class="flex shrink-0 flex-wrap gap-2">
                        <a href="{{ route('admin.puntos-verdes.create', ['sugerencia' => $sugerencia->id]) }}" class="rounded-lg border-2 border-tinta bg-marca px-3 py-1 text-sm font-extrabold text-white hover:bg-marca-oscuro">Crear punto</a>
                        @foreach ([\App\Models\SugerenciaPunto::REVISADA => ['Marcar revisada', 'bg-lima'], \App\Models\SugerenciaPunto::DESCARTADA => ['Descartar', 'bg-red-100 text-red-800'], \App\Models\SugerenciaPunto::PENDIENTE => ['Volver a pendiente', 'bg-white']] as $nuevo => [$texto, $clases])
                            @continue($nuevo === $sugerencia->estado)
                            <form action="{{ route('admin.sugerencias.estado', $sugerencia) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="{{ $nuevo }}">
                                <button type="submit" class="rounded-lg border-2 border-tinta px-3 py-1 text-sm font-extrabold {{ $clases }}">{{ $texto }}</button>
                            </form>
                        @endforeach
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-[22px] border-2 border-dashed border-tinta bg-white p-10 text-center text-lg font-semibold">
                No hay sugerencias {{ mb_strtolower(\App\Models\SugerenciaPunto::ESTADOS[$estado]) }}s.
            </p>
        @endforelse
    </div>

    <div class="mt-4">{{ $sugerencias->links() }}</div>
</div>
@endsection
