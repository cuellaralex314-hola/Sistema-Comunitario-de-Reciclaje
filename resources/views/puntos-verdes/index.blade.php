@extends('layouts.app')

@section('content')
    {{-- $puntosVerdes viene de PuntoVerdeController: puntos activos cargados por el administrador. --}}

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Cabecera -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Mapa de la ciudad</p>
                <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Puntos Verdes de Reciclaje</h1>
                <p class="mt-3 text-lg text-suave">Encontrá los centros de recepción y sus horarios para reciclar en la ciudad.</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <span
                    class="inline-flex items-center gap-2 rounded-lg border-2 border-tinta bg-lima px-3 py-1.5 text-sm font-extrabold">
                    <span class="h-2.5 w-2.5 rounded-full border-2 border-tinta bg-marca" aria-hidden="true"></span>
                    Mapa interactivo
                </span>
            </div>
        </div>

        <!-- Contenedor Principal -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Mapa -->
            <div
                class="order-2 lg:order-1 lg:col-span-7 bg-white rounded-xl shadow-cartel border-2 border-tinta p-4 lg:sticky lg:top-6">
                <div id="map" class="h-[360px] w-full rounded-lg z-10 sm:h-[440px] lg:h-[620px]"></div>
            </div>

            <!-- Panel lateral con Puntos de Recepción -->
            <div
                class="order-1 lg:order-2 lg:col-span-5 bg-white rounded-xl shadow-cartel border-2 border-tinta p-6 flex flex-col justify-between">
                <div>
                    <h2 class="mb-4 text-2xl font-black tracking-tight">
                        Puntos de Recepción (<span id="contador-puntos">{{ count($puntosVerdes) }}</span>)
                    </h2>

                    <div class="space-y-4 max-h-80 overflow-y-auto pr-1 sm:max-h-[540px]">
                        @if ($puntosVerdes->isEmpty())
                            <p class="rounded-lg border-2 border-dashed border-tinta p-6 text-center text-sm text-suave">
                                Todavía no hay puntos verdes cargados.
                            </p>
                        @endif
                        @foreach ($puntosVerdes as $punto)
                            {{-- Es un <button>: se puede usar con el teclado (Tab para llegar, Enter o Espacio para centrar el mapa).
                                 Adentro van solo <span> porque un botón no puede contener <div>, <h3> ni <p>. --}}
                            <button type="button" data-map-point data-lat="{{ $punto['lat'] }}" data-lng="{{ $punto['lng'] }}" data-zoom="{{ $punto['zoom'] }}"
                                class="block w-full cursor-pointer rounded-lg border-2 border-tinta bg-papel p-3.5 text-left shadow-2xs transition hover:bg-lima focus-visible:bg-lima focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-marca">
                                <span class="flex items-start justify-between gap-2">
                                    <span class="flex flex-wrap gap-1">
                                        @forelse ($punto['categorias'] as $categoria)
                                            <span class="rounded-md border border-tinta/30 bg-lima px-2 py-0.5 text-xs font-bold text-tinta"
                                                @if ($categoria['color']) style="background-color: {{ $categoria['color'] }}22; color: {{ $categoria['color'] }}" @endif>
                                                {{ $categoria['nombre'] }}
                                            </span>
                                        @empty
                                            <span class="text-xs font-semibold px-2 py-0.5 rounded bg-papel text-suave">Multimaterial</span>
                                        @endforelse
                                    </span>
                                    @if ($punto['abierto'] === null)
                                        <span class="shrink-0 rounded-md border-2 border-tinta bg-papel px-2 py-0.5 text-xs font-extrabold">Ver horario</span>
                                    @else
                                        <span class="shrink-0 rounded-md border-2 border-tinta px-2 py-0.5 text-xs font-extrabold {{ $punto['abierto'] ? 'bg-lima' : 'bg-papel' }}">
                                            {{ $punto['abierto'] ? 'Abierto' : 'Cerrado' }}
                                        </span>
                                    @endif
                                </span>
                                <span data-point-title class="mt-1 block font-extrabold">{{ $punto['nombre'] }}</span>
                                <span data-point-address class="mt-0.5 block text-xs text-suave">{{ $punto['direccion'] }}</span>
                                <span data-point-hours class="mt-1 block text-xs text-suave">{{ $punto['horario'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs">
                    @can('usuarios.gestionar')
                        <a href="{{ route('admin.puntos-verdes.create') }}"
                            class="btn-cartel bg-marca text-white hover:bg-marca-oscuro inline-flex text-xs">
                            + Nuevo Punto Verde
                        </a>
                    @endcan

                    @auth
                        @unless(auth()->user()->can('usuarios.gestionar'))
                            <div class="text-right text-suave ml-auto">
                                <span>¿Conoces un nuevo punto de acopio en la ciudad?</span>
                                <button type="button" id="btn-abrir-sugerencia"
                                    class="font-medium text-marca-oscuro underline hover:text-marca-oscuro">
                                    Sugerir un nuevo punto verde
                                </button>
                            </div>
                        @endunless
                    @endauth
                </div>

                {{-- Modal para sugerir un nuevo punto verde --}}
                <div id="modal-sugerir-punto"
                    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                    <div class="bg-white rounded-xl shadow-lg max-w-md w-full p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-tinta">Sugerir un nuevo Punto Verde</h3>
                            <button type="button" id="btn-cerrar-sugerencia"
                                class="text-suave hover:text-suave text-xl leading-none">&times;</button>
                        </div>

                        <form id="form-sugerir-punto" class="space-y-3 text-sm" method="POST"
                            action="{{ route('puntos-verdes.sugerencias.store') }}" novalidate>
                            @csrf
                            <div id="errores-sugerencia" role="alert"
                                class="hidden rounded-lg border-2 border-tinta bg-red-100 p-3 font-semibold text-red-800"></div>
                            <div>
                                <label class="block font-medium text-tinta mb-1">Nombre o referencia del lugar</label>
                                <input type="text" name="nombre" required
                                    placeholder="Ej. Plaza San Martín / Centro Comunitario"
                                    class="w-full rounded-xl border-2 border-tinta px-3 py-2 focus:border-tinta focus:ring-marca">
                            </div>
                            <div>
                                <label class="block font-medium text-tinta mb-1">Dirección o barrio</label>
                                <input type="text" name="direccion" required placeholder="Ej. Av. 25 de Mayo 450, Formosa"
                                    class="w-full rounded-xl border-2 border-tinta px-3 py-2 focus:border-tinta focus:ring-marca">
                            </div>
                            <div>
                                <label class="block font-medium text-tinta mb-1">Materiales que recibe</label>
                                <input type="text" name="materiales" required placeholder="Ej. Plásticos, Cartón, Vidrio"
                                    class="w-full rounded-xl border-2 border-tinta px-3 py-2 focus:border-tinta focus:ring-marca">
                            </div>
                            <div>
                                <label class="block font-medium text-tinta mb-1">Horarios (opcional)</label>
                                <input type="text" name="horarios" placeholder="Ej. Lunes a Viernes de 08:00 a 18:00"
                                    class="w-full rounded-xl border-2 border-tinta px-3 py-2 focus:border-tinta focus:ring-marca">
                            </div>

                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" id="btn-cancelar-sugerencia"
                                    class="btn-cartel bg-white">
                                    Cancelar
                                </button>
                                <button type="submit" id="btn-enviar-sugerencia"
                                    class="btn-cartel bg-marca text-white hover:bg-marca-oscuro disabled:opacity-60">
                                    Enviar sugerencia
                                </button>
                            </div>
                        </form>

                        <div id="mensaje-sugerencia-enviada"
                            class="hidden rounded-lg bg-lima border border-tinta p-4 text-sm text-marca-oscuro">
                            ¡Gracias por tu aporte! Tu sugerencia fue enviada para que un administrador la revise.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const map = L.map('map');

            // Capa de OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const pointCards = document.querySelectorAll('[data-map-point]');
            const contadorPuntos = document.getElementById('contador-puntos');
            if (contadorPuntos) {
                contadorPuntos.textContent = pointCards.length;
            }
            const markers = [];
            // Escapa el texto antes de meterlo en el popup (los datos los carga el admin).
            const escapar = (texto) => texto.replace(/[&<>"']/g, (c) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[c]);

            pointCards.forEach(card => {
                const lat = Number(card.dataset.lat);
                const lng = Number(card.dataset.lng);
                const title = card.querySelector('[data-point-title]').textContent.trim();
                const address = card.querySelector('[data-point-address]').textContent.trim();
                const hours = card.querySelector('[data-point-hours]').textContent.trim();
                const marker = L.marker([lat, lng]).addTo(map);

                marker.bindPopup(`<b>${escapar(title)}</b><br>${escapar(address)}<br><small>${escapar(hours)}</small>`);
                markers.push(marker);
                card.addEventListener('click', () => {
                    map.setView([lat, lng], Number(card.dataset.zoom) || 15);
                    marker.openPopup();
                });
            });

            if (markers.length > 0) {
                map.fitBounds(L.featureGroup(markers).getBounds().pad(0.1), { maxZoom: 14 });
            } else {
                // Sin puntos: se centra en Formosa capital.
                map.setView([-26.1849, -58.1731], 13);
            }

            // Forzar actualización del tamaño del mapa
            setTimeout(function () {
                map.invalidateSize();
            }, 200);

            const modalSugerir = document.getElementById('modal-sugerir-punto');
            const btnAbrirSugerir = document.getElementById('btn-abrir-sugerencia');
            const btnCerrarSugerir = document.getElementById('btn-cerrar-sugerencia');
            const btnCancelarSugerir = document.getElementById('btn-cancelar-sugerencia');
            const formSugerir = document.getElementById('form-sugerir-punto');
            const msgEnviada = document.getElementById('mensaje-sugerencia-enviada');

            const cajaErrores = document.getElementById('errores-sugerencia');
            const btnEnviar = document.getElementById('btn-enviar-sugerencia');

            const mostrarErrores = (mensajes) => {
                cajaErrores.replaceChildren(...mensajes.map((texto) => {
                    const p = document.createElement('p');
                    p.textContent = texto;
                    return p;
                }));
                cajaErrores.classList.toggle('hidden', mensajes.length === 0);
            };

            const abrirModal = () => {
                mostrarErrores([]);
                msgEnviada?.classList.add('hidden');
                formSugerir?.classList.remove('hidden');
                formSugerir?.reset();
                modalSugerir?.classList.remove('hidden');
            };

            const cerrarModal = () => modalSugerir?.classList.add('hidden');

            btnAbrirSugerir?.addEventListener('click', abrirModal);
            btnCerrarSugerir?.addEventListener('click', cerrarModal);
            btnCancelarSugerir?.addEventListener('click', cerrarModal);
            modalSugerir?.addEventListener('click', (e) => {
                if (e.target === modalSugerir) cerrarModal();
            });

            // Envía la sugerencia al servidor: queda guardada y se avisa a los admins.
            formSugerir?.addEventListener('submit', async (e) => {
                e.preventDefault();
                mostrarErrores([]);
                btnEnviar.disabled = true;

                try {
                    const respuesta = await fetch(formSugerir.action, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: new FormData(formSugerir),
                    });

                    if (respuesta.ok) {
                        formSugerir.classList.add('hidden');
                        msgEnviada?.classList.remove('hidden');
                        setTimeout(cerrarModal, 2200);
                        return;
                    }

                    if (respuesta.status === 422) {
                        const datos = await respuesta.json();
                        mostrarErrores(Object.values(datos.errors ?? {}).flat());
                    } else if (respuesta.status === 429) {
                        mostrarErrores(['Enviaste muchas sugerencias seguidas. Probá de nuevo en un minuto.']);
                    } else if (respuesta.status === 419) {
                        mostrarErrores(['Tu sesión expiró. Recargá la página e intentá de nuevo.']);
                    } else {
                        mostrarErrores(['No pudimos enviar la sugerencia. Intentá de nuevo más tarde.']);
                    }
                } catch {
                    mostrarErrores(['No pudimos conectarnos con el servidor. Revisá tu conexión.']);
                } finally {
                    btnEnviar.disabled = false;
                }
            });
        });
    </script>
@endsection