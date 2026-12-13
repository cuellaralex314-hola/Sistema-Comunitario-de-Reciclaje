@extends('layouts.app')

@section('title', 'Solicitar Retiro de Reciclables — BarrioVerde')

@push('styles')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        crossorigin=""
    />
    <style>
        #map-solicitud-retiro {
            min-height: 280px;
            height: 280px;
            width: 100%;
            z-index: 1;
        }
    </style>
@endpush

@section('content')
<div class="mx-auto max-w-6xl py-4">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-3 inline-block -rotate-2 rounded-lg bg-tinta px-3 py-1.5 text-xs font-extrabold tracking-widest text-lima uppercase">Solicitudes y retiros</p>
            <h1 class="text-4xl leading-none font-black tracking-[-0.04em] sm:text-5xl">Nueva solicitud de retiro</h1>
            <p class="mt-3 text-lg text-suave">
                Indicá qué materiales reciclables querés entregar, tu dirección y tu disponibilidad horaria.
            </p>
        </div>

        <a
            href="{{ route('solicitudes.index') }}"
            class="btn-cartel bg-white"
        >
            Ver mis solicitudes
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Revisá los campos obligatorios antes de enviar:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('solicitudes.store') }}"
        method="POST"
        class="grid grid-cols-1 gap-6 lg:grid-cols-3"
    >
        @csrf

        {{-- Columna principal (2/3): materiales, dirección y horario --}}
        <div class="space-y-5 rounded-xl border-2 border-tinta bg-white p-6 shadow-cartel lg:col-span-2">
            <div>
                <span class="etiqueta">
                    Materiales a retirar <span class="text-red-500">*</span>
                </span>
                <p class="text-xs text-suave">Elegí cuáles de tus publicaciones disponibles querés que pasen a buscar.</p>

                @php
                    $seleccionados = array_map('intval', (array) old('materiales', []));
                @endphp

                @if ($materiales->isEmpty())
                    <div class="mt-3 rounded-lg border border-dashed border-amber-300 bg-amber-50 p-4 text-sm text-amber-800">
                        No tenés materiales disponibles para retirar.
                        <a href="{{ route('publications.create') }}" class="font-semibold underline">Publicá un material</a>
                        y después volvé a pedir el retiro.
                    </div>
                @else
                    <div class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        @foreach ($materiales as $material)
                            <label class="flex cursor-pointer items-start gap-2.5 rounded-lg border-2 border-tinta px-3.5 py-2.5 text-sm text-tinta transition hover:border-tinta hover:bg-lima">
                                <input
                                    type="checkbox"
                                    name="materiales[]"
                                    value="{{ $material->id }}"
                                    @checked(in_array($material->id, $seleccionados, true))
                                    class="mt-0.5 rounded border-tinta text-marca-oscuro focus:ring-marca"
                                />
                                <span>
                                    <span class="block font-medium">{{ $material->categoria?->nombre ?? 'Sin categoría' }}</span>
                                    <span class="block text-xs text-suave">
                                        {{ $material->descripcion }} · {{ rtrim(rtrim(number_format((float) $material->cantidad, 2, ',', '.'), '0'), ',') }} {{ $material->unidad }}
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="fecha_preferida" class="etiqueta">
                        Fecha preferida <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="fecha_preferida"
                        name="fecha_preferida"
                        value="{{ old('fecha_preferida', now()->addDay()->toDateString()) }}"
                        min="{{ now()->toDateString() }}"
                        max="{{ now()->addDays(60)->toDateString() }}"
                        required
                        class="campo mt-1"
                    />
                </div>

                <div>
                    <label for="franja_horaria" class="etiqueta">
                        Franja horaria preferida <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="franja_horaria"
                        name="franja_horaria"
                        required
                        class="campo mt-1"
                    >
                        <option value="">Seleccioná un turno</option>
                        <option value="mañana" @selected(old('franja_horaria') === 'mañana')>Mañana</option>
                        <option value="tarde" @selected(old('franja_horaria') === 'tarde')>Tarde</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="barrio_id" class="etiqueta">
                        Barrio
                    </label>
                    <select
                        id="barrio_id"
                        name="barrio_id"
                        class="campo mt-1"
                    >
                        <option value="">Seleccioná tu barrio</option>
                        @foreach ($barrios as $barrio)
                            <option value="{{ $barrio->id }}" @selected((int) old('barrio_id', $barrioDelVecino) === $barrio->id)>
                                {{ $barrio->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="telefono_contacto" class="etiqueta">
                        Teléfono de contacto <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="telefono_contacto"
                        name="telefono_contacto"
                        value="{{ old('telefono_contacto', auth()->user()->telefono ?? '') }}"
                        required
                        maxlength="30"
                        placeholder="Ej. 3704-000000"
                        class="campo mt-1"
                    />
                </div>
            </div>

            <div>
                <label for="direccion" class="etiqueta">
                    Dirección de retiro <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="direccion"
                    name="direccion"
                    value="{{ old('direccion', auth()->user()->direccion ?? '') }}"
                    required
                    maxlength="150"
                    placeholder="Calle, altura, manzana/casa o referencia"
                    class="campo mt-1"
                />
            </div>

            <div>
                <label for="observaciones" class="etiqueta">
                    Observaciones para el recolector
                </label>
                <textarea
                    id="observaciones"
                    name="observaciones"
                    rows="3"
                    maxlength="255"
                    placeholder="Ej. Tocar timbre en reja verde, bolsas dejadas en el porche..."
                    class="campo mt-1"
                >{{ old('observaciones') }}</textarea>
            </div>
        </div>

        {{-- Columna lateral (1/3): ubicación en mapa y envío --}}
        <div class="flex flex-col justify-between space-y-4 rounded-xl border-2 border-tinta bg-white p-6 shadow-cartel">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-tinta">Referencia en mapa</h2>
                    <button
                        type="button"
                        id="btn-quitar-marca"
                        class="text-xs font-medium text-marca-oscuro hover:underline"
                    >
                        Quitar marca
                    </button>
                </div>

                <p class="text-xs text-suave">
                    Opcional: tocá el mapa para marcar dónde se retiran los materiales. El recolector va a ver esa ubicación.
                </p>

                <div id="map-solicitud-retiro" class="rounded-lg border-2 border-tinta"></div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div>
                        <label for="latitud" class="block text-xs font-medium text-tinta">Latitud</label>
                        <input
                            type="text"
                            id="latitud"
                            name="latitud"
                            value="{{ old('latitud') }}"
                            class="campo mt-1 font-mono"
                        />
                    </div>
                    <div>
                        <label for="longitud" class="block text-xs font-medium text-tinta">Longitud</label>
                        <input
                            type="text"
                            id="longitud"
                            name="longitud"
                            value="{{ old('longitud') }}"
                            class="campo mt-1 font-mono"
                        />
                    </div>
                </div>
            </div>

            <div class="space-y-2 border-t border-tinta/15 pt-4">
                <button
                    type="submit"
                    @disabled($materiales->isEmpty())
                    class="btn-cartel w-full bg-marca text-white hover:bg-marca-oscuro disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Enviar solicitud de retiro
                </button>
                <a
                    href="{{ route('solicitudes.index') }}"
                    class="btn-cartel w-full bg-white"
                >
                    Cancelar
                </a>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        crossorigin=""
    ></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const latInput = document.getElementById('latitud');
            const lngInput = document.getElementById('longitud');
            const btnQuitar = document.getElementById('btn-quitar-marca');

            const defaultLat = -26.1849;
            const defaultLng = -58.1731;

            const map = L.map('map-solicitud-retiro').setView([defaultLat, defaultLng], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Sin marca hasta que el vecino toque el mapa: así no se envía una ubicación que no eligió.
            let marker = null;

            function ponerMarca(lat, lng) {
                if (marker) {
                    marker.setLatLng([lat, lng]);
                    return;
                }
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                marker.on('dragend', () => {
                    const pos = marker.getLatLng();
                    setCoords(pos.lat, pos.lng);
                });
            }

            // Coordenadas escritas a mano (o que vuelven después de un error del formulario).
            function leerCampos() {
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);
                if (Number.isFinite(lat) && Number.isFinite(lng) && Math.abs(lat) <= 90 && Math.abs(lng) <= 180) {
                    ponerMarca(lat, lng);
                    map.setView([lat, lng], map.getZoom());
                }
            }

            function setCoords(newLat, newLng) {
                const fixedLat = Number(newLat).toFixed(6);
                const fixedLng = Number(newLng).toFixed(6);
                latInput.value = fixedLat;
                lngInput.value = fixedLng;
                ponerMarca(fixedLat, fixedLng);
            }

            map.on('click', (e) => setCoords(e.latlng.lat, e.latlng.lng));
            latInput.addEventListener('change', leerCampos);
            lngInput.addEventListener('change', leerCampos);
            btnQuitar?.addEventListener('click', () => {
                marker?.remove();
                marker = null;
                latInput.value = '';
                lngInput.value = '';
            });
            leerCampos();

            setTimeout(() => map.invalidateSize(), 200);
        });
    </script>
@endpush