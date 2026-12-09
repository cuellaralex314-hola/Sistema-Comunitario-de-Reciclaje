{{--
    Tarjeta ilustrada de una categoría que gira al tocarla (portada, inicio del vecino y guía).
    Recibe:
      - $categoria (CategoriaResiduo)
      - $alto (opcional, clase de Tailwind; por defecto h-80)
      - $conDescripcion (opcional, bool): en la guía completa también muestra la descripción.
    Frente: el dibujo del material sobre un tono claro del color de la categoría.
    Dorso: los 3 pasos dibujados (App\Support\GuiaIlustrada) y la instrucción de la base.
    El giro está en app.css (.flip) y app.js ([data-flip]); acá solo va el marcado.
--}}
@php
    $color = $categoria->color_hex ?: '#D8F26B';
    $pasos = \App\Support\GuiaIlustrada::pasos($categoria);
@endphp
<button type="button" data-flip aria-pressed="false"
    class="flip group block {{ $alto ?? 'h-80' }} w-full cursor-pointer rounded-[22px] text-tinta focus-visible:outline-3 focus-visible:outline-offset-4 focus-visible:outline-marca"
    aria-label="{{ $categoria->nombre }}: tocá para ver cómo prepararlo">
    <span class="flip-inner block">
        {{-- Frente: el fondo es el color de la categoría mezclado con blanco, así el texto oscuro se lee aunque el color sea oscuro --}}
        <span class="flip-cara flip-frente justify-between gap-3" style="background-color: color-mix(in srgb, {{ $color }} 35%, #ffffff)">
            <span class="flex justify-end">
                <span class="rounded-lg border-2 border-tinta bg-white/80 px-2 py-1 text-xs font-extrabold tracking-wider uppercase">Girar</span>
            </span>
            <span class="mx-auto block size-32 shrink-0 rounded-full border-2 border-tinta bg-white p-4 transition-transform duration-300 group-hover:scale-105">
                @include('partials.pictograma', ['figura' => \App\Support\GuiaIlustrada::figura($categoria), 'color' => $color])
            </span>
            <span class="block">
                <span class="block text-xl leading-tight font-black">{{ $categoria->nombre }}</span>
                @if (($conDescripcion ?? false) && $categoria->descripcion)
                    <span class="mt-1.5 line-clamp-2 block text-sm font-medium text-suave">{{ $categoria->descripcion }}</span>
                @endif
            </span>
        </span>

        {{-- Dorso: los pasos ilustrados --}}
        <span class="flip-cara flip-dorso gap-2.5">
            <span class="text-xs font-extrabold tracking-widest text-lima uppercase">Cómo prepararlo</span>
            <span class="flex flex-col gap-2.5">
                @foreach ($pasos as $paso)
                    <span class="flex items-center gap-3">
                        <span class="block size-12 shrink-0 rounded-xl bg-papel p-1.5">
                            @include('partials.pictograma', ['figura' => $paso['figura'], 'color' => $color])
                        </span>
                        <span class="text-[15px] leading-tight font-bold"><span class="text-lima">{{ $loop->iteration }}.</span> {{ $paso['texto'] }}</span>
                    </span>
                @endforeach
            </span>
            @if ($categoria->instrucciones_preparacion)
                <span class="text-xs leading-snug text-papel/75">{{ $categoria->instrucciones_preparacion }}</span>
            @endif
            <span class="mt-auto text-xs font-bold text-lima">Tocá de nuevo para volver</span>
        </span>
    </span>
</button>
