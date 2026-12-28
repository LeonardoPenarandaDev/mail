@extends('layouts.dashboard')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Correo electrónico</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Correo electrónico</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.css" />

    <section class="content">
        <div class="container-fluid">
            <div class="card card-default">
                <div class="card-body">
                    <a class="btn btn-primary" style="margin-bottom: 2%" href="{{ route('email_nuevo') }}">
                        <i class="fas fa-pen mr-1"></i> Redactar email
                    </a>

                    <table id="myTable" class="table center-aligned-table dt-responsive" style="width:100%">
                        <thead>
                            <tr class="text-primary">
                                <th>Fecha</th>
                                <th>Para</th>
                                <th>Asunto</th>
                                <th>Enviado por</th>
                                <th>Estado</th>
                                <th style="text-align: center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($emails as $email)
                                <tr>
                                    <td data-order="{{ $email->created_at->timestamp }}">{{ $email->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $email->para }}</td>
                                    <td>
                                        {{ $email->asunto }}
                                        @if ($email->adjuntos)
                                            <i class="fas fa-paperclip text-muted ml-1" title="Con archivos adjuntos"></i>
                                        @endif
                                    </td>
                                    <td>{{ $email->remitente->name ?? '—' }}</td>
                                    <td>
                                        @if ($email->estado === 'enviado')
                                            <span class="badge badge-success">Enviado</span>
                                        @else
                                            <span class="badge badge-danger">Error</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center">
                                        <a class="btn btn-outline-primary btn-sm" href="{{ route('email_detalle', $email->id) }}">Ver detalle</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#myTable').DataTable({
                language: { url: 'https://cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json' },
                responsive: true,
                order: [[0, 'desc']]
            });
        });
    </script>
@endsection
