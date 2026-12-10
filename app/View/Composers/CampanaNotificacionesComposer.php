<?php

namespace App\View\Composers;

use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CampanaNotificacionesComposer
{
    public function compose(View $view): void
    {
        $usuario = Auth::user();

        $notificaciones = $usuario
            ? $usuario->notifications()->latest()->limit(10)->get()->map(fn (DatabaseNotification $n) => (object) [
                'id' => $n->id,
                'titulo' => $n->data['titulo'] ?? 'Aviso',
                'detalle' => $n->data['detalle'] ?? '',
                'hace' => $n->created_at->locale('es')->diffForHumans(),
                'leida' => $n->read_at !== null,
                // Al tocarla se marca como leída y lleva a su página.
                'url' => route('notificaciones.abrir', $n->id),
            ])
            : collect();

        $view->with([
            'notificaciones' => $notificaciones,
            // Se cuentan todas en la base, no solo las 10 que se listan.
            'noLeidasCount' => $usuario ? $usuario->unreadNotifications()->count() : 0,
        ]);
    }
}
