<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('riwayats', function (Blueprint $table) {
            $table->id();
            // RELASI: Kalo surat dihapus, riwayatnya ikut kehapus (cascade)
            $table->foreignId('surat_id')->constrained('surats')->onDelete('cascade');
            
            $table->string('user_id')->default('Admin'); // Sementara hardcode user
            $table->text('keterangan'); // Isi log aktivitas
            $table->timestamps(); // Mencatat WAKTU kejadian otomatis
        });
    }

    public function down()
    {
        Schema::dropIfExists('riwayats');
    }
};
