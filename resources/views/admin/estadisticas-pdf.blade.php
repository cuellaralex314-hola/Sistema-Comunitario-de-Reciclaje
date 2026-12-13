{{-- Reporte PDF de estadísticas (dompdf). Solo CSS simple: dompdf no ejecuta JS ni soporta flex/grid. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas de reciclaje</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #10231a; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        h2 { font-size: 13px; margin: 22px 0 8px; padding-bottom: 4px; border-bottom: 2px solid #10231a; }
        .muted { color: #5b6b62; }
        .kpis { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin: 0 -6px; }
        .kpis td { border: 2px solid #10231a; border-radius: 8px; padding: 8px; width: 20%; vertical-align: top; }
        .kpis .valor { font-size: 17px; font-weight: bold; margin-top: 3px; }
        .impacto { background: #17803d; color: #fff; border: 2px solid #10231a; border-radius: 8px; padding: 12px; }
        .impacto .grande { font-size: 22px; font-weight: bold; }
        .impacto .eq { color: #D8F26B; font-weight: bold; }
        table.datos { width: 100%; border-collapse: collapse; }
        table.datos th, table.datos td { padding: 5px 6px; border-bottom: 1px solid #d6dcd8; text-align: left; }
        table.datos th { background: #F4F8EF; font-size: 10px; text-transform: uppercase; }
        .num { text-align: right !important; white-space: nowrap; }
        .barra-fondo { background: #e8ede9; height: 9px; width: 100%; border-radius: 5px; }
        .barra { background: #17803d; height: 9px; border-radius: 5px; }
        .barra.lima { background: #9cc12a; }
        .pie { margin-top: 24px; font-size: 9px; color: #5b6b62; }
    </style>
</head>
<body>
    @php
        $fmt = fn ($n, $d = 1) => number_format((float) $n, $d, ',', '.');
        $kpis = $datos['kpis'];
        $impacto = $datos['impacto'];
        $maxKg = max($datos['kg_por_categoria']['valores'] ?: [0]);
        $maxCo2 = max(array_column($impacto['por_categoria'], 'co2') ?: [0]);
        $maxMes = max($datos['evolucion_mensual']['valores'] ?: [0]);
    @endphp

    <h1>Estadísticas de reciclaje — BarrioVerde</h1>
    <p class="muted">{{ $periodo }} · Generado el {{ $generado }}</p>

    <h2>Indicadores</h2>
    <table class="kpis">
        <tr>
            <td><div class="muted">Solicitudes totales</div><div class="valor">{{ $kpis['total_solicitudes'] }}</div></td>
            <td><div class="muted">Retiros completados</div><div class="valor">{{ $kpis['completadas'] }}</div></td>
            <td><div class="muted">Material recuperado</div><div class="valor">{{ $fmt($kpis['kg_reciclados']) }} kg</div></td>
            <td><div class="muted">Cumplimiento</div><div class="valor">{{ $fmt($kpis['tasa_cumplimiento']) }}%</div></td>
            <td><div class="muted">Vecinos participantes</div><div class="valor">{{ $kpis['vecinos_participantes'] }}</div></td>
        </tr>
    </table>

    <h2>Impacto ambiental</h2>
    <div class="impacto">
        <div class="grande">{{ $fmt($impacto['co2_total']) }} kg de CO₂ evitados</div>
        <div style="margin-top: 4px;">
            Equivale a <span class="eq">≈ {{ $fmt($impacto['arboles']) }} árboles</span> absorbiendo CO₂ durante un año
            o a <span class="eq">≈ {{ $fmt($impacto['km_auto'], 0) }} km</span> que un auto no recorrió.
        </div>
        <div style="margin-top: 6px; font-size: 10px;">Estimación orientativa calculada con factores promedio por categoría; no es una medición ambiental.</div>
    </div>

    @if ($impacto['por_categoria'] !== [])
        <table class="datos" style="margin-top: 10px;">
            <thead>
                <tr>
                    <th>Categoría</th>
                    <th class="num">Kg</th>
                    <th class="num">Factor</th>
                    <th class="num">CO₂ evitado</th>
                    <th style="width: 32%;"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($impacto['por_categoria'] as $fila)
                    <tr>
                        <td>{{ $fila['nombre'] }}</td>
                        <td class="num">{{ $fmt($fila['kg']) }}</td>
                        <td class="num">{{ $fila['factor'] !== null ? $fmt($fila['factor'], 2) : '—' }}</td>
                        <td class="num">{{ $fmt($fila['co2']) }} kg</td>
                        <td>
                            <div class="barra-fondo"><div class="barra lima" style="width: {{ $maxCo2 > 0 ? round($fila['co2'] * 100 / $maxCo2, 1) : 0 }}%;"></div></div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Kilos reciclados por categoría</h2>
    @if ($datos['kg_por_categoria']['labels'] === [])
        <p class="muted">No hay retiros completados en el período.</p>
    @else
        <table class="datos">
            @foreach ($datos['kg_por_categoria']['labels'] as $i => $nombre)
                @php($kg = $datos['kg_por_categoria']['valores'][$i])
                <tr>
                    <td style="width: 32%;">{{ $nombre }}</td>
                    <td><div class="barra-fondo"><div class="barra" style="width: {{ $maxKg > 0 ? round($kg * 100 / $maxKg, 1) : 0 }}%;"></div></div></td>
                    <td class="num" style="width: 15%;">{{ $fmt($kg) }} kg</td>
                </tr>
            @endforeach
        </table>
    @endif

    <h2>Solicitudes por estado</h2>
    <table class="datos">
        @foreach ($datos['por_estado']['labels'] as $i => $estado)
            <tr>
                <td>{{ $estado }}</td>
                <td class="num">{{ $datos['por_estado']['valores'][$i] }}</td>
            </tr>
        @endforeach
    </table>

    <h2>Retiros completados por mes ({{ $datos['evolucion_mensual']['rango'] }})</h2>
    <p style="margin: 0 0 6px; font-size: 10px; color: #555;">Siempre 6 meses hasta el fin del período, para ver la tendencia.</p>
    <table class="datos">
        @foreach ($datos['evolucion_mensual']['labels'] as $i => $mes)
            @php($cantidad = $datos['evolucion_mensual']['valores'][$i])
            <tr>
                <td style="width: 15%;">{{ $mes }}</td>
                <td><div class="barra-fondo"><div class="barra" style="width: {{ $maxMes > 0 ? round($cantidad * 100 / $maxMes, 1) : 0 }}%;"></div></div></td>
                <td class="num" style="width: 10%;">{{ $cantidad }}</td>
            </tr>
        @endforeach
    </table>

    <p class="pie">
        CO₂ evitado = kg reciclados × factor de la categoría (editable en Administración › Categorías).
        Equivalencias aproximadas: un árbol absorbe ~{{ $fmt(\App\Services\EstadisticasService::CO2_ARBOL_ANIO_KG, 0) }} kg de CO₂ por año;
        un auto mediano emite ~{{ $fmt(\App\Services\EstadisticasService::CO2_AUTO_KM_KG, 2) }} kg de CO₂ por km.
    </p>
</body>
</html>
