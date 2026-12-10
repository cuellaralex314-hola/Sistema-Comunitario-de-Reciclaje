<?php

namespace App\Notifications;

use App\Models\SugerenciaPunto;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

/**
 * Aviso a los administradores: alguien sugirió un nuevo punto verde.
 *
 * Mismo formato que EstadoSolicitudActualizado (titulo, detalle, url), así la
 * campana lo muestra igual: guardado en la base y emitido por Reverb.
 */
class SugerenciaPuntoRecibida extends Notification
{
    use Queueable;

    public function __construct(public SugerenciaPunto $sugerencia) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        $autor = $this->sugerencia->usuario;

        return [
            'sugerencia_id' => $this->sugerencia->id,
            'titulo' => 'Nueva sugerencia de punto verde',
            'detalle' => trim(($autor?->name ?? 'Un usuario').' sugirió «'.$this->sugerencia->nombre.'» en '.$this->sugerencia->direccion.'.'),
            'url' => route('admin.sugerencias.index'),
        ];
    }

    /** Se emite en el momento: el proyecto no corre un queue:work. */
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return (new BroadcastMessage($this->toArray($notifiable)))->onConnection('sync');
    }
}
