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
     *   evolucion_mensual: array{labels: list<string>, valores: list<int>}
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
        $filas = $this->materialesRetirados($desde, $hasta)
            ->join('materiales', 'materiales.id', '=', 'solicitud_material.material_id')
            ->join('categorias_residuo', 'categorias_residuo.id', '=', 'materiales.categoria_id')
            ->groupBy('categorias_residuo.id', 'categorias_residuo.nombre')
            ->selectRaw('categorias_residuo.nombre as nombre, SUM(solicitud_material.peso_real_kg) as kg')
            ->orderByDesc('kg')
            ->get();

        return [
            'labels' => $filas->pluck('nombre')->all(),
            'valores' => $filas->map(fn ($f) => round((float) $f->kg, 2))->all(),
        ];
    }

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

        return ['labels' => $labels, 'valores' => $valores];
    }
}