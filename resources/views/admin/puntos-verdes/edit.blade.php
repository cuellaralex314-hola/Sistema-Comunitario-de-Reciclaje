@extends('layouts.app')

@section('title', 'Editar punto de recepción — BarrioVerde')

@section('content')
<div class="mx-auto max-w-4xl py-4">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Editar punto de recepción</h1>
        <a href="{{ route('admin.puntos-verdes.index') }}" class="btn-cartel bg-white">Volver al listado</a>
    </div>

    @include('admin.puntos-verdes._form')
</div>
@endsection
