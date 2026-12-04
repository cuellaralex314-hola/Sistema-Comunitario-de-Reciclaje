{{--
    Tarjeta de categoría que gira al tocarla (la usan la portada y el inicio del vecino).
    Recibe: $categoria (CategoriaResiduo). Frente: inicial y nombre sobre el color de la
    categoría. Dorso: cómo prepararla. El giro está en app.css (.flip) y app.js ([data-flip]).
--}}
<button type="button" data-flip aria-pressed="false"
    class="flip block h-64 w-full cursor-pointer rounded-[22px] text-tinta focus-visible:outline-3 focus-visible:outline-offset-4 focus-visible:outline-marca"
    aria-label="{{ $categoria->nombre }}: tocá para ver cómo prepararlo">
    <span class="flip-inner block">
        <span class="flip-cara flip-frente justify-between" style="background-color: {{ $categoria->color_hex ?? '#D8F26B' }}">
            <span class="flex items-start justify-between gap-2">
                <span class="text-6xl leading-none font-black tracking-tighter">{{ mb_substr($categoria->nombre, 0, 1) }}</span>
                <span class="rounded-lg border-2 border-tinta bg-white/80 px-2 py-1 text-xs font-extrabold uppercase tracking-wider">Girar</span>
            </span>
            <span class="text-xl leading-tight font-extrabold">{{ $categoria->nombre }}</span>
        </span>
        <span class="flip-cara flip-dorso gap-3">
            <span class="text-xs font-extrabold tracking-widest text-lima uppercase">Cómo prepararlo</span>
            <span class="text-[15px] leading-snug font-semibold">
                {{ $categoria->instrucciones_preparacion ?: 'Consultá la guía completa para esta categoría.' }}
            </span>
            <span class="mt-auto text-xs font-bold text-lima">Tocá de nuevo para volver</span>
        </span>
    </span>
</button>
