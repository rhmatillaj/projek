<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_sessions', function (Blueprint $table) {
            $table->unique(
                'access_code_hash',
                'learning_sessions_access_code_hash_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('learning_sessions', function (Blueprint $table) {
            $table->dropUnique(
                'learning_sessions_access_code_hash_unique'
            );
        });
    }
};
