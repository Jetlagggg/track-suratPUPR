<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    use HasFactory;

    // KUNCI 1: Izinkan semua kolom diisi data
    protected $guarded = [];

    // KUNCI 2: Relasi Balik (Satu riwayat milik SATU surat)
    public function surat()
    {
        return $this->belongsTo(Surat::class);
    }
}
