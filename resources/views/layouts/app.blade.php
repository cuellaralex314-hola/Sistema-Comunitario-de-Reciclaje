<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BarrioVerde') }}@hasSection('title') - @yield('title')@endif</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=archivo:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-papel text-tinta flex flex-col min-h-screen">

    <header class="sticky top-0 z-40 border-b-2 border-tinta bg-papel">
        @include('layouts.navigation')
    </header>

    <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('status'))
            <div id="flash-status-alert"
                role="status"
                class="mb-6 rounded-xl border-2 border-tinta bg-lima p-4 font-semibold shadow-cartel-sm transition-opacity duration-500">
                {{ session('status') }}
            </div>

            <script>
                setTimeout(() => {
                    const alertEl = document.getElementById('flash-status-alert');
                    if (!alertEl) return;
                    alertEl.classList.add('opacity-0');
                    setTimeout(() => alertEl.remove(), 500);
                }, 5000);
            </script>
        @endif

        @yield('content')
    </main>

    <footer class="bg-tinta text-papel">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-8 sm:px-6 lg:px-8">
            <p class="text-2xl font-black tracking-tight">BarrioVerde</p>
            <div class="text-sm text-papel/80 sm:text-right">
                <p>&copy; {{ date('Y') }} Sistema Comunitario de Gestión y Reciclaje de Residuos · TUP UTN Formosa</p>
                <p>Contacto: <a href="mailto:barrioverde.formosa@gmail.com" class="underline underline-offset-2">barrioverde.formosa@gmail.com</a></p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>