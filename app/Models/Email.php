<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Email enviado desde el panel (historial).
 */
class Email extends Model
{
    protected $fillable = ['para', 'cc', 'asunto', 'mensaje', 'adjuntos', 'outgoingmail_id', 'enviado_por', 'estado', 'error'];

    protected $casts = [
        'adjuntos' => 'array',
    ];

    public function remitente()
    {
        return $this->belongsTo(User::class, 'enviado_por');
    }

    public function carta()
    {
        return $this->belongsTo(Outgoingmail::class, 'outgoingmail_id');
    }

    /** Lista de direcciones a partir de un texto separado por comas, punto y coma o saltos de línea. */
    public static function direcciones(?string $texto): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/[,;\s]+/', (string) $texto))));
    }
}
