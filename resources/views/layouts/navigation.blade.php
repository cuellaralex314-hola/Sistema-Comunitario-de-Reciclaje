<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="font-bold text-xl text-green-600 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                            </path>
                        </svg>
                        BarrioVerde
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center px-1 pt-1 border-b-2 border-green-500 text-sm font-medium leading-5 text-gray-900">
                        Inicio
                    </a>

                    <a href="{{ route('categories.index') }}"
                        class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        Guia de Categorias
                    </a>

                    <a
                        href="{{ Route::has('puntos.index') ? route('puntos.index') : url('/puntos-recepcion') }}"
                        class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        Puntos de Recepción
                    </a>

                    @auth
                        <a href="{{ route('publications.index') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300">
                            Publicaciones
                        </a>
                        {{-- El admin va al listado general; el resto, a sus propias solicitudes (T36). --}}
                        <a href="{{ auth()->user()->can('solicitudes.gestionar') ? route('admin.solicitudes.index') : route('solicitudes.index') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300">
                            Solicitudes
                        </a>
                        @can('usuarios.gestionar')
                            <a href="{{ route('admin.panel') }}"
                                class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-green-700 hover:text-green-800 hover:border-green-300">
                                Panel admin
                            </a>
                        @endcan
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="text-sm font-medium text-gray-500 hover:text-red-600 transition">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                @else
                    <div class="space-x-4">
                        <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-gray-900 font-medium">Iniciar sesión</a>
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 transition">
                            Registrarse
                        </a>
                    </div>
                @endauth
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button type="button" data-mobile-menu-toggle aria-controls="mobile-menu" aria-expanded="false"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path data-menu-icon="open" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path data-menu-icon="close" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('home') }}"
                class="block w-full ps-3 pe-4 py-2 border-l-4 border-green-400 text-start text-base font-medium text-green-700 bg-green-50">
                Inicio
            </a>
            <a href="{{ route('categories.index') }}"
                class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">
                Guia de Categorias
            </a>
            <a
                href="{{ Route::has('puntos.index') ? route('puntos.index') : url('/puntos-recepcion') }}"
                class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">
                Puntos de Recepción
            </a>

            @auth
                <a href="{{ route('publications.index') }}"
                    class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">
                    Publicaciones
                </a>
                <a href="{{ auth()->user()->can('solicitudes.gestionar') ? route('admin.solicitudes.index') : route('solicitudes.index') }}"
                    class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">
                    Solicitudes
                </a>
                @can('usuarios.gestionar')
                    <a href="{{ route('admin.panel') }}"
                        class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-green-700 hover:text-green-800 hover:bg-green-50">
                        Panel admin
                    </a>
                @endcan
            @endauth
        </div>
        <div class="border-t border-gray-200 pt-4 pb-3">
            @auth
                <div class="px-4">
                    <p class="text-base font-medium text-gray-800">{{ Auth::user()->name }}</p>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit"
                            class="text-base font-medium text-gray-600 hover:text-red-600">
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            @else
                <div class="space-y-1 px-4">
                    <a href="{{ route('login') }}"
                        class="block w-full rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}"
                        class="block w-full rounded-md bg-green-600 px-3 py-2 text-base font-semibold text-white hover:bg-green-700">
                        Registrarse
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>