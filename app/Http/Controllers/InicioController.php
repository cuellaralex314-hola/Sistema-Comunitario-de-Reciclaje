<?php

namespace App\Http\Controllers;

use App\Models\CategoriaResiduo;
use App\Models\PuntoRecepcion;
use Illuminate\View\View;

/**
 * Portada pública: guía de categorías (tarjetas que giran) y puntos verdes
 * activos, todo leído de la base.
 */
class InicioController extends Controller
{
    public function __invoke(): View
    {
        $categorias = CategoriaResiduo::query()->where('activo', true)->orderBy('id');
        $puntos = PuntoRecepcion::query()->where('activo', true)->orderBy('nombre');

        return view('home', [
            // La portada muestra 8 tarjetas; el resto está en la guía completa.
            'categorias' => (clone $categorias)->limit(8)->get(),
            'totalCategorias' => $categorias->count(),
            // Solo 5 puntos de ejemplo; el resto, en el mapa completo.
            'puntos' => (clone $puntos)->limit(5)->get(),
            'totalPuntos' => $puntos->count(),
        ]);
    }
}
