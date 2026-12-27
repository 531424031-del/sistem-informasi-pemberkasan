<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Daftar proyek yang dijadwalkan. Bab 4 memakai satu proyek
     * "Pengembangan Sistem Informasi Kelola Pemberkasan" sebagai contoh.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_mulai')->index();
            $table->timestamps();

            $table->index(['user_id', 'tanggal_mulai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
