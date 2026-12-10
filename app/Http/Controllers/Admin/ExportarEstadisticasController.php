<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EstadisticasRequest;
use App\Services\EstadisticasService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Descargas del panel de estadísticas: CSV (para Excel) y PDF (reporte).
 * Ambas usan el mismo período que el filtro de la pantalla.
 */
class ExportarEstadisticasController extends Controller
{
    public function csv(EstadisticasRequest $request, EstadisticasService $estadisticas): StreamedResponse
    {
        $datos = $estadisticas->resumen($request->desde(), $request->hasta());
        $periodo = $this->periodo($request);

        return response()->streamDownload(function () use ($datos, $periodo): void {
            $salida = fopen('php://output', 'w');
            // BOM: Excel en español abre bien los acentos. Separador «;» por la coma decimal.
            fwrite($salida, "\xEF\xBB\xBF");
            $fila = fn (array $campos) => fputcsv($salida, $campos, ';');
            $numero = fn (float $valor, int $decimales = 2) => number_format($valor, $decimales, ',', '');

            $fila(['Reporte de estadísticas de reciclaje — BarrioVerde']);
            $fila(['Período', $periodo]);
            $fila(['Generado', now()->format('d/m/Y H:i')]);
            $fila([]);

            $fila(['Indicadores']);
            $fila(['Solicitudes totales', $datos['kpis']['total_solicitudes']]);
            $fila(['Retiros completados', $datos['kpis']['completadas']]);
            $fila(['Kg reciclados', $numero($datos['kpis']['kg_reciclados'])]);
            $fila(['Tasa de cumplimiento (%)', $numero($datos['kpis']['tasa_cumplimiento'], 1)]);
            $fila(['Vecinos participantes', $datos['kpis']['vecinos_participantes']]);
            $fila([]);

            $fila(['Impacto ambiental']);
            $fila(['CO₂ evitado (kg)', $numero($datos['impacto']['co2_total'])]);
            $fila(['Equivale a árboles absorbiendo CO₂ un año', $numero($datos['impacto']['arboles'], 1)]);
            $fila(['Equivale a km no recorridos en auto', $numero($datos['impacto']['km_auto'], 0)]);
            $fila([]);

            $fila(['Categoría', 'Kg reciclados', 'Factor CO₂ (kg/kg)', 'CO₂ evitado (kg)']);
            foreach ($datos['impacto']['por_categoria'] as $categoria) {
                $fila([
                    $categoria['nombre'],
                    $numero($categoria['kg']),
                    $categoria['factor'] !== null ? $numero($categoria['factor']) : 'sin dato',
                    $numero($categoria['co2']),
                ]);
            }
            $fila([]);

            $fila(['Estado de la solicitud', 'Cantidad']);
            foreach ($datos['por_estado']['labels'] as $i => $estado) {
                $fila([$estado, $datos['por_estado']['valores'][$i]]);
            }
            $fila([]);

            $fila(['Mes', 'Retiros completados']);
            foreach ($datos['evolucion_mensual']['labels'] as $i => $mes) {
                $fila([$mes, $datos['evolucion_mensual']['valores'][$i]]);
            }

            fclose($salida);
        }, $this->nombreArchivo($request, 'csv'), ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf(EstadisticasRequest $request, EstadisticasService $estadisticas): Response
    {
        $datos = $estadisticas->resumen($request->desde(), $request->hasta());

        return Pdf::loadView('admin.estadisticas-pdf', [
            'datos' => $datos,
            'periodo' => $this->periodo($request),
            'generado' => now()->format('d/m/Y H:i'),
        ])
            ->setPaper('a4')
            ->download($this->nombreArchivo($request, 'pdf'));
    }

    private function periodo(EstadisticasRequest $request): string
    {
        $desde = $request->desde()?->format('d/m/Y');
        $hasta = $request->hasta()?->format('d/m/Y');

        return match (true) {
            $desde && $hasta => "Del {$desde} al {$hasta}",
            (bool) $desde => "Desde el {$desde}",
            (bool) $hasta => "Hasta el {$hasta}",
            default => 'Todo el historial',
        };
    }

    private function nombreArchivo(EstadisticasRequest $request, string $extension): string
    {
        $sufijo = collect([$request->desde()?->format('Y-m-d'), $request->hasta()?->format('Y-m-d')])
            ->filter()
            ->implode('_a_');

        return 'estadisticas-reciclaje'.($sufijo !== '' ? "-{$sufijo}" : '').".{$extension}";
    }
}
