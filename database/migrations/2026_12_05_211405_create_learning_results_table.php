<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('session_game_id')
                ->constrained('session_games')
                ->restrictOnDelete();

            $table->foreignId('material_id')
                ->constrained('materials')
                ->restrictOnDelete();

            $table->foreignId('selected_option_id')
                ->nullable()
                ->constrained('material_options')
                ->restrictOnDelete();

            $table->string('response', 30);
            $table->string('assistance_level', 20)->nullable();

            $table->text('notes')->nullable();

            $table->timestamp('recorded_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_results');
    }
};
