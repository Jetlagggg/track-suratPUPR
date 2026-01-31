<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    // KUNCI 1: Izinkan semua kolom diisi data
    protected $guarded = [];

    // KUNCI 2: Relasi (Satu surat punya BANYAK riwayat)
    public function riwayats()
    {
        return $this->hasMany(Riwayat::class);
    }
}