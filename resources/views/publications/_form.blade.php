<form action="{{ $action }}" method="POST" class="space-y-6 rounded-xl border-2 border-tinta bg-white p-6 shadow-cartel">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="category_id" class="etiqueta">Categoría</label>
        <select id="category_id" name="category_id" required
            class="campo mt-1">
            <option value="">Seleccioná una categoría</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    @selected((string) old('category_id', $material->categoria_id ?? '') === (string) $categoria->id)>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="descripcion" class="etiqueta">Descripción del material</label>
        <textarea id="descripcion" name="descripcion" rows="3" maxlength="255" required
            placeholder="Ej.: Lote de botellas PET limpias y aplastadas"
            class="campo mt-1">{{ old('descripcion', $material->descripcion ?? '') }}</textarea>
        @error('descripcion')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div>
            <label for="quantity" class="etiqueta">Cantidad</label>
            <input id="quantity" name="quantity" type="number" min="0.01" max="999999.99" step="0.01" required
                value="{{ old('quantity', $material->cantidad ?? '') }}"
                class="campo mt-1">
            @error('quantity')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="unit" class="etiqueta">Unidad</label>
            <select id="unit" name="unit" required
                class="campo mt-1">
                <option value="">Seleccioná una unidad</option>
                @foreach ($unidades as $unidad)
                    <option value="{{ $unidad }}"
                        @selected(old('unit', $material->unidad ?? '') === $unidad)>
                        {{ $unidad === 'kg' ? 'Kilogramos (kg)' : ucfirst($unidad) }}
                    </option>
                @endforeach
            </select>
            @error('unit')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="direccion" class="etiqueta">Dirección de retiro</label>
        <input id="direccion" name="direccion" type="text" maxlength="150" required
            value="{{ old('direccion', $material->direccion_referencia ?? '') }}"
            placeholder="Barrio y calle donde se encuentra el material"
            class="campo mt-1">
        @error('direccion')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-end gap-3 border-t border-tinta/15 pt-4">
        <a href="{{ route('publications.index') }}"
            class="btn-cartel bg-white text-sm">
            Cancelar
        </a>
        <button type="submit"
            class="btn-cartel bg-marca text-white hover:bg-marca-oscuro text-sm">
            {{ $submitLabel }}
        </button>
    </div>
</form>
