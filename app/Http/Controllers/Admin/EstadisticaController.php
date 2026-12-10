<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EstadisticasRequest;
use App\Services\EstadisticasService;
use Illuminate\View\View;

/**
 * Pide los números al servicio y se los pasa a la vista con los
 * nombres de variables que ella ya usa ($kpis, $porMaterial, $porEstado,
 * $evolucionMensual),
 */
class EstadisticaController extends Controller
{
    public function __invoke(EstadisticasRequest $request, EstadisticasService $estadisticas): View
    {
        $datos = $estadisticas->resumen($request->desde(), $request->hasta());

        return view('admin.estadisticas', [
            'kpis' => $datos['kpis'],
            'porMaterial' => $datos['kg_por_categoria'],
            'porEstado' => $datos['por_estado'],
            'evolucionMensual' => $datos['evolucion_mensual'],
            'impacto' => $datos['impacto'],
            'filtros' => ['desde' => $request->input('desde'), 'hasta' => $request->input('hasta')],
        ]);
    }
}
