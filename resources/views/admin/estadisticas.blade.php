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
            <p class="text-xs text-suave">Seis meses, hasta el fin del período elegido</p>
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
