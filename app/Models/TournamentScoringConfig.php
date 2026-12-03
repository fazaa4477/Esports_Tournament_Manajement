<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TournamentScoringConfig extends Model
{
    protected $fillable = [
        'tournament_id',
        'placement_points',
        'kill_point_value',
        'locked_at',
    ];

    protected function casts(): array
    {
        return [
            'placement_points' => 'array',
            'kill_point_value' => 'integer',
            'locked_at' => 'datetime',
        ];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }
}
