@extends('layouts.app')

@section('content')
    @php
        $puntosVerdes = [
            [
                'nombre' => 'Fuente de Aguas Danzantes de la Costanera Vuelta Fermoza',
                'direccion' => 'Av. Costanera Vuelta Fermoza, Formosa',
                'horario' => 'Lunes a Domingos: 08:00 - 21:00 hs',
                'dias' => [0, 1, 2, 3, 4, 5, 6],
                'abre' => '08:00',
                'cierra' => '21:00',
                'categoria' => 'Plásticos y PET',
                'badge' => 'bg-green-100 text-green-800',
                'lat' => -26.1732331,
                'lng' => -58.1453882,
                'zoom' => 16,
            ],
            [
                'nombre' => 'Paseo Alma Verde',
                'direccion' => 'Av. Costanera Vuelta Fermoza, Formosa',
                'horario' => 'Martes a Domingos: 09:00 - 20:00 hs',
                'dias' => [0, 2, 3, 4, 5, 6],
                'abre' => '09:00',
                'cierra' => '20:00',
                'categoria' => 'Vidrio y Aluminio',
                'badge' => 'bg-purple-100 text-purple-800',
                'lat' => -26.1833707,
                'lng' => -58.1625455,
                'zoom' => 16,
            ],
            [
                'nombre' => 'Parque Público "Paraíso de los Niños"',
                'direccion' => 'Av. Néstor Kirchner y Los Pindó, Formosa',
                'horario' => 'Lunes a Domingos: 08:00 - 19:00 hs',
                'dias' => [0, 1, 2, 3, 4, 5, 6],
                'abre' => '08:00',
                'cierra' => '19:00',
                'categoria' => 'Plásticos y Papel',
                'badge' => 'bg-green-100 text-green-800',
                'lat' => -26.185808,
                'lng' => -58.2018955,
                'zoom' => 15,
            ],
            [
                'nombre' => 'Plaza Gral. San Martín',
                'direccion' => 'Av. 25 de Mayo y José María Uriburu, Formosa',
                'horario' => 'Lunes a Sábados: 08:00 - 18:00 hs',
                'dias' => [1, 2, 3, 4, 5, 6],
                'abre' => '08:00',
                'cierra' => '18:00',
                'categoria' => 'Multimaterial',
                'badge' => 'bg-yellow-100 text-yellow-800',
                'lat' => -26.1851624,
                'lng' => -58.1742392,
                'zoom' => 16,
            ],
            [
                'nombre' => 'Reserva de Biosfera Laguna Oca y Herraduras del Río Paraguay',
                'direccion' => 'Camino a Laguna Oca, Formosa',
                'horario' => 'Miércoles a Domingos: 08:00 - 18:00 hs',
                'dias' => [0, 3, 4, 5, 6],
                'abre' => '08:00',
                'cierra' => '18:00',
                'categoria' => 'Orgánicos y Poda',
                'badge' => 'bg-green-100 text-green-800',
                'lat' => -26.1938344,
                'lng' => -58.1705583,
                'zoom' => 14,
            ],
            [
                'nombre' => 'Catedral Nuestra Señora del Carmen',
                'direccion' => 'Av. 25 de Mayo 314, Formosa',
                'horario' => 'Lunes a Sábados: 08:30 - 18:00 hs',
                'dias' => [1, 2, 3, 4, 5, 6],
                'abre' => '08:30',
                'cierra' => '18:00',
                'categoria' => 'Papel y Cartón',
                'badge' => 'bg-blue-100 text-blue-800',
                'lat' => -26.1835177,
                'lng' => -58.1675252,
                'zoom' => 16,
            ],
            [
                'nombre' => 'Museo Histórico y Regional "Juan Pablo Duffard"',
                'direccion' => 'Av. 25 de Mayo y Belgrano, Formosa',
                'horario' => 'Martes a Sábados: 08:30 - 17:30 hs',
                'dias' => [2, 3, 4, 5, 6],
                'abre' => '08:30',
                'cierra' => '17:30',
                'categoria' => 'Papel y Cartón',
                'badge' => 'bg-blue-100 text-blue-800',
                'lat' => -26.1824599,
                'lng' => -58.1647514,
                'zoom' => 16,
            ],
            [
                'nombre' => 'Casa de la Artesanía',
                'direccion' => 'San Martín 802, Formosa',
                'horario' => 'Lunes a Sábados: 08:00 - 19:00 hs',
                'dias' => [1, 2, 3, 4, 5, 6],
                'abre' => '08:00',
                'cierra' => '19:00',
                'categoria' => 'Textiles y Cartón',
                'badge' => 'bg-purple-100 text-purple-800',
                'lat' => -26.1821122,
                'lng' => -58.1637446,
                'zoom' => 16,
            ],
            [
                'nombre' => 'Peatonal Rivadavia',
                'direccion' => 'Calle Rivadavia, Centro, Formosa',
                'horario' => 'Lunes a Sábados: 08:30 - 19:30 hs',
                'dias' => [1, 2, 3, 4, 5, 6],
                'abre' => '08:30',
                'cierra' => '19:30',
                'categoria' => 'Plásticos y Metales',
                'badge' => 'bg-yellow-100 text-yellow-800',
                'lat' => -26.1809673,
                'lng' => -58.1669889,
                'zoom' => 16,
            ],
            [
                'nombre' => 'Casa Libertad',
                'direccion' => 'Mitre 556, Formosa',
                'horario' => 'Lunes a Viernes: 08:00 - 17:00 hs',
                'dias' => [1, 2, 3, 4, 5],
                'abre' => '08:00',
                'cierra' => '17:00',
                'categoria' => 'Papel y Plásticos',
                'badge' => 'bg-blue-100 text-blue-800',
                'lat' => -26.1814318,
                'lng' => -58.1717905,
                'zoom' => 16,
            ],
            [
                'nombre' => 'Plaza del República Argentina',
                'direccion' => 'Plaza República Argentina, Formosa',
                'horario' => 'Lunes a Domingos: 08:00 - 19:00 hs',
                'dias' => [0, 1, 2, 3, 4, 5, 6],
                'abre' => '08:00',
                'cierra' => '19:00',
                'categoria' => 'Multimaterial',
                'badge' => 'bg-yellow-100 text-yellow-800',
                'lat' => -26.1378567,
                'lng' => -58.1647724,
                'zoom' => 15,
            ],
            [
                'nombre' => 'Parroquia Sagrada Familia',
                'direccion' => 'Av. Soldado Formoseño en Malvinas y Ester Elías de Cánepa, Formosa',
                'horario' => 'Martes a Domingos: 09:00 - 18:00 hs',
                'dias' => [0, 2, 3, 4, 5, 6],
                'abre' => '09:00',
                'cierra' => '18:00',
                'categoria' => 'Vidrio y Plásticos',
                'badge' => 'bg-purple-100 text-purple-800',
                'lat' => -26.1410404,
                'lng' => -58.1593319,
                'zoom' => 15,
            ],
            [
                'nombre' => 'Hospital Distrito Sanitario N°8 Eva Peron',
                'direccion' => 'Ana Esther de Cánepa 1225, B° Eva Perón, Formosa',
                'horario' => 'Lunes a Viernes: 08:00 - 16:00 hs',
                'dias' => [1, 2, 3, 4, 5],
                'abre' => '08:00',
                'cierra' => '16:00',
                'categoria' => 'Medicamentos y Pilas',
                'badge' => 'bg-red-100 text-red-800',
                'lat' => -26.1411211,
                'lng' => -58.1578164,
                'zoom' => 15,
            ],
            [
                'nombre' => 'Parque Acuático \'17 de Octubre\'',
                'direccion' => 'Av. Pte. Raúl Ricardo Alfonsín, Zona Norte, Formosa',
                'horario' => 'Miércoles a Domingos: 09:00 - 19:00 hs',
                'dias' => [0, 3, 4, 5, 6],
                'abre' => '09:00',
                'cierra' => '19:00',
                'categoria' => 'Plásticos y Aluminio',
                'badge' => 'bg-green-100 text-green-800',
                'lat' => -26.1425709,
                'lng' => -58.1571039,
                'zoom' => 15,
            ],
            [
                'nombre' => 'Instituto Pedagógico Provincial (IPP)',
                'direccion' => 'Av. Raúl Ricardo Alfonsín 1899 / Av. Vilagi, Formosa',
                'horario' => 'Lunes a Viernes: 08:00 - 19:00 hs',
                'dias' => [1, 2, 3, 4, 5],
                'abre' => '08:00',
                'cierra' => '19:00',
                'categoria' => 'Electrónicos y Pilas',
                'badge' => 'bg-blue-100 text-blue-800',
                'lat' => -26.1446865,
                'lng' => -58.1547871,
                'zoom' => 15,
            ],
        ];

        $ahora = now('America/Argentina/Cordoba');
        $diaActual = $ahora->dayOfWeek;
        $horaActual = $ahora->format('H:i');

        $puntosVerdes = array_map(static function (array $punto) use ($diaActual, $horaActual): array {
            $punto['abierto'] = in_array($diaActual, $punto['dias'], true)
                && $horaActual >= $punto['abre']
                && $horaActual < $punto['cierra'];

            return $punto;
        }, $puntosVerdes);
    @endphp

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Cabecera -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Puntos Verdes de Reciclaje</h1>
                <p class="text-gray-600 text-sm mt-1">Encuentra los centros de recepción, campanas y horarios habilitados
                    para reciclar en la ciudad.</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    🟢 Mapa interactivo activo
                </span>
            </div>
        </div>

        <!-- Contenedor Principal -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Mapa -->
            <div
                class="order-2 lg:order-1 lg:col-span-7 bg-white rounded-xl shadow-sm border border-gray-200 p-4 lg:sticky lg:top-6">
                <div id="map" class="h-[360px] w-full rounded-lg z-10 sm:h-[440px] lg:h-[620px]"></div>
            </div>

            <!-- Panel lateral con Puntos de Recepción -->
            <div
                class="order-1 lg:order-2 lg:col-span-5 bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">
                        Puntos de Recepción (<span id="contador-puntos">{{ count($puntosVerdes) }}</span>)
                    </h2>

                    <div class="space-y-4 max-h-80 overflow-y-auto pr-1 sm:max-h-[540px]">
                        @foreach ($puntosVerdes as $punto)
                            <div data-map-point data-lat="{{ $punto['lat'] }}" data-lng="{{ $punto['lng'] }}" data-zoom="{{ $punto['zoom'] }}"
                                class="p-3.5 rounded-lg border border-gray-100 bg-gray-50 hover:bg-green-50 transition cursor-pointer shadow-2xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold px-2 py-0.5 {{ $punto['badge'] }} rounded">
                                        {{ $punto['categoria'] }}
                                    </span>
                                    <span class="text-xs font-medium {{ $punto['abierto'] ? 'text-green-600' : 'text-red-500' }}">
                                        {{ $punto['abierto'] ? 'Abierto' : 'Cerrado' }}
                                    </span>
                                </div>
                                <h3 class="font-medium text-gray-900 mt-1">{{ $punto['nombre'] }}</h3>
                                <p data-point-address class="text-xs text-gray-600 mt-0.5">{{ $punto['direccion'] }}</p>
                                <p data-point-hours class="text-xs text-gray-500 mt-1">🕒 {{ $punto['horario'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs">
                    @can('usuarios.gestionar')
                        <a href="{{ route('admin.puntos-verdes.create') }}"
                            class="inline-flex items-center rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">
                            + Nuevo Punto Verde
                        </a>
                    @endcan

                    @auth
                        @unless(auth()->user()->can('usuarios.gestionar'))
                            <div class="text-right text-gray-500 ml-auto">
                                <span>¿Conoces un nuevo punto de acopio en la ciudad?</span>
                                <button type="button" id="btn-abrir-sugerencia"
                                    class="font-medium text-emerald-700 underline hover:text-emerald-800">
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
                            <h3 class="text-lg font-bold text-gray-900">Sugerir un nuevo Punto Verde</h3>
                            <button type="button" id="btn-cerrar-sugerencia"
                                class="text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
                        </div>

                        <form id="form-sugerir-punto" class="space-y-3 text-sm">
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Nombre o referencia del lugar</label>
                                <input type="text" name="nombre" required
                                    placeholder="Ej. Plaza San Martín / Centro Comunitario"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Dirección o barrio</label>
                                <input type="text" name="direccion" required placeholder="Ej. Av. 25 de Mayo 450, Formosa"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Materiales que recibe</label>
                                <input type="text" name="materiales" required placeholder="Ej. Plásticos, Cartón, Vidrio"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Horarios (opcional)</label>
                                <input type="text" name="horarios" placeholder="Ej. Lunes a Viernes de 08:00 a 18:00"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:ring-emerald-500">
                            </div>

                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" id="btn-cancelar-sugerencia"
                                    class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">
                                    Cancelar
                                </button>
                                <button type="submit"
                                    class="rounded-lg bg-emerald-600 px-4 py-2 font-semibold text-white hover:bg-emerald-700">
                                    Enviar sugerencia
                                </button>
                            </div>
                        </form>

                        <div id="mensaje-sugerencia-enviada"
                            class="hidden rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">
                            ¡Gracias por tu aporte! Tu sugerencia fue registrada para que un administrador la revise.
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

            pointCards.forEach(card => {
                const lat = Number(card.dataset.lat);
                const lng = Number(card.dataset.lng);
                const title = card.querySelector('h3').textContent.trim();
                const address = card.querySelector('[data-point-address]').textContent.trim();
                const hours = card.querySelector('[data-point-hours]').textContent.trim();
                const marker = L.marker([lat, lng]).addTo(map);

                marker.bindPopup(`<b>${title}</b><br>${address}<br><small>${hours}</small>`);
                markers.push(marker);
                card.addEventListener('click', () => {
                    map.setView([lat, lng], Number(card.dataset.zoom) || 15);
                    marker.openPopup();
                });
            });

            if (markers.length > 0) {
                map.fitBounds(L.featureGroup(markers).getBounds().pad(0.1), { maxZoom: 14 });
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

            const abrirModal = () => {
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

            formSugerir?.addEventListener('submit', (e) => {
                e.preventDefault();
                formSugerir.classList.add('hidden');
                msgEnviada?.classList.remove('hidden');
                setTimeout(cerrarModal, 2200);
            });
        });
    </script>
@endsection