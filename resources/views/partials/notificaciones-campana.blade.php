@php
    // $notificaciones y $noLeidasCount vienen de CampanaNotificacionesComposer.
    $notificacionesLista = collect($notificaciones ?? []);
    $noLeidasCount = $noLeidasCount ?? 0;
@endphp

<div class="relative" id="campana-notificaciones-wrapper">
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

        @if ($noLeidasCount > 0)
            <span
                id="badge-no-leidas"
                class="absolute -right-2 -top-2 inline-flex h-6 min-w-6 items-center justify-center rounded-full border-2 border-tinta bg-lima px-1 text-xs font-black text-tinta"
            >
                {{ $noLeidasCount }}
            </span>
        @endif
    </button>

    <div
        id="dropdown-notificaciones"
        class="fixed inset-x-4 top-20 z-50 hidden overflow-hidden rounded-2xl border-2 border-tinta bg-white shadow-cartel sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-3 sm:w-[min(22rem,calc(100vw-2rem))]"
    >
        <div class="flex items-center justify-between border-b border-tinta/20 px-4 py-3">
            <div class="flex items-center gap-2">
                <h2 class="text-sm font-semibold text-tinta">Notificaciones</h2>
                @if ($noLeidasCount > 0)
                    <span class="rounded-full bg-lima px-2 py-0.5 text-[11px] font-semibold text-marca-oscuro">
                        {{ $noLeidasCount }} nuevas
                    </span>
                @endif
            </div>

            @if (auth()->check() && $noLeidasCount > 0)
                <form method="POST" action="{{ route('notificaciones.leer-todas') }}">
                    @csrf
                    <button type="submit" class="text-xs font-medium text-marca-oscuro hover:underline focus:outline-none focus:ring-2 focus:ring-marca">
                        Marcar todas como leídas
                    </button>
                </form>
            @else
                <span class="text-xs font-medium text-suave">
                    Actualizadas
                </span>
            @endif
        </div>

        <div class="max-h-80 divide-y divide-tinta/15 overflow-y-auto">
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
                <div class="px-4 py-8 text-center text-xs text-suave">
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