<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    use HasFactory;

    public const SCORING_BRACKET = 'bracket';
    public const SCORING_POINTS = 'points';

    protected $fillable = [
        'name',
        'slug',
        'scoring_type',
        'win_placement_points',
        'team_size',
        'icon_path',
    ];

    protected function casts(): array
    {
        return [
            'win_placement_points' => 'integer',
            'team_size' => 'integer',
        ];
    }

    public function tournaments(): HasMany
    {
        return $this->hasMany(Tournament::class);
    }

    public function isBracket(): bool
    {
        return $this->scoring_type === self::SCORING_BRACKET;
    }

    public function isPoints(): bool
    {
        return $this->scoring_type === self::SCORING_POINTS;
    }
}
