<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('instansi', 150)->nullable();
            $table->string('kontak', 120);              // email atau nomor WhatsApp
            $table->string('keperluan', 30);            // Penelitian | PKL | Kunjungan | Pembelian | Lainnya
            $table->text('isi');
            $table->string('status', 20)->default('belum_dibaca'); // belum_dibaca | dibaca | selesai
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan');
    }
};
