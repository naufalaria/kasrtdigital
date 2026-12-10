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
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nominal_iuran')->default(20000);
            $table->unsignedTinyInteger('tanggal_jatuh_tempo')->default(10);
            $table->string('nama_rt')->default('RT 01 / RW 01');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
    }
};
