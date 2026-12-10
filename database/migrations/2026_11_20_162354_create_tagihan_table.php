<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warga_id')->constrained('warga')->cascadeOnDelete();
            $table->string('periode', 7);
            $table->unsignedBigInteger('jumlah');
            $table->unsignedBigInteger('terbayar')->default(0);
            $table->enum('status', ['belum_bayar', 'dibayar_sebagian', 'lunas', 'menunggak'])->default('belum_bayar');
            $table->date('jatuh_tempo');
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['warga_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
