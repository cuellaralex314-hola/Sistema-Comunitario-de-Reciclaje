<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * Interpreta el horario de un punto verde, que el administrador carga como
 * texto libre, y responde si está abierto en un momento dado.
 *
 * Formatos que entiende (mayúsculas y tildes no importan):
 *   "Lunes a Sábados: 08:00 - 18:00 hs"
 *   "Martes a Domingos 10:00 a 19:00"
 *   "Todos los días: 9:00 - 21:00"
 *   "Miércoles: 08:30 - 12:00"
 *
 * Si el texto no tiene ese formato, estaAbierto() devuelve null y la vista
 * muestra "Ver horario" en lugar de inventar Abierto/Cerrado.
 */
class HorarioPunto
{
    /** Día de la semana como lo numera Carbon: 0 = domingo ... 6 = sábado. */
    private const DIAS = [
        'domingo' => 0, 'lunes' => 1, 'martes' => 2, 'miercoles' => 3,
        'jueves' => 4, 'viernes' => 5, 'sabado' => 6,
    ];

    /**
     * @param  list<int>  $dias
     */
    private function __construct(
        public readonly array $dias,
        public readonly string $abre,
        public readonly string $cierra,
    ) {}

    /** Devuelve null si el texto no se puede interpretar. */
    public static function desdeTexto(?string $texto): ?self
    {
        if ($texto === null || trim($texto) === '') {
            return null;
        }

        $normal = self::normalizar($texto);

        // Horas: "08:00 - 18:00" o "8:00 a 18:00".
        if (! preg_match('/(\d{1,2}):(\d{2})\s*(?:-|a|hasta)\s*(\d{1,2}):(\d{2})/', $normal, $h)) {
            return null;
        }

        $abre = sprintf('%02d:%s', $h[1], $h[2]);
        $cierra = sprintf('%02d:%s', $h[3], $h[4]);

        if ($abre >= $cierra || $h[1] > 23 || $h[3] > 24) {
            return null;
        }

        $dias = self::dias($normal);

        return $dias === null ? null : new self($dias, $abre, $cierra);
    }

    /** true / false según el día y la hora; null si el horario no se entiende. */
    public static function estaAbierto(?string $texto, CarbonInterface $momento): ?bool
    {
        $horario = self::desdeTexto($texto);

        if ($horario === null) {
            return null;
        }

        $hora = $momento->format('H:i');

        return in_array($momento->dayOfWeek, $horario->dias, true)
            && $hora >= $horario->abre
            && $hora < $horario->cierra;
    }

    /** @return list<int>|null */
    private static function dias(string $texto): ?array
    {
        if (str_contains($texto, 'todos los dias')) {
            return [0, 1, 2, 3, 4, 5, 6];
        }

        $patron = implode('|', array_keys(self::DIAS));

        // Rango: "lunes a sabados" (la "s" final es opcional).
        if (preg_match("/\\b($patron)s?\\s+(?:a|al)\\s+($patron)s?\\b/", $texto, $m)) {
            $desde = self::DIAS[$m[1]];
            $hasta = self::DIAS[$m[2]];
            $dias = [];

            // Recorre la semana dando la vuelta si hace falta (martes a domingo).
            for ($d = $desde; ; $d = ($d + 1) % 7) {
                $dias[] = $d;

                if ($d === $hasta) {
                    break;
                }
            }

            sort($dias);

            return $dias;
        }

        // Un solo día: "miercoles: 08:30 - 12:00".
        if (preg_match("/\\b($patron)s?\\b/", $texto, $m)) {
            return [self::DIAS[$m[1]]];
        }

        return null;
    }

    /** Minúsculas y sin tildes, para comparar "Sábados" con "sabado". */
    private static function normalizar(string $texto): string
    {
        $texto = mb_strtolower($texto);

        return strtr($texto, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u']);
    }
}
