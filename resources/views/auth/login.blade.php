@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="mx-auto grid max-w-4xl overflow-hidden rounded-[28px] border-2 border-tinta bg-white shadow-cartel-lg md:grid-cols-2">
    {{-- Lado del cartel: mensaje de bienvenida --}}
    <div class="flex flex-col justify-between gap-8 bg-lima p-8 sm:p-10 md:border-r-2 md:border-tinta">
        <p class="inline-block w-fit -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">BarrioVerde</p>
        <p class="text-4xl leading-[0.95] font-black tracking-[-0.04em] sm:text-5xl">Qué bueno verte de nuevo.</p>
        <p class="font-semibold">Seguí tus retiros, publicá materiales y enterate de cada novedad.</p>
    </div>

    {{-- Formulario --}}
    <div class="p-8 sm:p-10">
        <h1 class="mb-6 text-3xl font-black tracking-tight">Iniciar Sesión</h1>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="etiqueta">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    @class(['campo', 'campo-error' => $errors->has('email')])>
                @error('email')
                    <p class="texto-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="etiqueta">Contraseña</label>
                <input type="password" id="password" name="password" required autocomplete="current-password"
                    @class(['campo', 'campo-error' => $errors->has('password')])>
                @error('password')
                    <p class="texto-error">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex min-h-11 items-center gap-3 text-sm font-semibold">
                <input type="checkbox" name="remember" class="h-5 w-5 rounded border-2 border-tinta accent-marca">
                Recordarme
            </label>

            <button type="submit" class="btn-cartel w-full bg-marca text-lg text-white hover:bg-marca-oscuro">Ingresar</button>
        </form>

        <p class="mt-6 text-center text-sm font-medium text-suave">
            ¿Olvidaste tu contraseña? Pedile al administrador que te la restablezca.
        </p>

        <p class="mt-3 text-center text-sm font-medium text-suave">
            ¿No tenés cuenta?
            <a href="{{ route('register') }}" class="font-extrabold text-tinta underline underline-offset-4 hover:text-marca">Registrate acá</a>
        </p>
    </div>
</div>
@endsection
