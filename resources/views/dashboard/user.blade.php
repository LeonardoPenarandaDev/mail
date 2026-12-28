@extends('layouts.dashboard')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Gestión de usuarios</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Gestión de usuarios</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>


    <section class="content">
        <div class="container-fluid">
            <div class="card-deck">
                <div class="card col-lg-12 px-0 mb-4">
                    <div class="card-body">
                        <form class="needs-validation" novalidate method="post" action="{{ route('tambah_user') }}">
                            {{ csrf_field() }}

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Nombre</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Usuario</label>
                                        <input type="text" class="form-control" name="username" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Contraseña</label>
                                        <input type="password" class="form-control" name="password" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Nivel</label>
                                        <select class="form-control" name="level">
                                            @foreach (App\Models\User::NIVELES as $valor => $etiqueta)
                                                <option value="{{ $valor }}">{{ $etiqueta }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-outline-warning mr-2">Guardar</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <h2>Lista de usuarios</h2>
                    <div class="card table-responsive p-0">
                        <div class="card-header">

                            <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">

                            <table id="myTable" class="table table-head-fixed text-nowrap" width="100%">
                                <thead>
                                    <tr class="text-primary">
                                        <th>Nombre</th>
                                        <th>Nivel</th>
                                        <th style="text-align: center">Acciones</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user as $users)
                                        <tr class="">
                                            <td>{{ $users['name'] }}</td>
                                            <td>{{ $users->nivel_nombre }}</td>
                                            <td style="text-align: center">
                                                <button type="button" class="btn btn-outline-warning mr-2"
                                                    data-toggle="modal"
                                                    data-target="#exampleModal{{ $users->id }}">Editar</button>
                                                <div class="modal fade" id="exampleModal{{ $users->id }}" tabindex="-1"
                                                    role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Editar usuario</h5>
                                                                <button type="button" class="Kembali" data-dismiss="modal"
                                                                    aria-label="Cerrar">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form
                                                                action="{{ action('App\Http\Controllers\UserController@edit', $users->id) }}"
                                                                method="post">
                                                                {{ csrf_field() }}
                                                                {{ method_field('PUT') }}
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label for="exampleInputEmail1">Nombre</label>
                                                                        <input type="text" class="form-control"
                                                                            name="name" value="{{ $users->name }}">
                                                                    </div>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label for="exampleInputEmail1">Usuario</label>
                                                                        <input type="text" class="form-control"
                                                                            name="username" value="{{ $users->username }}">
                                                                    </div>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label for="exampleInputEmail1">Contraseña</label>
                                                                        <input type="password" class="form-control"
                                                                            name="password" >
                                                                    </div>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <label for="exampleInputEmail1">Nivel</label>
                                                                    @php
                                                                        // El último usuario de Secretaría no puede cambiar de nivel (lo impide también UserController@edit).
                                                                        $ultimoSecretaria = $users->level === 'tatausaha'
                                                                            && $user->where('level', 'tatausaha')->count() <= 1;
                                                                        $nivelesModal = $ultimoSecretaria
                                                                            ? ['tatausaha' => App\Models\User::NIVELES['tatausaha']]
                                                                            : App\Models\User::NIVELES;
                                                                    @endphp
                                                                    <select class="form-control" name="level">
                                                                        @foreach ($nivelesModal as $valor => $etiqueta)
                                                                            <option value="{{ $valor }}" @selected(strcasecmp($users->level, $valor) === 0)>
                                                                                {{ $etiqueta }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @if ($ultimoSecretaria)
                                                                        <small class="form-text text-muted">Es el último usuario de Secretaría, así que no se puede cambiar su nivel.</small>
                                                                    @endif
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="submit"
                                                                        class="btn btn-outline-success mr-2">Editar</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                                @if ($users->id !== Auth::id())
                                                <a  data-confirm="{{ $avisoBorrado[$users->id] }}" onclick="if (!confirm(this.dataset.confirm)) { event.stopPropagation(); event.preventDefault(); }"
                                                href="{{ route('hapus_user', $users->id) }}"
                                                        class="btn btn-outline-danger"> 
                                                        Eliminar
                                                    
                                                </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#myTable').DataTable({ language: { url: 'https://cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json' } });
    });
</script>
@endsection