<?php

namespace Tests\Unit;

use App\Support\HorarioPunto;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

/**
 * Interpretación del horario en texto libre de los puntos verdes.
 * 30/11/2026 es lunes; 29/11/2026, domingo.
 */
class HorarioPuntoTest extends TestCase
{
    private function momento(string $fechaHora): Carbon
    {
        return Carbon::parse($fechaHora, 'America/Argentina/Cordoba');
    }

    public function test_rango_de_dias_y_horas(): void
    {
        $texto = 'Lunes a Sábados: 08:00 - 18:00 hs';

        $this->assertTrue(HorarioPunto::estaAbierto($texto, $this->momento('2026-11-30 10:00')));
        $this->assertFalse(HorarioPunto::estaAbierto($texto, $this->momento('2026-11-30 07:59')));
        $this->assertFalse(HorarioPunto::estaAbierto($texto, $this->momento('2026-11-30 18:00')));
        $this->assertFalse(HorarioPunto::estaAbierto($texto, $this->momento('2026-11-29 10:00')));
    }

    public function test_rango_que_da_la_vuelta_a_la_semana(): void
    {
        $horario = HorarioPunto::desdeTexto('Martes a Domingos: 10:00 - 19:00 hs');

        $this->assertSame([0, 2, 3, 4, 5, 6], $horario->dias);
    }

    public function test_sin_tildes_y_con_a_entre_las_horas(): void
    {
        $horario = HorarioPunto::desdeTexto('miercoles a domingo 8:00 a 16:00');

        $this->assertSame([0, 3, 4, 5, 6], $horario->dias);
        $this->assertSame('08:00', $horario->abre);
        $this->assertSame('16:00', $horario->cierra);
    }

    public function test_todos_los_dias_y_un_solo_dia(): void
    {
        $this->assertSame([0, 1, 2, 3, 4, 5, 6], HorarioPunto::desdeTexto('Todos los días: 9:00 - 21:00')->dias);
        $this->assertSame([3], HorarioPunto::desdeTexto('Miércoles: 08:30 - 12:00')->dias);
    }

    public function test_texto_que_no_se_entiende_devuelve_null(): void
    {
        $momento = $this->momento('2026-11-30 10:00');

        $this->assertNull(HorarioPunto::estaAbierto(null, $momento));
        $this->assertNull(HorarioPunto::estaAbierto('', $momento));
        $this->assertNull(HorarioPunto::estaAbierto('Consultar por teléfono', $momento));
        $this->assertNull(HorarioPunto::estaAbierto('Lunes a Viernes', $momento));
        $this->assertNull(HorarioPunto::estaAbierto('Lunes: 18:00 - 08:00', $momento));
    }
}
