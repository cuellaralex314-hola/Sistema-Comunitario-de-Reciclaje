@extends('layouts.app')

@section('title', 'Editar punto de recepción — BarrioVerde')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8">
    <div class="mb-6 flex items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-800">Editar punto de recepción</h1>
        <a href="{{ route('admin.puntos-verdes.index') }}" class="text-sm font-medium text-emerald-700 hover:underline">Volver al listado</a>
    </div>

    @include('admin.puntos-verdes._form')
</div>
@endsection
