<?php

namespace App\Services;

use App\Models\Game;
use App\Models\Tournament;
use App\Models\TournamentScoringConfig;
use Illuminate\Validation\ValidationException;

class PointsScoring
{
    public function pointsTournamentCanFinish(Tournament $tournament): bool
    {
        $rounds = $tournament->competitionRounds()->get();
        $configuration = $tournament->scoringConfig;
        if ($rounds->isEmpty() || $rounds->contains(fn ($round) => ! $round->isFinalized()) || ! $configuration) return false;

        $participantIds = $tournament->teams()
            ->whereHas('registration', fn ($query) => $query->where('tournament_id', $tournament->id)->where('status', 'verified'))
            ->pluck('teams.id')->map(fn ($id) => (int) $id)->all();
        if (! $participantIds) return false;

        foreach ($rounds as $round) {
            $scores = $tournament->roundScores()->where('round_number', $round->round_number)->get();
            if ($scores->count() !== count($participantIds)) return false;
            $ranks = [];
            foreach ($scores as $score) {
                $rank = (int) $score->placement_rank;
                if (! in_array((int) $score->team_id, $participantIds, true)
                    || $score->placement_rank === null || $score->kill_count === null
                    || $rank < 1 || $rank > count($participantIds)
                    || ! array_key_exists($rank, $configuration->placement_points) || isset($ranks[$rank])) return false;
                $ranks[$rank] = true;
            }
        }

        return true;
    }

    public function assertPointsTournamentCanFinish(Tournament $tournament): void
    {
        if (! $this->pointsTournamentCanFinish($tournament)) {
            throw ValidationException::withMessages(['status' => 'Turnamen Points hanya dapat selesai jika minimal satu ronde dibuat dan seluruh ronde telah difinalisasi dengan hasil valid untuk semua tim terverifikasi.']);
        }
    }

    public function defaults(Game $game): array
    {
        abort_unless($game->isPoints(), 404);

        $defaults = config('points')[$game->slug] ?? null;
        abort_if(! is_array($defaults), 422, 'Konfigurasi default scoring untuk game ini belum tersedia.');
        abort_unless((int) $game->win_placement_points === (int) $defaults['placement_points'][1], 422, 'Nilai kemenangan game tidak cocok dengan default placement peringkat pertama.');

        return $defaults;
    }

    public function configuration(Tournament $tournament): TournamentScoringConfig
    {
        $tournament->loadMissing(['game', 'scoringConfig']);
        $defaults = $this->defaults($tournament->game);

        if ($tournament->scoringConfig && ! $tournament->scoringConfig->locked_at
            && ! $this->samePlacementRanks($tournament->scoringConfig->placement_points ?? [], $defaults['placement_points'])) {
            return new TournamentScoringConfig([
                'placement_points' => $defaults['placement_points'],
                'kill_point_value' => $defaults['kill_point_value'],
            ]);
        }

        return $tournament->scoringConfig ?? new TournamentScoringConfig([
            'placement_points' => $defaults['placement_points'],
            'kill_point_value' => $defaults['kill_point_value'],
        ]);
    }

    public function ensureConfiguration(Tournament $tournament): TournamentScoringConfig
    {
        $defaults = $this->defaults($tournament->game);

        $configuration = $tournament->scoringConfig()->firstOrCreate([], [
            'placement_points' => $defaults['placement_points'],
            'kill_point_value' => $defaults['kill_point_value'],
        ]);

        if (! $configuration->locked_at
            && ! $this->samePlacementRanks($configuration->placement_points ?? [], $defaults['placement_points'])) {
            $configuration->update([
                'placement_points' => $defaults['placement_points'],
                'kill_point_value' => $defaults['kill_point_value'],
            ]);
        }

        return $configuration;
    }

    public function validateConfiguration(Tournament $tournament, array $data): array
    {
        $defaults = $this->defaults($tournament->game);
        $expectedRanks = array_map('strval', array_keys($defaults['placement_points']));
        $actualRanks = array_map('strval', array_keys($data['placement_points'] ?? []));
        sort($expectedRanks, SORT_NUMERIC);
        sort($actualRanks, SORT_NUMERIC);

        if ($actualRanks !== $expectedRanks) {
            throw ValidationException::withMessages(['placement_points' => 'Seluruh peringkat yang tersedia harus diisi tepat satu kali.']);
        }

        $placementPoints = [];
        foreach ($data['placement_points'] as $rank => $points) {
            if (! ctype_digit((string) $rank) || ! array_key_exists((int) $rank, $defaults['placement_points'])) {
                throw ValidationException::withMessages(['placement_points' => 'Peringkat placement tidak valid atau duplikat.']);
            }
            $placementPoints[(int) $rank] = (int) $points;
        }
        ksort($placementPoints);

        if ($tournament->game->win_placement_points === null
            || ($placementPoints[1] ?? null) !== (int) $tournament->game->win_placement_points) {
            throw ValidationException::withMessages(['placement_points.1' => 'Poin peringkat pertama harus sama dengan nilai kemenangan game.']);
        }

        return [
            'placement_points' => $placementPoints,
            'kill_point_value' => (int) $data['kill_point_value'],
        ];
    }

    private function samePlacementRanks(array $current, array $defaults): bool
    {
        $currentRanks = array_map('intval', array_keys($current));
        $defaultRanks = array_map('intval', array_keys($defaults));
        sort($currentRanks);
        sort($defaultRanks);

        return $currentRanks === $defaultRanks;
    }
}
