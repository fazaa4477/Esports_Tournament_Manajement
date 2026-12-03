<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoundScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id',
        'team_id',
        'round_number',
        'placement_rank',
        'kill_count',
        'placement_points',
        'kill_points',
        'total_round_points',
    ];

    protected function casts(): array
    {
        return [
            'round_number' => 'integer',
            'placement_rank' => 'integer',
            'kill_count' => 'integer',
            'placement_points' => 'integer',
            'kill_points' => 'integer',
            'total_round_points' => 'integer',
        ];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
