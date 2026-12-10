@extends('layouts.app')

@section('title', 'Categorías de la guía — BarrioVerde')

@section('content')
<div class="mx-auto max-w-7xl py-4">
    @include('admin.partials.menu')

    <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Administración</p>
            <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Guía de categorías</h1>
            <p class="mt-3 text-lg text-suave">Creá categorías y elegí cuáles se muestran en la guía pública.</p>
        </div>
        <a href="{{ route('admin.categorias.create') }}" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro">
            + Nueva categoría
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border-2 border-tinta bg-white shadow-cartel">
        <table class="min-w-full divide-y divide-tinta/15 text-left text-sm">
            <thead class="border-b-2 border-tinta bg-papel text-xs tracking-wider uppercase">
                <tr>
                    <th scope="col" class="px-4 py-3 font-semibold">Categoría</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Reciclable</th>
                    <th scope="col" class="px-4 py-3 font-semibold">CO₂ evitado</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Artículos</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Estado</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-tinta/15 text-tinta">
                @forelse ($categorias as $categoria)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="h-6 w-6 shrink-0 rounded-md border-2 border-tinta" style="background-color: {{ $categoria->color_hex }}" aria-hidden="true"></span>
                                <span class="font-bold">{{ $categoria->nombre }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $categoria->reciclable ? 'Sí' : 'No' }}</td>
                        <td class="px-4 py-3">
                            {{ $categoria->factor_co2_kg !== null ? number_format((float) $categoria->factor_co2_kg, 2, ',', '.').' kg/kg' : '—' }}
                        </td>
                        <td class="px-4 py-3">{{ $categoria->articulos_count }}</td>
                        <td class="px-4 py-3">
                            <span @class(['rounded-md border-2 border-tinta px-2 py-0.5 text-xs font-extrabold', 'bg-lima' => $categoria->activo, 'bg-papel' => ! $categoria->activo])>
                                {{ $categoria->activo ? 'Activa' : 'Inactiva' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.categorias.edit', $categoria) }}" class="rounded-lg border-2 border-tinta bg-white px-3 py-1 font-extrabold hover:bg-lima">Editar</a>
                                @if ($categoria->activo)
                                    <form action="{{ route('admin.categorias.desactivar', $categoria) }}" method="POST" onsubmit="return confirm('¿Querés ocultar esta categoría de la guía?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border-2 border-tinta bg-red-100 px-3 py-1 font-extrabold text-red-800 hover:bg-red-200">Desactivar</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.categorias.activar', $categoria) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border-2 border-tinta bg-lima px-3 py-1 font-extrabold hover:bg-lima/70">Activar</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-suave">Todavía no hay categorías cargadas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $categorias->links() }}</div>
</div>
@endsection
