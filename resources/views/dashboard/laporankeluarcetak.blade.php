<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Informe de cartas salientes {{ $tglawal }} al {{ $tglakhir }}</title>
      <!-- DataTables -->
<link rel="stylesheet" type="text/css" href="style.css">
     
</head>
<body>
    <div id="centre-col" style="text-align: center; "><h4 >Informe de cartas salientes del {{ $tglawal }} al {{ $tglakhir }}</h4></div>
    
    <section class="content">
        <div class="">
            <div class="row">
            
               
                
              </div>
            
            
        </div>
        <div class="container-fluid">
            <div class="card card-default">
                <div class="card-body">

                    <table id="myTable" class="table table-bordered table-hover ">
                        <thead style="border: 1px solid black;">
                            <tr class="text-primary" >
                                <th style="width: 28%">Número de carta</th>
                                <th >Título de la carta</th>
                                <th>Destino de la carta</th>
                                <th style="width: 13%">Fecha</th>
                                <th>Estado</th>
                                <th>Para</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cetaklaporankeluar as $outgoingmail)
                                <tr>
                                    <td>{{ App\Models\Outgoingmail::where('id', $outgoingmail->id)->value('no_sk') }}</td>
                                    <td style="">{{ $outgoingmail->judul_sk }}</td>
                                    <td style="">{{ $outgoingmail->tujuan_surat }}</td>
                                    <td>{{ $outgoingmail->tgl_keluar }}</td>
                                    <td>{{ ['disetujui' => 'Aprobada', 'ditolak' => 'Rechazada', 'belum' => 'Pendiente'][$outgoingmail->status] ?? $outgoingmail->status }}</td>
                                    
                                        @if (!App\Models\User::where('id', $outgoingmail->kepada)->value('name'))
                                        <td style="">{{ $outgoingmail->kepada_external }}</td>
                                    @endif
                                    @if (App\Models\User::where('id', $outgoingmail->kepada)->value('name'))
                                        <td style="">
                                            {{ App\Models\User::where('id', $outgoingmail->kepada)->value('name') }}</td>
                                    @endif
                                    
                                   
                                    {{-- <td>{{ App\Models\User::where('id', $mail->mail_from)->value('name') }}</td> --}}
                                    {{-- <td>{{ App\Models\User::where('id', $mail->mail_to)->value('name')}}</td> --}}
                                    
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
            </div>
    </section>
    <script src="Adminlte/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="Adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables  & Plugins -->
    <script src="Adminlte/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="Adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="Adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="Adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="Adminlte/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="Adminlte/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="Adminlte/plugins/jszip/jszip.min.js"></script>
    <script src="Adminlte/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="Adminlte/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="Adminlte/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="Adminlte/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="Adminlte/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<script>
    $(document).ready(function() {
        $('#myTable').DataTable({
            language: { url: 'https://cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json' },
            "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
        });
    });
</script>
</body>
</html>