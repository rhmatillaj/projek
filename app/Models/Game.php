<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'description',
        'thumbnail', 'game_type', 'instructions', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    public function sessionGames(): HasMany
    {
        return $this->hasMany(SessionGame::class);
    }
}
