<?php

namespace App\Http\Controllers\Vecino;

use App\Enums\EstadoSolicitud;
use App\Http\Controllers\Controller;
use App\Models\CategoriaResiduo;
use App\Models\Material;
use App\Models\PuntoRecepcion;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Inicio del vecino: todo lo que se muestra sale de la base de datos.
 * Las solicitudes y los contadores personales son solo los del usuario actual.
 */
class InicioController extends Controller
{
    public function __invoke(Request $request): View
    {
        $vecino = $request->user();
        $puntosActivos = PuntoRecepcion::query()->where('activo', true);

        return view('vecino.inicio', [
            'resumen' => [
                'activas' => $vecino->solicitudes()
                    ->whereIn('estado', [EstadoSolicitud::Pendiente, EstadoSolicitud::EnProceso])
                    ->count(),
                'completadas' => $vecino->solicitudes()->where('estado', EstadoSolicitud::Completada)->count(),
                'puntos_verdes' => $puntosActivos->clone()->count(),
                'publicaciones' => $vecino->materiales()->where('estado', Material::DISPONIBLE)->count(),
            ],
            'ultimasSolicitudes' => $vecino->solicitudes()
                ->with(['materiales.categoria', 'barrio', 'recolector'])
                ->latest()->latest('id')->limit(3)->get(),
            'categorias' => CategoriaResiduo::query()->where('activo', true)->orderBy('id')->limit(4)->get(),
            'puntos' => $puntosActivos->clone()->with('categorias')->orderBy('nombre')->limit(3)->get(),
            // De toda la comunidad. No se muestra la dirección: es un dato privado del vecino.
            'publicaciones' => Material::query()
                ->where('estado', Material::DISPONIBLE)
                ->with(['categoria', 'vecino.barrio'])
                ->latest()->latest('id')->limit(3)->get(),
        ]);
    }
}
