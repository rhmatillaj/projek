<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_sessions', function (Blueprint $table) {
            $table->char('access_token_hash', 64)
                ->nullable()
                ->unique();

            $table->timestamp('expires_at')->nullable();

            $table->boolean('access_enabled')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('learning_sessions', function (Blueprint $table) {
            $table->dropUnique(['access_token_hash']);

            $table->dropColumn([
                'access_token_hash',
                'expires_at',
                'access_enabled',
            ]);
        });
    }
};
