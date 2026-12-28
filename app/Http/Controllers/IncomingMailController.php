<?php

namespace App\Http\Controllers;

use App\Support\Adjunto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Type;
use App\Models\Incomingmail;
use File;
use Response;
use Illuminate\Support\Carbon;



use Barryvdh\DomPDF\Facade\Pdf;

class IncomingMailController extends Controller
{
    public function masuk()
    {
        if (Auth::user()->level == 'kepsek' || Auth::user()->level == 'tatausaha') {
        $type = Type::all();
        $inbox = Incomingmail::all();
        // $inbox = [];
        // foreach ($incomingmail as $data) {
        //     $data->tgl_masuk= Carbon::parse($data->tgl_masuk)->format('d-M-Y');
        //     $inbox[] = $data;
        // }
        //return view('dashboard.masuk', compact('type', 'inbox'));
        return view('dashboard.masuk',compact('type', 'inbox'));
      // }
    }
    return \abort (403,'Anda Tidak punya akses');
    }   
    public function detail($id)
    {
        if (Auth::user()->level == 'kepsek' || Auth::user()->level == 'tatausaha') {
        $data['detail'] = Incomingmail::where('id', $id)->first();
        if (Auth::user()->level == 'kepsek'  && $data['detail']->mark == "unread"){
            $edit = Incomingmail::find($id);
            $edit->mark = "read";
            $edit->save();
        }
        $user_id = Auth::id();
        $data['users'] = User::where('id','<>', $user_id)->get();
        // var_dump ($data['users']);
        $data['dis'] = false;
        return view('dashboard.detailsm', $data);
    }
    return \abort (403,'Anda Tidak punya akses');
    }
    
    
    public function surat()
    {
        $data['types'] = Type::all();
        $data['users'] = User::all();
        $data['incomingmails']= Incomingmail::all;
        return view('dashboard.buatsm',$data);
    }

    public function download($file_sm)
    {
        $download = Incomingmail::where('file_sm', $file_sm)->firstOrFail();
        $pathToFile = Adjunto::ruta($download->file_sm);
        abort_if($pathToFile === null, 404);
        return response()->download($pathToFile);
    }
public function tambahView()
{
    if (Auth::user()->level == 'tatausaha') {
        $data['types'] = Type::all();
        $data['users'] = User::all();
        $data['incomingmails']= Incomingmail::all();
        //var_dump($data['types']);
        return view('dashboard.buatsm',$data);      
    }
    return \abort (403,'Anda Tidak punya akses');
}
    public function tambah(Request $request)
    {
        
    // $today = date('Y-m-d');
      $request->validate([
          'no_suratmasuk' => 'required|string|max:255',
          'judul_suratmasuk' => 'required|string|max:255',
          'tipe' => 'required|integer|exists:types,id',
          'asal_suratmasuk' => 'required|string|max:255',
          'tgl_suratmasuk' => 'required|date',
          'perihal_suratmasuk' => 'required|string|max:255',
          'isi_suratmasuk' => 'required|string|max:16000',
          'file_sm' => ['required', ...Adjunto::REGLAS],
      ]);
      $adjunto = Adjunto::guardar($request->file('file_sm'));
      Incomingmail::create([
        'no_sm' => $request->input('no_suratmasuk'),
        'judul_sm' => $request->input('judul_suratmasuk'),
        'id_type' => $request->input('tipe'),
        'asal_surat' => $request->input('asal_suratmasuk'),
        'tgl_masuk' =>  $request->input('tgl_suratmasuk'),
        'perihal_sm' => $request->input('perihal_suratmasuk'),
        'file_sm' => $adjunto,
        'isi_sm' => $request->input('isi_suratmasuk'),
        'pengirim_sm' => Auth::id(),
        'mark' => "unread"
    ]);
        session()->flash('message', 'Carta creada correctamente.');
      return redirect('surat-masuk');
  }
 
  
  public function open($id)
  {
    return Adjunto::mostrar(Incomingmail::visiblesPara(Auth::user())->where('file_sm', $id)->firstOrFail()->file_sm);
  }

  public function hapus($id)
    {
        $incomingmails = incomingmail::find($id);
        $incomingmails->delete();
        Adjunto::borrar($incomingmails->file_sm);
        session()->flash('delete', 'Carta eliminada correctamente.');
        return redirect()->back();
    }
//     public function editView()
// {
//         $data['types'] = Type::all();
//         $data['users'] = User::all();
//         $data['incomingmails']= Incomingmail::all();
//         //var_dump($data['types']);
//         return view('dashboard.buatsm',$data);
// }
    public function edit(Request $request, $id) 
    
    {
        $request->validate([
            'no_sm' => 'required|string|max:255',
            'judul_sm' => 'required|string|max:255',
            'id_type' => 'required|integer|exists:types,id',
            'asal_surat' => 'required|string|max:255',
            'tgl_masuk' => 'required|date',
            'perihal_sm' => 'required|string|max:255',
            'isi_sm' => 'required|string|max:16000',
            'file_sm' => ['nullable', ...Adjunto::REGLAS],
        ]);
        $incomingmail = incomingmail::find($id);
        $incomingmail->no_sm = $request->get('no_sm');
        $incomingmail->judul_sm = $request->get('judul_sm');
        $incomingmail->id_type = $request->get('id_type');
        $incomingmail->asal_surat = $request->get('asal_surat');
        $incomingmail->tgl_masuk = $request->get('tgl_masuk');
        $incomingmail->perihal_sm = $request->get('perihal_sm');
        
        $incomingmail->isi_sm = $request->get('isi_sm');
        $incomingmail->pengirim_sm = Auth::id();
        
        $adjuntoAnterior = $incomingmail->file_sm;
        if($request->hasFile('file_sm')){
            $incomingmail->file_sm = Adjunto::guardar($request->file('file_sm'));
        }
        
        $incomingmail->save();
        if ($incomingmail->file_sm !== $adjuntoAnterior) {
            Adjunto::borrar($adjuntoAnterior);
        }
        session()->flash('message', 'Carta entrante actualizada correctamente.');
        return redirect()->back();

    }

    
    public function laporanmasuk(){
        
        return view('dashboard.laporanmasuk');
    }

    public function cetaklaporanmasuk($tglawal, $tglakhir){
        // dd(["Tanggal Awal : ".$tglawal, "Tanggal Akhir : ".$tglakhir]);
    
        $cetaklaporanmasuk = Incomingmail::visiblesPara(Auth::user())->whereBetween('tgl_masuk', [$tglawal, $tglakhir])->get();
        $tglawal= Carbon::parse($tglawal)->locale('es')->translatedFormat('d M Y');
        $tglakhir= Carbon::parse($tglakhir)->locale('es')->translatedFormat('d M Y');
        $pdf = Pdf::loadView('dashboard.laporanmasukcetak', compact('cetaklaporanmasuk', 'tglawal', 'tglakhir'));
        return $pdf->stream('cetak.pdf');
        // return view('dashboard.laporanmasukcetak', compact('cetaklaporanmasuk')); 
    }
    
}


