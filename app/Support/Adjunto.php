<?php

namespace App\Support;

use App\Models\Incomingmail;
use App\Models\Outgoingmail;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Guarda los adjuntos de las cartas en public/uploadfile con un nombre único,
 * para que dos archivos con el mismo nombre original no se sobrescriban.
 */
class Adjunto
{
    public const CARPETA = 'uploadfile';

    /**
     * Mueve el archivo subido a public/uploadfile y devuelve el nombre con el que se guardó,
     * por ejemplo "20261228-a1b2c3d4-oficio-de-invitacion.pdf".
     */
    public static function guardar(UploadedFile $archivo): string
    {
        $base = Str::slug(pathinfo($archivo->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'adjunto';
        $extension = strtolower($archivo->getClientOriginalExtension() ?: 'pdf');
        $nombre = date('Ymd') . '-' . Str::lower(Str::random(8)) . '-' . Str::limit($base, 80, '') . '.' . $extension;

        $archivo->move(public_path(self::CARPETA), $nombre);

        return $nombre;
    }

    /**
     * Borra un adjunto de public/uploadfile si ya ninguna carta (entrante o saliente) lo usa.
     * Llamar después de guardar o eliminar la carta, para que ella misma ya no cuente.
     */
    public static function borrar(?string $nombre): void
    {
        $nombre = basename((string) $nombre);
        if ($nombre === '' || $nombre === '.' || $nombre === '..') {
            return;
        }

        // Los adjuntos antiguos (con su nombre original) pueden estar compartidos entre cartas.
        if (Incomingmail::where('file_sm', $nombre)->exists() || Outgoingmail::where('file_sk', $nombre)->exists()) {
            return;
        }

        $ruta = public_path(self::CARPETA . DIRECTORY_SEPARATOR . $nombre);
        if (is_file($ruta)) {
            @unlink($ruta);
        }
    }
}
