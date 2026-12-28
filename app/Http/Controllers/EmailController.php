<?php

namespace App\Http\Controllers;

use App\Mail\CorreoPanel;
use App\Support\Adjunto;
use App\Models\Email;
use App\Models\Outgoingmail;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Envío de emails desde el panel (solo Secretaría) y su historial.
 * Los adjuntos se guardan en storage/app/correos (fuera de public/).
 */
class EmailController extends Controller
{
    private const CARPETA = 'correos';

    /** Historial de emails enviados. */
    public function index()
    {
        $emails = Email::with('remitente')->latest()->get();

        return view('dashboard.emails', compact('emails'));
    }

    /** Formulario para redactar. Con ?carta=ID se prepara el envío de una carta saliente con su PDF. */
    public function create(Request $request)
    {
        $carta = $request->filled('carta') ? Outgoingmail::find($request->query('carta')) : null;

        $valores = [
            'para' => old('para', ''),
            'cc' => old('cc', ''),
            'asunto' => old('asunto', $carta ? "Carta {$carta->no_sk}: {$carta->judul_sk}" : ''),
            'mensaje' => old('mensaje', $carta
                ? "Buenos días:\n\nAdjuntamos la carta {$carta->no_sk} sobre «{$carta->perihal_sk}».\n\nUn saludo."
                : ''),
        ];

        return view('dashboard.emailnuevo', compact('carta', 'valores'));
    }

    /** Envía el email y lo registra en el historial, haya salido bien o no. */
    public function store(Request $request)
    {
        $validador = Validator::make($request->all(), [
            'para' => 'required|string',
            'cc' => 'nullable|string',
            'asunto' => 'required|string|max:255',
            'mensaje' => 'required|string',
            'adjuntos' => 'nullable|array|max:10',
            'adjuntos.*' => 'file|max:10240',
            'carta' => 'nullable|integer|exists:outgoingmails,id',
        ]);

        // Cada dirección de "Para" y "CC" tiene que ser un email válido.
        $validador->after(function ($v) use ($request) {
            foreach (['para', 'cc'] as $campo) {
                foreach (Email::direcciones($request->input($campo)) as $direccion) {
                    if (!filter_var($direccion, FILTER_VALIDATE_EMAIL)) {
                        $v->errors()->add($campo, "«{$direccion}» no es una dirección de correo electrónico válida.");
                    }
                }
            }
            if (!$v->errors()->has('para') && !Email::direcciones($request->input('para'))) {
                $v->errors()->add('para', 'Escribe al menos un destinatario.');
            }
        });

        $validador->validate();

        $para = Email::direcciones($request->input('para'));
        $cc = Email::direcciones($request->input('cc'));

        // Adjuntos: los subidos y, si viene de una carta saliente, el PDF de la carta.
        $adjuntos = [];
        foreach ($request->file('adjuntos', []) as $archivo) {
            $adjuntos[] = $this->guardarAdjunto($archivo);
        }

        $carta = $request->filled('carta') ? Outgoingmail::find($request->input('carta')) : null;
        if ($carta && $request->boolean('adjuntar_carta')) {
            $pdf = Adjunto::ruta($carta->file_sk);
            if ($pdf !== null) {
                $adjuntos[] = $this->copiarAdjunto($pdf, $carta->file_sk);
            }
        }

        // Se guarda antes de enviar, para que ningún email salga sin quedar en el historial.
        $email = Email::create([
            'para' => implode(', ', $para),
            'cc' => $cc ? implode(', ', $cc) : null,
            'asunto' => $request->input('asunto'),
            'mensaje' => $request->input('mensaje'),
            'adjuntos' => $adjuntos,
            'outgoingmail_id' => $carta?->id,
            'enviado_por' => Auth::id(),
            'estado' => 'error',
            'error' => 'El envío no llegó a completarse.',
        ]);

        try {
            $archivos = array_map(fn ($a) => ['nombre' => $a['nombre'], 'ruta' => Storage::path($a['ruta'])], $adjuntos);
            $envio = Mail::to($para);
            if ($cc) {
                $envio->cc($cc);
            }
            $envio->send(new CorreoPanel($email->asunto, $email->mensaje, $archivos));

            $email->estado = 'enviado';
            $email->error = null;
            session()->flash('message', 'Email enviado correctamente.');
        } catch (\Throwable $e) {
            report($e);
            $email->estado = 'error';
            $email->error = $e->getMessage();
            session()->flash('delete', 'No se pudo enviar el email. Revisa la configuración del correo (detalle abajo).');
        }

        $email->save();

        return redirect()->route('email_detalle', $email->id);
    }

    /** Detalle de un email del historial. */
    public function show(Email $email)
    {
        $email->load('remitente', 'carta');

        return view('dashboard.emaildetalle', compact('email'));
    }

    /** Descarga de un adjunto de un email del historial. */
    public function adjunto(Email $email, int $indice)
    {
        $adjunto = ($email->adjuntos ?? [])[$indice] ?? null;
        abort_unless($adjunto && Storage::exists($adjunto['ruta']), 404);

        return Storage::download($adjunto['ruta'], $adjunto['nombre']);
    }

    /** @return array{nombre: string, ruta: string} */
    private function guardarAdjunto(UploadedFile $archivo): array
    {
        $nombre = $archivo->getClientOriginalName();
        $ruta = $archivo->storeAs(self::CARPETA, $this->nombreUnico($nombre));

        return ['nombre' => $nombre, 'ruta' => $ruta];
    }

    /** @return array{nombre: string, ruta: string} */
    private function copiarAdjunto(string $origen, string $nombre): array
    {
        $ruta = self::CARPETA . '/' . $this->nombreUnico($nombre);
        Storage::put($ruta, file_get_contents($origen));

        return ['nombre' => $nombre, 'ruta' => $ruta];
    }

    private function nombreUnico(string $nombre): string
    {
        $base = Str::slug(pathinfo($nombre, PATHINFO_FILENAME)) ?: 'adjunto';
        $extension = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));

        return date('Ymd') . '-' . Str::lower(Str::random(8)) . '-' . Str::limit($base, 80, '') . ($extension ? ".{$extension}" : '');
    }
}
