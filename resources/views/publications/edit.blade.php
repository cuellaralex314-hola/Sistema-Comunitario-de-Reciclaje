@extends('layouts.app')

@section('title', 'Editar publicación')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <h1 class="text-3xl leading-none font-black tracking-[-0.035em] sm:text-4xl">{{ $heading }}</h1>
        <p class="mt-1 text-sm text-suave">Actualizá los datos de tu publicación.</p>
    </div>

    @include('publications._form')
</div>
@endsection
