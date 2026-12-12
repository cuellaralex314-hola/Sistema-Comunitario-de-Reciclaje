{{--
    Tarjeta de una publicación vista por OTROS vecinos (inicio del vecino y "Publicaciones del barrio").
    Recibe: $material (Material con categoria y vecino.barrio cargados).
    Privacidad: muestra nombre + inicial del apellido y el barrio; nunca la dirección.
--}}
@php
    $color = $material->categoria->color_hex ?: '#D8F26B';
@endphp
<article class="flex flex-col overflow-hidden rounded-[22px] border-2 border-tinta bg-white shadow-cartel">
    <div class="relative">
        @if ($material->foto_url)
            <img src="{{ $material->foto_url }}" alt="Foto: {{ $material->descripcion }}" loading="lazy"
                class="aspect-[16/10] w-full border-b-2 border-tinta object-cover">
        @else
            {{-- Sin foto: el dibujo de la categoría sobre su color --}}
            <div class="grid aspect-[16/10] w-full place-items-center border-b-2 border-tinta"
                style="background-color: color-mix(in srgb, {{ $color }} 30%, #ffffff)">
                <span class="block size-24">
                    @include('partials.pictograma', ['figura' => \App\Support\GuiaIlustrada::figura($material->categoria), 'color' => $color])
                </span>
            </div>
        @endif
        <span class="absolute top-3 right-3 rotate-[4deg] rounded-lg border-2 border-tinta bg-lima px-2.5 py-0.5 text-xs font-black tracking-wider uppercase">Disponible</span>
    </div>

    <div class="flex flex-1 flex-col gap-3 p-4">
        <div class="flex items-center justify-between gap-2">
            <h3 class="flex min-w-0 items-center gap-2 text-lg leading-tight font-black">
                <span class="size-3 shrink-0 rounded-full border-2 border-tinta" style="background-color: {{ $color }}" aria-hidden="true"></span>
                <span class="truncate">{{ $material->categoria->nombre }}</span>
            </h3>
            <span class="shrink-0 text-sm font-extrabold">{{ rtrim(rtrim((string) $material->cantidad, '0'), '.') }} {{ $material->unidad }}</span>
        </div>

        <p class="text-sm text-suave">{{ $material->descripcion }}</p>

        @if ($material->nota)
            <div class="rounded-xl border-2 border-tinta bg-papel px-3 py-2 text-sm leading-snug">
                <p class="text-[11px] font-extrabold tracking-wider text-marca uppercase">Nota de {{ $material->vecino->name }}</p>
                <p>{{ $material->nota }}</p>
            </div>
        @endif

        <p class="mt-auto flex justify-between gap-2 text-xs font-medium text-suave">
            <span>{{ $material->vecino->nombrePublico() }}@if ($material->vecino->barrio) · B° {{ $material->vecino->barrio->nombre }}@endif</span>
            <span>{{ $material->created_at->locale('es')->diffForHumans() }}</span>
        </p>
    </div>
</article>
