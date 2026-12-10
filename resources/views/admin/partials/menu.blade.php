{{-- Menú de secciones del panel admin. Cada sección aparece solo si el rol tiene el permiso. --}}
@php
    $secciones = [
        ['ruta' => 'admin.panel', 'activa' => 'admin.panel', 'texto' => 'Resumen', 'permiso' => null],
        ['ruta' => 'admin.solicitudes.index', 'activa' => 'admin.solicitudes.*', 'texto' => 'Solicitudes', 'permiso' => 'solicitudes.gestionar'],
        ['ruta' => 'admin.puntos-verdes.index', 'activa' => 'admin.puntos-verdes.*', 'texto' => 'Puntos verdes', 'permiso' => 'puntos.gestionar'],
        ['ruta' => 'admin.sugerencias.index', 'activa' => 'admin.sugerencias.*', 'texto' => 'Sugerencias', 'permiso' => 'puntos.gestionar'],
        ['ruta' => 'admin.categorias.index', 'activa' => 'admin.categorias.*', 'texto' => 'Categorías', 'permiso' => 'categorias.gestionar'],
        ['ruta' => 'admin.estadisticas', 'activa' => 'admin.estadisticas', 'texto' => 'Estadísticas', 'permiso' => 'estadisticas.ver'],
        ['ruta' => 'admin.usuarios.index', 'activa' => 'admin.usuarios.*', 'texto' => 'Usuarios y roles', 'permiso' => 'usuarios.gestionar'],
    ];
@endphp
<nav aria-label="Secciones del panel" class="mb-8 flex flex-wrap gap-2 border-b-2 border-dashed border-tinta/25 pb-4">
    @foreach ($secciones as $seccion)
        @if (is_null($seccion['permiso']) || auth()->user()->can($seccion['permiso']))
            <a href="{{ route($seccion['ruta']) }}"
               @class([
                   'inline-flex min-h-11 items-center rounded-xl border-2 px-4 text-sm font-extrabold transition',
                   'border-tinta bg-tinta text-lima' => request()->routeIs($seccion['activa']),
                   'border-tinta bg-white hover:-translate-y-0.5 hover:shadow-cartel-sm' => ! request()->routeIs($seccion['activa']),
               ])>
                {{ $seccion['texto'] }}
            </a>
        @endif
    @endforeach
</nav>
