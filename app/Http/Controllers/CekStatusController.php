<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class CekStatusController extends Controller
{
    public function index()
    {
        return view('cek-status');
    }
    
    public function cari(Request $request)
    {
        $request->validate([
            'kode_laporan' => 'required|string'
        ]);
        
        $laporan = Pengaduan::where('kode_laporan', $request->kode_laporan)->first();
        
        if (!$laporan) {
            return back()->with('error', 'Kode laporan tidak ditemukan');
        }
        
        return view('cek-status', compact('laporan'));
    }
    
    public function hasil($kode)
    {
        $laporan = Pengaduan::where('kode_laporan', $kode)->first();
        
        if (!$laporan) {
            return redirect()->route('status')->with('error', 'Kode laporan tidak ditemukan');
        }
        
        return view('cek-status', compact('laporan'));
    }
}