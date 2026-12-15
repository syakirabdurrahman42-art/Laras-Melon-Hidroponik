<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konten_publik', function (Blueprint $table) {
            $table->id();
            $table->string('kunci', 40)->unique();   // beranda | tentang_kami | visi | misi | kontak
            $table->string('judul', 150);
            $table->text('isi');
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konten_publik');
    }
};
