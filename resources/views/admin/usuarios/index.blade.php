@extends('layouts.app')

@section('title', 'Usuarios y roles')

@section('content')
<div class="mx-auto max-w-7xl py-4">
    @include('admin.partials.menu')

    <div class="mb-8">
        <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Administración</p>
        <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Usuarios y roles</h1>
        <p class="mt-3 max-w-3xl text-lg text-suave">Cambiá el rol de cada usuario o desactivá su cuenta. Las cuentas desactivadas no pueden iniciar sesión, pero se conserva su historial.</p>
    </div>

    @if ($temporal = session('contrasena_temporal'))
        <div role="status" class="mb-6 rounded-xl border-2 border-tinta bg-lima p-4 shadow-cartel-sm">
            <p class="font-extrabold">Contraseña temporal de {{ $temporal['usuario'] }}:
                <code class="rounded-md border-2 border-tinta bg-white px-2 py-0.5 font-mono select-all">{{ $temporal['clave'] }}</code>
            </p>
            <p class="mt-2 text-sm">Anotala ahora: no se vuelve a mostrar. Pasásela en privado y pedile que la cambie desde «Mi cuenta».</p>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">{{ $errors->first() }}</div>
    @endif

    {{-- Filtros --}}
    <form method="GET" action="{{ route('admin.usuarios.index') }}" class="cartel mb-8 flex flex-wrap items-end gap-3 p-5">
        <div class="flex-1 min-w-[200px]">
            <label for="buscar" class="etiqueta">Buscar</label>
            <input type="search" id="buscar" name="buscar" value="{{ $filtros['buscar'] ?? '' }}" placeholder="Nombre, apellido o email"
                   class="campo">
        </div>
        <div>
            <label for="rol" class="etiqueta">Rol</label>
            <select id="rol" name="rol" class="px-3 py-2 border-2 border-tinta rounded-md">
                <option value="">Todos</option>
                @foreach ($roles as $rol)
                    <option value="{{ $rol->id }}" @selected(($filtros['rol'] ?? null) == $rol->id)>{{ ucfirst($rol->nombre) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="estado" class="etiqueta">Estado</label>
            <select id="estado" name="estado" class="px-3 py-2 border-2 border-tinta rounded-md">
                <option value="">Todos</option>
                <option value="activos" @selected(($filtros['estado'] ?? null) === 'activos')>Activos</option>
                <option value="inactivos" @selected(($filtros['estado'] ?? null) === 'inactivos')>Dados de baja</option>
            </select>
        </div>
        <button type="submit" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro">Filtrar</button>
        @if (array_filter($filtros))
            <a href="{{ route('admin.usuarios.index') }}" class="py-2 text-sm text-suave hover:underline">Limpiar</a>
        @endif
    </form>

    {{-- Tabla --}}
    <div class="cartel overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b-2 border-tinta bg-papel text-left text-xs tracking-wider uppercase">
                    <th class="px-4 py-3 font-extrabold">Usuario</th>
                    <th class="px-4 py-3 font-extrabold">Barrio</th>
                    <th class="px-4 py-3 font-extrabold">Rol</th>
                    <th class="px-4 py-3 font-extrabold">Estado</th>
                    <th class="px-4 py-3 font-extrabold">Cuenta</th>
                </tr>
            </thead>
            <tbody class="divide-y-2 divide-dashed divide-tinta/15">
                @forelse ($usuarios as $usuario)
                    @php($esYo = $usuario->is(auth()->user()))
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-tinta">{{ $usuario->name }} {{ $usuario->apellido }} @if ($esYo)<span class="text-xs text-suave">(vos)</span>@endif</p>
                            <p class="text-suave">{{ $usuario->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-tinta">{{ $usuario->barrio?->nombre ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if ($esYo)
                                <span class="capitalize">{{ $usuario->rol->nombre }}</span>
                            @else
                                <form method="POST" action="{{ route('admin.usuarios.rol', $usuario) }}" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="rol-{{ $usuario->id }}" class="sr-only">Rol de {{ $usuario->name }}</label>
                                    <select id="rol-{{ $usuario->id }}" name="rol_id" class="px-2 py-1 border-2 border-tinta rounded-md">
                                        @foreach ($roles as $rol)
                                            <option value="{{ $rol->id }}" @selected($usuario->rol_id === $rol->id)>{{ ucfirst($rol->nombre) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg border-2 border-tinta bg-white px-3 py-1 font-extrabold hover:bg-lima">Guardar</button>
                                </form>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($usuario->activo)
                                <span class="rounded-md border-2 border-tinta bg-lima px-2 py-0.5 text-xs font-extrabold">Activo</span>
                            @else
                                <span class="px-2 py-1 rounded-full bg-papel text-tinta text-xs font-semibold">Dado de baja</span>
                            @endif
                        </td>
                        <td class="py-3">
                            @unless ($esYo)
                                <form method="POST" action="{{ route('admin.usuarios.estado', $usuario) }}"
                                      onsubmit="return confirm({{ \Illuminate\Support\Js::from(($usuario->activo ? '¿Desactivar' : '¿Reactivar').' la cuenta de '.$usuario->name.' '.$usuario->apellido.'?') }});">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        @class([
                                            'rounded-lg border-2 border-tinta px-3 py-1 text-sm font-extrabold',
                                            'bg-red-100 text-red-800 hover:bg-red-200' => $usuario->activo,
                                            'bg-white hover:bg-lima' => ! $usuario->activo,
                                        ])>
                                        {{ $usuario->activo ? 'Desactivar' : 'Reactivar' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.usuarios.contrasena', $usuario) }}" class="mt-2"
                                      onsubmit="return confirm({{ \Illuminate\Support\Js::from('¿Restablecer la contraseña de '.$usuario->name.' '.$usuario->apellido.'? La actual deja de funcionar y se cierran sus sesiones.') }});">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-bold whitespace-nowrap underline underline-offset-2 hover:text-marca">Restablecer contraseña</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-suave">No hay usuarios que coincidan con la búsqueda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $usuarios->links() }}
    </div>
</div>
@endsection
