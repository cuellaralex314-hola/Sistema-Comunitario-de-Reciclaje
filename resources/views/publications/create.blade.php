@extends('layouts.app')

@section('title', 'Publicar material reciclable')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <h1 class="text-3xl leading-none font-black tracking-[-0.035em] sm:text-4xl">{{ $heading }}</h1>
        <p class="mt-1 text-sm text-suave">Completá los datos del material que querés ofrecer.</p>
    </div>

    @include('publications._form')
</div>
@endsection
