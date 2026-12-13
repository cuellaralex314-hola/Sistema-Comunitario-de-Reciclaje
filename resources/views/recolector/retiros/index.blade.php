@extends('layouts.app')

@section('title', 'Mis retiros')

{{-- Retiros del recolector (T33 / T45): lista de asignados y carga del peso real al completar. --}}
@section('content')
<div class="mx-auto max-w-5xl space-y-8 py-4">
    <div>
        <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Recolector</p>
        <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Mis retiros</h1>
        <p class="mt-3 text-lg text-suave">Retiros que te asignó el administrador. Al terminar, cargá el peso real de cada material.</p>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-xl border-2 border-tinta bg-red-200 p-4 font-semibold shadow-cartel-sm">{{ $errors->first() }}</div>
    @endif

    <form method="GET" action="{{ route('recolector.retiros.index') }}" class="cartel flex flex-wrap items-center gap-1.5 p-4" aria-label="Filtrar retiros por estado">
        @foreach (['' => 'Todos'] + $filtros as $valor => $texto)
            <button type="submit" name="estado" value="{{ $valor }}"
                @if ($estado === $valor) aria-pressed="true" @endif
                @class([
                    'inline-flex min-h-11 items-center rounded-xl border-2 border-tinta px-3.5 text-sm font-extrabold transition',
                    'bg-tinta text-lima' => $estado === $valor,
                    'bg-white hover:-translate-y-0.5 hover:shadow-cartel-sm' => $estado !== $valor,
                ])>{{ $texto }}</button>
        @endforeach
    </form>

    @forelse ($retiros as $retiro)
        @php($enCurso = $retiro->estado === \App\Enums\EstadoSolicitud::EnProceso)
        <article class="cartel p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="text-xl font-black">
                        #{{ $retiro->id }} · {{ $retiro->vecino->name }} {{ $retiro->vecino->apellido }}
                    </h2>
                    <p class="mt-1 font-semibold">
                        {{ $retiro->direccion }}@if ($retiro->barrio), {{ $retiro->barrio->nombre }}@endif
                    </p>
                </div>
                <span @class([
                    'rounded-lg border-2 border-tinta px-2.5 py-0.5 text-sm font-extrabold',
                    'bg-sky-200' => $enCurso,
                    'bg-lima' => $retiro->estado === \App\Enums\EstadoSolicitud::Completada,
                    'bg-papel' => ! $enCurso && $retiro->estado !== \App\Enums\EstadoSolicitud::Completada,
                ])>{{ $retiro->estado->etiqueta() }}</span>
            </div>

            <div class="mt-4 flex flex-wrap gap-2 text-sm">
                <span class="rounded-lg bg-papel px-3 py-1.5"><strong>Fecha:</strong> {{ $retiro->fecha_preferida->format('d/m/Y') }}</span>
                <span class="rounded-lg bg-papel px-3 py-1.5"><strong>Franja:</strong> {{ ucfirst($retiro->franja_horaria) }}</span>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $retiro->telefono_contacto) }}" class="rounded-lg bg-papel px-3 py-1.5 font-semibold underline-offset-4 hover:underline">
                    Tel. {{ $retiro->telefono_contacto }}
                </a>
            </div>

            @if ($retiro->urlMapa())
                <a href="{{ $retiro->urlMapa() }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-sm font-extrabold underline underline-offset-4 hover:text-marca">Ver ubicación en el mapa</a>
            @endif

            @if ($retiro->observaciones)
                <p class="mt-3 rounded-xl border-2 border-dashed border-tinta/30 p-3 text-sm text-suave">{{ $retiro->observaciones }}</p>
            @endif

            @if ($enCurso)
                @can('completar', $retiro)
                    <form method="POST" action="{{ route('recolector.retiros.completar', $retiro) }}" class="mt-5 space-y-3 border-t-2 border-dashed border-tinta/25 pt-5">
                        @csrf
                        @method('PATCH')
                        <p class="text-sm font-extrabold tracking-wider uppercase">Peso real retirado</p>
                        @foreach ($retiro->materiales as $material)
                            <label class="flex flex-wrap items-center gap-3">
                                {{-- La foto y la nota del vecino ayudan a saber qué se va a encontrar antes de ir --}}
                                @if ($material->foto_url)
                                    <a href="{{ $material->foto_url }}" target="_blank" rel="noopener" title="Ver la foto en grande">
                                        <img src="{{ $material->foto_url }}" alt="Foto: {{ $material->descripcion }}"
                                            class="h-16 w-20 rounded-lg border-2 border-tinta object-cover">
                                    </a>
                                @endif
                                <span class="min-w-0 flex-1 font-semibold">{{ $material->categoria->nombre }}: <span class="font-normal text-suave">{{ $material->descripcion }}</span>
                                    @if ($material->nota)
                                        <span class="mt-0.5 block text-sm font-normal"><span class="font-bold">Nota del vecino:</span> {{ $material->nota }}</span>
                                    @endif
                                </span>
                                <span class="flex items-center gap-2">
                                    <input type="text" inputmode="decimal" name="pesos[{{ $material->id }}]" required placeholder="Ej. 2,5"
                                        value="{{ old('pesos.'.$material->id) }}"
                                        class="campo w-32 text-right" aria-label="Kg de {{ $material->descripcion }}">
                                    <span class="font-bold">kg</span>
                                </span>
                            </label>
                        @endforeach
                        <button type="submit" class="btn-cartel mt-2 bg-marca text-white hover:bg-marca-oscuro">Completar retiro</button>
                    </form>
                @endcan
            @else
                <ul class="mt-4 flex flex-wrap gap-2">
                    @foreach ($retiro->materiales as $material)
                        <li class="rounded-lg border-2 border-tinta bg-white px-2.5 py-1 text-sm font-semibold">
                            {{ $material->categoria->nombre }}: {{ $material->descripcion }}@if ($material->pivot->peso_real_kg !== null) — <strong>{{ $material->pivot->peso_real_kg }} kg</strong>@endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </article>
    @empty
        <p class="rounded-[22px] border-2 border-dashed border-tinta bg-white p-10 text-center text-lg font-semibold">
            {{ $estado !== '' ? 'No tenés retiros con el estado seleccionado.' : 'No tenés retiros asignados por ahora.' }}
        </p>
    @endforelse

    <div>{{ $retiros->links() }}</div>
</div>
@endsection
