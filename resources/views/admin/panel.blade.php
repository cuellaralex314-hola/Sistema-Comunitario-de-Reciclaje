@extends('layouts.app')

@section('title', 'Panel de administración')

@section('content')
<div class="mx-auto max-w-7xl py-4">
    @include('admin.partials.menu')

    <div class="mb-8">
        <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Administración</p>
        <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Panel de administración</h1>
        <p class="mt-3 text-lg text-suave">Solo el administrador puede ver esta sección.</p>
    </div>

    <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="cartel p-5">
            <p class="text-sm font-extrabold tracking-wider uppercase">Usuarios registrados</p>
            <p class="mt-2 text-5xl leading-none font-black">{{ $totalUsuarios }}</p>
        </div>
        <div class="rounded-[22px] border-2 border-tinta bg-lima p-5 shadow-cartel">
            <p class="text-sm font-extrabold tracking-wider uppercase">Usuarios activos</p>
            <p class="mt-2 text-5xl leading-none font-black">{{ $usuariosActivos }}</p>
        </div>
        <div class="cartel p-5">
            <p class="text-sm font-extrabold tracking-wider uppercase">Dados de baja</p>
            <p class="mt-2 text-5xl leading-none font-black text-suave">{{ $totalUsuarios - $usuariosActivos }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <section class="cartel p-6" aria-labelledby="titulo-roles">
            <h2 id="titulo-roles" class="mb-4 text-2xl font-black tracking-tight">Usuarios por rol</h2>
            <ul class="divide-y-2 divide-dashed divide-tinta/20">
                @foreach ($usuariosPorRol as $rol)
                    <li class="flex items-center justify-between py-3">
                        <span class="font-semibold capitalize">{{ $rol->nombre }}</span>
                        <span class="rounded-lg border-2 border-tinta bg-papel px-3 py-0.5 font-black">{{ $rol->users_count }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- Accesos directos: se muestran según los permisos del rol (Gates de T05). --}}
        <section class="cartel p-6" aria-labelledby="titulo-accesos">
            <h2 id="titulo-accesos" class="mb-4 text-2xl font-black tracking-tight">Accesos directos</h2>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @can('solicitudes.gestionar')
                    <a href="{{ route('admin.solicitudes.index') }}" class="btn-cartel justify-start bg-lima">Solicitudes de retiro</a>
                @endcan
                @can('puntos.gestionar')
                    <a href="{{ route('admin.puntos-verdes.index') }}" class="btn-cartel justify-start bg-white">Puntos de recepción</a>
                    <a href="{{ route('admin.sugerencias.index') }}" class="btn-cartel justify-start bg-white">Sugerencias de puntos</a>
                @endcan
                @can('categorias.gestionar')
                    <a href="{{ route('admin.categorias.index') }}" class="btn-cartel justify-start bg-white">Guía de categorías</a>
                @endcan
                @can('estadisticas.ver')
                    <a href="{{ route('admin.estadisticas') }}" class="btn-cartel justify-start bg-white">Estadísticas</a>
                @endcan
                @can('usuarios.gestionar')
                    <a href="{{ route('admin.usuarios.index') }}" class="btn-cartel justify-start bg-white">Usuarios y roles</a>
                @endcan
            </div>
        </section>
    </div>
</div>
@endsection
