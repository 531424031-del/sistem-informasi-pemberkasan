<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Aktivitas proyek (WBS). Setiap aktivitas punya kode, durasi,
     * dan dapat berupa milestone (durasi 0), sesuai materi Bab 4.
     */
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('kode', 10);
            $table->string('nama');
            $table->unsignedSmallInteger('durasi')->default(0);
            $table->boolean('is_milestone')->default(false);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();

            $table->unique(['project_id', 'kode']);
            $table->index(['project_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
