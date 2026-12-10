@extends('layouts.app')

@section('title', 'Crear punto de recepción — BarrioVerde')

@section('content')
<div class="mx-auto max-w-4xl py-4">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Crear punto de recepción</h1>
        <a href="{{ route('admin.puntos-verdes.index') }}" class="btn-cartel bg-white">Volver al listado</a>
    </div>

    @if ($sugerencia ?? null)
        <div class="mb-6 rounded-xl border-2 border-tinta bg-lima p-4 text-sm shadow-cartel-sm">
            <p class="font-extrabold">Datos precargados de la sugerencia «{{ $sugerencia->nombre }}».</p>
            <p class="mt-1">Materiales que indicó el vecino: {{ $sugerencia->materiales }}. Completá la latitud, la longitud y las categorías que recibe.</p>
        </div>
    @endif

    @include('admin.puntos-verdes._form')
</div>
@endsection
