<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budidaya', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kode', 30)->unique();              // contoh: BDY-2026-01
            $table->string('varietas', 100);                    // contoh: Golden Aroma
            $table->date('tanggal_semai');
            $table->unsignedInteger('jumlah_bibit');
            $table->unsignedInteger('bibit_lolos_seleksi')->nullable();
            $table->date('tanggal_tanam')->nullable();
            $table->string('tahap', 30)->default('penyemaian'); // penyemaian|vegetatif|pembungaan|pembuahan|panen|selesai
            $table->text('perkembangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budidaya');
    }
};
