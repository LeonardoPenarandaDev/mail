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
                                @if (Auth::user()->level == 'kepsek')
                                <tr>

                                    <td style="width: 30%">Remitente</td>
                                    <td>
                                        {{ App\Models\User::where('id', $detail->pengirim_sm)->value('name') }}
                                    </td>

                                </tr>
                                @endif

                               
                                <tr>
                                    
                                    <td style="width: 30%">Para</td>
                                    <td>
                                        {{ App\Models\User::where('id', $detail_disposisi->kepada)->value('name') }}
                                    </td>

                                </tr>
                              
                                <tr>

                                    <td>Asunto de la carta</td>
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
                                        {{ $detail->asal_surat}}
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
                                        <a href="{{ route('open_surat_masuk', $detail->file_sm) }}" class="btn btn-primary btn-sm" target="_blank"><i
                                            class="fa fa-eye"></i>&nbsp;&nbsp;Ver</a>
                                    </td>

                                </tr>
                                <tr>

                                    <td>Contenido de la carta entrante</td>
                                    <td>
                                        {{ $detail->isi_sm }}
                                    </td>

                                </tr>
                                
                                <tr>

                                    <td>Contenido de la disposición</td>
                                    <td>
                                        <span class="badge badge-success">{{ $detail_disposisi->isi_disposisi }}</span>
                                    </td>

                                </tr>
                            </tbody>
                        </table>
                    </div>  

                     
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






                </div>
            </div>
</section>
    @endsection
