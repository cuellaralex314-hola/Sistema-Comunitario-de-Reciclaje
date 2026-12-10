@extends('layouts.app')

@section('title', 'Editar categoría — BarrioVerde')

@section('content')
<div class="mx-auto max-w-4xl py-4">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Editar «{{ $categoria->nombre }}»</h1>
        <a href="{{ route('admin.categorias.index') }}" class="btn-cartel bg-white">Volver al listado</a>
    </div>

    @include('admin.categorias._form')
</div>
@endsection
