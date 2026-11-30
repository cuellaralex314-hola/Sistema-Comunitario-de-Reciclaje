<form action="{{ $action }}" method="POST" class="space-y-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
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
            <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre</label>
            <input id="nombre" name="nombre" type="text" maxlength="100" required value="{{ old('nombre', $punto?->nombre) }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="direccion" class="block text-sm font-medium text-gray-700">Dirección</label>
            <input id="direccion" name="direccion" type="text" maxlength="150" required value="{{ old('direccion', $punto?->direccion) }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="barrio_id" class="block text-sm font-medium text-gray-700">Barrio</label>
            <select id="barrio_id" name="barrio_id" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
                <option value="">Sin barrio</option>
                @foreach ($barrios as $barrio)
                    <option value="{{ $barrio->id }}" @selected((string) old('barrio_id', $punto?->barrio_id) === (string) $barrio->id)>{{ $barrio->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="horario" class="block text-sm font-medium text-gray-700">Horario</label>
            <input id="horario" name="horario" type="text" maxlength="120" value="{{ old('horario', $punto?->horario) }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="telefono" class="block text-sm font-medium text-gray-700">Teléfono</label>
            <input id="telefono" name="telefono" type="text" maxlength="30" value="{{ old('telefono', $punto?->telefono) }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="latitud" class="block text-sm font-medium text-gray-700">Latitud</label>
            <input id="latitud" name="latitud" type="number" step="0.0000001" min="-90" max="90" required value="{{ old('latitud', $punto?->latitud) }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="longitud" class="block text-sm font-medium text-gray-700">Longitud</label>
            <input id="longitud" name="longitud" type="number" step="0.0000001" min="-180" max="180" required value="{{ old('longitud', $punto?->longitud) }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
        </div>
        @if ($punto)
            <div>
                <label for="activo" class="block text-sm font-medium text-gray-700">Estado</label>
                <select id="activo" name="activo" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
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
        <legend class="text-sm font-medium text-gray-700">Categorías aceptadas</legend>
        <p class="mt-1 text-sm text-gray-500">Seleccioná una o más categorías activas.</p>
        <div class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($categorias as $categoria)
                <label class="flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-700">
                    <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}" @checked(in_array((string) $categoria->id, $selectedCategories, true)) class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                    <span>{{ $categoria->nombre }}</span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
        <a href="{{ route('admin.puntos-verdes.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancelar</a>
        <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Guardar</button>
    </div>
</form>
