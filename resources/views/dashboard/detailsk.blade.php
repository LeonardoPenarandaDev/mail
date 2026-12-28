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

                                    <td>Remitente</td>
                                    <td>
                                        {{ App\Models\User::where('id', $detail->pengirim_sk)->value('name') }}
                                    </td>

                                </tr>
                                
                                <tr>

                                    <td style="width: 30%">Para</td>
                                    <td>
                                    @if (!App\Models\user::where('id', $detail->kepada)->value('name'))
                                        {{ $detail->kepada_external }}
                                    @endif
                                    @if (App\Models\user::where('id', $detail->kepada)->value('name'))
                                            {{ App\Models\user::where('id', $detail->kepada)->value('name') }}
                                    @endif
                                    </td>

                                </tr>
                                <tr>

                                    <td>Número de carta saliente</td>
                                    <td>
                                        {{ $detail->no_sk }}
                                    </td>

                                </tr>
                                <tr>

                                    <td>Título de la carta saliente</td>
                                    <td>
                                        {{ $detail->judul_sk }}
                                    </td>

                                </tr>
                                <tr>

                                    <td>Tipo de carta</td>
                                    <td>
                                        {{ App\Models\Type::where('id', $detail->id_type)->value('type') }}
                                    </td>

                                </tr>
                                <tr>

                                    <td>Destino de la carta</td>
                                    <td>
                                        {{ $detail->tujuan_surat}}
                                    </td>

                                </tr>
                                <tr>

                                    <td>Fecha</td>
                                    <td>
                                        {{ $detail->tgl_keluar }}
                                    </td>

                                </tr>
                                <tr>

                                    <td>Asunto de la carta saliente</td>
                                    <td>
                                        {{ $detail->perihal_sk }}
                                    </td>

                                </tr>
                                <tr>

                                    <td>Archivo de la carta saliente</td>
                                    <td>
                                        {{ $detail->file_sk }}
                                        <a href="{{ route('open_surat_keluar', $detail->file_sk) }}" class="btn btn-primary btn-sm" target="_blank"><i
                                            class="fa fa-eye"></i>&nbsp;&nbsp;Ver</a>
                                    </td>

                                </tr>
                                <tr>

                                    <td>Contenido de la carta saliente</td>
                                    <td>
                                        {{ $detail->isi_sk }}
                                    </td>

                                </tr>
                                
                                <tr>

                                    <td>Estado</td>
                                    <td>
                                        @if ($detail->status == 'disetujui')
                                            <span class="badge badge-success">Carta aprobada</span>
                                        @elseif ($detail->status == 'ditolak')
                                            <span class="badge badge-danger">Carta rechazada</span>
                                        @elseif ($detail->status == 'belum')
                                            <span class="badge badge-warning">Pendiente de confirmación</span>
                                        @endif
                                    </td>

                                </tr>
                                

                                <tr>
                                <td>Observaciones</td>
                                    <td>
                                        {{ $detail->keterangan }}
                                    </td>

                                </tr>
                            </tbody>
                        </table>
                        @if (Auth::user()->level == 'tatausaha')
                            <a href="{{ route('email_nuevo', ['carta' => $detail->id]) }}" class="btn btn-outline-primary mt-3">
                                <i class="fas fa-paper-plane mr-1"></i> Enviar por email
                            </a>
                        @endif
                    </div>  

                     {{-- <div class="row">

                        <div class="col-md-3 ml-auto">
                 @if (Auth::user()->level == 'kepsek')
                            <button class="btn btn-outline-primary btn-block" data-toggle="collapse"
                                data-target="#collapseExample" aria-expanded="false"
                                aria-controls="collapseExample">Disposiciones</button>
                                @endif
                        </div>
                    </div> --}}
                                {{-- <tr>

                                    <td>Fecha</td>
                                    <td>
                                        {{ $detail->created_at }}
                                    </td>

                                </tr>
                                <tr>

                                    <td>Dari</td>
                                    <td>
                                        {{ App\Models\User::where('id', $detail->mail_from)->value('name') }}
                                    </td>

                                </tr>
                                <tr>

                                    <td>Para</td>
                                    <td>
                                        {{ App\Models\User::where('id', $detail->mail_to)->value('name') }}
                                    </td>

                                </tr>
                                <tr>

                                    <td>Kode Surat</td>
                                    <td>
                                        {{ $detail->mail_code }}
                                    </td>

                                </tr>
                                <tr>

                                    <td>Tipo de carta</td>
                                    <td>
                                        {{ App\Models\Type::where('id', $detail->id_type)->value('type') }}
                                    </td>

                                </tr>
                                <tr>

                                    <td>Mensaje</td>
                                    <td>
                                        {!! nl2br(e($detail->description)) !!}
                                    </td>

                                </tr>
                                <tr>

                                    <td>File</td>
                                    <td>
                                        &nbsp;&nbsp;{{ $detail->file_name }}<br>
                                        <a href="{{ route('download', $detail->file_name) }}" class="btn btn-primary btn-sm"
                                            download=""><i class="fa fa-download"></i>&nbsp;&nbsp;Download</a>
                                        <a href="{{ route('open_surat', $detail->id) }}" class="btn btn-primary btn-sm"
                                            target="_blank"><i class="fa fa-eye"></i>&nbsp;&nbsp;Ver</a>
                                    </td>

                                </tr>
                            

                    --}}







                    {{-- @if (!$dis)
                        <div class="collapse" id="collapseExample">
                            <div class="card card-body">
                                <form action="{{ route('tambah_disposisi') }}" method="post">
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
                                        <textarea class="form-control" rows="10" name="pesan"></textarea>
                                    </div>

                                    <input type="hidden" name="id_sm" value="{{ $detail->id }}">
                                    <button type="submit" class="btn btn-info btn-block">Enviar</button>
                                </form>
                            </div>
                        </div>
                    @endif --}}
                    

                </div>
                
            </div>
        </div>
    @endsection
