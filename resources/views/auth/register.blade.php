@extends('layouts.app')

@section('title', 'Registro de Vecino')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-8 text-center">
        <p class="mb-4 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Sumate al barrio</p>
        <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Crear Cuenta de Vecino</h1>
        <p class="mt-3 text-lg text-suave">Es gratis. Con tu cuenta podés pedir retiros a domicilio.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="cartel grid gap-5 p-8 sm:grid-cols-2 sm:p-10">
        @csrf

        <div>
            <label for="name" class="etiqueta">Nombre</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="80" autocomplete="given-name"
                @class(['campo', 'campo-error' => $errors->has('name')])>
            @error('name')
                <p class="texto-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="apellido" class="etiqueta">Apellido</label>
            <input type="text" id="apellido" name="apellido" value="{{ old('apellido') }}" required maxlength="80" autocomplete="family-name"
                @class(['campo', 'campo-error' => $errors->has('apellido')])>
            @error('apellido')
                <p class="texto-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="barrio_id" class="etiqueta">Barrio</label>
            <select id="barrio_id" name="barrio_id" required @class(['campo', 'campo-error' => $errors->has('barrio_id')])>
                <option value="" disabled @selected(! old('barrio_id'))>Elegí tu barrio</option>
                @foreach ($barrios as $barrio)
                    <option value="{{ $barrio->id }}" @selected(old('barrio_id') == $barrio->id)>{{ $barrio->nombre }}</option>
                @endforeach
            </select>
            @error('barrio_id')
                <p class="texto-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="email" class="etiqueta">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email"
                @class(['campo', 'campo-error' => $errors->has('email')])>
            @error('email')
                <p class="texto-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="etiqueta">Contraseña</label>
            <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password"
                aria-describedby="ayuda-password" @class(['campo', 'campo-error' => $errors->has('password')])>
            <p id="ayuda-password" class="mt-1.5 text-sm text-suave">Mínimo 8 caracteres.</p>
            @error('password')
                <p class="texto-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="etiqueta">Confirmar contraseña</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" class="campo">
        </div>

        <div class="sm:col-span-2">
            <button type="submit" class="btn-cartel w-full bg-marca text-lg text-white hover:bg-marca-oscuro">Registrarse</button>
            <p class="mt-5 text-center text-sm font-medium text-suave">
                ¿Ya tenés cuenta?
                <a href="{{ route('login') }}" class="font-extrabold text-tinta underline underline-offset-4 hover:text-marca">Iniciá sesión</a>
            </p>
        </div>
    </form>
</div>
@endsection
