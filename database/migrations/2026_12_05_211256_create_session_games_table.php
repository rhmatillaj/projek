<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_games', function (Blueprint $table) {
            $table->id();

            $table->foreignId('session_id')
                ->constrained('learning_sessions')
                ->restrictOnDelete();

            $table->foreignId('game_id')
                ->constrained('games')
                ->restrictOnDelete();

            $table->unsignedInteger('sequence')->default(1);

            $table->string('status', 20)->default('pending');

            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_games');
    }
};
