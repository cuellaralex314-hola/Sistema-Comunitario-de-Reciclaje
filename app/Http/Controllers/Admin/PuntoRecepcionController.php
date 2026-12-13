<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePuntoRecepcionRequest;
use App\Http\Requests\Admin\UpdatePuntoRecepcionRequest;
use App\Models\Barrio;
use App\Models\CategoriaResiduo;
use App\Models\PuntoRecepcion;
use App\Models\SugerenciaPunto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PuntoRecepcionController extends Controller
{
    public function index(): View
    {
        $puntos = PuntoRecepcion::query()
            ->with(['barrio', 'categorias'])
            // Los más recientes primero: el punto recién creado queda arriba de todo.
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.puntos-verdes.index', compact('puntos'));
    }

    public function create(Request $request): View
    {
        // «Crear punto» desde una sugerencia: precarga nombre, dirección y horario.
        $sugerencia = $request->integer('sugerencia')
            ? SugerenciaPunto::find($request->integer('sugerencia'))
            : null;

        return view('admin.puntos-verdes.create', [
            ...$this->datosFormulario(),
            'sugerencia' => $sugerencia,
            // Va a la vista y no a la sesión: en la sesión aparecería también
            // en el próximo formulario que abra el admin.
            'precarga' => $sugerencia ? [
                'nombre' => $sugerencia->nombre,
                'direccion' => $sugerencia->direccion,
                'horario' => $sugerencia->horarios,
            ] : [],
        ]);
    }

    public function store(StorePuntoRecepcionRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $categoriaIds = $datos['categorias'];
        $sugerenciaId = $datos['sugerencia_id'] ?? null;
        unset($datos['categorias'], $datos['sugerencia_id']);
        $datos['activo'] = true;

        DB::transaction(function () use ($datos, $categoriaIds, $sugerenciaId): void {
            $punto = PuntoRecepcion::create($datos);
            $punto->categorias()->sync($categoriaIds);

            // La sugerencia ya se convirtió en un punto: sale de las pendientes.
            if ($sugerenciaId) {
                SugerenciaPunto::findOrFail($sugerenciaId)
                    ->forceFill(['estado' => SugerenciaPunto::REVISADA, 'revisada_at' => now()])
                    ->save();
            }
        });

        return redirect()
            ->route('admin.puntos-verdes.index')
            ->with('status', 'El punto de recepción se creó correctamente.');
    }

    public function edit(PuntoRecepcion $puntos_verde): View
    {
        return view('admin.puntos-verdes.edit', $this->datosFormulario($puntos_verde));
    }

    public function update(UpdatePuntoRecepcionRequest $request, PuntoRecepcion $puntos_verde): RedirectResponse
    {
        $datos = $request->validated();
        $categoriaIds = $datos['categorias'];
        unset($datos['categorias']);

        DB::transaction(function () use ($puntos_verde, $datos, $categoriaIds): void {
            $puntos_verde->update($datos);
            $puntos_verde->categorias()->sync($categoriaIds);
        });

        return redirect()
            ->route('admin.puntos-verdes.index')
            ->with('status', 'El punto de recepción se actualizó correctamente.');
    }

    public function destroy(PuntoRecepcion $puntos_verde): RedirectResponse
    {
        $puntos_verde->forceFill(['activo' => false])->save();

        return redirect()
            ->route('admin.puntos-verdes.index')
            ->with('status', 'El punto de recepción se desactivó correctamente.');
    }

    public function activar(PuntoRecepcion $puntos_verde): RedirectResponse
    {
        $puntos_verde->forceFill(['activo' => true])->save();

        return redirect()
            ->route('admin.puntos-verdes.index')
            ->with('status', 'El punto de recepción se activó correctamente.');
    }

    private function datosFormulario(?PuntoRecepcion $punto = null): array
    {
        $seleccionadas = $punto?->categorias->pluck('id')->all() ?? [];

        return [
            'punto' => $punto,
            'barrios' => Barrio::query()->orderBy('nombre')->get(),
            // También las desactivadas que el punto ya tiene: si no se mostraran,
            // al guardar se perderían sin aviso.
            'categorias' => CategoriaResiduo::query()
                ->where('activo', true)
                ->orWhereIn('id', $seleccionadas)
                ->orderBy('nombre')
                ->get(),
            'categoriasSeleccionadas' => $seleccionadas,
            'action' => $punto
                ? route('admin.puntos-verdes.update', $punto)
                : route('admin.puntos-verdes.store'),
            'method' => $punto ? 'PUT' : 'POST',
        ];
    }
}
