{{--
    Pictograma de la guía ilustrada: un dibujo SVG en estilo "cartel" (trazo grueso oscuro).
    Recibe: $figura (nombre del dibujo, ver App\Support\GuiaIlustrada) y $color (hex de la
    categoría, rellena la parte principal del dibujo). Ocupa todo el ancho del contenedor:
    el tamaño lo decide quien lo incluye. Es decorativo (aria-hidden): el texto de al lado
    ya dice lo mismo para los lectores de pantalla.
--}}
@php($color = $color ?? '#D8F26B')
<svg viewBox="0 0 120 120" class="block h-full w-full" aria-hidden="true" focusable="false">
@switch($figura)
    {{-- Materiales --}}
    @case('botella')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><rect x="50" y="8" width="20" height="12" rx="3" fill="#10231A"/><path d="M52 20v10c-12 6-16 14-16 26v48c0 6 4 9 9 9h30c5 0 9-3 9-9V56c0-12-4-20-16-26V20z" fill="{{ $color }}"/><path d="M36 64h48M36 88h48" fill="none"/></g><path d="M46 70v12" stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".8"/>
        @break
    @case('caja')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M18 46l42-16 42 16v48l-42 16-42-16z" fill="{{ $color }}"/><path d="M18 46l42 16 42-16M60 62v48" fill="none"/><path d="M18 46L8 30l42-14 10 14M102 46l10-16-42-14-10 14" fill="#fff"/></g><path d="M74 76l16-6" stroke="#10231A" stroke-width="4" stroke-linecap="round"/>
        @break
    @case('frasco')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round"><rect x="38" y="12" width="44" height="16" rx="4" fill="#9CA3AF"/><path d="M40 28h40v8c10 4 14 10 14 20v46c0 6-4 10-10 10H36c-6 0-10-4-10-10V56c0-10 4-16 14-20z" fill="{{ $color }}"/></g><path d="M40 60c0-6 4-10 10-10" stroke="#fff" stroke-width="5" fill="none" stroke-linecap="round" opacity=".9"/>
        @break
    @case('lata')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round"><path d="M30 24h60v74c0 8-13 12-30 12s-30-4-30-12z" fill="{{ $color }}"/><ellipse cx="60" cy="24" rx="30" ry="10" fill="#E5E7EB"/><path d="M30 46h60M30 82h60" fill="none"/></g><circle cx="66" cy="22" r="4" fill="#10231A"/>
        @break
    @case('manzana')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M60 36c-8-8-34-8-38 18-3 22 14 50 26 50 6 0 8-3 12-3s6 3 12 3c12 0 29-28 26-50-4-26-30-26-38-18z" fill="{{ $color }}"/><path d="M60 36c0-12 4-20 12-24" fill="none"/><path d="M64 26c10-12 26-10 30-4-8 8-22 10-30 4z" fill="#16A34A"/></g>
        @break
    @case('pila')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round"><rect x="48" y="10" width="24" height="12" rx="3" fill="#10231A"/><rect x="32" y="22" width="56" height="88" rx="10" fill="{{ $color }}"/><path d="M32 56h56" fill="none"/></g><path d="M60 72v20M50 82h20" stroke="#10231A" stroke-width="6" stroke-linecap="round"/>
        @break
    @case('aceite')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><rect x="40" y="8" width="20" height="10" rx="3" fill="#10231A"/><path d="M42 18v14c-10 4-14 10-14 20v50c0 5 4 8 8 8h28c4 0 8-3 8-8V52c0-10-4-16-14-20V18z" fill="#fff"/><path d="M28 64h44v38c0 5-4 8-8 8H36c-4 0-8-3-8-8z" fill="{{ $color }}"/><path d="M96 54c-8 10-12 16-12 22a12 12 0 0024 0c0-6-4-12-12-22z" fill="{{ $color }}"/></g>
        @break
    @case('brik')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round"><path d="M34 34l14-22h24l14 22v74H34z" fill="{{ $color }}"/><path d="M34 34h52M48 12l-4 22M72 12l4 22" fill="none"/><rect x="62" y="16" width="10" height="8" rx="2" fill="#fff"/></g><path d="M44 66h32M44 80h20" stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".9"/>
        @break
    @case('bandeja')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M10 52h100l-12 40H22z" fill="#fff"/><path d="M22 92h76" fill="none"/><path d="M24 60h72l-8 24H32z" fill="{{ $color }}"/></g><g fill="#10231A" opacity=".35"><circle cx="20" cy="72" r="3"/><circle cx="100" cy="72" r="3"/><circle cx="60" cy="100" r="3"/></g>
        @break
    @case('bolsa')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M42 38V26a18 18 0 0136 0v12" fill="none"/><path d="M24 38h72l-6 70H30z" fill="{{ $color }}"/><path d="M24 38l-8-14M96 38l8-14" fill="none"/></g><path d="M46 60c8 6 20 6 28 0" stroke="#fff" stroke-width="5" fill="none" stroke-linecap="round" opacity=".9"/>
        @break
    @case('remera')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M44 14c4 8 28 8 32 0l30 14-10 24-12-6v62H36V46l-12 6-10-24z" fill="{{ $color }}"/><path d="M44 14c4 12 28 12 32 0" fill="none"/></g><path d="M52 70h16" stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".9"/>
        @break
    @case('rama')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M14 92l78-60 10 12-78 60z" fill="{{ $color }}"/><path d="M58 64l-8-26M74 50l20 4" fill="none"/><path d="M50 38c-12-4-16-14-14-24 12 2 18 12 14 24zM94 54c4 10 14 14 22 10-4-10-12-14-22-10z" fill="#22C55E"/></g><circle cx="20" cy="98" r="5" fill="#fff" stroke="#10231A" stroke-width="4"/>
        @break
    @case('neumatico')
        <g stroke="#10231A" stroke-width="5"><circle cx="60" cy="60" r="48" fill="{{ $color }}"/><circle cx="60" cy="60" r="22" fill="#F4F8EF"/></g><g stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".7"><path d="M60 16v10M60 94v10M16 60h10M94 60h10M29 29l7 7M84 84l7 7M29 91l7-7M84 36l7-7"/></g>
        @break
    @case('remedio')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round"><rect x="14" y="26" width="92" height="68" rx="10" fill="#E5E7EB"/><g fill="{{ $color }}"><ellipse cx="38" cy="48" rx="10" ry="8"/><ellipse cx="60" cy="48" rx="10" ry="8"/><ellipse cx="82" cy="48" rx="10" ry="8"/><ellipse cx="38" cy="74" rx="10" ry="8"/><ellipse cx="60" cy="74" rx="10" ry="8"/></g></g><path d="M76 70l12 8" stroke="#10231A" stroke-width="5" stroke-linecap="round"/>
        @break

    {{-- Acciones (los pasos del dorso) --}}
    @case('enjuagar')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M14 30h44c10 0 16 6 16 16v6H58v-6H14z" fill="#C3C9D2"/><path d="M30 18h16v12H30z" fill="#C3C9D2"/><path d="M66 66c-6 8-9 12-9 17a9 9 0 0018 0c0-5-3-9-9-17zM92 52c-5 7-8 11-8 15a8 8 0 0016 0c0-4-3-8-8-15zM90 88c-5 7-8 11-8 15a8 8 0 0016 0c0-4-3-8-8-15z" fill="#7DB3FF"/></g>
        @break
    @case('aplastar')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M28 62h64l-6 34H34z" fill="{{ $color }}"/><path d="M28 62l10-8 12 6 10-8 12 6 10-6 10 10" fill="none"/><path d="M60 10v32M46 28l14 14 14-14" fill="none"/><path d="M18 108h84" fill="none"/></g>
        @break
    @case('vaciar')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M22 26l52 22-14 32-40-18z" fill="{{ $color }}"/><path d="M74 48l14 6" fill="none"/><path d="M90 70c-4 6-6 9-6 12a6 6 0 0012 0c0-3-2-6-6-12zM80 92c-4 6-6 9-6 12a6 6 0 0012 0c0-3-2-6-6-12z" fill="#7DB3FF"/></g>
        @break
    @case('tapa')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M36 58h48v44c0 5-4 8-8 8H44c-4 0-8-3-8-8z" fill="{{ $color }}"/><rect x="34" y="18" width="52" height="16" rx="4" fill="#9CA3AF" transform="rotate(-14 60 26)"/><path d="M96 54V20M86 30l10-10 10 10" fill="none"/></g>
        @break
    @case('seco')
        <g stroke="#10231A" stroke-width="5" stroke-linecap="round"><circle cx="60" cy="60" r="22" fill="#FBBF24"/><path d="M60 14v12M60 94v12M14 60h12M94 60h12M27 27l9 9M84 84l9 9M27 93l9-9M84 36l9-9"/></g>
        @break
    @case('enfriar')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M50 18a10 10 0 0120 0v54a20 20 0 11-20 0z" fill="#fff"/><circle cx="60" cy="88" r="12" fill="#7DB3FF"/><path d="M60 76V44" fill="none"/><path d="M86 30h14M86 46h10M86 62h14" fill="none"/></g>
        @break
    @case('colar')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M18 22h84L68 62v24l-16 10V62z" fill="#C3C9D2"/><path d="M30 34h60" fill="none" stroke-dasharray="4 8"/></g><path d="M60 98c-4 6-6 8-6 11a6 6 0 0012 0c0-3-2-5-6-11z" fill="{{ $color }}" stroke="#10231A" stroke-width="4"/>
        @break
    @case('cerrar')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><rect x="32" y="22" width="56" height="16" rx="4" fill="#10231A"/><rect x="28" y="38" width="64" height="70" rx="10" fill="{{ $color }}"/><circle cx="86" cy="86" r="20" fill="#D8F26B"/><path d="M76 86l7 7 13-14" fill="none"/></g>
        @break
    @case('compost')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M14 96c10-16 82-16 92 0v10H14z" fill="#8B5E34"/><path d="M60 82V40" fill="none"/><path d="M60 56c-20 0-28-12-28-24 16 0 28 8 28 24zM60 48c0-18 10-28 28-28 0 18-10 28-28 28z" fill="#22C55E"/></g>
        @break
    @case('sincarne')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M38 46a12 12 0 1116-16l26 26a12 12 0 11-16 16z" fill="#FCA5A5"/></g><g stroke="#DC2626" stroke-width="8" fill="none"><circle cx="60" cy="60" r="46"/><path d="M28 28l64 64"/></g>
        @break
    @case('sinclavos')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><path d="M36 40h48" fill="none"/><path d="M60 40v46l-6 10" fill="none"/><rect x="40" y="32" width="40" height="10" rx="3" fill="#9CA3AF"/></g><g stroke="#DC2626" stroke-width="8" fill="none"><circle cx="60" cy="60" r="46"/><path d="M28 28l64 64"/></g>
        @break
    @case('sindesague')
        <g stroke="#10231A" stroke-width="5"><circle cx="60" cy="60" r="26" fill="#C3C9D2"/><path d="M46 52h28M44 60h32M46 68h28" stroke-linecap="round"/></g><g stroke="#DC2626" stroke-width="8" fill="none"><circle cx="60" cy="60" r="46"/><path d="M28 28l64 64"/></g>
        @break
    @case('completo')
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"><rect x="34" y="12" width="52" height="96" rx="10" fill="{{ $color }}"/><rect x="42" y="24" width="36" height="58" rx="4" fill="#fff"/><circle cx="60" cy="95" r="5" fill="#10231A"/></g>
        @break

    {{-- "Llevalo al punto verde"; también es el dibujo por defecto --}}
    @default
        <g stroke="#10231A" stroke-width="5" stroke-linejoin="round"><path d="M60 110s-34-34-34-60a34 34 0 0168 0c0 26-34 60-34 60z" fill="#17803D"/><circle cx="60" cy="50" r="14" fill="#D8F26B"/></g>
@endswitch
</svg>
