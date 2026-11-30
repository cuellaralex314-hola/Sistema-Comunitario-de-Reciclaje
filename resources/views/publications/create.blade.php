@extends('layouts.app')

@section('title', 'Publicar material reciclable')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">{{ $heading }}</h1>
        <p class="mt-1 text-sm text-gray-600">Completá los datos del material que querés ofrecer.</p>
    </div>

    @include('publications._form')
</div>
@endsection
