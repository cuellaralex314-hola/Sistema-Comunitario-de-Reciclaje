@extends('layouts.app')

@section('title', 'Guía de Categorías de Reciclaje')

@section('content')
@php
    $categoriasDesdeControlador = isset($categorias) ? $categorias : null;
    $categoriasDemostrativas = [
        [
            'icono' => '♻️',
            'icono_bg' => 'bg-yellow-100 text-yellow-700',
            'cond_bg' => 'bg-yellow-50 text-yellow-800',
            'nombre' => 'Plásticos (PET / PEAD)',
            'descripcion' => 'Botellas de agua, gaseosas, envases de detergente y shampoo.',
            'condicion' => 'Limpios, secos y aplastados.',
        ],
        [
            'icono' => '📦',
            'icono_bg' => 'bg-blue-100 text-blue-700',
            'cond_bg' => 'bg-blue-50 text-blue-800',
            'nombre' => 'Papel y Cartón',
            'descripcion' => 'Cajas, diarios, revistas, hojas de oficio y carpetas de cartón.',
            'condicion' => 'Sin restos de comida ni mojados.',
        ],
        [
            'icono' => '🍾',
            'icono_bg' => 'bg-green-100 text-green-700',
            'cond_bg' => 'bg-green-50 text-green-800',
            'nombre' => 'Vidrio',
            'descripcion' => 'Botellas de vidrio, frascos de mermelada y conservas.',
            'condicion' => 'Enjuagados y sin tapas metálicas.',
        ],
        [
            'icono' => '🥫',
            'icono_bg' => 'bg-gray-200 text-gray-800',
            'cond_bg' => 'bg-gray-100 text-gray-800',
            'nombre' => 'Metales',
            'descripcion' => 'Latas de aluminio (gaseosa/cerveza) y latas de conserva.',
            'condicion' => 'Enjuagadas y compactadas.',
        ],
        [
            'icono' => '🔋',
            'icono_bg' => 'bg-yellow-100 text-yellow-700',
            'cond_bg' => 'bg-yellow-50 text-yellow-800',
            'nombre' => 'Pilas y Baterías',
            'descripcion' => 'Pilas AA, AAA, botón y baterías pequeñas en desuso.',
            'condicion' => 'Entregar en contenedor o envase cerrado, sin pérdida de líquidos.',
        ],
        [
            'icono' => '🔌',
            'icono_bg' => 'bg-blue-100 text-blue-700',
            'cond_bg' => 'bg-blue-50 text-blue-800',
            'nombre' => 'Residuos Electrónicos (RAEE)',
            'descripcion' => 'Cables, cargadores, celulares viejos, mouse, teclados y pequeños electrodomésticos.',
            'condicion' => 'Completos y secos, sin desarmar ni exponer componentes internos.',
        ],
        [
            'icono' => '🫗',
            'icono_bg' => 'bg-yellow-100 text-yellow-700',
            'cond_bg' => 'bg-yellow-50 text-yellow-800',
            'nombre' => 'Aceite Vegetal Usado',
            'descripcion' => 'Aceite de cocina ya utilizado en frituras o conservas.',
            'condicion' => 'Frío, colado y dentro de botella plástica bien cerrada con tapa.',
        ],
        [
            'icono' => '🧃',
            'icono_bg' => 'bg-green-100 text-green-700',
            'cond_bg' => 'bg-green-50 text-green-800',
            'nombre' => 'Tetra Brik / Envases Multilaminados',
            'descripcion' => 'Cajas de leche, jugo, vino o puré de tomate.',
            'condicion' => 'Enjuagados por dentro, escurridos y aplastados.',
        ],
        [
            'icono' => '🧊',
            'icono_bg' => 'bg-indigo-100 text-indigo-700',
            'cond_bg' => 'bg-indigo-50 text-indigo-800',
            'nombre' => 'Telgopor (EPS)',
            'descripcion' => 'Bandejas y protectores de embalaje de electrodomésticos o productos.',
            'condicion' => 'Limpio, seco y sin restos de comida ni cinta adhesiva.',
        ],
        [
            'icono' => '🛍️',
            'icono_bg' => 'bg-blue-100 text-blue-700',
            'cond_bg' => 'bg-blue-50 text-blue-800',
            'nombre' => 'Bolsas y Film Plástico',
            'descripcion' => 'Bolsas de supermercado, envoltorios plásticos limpios y film de cocina.',
            'condicion' => 'Limpios y secos; agrupados dentro de una misma bolsa.',
        ],
        [
            'icono' => '👕',
            'icono_bg' => 'bg-purple-100 text-purple-700',
            'cond_bg' => 'bg-purple-50 text-purple-800',
            'nombre' => 'Textiles y Ropa en Desuso',
            'descripcion' => 'Prendas, sábanas, toallas y retazos de tela.',
            'condicion' => 'Limpios y secos (y en buen estado si es para donación o reutilización).',
        ],
        [
            'icono' => '🪵',
            'icono_bg' => 'bg-yellow-100 text-yellow-700',
            'cond_bg' => 'bg-yellow-50 text-yellow-800',
            'nombre' => 'Madera y Poda Limpia',
            'descripcion' => 'Cajones de madera, listones pequeños, ramas finas y hojas secas.',
            'condicion' => 'Secos, sin clavos salientes ni restos de pintura tóxica.',
        ],
        [
            'icono' => '🛞',
            'icono_bg' => 'bg-gray-200 text-gray-800',
            'cond_bg' => 'bg-gray-100 text-gray-800',
            'nombre' => 'Neumáticos Fuera de Uso',
            'descripcion' => 'Cubiertas de bicicleta, moto o auto en desuso.',
            'condicion' => 'Limpios y sin acumulación de agua en su interior.',
        ],
        [
            'icono' => '🌿',
            'icono_bg' => 'bg-green-100 text-green-700',
            'cond_bg' => 'bg-green-50 text-green-800',
            'nombre' => 'Residuos Orgánicos Compostables',
            'descripcion' => 'Cáscaras de frutas y verduras, yerba usada, café, saquitos de té y cáscaras de huevo.',
            'condicion' => 'Sin plásticos, carnes, lácteos ni aceites en exceso.',
        ],
        [
            'icono' => '💊',
            'icono_bg' => 'bg-red-100 text-red-700',
            'cond_bg' => 'bg-red-50 text-red-800',
            'nombre' => 'Medicamentos Vencidos',
            'descripcion' => 'Blísteres, jarabes, cremas y medicamentos en desuso o vencidos.',
            'condicion' => 'En su envase original, sin tirar por el desagüe ni mezclar con residuos comunes.',
        ],
    ];

    $usaDatosPersistidos = $categoriasDesdeControlador !== null;
    $categorias = $categoriasDesdeControlador ?? collect($categoriasDemostrativas);
    $terminoBusqueda = $search ?? '';
