@extends('layouts.app')

@section('title', 'Administración de Solicitudes de Retiro — BarrioVerde')

@section('content')
@php
    // Datos reales desde Admin\SolicitudController@index:
    // $solicitudes (paginadas), $totales [estado => cantidad], $recolectores, $estadoFiltro, $buscar.
    $estilosEstado = [
        'pendiente'  => ['label' => 'Pendiente',  'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
        'en_proceso' => ['label' => 'Asignada',   'badge' => 'bg-blue-50 text-blue-700 border-blue-200'],
        'completada' => ['label' => 'Completada', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'cancelada'  => ['label' => 'Cancelada',  'badge' => 'bg-gray-100 text-gray-600 border-gray-200'],
        'rechazada'  => ['label' => 'Rechazada',  'badge' => 'bg-red-50 text-red-700 border-red-200'],
    ];
@endphp

<div class="mx-auto max-w-7xl px-4 py-8">
    {{-- Encabezado --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">
                Administración
            </span>
            <h1 class="mt-2 text-2xl font-bold text-gray-800">Gestión de Solicitudes de Retiro</h1>
            <p class="text-sm text-gray-500">
                Revisá las solicitudes entrantes, asigná recolectores y actualizá el estado de cada retiro.
            </p>
        </div>

    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (session('status'))
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Resumen rápido --}}
    <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-gray-500">Total</p>
            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $totales->sum() }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-amber-700">Pendientes</p>
            <p class="mt-1 text-2xl font-bold text-amber-700">
                {{ $totales['pendiente'] ?? 0 }}
            </p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-blue-700">Asignadas</p>
            <p class="mt-1 text-2xl font-bold text-blue-700">
                {{ $totales['en_proceso'] ?? 0 }}
            </p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-emerald-700">Completadas</p>
            <p class="mt-1 text-2xl font-bold text-emerald-700">
                {{ $totales['completada'] ?? 0 }}
            </p>
        </div>
    </div>

    {{-- Filtros y búsqueda --}}
    <form method="GET" action="{{ route('admin.solicitudes.index') }}" class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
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
                    class="rounded-full border px-3 py-1.5 text-xs font-medium transition {{ $estadoFiltro === $key
                        ? 'border-emerald-600 bg-emerald-600 text-white'
                        : 'border-gray-200 bg-gray-50 text-gray-600 hover:border-emerald-300 hover:text-emerald-700' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="flex w-full items-center gap-2 sm:w-auto">
            <input
                type="text"
                name="q"
                value="{{ $buscar }}"
                placeholder="Buscar N.º, vecino, barrio o calle..."
                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:w-64"
            />
            <button
                type="submit"
                class="rounded-lg bg-gray-800 px-3.5 py-2 text-xs font-semibold text-white hover:bg-gray-900"
            >
                Buscar
            </button>
            @if ($buscar !== '' || $estadoFiltro !== 'todas')
                <a
                    href="{{ route('admin.solicitudes.index') }}"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50"
                >
                    Limpiar
                </a>
            @endif
        </div>
    </form>

    {{-- Tabla administrativa --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Solicitud</th>
                        <th class="px-4 py-3">Vecino y dirección</th>
                        <th class="px-4 py-3">Materiales y turno</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Recolector / Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($solicitudes as $solicitud)
                        @php
                            $st = $estilosEstado[$solicitud->estado->value] ?? $estilosEstado['pendiente'];
                        @endphp
                        <tr class="align-top hover:bg-gray-50/70">
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <p class="font-mono text-xs font-bold text-gray-800">
                                    SOL-{{ str_pad($solicitud->id, 4, '0', STR_PAD_LEFT) }}
                                </p>
                                <p class="mt-0.5 text-xs text-gray-400">{{ $solicitud->created_at->format('d/m/Y') }}</p>
                            </td>

                            <td class="px-4 py-3.5">
                                <p class="font-medium text-gray-800">{{ $solicitud->vecino?->name }} {{ $solicitud->vecino?->apellido }}</p>
                                <p class="text-xs text-gray-600">{{ $solicitud->direccion }}</p>
                                <p class="text-xs text-gray-400">{{ $solicitud->barrio?->nombre ?? 'Sin barrio' }} · {{ $solicitud->telefono_contacto }}</p>
                            </td>

                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($solicitud->materiales as $mat)
                                        <span class="rounded bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">
                                            {{ $mat->categoria?->nombre ?? 'Material' }}
                                            @if ($mat->pivot->peso_real_kg !== null)
                                                · {{ $mat->pivot->peso_real_kg }} kg
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                                <p class="mt-1.5 text-xs text-gray-500">
                                    {{ $solicitud->fecha_preferida->format('d/m/Y') }} · {{ ucfirst($solicitud->franja_horaria) }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $st['badge'] }}">
                                    {{ $st['label'] }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5">
                                @if ($solicitud->recolector)
                                    <p class="mb-2 text-xs text-gray-600">
                                        <span class="font-medium text-gray-700">Recolector:</span> {{ $solicitud->recolector->name }}
                                    </p>
                                @endif

                                @if ($solicitud->estado->value === 'pendiente')
                                    <form
                                        action="{{ route('admin.solicitudes.asignar', $solicitud) }}"
                                        method="POST"
                                        class="mb-2 flex flex-wrap items-center gap-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select
                                            name="recolector_id"
                                            required
                                            aria-label="Seleccionar recolector"
                                            class="rounded-lg border-gray-300 py-1.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                        >
                                            <option value="">Elegí recolector</option>
                                            @foreach ($recolectores as $rec)
                                                <option value="{{ $rec->id }}">{{ $rec->name }}</option>
                                            @endforeach
                                        </select>

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700"
                                        >
                                            Asignar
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
                                            class="w-40 rounded-lg border-gray-300 py-1.5 text-xs shadow-sm focus:border-red-400 focus:ring-red-400"
                                        />
                                        <button
                                            type="submit"
                                            class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100"
                                        >
                                            Rechazar
                                        </button>
                                    </form>
                                @elseif ($solicitud->estado->value === 'rechazada')
                                    <p class="text-xs text-red-700">Motivo: {{ $solicitud->motivo_rechazo }}</p>
                                @elseif (! $solicitud->recolector)
                                    <p class="text-xs text-gray-400">Sin acciones</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-gray-500">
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