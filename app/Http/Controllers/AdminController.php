<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalLaporan = Pengaduan::count();
        $laporanMenunggu = Pengaduan::where('status', 'menunggu')->count();
        $laporanDiproses = Pengaduan::where('status', 'diproses')->count();
        $laporanSelesai = Pengaduan::where('status', 'selesai')->count();
        $laporanDitolak = Pengaduan::where('status', 'ditolak')->count();
        
        $laporanTerbaru = Pengaduan::orderBy('created_at', 'desc')->limit(5)->get();
        
        return view('admin.dashboard', compact(
            'totalLaporan', 'laporanMenunggu', 'laporanDiproses', 
            'laporanSelesai', 'laporanDitolak', 'laporanTerbaru'
        ));
    }

    public function laporan()
    {
        $laporan = Pengaduan::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.laporan', compact('laporan'));
    }

    public function detailLaporan($id)
    {
        $laporan = Pengaduan::findOrFail($id);
        return view('admin.edit-status', compact('laporan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
            'catatan_admin' => 'nullable|string'
        ]);

        $laporan = Pengaduan::findOrFail($id);
        $laporan->status = $request->status;
        $laporan->catatan_admin = $request->catatan_admin;
        $laporan->save();

        return redirect()->route('admin.laporan')->with('success', 'Status laporan berhasil diubah');
    }
}