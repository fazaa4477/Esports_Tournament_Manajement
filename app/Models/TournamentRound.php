<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TournamentRound extends Model
{
    protected $fillable = ['tournament_id', 'round_number', 'finalized_at'];

    protected function casts(): array
    {
        return ['round_number' => 'integer', 'finalized_at' => 'datetime'];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(RoundScore::class, 'tournament_id', 'tournament_id')
            ->where('round_number', $this->round_number);
    }

    public function isFinalized(): bool
    {
        return $this->finalized_at !== null;
    }
}
