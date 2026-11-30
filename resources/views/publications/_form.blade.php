<form action="{{ $action }}" method="POST" class="space-y-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700">Categoría</label>
        <select id="category_id" name="category_id" required
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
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
        <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción del material</label>
        <textarea id="descripcion" name="descripcion" rows="3" maxlength="255" required
            placeholder="Ej.: Lote de botellas PET limpias y aplastadas"
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">{{ old('descripcion', $material->descripcion ?? '') }}</textarea>
        @error('descripcion')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div>
            <label for="quantity" class="block text-sm font-medium text-gray-700">Cantidad</label>
            <input id="quantity" name="quantity" type="number" min="0.01" max="999999.99" step="0.01" required
                value="{{ old('quantity', $material->cantidad ?? '') }}"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
            @error('quantity')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="unit" class="block text-sm font-medium text-gray-700">Unidad</label>
            <select id="unit" name="unit" required
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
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
        <label for="direccion" class="block text-sm font-medium text-gray-700">Dirección de retiro</label>
        <input id="direccion" name="direccion" type="text" maxlength="150" required
            value="{{ old('direccion', $material->direccion_referencia ?? '') }}"
            placeholder="Barrio y calle donde se encuentra el material"
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
        @error('direccion')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
        <a href="{{ route('publications.index') }}"
            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Cancelar
        </a>
        <button type="submit"
            class="rounded-lg bg-green-600 px-5 py-2 text-sm font-semibold text-white hover:bg-green-700">
            {{ $submitLabel }}
        </button>
    </div>
</form>
