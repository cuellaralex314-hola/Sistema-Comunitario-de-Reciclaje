@extends('layouts.app')

@section('title', 'Página no encontrada')

@section('content')
<div class="mx-auto max-w-lg space-y-5 py-16 text-center">
    <p class="inline-block -rotate-3 rounded-2xl border-2 border-tinta bg-lima px-6 py-2 text-7xl font-black tracking-tighter shadow-cartel">404</p>
    <h1 class="text-3xl font-black tracking-tight">Página no encontrada</h1>
    <p class="text-lg text-suave">
        La página que buscás no existe o se movió. Volvé al inicio para seguir reciclando.
    </p>
    <a href="{{ route('home') }}" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro">Volver al inicio</a>
</div>
@endsection
