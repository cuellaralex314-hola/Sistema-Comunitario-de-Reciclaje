@extends('layouts.app')

@section('title', 'Mis Solicitudes de Retiro — BarrioVerde')

@section('content')
@php
    // Datos reales: $solicitudes (paginadas) y $estadoFiltro vienen de Vecino\SolicitudController.
    $estilosEstado = [
        'pendiente'  => ['label' => 'Pendiente',  'badge' => 'bg-amber-200', 'etapa' => 1],
        'en_proceso' => ['label' => 'Asignada',   'badge' => 'bg-sky-200',   'etapa' => 2],
        'completada' => ['label' => 'Completada', 'badge' => 'bg-lima',     'etapa' => 3],
        'cancelada'  => ['label' => 'Cancelada',  'badge' => 'bg-papel',    'etapa' => 0],
        'rechazada'  => ['label' => 'Rechazada',  'badge' => 'bg-red-200',   'etapa' => 0],
    ];
    $filtros = [
        'todas'      => 'Todas',
        'pendiente'  => 'Pendientes',
        'en_proceso' => 'Asignadas',
        'completada' => 'Completadas',
        'cancelada'  => 'Canceladas',
        'rechazada'  => 'Rechazadas',
    ];
@endphp

<div class="mx-auto max-w-6xl space-y-8 py-4">
    {{-- Encabezado: el único botón para crear una solicitud --}}
    <div class="flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Solicitudes y retiros</p>
            <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Mis solicitudes</h1>
            <p class="mt-3 text-lg text-suave">Seguí el estado de tus pedidos y los turnos asignados.</p>
        </div>
        <a href="{{ route('solicitudes.create') }}" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro">+ Nueva solicitud de retiro</a>
    </div>

    @if ($errors->has('solicitud'))
        <div role="alert" class="rounded-xl border-2 border-tinta bg-red-200 p-4 font-semibold shadow-cartel-sm">
            {{ $errors->first('solicitud') }}
        </div>
    @endif

    {{-- Filtros por estado --}}
    <nav aria-label="Filtrar por estado" class="flex flex-wrap gap-2">
        @foreach ($filtros as $clave => $texto)
            <a href="{{ route('solicitudes.index', $clave === 'todas' ? [] : ['estado' => $clave]) }}"
                @if ($estadoFiltro === $clave) aria-current="page" @endif
                @class([
                    'inline-flex min-h-11 items-center rounded-xl border-2 border-tinta px-4 text-sm font-extrabold transition',
                    'bg-tinta text-lima' => $estadoFiltro === $clave,
                    'bg-white hover:-translate-y-0.5 hover:shadow-cartel-sm' => $estadoFiltro !== $clave,
                ])>{{ $texto }}</a>
        @endforeach
    </nav>

    {{-- Listado --}}
    @if ($solicitudes->isEmpty())
        <div class="rounded-[22px] border-2 border-dashed border-tinta bg-white p-12 text-center">
            @if ($estadoFiltro === 'todas')
                <h2 class="text-2xl font-black tracking-tight">Todavía no pediste ningún retiro</h2>
                <p class="mt-2 text-suave">Usá el botón «Nueva solicitud de retiro» para coordinar la recolección de tus reciclables.</p>
            @else
                <h2 class="text-2xl font-black tracking-tight">No hay solicitudes en «{{ $filtros[$estadoFiltro] ?? $estadoFiltro }}»</h2>
                <a href="{{ route('solicitudes.index') }}" class="mt-3 inline-block font-extrabold underline underline-offset-4 hover:text-marca">Ver todas</a>
            @endif
        </div>
    @else
        <div class="space-y-5">
            @foreach ($solicitudes as $solicitud)
                @php
                    $infoEstado = $estilosEstado[$solicitud->estado->value] ?? $estilosEstado['pendiente'];
                @endphp

                <article class="cartel p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-3">
                                <h2 class="text-xl font-black">SOL-{{ str_pad($solicitud->id, 4, '0', STR_PAD_LEFT) }}</h2>
                                <span class="rounded-lg border-2 border-tinta px-2.5 py-0.5 text-sm font-extrabold {{ $infoEstado['badge'] }}">{{ $infoEstado['label'] }}</span>
                                <span class="text-sm text-suave">Solicitado el {{ $solicitud->created_at->format('d/m/Y') }}</span>
                            </div>
                            <p class="font-semibold">
                                {{ $solicitud->direccion }}@if ($solicitud->barrio) · <span class="text-suave">{{ $solicitud->barrio->nombre }}</span>@endif
                            </p>
                        </div>
                        <div class="rounded-xl bg-papel px-4 py-2 text-sm">
                            <p><span class="font-bold">Fecha preferida:</span> {{ $solicitud->fecha_preferida->format('d/m/Y') }}</p>
                            <p><span class="font-bold">Franja:</span> {{ ucfirst($solicitud->franja_horaria) }}</p>
                        </div>
                    </div>

                    {{-- Barra de avance: Pendiente → Asignada → Completada --}}
                    @if ($infoEstado['etapa'] > 0)
                        <div class="mt-5 flex gap-1.5" aria-hidden="true">
                            @for ($i = 1; $i <= 3; $i++)
                                <span @class(['h-2.5 flex-1 rounded-full border-2 border-tinta', 'bg-marca' => $i <= $infoEstado['etapa'], 'bg-white' => $i > $infoEstado['etapa']])></span>
                            @endfor
                        </div>
                    @endif

                    {{-- Materiales --}}
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($solicitud->materiales as $mat)
                            <span class="rounded-lg border-2 border-tinta bg-white px-2.5 py-1 text-sm font-semibold">
                                {{ $mat->categoria?->nombre ?? 'Material' }}: {{ $mat->descripcion }}
                                @if ($mat->pivot->peso_real_kg !== null)
                                    · <strong>{{ $mat->pivot->peso_real_kg }} kg</strong>
                                @endif
                            </span>
                        @endforeach
                    </div>

                    {{-- Pie: recolector, observaciones y acciones --}}
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t-2 border-dashed border-tinta/25 pt-4 text-sm">
                        <div class="space-y-1">
                            @if ($solicitud->recolector)
                                <p><span class="font-bold">Recolector asignado:</span> {{ $solicitud->recolector->name }}</p>
                            @elseif ($solicitud->estado->value === 'rechazada')
                                <p class="font-semibold text-red-700">Motivo del rechazo: {{ $solicitud->motivo_rechazo }}</p>
                            @elseif ($solicitud->estado->value === 'cancelada')
                                <p class="text-suave">Cancelaste esta solicitud.</p>
                            @else
                                <p class="font-semibold text-amber-800">Aguardando asignación de recolector</p>
                            @endif

                            @if (! empty($solicitud->observaciones))
                                <p class="text-suave">{{ $solicitud->observaciones }}</p>
                            @endif
                        </div>

                        @if ($solicitud->estado->value === 'pendiente' && auth()->user()->can('cancelar', $solicitud))
                            <form action="{{ route('solicitudes.cancelar', $solicitud) }}" method="POST"
                                onsubmit="return confirm('¿Cancelar la solicitud? Tus materiales vuelven a quedar disponibles.')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-cartel bg-red-100 py-1.5 text-sm text-red-800">Cancelar solicitud</button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div>{{ $solicitudes->links() }}</div>
    @endif
</div>
@endsection
