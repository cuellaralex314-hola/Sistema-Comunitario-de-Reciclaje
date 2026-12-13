<form action="{{ $action }}" method="POST" class="cartel space-y-6 p-6 sm:p-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    @if ($sugerencia ?? null)
        <input type="hidden" name="sugerencia_id" value="{{ $sugerencia->id }}">
    @endif

    @if ($errors->any())
        <div class="rounded-xl border-2 border-tinta bg-red-200 p-4 text-sm font-semibold" role="alert">
            <p class="font-semibold">Revisá los datos ingresados:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="nombre" class="etiqueta">Nombre</label>
            <input id="nombre" name="nombre" type="text" maxlength="100" required value="{{ old('nombre', $punto?->nombre ?? $precarga['nombre'] ?? null) }}" class="campo">
        </div>
        <div>
            <label for="direccion" class="etiqueta">Dirección</label>
            <input id="direccion" name="direccion" type="text" maxlength="150" required value="{{ old('direccion', $punto?->direccion ?? $precarga['direccion'] ?? null) }}" class="campo">
        </div>
        <div>
            <label for="barrio_id" class="etiqueta">Barrio</label>
            <select id="barrio_id" name="barrio_id" class="campo">
                <option value="">Sin barrio</option>
                @foreach ($barrios as $barrio)
                    <option value="{{ $barrio->id }}" @selected((string) old('barrio_id', $punto?->barrio_id) === (string) $barrio->id)>{{ $barrio->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="horario" class="etiqueta">Horario</label>
            <input id="horario" name="horario" type="text" maxlength="120" value="{{ old('horario', $punto?->horario ?? $precarga['horario'] ?? null) }}" class="campo">
        </div>
        <div>
            <label for="telefono" class="etiqueta">Teléfono</label>
            <input id="telefono" name="telefono" type="text" maxlength="30" value="{{ old('telefono', $punto?->telefono) }}" class="campo">
        </div>
        <div>
            <label for="latitud" class="etiqueta">Latitud</label>
            <input id="latitud" name="latitud" type="number" step="0.0000001" min="-90" max="90" required value="{{ old('latitud', $punto?->latitud) }}" class="campo">
        </div>
        <div>
            <label for="longitud" class="etiqueta">Longitud</label>
            <input id="longitud" name="longitud" type="number" step="0.0000001" min="-180" max="180" required value="{{ old('longitud', $punto?->longitud) }}" class="campo">
        </div>
        @if ($punto)
            <div>
                <label for="activo" class="etiqueta">Estado</label>
                <select id="activo" name="activo" class="campo">
                    <option value="1" @selected((string) old('activo', (int) $punto->activo) === '1')>Activo</option>
                    <option value="0" @selected((string) old('activo', (int) $punto->activo) === '0')>Inactivo</option>
                </select>
            </div>
        @endif
    </div>

    @php
        $selectedCategories = old('categorias', $categoriasSeleccionadas);
        $selectedCategories = is_array($selectedCategories) ? $selectedCategories : [];
        $selectedCategories = array_map(
            static fn ($selected) => is_scalar($selected) ? (string) $selected : '',
            $selectedCategories,
        );
    @endphp
    <fieldset>
        <legend class="text-sm font-medium text-tinta">Categorías aceptadas</legend>
        <p class="mt-1 text-sm text-suave">Seleccioná una o más categorías activas.</p>
        <div class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($categorias as $categoria)
                <label class="flex items-center gap-2 rounded-lg border-2 border-tinta px-3 py-2 text-sm text-tinta">
                    <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}" @checked(in_array((string) $categoria->id, $selectedCategories, true)) class="rounded border-tinta text-marca-oscuro focus:ring-marca">
                    <span>{{ $categoria->nombre }}{{ $categoria->activo ? '' : ' (desactivada)' }}</span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <div class="flex justify-end gap-3 border-t border-tinta/15 pt-4">
        <a href="{{ route('admin.puntos-verdes.index') }}" class="rounded-lg border border-tinta/20 px-4 py-2 text-sm font-medium text-tinta hover:bg-papel">Cancelar</a>
        <button type="submit" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro text-sm">Guardar</button>
    </div>
</form>
