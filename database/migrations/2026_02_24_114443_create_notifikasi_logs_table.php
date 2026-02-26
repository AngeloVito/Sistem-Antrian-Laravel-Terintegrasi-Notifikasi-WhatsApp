<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_antrian')->constrained('antrians')->onDelete('cascade');
            $table->enum('tipe', [
                'registrasi',
                'pengingat',
                'panggilan',
                'selesai'
            ]);
            $table->string('no_whatsapp_tujuan', 12);
            $table->text('pesan');
            $table->enum('status', [
                'pending',
                'sent',
                'failed'
            ])->default('pending');
            $table->text('response')->nullable();
            $table->timestamps('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi_logs');
    }
};