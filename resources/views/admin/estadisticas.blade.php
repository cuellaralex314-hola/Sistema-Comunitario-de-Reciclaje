@extends('layouts.app')

@section('title', 'Estadísticas de reciclaje')

@section('content')
<div class="mx-auto max-w-7xl py-4">
    @include('admin.partials.menu')

    {{-- Encabezado --}}
    <div class="mb-8">
        <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Administración · Reportes</p>
        <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Panel de Estadísticas de Reciclaje</h1>
        <p class="mt-3 text-lg text-suave">
            Visualizá el volumen de materiales recuperados, el estado de las solicitudes y la evolución mensual en Formosa.
        </p>
    </div>

    {{-- Filtro por período --}}
    <form method="GET" action="{{ route('admin.estadisticas') }}" class="cartel mb-8 flex flex-wrap items-end gap-4 p-5">
        <div>
            <label for="desde" class="etiqueta">Desde</label>
            <input type="date" id="desde" name="desde" value="{{ old('desde', $filtros['desde']) }}" class="campo">
            @error('desde')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="hasta" class="etiqueta">Hasta</label>
            <input type="date" id="hasta" name="hasta" value="{{ old('hasta', $filtros['hasta']) }}" class="campo">
            @error('hasta')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro text-sm">Filtrar</button>
        <a href="{{ route('admin.estadisticas') }}" class="btn-cartel bg-white text-sm">Limpiar</a>

        {{-- Las descargas respetan el período aplicado --}}
        @php($periodo = array_filter($filtros))
        <div class="ml-auto flex flex-wrap gap-2">
            <a href="{{ route('admin.estadisticas.csv', $periodo) }}" class="btn-cartel bg-lima text-sm">Exportar CSV</a>
            <a href="{{ route('admin.estadisticas.pdf', $periodo) }}" class="btn-cartel bg-white text-sm">Descargar PDF</a>
        </div>
    </form>

    {{-- Tarjetas KPI superiores --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl border-2 border-tinta p-5 shadow-cartel">
            <p class="text-xs font-medium uppercase tracking-wider text-suave">Solicitudes Totales</p>
            <p class="mt-2 text-3xl font-black tracking-tight text-tinta">{{ $kpis['total_solicitudes'] }}</p>
            <p class="mt-1 text-xs text-suave">Registradas en la plataforma</p>
        </div>

        <div class="bg-white rounded-2xl border-2 border-tinta p-5 shadow-cartel">
            <p class="text-xs font-medium uppercase tracking-wider text-suave">Retiros Completados</p>
            <p class="mt-2 text-3xl font-black tracking-tight text-marca-oscuro">{{ $kpis['completadas'] }}</p>
            <p class="mt-1 text-xs text-marca-oscuro">Material entregado a puntos verdes</p>
        </div>

        <div class="bg-white rounded-2xl border-2 border-tinta p-5 shadow-cartel">
            <p class="text-xs font-medium uppercase tracking-wider text-suave">Material Recuperado</p>
            <p class="mt-2 text-3xl font-black tracking-tight text-blue-600">{{ number_format($kpis['kg_reciclados'], 1, ',', '.') }} kg</p>
            <p class="mt-1 text-xs text-suave">Suma del peso real retirado</p>
        </div>

        <div class="bg-white rounded-2xl border-2 border-tinta p-5 shadow-cartel">
            <p class="text-xs font-medium uppercase tracking-wider text-suave">Tasa de Cumplimiento</p>
            <p class="mt-2 text-3xl font-black tracking-tight text-amber-600">{{ number_format($kpis['tasa_cumplimiento'], 1, ',', '.') }}%</p>
            <p class="mt-1 text-xs text-suave">Retiros finalizados sobre total</p>
        </div>
    </div>

    {{-- Impacto ambiental: CO₂ evitado según el factor de cada categoría --}}
    <section class="mb-8 rounded-2xl border-2 border-tinta bg-marca p-6 text-white shadow-cartel" aria-labelledby="titulo-impacto">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold tracking-widest text-lima uppercase">Impacto ambiental</p>
                <h2 id="titulo-impacto" class="mt-1 text-4xl font-black tracking-tight">
                    {{ number_format($impacto['co2_total'], 1, ',', '.') }} kg de CO₂ evitados
                </h2>
                <p class="mt-1 text-sm text-white/80">Kilos reciclados × factor de CO₂ de cada categoría.</p>
                <p class="mt-1 text-sm font-bold text-lima">Estimación orientativa con factores promedio, no una medición.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <div class="rounded-xl border-2 border-tinta bg-lima px-4 py-3 text-tinta">
                    <p class="text-2xl font-black">≈ {{ number_format($impacto['arboles'], 1, ',', '.') }}</p>
                    <p class="text-xs font-bold">árboles absorbiendo CO₂ un año</p>
                </div>
                <div class="rounded-xl border-2 border-tinta bg-white px-4 py-3 text-tinta">
                    <p class="text-2xl font-black">≈ {{ number_format($impacto['km_auto'], 0, ',', '.') }} km</p>
                    <p class="text-xs font-bold">que un auto no recorrió</p>
                </div>
            </div>
        </div>

        @php($maxCo2 = max(array_column($impacto['por_categoria'], 'co2') ?: [0]))
        @if ($maxCo2 > 0)
            <ul class="mt-6 space-y-2">
                @foreach ($impacto['por_categoria'] as $fila)
                    @continue($fila['co2'] <= 0)
                    <li class="grid grid-cols-[minmax(0,10rem)_1fr_auto] items-center gap-3 text-sm">
                        <span class="truncate font-bold" title="{{ $fila['nombre'] }}">{{ $fila['nombre'] }}</span>
                        <span class="h-3 overflow-hidden rounded-full bg-white/20">
                            <span class="block h-full rounded-full bg-lima" style="width: {{ round($fila['co2'] * 100 / $maxCo2, 1) }}%"></span>
                        </span>
                        <span class="font-extrabold tabular-nums">{{ number_format($fila['co2'], 1, ',', '.') }} kg</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="mt-6 text-sm text-white/80">Todavía no hay retiros completados en categorías con factor de CO₂ cargado.</p>
        @endif
    </section>

    {{-- Fila principal de gráficos (Barras + Dona) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        {{-- Gráfico 1: Kilos por categoría --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border-2 border-tinta p-6 shadow-cartel">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-semibold text-tinta">Kilos Reciclados por Categoría</h2>
                    <p class="text-xs text-suave">Peso real de los retiros completados, en kg</p>
                </div>
            </div>
            <div class="relative h-72">
                <canvas id="chartMateriales" aria-label="Gráfico de barras de kilos reciclados por categoría" role="img"></canvas>
            </div>
        </div>

        {{-- Gráfico 2: Distribución por Estado --}}
        <div class="bg-white rounded-2xl border-2 border-tinta p-6 shadow-cartel">
            <div class="mb-4">
                <h2 class="text-base font-semibold text-tinta">Estado de Solicitudes</h2>
                <p class="text-xs text-suave">Proporción operativa actual</p>
            </div>
            <div class="relative h-72 flex items-center justify-center">
                <canvas id="chartEstados" aria-label="Gráfico circular de distribución por estado" role="img"></canvas>
            </div>
        </div>
    </div>

    {{-- Fila inferior: Evolución Mensual --}}
    <div class="bg-white rounded-2xl border-2 border-tinta p-6 shadow-cartel">
        <div class="mb-4">
            <h2 class="text-base font-semibold text-tinta">Evolución Mensual de Retiros Completados</h2>
            <p class="text-xs text-suave">{{ $evolucionMensual['rango'] }}: siempre muestra 6 meses hasta el fin del período, para ver la tendencia (no lo recorta el «Desde»).</p>
        </div>
        <div class="relative h-64">
            <canvas id="chartEvolucion" aria-label="Gráfico de líneas de evolución mensual de retiros" role="img"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const datosMateriales = @json($porMaterial);
        const datosEstados = @json($porEstado);
        const datosEvolucion = @json($evolucionMensual);

        new Chart(document.getElementById('chartMateriales'), {
            type: 'bar',
            data: {
                labels: datosMateriales.labels,
                datasets: [{
                    label: 'Kilos reciclados',
                    data: datosMateriales.valores,
                    backgroundColor: [
                        '#10b981',
                        '#34d399',
                        '#059669',
                        '#3b82f6',
                        '#f59e0b',
                        '#8b5cf6'
                    ],
                    borderRadius: 8,
                    maxBarThickness: 44
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(16, 35, 26, 0.08)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        new Chart(document.getElementById('chartEstados'), {
            type: 'doughnut',
            data: {
                labels: datosEstados.labels,
                datasets: [{
                    data: datosEstados.valores,
                    backgroundColor: [
                        // Mismo orden que EstadoSolicitud::cases()
                        '#f59e0b', // Pendiente
                        '#3b82f6', // En proceso
                        '#10b981', // Completada
                        '#9ca3af', // Cancelada
                        '#ef4444'  // Rechazada
                    ],
                    borderWidth: 2,
                    borderColor: '#10231a'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 14,
                            font: { size: 12 }
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('chartEvolucion'), {
            type: 'line',
            data: {
                labels: datosEvolucion.labels,
                datasets: [{
                    label: 'Retiros completados',
                    data: datosEvolucion.valores,
                    borderColor: '#17803d',
                    backgroundColor: 'rgba(216, 242, 107, 0.45)',
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#059669',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: 'rgba(16, 35, 26, 0.08)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
    </script>
@endpush
