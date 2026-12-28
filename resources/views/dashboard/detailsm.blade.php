@extends('layouts.dashboard')
@section('content')



    <section class="content">
        <div class="card-body">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detalle de la carta</h3>
                </div>

                <div class="card-body">
                    <table class="table table-bordered" style="width: 100%">

                        <tbody>
                            <tr>

                                <td style="width: 30%">Remitente</td>
                                <td>
                                    {{ App\Models\User::where('id', $detail->pengirim_sm)->value('name') }}
                                </td>

                            </tr>

                            <tr>

                                <td>Número de carta entrante</td>
                                <td>
                                    {{ $detail->no_sm }}
                                </td>

                            </tr>
                            <tr>

                                <td>Título de la carta entrante</td>
                                <td>
                                    {{ $detail->judul_sm }}
                                </td>

                            </tr>
                            <tr>

                                <td>Tipo de carta</td>
                                <td>
                                    {{ App\Models\Type::where('id', $detail->id_type)->value('type') }}
                                </td>

                            </tr>
                            <tr>

                                <td>Origen de la carta</td>
                                <td>
                                    {{ $detail->asal_surat }}
                                </td>

                            </tr>
                            <tr>

                                <td>Fecha de la carta entrante</td>
                                <td>
                                    {{ $detail->tgl_masuk }}
                                </td>

                            </tr>
                            <tr>

                                <td>Asunto de la carta entrante</td>
                                <td>
                                    {{ $detail->perihal_sm }}
                                </td>

                            </tr>
                            <tr>

                                <td>Archivo de la carta entrante</td>
                                <td>
                                    &nbsp;&nbsp;{{ $detail->file_sm }}
                                    <a href="{{ route('open_surat_masuk', $detail->file_sm) }}"
                                        class="btn btn-primary btn-sm" target="_blank"><i
                                            class="fa fa-eye"></i>&nbsp;&nbsp;Ver</a>
                                </td>

                            </tr>
                            <tr>

                                <td>Contenido de la carta entrante</td>
                                <td>
                                    {{ $detail->isi_sm }}
                                </td>

                            </tr>

                        </tbody>
                    </table>
                </div>


                <div class="row">
                    <div class="container">
                        <div class="col-md-3 ml-auto">
                            @if (Auth::user()->level == 'kepsek')
                                <button class="btn btn-outline-primary btn-block" data-toggle="collapse"
                                    data-target="#collapseExample" aria-expanded="false"
                                    aria-controls="collapseExample">Crear disposición</button><br>
                            @endif
                        </div>
                    </div>
                </div>

                @if (!$dis)
                    <div class="collapse" id="collapseExample">
                        <div class="card card-body">
                            <form class="needs-validation" novalidate action="{{ route('tambah_disposisi') }}" method="post">
                                {{ csrf_field() }}

                                <div class="from-group">
                                    <label for="exampleInputEmail1">Destinatario</label>
                                    <select class="form-control" name="user">
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Mensaje</label>
                                    <textarea class="form-control" rows="10" name="pesan" required></textarea>
                                </div>

                                <input type="hidden" name="id_sm" value="{{ $detail->id }}">
                                <button type="submit" class="btn btn-info btn-block">Enviar</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
