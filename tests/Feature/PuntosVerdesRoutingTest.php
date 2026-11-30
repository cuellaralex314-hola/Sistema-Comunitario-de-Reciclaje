<?php

namespace Tests\Feature;

use Tests\TestCase;

class PuntosVerdesRoutingTest extends TestCase
{
    public function test_legacy_reception_points_url_redirects_to_the_existing_page(): void
    {
        $this->get('/puntos-recepcion')
            ->assertRedirect(route('puntos-verdes.index'));
    }

    public function test_green_points_page_is_available(): void
    {
        $this->get(route('puntos-verdes.index'))
            ->assertOk()
            ->assertSee('Puntos Verdes de Reciclaje');
    }

    public function test_point_status_is_calculated_from_the_formosa_day_and_time(): void
    {
        $this->travelTo(now('America/Argentina/Cordoba')->setDate(2026, 11, 29)->setTime(8, 15));

        try {
            $content = $this->get(route('puntos-verdes.index'))
                ->assertOk()
                ->getContent();

            $this->assertSame(4, substr_count($content, 'Abierto'));
            $this->assertSame(11, substr_count($content, 'Cerrado'));
        } finally {
            $this->travelBack();
        }
    }
}
