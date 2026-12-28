<?php

namespace App\Http\Controllers;

use App\Models\Incomingmail;
use App\Models\Outgoingmail;
use App\Models\Disposition;
use App\Support\Adjunto;
use App\Support\AvisoBorrado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }
    public function cari(Request $request)
    {
        $data['user'] = User::where('name','like','%'.$request->input('cari').'%')->get();
        $data['dis'] = false;
        return view('dashboard.User',$data);
    }
    public function baca() 
    {
        $data['user'] = User::all();

        // Cuántas cartas y disposiciones se borrarían en cascada con cada usuario, para avisar antes de eliminar:
        // las cartas entrantes que registró, las salientes que envió o que iban dirigidas a él,
        // y las disposiciones que recibió o que colgaban de sus cartas entrantes.
        $data['avisoBorrado'] = $data['user']->mapWithKeys(function ($usuario) {
            $id = $usuario->id;
            $cartas = Incomingmail::where('pengirim_sm', $id)->count()
                + Outgoingmail::where(fn ($q) => $q->where('pengirim_sk', $id)->orWhere('kepada', $id))->count();
            $disposiciones = Disposition::where('kepada', $id)
                ->orWhereIn('id_sm', Incomingmail::where('pengirim_sm', $id)->select('id'))->count();

            return [$id => AvisoBorrado::mensaje('al usuario', $usuario->name, $cartas, $disposiciones)];
        });

        return view('dashboard.user',$data);
    }
    public function tambah(Request $request) 
    {
        User::create([
            'name'  => $request->input('name'),
            'username'  => $request->input('username'),
            'password'  => bcrypt ($request-> password),
            'level'  => $request->input('level'),
        ]);
        session()->flash('message', 'Usuario creado correctamente.');
        return redirect()->back();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $user = User::find($id);

        // Tiene que quedar al menos un usuario de Secretaría: no se puede quitar ese nivel al último.
        $nuevoNivel = strtolower((string) $request->get('level'));
        if ($user->level === 'tatausaha' && $nuevoNivel !== 'tatausaha'
            && User::where('level', 'tatausaha')->count() <= 1) {
            session()->flash('delete', 'No se puede cambiar el nivel del último usuario de Secretaría. No se guardó ningún cambio.');
            return redirect()->back();
        }

        $user->name     =$request->get('name');
        $user->username     =$request->get('username');
        if(!empty($request->get('password'))){
            $user->password =bcrypt($request->get('password'));
        }
        $user->level   =$request->get('level');
        $user->save();
        session()->flash('message', 'Usuario actualizado correctamente.');
        return redirect()->back();
    }
    public function hapus($id) 
    {
        // No se permite eliminar la propia cuenta: se perdería la sesión y podría no quedar nadie de Secretaría.
        if ((int) $id === Auth::id()) {
            session()->flash('delete', 'No puedes eliminar tu propia cuenta.');
            return redirect()->back();
        }

        $user = User::find($id);

        // Tiene que quedar al menos un usuario de Secretaría: es el único nivel que gestiona usuarios y tipos.
        if ($user && $user->level === 'tatausaha' && User::where('level', 'tatausaha')->count() <= 1) {
            session()->flash('delete', 'No se puede eliminar al último usuario de Secretaría.');
            return redirect()->back();
        }

        // Al borrar el usuario, la base de datos borra en cascada sus cartas: guardar antes sus adjuntos.
        $adjuntos = Incomingmail::where('pengirim_sm', $id)->pluck('file_sm')
            ->merge(Outgoingmail::where('pengirim_sk', $id)->orWhere('kepada', $id)->pluck('file_sk'))->unique();
        $user->delete();
        $adjuntos->each(fn ($nombre) => Adjunto::borrar($nombre));
        session()->flash('delete', 'Usuario eliminado correctamente.');
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
