<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduans';
    
    protected $fillable = [
        'kode_laporan',
        'nama',
        'no_hp',
        'url_konten',
        'jenis',
        'deskripsi',
        'bukti',
        'status',
        'ip_pelapor',
        'catatan_admin'
    ];
}