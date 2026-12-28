@extends('layouts.dashboard')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Detalle del email</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('emails') }}">Correo electrónico</a></li>
                        <li class="breadcrumb-item active">Detalle</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered" style="width: 100%">
                        <tbody>
                            <tr>
                                <td style="width: 25%">Estado</td>
                                <td>
                                    @if ($email->estado === 'enviado')
                                        <span class="badge badge-success">Enviado</span>
                                    @else
                                        <span class="badge badge-danger">Error</span>
                                        <div class="text-danger small mt-1">{{ $email->error }}</div>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Fecha</td>
                                <td>{{ $email->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td>Enviado por</td>
                                <td>{{ $email->remitente->name ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td>Para</td>
                                <td>{{ $email->para }}</td>
                            </tr>
                            @if ($email->cc)
                                <tr>
                                    <td>CC</td>
                                    <td>{{ $email->cc }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td>Asunto</td>
                                <td>{{ $email->asunto }}</td>
                            </tr>
                            @if ($email->carta)
                                <tr>
                                    <td>Carta saliente</td>
                                    <td><a href="{{ route('detail_keluar', $email->carta->id) }}">{{ $email->carta->no_sk }} — {{ $email->carta->judul_sk }}</a></td>
                                </tr>
                            @endif
                            <tr>
                                <td>Mensaje</td>
                                <td>{!! nl2br(e($email->mensaje)) !!}</td>
                            </tr>
                            <tr>
                                <td>Archivos adjuntos</td>
                                <td>
                                    @forelse ($email->adjuntos ?? [] as $i => $adjunto)
                                        <div>
                                            <a href="{{ route('email_adjunto', [$email->id, $i]) }}"><i class="fas fa-paperclip mr-1"></i>{{ $adjunto['nombre'] }}</a>
                                        </div>
                                    @empty
                                        <span class="text-muted">Ninguno</span>
                                    @endforelse
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <a href="{{ route('emails') }}" class="btn btn-outline-secondary mt-3">Volver al historial</a>
                    <a href="{{ route('email_nuevo') }}" class="btn btn-primary mt-3 ml-2"><i class="fas fa-pen mr-1"></i> Redactar otro</a>
                </div>
            </div>
        </div>
    </section>
@endsection
