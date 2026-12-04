@php
    // $notificaciones y $noLeidasCount vienen de CampanaNotificacionesComposer.
    $notificacionesLista = collect($notificaciones ?? []);
    $noLeidasCount = $noLeidasCount ?? 0;
@endphp

<div
    class="relative"
    id="campana-notificaciones-wrapper"
    @auth
        data-usuario-id="{{ auth()->id() }}"
        data-url-abrir="{{ route('notificaciones.abrir', '__ID__') }}"
    @endauth
>
    <button
        type="button"
        id="btn-campana-notificaciones"
        aria-expanded="false"
        aria-controls="dropdown-notificaciones"
        class="relative inline-flex h-11 w-11 items-center justify-center rounded-xl border-2 border-tinta bg-white text-tinta shadow-cartel-sm transition hover:-translate-x-0.5 hover:-translate-y-0.5 hover:shadow-cartel focus:outline-none focus-visible:outline-3 focus-visible:outline-marca"
        title="Notificaciones"
        aria-label="Notificaciones"
    >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
        </svg>

        {{-- Siempre presente (oculto con 0) para que el tiempo real pueda mostrarlo. --}}
        <span
            id="badge-no-leidas"
            class="absolute -right-2 -top-2 inline-flex h-6 min-w-6 items-center justify-center rounded-full border-2 border-tinta bg-lima px-1 text-xs font-black text-tinta"
            @if ($noLeidasCount === 0) hidden @endif
        >
            {{ $noLeidasCount }}
        </span>
    </button>

    <div
        id="dropdown-notificaciones"
        class="fixed inset-x-4 top-20 z-50 hidden overflow-hidden rounded-2xl border-2 border-tinta bg-white shadow-cartel sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-3 sm:w-[min(22rem,calc(100vw-2rem))]"
    >
        <div class="flex items-center justify-between border-b border-tinta/20 px-4 py-3">
            <div class="flex items-center gap-2">
                <h2 class="text-sm font-semibold text-tinta">Notificaciones</h2>
                <span id="pill-no-leidas" class="rounded-full bg-lima px-2 py-0.5 text-[11px] font-semibold text-marca-oscuro" @if ($noLeidasCount === 0) hidden @endif>
                    {{ $noLeidasCount }} nuevas
                </span>
            </div>

            {{-- Solo con no leídas (si llega una en vivo y no había, aparece al recargar). --}}
            @if (auth()->check() && $noLeidasCount > 0)
                <form method="POST" action="{{ route('notificaciones.leer-todas') }}">
                    @csrf
                    <button type="submit" class="text-xs font-medium text-marca-oscuro hover:underline focus:outline-none focus:ring-2 focus:ring-marca">
                        Marcar todas como leídas
                    </button>
                </form>
            @endif
            <span id="texto-actualizadas" class="text-xs font-medium text-suave" @if (auth()->check() && $noLeidasCount > 0) hidden @endif>
                Actualizadas
            </span>
        </div>

        <div id="lista-notificaciones" class="max-h-80 divide-y divide-tinta/15 overflow-y-auto">
            @forelse ($notificacionesLista as $notif)
                <a
                    href="{{ $notif->url ?? '#' }}"
                    class="block px-4 py-3 transition hover:bg-papel {{ empty($notif->leida) ? 'bg-lima' : '' }}"
                >
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-xs font-semibold text-tinta">
                            @if (empty($notif->leida))
                                <span class="mr-1.5 inline-block h-2 w-2 rounded-full bg-marca"></span>
                            @endif
                            {{ $notif->titulo }}
                        </p>
                        <span class="shrink-0 text-[11px] text-suave">{{ $notif->hace }}</span>
                    </div>
                    <p class="mt-1 text-xs text-suave">{{ $notif->detalle }}</p>
                </a>
            @empty
                <div id="notificaciones-vacio" class="px-4 py-8 text-center text-xs text-suave">
                    No tenés notificaciones por el momento.
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const wrapper = document.getElementById('campana-notificaciones-wrapper');
        const btn = document.getElementById('btn-campana-notificaciones');
        const dropdown = document.getElementById('dropdown-notificaciones');

        if (!wrapper || !btn || !dropdown) return;

        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden', !isHidden);
            btn.setAttribute('aria-expanded', String(isHidden));
        });

        document.addEventListener('click', (e) => {
            if (!wrapper.contains(e.target)) {
                dropdown.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                dropdown.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    });
</script>
{{-- Tiempo real: escucha el canal privado del usuario (Laravel Reverb + Echo). --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const wrapper = document.getElementById('campana-notificaciones-wrapper');
        const usuarioId = wrapper?.dataset.usuarioId;

        // Sin sesión o sin Echo (Reverb no configurado) la campana funciona como antes.
        if (!usuarioId || !window.Echo) return;

        const badge = document.getElementById('badge-no-leidas');
        const pill = document.getElementById('pill-no-leidas');
        const textoActualizadas = document.getElementById('texto-actualizadas');
        const lista = document.getElementById('lista-notificaciones');

        const sumarNoLeida = () => {
            const total = (parseInt(badge.textContent, 10) || 0) + 1;
            badge.textContent = total;
            pill.textContent = `${total} nuevas`;
            badge.hidden = false;
            pill.hidden = false;
            textoActualizadas.hidden = true;
        };

        // Misma estructura que los avisos que arma Blade arriba (no leído).
        // Se usa textContent para no interpretar HTML que venga en los datos.
        const crearItem = (aviso) => {
            const enlace = document.createElement('a');
            enlace.href = wrapper.dataset.urlAbrir.replace('__ID__', encodeURIComponent(aviso.id));
            enlace.className = 'block px-4 py-3 transition hover:bg-papel bg-lima';

            const cabecera = document.createElement('div');
            cabecera.className = 'flex items-start justify-between gap-2';

            const titulo = document.createElement('p');
            titulo.className = 'text-xs font-semibold text-tinta';
            const punto = document.createElement('span');
            punto.className = 'mr-1.5 inline-block h-2 w-2 rounded-full bg-marca';
            titulo.append(punto, aviso.titulo ?? 'Aviso');

            const hace = document.createElement('span');
            hace.className = 'shrink-0 text-[11px] text-suave';
            hace.textContent = 'ahora';

            const detalle = document.createElement('p');
            detalle.className = 'mt-1 text-xs text-suave';
            detalle.textContent = aviso.detalle ?? '';

            cabecera.append(titulo, hace);
            enlace.append(cabecera, detalle);

            return enlace;
        };

        window.Echo.private(`App.Models.User.${usuarioId}`).notification((aviso) => {
            document.getElementById('notificaciones-vacio')?.remove();
            lista.prepend(crearItem(aviso));

            // La campana lista como máximo 10, igual que al cargar la página.
            while (lista.children.length > 10) lista.lastElementChild.remove();

            sumarNoLeida();
        });
    });
</script>
