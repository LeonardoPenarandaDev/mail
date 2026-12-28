<?php

namespace App\Support;

/**
 * Texto de confirmación al eliminar algo que arrastra cartas en cascada (un tipo de carta o un usuario).
 */
class AvisoBorrado
{
    /**
     * Ej.: "¿Seguro que quieres eliminar el tipo de carta «Circular»?
     *       También se borrarán 3 cartas (con sus archivos adjuntos) y 1 disposición. Esta acción no se puede deshacer."
     */
    public static function mensaje(string $queEs, string $nombre, int $cartas, int $disposiciones): string
    {
        $texto = "¿Seguro que quieres eliminar {$queEs} «{$nombre}»?";

        $partes = [];
        if ($cartas > 0) {
            $partes[] = $cartas . ($cartas === 1 ? ' carta' : ' cartas') . ' (con sus archivos adjuntos)';
        }
        if ($disposiciones > 0) {
            $partes[] = $disposiciones . ($disposiciones === 1 ? ' disposición' : ' disposiciones');
        }

        if ($partes) {
            $texto .= "\n\nTambién se borrarán " . implode(' y ', $partes) . '. Esta acción no se puede deshacer.';
        }

        return $texto;
    }
}
