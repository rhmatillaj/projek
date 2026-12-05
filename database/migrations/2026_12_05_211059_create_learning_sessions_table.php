<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_sessions', function (Blueprint $table) {
            $table->id();

            // Relasi ke siswa
            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            // Relasi ke guru pembuat sesi
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Waktu pelaksanaan sesi
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();

            // Status sesi pembelajaran
            $table->string('status', 20)->default('ongoing');

            // Catatan umum guru
            $table->text('general_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_sessions');
    }
};
