<?php

namespace App\Http\Controllers;

use App\Support\Adjunto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Type;
use App\Models\Outgoingmail;
use File;
use Response;
use Illuminate\Support\Carbon;

use Barryvdh\DomPDF\Facade\Pdf;
class OutgoingMailController extends Controller
{
  
    public function keluar()
    {
      $type= Type::all();
      $user_auth = Auth::user();
      $user = User::where('id', '<>' , Auth::id())->get();
      
      
      if ($user_auth->level == 'tatausaha' || $user_auth->level == 'kepsek' ){
      $inbox = Outgoingmail::all();
    }
    else {
      $inbox = Outgoingmail::where('kepada', Auth::id())->where('status', 'disetujui')->get();
    }
    return view('dashboard.keluar', compact('inbox', 'user', 'type'));
    // return view('dashboard.keluar',compact ('type','inbox'));
      
    }

    public function tambahView()
{
    $data['types'] = Type::all();
    $user_id = Auth::id();
    $data['users'] = User::where('id','<>', $user_id)->get();
        $data['outgoingmails']= Outgoingmail::all();
        //var_dump($data['types']);
        return view('dashboard.buatsk',$data);
}

public function tambahViewExternal()
{
    $data['types'] = Type::all();
    $data['outgoingmails']= Outgoingmail::all();
        //var_dump($data['types']);
        return view('dashboard.buatskexternal',$data);
}



    private function numeroRomano(int $number): string
    {
      $map = array( 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);
      $returnValue = '';
      while ($number > 0) {
          foreach ($map as $roman => $int) {
              if($number >= $int) {
                  $number -= $int;
                  $returnValue .= $roman;
                  break;
              }
          }
      }
      return $returnValue;
    }

    public function tambah(Request $request)
    {

      $today = date('Y-m-d');
      $roman = $this->numeroRomano((int) date('m'));
      $request->validate([
          'no_surat' => 'required|string|max:200',
          'judul_suratkeluar' => 'required|string|max:255',
          'tipe' => 'required|integer|exists:types,id',
          'tujuan_suratkeluar' => 'required|string|max:255',
          'tgl_keluar' => 'required|date',
          'perihal_suratkeluar' => 'required|string|max:255',
          'isi_keluar' => 'required|string|max:16000',
          'kepada_keluar' => 'nullable|required_without:kepada_keluar_external|integer|exists:users,id',
          'kepada_keluar_external' => 'nullable|required_without:kepada_keluar|string|max:255',
          'file_sk' => ['required', ...Adjunto::REGLAS],
      ]);
      $adjunto = Adjunto::guardar($request->file('file_sk'));
      Outgoingmail::create([
        'no_sk' => $request->no_surat. '/' . $roman.'/'.date('Y'),
        'judul_sk' => $request->input('judul_suratkeluar'),
        'id_type' => $request->input('tipe'),
        'tujuan_surat' => $request->input('tujuan_suratkeluar'),
        'tgl_keluar' => $request->input('tgl_keluar'),
        'perihal_sk' => $request->input('perihal_suratkeluar'),
        'file_sk' => $adjunto,
        'isi_sk' => $request->input('isi_keluar'),
        'pengirim_sk' => Auth::id(),
        'kepada' => $request->input('kepada_keluar'),
        'kepada_external' => $request->input('kepada_keluar_external'),
        
    ]);

      session()->flash('message', 'Carta saliente creada correctamente.');
      return redirect('surat-keluar');
  }

  

  function konfirmasiSetuju($id){
    $inbox = Outgoingmail::where('id', $id)->first();
    $inbox -> status = 'disetujui';
    $inbox->save(); 
    session()->flash('message', 'Carta saliente aprobada.');
    return redirect('surat-keluar');
    
  }
  function konfirmasiTolak(Request $request){
    $inbox = Outgoingmail::where('id', $request->id)->first();
    $inbox -> status = 'ditolak';
    $inbox -> keterangan = $request->keterangan;
    $inbox->save(); 
    session()->flash('delete', 'Carta saliente rechazada.');
    return redirect('surat-keluar');

    
  }
  
