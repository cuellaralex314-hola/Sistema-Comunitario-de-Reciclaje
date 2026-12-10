<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\SugerenciaPuntoRecibida;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Un usuario sugiere un nuevo punto verde desde el mapa público.
 * La sugerencia queda guardada y se avisa a quienes gestionan los puntos.
 */
class SugerenciaPuntoController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'direccion' => ['required', 'string', 'max:150'],
            'materiales' => ['required', 'string', 'max:255'],
            'horarios' => ['nullable', 'string', 'max:120'],
        ], [], [
            'nombre' => 'nombre o referencia',
            'direccion' => 'dirección',
        ]);

        $sugerencia = $request->user()->sugerenciasPunto()->create($datos);

        // Destinatarios: usuarios activos cuyo rol tiene el permiso puntos.gestionar.
        // rescue(): si Reverb no está levantado, la sugerencia y el aviso en la
        // base quedan guardados igual; solo se pierde el envío en tiempo real.
        User::query()
            ->where('activo', true)
            ->whereHas('rol.permisos', fn ($q) => $q->where('clave', 'puntos.gestionar'))
            ->whereKeyNot($request->user()->getKey())
            ->get()
            ->each(fn (User $admin) => rescue(fn () => $admin->notify(new SugerenciaPuntoRecibida($sugerencia))));

        $mensaje = '¡Gracias por tu aporte! Tu sugerencia fue enviada para que un administrador la revise.';

        if ($request->expectsJson()) {
            return response()->json(['mensaje' => $mensaje], 201);
        }

        return back()->with('status', $mensaje);
    }
}
