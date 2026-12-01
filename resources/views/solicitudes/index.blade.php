@extends('layouts.app')

@section('title', 'Mis Solicitudes de Retiro — BarrioVerde')

@section('content')
@php
    // Datos reales: $solicitudes (paginadas) y $estadoFiltro vienen de Vecino\SolicitudController.
    $estilosEstado = [
        'pendiente'  => ['label' => 'Pendiente',  'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
        'en_proceso' => ['label' => 'Asignada',   'badge' => 'bg-blue-50 text-blue-700 border-blue-200'],
        'completada' => ['label' => 'Completada', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'cancelada'  => ['label' => 'Cancelada',  'badge' => 'bg-gray-100 text-gray-600 border-gray-200'],
        'rechazada'  => ['label' => 'Rechazada',  'badge' => 'bg-red-50 text-red-700 border-red-200'],
    ];
@endphp

<div class="mx-auto max-w-6xl px-4 py-8">
    {{-- Encabezado --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                Solicitudes y retiros
            </span>
            <h1 class="mt-2 text-2xl font-bold text-gray-800">Solicitudes</h1>
            <p class="text-sm text-gray-500">
                Seguí el estado de tus pedidos de recolección y revisá los turnos asignados.
            </p>
        </div>

        <a
            href="{{ route('solicitudes.create') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700"
        >
            <span>+ Nueva solicitud de retiro</span>
        </a>
    </div>

    @if ($errors->has('solicitud'))
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ $errors->first('solicitud') }}
        </div>
    @endif

    @if (session('status'))
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Filtros por estado --}}
    <div class="mb-6 flex flex-wrap items-center gap-2">
        @php
            $filtros = [
                'todas'      => 'Todas',
                'pendiente'  => 'Pendientes',
                'en_proceso' => 'Asignadas',
                'completada' => 'Completadas',
                'cancelada'  => 'Canceladas',
                'rechazada'  => 'Rechazadas',
            ];
        @endphp

        @foreach ($filtros as $clave => $texto)
            <a
                href="{{ route('solicitudes.index', $clave === 'todas' ? [] : ['estado' => $clave]) }}"
                class="rounded-full border px-3.5 py-1.5 text-xs font-medium transition {{ $estadoFiltro === $clave
                    ? 'border-emerald-600 bg-emerald-600 text-white'
                    : 'border-gray-200 bg-white text-gray-600 hover:border-emerald-300 hover:text-emerald-700' }}"
            >
                {{ $texto }}
            </a>
        @endforeach
    </div>

    {{-- Listado de solicitudes --}}
    @if ($solicitudes->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center">
            <h2 class="text-base font-semibold text-gray-800">No tenés solicitudes en esta categoría</h2>
            <p class="mt-1 text-sm text-gray-500">
                Creá una nueva solicitud de retiro para coordinar la recolección de tus reciclables.
            </p>
            <a
                href="{{ route('solicitudes.create') }}"
                class="mt-4 inline-flex items-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700"
            >
                Solicitar retiro
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($solicitudes as $solicitud)
                @php
                    $infoEstado = $estilosEstado[$solicitud->estado->value] ?? $estilosEstado['pendiente'];
                @endphp

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-emerald-200">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="font-mono text-sm font-bold text-gray-800">
                                    SOL-{{ str_pad($solicitud->id, 4, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $infoEstado['badge'] }}">
                                    {{ $infoEstado['label'] }}
                                </span>
                                <span class="text-xs text-gray-400">
                                    Solicitado el {{ $solicitud->created_at->format('d/m/Y') }}
                                </span>
                            </div>

                            <p class="text-sm font-medium text-gray-800">
                                {{ $solicitud->direccion }}@if ($solicitud->barrio) · <span class="text-gray-500">{{ $solicitud->barrio->nombre }}</span>@endif
                            </p>
                        </div>

                        <div class="text-right text-xs text-gray-500">
                            <p><span class="font-medium text-gray-700">Fecha preferida:</span> {{ $solicitud->fecha_preferida->format('d/m/Y') }}</p>
                            <p class="mt-0.5"><span class="font-medium text-gray-700">Franja:</span> {{ ucfirst($solicitud->franja_horaria) }}</p>
                        </div>
                    </div>

                    {{-- Materiales --}}
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach ($solicitud->materiales as $mat)
                            <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                {{ $mat->categoria?->nombre ?? 'Material' }}: {{ $mat->descripcion }}
                                @if ($mat->pivot->peso_real_kg !== null)
                                    · {{ $mat->pivot->peso_real_kg }} kg
                                @endif
                            </span>
                        @endforeach
                    </div>

                    {{-- Pie de tarjeta: recolector, observaciones y acciones --}}
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-3 text-xs">
                        <div class="space-y-0.5 text-gray-500">
                            @if ($solicitud->recolector)
                                <p>
                                    <span class="font-medium text-gray-700">Recolector asignado:</span>
                                    {{ $solicitud->recolector->name }}
                                </p>
                            @elseif ($solicitud->estado->value === 'rechazada')
                                <p class="text-red-700">Motivo del rechazo: {{ $solicitud->motivo_rechazo }}</p>
                            @elseif ($solicitud->estado->value === 'cancelada')
                                <p>Cancelaste esta solicitud.</p>
                            @else
                                <p class="text-amber-700">Aguardando asignación de recolector</p>
                            @endif

                            @if (!empty($solicitud->observaciones))
                                <p class="text-gray-400">{{ $solicitud->observaciones }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            @if ($solicitud->estado->value === 'pendiente' && auth()->user()->can('cancelar', $solicitud))
                                <form action="{{ route('solicitudes.cancelar', $solicitud) }}" method="POST"
                                    onsubmit="return confirm('¿Cancelar la solicitud? Tus materiales vuelven a quedar disponibles.')">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 font-medium text-red-700 hover:bg-red-100"
                                    >
                                        Cancelar solicitud
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $solicitudes->links() }}
        </div>
    @endif
</div>
@endsection