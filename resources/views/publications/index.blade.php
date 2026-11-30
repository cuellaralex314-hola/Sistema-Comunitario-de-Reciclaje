@extends('layouts.app')

@section('title', 'Mis publicaciones')

@section('content')
<div class="mx-auto max-w-6xl space-y-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Mis publicaciones</h1>
            <p class="mt-1 text-sm text-gray-600">Gestioná los materiales reciclables que publicaste.</p>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Publicaciones</h1>
            <p class="text-gray-600 text-sm mt-1">Gestiona los materiales que has publicado para reciclar en BarrioVerde.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('publications.create') }}" 
                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-lg text-sm font-semibold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 shadow-sm transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nueva Publicación
            </a>
        </div>
        <a href="{{ route('publications.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
            Nueva publicación
        </a>
    </div>

    <form method="GET" action="{{ route('publications.index') }}"
        class="flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-4 sm:flex-row sm:items-end">
        <div>
            <label for="estado" class="block text-sm font-medium text-gray-700">Filtrar por estado</label>
            <select id="estado" name="estado"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                <option value="" @selected($estado === '')>Todos los estados</option>
                <option value="disponible" @selected($estado === 'disponible')>Disponibles</option>
                <option value="reservado" @selected($estado === 'reservado')>Reservadas</option>
                <option value="retirado" @selected($estado === 'retirado')>Retiradas</option>
            </select>
        </div>
        <button type="submit"
            class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
            Filtrar
        </button>
        @if ($estado !== '')
            <a href="{{ route('publications.index') }}"
                class="text-sm font-medium text-green-700 underline hover:text-green-800">
                Limpiar filtro
            </a>
        @endif
    </form>

    @if ($publicaciones->isEmpty() && $estado !== '')
        <p class="rounded-xl border border-gray-200 bg-white p-6 text-center text-gray-700">
            No tenés publicaciones con el estado seleccionado.
        </p>
    @elseif ($publicaciones->isEmpty())
        <div class="rounded-xl border border-gray-200 bg-white p-10 text-center shadow-sm">
            <h2 class="font-semibold text-gray-900">No tenés publicaciones</h2>
            <p class="mt-1 text-sm text-gray-600">Publicá un material para que puedan coordinar su retiro.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($publicaciones as $material)
                <article class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-semibold text-gray-900">{{ $material->descripcion }}</h2>
                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                                    {{ ucfirst($material->estado) }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $material->categoria->nombre }}</p>
                            <p class="text-sm text-gray-700">
                                {{ $material->cantidad }} {{ $material->unidad }} · {{ $material->direccion_referencia }}
                            </p>
                            <p class="text-xs text-gray-500">Publicado {{ $material->created_at->format('d/m/Y') }}</p>
                        </div>

                        <div class="flex shrink-0 gap-2">
                            @can('update', $material)
                                <a href="{{ route('publications.edit', $material) }}"
                                    class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Editar
                                </a>
                            @endcan
                            @can('delete', $material)
                                <form action="{{ route('publications.destroy', $material) }}" method="POST"
                                    onsubmit="return confirm('¿Retirar esta publicación?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-100">
                                        Retirar
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $publicaciones->links() }}
    @endif
</div>
@endsection
