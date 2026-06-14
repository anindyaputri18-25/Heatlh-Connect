<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderImunisasi extends Model
{
    protected $table = 'reminder_imunisasis';
    protected $fillable = [
        'nama_anak',
        'jenis_imunisasi',
        'tanggal_jadwal',
        'status_reminder',
    ];
}
