<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaterialOption extends Model
{
    protected $fillable = [
        'material_id',
        'label',
        'image_path',
        'audio_path',
        'is_target',
        'sequence',
    ];

    protected function casts(): array
    {
        return [
            'is_target' => 'boolean',
            'sequence' => 'integer',
        ];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function learningResults(): HasMany
    {
        return $this->hasMany(
            LearningResult::class,
            'selected_option_id'
        );
    }
}