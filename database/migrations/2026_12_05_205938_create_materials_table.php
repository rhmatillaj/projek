<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel games
            $table->foreignId('game_id')
                ->constrained('games')
                ->restrictOnDelete();

            // Informasi materi
            $table->string('title');
            $table->text('instruction')->nullable();

            // Media pembelajaran
            $table->string('image_path')->nullable();
            $table->string('audio_path')->nullable();

            // Pengaturan urutan dan konfigurasi
            $table->unsignedInteger('sequence')->default(1);
            $table->json('config')->nullable();

            // Status materi
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
