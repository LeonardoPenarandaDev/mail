@extends('layouts.dashboard')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Redactar email</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('emails') }}">Correo electrónico</a></li>
                        <li class="breadcrumb-item active">Redactar</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-default">
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle mr-2"></i>Revisa los campos marcados en rojo.
                        </div>
                    @endif

                    <form action="{{ route('email_enviar') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label for="para">Para</label>
                            <input type="text" id="para" name="para" class="form-control @error('para') is-invalid @enderror"
                                value="{{ $valores['para'] }}" placeholder="nombre@ejemplo.com, otra@ejemplo.com">
                            @error('para')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            <small class="form-text text-muted">Puedes escribir varias direcciones separadas por comas.</small>
                        </div>

                        <div class="form-group">
                            <label for="cc">CC <span class="text-muted font-weight-normal">(opcional)</span></label>
                            <input type="text" id="cc" name="cc" class="form-control @error('cc') is-invalid @enderror"
                                value="{{ $valores['cc'] }}">
                            @error('cc')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="asunto">Asunto</label>
                            <input type="text" id="asunto" name="asunto" class="form-control @error('asunto') is-invalid @enderror"
                                value="{{ $valores['asunto'] }}" maxlength="255">
                            @error('asunto')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="mensaje">Mensaje</label>
                            <textarea id="mensaje" name="mensaje" rows="10" class="form-control @error('mensaje') is-invalid @enderror">{{ $valores['mensaje'] }}</textarea>
                            @error('mensaje')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        @if ($carta)
                            <input type="hidden" name="carta" value="{{ $carta->id }}">
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="adjuntar_carta" name="adjuntar_carta" value="1"
                                    @checked(old('adjuntar_carta', true))>
                                <label class="form-check-label" for="adjuntar_carta">
                                    Adjuntar el PDF de la carta <strong>{{ $carta->no_sk }}</strong> ({{ $carta->file_sk }})
                                </label>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="adjuntos">Archivos adjuntos <span class="text-muted font-weight-normal">(opcional)</span></label>
                            <input type="file" id="adjuntos" name="adjuntos[]" multiple
                                class="form-control @error('adjuntos') is-invalid @enderror @error('adjuntos.*') is-invalid @enderror">
                            @error('adjuntos')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            @foreach ($errors->get('adjuntos.*') as $mensajes)
                                <span class="invalid-feedback">{{ $mensajes[0] }}</span>
                            @endforeach
                            <small class="form-text text-muted">Hasta 10 archivos de 10 MB como máximo cada uno.</small>
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane mr-1"></i> Enviar</button>
                        <a href="{{ route('emails') }}" class="btn btn-outline-secondary ml-2">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
