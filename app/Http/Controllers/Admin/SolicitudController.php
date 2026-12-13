<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoSolicitud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Solicitudes\AsignarRecolectorRequest;
use App\Http\Requests\Solicitudes\RechazarSolicitudRequest;
use App\Models\Rol;
use App\Models\SolicitudRetiro;
use App\Models\User;
use App\Services\CambioEstadoSolicitudService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Acciones del administrador sobre las solicitudes (T33, T36 / HU13 / HU17):
 * listado con filtros, asignar recolector y rechazar con motivo.
 */
class SolicitudController extends Controller
{
    public function __construct(private CambioEstadoSolicitudService $estados) {}

    /**
     * Listado de todas las solicitudes (T36 / T43), con filtro por estado y
     * búsqueda por número, vecino, barrio o dirección.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'estado' => ['nullable', Rule::enum(EstadoSolicitud::class)],
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $estado = $validated['estado'] ?? null;
        $buscar = trim((string) ($validated['q'] ?? ''));

        $solicitudes = SolicitudRetiro::query()
            ->with(['vecino', 'recolector', 'barrio', 'materiales.categoria'])
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->when($buscar !== '', function ($q) use ($buscar) {
                $texto = '%'.$buscar.'%';
                $numero = (int) ltrim(preg_replace('/\D/', '', $buscar), '0');

                $q->where(function ($q) use ($texto, $numero) {
                    $q->where('direccion', 'like', $texto)
                        ->orWhereHas('vecino', fn ($v) => $v->whereRaw("CONCAT_WS(' ', name, apellido) LIKE ?", [$texto]))
                        ->orWhereHas('barrio', fn ($b) => $b->where('nombre', 'like', $texto));

                    if ($numero > 0) {
                        $q->orWhere('id', $numero);
                    }
                });
            })
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Contadores de las tarjetas de arriba: sobre TODAS las solicitudes.
        $totales = SolicitudRetiro::query()
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $recolectores = User::query()
            ->where('rol_id', Rol::RECOLECTOR)
            ->where('activo', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.solicitudes.index', [
            'solicitudes' => $solicitudes,
            'totales' => $totales,
            'recolectores' => $recolectores,
            'estadoFiltro' => $estado ?? 'todas',
            'buscar' => $buscar,
        ]);
    }

    public function asignar(AsignarRecolectorRequest $request, SolicitudRetiro $solicitud): RedirectResponse
    {
        Gate::authorize('asignar', $solicitud);

        $recolector = User::findOrFail($request->validated('recolector_id'));
        $this->estados->asignar($solicitud, $recolector, $request->user());

        return back()->with('status', "Solicitud #{$solicitud->id} asignada a {$recolector->name}.");
    }

    public function reasignar(AsignarRecolectorRequest $request, SolicitudRetiro $solicitud): RedirectResponse
    {
        Gate::authorize('asignar', $solicitud);

        $recolector = User::findOrFail($request->validated('recolector_id'));
        $this->estados->reasignar($solicitud, $recolector, $request->user());

        return back()->with('status', "Solicitud #{$solicitud->id} reasignada a {$recolector->name}.");
    }

    public function rechazar(RechazarSolicitudRequest $request, SolicitudRetiro $solicitud): RedirectResponse
    {
        Gate::authorize('rechazar', $solicitud);

        $this->estados->rechazar($solicitud, $request->validated('motivo'), $request->user());

        return back()->with('status', "Solicitud #{$solicitud->id} rechazada.");
    }
}
