@extends('layouts.app')

@section('title', 'Mis publicaciones')

@section('content')
<div class="mx-auto max-w-6xl space-y-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Tus materiales</p>
            <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Mis publicaciones</h1>
            <p class="mt-3 text-lg text-suave">Gestioná los materiales reciclables que publicaste.</p>
        </div>
        @can('create', \App\Models\Material::class)
            <div class="mt-4 sm:mt-0">
                <a href="{{ route('publications.create') }}"
                    class="btn-cartel bg-marca text-white hover:bg-marca-oscuro">
                    <svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nueva Publicación
                </a>
            </div>
        @endcan
    </div>

    <form method="GET" action="{{ route('publications.index') }}"
        class="flex flex-col gap-3 rounded-xl border-2 border-tinta bg-white p-4 sm:flex-row sm:items-end shadow-cartel">
        <div>
            <label for="estado" class="etiqueta">Filtrar por estado</label>
            <select id="estado" name="estado"
                class="campo mt-1">
                <option value="" @selected($estado === '')>Todos los estados</option>
                <option value="disponible" @selected($estado === 'disponible')>Disponibles</option>
                <option value="reservado" @selected($estado === 'reservado')>Reservadas</option>
                <option value="retirado" @selected($estado === 'retirado')>Retiradas</option>
                <option value="cancelado" @selected($estado === 'cancelado')>Canceladas</option>
            </select>
        </div>
        <button type="submit"
            class="btn-cartel bg-marca text-white hover:bg-marca-oscuro text-sm">
            Filtrar
        </button>
        @if ($estado !== '')
            <a href="{{ route('publications.index') }}"
                class="text-sm font-medium text-marca-oscuro underline hover:text-marca-oscuro">
                Limpiar filtro
            </a>
        @endif
    </form>

    @if ($publicaciones->isEmpty() && $estado !== '')
        <p class="rounded-xl border-2 border-tinta bg-white p-6 text-center text-tinta shadow-cartel">
            No tenés publicaciones con el estado seleccionado.
        </p>
    @elseif ($publicaciones->isEmpty())
        <div class="rounded-xl border-2 border-tinta bg-white p-10 text-center shadow-cartel">
            <h2 class="font-semibold text-tinta">No tenés publicaciones</h2>
            <p class="mt-1 text-sm text-suave">Publicá un material para que puedan coordinar su retiro.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($publicaciones as $material)
                <article class="cartel p-6">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex min-w-0 gap-4">
                        @if ($material->foto_url)
                            <img src="{{ $material->foto_url }}" alt="Foto de {{ $material->descripcion }}"
                                class="h-24 w-32 shrink-0 rounded-lg border-2 border-tinta object-cover">
                        @endif
                        <div class="min-w-0 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-xl font-extrabold">{{ $material->descripcion }}</h2>
                                <span @class([
                                    'rounded-lg border-2 border-tinta px-2.5 py-0.5 text-sm font-extrabold',
                                    'bg-lima' => $material->estado === 'disponible',
                                    'bg-amber-200' => $material->estado === 'reservado',
                                    'bg-sky-200' => $material->estado === 'retirado',
                                    'bg-red-100 text-red-800' => $material->estado === 'cancelado',
                                    'bg-papel' => ! in_array($material->estado, ['disponible', 'reservado', 'retirado', 'cancelado'], true),
                                ])>
                                    {{ ucfirst($material->estado) }}
                                </span>
                            </div>
                            <p class="font-semibold text-marca-oscuro">{{ $material->categoria->nombre }}</p>
                            <p class="text-sm text-tinta">
                                {{ $material->cantidad }} {{ $material->unidad }} · {{ $material->direccion_referencia }}
                            </p>
                            @if ($material->nota)
                                <p class="text-sm"><span class="font-bold">Tu nota:</span> {{ $material->nota }}</p>
                            @endif
                            <p class="text-xs text-suave">Publicado {{ $material->created_at->format('d/m/Y') }}</p>
                        </div>
                        </div>

                        <div class="flex shrink-0 gap-2">
                            @can('update', $material)
                                <a href="{{ route('publications.edit', $material) }}"
                                    class="btn-cartel bg-white py-1.5 text-sm">
                                    Editar
                                </a>
                            @endcan
                            @can('delete', $material)
                                <form action="{{ route('publications.destroy', $material) }}" method="POST"
                                    onsubmit="return confirm('¿Dar de baja esta publicación?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn-cartel bg-red-100 py-1.5 text-sm text-red-800">
                                        Dar de baja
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
