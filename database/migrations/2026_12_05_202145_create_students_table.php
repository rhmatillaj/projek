<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            // Relasi ke pengguna yang membuat data siswa
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Identitas siswa
            $table->string('student_code', 50)
                ->nullable()
                ->unique();

            $table->string('name');
            $table->string('class_name', 100)->nullable();

            // Foto dan catatan siswa
            $table->string('photo_path')->nullable();
            $table->text('notes')->nullable();

            // Status aktif atau arsip
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
