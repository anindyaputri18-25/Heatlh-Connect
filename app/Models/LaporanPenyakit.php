<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanPenyakit extends Model
{
    protected $table = 'laporan_penyakits';
    protected $fillable = [
        'nama_penyakit',
        'jumlah_kasus',
        'lokasi_wilayah',
        'tanggal_lapor',
    ];
}
