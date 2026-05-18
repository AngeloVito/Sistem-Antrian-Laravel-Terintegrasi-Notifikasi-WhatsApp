<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antrians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_loket')->constrained('lokets')->onDelete('cascade');
            // Data Pengunjung
            $table->string('nama_pengunjung');
            $table->string('no_whatsapp_pengunjung', 12);
            // Data Antrian Pengunjung
            $table->string('nomor_antrian', 10)->uniqeu(); // Format Nomor Antrian -> A001, B002, C003
            $table->integer('urutan_antrian');             // Urutan Nomor Antrian Pengunjung
            $table->date('tanggal_antrian');               // Tanggal Antrian
            // Status Antrian
            $table->enum('status', [
                'Menunggu',
                'Dipanggil',
                'Dilayani',
                'Selesai',
                'Dibatalkan',
                'Dilewati'
            ])->default('Menunggu');
            // Data untuk Tracking Antrian
            $table->timestamp('waktu_registrasi')->useCurrent();
            $table->timestamp('waktu_dipanggil')->nullable();
            $table->timestamp('waktu_dilayani')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antrians');
    }
};