  public function detail($id)
    {
      
        $data['detail'] = Outgoingmail::visiblesPara(Auth::user())->findOrFail($id);

            if (! Auth::user()->level == 'kepsek'  &&  Auth::user()->level == 'tatausaha' ){
              if ($data['detail']->mark == "unread") {
                $edit = Outgoingmail::find($id);
                $edit->mark = "read";
                $edit->save();
              }
        }

        $user_id = Auth::id();
        $data['users'] = User::where('id','<>', $user_id)->get();
        // var_dump ($data['users']);
        $data['dis'] = false;
        return view('dashboard.detailsk', $data);
    }

    public function open($id)
    {
      return Adjunto::mostrar(Outgoingmail::visiblesPara(Auth::user())->where('file_sk', $id)->firstOrFail()->file_sk);
    }

    public function hapus($id)
    {
        $outgoingmails = outgoingmail::find($id);
        $outgoingmails->delete();
        Adjunto::borrar($outgoingmails->file_sk);
        session()->flash('delete', 'Carta saliente eliminada correctamente.');
        return redirect()->back();
    }

    public function edit(Request $request, $id)
    {
      $today = date('Y-m-d');
      $request->validate([
          'no_sk' => 'required|string|max:255',
          'judul_sk' => 'required|string|max:255',
          'id_type' => 'required|integer|exists:types,id',
          'tujuan_surat' => 'required|string|max:255',
          'tgl_keluar' => 'required|date',
          'perihal_sk' => 'required|string|max:255',
          'isi_sk' => 'required|string|max:16000',
          'kepada' => 'nullable|integer|exists:users,id',
          'kepada_external' => 'nullable|string|max:255',
          'file_sk' => ['nullable', ...Adjunto::REGLAS],
      ]);
      $outgoingmail = outgoingmail::find($id);
      if ($request->get('kepada')) {
        $outgoingmail->kepada = $request->get('kepada');
      }
      if ($request->get('kepada_external')) {
        $outgoingmail->kepada_external = $request->get('kepada_external');
      }
      $outgoingmail->no_sk = $request->get('no_sk');
      $outgoingmail->judul_sk = $request->get('judul_sk');
      $outgoingmail->id_type = $request->get('id_type');
      $outgoingmail->tujuan_surat = $request->get('tujuan_surat');
      $outgoingmail->tgl_keluar = $request->get('tgl_keluar');
      $outgoingmail->perihal_sk = $request->get('perihal_sk');
      $estadoAnterior = $outgoingmail->status;
      $outgoingmail->status = "belum";
      $outgoingmail->keterangan = null;
      $outgoingmail->isi_sk = $request->get('isi_sk');
      $outgoingmail->pengirim_sk = Auth::id();
      
      $adjuntoAnterior = $outgoingmail->file_sk;
      if($request->hasFile('file_sk')){
        $outgoingmail->file_sk = Adjunto::guardar($request->file('file_sk'));
    }
    
    $outgoingmail->save();
    if ($outgoingmail->file_sk !== $adjuntoAnterior) {
      Adjunto::borrar($adjuntoAnterior);
    }
    session()->flash('message', $estadoAnterior !== 'belum'
      ? 'Carta saliente actualizada correctamente. Deberá confirmarse de nuevo.'
      : 'Carta saliente actualizada correctamente.');
    return redirect()->back();
      
  
    }




    public function laporankeluar(){
        
      return view('dashboard.laporankeluar');
  }

  public function cetaklaporankeluar($tglawal, $tglakhir){
    // dd(["Tanggal Awal : ".$tglawal, "Tanggal Akhir : ".$tglakhir]);

    $cetaklaporankeluar = Outgoingmail::visiblesPara(Auth::user())->whereBetween('tgl_keluar', [$tglawal, $tglakhir])->get();
    $tglawal= Carbon::parse($tglawal)->locale('es')->translatedFormat('d M Y');
    $tglakhir= Carbon::parse($tglakhir)->locale('es')->translatedFormat('d M Y');
    $pdf = Pdf::loadView('dashboard.laporankeluarcetak', compact('cetaklaporankeluar', 'tglawal', 'tglakhir'));
    return $pdf->stream('cetak.pdf');
    // return view('dashboard.laporanmasukcetak', compact('cetaklaporankeluar')); 
}

}
