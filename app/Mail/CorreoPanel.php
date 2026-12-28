<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email redactado en el panel (EmailController@store).
 */
class CorreoPanel extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param array<int, array{nombre: string, ruta: string}> $archivos rutas absolutas de los adjuntos
     */
    public function __construct(
        public string $asunto,
        public string $mensaje,
        public array $archivos = [],
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->asunto);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.panel',
            text: 'emails.panel-texto',
        );
    }

    public function attachments(): array
    {
        return array_map(
            fn ($a) => Attachment::fromPath($a['ruta'])->as($a['nombre']),
            $this->archivos
        );
    }
}
