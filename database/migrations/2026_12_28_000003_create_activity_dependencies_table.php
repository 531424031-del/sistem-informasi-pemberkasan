<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Relasi "aktivitas yang mendahului" (predecessor) untuk diagram jaringan
     * proyek dan perhitungan jalur kritis pada materi Bab 4.
     */
    public function up(): void
    {
        Schema::create('activity_dependencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignId('predecessor_id')->constrained('activities')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['activity_id', 'predecessor_id']);
            $table->index('predecessor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_dependencies');
    }
};
