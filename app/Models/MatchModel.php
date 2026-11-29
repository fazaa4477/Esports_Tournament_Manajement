<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchModel extends Model
{
    use HasFactory;

    protected $table = 'matches';

    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'tournament_id',
        'round_name',
        'match_number',
        'team_a_id',
        'team_a_source_match_id',
        'team_b_id',
        'team_b_source_match_id',
        'scheduled_at',
        'score_a',
        'score_b',
        'winner_team_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'match_number' => 'integer',
            'score_a' => 'integer',
            'score_b' => 'integer',
            'scheduled_at' => 'datetime',
        ];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function teamA(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_a_id');
    }

    public function teamB(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_b_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'winner_team_id');
    }

    public function teamASourceMatch(): BelongsTo
    {
        return $this->belongsTo(self::class, 'team_a_source_match_id');
    }

    public function teamBSourceMatch(): BelongsTo
    {
        return $this->belongsTo(self::class, 'team_b_source_match_id');
    }
}
