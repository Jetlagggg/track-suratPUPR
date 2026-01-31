<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            $table->string('no_surat'); // Nomor Surat (contoh: 001/A/2026)
            $table->string('pengirim'); // Nama Pengirim
            $table->string('perihal')->nullable(); // Perihal (Boleh kosong)
            $table->date('tgl_surat');  // Tanggal Surat
            $table->string('file_path')->nullable(); // Path File Upload
            $table->string('status')->default('Masuk'); // Status default
            $table->timestamps(); // Created_at & Updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('surats');
    }
};
