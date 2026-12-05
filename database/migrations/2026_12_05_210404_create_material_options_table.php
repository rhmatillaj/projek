<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_options', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel materials
            $table->foreignId('material_id')
                ->constrained('materials')
                ->restrictOnDelete();

            // Isi pilihan jawaban
            $table->string('label')->nullable();

            // Media pilihan jawaban
            $table->string('image_path')->nullable();
            $table->string('audio_path')->nullable();

            // Penanda dan urutan pilihan
            $table->boolean('is_target')->default(false);
            $table->unsignedInteger('sequence')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_options');
    }
};
