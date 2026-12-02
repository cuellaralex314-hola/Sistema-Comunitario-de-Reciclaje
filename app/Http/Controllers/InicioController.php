<?php

namespace App\Http\Controllers;

use App\Models\CategoriaResiduo;
use App\Models\PuntoRecepcion;
use Illuminate\View\View;

/**
 * Portada pública: categorías y puntos verdes activos de la base.
 */
class InicioController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'categorias' => CategoriaResiduo::query()->where('activo', true)->orderBy('id')->limit(4)->get(),
            'puntos' => PuntoRecepcion::query()->where('activo', true)->orderBy('nombre')->limit(4)->get(),
        ]);
    }
}
