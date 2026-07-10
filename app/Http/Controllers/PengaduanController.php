<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PengaduanController extends Controller
{
    public function form()
    {
        return view('form');
    }
    
    public function simpan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|min:2|max:100',
            'no_hp' => 'required|numeric|digits_between:10,13|regex:/^08[0-9]{8,11}$/',
            'url_konten' => 'required|url',
            'jenis' => 'required',
            'deskripsi' => 'nullable|string|max:500',
            'bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ], [
            'no_hp.required' => 'Nomor handphone wajib diisi',
            'no_hp.numeric' => 'Nomor handphone harus berupa angka',
            'no_hp.digits_between' => 'Nomor handphone harus antara 10-13 digit',
            'no_hp.regex' => 'Nomor handphone harus dimulai dengan 08',
            'deskripsi.max' => 'Deskripsi maksimal 500 karakter'
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        $pathBukti = null;
        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $pathBukti = $file->storeAs('bukti_pengaduan', $namaFile, 'public');
        }
        
        $kodeLaporan = 'LAP-' . strtoupper(uniqid());
        
        Pengaduan::create([
            'kode_laporan' => $kodeLaporan,
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'url_konten' => $request->url_konten,
            'jenis' => $request->jenis,
            'deskripsi' => $request->deskripsi ?? '',
            'bukti' => $pathBukti,
            'ip_pelapor' => $request->ip(),
            'status' => 'menunggu'
        ]);
        
        return redirect()->route('status.hasil', ['kode' => $kodeLaporan])
                         ->with('success', 'Laporan telah diterima. Kode laporan Anda: ' . $kodeLaporan);
    }
    
    public function apiIndex()
    {
        $data = Pengaduan::orderBy('created_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'total' => $data->count(),
            'data' => $data
        ]);
    }
    
    public function apiShow($id)
    {
        $data = Pengaduan::find($id);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json(['success' => true, 'data' => $data]);
    }
    
    public function apiUpdateStatus(Request $request, $id)
    {
        $data = Pengaduan::find($id);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
            'catatan' => 'nullable|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        $data->status = $request->status;
        if ($request->has('catatan')) {
            $data->catatan_admin = $request->catatan;
        }
        $data->save();
        
        return response()->json(['success' => true, 'data' => $data]);
    }
}