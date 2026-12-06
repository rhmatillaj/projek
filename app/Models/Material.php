<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    protected $fillable = [
        'game_id', 'title', 'instruction', 'image_path',
        'audio_path', 'sequence', 'config', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sequence' => 'integer',
            'config' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(MaterialOption::class);
    }

    public function learningResults(): HasMany
    {
        return $this->hasMany(LearningResult::class);
    }
}
