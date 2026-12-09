<?php

namespace App\Support;

use App\Models\CategoriaResiduo;

/**
 * Dibujos de la guía ilustrada: qué pictograma lleva cada categoría y sus 3 pasos.
 *
 * Se busca por el slug de la categoría (el mismo del CategoriaResiduoSeeder).
 * Cada paso es [figura, texto]; la figura es el nombre de un dibujo de
 * resources/views/partials/pictograma.blade.php.
 *
 * Si una categoría nueva no está en la lista (por ejemplo, una que cargue
 * el admin), usa un dibujo y unos pasos genéricos en vez de romper la página.
 */
class GuiaIlustrada
{
    private const CATEGORIAS = [
        'plasticos' => ['botella', [['vaciar', 'Vaciala'], ['enjuagar', 'Enjuagala'], ['aplastar', 'Aplastala']]],
        'papel-carton' => ['caja', [['seco', 'Seco y sin restos de comida'], ['aplastar', 'Desarmá las cajas'], ['punto', 'Llevalo al punto verde']]],
        'vidrio' => ['frasco', [['enjuagar', 'Enjuagalo'], ['tapa', 'Sacale la tapa de metal'], ['punto', 'Entero, al punto verde']]],
        'metales' => ['lata', [['enjuagar', 'Enjuagala'], ['aplastar', 'Aplastala'], ['punto', 'Juntalas y llevalas']]],
        'organicos' => ['manzana', [['manzana', 'Cáscaras, yerba y café'], ['sincarne', 'Sin carne ni lácteos'], ['compost', 'A la compostera']]],
        'electronicos-pilas' => ['pila', [['completo', 'Aparato completo, sin desarmar'], ['cerrar', 'Pilas en un envase cerrado'], ['punto', 'Al punto verde']]],
        'aceite-vegetal' => ['aceite', [['enfriar', 'Dejalo enfriar'], ['colar', 'Colalo'], ['cerrar', 'En botella bien cerrada']]],
        'tetra-brik' => ['brik', [['enjuagar', 'Enjuagalo por dentro'], ['vaciar', 'Escurrilo'], ['aplastar', 'Aplastalo']]],
        'telgopor' => ['bandeja', [['vaciar', 'Sin restos de comida'], ['seco', 'Limpio y seco, sin cinta'], ['punto', 'Llevalo al punto verde']]],
        'bolsas-film' => ['bolsa', [['seco', 'Limpias y secas'], ['bolsa', 'Todas dentro de una bolsa'], ['punto', 'Llevalas al punto verde']]],
        'textiles' => ['remera', [['seco', 'Lavada y seca'], ['bolsa', 'En una bolsa cerrada'], ['punto', 'A donación o punto verde']]],
        'madera-poda' => ['rama', [['seco', 'Seca'], ['sinclavos', 'Sin clavos salientes'], ['punto', 'Llevala al punto verde']]],
        'neumaticos' => ['neumatico', [['vaciar', 'Sin agua adentro'], ['seco', 'Limpio'], ['punto', 'Al punto de recepción']]],
        'medicamentos' => ['remedio', [['remedio', 'En su envase original'], ['sindesague', 'Nunca por el desagüe'], ['punto', 'A la farmacia o punto verde']]],
    ];

    private const GENERICA = ['punto', [['seco', 'Limpio y seco'], ['punto', 'Llevalo al punto verde']]];

    /** Nombre del dibujo principal de la categoría (el del frente de la tarjeta). */
    public static function figura(CategoriaResiduo $categoria): string
    {
        return (self::CATEGORIAS[$categoria->slug] ?? self::GENERICA)[0];
    }

    /**
     * Los pasos para prepararla, listos para recorrer en la vista.
     *
     * @return list<array{figura: string, texto: string}>
     */
    public static function pasos(CategoriaResiduo $categoria): array
    {
        $pasos = (self::CATEGORIAS[$categoria->slug] ?? self::GENERICA)[1];

        return array_map(fn (array $paso): array => ['figura' => $paso[0], 'texto' => $paso[1]], $pasos);
    }
}
