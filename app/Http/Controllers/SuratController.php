<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surat;
use App\Models\Riwayat;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
class SuratController extends Controller
{
    public function index()
    {
        $surat = Surat::latest()->get();

        $totalSurat = Surat::count();
        
        $suratHariIni = Surat::whereDate('created_at', Carbon::today())->count();
        
        $statusMasuk = Surat::where('status', 'Masuk')->count();

        return view('dashboard', compact('surat', 'totalSurat', 'suratHariIni', 'statusMasuk'));
    }

    public function create()
    {
        return view('input-surat');
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'no_surat' => 'required',
            'pengirim' => 'required',
            'file_surat' => 'required|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $path = null;
        if ($request->hasFile('file_surat')) {
            $path = $request->file('file_surat')->store('surat', 'public');
        }

        
        $surat = Surat::create([
            'no_surat'  => $request->no_surat,
            'pengirim'  => $request->pengirim,
            'perihal'   => $request->perihal,
            'tgl_surat' => $request->tgl_surat,
            'file_path' => $path,
            'status'    => 'Masuk', 
        ]);

        
        Riwayat::create([
            'surat_id'   => $surat->id,
            'user_id'    => Auth::user()->name,
            'keterangan' => 'Surat diterima dan diinput ke sistem',
        ]);

        
        return redirect()->route('dashboard')->with('success', 'Data surat berhasil disimpan!');
    }
    public function edit($id)
    {
        $surat = Surat::findOrFail($id);
        return view('edit-surat', compact('surat'));
    }

    public function update(Request $request, $id)
    {
        $surat = Surat::findOrFail($id);

        $request->validate([
            'no_surat' => 'required',
            'pengirim' => 'required',
            'file_surat' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file_surat')) {
            if ($surat->file_path) {
                Storage::disk('public')->delete($surat->file_path);
            }
            $path = $request->file('file_surat')->store('surat', 'public');
            $surat->file_path = $path;
        }

        $surat->update([
            'no_surat'  => $request->no_surat,
            'pengirim'  => $request->pengirim,
            'perihal'   => $request->perihal,
            'tgl_surat' => $request->tgl_surat,
        ]);

        Riwayat::create([
            'surat_id'   => $surat->id,
            'user_id'    => Auth::user()->name,
            'keterangan' => 'Data surat diperbarui (diedit)',
        ]);

        return redirect()->route('dashboard')->with('success', 'Surat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $surat = Surat::findOrFail($id);

        if ($surat->file_path) {
            Storage::disk('public')->delete($surat->file_path);
        }

        $surat->delete();

        return redirect()->route('dashboard')->with('success', 'Surat berhasil dihapus!');
    }
    public function cetakLaporan()
    {
        $surat = Surat::all();

        $pdf = Pdf::loadView('laporan-pdf', compact('surat'));
        
        $pdf->setPaper('a4', 'landscape');

        
        return $pdf->stream('Laporan-Arsip-Surat.pdf');
    }

    public function show($id)
    {
        $surat = Surat::with(['riwayats' => function($query) {
            $query->latest(); 
        }])->findOrFail($id);

        return view('detail-surat', compact('surat'));
    }
}
