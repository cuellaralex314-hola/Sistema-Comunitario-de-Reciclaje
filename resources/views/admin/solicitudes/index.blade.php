@extends('layouts.app')

@section('title', 'Administración de Solicitudes de Retiro — BarrioVerde')

@section('content')
@php
    // Datos reales desde Admin\SolicitudController@index:
    // $solicitudes (paginadas), $totales [estado => cantidad], $recolectores, $estadoFiltro, $buscar.
    $estilosEstado = [
        'pendiente'  => ['label' => 'Pendiente',  'badge' => 'bg-amber-200'],
        'en_proceso' => ['label' => 'Asignada',   'badge' => 'bg-sky-200'],
        'completada' => ['label' => 'Completada', 'badge' => 'bg-lima'],
        'cancelada'  => ['label' => 'Cancelada',  'badge' => 'bg-papel'],
        'rechazada'  => ['label' => 'Rechazada',  'badge' => 'bg-red-200'],
    ];
@endphp

<div class="mx-auto max-w-7xl py-4">
    @include('admin.partials.menu')

    {{-- Encabezado --}}
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Administración</p>
            <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Gestión de Solicitudes de Retiro</h1>
            <p class="mt-3 text-lg text-suave">
                Revisá las solicitudes entrantes, asigná recolectores y actualizá el estado de cada retiro.
            </p>
        </div>

    </div>

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-xl border-2 border-tinta bg-red-200 p-4 font-semibold shadow-cartel-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Resumen rápido --}}
    <div class="mb-8 grid grid-cols-2 gap-5 sm:grid-cols-4">
        <div class="cartel p-5">
            <p class="text-sm font-extrabold tracking-wider uppercase">Total</p>
            <p class="mt-2 text-5xl leading-none font-black">{{ $totales->sum() }}</p>
        </div>
        <div class="cartel p-5">
            <p class="text-sm font-extrabold tracking-wider uppercase">Pendientes</p>
            <p class="mt-2 text-5xl leading-none font-black">
                {{ $totales['pendiente'] ?? 0 }}
            </p>
        </div>
        <div class="cartel p-5">
            <p class="text-sm font-extrabold tracking-wider uppercase">Asignadas</p>
            <p class="mt-2 text-5xl leading-none font-black">
                {{ $totales['en_proceso'] ?? 0 }}
            </p>
        </div>
        <div class="cartel p-5">
            <p class="text-sm font-extrabold tracking-wider uppercase">Completadas</p>
            <p class="mt-2 text-5xl leading-none font-black">
                {{ $totales['completada'] ?? 0 }}
            </p>
        </div>
    </div>

    {{-- Filtros y búsqueda --}}
    <form method="GET" action="{{ route('admin.solicitudes.index') }}" class="cartel mb-8 flex flex-wrap items-center justify-between gap-3 p-4">
        <div class="flex flex-wrap items-center gap-1.5">
            @php
                $estados = [
                    'todas'      => 'Todas',
                    'pendiente'  => 'Pendientes',
                    'en_proceso' => 'Asignadas',
                    'completada' => 'Completadas',
                    'cancelada'  => 'Canceladas',
                    'rechazada'  => 'Rechazadas',
                ];
            @endphp

            @foreach ($estados as $key => $label)
                <button
                    type="submit"
                    name="estado"
                    value="{{ $key === 'todas' ? '' : $key }}"
                    @if ($estadoFiltro === $key) aria-pressed="true" @endif
                    class="inline-flex min-h-11 items-center rounded-xl border-2 border-tinta px-3.5 text-sm font-extrabold transition {{ $estadoFiltro === $key
                        ? 'bg-tinta text-lima'
                        : 'bg-white hover:-translate-y-0.5 hover:shadow-cartel-sm' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="flex w-full items-center gap-2 sm:w-auto">
            <label for="buscar-solicitud" class="sr-only">Buscar solicitud</label>
            <input
                id="buscar-solicitud"
                type="text"
                name="q"
                value="{{ $buscar }}"
                placeholder="Buscar N.º, vecino, barrio o calle..."
                class="campo"
            />
            <button
                type="submit"
                class="btn-cartel bg-marca text-white hover:bg-marca-oscuro"
            >
                Buscar
            </button>
            @if ($buscar !== '' || $estadoFiltro !== 'todas')
                <a
                    href="{{ route('admin.solicitudes.index') }}"
                    class="btn-cartel bg-white text-xs"
                >
                    Limpiar
                </a>
            @endif
        </div>
    </form>

    {{-- Tabla administrativa --}}
    <div class="overflow-hidden rounded-xl border-2 border-tinta bg-white shadow-cartel">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-tinta/15 text-left text-sm">
                <thead class="border-b-2 border-tinta bg-papel text-xs font-extrabold tracking-wider uppercase">
                    <tr>
                        <th class="px-4 py-3">Solicitud</th>
                        <th class="px-4 py-3">Vecino y dirección</th>
                        <th class="px-4 py-3">Materiales y turno</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Recolector / Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-tinta/15 bg-white">
                    @forelse ($solicitudes as $solicitud)
                        @php
                            $st = $estilosEstado[$solicitud->estado->value] ?? $estilosEstado['pendiente'];
                        @endphp
                        <tr class="align-top hover:bg-papel/70">
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <p class="font-mono text-xs font-bold text-tinta">
                                    SOL-{{ str_pad($solicitud->id, 4, '0', STR_PAD_LEFT) }}
                                </p>
                                <p class="mt-0.5 text-xs text-suave">{{ $solicitud->created_at->format('d/m/Y') }}</p>
                            </td>

                            <td class="px-4 py-3.5">
                                <p class="font-medium text-tinta">{{ $solicitud->vecino?->name }} {{ $solicitud->vecino?->apellido }}</p>
                                <p class="text-xs text-suave">{{ $solicitud->direccion }}</p>
                                <p class="text-xs text-suave">{{ $solicitud->barrio?->nombre ?? 'Sin barrio' }} · {{ $solicitud->telefono_contacto }}</p>
                                @if ($solicitud->urlMapa())
                                    <a href="{{ $solicitud->urlMapa() }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold underline underline-offset-2 hover:text-marca">Ver ubicación en el mapa</a>
                                @endif
                            </td>

                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($solicitud->materiales as $mat)
                                        <span class="rounded bg-lima px-2 py-0.5 text-xs font-medium text-marca-oscuro">
                                            {{ $mat->categoria?->nombre ?? 'Material' }}
                                            @if ($mat->pivot->peso_real_kg !== null)
                                                · {{ $mat->pivot->peso_real_kg }} kg
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                                <p class="mt-1.5 text-xs text-suave">
                                    {{ $solicitud->fecha_preferida->format('d/m/Y') }} · {{ ucfirst($solicitud->franja_horaria) }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5">
                                <span class="inline-flex items-center rounded-md border-2 border-tinta px-2.5 py-0.5 text-xs font-extrabold {{ $st['badge'] }}">
                                    {{ $st['label'] }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5">
                                @if ($solicitud->recolector)
                                    <p class="mb-2 text-xs text-suave">
                                        <span class="font-medium text-tinta">Recolector:</span> {{ $solicitud->recolector->name }}
                                        @unless ($solicitud->recolector->activo)
                                            <span class="font-semibold text-red-700">(cuenta desactivada)</span>
                                        @endunless
                                    </p>
                                @endif

                                @php
                                    $enCurso = $solicitud->estado->value === 'en_proceso';
                                    // Para reasignar no se ofrece a quien ya lo tiene.
                                    $candidatos = $enCurso ? $recolectores->where('id', '!=', $solicitud->recolector_id) : $recolectores;
                                @endphp
                                @if ($solicitud->estado->value === 'pendiente' || ($enCurso && $candidatos->isNotEmpty()))
                                    <form
                                        action="{{ route($enCurso ? 'admin.solicitudes.reasignar' : 'admin.solicitudes.asignar', $solicitud) }}"
                                        method="POST"
                                        class="mb-2 flex flex-wrap items-center gap-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select
                                            name="recolector_id"
                                            required
                                            aria-label="Seleccionar recolector"
                                            class="rounded-lg border-2 border-tinta bg-white py-1.5 text-sm font-semibold focus:border-marca focus:ring-lima"
                                        >
                                            <option value="">Elegí recolector</option>
                                            @foreach ($candidatos as $rec)
                                                <option value="{{ $rec->id }}">{{ $rec->name }}</option>
                                            @endforeach
                                        </select>

                                        <button
                                            type="submit"
                                            class="rounded-lg border-2 border-tinta bg-marca px-3 py-1.5 text-sm font-extrabold text-white hover:bg-marca-oscuro"
                                        >
                                            {{ $enCurso ? 'Reasignar' : 'Asignar' }}
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($solicitud->estado->value, ['pendiente', 'en_proceso'], true))
                                    <form
                                        action="{{ route('admin.solicitudes.rechazar', $solicitud) }}"
                                        method="POST"
                                        class="flex flex-wrap items-center gap-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="text"
                                            name="motivo"
                                            required
                                            maxlength="255"
                                            placeholder="Motivo del rechazo"
                                            aria-label="Motivo del rechazo"
                                            class="w-44 rounded-lg border-2 border-tinta bg-white py-1.5 text-sm focus:border-red-500 focus:ring-red-200"
                                        />
                                        <button
                                            type="submit"
                                            class="rounded-lg border-2 border-tinta bg-red-100 px-3 py-1.5 text-sm font-extrabold text-red-800 hover:bg-red-200"
                                        >
                                            Rechazar
                                        </button>
                                    </form>
                                @elseif ($solicitud->estado->value === 'rechazada')
                                    <p class="text-xs text-red-700">Motivo: {{ $solicitud->motivo_rechazo }}</p>
                                @elseif (! $solicitud->recolector)
                                    <p class="text-xs text-suave">Sin acciones</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-suave">
                                No se encontraron solicitudes con los filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $solicitudes->links() }}
    </div>
</div>
@endsection