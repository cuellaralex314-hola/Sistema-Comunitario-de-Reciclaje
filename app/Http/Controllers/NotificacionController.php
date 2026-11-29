<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Acciones sobre las notificaciones del usuario (REC-47 / T38).
 * Cada usuario solo ve y toca las suyas: se buscan siempre dentro de
 * $request->user()->notifications(), nunca por id suelto.
 */
class NotificacionController extends Controller
{
    /** La marca como leída y lleva a la página del aviso. */
    public function abrir(Request $request, string $id): RedirectResponse
    {
        $notificacion = $request->user()->notifications()->findOrFail($id);
        $notificacion->markAsRead();

        return redirect($notificacion->data['url'] ?? route('home'));
    }

    public function leerTodas(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('status', 'Marcaste todas las notificaciones como leídas.');
    }
}
