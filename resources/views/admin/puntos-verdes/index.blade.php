@extends('layouts.app')

@section('title', 'Puntos de recepción — BarrioVerde')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Puntos de recepción</h1>
            <p class="mt-1 text-sm text-gray-600">Administrá los puntos y las categorías que reciben.</p>
        </div>
        <a href="{{ route('admin.puntos-verdes.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
            Crear punto
        </a>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th scope="col" class="px-4 py-3 font-semibold">Nombre</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Dirección</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Barrio</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Categorías aceptadas</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Estado</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700">
                @forelse ($puntos as $punto)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $punto->nombre }}</td>
                        <td class="px-4 py-3">{{ $punto->direccion }}</td>
                        <td class="px-4 py-3">{{ $punto->barrio?->nombre ?? 'Sin barrio' }}</td>
                        <td class="px-4 py-3">
                            {{ $punto->categorias->pluck('nombre')->implode(', ') }}
                        </td>
                        <td class="px-4 py-3">{{ $punto->activo ? 'Activo' : 'Inactivo' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.puntos-verdes.edit', $punto) }}" class="font-medium text-emerald-700 hover:underline">Editar</a>
                                @if ($punto->activo)
                                    <form action="{{ route('admin.puntos-verdes.destroy', $punto) }}" method="POST" onsubmit="return confirm('¿Querés desactivar este punto de recepción?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-700 hover:underline">Desactivar</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-600">Todavía no hay puntos de recepción.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $puntos->links() }}</div>
</div>
@endsection
