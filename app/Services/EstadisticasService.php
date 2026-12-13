<?php

namespace App\Services;

use App\Enums\EstadoSolicitud;
use App\Models\SolicitudRetiro;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class EstadisticasService
{
    /**
     * @return array{
     *   kpis: array{total_solicitudes:int, completadas:int, kg_reciclados:float, tasa_cumplimiento:float, vecinos_participantes:int},
     *   kg_por_categoria: array{labels: list<string>, valores: list<float>},
     *   por_estado: array{labels: list<string>, valores: list<int>},
     *   evolucion_mensual: array{labels: list<string>, valores: list<int>},
     *   impacto: array{co2_total: float, arboles: float, km_auto: float, por_categoria: list<array<string, mixed>>}
     * }
     */
    public function resumen(?CarbonImmutable $desde = null, ?CarbonImmutable $hasta = null): array
    {
        $total = $this->solicitudes($desde, $hasta)->count();
        $completadas = $this->solicitudes($desde, $hasta)->where('estado', EstadoSolicitud::Completada->value)->count();

        return [
            'kpis' => [
                'total_solicitudes' => $total,
                'completadas' => $completadas,
                'kg_reciclados' => $this->kgReciclados($desde, $hasta),
                'tasa_cumplimiento' => $total > 0 ? round($completadas * 100 / $total, 1) : 0.0,
                'vecinos_participantes' => $this->solicitudes($desde, $hasta)->distinct()->count('vecino_id'),
            ],
            'kg_por_categoria' => $this->kgPorCategoria($desde, $hasta),
            'por_estado' => $this->porEstado($desde, $hasta),
            'evolucion_mensual' => $this->evolucionMensual($hasta),
            'impacto' => $this->impacto($desde, $hasta),
        ];
    }

    /** Solicitudes creadas dentro del período (sin límites si no se elige uno). */
    private function solicitudes(?CarbonImmutable $desde, ?CarbonImmutable $hasta): Builder
    {
        return SolicitudRetiro::query()
            ->when($desde, fn (Builder $q) => $q->where('created_at', '>=', $desde->startOfDay()))
            ->when($hasta, fn (Builder $q) => $q->where('created_at', '<=', $hasta->endOfDay()));
    }

    /** Filas de solicitud_material de las solicitudes completadas del período. */
    private function materialesRetirados(?CarbonImmutable $desde, ?CarbonImmutable $hasta)
    {
        $ids = $this->solicitudes($desde, $hasta)
            ->where('estado', EstadoSolicitud::Completada->value)
            ->select('id')
            ->toBase();

        return DB::table('solicitud_material')->whereIn('solicitud_material.solicitud_id', $ids);
    }

    private function kgReciclados(?CarbonImmutable $desde, ?CarbonImmutable $hasta): float
    {
        return round((float) $this->materialesRetirados($desde, $hasta)->sum('peso_real_kg'), 2);
    }

    /** Kilos reales por categoría, de mayor a menor. */
    private function kgPorCategoria(?CarbonImmutable $desde, ?CarbonImmutable $hasta): array
    {
        $filas = $this->filasPorCategoria($desde, $hasta);

        return [
            'labels' => $filas->pluck('nombre')->all(),
            'valores' => $filas->map(fn ($f) => round((float) $f->kg, 2))->all(),
        ];
    }

    /** Kilos y factor de CO₂ de cada categoría con retiros completados en el período. */
    private function filasPorCategoria(?CarbonImmutable $desde, ?CarbonImmutable $hasta)
    {
        return $this->materialesRetirados($desde, $hasta)
            ->join('materiales', 'materiales.id', '=', 'solicitud_material.material_id')
            ->join('categorias_residuo', 'categorias_residuo.id', '=', 'materiales.categoria_id')
            ->groupBy('categorias_residuo.id', 'categorias_residuo.nombre', 'categorias_residuo.factor_co2_kg')
            ->selectRaw('categorias_residuo.nombre as nombre, categorias_residuo.factor_co2_kg as factor, SUM(solicitud_material.peso_real_kg) as kg')
            ->orderByDesc('kg')
            ->get();
    }

    /**
     * Impacto ambiental: CO₂ evitado = kg reciclados × factor de la categoría.
     * Las categorías sin factor cargado no suman (se cuentan como 0).
     *
     * @return array{co2_total: float, arboles: float, km_auto: float, por_categoria: list<array{nombre: string, kg: float, factor: float|null, co2: float}>}
     */
    public function impacto(?CarbonImmutable $desde = null, ?CarbonImmutable $hasta = null): array
    {
        $porCategoria = $this->filasPorCategoria($desde, $hasta)
            ->map(function ($fila): array {
                $kg = round((float) $fila->kg, 2);
                $factor = $fila->factor !== null ? (float) $fila->factor : null;

                return [
                    'nombre' => $fila->nombre,
                    'kg' => $kg,
                    'factor' => $factor,
                    'co2' => round($kg * ($factor ?? 0), 2),
                ];
            })
            ->sortByDesc('co2')
            ->values()
            ->all();

        $co2 = round(array_sum(array_column($porCategoria, 'co2')), 2);

        return [
            'co2_total' => $co2,
            'arboles' => round($co2 / self::CO2_ARBOL_ANIO_KG, 1),
            'km_auto' => round($co2 / self::CO2_AUTO_KM_KG),
            'por_categoria' => $porCategoria,
        ];
    }

    /**
     * Equivalencias aproximadas, solo para que el número se entienda:
     *  - un árbol adulto absorbe ~22 kg de CO₂ por año;
     *  - un auto mediano emite ~0,12 kg de CO₂ por km.
     */
    public const CO2_ARBOL_ANIO_KG = 22.0;

    public const CO2_AUTO_KM_KG = 0.12;

    /** Cantidad de solicitudes en cada estado, incluidos los que están en cero. */
    private function porEstado(?CarbonImmutable $desde, ?CarbonImmutable $hasta): array
    {
        $cantidades = $this->solicitudes($desde, $hasta)
            ->selectRaw('estado, COUNT(*) as cantidad')
            ->groupBy('estado')
            ->pluck('cantidad', 'estado');

        $estados = EstadoSolicitud::cases();

        return [
            'labels' => array_map(fn (EstadoSolicitud $e) => $e->etiqueta(), $estados),
            'valores' => array_map(fn (EstadoSolicitud $e) => (int) ($cantidades[$e->value] ?? 0), $estados),
        ];
    }

    /** Retiros completados en cada uno de los últimos 6 meses (hasta el fin del período). */
    private function evolucionMensual(?CarbonImmutable $hasta): array
    {
        $fin = ($hasta ?? CarbonImmutable::now())->endOfMonth();
        $inicio = $fin->subMonthsNoOverflow(5)->startOfMonth();

        $porMes = SolicitudRetiro::query()
            ->where('estado', EstadoSolicitud::Completada->value)
            ->whereBetween('completada_at', [$inicio, $fin])
            ->pluck('completada_at')
            ->countBy(fn ($fecha) => $fecha->format('Y-m'));

        $meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $labels = [];
        $valores = [];

        for ($mes = $inicio; $mes <= $fin; $mes = $mes->addMonthNoOverflow()) {
            $labels[] = $meses[$mes->month - 1];
            $valores[] = (int) ($porMes[$mes->format('Y-m')] ?? 0);
        }

        // "rango" dice en palabras qué meses abarca (ej. "Jul 2026 a Dic 2026"): el gráfico no
        // usa el "Desde" del filtro, siempre muestra 6 meses para que se vea la tendencia.
        $rango = $meses[$inicio->month - 1].' '.$inicio->year.' a '.$meses[$fin->month - 1].' '.$fin->year;

        return ['labels' => $labels, 'valores' => $valores, 'rango' => $rango];
    }
}
