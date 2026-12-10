<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budidaya_id')->constrained('budidaya')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('tanggal_panen');
            $table->unsignedInteger('jumlah_buah');
            $table->decimal('berat_total_kg', 8, 2);
            $table->string('kualitas', 10);                 // A | B | C
            $table->decimal('brix', 4, 1)->nullable();      // tingkat kemanisan, contoh 16.5
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panen');
    }
};
