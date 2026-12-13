<?php

namespace App\Listeners;

use App\Enums\EstadoSolicitud;
use App\Events\SolicitudCambioDeEstado;
use App\Models\Rol;
use App\Models\User;
use App\Notifications\EstadoSolicitudActualizado;
use Illuminate\Support\Collection;

/**
 * Escucha cada cambio de estado de una solicitud y avisa a quien corresponde (REC-47 / T38).
 *
 * Laravel lo conecta solo con el evento por el tipo del parámetro de handle().
 * Nunca se avisa a quien hizo el cambio: ya lo sabe.
 *
 *   creada (pendiente)  -> los administradores activos
 *   asignada            -> el vecino y el recolector asignado
 *   reasignada          -> los mismos, y el recolector que la tenía antes
 *   completada          -> el vecino, con los kg retirados
 *   rechazada           -> el vecino, con el motivo
 *   cancelada           -> nadie (la cancela el propio vecino)
 */
class NotificarCambioDeEstado
{
    public function handle(SolicitudCambioDeEstado $evento): void
    {
        $solicitud = $evento->solicitud;
        $numero = "#{$solicitud->id}";

        match ($evento->nuevo) {
            EstadoSolicitud::Pendiente => $this->avisar(
                User::query()->where('rol_id', Rol::ADMIN)->where('activo', true)->get(),
                $evento,
                "Nueva solicitud de retiro {$numero}",
                "{$solicitud->direccion} · {$solicitud->fecha_preferida->format('d/m')} ({$solicitud->franja_horaria})",
                route('admin.solicitudes.index'),
            ),

            EstadoSolicitud::EnProceso => $this->avisarAsignacion($evento, $numero),

            EstadoSolicitud::Completada => $this->avisar(
                collect([$solicitud->vecino]),
                $evento,
                "Retiro {$numero} completado",
                'Se retiraron '.$this->kilos($evento).' kg. ¡Gracias por reciclar!',
                route('solicitudes.index'),
            ),

            EstadoSolicitud::Rechazada => $this->avisar(
                collect([$solicitud->vecino]),
                $evento,
                "Solicitud {$numero} rechazada",
                'Motivo: '.$solicitud->motivo_rechazo,
                route('solicitudes.index'),
            ),

            EstadoSolicitud::Cancelada => null,
        };
    }

    private function avisarAsignacion(SolicitudCambioDeEstado $evento, string $numero): void
    {
        $solicitud = $evento->solicitud;
        $recolector = $solicitud->recolector;

        $this->avisar(
            collect([$solicitud->vecino]),
            $evento,
            $evento->anterior === EstadoSolicitud::EnProceso
                ? "Solicitud {$numero} reasignada"
                : "Solicitud {$numero} asignada",
            "La retira {$recolector?->name} el {$solicitud->fecha_preferida->format('d/m')} ({$solicitud->franja_horaria}).",
            route('solicitudes.index'),
        );

        $this->avisar(
            collect([$recolector]),
            $evento,
            "Te asignaron el retiro {$numero}",
            "{$solicitud->direccion} · {$solicitud->fecha_preferida->format('d/m')} ({$solicitud->franja_horaria})",
            route('recolector.retiros.index'),
        );

        $this->avisar(
            collect([$evento->recolectorAnterior]),
            $evento,
            "El retiro {$numero} ya no está a tu cargo",
            'Un administrador se lo asignó a otro recolector.',
            route('recolector.retiros.index'),
        );
    }

    /**
     * @param  Collection<int, User|null>  $destinatarios
     */
    private function avisar($destinatarios, SolicitudCambioDeEstado $evento, string $titulo, string $detalle, string $url): void
    {
        $destinatarios
            ->filter()
            ->reject(fn (User $u) => $evento->actor && $u->is($evento->actor))
            // rescue(): si el servidor de WebSockets (Reverb) no está levantado,
            // el error se registra en el log pero el cambio de estado sigue su
            // curso. El aviso ya quedó guardado en la base (canal 'database'
            // va primero), así que aparece igual al recargar.
            ->each(fn (User $u) => rescue(fn () => $u->notify(new EstadoSolicitudActualizado(
                $evento->solicitud->id,
                $evento->nuevo->value,
                $titulo,
                $detalle,
                $url,
            ))));
    }

    private function kilos(SolicitudCambioDeEstado $evento): string
    {
        $total = (float) $evento->solicitud->materiales()->sum('solicitud_material.peso_real_kg');

        return number_format($total, 2, ',', '.');
    }
}
