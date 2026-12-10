@extends('layouts.app')

@section('title', 'Puntos de recepción — BarrioVerde')

@section('content')
<div class="mx-auto max-w-7xl py-4">
    @include('admin.partials.menu')

    <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Administración</p>
            <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Puntos de recepción</h1>
            <p class="mt-3 text-lg text-suave">Administrá los puntos y las categorías que reciben.</p>
        </div>
        <a href="{{ route('admin.puntos-verdes.create') }}" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro">
            + Crear punto
        </a>
    </div>


    <div class="overflow-x-auto rounded-xl border-2 border-tinta bg-white shadow-cartel">
        <table class="min-w-full divide-y divide-tinta/15 text-left text-sm">
            <thead class="border-b-2 border-tinta bg-papel text-xs tracking-wider uppercase">
                <tr>
                    <th scope="col" class="px-4 py-3 font-semibold">Nombre</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Dirección</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Barrio</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Categorías aceptadas</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Estado</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-tinta/15 text-tinta">
                @forelse ($puntos as $punto)
                    <tr>
                        <td class="px-4 py-3 font-medium text-tinta">{{ $punto->nombre }}</td>
                        <td class="px-4 py-3">{{ $punto->direccion }}</td>
                        <td class="px-4 py-3">{{ $punto->barrio?->nombre ?? 'Sin barrio' }}</td>
                        <td class="px-4 py-3">
                            {{ $punto->categorias->pluck('nombre')->implode(', ') }}
                        </td>
                        <td class="px-4 py-3"><span @class(['rounded-md border-2 border-tinta px-2 py-0.5 text-xs font-extrabold', 'bg-lima' => $punto->activo, 'bg-papel' => ! $punto->activo])>{{ $punto->activo ? 'Activo' : 'Inactivo' }}</span></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.puntos-verdes.edit', $punto) }}" class="rounded-lg border-2 border-tinta bg-white px-3 py-1 font-extrabold hover:bg-lima">Editar</a>
                                @if ($punto->activo)
                                    <form action="{{ route('admin.puntos-verdes.destroy', $punto) }}" method="POST" onsubmit="return confirm('¿Querés desactivar este punto de recepción?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border-2 border-tinta bg-red-100 px-3 py-1 font-extrabold text-red-800 hover:bg-red-200">Desactivar</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.puntos-verdes.activar', $punto) }}" method="POST">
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
                        <td colspan="6" class="px-4 py-8 text-center text-suave">Todavía no hay puntos de recepción.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $puntos->links() }}</div>
</div>
@endsection
