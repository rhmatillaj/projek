<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningResult extends Model
{
    protected $fillable = [
        'session_game_id',
        'material_id',
        'selected_option_id',
        'response',
        'assistance_level',
        'notes',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'recorded_at' => 'datetime',
        ];
    }

    public function sessionGame(): BelongsTo
    {
        return $this->belongsTo(SessionGame::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function selectedOption(): BelongsTo
    {
        return $this->belongsTo(
            MaterialOption::class,
            'selected_option_id'
        );
    }
}
