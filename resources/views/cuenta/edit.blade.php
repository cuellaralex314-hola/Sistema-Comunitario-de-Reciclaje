@extends('layouts.app')

@section('title', 'Mi cuenta')

@section('content')
<div class="mx-auto max-w-xl py-4">
    <div class="mb-8">
        <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Mi cuenta</p>
        <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Cambiar contraseña</h1>
        <p class="mt-3 text-lg text-suave">{{ auth()->user()->name }} {{ auth()->user()->apellido }} · {{ auth()->user()->email }}</p>
    </div>

    <form method="POST" action="{{ route('cuenta.password') }}" class="cartel space-y-5 p-6 sm:p-8">
        @csrf
        @method('PUT')

        @foreach ([
            ['current_password', 'Contraseña actual', 'current-password'],
            ['password', 'Contraseña nueva', 'new-password'],
            ['password_confirmation', 'Repetí la contraseña nueva', 'new-password'],
        ] as [$campo, $etiqueta, $autocompletar])
            <div>
                <label for="{{ $campo }}" class="etiqueta">{{ $etiqueta }}</label>
                <input type="password" id="{{ $campo }}" name="{{ $campo }}" required autocomplete="{{ $autocompletar }}"
                    @if ($campo === 'password') minlength="8" aria-describedby="ayuda-password" @endif
                    @class(['campo', 'campo-error' => $errors->has($campo)])>
                @if ($campo === 'password')
                    <p id="ayuda-password" class="mt-1.5 text-sm text-suave">Mínimo 8 caracteres.</p>
                @endif
                @error($campo)
                    <p class="texto-error">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <button type="submit" class="btn-cartel w-full bg-marca text-white hover:bg-marca-oscuro">Guardar contraseña</button>
    </form>
</div>
@endsection
