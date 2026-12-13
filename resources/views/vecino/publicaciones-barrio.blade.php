@extends('layouts.app')

@section('title', 'Publicaciones del barrio')

@section('content')
<div class="space-y-8 py-4">
    <section class="flex flex-wrap items-end justify-between gap-6">
        <div class="min-w-0 flex-[1_1_520px] space-y-3">
            <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Publicaciones del barrio</h1>
            <p class="text-lg text-suave">Materiales que tus vecinos separaron y esperan retiro, con su foto y su nota.</p>
        </div>
        @can('create', \App\Models\Material::class)
            <a href="{{ route('publications.create') }}" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro">+ Publicar con foto</a>
        @endcan
    </section>

    {{-- Filtro por categoría: son enlaces (?categoria=slug), funcionan sin JavaScript --}}
    @if ($categorias->isNotEmpty())
        <nav aria-label="Filtrar por categoría" class="flex flex-wrap gap-2.5">
            <a href="{{ route('publicaciones.barrio') }}" @if (! $actual) aria-current="true" @endif
                @class(['rounded-full border-2 border-tinta px-4 py-2 font-bold', 'bg-tinta text-lima' => ! $actual, 'bg-white hover:bg-lima' => $actual])>Todas</a>
            @foreach ($categorias as $categoria)
                @php($activa = $actual?->is($categoria))
                <a href="{{ route('publicaciones.barrio', ['categoria' => $categoria->slug]) }}" @if ($activa) aria-current="true" @endif
                    @class(['rounded-full border-2 border-tinta px-4 py-2 font-bold', 'bg-tinta text-lima' => $activa, 'bg-white hover:bg-lima' => ! $activa])>{{ $categoria->nombre }}</a>
            @endforeach
        </nav>
    @endif

    @if ($publicaciones->isEmpty())
        <p role="status" class="cartel mx-auto max-w-xl p-8 text-center font-semibold">
            Todavía no hay materiales disponibles en el barrio. ¡Podés ser el primero en publicar!
        </p>
    @else
        <div class="grid grid-cols-1 items-start gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($publicaciones as $material)
                @include('partials.tarjeta-publicacion', ['material' => $material])
            @endforeach
        </div>

        {{ $publicaciones->links() }}
    @endif

    <p class="text-center text-sm text-suave">Por privacidad solo se muestra el nombre, la inicial del apellido y el barrio. La dirección la ve únicamente el recolector asignado.</p>
</div>
@endsection
