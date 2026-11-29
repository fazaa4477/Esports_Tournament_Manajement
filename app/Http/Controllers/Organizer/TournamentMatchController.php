<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\MatchModel;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TournamentMatchController extends Controller
{
    public function store(Request $request, int $tournament): RedirectResponse
    {
        $data = $this->validated($request, true);

        DB::transaction(function () use ($request, $tournament, $data) {
            $competition = $this->lockOwnedBracketTournament($request, $tournament);
            abort_unless($competition->status !== Tournament::STATUS_FINISHED, 422, 'Pertandingan baru tidak dapat ditambahkan ke turnamen yang sudah finished.');
            $this->assertTeamsBelongToTournament($data, $competition->id);
            $this->assertDistinctSlotAssignments($data);
            $this->assertSourcesAndAcyclic($data, $competition, null);
            $this->assertAssignedTeamsMatchCompletedSources($data);

            $competition->matches()->create($data + [
                'status' => MatchModel::STATUS_SCHEDULED,
                'winner_team_id' => null,
            ]);
        });

        return back()->with('success', 'Pertandingan berhasil dibuat.');
    }

    public function update(Request $request, int $tournament, int $match): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($request, $tournament, $match, $data) {
            $competition = $this->lockOwnedBracketTournament($request, $tournament);
            $fixture = $competition->matches()->whereKey($match)->lockForUpdate()->firstOrFail();

            $slotData = array_merge($fixture->only([
                'team_a_id', 'team_b_id', 'team_a_source_match_id', 'team_b_source_match_id',
            ]), $data);

            if ($fixture->status === MatchModel::STATUS_COMPLETED) {
                $immutableFields = ['round_name', 'match_number', 'scheduled_at', 'team_a_id', 'team_b_id', 'team_a_source_match_id', 'team_b_source_match_id'];
                foreach ($immutableFields as $field) {
                    if (array_key_exists($field, $data) && ! $this->sameValue($field, $data[$field], $fixture->{$field})) {
                        throw ValidationException::withMessages(['match' => 'Peserta dan jadwal pertandingan completed tidak dapat diubah.']);
                    }
                }

                if ((int) ($data['score_a'] ?? $fixture->score_a) !== (int) $fixture->score_a
                    || (int) ($data['score_b'] ?? $fixture->score_b) !== (int) $fixture->score_b) {
                    $this->assertResultHasNotBeenUsed($fixture);
                    $scoreA = (int) ($data['score_a'] ?? $fixture->score_a);
                    $scoreB = (int) ($data['score_b'] ?? $fixture->score_b);
                    if ($scoreA === $scoreB) {
                        throw ValidationException::withMessages(['score' => 'Skor seri tidak dapat menghasilkan pemenang.']);
                    }
                    $fixture->update([
                        'score_a' => $scoreA,
                        'score_b' => $scoreB,
                        'winner_team_id' => $scoreA > $scoreB ? $fixture->team_a_id : $fixture->team_b_id,
                    ]);
                }

                return;
            }

            abort_unless($competition->status !== Tournament::STATUS_FINISHED, 422, 'Turnamen finished tidak dapat mengubah pertandingan yang belum selesai.');
            $this->assertTeamsBelongToTournament($data, $competition->id);
            $this->assertDistinctSlotAssignments($slotData);
            $this->assertSourcesAndAcyclic($slotData, $competition, $fixture->id);
            $this->assertAssignedTeamsMatchCompletedSources($slotData);

            $fixture->update($data + ['winner_team_id' => null]);
        });

        return back()->with('success', 'Pertandingan berhasil diperbarui.');
    }

    public function complete(Request $request, int $tournament, int $match): RedirectResponse
    {
        $scores = $request->validate([
            'score_a' => ['required', 'integer', 'min:0'],
            'score_b' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $tournament, $match, $scores) {
            $competition = $this->lockOwnedBracketTournament($request, $tournament);
            $fixture = $competition->matches()->whereKey($match)->lockForUpdate()->firstOrFail();
            abort_unless($competition->status !== Tournament::STATUS_FINISHED, 422, 'Turnamen finished tidak dapat menyelesaikan pertandingan baru.');
            abort_unless($fixture->status === MatchModel::STATUS_SCHEDULED, 422, 'Hanya pertandingan scheduled yang dapat diselesaikan.');
            abort_if(! $fixture->team_a_id || ! $fixture->team_b_id || $fixture->team_a_id === $fixture->team_b_id, 422, 'Kedua peserta pertandingan harus valid sebelum pertandingan diselesaikan.');
            abort_if((int) $scores['score_a'] === (int) $scores['score_b'], 422, 'Skor seri tidak dapat menghasilkan pemenang.');

            foreach ([$fixture->team_a_source_match_id, $fixture->team_b_source_match_id] as $sourceId) {
                if (! $sourceId) continue;
                $source = $competition->matches()->whereKey($sourceId)->lockForUpdate()->firstOrFail();
                abort_unless($source->status === MatchModel::STATUS_COMPLETED, 422, 'Pertandingan sumber harus selesai sebelum pertandingan ini dapat diselesaikan.');
            }

            $scoreA = (int) $scores['score_a'];
            $scoreB = (int) $scores['score_b'];
            $winnerId = $scoreA > $scoreB ? $fixture->team_a_id : $fixture->team_b_id;
            $this->assertDependentSlotsAcceptWinner($fixture, $winnerId);

            $fixture->update([
                'score_a' => $scoreA,
                'score_b' => $scoreB,
                'winner_team_id' => $winnerId,
                'status' => MatchModel::STATUS_COMPLETED,
            ]);
        });

        return back()->with('success', 'Pertandingan diselesaikan. Pemenang dapat dipilih secara manual untuk babak berikutnya.');
    }

    private function lockOwnedBracketTournament(Request $request, int $id): Tournament
    {
        $tournament = Tournament::where('organizer_id', $request->user()->id)
            ->whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();

        abort_unless($tournament->game?->scoring_type === 'bracket', 422, 'Pengelolaan pertandingan ini hanya tersedia untuk game berformat bracket.');

        return $tournament;
    }

    private function validated(Request $request, bool $creating = false): array
    {
        $requiredWhenCreating = $creating ? 'required' : 'sometimes';
        $data = $request->validate([
            'round_name' => [$requiredWhenCreating, 'string', 'max:100'],
            'match_number' => [$requiredWhenCreating, 'integer', 'min:1'],
            'scheduled_at' => ['sometimes', 'nullable', 'date'],
            'team_a_id' => ['sometimes', 'nullable', 'integer', 'exists:teams,id'],
            'team_b_id' => ['sometimes', 'nullable', 'integer', 'exists:teams,id'],
            'team_a_source_match_id' => ['sometimes', 'nullable', 'integer', 'exists:matches,id'],
            'team_b_source_match_id' => ['sometimes', 'nullable', 'integer', 'exists:matches,id'],
            'score_a' => ['sometimes', 'required', 'integer', 'min:0'],
            'score_b' => ['sometimes', 'required', 'integer', 'min:0'],
        ]);

        foreach (['team_a_id', 'team_b_id', 'team_a_source_match_id', 'team_b_source_match_id'] as $field) {
            if (array_key_exists($field, $data) && $data[$field] === '') $data[$field] = null;
        }

        return $data;
    }

    private function assertTeamsBelongToTournament(array $data, int $tournamentId): void
    {
        foreach (['team_a_id', 'team_b_id'] as $field) {
            if (! ($data[$field] ?? null)) continue;
            $belongs = DB::table('teams')->where('id', $data[$field])->where('tournament_id', $tournamentId)->exists();
            if (! $belongs) throw ValidationException::withMessages([$field => 'Tim harus terdaftar pada turnamen yang sama.']);
        }
    }

    private function assertDistinctSlotAssignments(array $data): void
    {
        if (($data['team_a_id'] ?? null) && ($data['team_b_id'] ?? null)
            && (int) $data['team_a_id'] === (int) $data['team_b_id']) {
            throw ValidationException::withMessages(['team_b_id' => 'Team A dan Team B harus berbeda.']);
        }

        if (($data['team_a_source_match_id'] ?? null) && ($data['team_b_source_match_id'] ?? null)
            && (int) $data['team_a_source_match_id'] === (int) $data['team_b_source_match_id']) {
            throw ValidationException::withMessages(['team_b_source_match_id' => 'Satu pertandingan sumber tidak dapat mengisi kedua slot pada pertandingan yang sama.']);
        }
    }

    private function sameValue(string $field, mixed $candidate, mixed $current): bool
    {
        if ($field === 'scheduled_at') {
            if ($candidate === null || $candidate === '') return $current === null;
            return $current !== null && \Illuminate\Support\Carbon::parse($candidate)->equalTo($current);
        }

        if (str_ends_with($field, '_id')) {
            return ($candidate === null || $candidate === '')
                ? $current === null
                : $current !== null && (int) $candidate === (int) $current;
        }

        return (string) $candidate === (string) $current;
    }

    private function assertSourcesAndAcyclic(array $data, Tournament $tournament, ?int $matchId): void
    {
        $sourceIds = array_values(array_filter([$data['team_a_source_match_id'] ?? null, $data['team_b_source_match_id'] ?? null]));
        foreach ($sourceIds as $sourceId) {
            if ($sourceId === $matchId) throw ValidationException::withMessages(['match' => 'Pertandingan tidak dapat menjadi sumber bagi slotnya sendiri.']);
            if (! $tournament->matches()->whereKey($sourceId)->exists()) {
                throw ValidationException::withMessages(['match' => 'Pertandingan sumber harus berasal dari turnamen yang sama.']);
            }
        }

        $matches = $tournament->matches()->get(['id', 'team_a_source_match_id', 'team_b_source_match_id']);
        $graph = $matches->mapWithKeys(fn ($item) => [$item->id => array_values(array_filter([
            $item->team_a_source_match_id,
            $item->team_b_source_match_id,
        ]))])->all();
        if ($matchId !== null) {
            $graph[$matchId] = $sourceIds;
        }

        $dependsOn = function (int $node, int $target, array $visited = []) use (&$dependsOn, $graph): bool {
            if ($node === $target) return true;
            if (isset($visited[$node])) return false;
            $visited[$node] = true;
            foreach ($graph[$node] ?? [] as $parent) {
                if ($dependsOn((int) $parent, $target, $visited)) return true;
            }
            return false;
        };

        if ($matchId !== null) {
            foreach ($sourceIds as $sourceId) {
                if ($dependsOn((int) $sourceId, $matchId)) {
                    throw ValidationException::withMessages(['match' => 'Relasi sumber pertandingan tidak boleh membentuk siklus.']);
                }
            }
        }
    }

    private function assertAssignedTeamsMatchCompletedSources(array $data): void
    {
        foreach ([['team_a_id', 'team_a_source_match_id'], ['team_b_id', 'team_b_source_match_id']] as [$teamField, $sourceField]) {
            $teamId = $data[$teamField] ?? null;
            $sourceId = $data[$sourceField] ?? null;
            if (! $teamId || ! $sourceId) continue;

            $source = MatchModel::whereKey($sourceId)->firstOrFail();
            if ($source->status === MatchModel::STATUS_COMPLETED && (int) $source->winner_team_id !== (int) $teamId) {
                throw ValidationException::withMessages([$teamField => 'Peserta slot harus sama dengan pemenang pertandingan sumber.']);
            }
        }
    }

    private function assertDependentSlotsAcceptWinner(MatchModel $source, int $winnerId): void
    {
        $dependents = MatchModel::where('tournament_id', $source->tournament_id)
            ->where(function ($query) use ($source) {
                $query->where('team_a_source_match_id', $source->id)->orWhere('team_b_source_match_id', $source->id);
            })->lockForUpdate()->get();

        foreach ($dependents as $dependent) {
            foreach ([['team_a_id', 'team_a_source_match_id'], ['team_b_id', 'team_b_source_match_id']] as [$teamField, $sourceField]) {
                if ((int) $dependent->{$sourceField} === (int) $source->id
                    && $dependent->{$teamField}
                    && (int) $dependent->{$teamField} !== $winnerId) {
                    throw ValidationException::withMessages(['match' => 'Kosongkan atau perbaiki slot pertandingan lanjutan sebelum menyelesaikan pertandingan ini.']);
                }
            }
        }
    }

    private function assertResultHasNotBeenUsed(MatchModel $source): void
    {
        $winnerId = $source->winner_team_id;
        $used = MatchModel::where('tournament_id', $source->tournament_id)
            ->whereKeyNot($source->id)
            ->where(function ($query) use ($source, $winnerId) {
                $query->where(function ($slot) use ($source) {
                    $slot->where('team_a_source_match_id', $source->id)->whereNotNull('team_a_id');
                })->orWhere(function ($slot) use ($source) {
                    $slot->where('team_b_source_match_id', $source->id)->whereNotNull('team_b_id');
                })->orWhere('team_a_id', $winnerId)->orWhere('team_b_id', $winnerId);
            })->exists();

        if ($used) {
            throw ValidationException::withMessages(['score' => 'Hasil tidak dapat dikoreksi sebelum penempatan peserta di pertandingan lanjutan dikosongkan.']);
        }
    }
}
