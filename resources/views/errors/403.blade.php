@extends('layouts.app')

@section('title', 'Acceso denegado')

@section('content')
<div class="mx-auto max-w-lg space-y-5 py-16 text-center">
    <p class="inline-block -rotate-3 rounded-2xl border-2 border-tinta bg-red-200 px-6 py-2 text-7xl font-black tracking-tighter shadow-cartel">403</p>
    <h1 class="text-3xl font-black tracking-tight">Acceso denegado</h1>
    <p class="text-lg text-suave">
        {{ $exception->getMessage() ?: 'No tenés permiso para acceder a esta sección.' }}
    </p>
    <a href="{{ route('home') }}" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro">Volver al inicio</a>
</div>
@endsection