@endphp

<div class="space-y-8">
    <div class="text-center max-w-2xl mx-auto space-y-4">
        <h1 class="text-3xl font-bold text-gray-900">Guía de Categorías y Residuos</h1>
        <p class="text-gray-600">Consulta los materiales aceptados, sus condiciones de entrega y ubica cómo clasificarlos.</p>

        <form id="form-buscar-categoria" method="GET" action="{{ route('categories.index') }}" class="flex gap-2 max-w-lg mx-auto pt-2">
            <input
                id="input-buscar-categoria"
                type="text"
                name="search"
                placeholder="Buscar material (ej. botellas, cartón, pilas)..."
                value="{{ $terminoBusqueda }}"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
            >
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2 rounded-lg transition">
                Buscar
            </button>
        </form>
    </div>

    @if ($usaDatosPersistidos && $terminoBusqueda !== '' && $categorias->isEmpty())
        <p role="status" class="text-center text-gray-600">
            No se encontraron categorías ni artículos para «{{ $terminoBusqueda }}».
        </p>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($categorias as $categoria)
            @php
                $esDemostrativa = is_array($categoria);
                $nombre = $esDemostrativa ? $categoria['nombre'] : $categoria->nombre;
                $descripcion = $esDemostrativa ? $categoria['descripcion'] : $categoria->descripcion;
                $condicion = $esDemostrativa ? $categoria['condicion'] : $categoria->instrucciones_preparacion;
                $articulos = $esDemostrativa ? collect() : $categoria->articulos;
                $puntosRecepcion = $esDemostrativa ? collect() : $categoria->puntosRecepcion;
            @endphp

            <article class="tarjeta-categoria bg-white rounded-lg shadow-sm border border-gray-100 p-6 space-y-3">
                @if ($esDemostrativa)
                    <div class="w-12 h-12 {{ $categoria['icono_bg'] }} rounded-lg flex items-center justify-center font-bold text-xl">
                        {{ $categoria['icono'] }}
                    </div>
                @else
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center font-bold text-xl text-white"
                        style="background-color: {{ $categoria->color_hex }}">
                        ♻️
                    </div>
                @endif

                <h3 class="text-xl font-semibold text-gray-800">{{ $nombre }}</h3>

                @if ($descripcion)
                    <p class="text-sm text-gray-600">{{ $descripcion }}</p>
                @endif

                @if ($condicion)
                    <div class="{{ $esDemostrativa ? $categoria['cond_bg'] : 'text-gray-800' }} p-3 rounded-md text-xs"
                        @unless ($esDemostrativa) style="background-color: {{ $categoria->color_hex }}20" @endunless>
                        <strong>Condición:</strong> {{ $condicion }}
                    </div>
                @endif

                @if ($articulos->isNotEmpty())
                    <ul class="list-disc pl-5 text-sm text-gray-700">
                        @foreach ($articulos as $articulo)
                            <li>{{ $articulo->nombre }}</li>
                        @endforeach
                    </ul>
                @endif

                @if ($puntosRecepcion->isNotEmpty())
                    <div class="space-y-2">
                        <h4 class="text-sm font-semibold text-gray-800">Puntos de recepción</h4>
                        @foreach ($puntosRecepcion as $punto)
                            <div class="text-sm text-gray-600">
                                <p class="font-medium text-gray-800">{{ $punto->nombre }}</p>
                                <p>{{ $punto->direccion }}</p>
                                @if ($punto->horario)
                                    <p>{{ $punto->horario }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>
        @endforeach
    </div>

    @unless ($usaDatosPersistidos)
        <p id="sin-resultados-categoria" class="hidden text-center text-gray-500">
            No se encontraron categorías que coincidan con tu búsqueda.
        </p>
    @endunless
</div>
@endsection

@push('scripts')
@unless ($usaDatosPersistidos)
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-buscar-categoria');
    const input = document.getElementById('input-buscar-categoria');
    const tarjetas = document.querySelectorAll('.tarjeta-categoria');
    const mensajeVacio = document.getElementById('sin-resultados-categoria');

    const normalizar = (texto) =>
        (texto || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();

    const filtrarCategorias = () => {
        const termino = normalizar(input?.value);
        let visibles = 0;

        tarjetas.forEach((tarjeta) => {
            const contenido = normalizar(tarjeta.textContent);
            const coincide = termino === '' || contenido.includes(termino);
            tarjeta.classList.toggle('hidden', !coincide);
            if (coincide) visibles++;
        });

        if (mensajeVacio) {
            mensajeVacio.classList.toggle('hidden', visibles > 0);
        }
    };

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        filtrarCategorias();
    });

    if (input?.value) {
        filtrarCategorias();
    }
});
</script>
@endunless
@endpush
