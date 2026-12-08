<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class LearningSession extends Model
{
    protected $fillable = [
        'student_id',
        'user_id',
        'started_at',
        'ended_at',
        'status',
        'general_notes',
        'access_token_hash',
        'expires_at',
        'access_enabled',
        'access_code_hash',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'expires_at' => 'datetime',
            'access_enabled' => 'boolean',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function sessionGames(): HasMany
    {
        return $this->hasMany(SessionGame::class, 'session_id');
    }

    public function learningResults(): HasManyThrough
    {
        return $this->hasManyThrough(
            LearningResult::class,
            SessionGame::class,
            'session_id',
            'session_game_id',
            'id',
            'id'
        );
    }
}
