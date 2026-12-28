@extends('layouts.dashboard')
@section('content')
 
    <section class="content">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Añadir carta entrante</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                            <li class="breadcrumb-item active">Crear carta</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>

        <section class="content">
            <div class="container-fluid">

                <div class="card card-default">

                    <div class="card-body">

                        <div>
                            @if ($types->isEmpty())
                                <div class="alert alert-warning">
                                    Todavía no hay tipos de carta. <a href="{{ route('form_tipe') }}">Crea al menos uno</a> antes de registrar una carta.
                                </div>
                            @endif
                            <form class="needs-validation" novalidate action="{{ route('tambah_surat_masuk') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Número de carta entrante</label>
                                            <input type="text" name="no_suratmasuk" value="{{ old('no_suratmasuk') }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" required>
                                            
                                        </div>
                                    </div>
    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Título de la carta entrante</label>
                                            <input type="text" name="judul_suratmasuk" value="{{ old('judul_suratmasuk') }}" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp" required>
                                        </div>
                                    </div>
                                </div>
    

                                <div class="row">
                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Tipo de carta</label>
                                            <select class="form-control" name="tipe"required>
                                                @foreach ($types as $data)
                                                <option value="{{ $data['id'] }}" @selected(old('tipe') == $data['id'])>{{ $data['type'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Origen de la carta</label>
                                            <input type="text" name="asal_suratmasuk" value="{{ old('asal_suratmasuk') }}" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp"required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Fecha de entrada</label>
                                            <input type="date" name="tgl_suratmasuk" value="{{ old('tgl_suratmasuk') }}" class="form-control" id="exampleInputEmail1"
                                            aria-describedby="emailHelp" placeholder="dd-mm-aaaa" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Asunto</label>
                                            <input type="text" name="perihal_suratmasuk" value="{{ old('perihal_suratmasuk') }}" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp" required>
                                        </div>
                                    </div>
                                </div>
    
                                <div class="form-group">
                                    <label form="exampleInputEmail1">Contenido de la carta</label>
                                    <textarea class="form-control" rows="3" name="isi_suratmasuk" required>{{ old('isi_suratmasuk') }}</textarea>
                                </div>
                                
                               
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Archivo adjunto</label>
                                    <input type="file" name="file_sm" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp" accept="application/pdf" required>
                                </div>
                                
                                
                                <button type="submit" class="btn btn-primary">Enviar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


           
        </section>
    @endsection



