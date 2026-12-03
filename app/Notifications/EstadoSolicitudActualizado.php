<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Aviso dentro del sistema (canal 'database') sobre una solicitud de retiro (REC-47 / T38).
 *
 * Guarda el título, el detalle y a dónde lleva el aviso, ya armados:
 * la campana solo los muestra.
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
        return ['database'];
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
}
