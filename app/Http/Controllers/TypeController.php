<?php

namespace App\Http\Controllers;

use App\Models\Incomingmail;
use App\Models\Outgoingmail;
use App\Models\Disposition;
use App\Support\Adjunto;
use App\Support\AvisoBorrado;
use Illuminate\Http\Request;
use App\Models\Type;

class TypeController extends Controller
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
        $data['tipe'] = Type::where('type','like','%',$request->input('cari').'%')->get();
        $data['dis'] = false;
        return view('dashboard.type',$data);
    
    }
    public function baca()
    {
        $data['tipe'] = Type::all();
        return view('dashboard.type',$data);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['type'] = Type::all();

        // Cuántas cartas y disposiciones se borrarían en cascada con cada tipo, para avisar antes de eliminar.
        $entrantes = Incomingmail::selectRaw('id_type, COUNT(*) AS n')->groupBy('id_type')->pluck('n', 'id_type');
        $salientes = Outgoingmail::selectRaw('id_type, COUNT(*) AS n')->groupBy('id_type')->pluck('n', 'id_type');
        $disposiciones = Disposition::join('incomingmails', 'incomingmails.id', '=', 'dispositions.id_sm')
            ->selectRaw('incomingmails.id_type, COUNT(*) AS n')->groupBy('incomingmails.id_type')->pluck('n', 'id_type');
        $data['avisoBorrado'] = $data['type']->mapWithKeys(fn ($tipo) => [$tipo->id => AvisoBorrado::mensaje(
            'el tipo de carta', $tipo->type,
            ($entrantes[$tipo->id] ?? 0) + ($salientes[$tipo->id] ?? 0),
            $disposiciones[$tipo->id] ?? 0
        )]);

        return view('dashboard.type',$data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Type::create([
            'type' => $request->input('type'),
        ]);
        session()->flash('message', 'Tipo de carta creado correctamente.');
        return redirect()->back();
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
        $type  = Type::find($id);
        $type->type = $request->get('type');
        $type->save();
        session()->flash('message', 'Tipo de carta actualizado correctamente.');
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
        $type = Type::find($id);
        $type->type = $request->get('type');
        $type->save();
        session()->flash('message', 'Tipo de carta actualizado correctamente.');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $type = Type::find($id);
        // Al borrar el tipo, la base de datos borra en cascada sus cartas: guardar antes sus adjuntos.
        $adjuntos = Incomingmail::where('id_type', $id)->pluck('file_sm')
            ->merge(Outgoingmail::where('id_type', $id)->pluck('file_sk'))->unique();
        $type->delete();
        $adjuntos->each(fn ($nombre) => Adjunto::borrar($nombre));
        session()->flash('delete', 'Tipo de carta eliminado correctamente.');
        return redirect()->back();
    }
}
