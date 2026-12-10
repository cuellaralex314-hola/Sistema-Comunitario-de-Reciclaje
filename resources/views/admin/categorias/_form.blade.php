<form action="{{ $action }}" method="POST" class="cartel space-y-6 p-6 sm:p-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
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
            <input id="nombre" name="nombre" type="text" maxlength="60" required value="{{ old('nombre', $categoria?->nombre) }}" class="campo">
        </div>
        <div>
            <label for="color_hex" class="etiqueta">Color</label>
            <input id="color_hex" name="color_hex" type="color" required value="{{ old('color_hex', $categoria?->color_hex ?? '#D8F26B') }}" class="campo h-11 p-1">
        </div>
        <div>
            <label for="reciclable" class="etiqueta">¿Es reciclable?</label>
            <select id="reciclable" name="reciclable" class="campo">
                <option value="1" @selected((string) old('reciclable', (int) ($categoria?->reciclable ?? true)) === '1')>Sí</option>
                <option value="0" @selected((string) old('reciclable', (int) ($categoria?->reciclable ?? true)) === '0')>No</option>
            </select>
        </div>
        <div>
            <label for="factor_co2_kg" class="etiqueta">CO₂ evitado por kg (opcional)</label>
            <input id="factor_co2_kg" name="factor_co2_kg" type="number" step="0.01" min="0" max="999.99" value="{{ old('factor_co2_kg', $categoria?->factor_co2_kg) }}" class="campo" placeholder="Ej. 1,50">
            <p class="mt-1 text-xs text-suave">Kilos de CO₂ que se evitan por cada kilo reciclado. Se usa en el cálculo de impacto.</p>
        </div>
        @if ($categoria)
            <div>
                <label for="activo" class="etiqueta">Estado</label>
                <select id="activo" name="activo" class="campo">
                    <option value="1" @selected((string) old('activo', (int) $categoria->activo) === '1')>Activa (se muestra en la guía)</option>
                    <option value="0" @selected((string) old('activo', (int) $categoria->activo) === '0')>Inactiva (oculta)</option>
                </select>
            </div>
        @endif
    </div>

    <div>
        <label for="descripcion" class="etiqueta">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3" maxlength="1000" class="campo">{{ old('descripcion', $categoria?->descripcion) }}</textarea>
    </div>
    <div>
        <label for="instrucciones_preparacion" class="etiqueta">Cómo prepararlo</label>
        <textarea id="instrucciones_preparacion" name="instrucciones_preparacion" rows="3" maxlength="1000" class="campo">{{ old('instrucciones_preparacion', $categoria?->instrucciones_preparacion) }}</textarea>
    </div>
    <div>
        <label for="que_no_va" class="etiqueta">Qué no va</label>
        <textarea id="que_no_va" name="que_no_va" rows="3" maxlength="1000" class="campo">{{ old('que_no_va', $categoria?->que_no_va) }}</textarea>
    </div>

    <div class="flex justify-end gap-3 border-t border-tinta/15 pt-4">
        <a href="{{ route('admin.categorias.index') }}" class="rounded-lg border border-tinta/20 px-4 py-2 text-sm font-medium text-tinta hover:bg-papel">Cancelar</a>
        <button type="submit" class="btn-cartel bg-marca text-white hover:bg-marca-oscuro text-sm">Guardar</button>
    </div>
</form>
