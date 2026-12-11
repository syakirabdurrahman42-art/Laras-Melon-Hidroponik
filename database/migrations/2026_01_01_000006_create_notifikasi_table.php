<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->string('jenis', 20);              // monitoring | jadwal
            $table->string('judul', 150);
            $table->text('pesan');
            $table->string('sumber_key', 60)->unique(); // contoh: monitoring-5, jadwal-3 (mencegah notifikasi ganda)
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
