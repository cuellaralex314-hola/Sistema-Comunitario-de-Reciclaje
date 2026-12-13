@php
    // Enlaces del menú (escritorio y móvil): [texto, url, ¿es la sección actual?].
    $usuario = auth()->user();
    $esVecino = (int) $usuario?->rol_id === \App\Models\Rol::VECINO;

    $enlaces = [
        ['Inicio', $esVecino ? route('vecino.inicio') : route('home'), request()->routeIs('home', 'vecino.inicio')],
        ['Guía de Categorías', route('categories.index'), request()->routeIs('categories.*')],
        ['Puntos de Recepción', route('puntos-verdes.index'), request()->routeIs('puntos-verdes.*')],
    ];

    if ($usuario && (int) $usuario->rol_id === \App\Models\Rol::RECOLECTOR) {
        // El recolector no publica ni pide retiros: solo ve los que le asignaron.
        $enlaces[] = ['Mis retiros', route('recolector.retiros.index'), request()->routeIs('recolector.*')];
    } elseif ($usuario) {
        // Publicaciones solo para quien puede publicar (vecinos): el admin no publica materiales.
        if ($usuario->can('create', \App\Models\Material::class)) {
            $enlaces[] = ['Publicaciones', route('publications.index'), request()->routeIs('publications.*')];
            $enlaces[] = ['Del barrio', route('publicaciones.barrio'), request()->routeIs('publicaciones.barrio')];
        }
        // El admin va al listado general; el resto, a sus propias solicitudes (T36).
        $enlaces[] = [
            'Solicitudes',
            $usuario->can('solicitudes.gestionar') ? route('admin.solicitudes.index') : route('solicitudes.index'),
            request()->routeIs('solicitudes.*', 'admin.solicitudes.*'),
        ];

        if ($usuario->can('usuarios.gestionar')) {
            $enlaces[] = [
                'Panel admin',
                route('admin.panel'),
                request()->routeIs('admin.*') && ! request()->routeIs('admin.solicitudes.*'),
            ];
        }
    }
@endphp
<nav aria-label="Principal">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-18 items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                {{-- Logo: hoja blanca sobre un cuadrado verde con borde y sombra de cartel --}}
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
                    <span class="grid h-10 w-10 place-items-center rounded-xl border-2 border-tinta bg-marca shadow-cartel-sm">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 19c0-8 5-13 14-14-1 9-6 14-14 14zM5 19l7-7" stroke="#F4F8EF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="text-xl font-black tracking-tight">BarrioVerde</span>
                </a>

                <div class="hidden items-center gap-1 xl:flex">
                    @foreach ($enlaces as [$texto, $url, $activo])
                        <a href="{{ $url }}" @if ($activo) aria-current="page" @endif
                            @class([
                                'whitespace-nowrap rounded-lg border-2 px-3 py-1.5 text-sm font-bold transition',
                                'border-tinta bg-lima shadow-cartel-sm' => $activo,
                                'border-transparent text-suave hover:border-tinta hover:text-tinta' => ! $activo,
                            ])>{{ $texto }}</a>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    @include('partials.notificaciones-campana')

                    <div class="hidden items-center gap-3 xl:flex">
                        <a href="{{ route('cuenta.edit') }}" @if (request()->routeIs('cuenta.*')) aria-current="page" @endif
                            class="text-sm leading-tight font-bold underline-offset-4 hover:underline">{{ Auth::user()->name }}
                            <span class="block text-xs font-semibold whitespace-nowrap text-suave">Mi cuenta</span></a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm font-semibold text-suave underline-offset-4 hover:text-tinta hover:underline">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                @else
                    <div class="hidden items-center gap-4 xl:flex">
                        <a href="{{ route('login') }}" class="text-sm font-bold hover:underline">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="btn-cartel bg-lima text-sm">Registrarse</a>
                    </div>
                @endauth

                <button type="button" data-mobile-menu-toggle aria-controls="mobile-menu" aria-expanded="false"
                    aria-label="Abrir menú"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl border-2 border-tinta bg-white shadow-cartel-sm xl:hidden">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path data-menu-icon="open" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path data-menu-icon="close" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden border-t-2 border-tinta xl:hidden">
        <div class="space-y-1 px-4 py-3">
            @foreach ($enlaces as [$texto, $url, $activo])
                <a href="{{ $url }}" @if ($activo) aria-current="page" @endif
                    @class([
                        'block rounded-lg border-2 px-3 py-2 text-base font-bold',
                        'border-tinta bg-lima' => $activo,
                        'border-transparent text-suave hover:border-tinta' => ! $activo,
                    ])>{{ $texto }}</a>
            @endforeach
        </div>
        <div class="border-t-2 border-tinta px-4 py-4">
            @auth
                <p class="text-base font-bold">{{ Auth::user()->name }}</p>
                <a href="{{ route('cuenta.edit') }}" class="mt-2 block text-base font-semibold text-suave hover:text-tinta">Mi cuenta · Cambiar contraseña</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="text-base font-semibold text-suave hover:text-tinta">
                        Cerrar sesión
                    </button>
                </form>
            @else
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="btn-cartel bg-white">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn-cartel bg-lima">Registrarse</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
