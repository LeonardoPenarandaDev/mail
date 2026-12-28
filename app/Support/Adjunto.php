<?php

namespace App\Support;

use App\Models\Incomingmail;
use App\Models\Outgoingmail;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Guarda los adjuntos de las cartas (solo PDF) en storage/app/cartas, fuera de public/, con un nombre único,
 * para que dos archivos con el mismo nombre original no se sobrescriban.
 */
class Adjunto
{
    public const CARPETA = 'cartas';

    /** Reglas de validación: se comprueba el contenido del archivo, no solo su extensión. Máximo 10 MB. */
    public const REGLAS = ['file', 'mimes:pdf', 'max:10240'];

    /** Ruta absoluta de un adjunto guardado, o null si no existe. */
    public static function ruta(?string $nombre): ?string
    {
        $nombre = basename((string) $nombre);
        $ruta = self::CARPETA . '/' . $nombre;

        return $nombre !== '' && Storage::disk('local')->exists($ruta) ? Storage::disk('local')->path($ruta) : null;
    }

    /** Respuesta que muestra el PDF en el navegador; 404 si el archivo no existe. */
    public static function mostrar(?string $nombre): BinaryFileResponse
    {
        $ruta = self::ruta($nombre);
        abort_if($ruta === null, 404);

        return response()->file($ruta, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Guarda el archivo subido en storage/app/cartas y devuelve el nombre con el que se guardó,
     * por ejemplo "20261228-a1b2c3d4-oficio-de-invitacion.pdf".
     */
    public static function guardar(UploadedFile $archivo): string
    {
        $base = Str::slug(pathinfo($archivo->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'adjunto';
        $nombre = date('Ymd') . '-' . Str::lower(Str::random(8)) . '-' . Str::limit($base, 80, '') . '.pdf';

        if ($archivo->storeAs(self::CARPETA, $nombre, 'local') === false) {
            throw new \RuntimeException('No se pudo guardar el adjunto.');
        }

        return $nombre;
    }

    /**
     * Borra un adjunto de storage/app/cartas si ya ninguna carta (entrante o saliente) lo usa.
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

        Storage::disk('local')->delete(self::CARPETA . '/' . $nombre);
    }
}
