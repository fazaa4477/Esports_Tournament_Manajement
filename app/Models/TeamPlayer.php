<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamPlayer extends Model
{
    protected $fillable = ['team_id', 'name', 'nickname', 'role', 'player_type'];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
