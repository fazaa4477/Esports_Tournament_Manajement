<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournament extends Model
{
    use HasFactory;

    public const STATUS_OPEN = 'open';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_ONGOING = 'ongoing';
    public const STATUS_FINISHED = 'finished';

    protected $fillable = [
        'organizer_id',
        'game_id',
        'title',
        'slug',
        'description',
        'poster_path',
        'qris_path',
        'payment_notes',
        'entry_fee',
        'prize_pool',
        'max_slots',
        'remaining_slots',
        'start_date',
        'status',
        'closed_by_capacity',
        'core_players_per_team',
        'max_substitutes_per_team',
        'open_registration_at',
        'close_registration_at',
        'closed_by_schedule',
    ];

    protected function casts(): array
    {
        return [
            'entry_fee' => 'decimal:2',
            'prize_pool' => 'decimal:2',
            'max_slots' => 'integer',
            'remaining_slots' => 'integer',
            'start_date' => 'datetime',
            'closed_by_capacity' => 'boolean',
            'core_players_per_team' => 'integer',
            'max_substitutes_per_team' => 'integer',
            'open_registration_at' => 'datetime',
            'close_registration_at' => 'datetime',
            'closed_by_schedule' => 'boolean',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(MatchModel::class);
    }

    public function roundScores(): HasMany
    {
        return $this->hasMany(RoundScore::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    public function isTerminal(): bool
    {
        return $this->status === self::STATUS_FINISHED;
    }
}
