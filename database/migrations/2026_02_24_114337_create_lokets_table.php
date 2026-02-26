<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_loket');
            $table->string('kode_loket', 1)->unique();
            $table->text('deskripsi')->nullable();
            $table->boolean('status_loket')->default(true);
            $table->integer('kuota_layanan')->default(100);
            $table->time('layanan_buka')->default('08:00:00');
            $table->time('layanan_tutup')->default('16:00:00');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokets');
    }
};