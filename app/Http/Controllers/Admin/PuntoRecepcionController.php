<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePuntoRecepcionRequest;
use App\Http\Requests\Admin\UpdatePuntoRecepcionRequest;
use App\Models\Barrio;
use App\Models\CategoriaResiduo;
use App\Models\PuntoRecepcion;
use Illuminate\Http\RedirectResponse;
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

    public function create(): View
    {
        return view('admin.puntos-verdes.create', $this->datosFormulario());
    }

    public function store(StorePuntoRecepcionRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $categoriaIds = $datos['categorias'];
        unset($datos['categorias']);
        $datos['activo'] = true;

        DB::transaction(function () use ($datos, $categoriaIds): void {
            $punto = PuntoRecepcion::create($datos);
            $punto->categorias()->sync($categoriaIds);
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

    private function datosFormulario(?PuntoRecepcion $punto = null): array
    {
        return [
            'punto' => $punto,
            'barrios' => Barrio::query()->orderBy('nombre')->get(),
            'categorias' => CategoriaResiduo::query()
                ->where('activo', true)
                ->orderBy('nombre')
                ->get(),
            'categoriasSeleccionadas' => $punto?->categorias->pluck('id')->all() ?? [],
            'action' => $punto
                ? route('admin.puntos-verdes.update', $punto)
                : route('admin.puntos-verdes.store'),
            'method' => $punto ? 'PUT' : 'POST',
        ];
    }
}
