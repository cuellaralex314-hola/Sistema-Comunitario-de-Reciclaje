<?php

namespace App\Http\Controllers\Vecino;

use App\Enums\EstadoSolicitud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Solicitudes\StoreSolicitudRequest;
use App\Models\Barrio;
use App\Models\Material;
use App\Models\SolicitudRetiro;
use App\Services\CambioEstadoSolicitudService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Solicitudes de retiro desde el lado del vecino (T36 / HU9, HU10, HU11).
 *
 *   index    -> "Mis solicitudes", con filtro por estado
 *   create   -> formulario con SUS materiales disponibles
 *   store    -> crea la solicitud y reserva los materiales
 *   cancelar -> pendiente -> cancelada (los materiales vuelven a disponibles)
 *
 * Los cambios de estado pasan siempre por CambioEstadoSolicitudService,
 * así quedan en el historial y disparan las notificaciones.
 */
class SolicitudController extends Controller
{
    public function __construct(private CambioEstadoSolicitudService $estados) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'estado' => ['nullable', Rule::enum(EstadoSolicitud::class)],
        ]);
        $estado = $validated['estado'] ?? null;

        $solicitudes = $request->user()
            ->solicitudes()
            ->with(['materiales.categoria', 'barrio', 'recolector'])
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('solicitudes.index', [
            'solicitudes' => $solicitudes,
            'estadoFiltro' => $estado ?? 'todas',
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', SolicitudRetiro::class);

        $vecino = $request->user();

        return view('solicitudes.create', [
            'materiales' => $vecino->materiales()
                ->where('estado', Material::DISPONIBLE)
                ->with('categoria')
                ->latest()
                ->get(),
            'barrios' => Barrio::query()->orderBy('nombre')->get(['id', 'nombre']),
            'barrioDelVecino' => $vecino->barrio_id,
        ]);
    }

    public function store(StoreSolicitudRequest $request): RedirectResponse
    {
        $vecino = $request->user();
        $datos = $request->validated();
        $ids = array_map('intval', $datos['materiales']);

        $solicitud = DB::transaction(function () use ($vecino, $datos, $ids) {
            // Se vuelven a leer los materiales bloqueados: si entre que el vecino
            // abrió el formulario y lo envió alguno cambió de estado, se corta acá.
            $materiales = $vecino->materiales()
                ->whereKey($ids)
                ->where('estado', Material::DISPONIBLE)
                ->lockForUpdate()
                ->get();

            if ($materiales->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'materiales' => 'Uno de los materiales ya no está disponible. Volvé a elegirlos.',
                ]);
            }

            // vecino_id se completa por la relación (no es asignable en masa).
            $solicitud = $vecino->solicitudes()->create(Arr::except($datos, ['materiales']));

            $solicitud->materiales()->attach($ids);
            Material::query()->whereKey($ids)->update(['estado' => Material::RESERVADO]);

            // Primer registro del historial y aviso a los administradores.
            $this->estados->registrarCreacion($solicitud, $vecino);

            return $solicitud;
        });

        return redirect()
            ->route('solicitudes.index')
            ->with('status', "Tu solicitud #{$solicitud->id} se envió. Te avisamos cuando se asigne un recolector.");
    }

    public function cancelar(Request $request, SolicitudRetiro $solicitud): RedirectResponse
    {
        Gate::authorize('cancelar', $solicitud);

        // Si ya no está pendiente, el servicio lanza TransicionInvalidaException
        // y el usuario vuelve con el mensaje de error (render() de la excepción).
        $this->estados->cancelar($solicitud, $request->user());

        return redirect()
            ->route('solicitudes.index')
            ->with('status', "La solicitud #{$solicitud->id} se canceló y tus materiales volvieron a estar disponibles.");
    }
}
