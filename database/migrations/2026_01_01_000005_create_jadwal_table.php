<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('tanggal');
            $table->time('jam')->nullable();
            $table->string('jenis_kegiatan', 50); // Pemeriksaan Nutrisi | Pemeliharaan | Penyemaian | Pindah Tanam | Persiapan Panen | Lainnya
            $table->text('keterangan')->nullable();
            $table->boolean('selesai')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
