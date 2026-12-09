<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

/**
 * Aviso dentro del sistema sobre una solicitud de retiro (REC-47 / T38).
 *
 * Guarda el título, el detalle y a dónde lleva el aviso, ya armados:
 * la campana solo los muestra.
 *
 * Canales:
 *   database  -> queda guardado (es lo que la campana lista al cargar la página).
 *   broadcast -> se emite por WebSocket (Laravel Reverb) al canal privado
 *                App.Models.User.{id}, y la campana lo agrega sin recargar.
 */
class EstadoSolicitudActualizado extends Notification
{
    use Queueable;

    public function __construct(
        public int $solicitudId,
        public string $estado,
        public string $titulo,
        public string $detalle,
        public string $url,
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'solicitud_id' => $this->solicitudId,
            'estado' => $this->estado,
            'titulo' => $this->titulo,
            'detalle' => $this->detalle,
            'url' => $this->url,
        ];
    }

    /**
     * Lo que recibe el navegador. Laravel le suma el 'id' (el mismo que el
     * registro en la tabla notifications) y el 'type'.
     *
     * Se emite en el momento (conexión 'sync'): el proyecto no corre un
     * queue:work, y sin él el aviso quedaría esperando en la cola.
     */
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return (new BroadcastMessage($this->toArray($notifiable)))->onConnection('sync');
    }
}
