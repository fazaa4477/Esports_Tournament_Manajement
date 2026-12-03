<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\TournamentRound;
use App\Services\PointsScoring;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PointsScoringController extends Controller
{
    public function show(Request $request, int $tournament, PointsScoring $scoring): View
    {
        $competition = $this->ownedPointsTournament($request, $tournament);
        $config = $scoring->configuration($competition);
        $teams = $competition->teams()
            ->whereHas('registration', fn ($query) => $query
                ->where('tournament_id', $competition->id)
                ->where('status', 'verified'))
            ->with(['registration', 'roundScores' => fn (HasMany $query) => $query
                ->where('tournament_id', $competition->id)
                ->orderBy('round_number')])
            ->orderBy('name')
            ->get();

        $roundNumbers = $competition->roundScores()->distinct()->orderBy('round_number')->pluck('round_number');
        $roundNumbers = $roundNumbers->merge($competition->competitionRounds()->pluck('round_number'));
        $roundNumber = max(1, $request->integer('round') ?: ((int) $roundNumbers->max() + 1 ?: 1));
        $roundNumbers->push($roundNumber);
        $roundNumbers = $roundNumbers->unique()->sort()->values();

        $currentRound = $competition->competitionRounds()->firstWhere('round_number', $roundNumber);

        return view('organizer.points', compact('competition', 'config', 'teams', 'roundNumbers', 'roundNumber', 'currentRound'));
    }

    public function updateConfiguration(Request $request, int $tournament, PointsScoring $scoring): RedirectResponse
    {
        $data = $request->validate([
            'placement_points' => ['required', 'array', 'min:1'],
            'placement_points.*' => ['required', 'integer', 'min:0'],
            'kill_point_value' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $tournament, $data, $scoring) {
            $competition = $this->lockOwnedPointsTournament($request, $tournament);
            $this->assertNotFinished($competition);
            $configuration = $scoring->ensureConfiguration($competition);
            $configuration = $configuration->newQuery()->whereKey($configuration->id)->lockForUpdate()->firstOrFail();
            abort_if($configuration->locked_at, 422, 'Konfigurasi scoring sudah dikunci dan tidak dapat diubah.');

            $configuration->update($scoring->validateConfiguration($competition, $data));
        });

        return back()->with('success', 'Konfigurasi scoring berhasil disimpan.');
    }

    public function lockConfiguration(Request $request, int $tournament, PointsScoring $scoring): RedirectResponse
    {
        DB::transaction(function () use ($request, $tournament, $scoring) {
            $competition = $this->lockOwnedPointsTournament($request, $tournament);
            $this->assertNotFinished($competition);
            $configuration = $scoring->ensureConfiguration($competition);
            $configuration = $configuration->newQuery()->whereKey($configuration->id)->lockForUpdate()->firstOrFail();
            if (! $configuration->locked_at) {
                $configuration->update(['locked_at' => now()]);
            }
        });

        return back()->with('success', 'Pertandingan pertama dikonfirmasi dimulai. Konfigurasi scoring sekarang terkunci.');
    }

    public function saveRound(Request $request, int $tournament, int $roundNumber, PointsScoring $scoring): RedirectResponse
    {
        abort_unless($roundNumber > 0, 404);
        $data = $request->validate([
            'scores' => ['required', 'array'],
            'scores.*.team_id' => ['required', 'integer', 'distinct'],
            'scores.*.placement_rank' => ['nullable', 'integer', 'min:1'],
            'scores.*.kill_count' => ['nullable', 'integer', 'min:0'],
            'confirm_correction' => ['sometimes', 'accepted'],
        ]);

        DB::transaction(function () use ($request, $tournament, $roundNumber, $data, $scoring) {
            $competition = $this->lockOwnedPointsTournament($request, $tournament);
            $this->assertNotFinished($competition);
            $round = TournamentRound::where('tournament_id', $competition->id)
                ->where('round_number', $roundNumber)->lockForUpdate()->first();
            if ($round?->isFinalized() && ! ($data['confirm_correction'] ?? false)) {
                throw ValidationException::withMessages(['confirm_correction' => 'Konfirmasi koreksi hasil ronde yang telah difinalisasi terlebih dahulu.']);
            }
            $configuration = $scoring->ensureConfiguration($competition);
            $configuration = $configuration->newQuery()->whereKey($configuration->id)->lockForUpdate()->firstOrFail();
            if (! $configuration->locked_at) {
                throw ValidationException::withMessages(['configuration' => 'Konfirmasi pertandingan pertama dimulai sebelum memasukkan hasil ronde.']);
            }
            $placementTable = $configuration->placement_points;
            $maxRank = max(array_map('intval', array_keys($placementTable)));
            $participants = $competition->teams()
                ->whereHas('registration', fn ($query) => $query
                    ->where('tournament_id', $competition->id)
                    ->where('status', 'verified'))
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $rankAssignments = [];
            foreach ($data['scores'] as $entry) {
                $teamId = (int) $entry['team_id'];
                if (! in_array($teamId, $participants, true)) {
                    throw ValidationException::withMessages(['scores' => 'Semua tim harus terverifikasi pada turnamen ini.']);
                }

                $rank = $entry['placement_rank'] ?? null;
                $kills = $entry['kill_count'] ?? null;
                if (($rank === null) !== ($kills === null)) {
                    throw ValidationException::withMessages(['scores' => 'Isi placement dan jumlah kill bersama-sama untuk setiap hasil ronde.']);
                }
                if ($rank !== null && ((int) $rank > $maxRank || ! array_key_exists((int) $rank, $placementTable))) {
                    throw ValidationException::withMessages(['scores' => 'Peringkat placement tidak tersedia dalam konfigurasi turnamen.']);
                }
                if ($rank !== null) {
                    if (isset($rankAssignments[(int) $rank])) {
                        throw ValidationException::withMessages(['scores' => 'Peringkat placement tidak boleh dipakai oleh dua tim dalam ronde yang sama.']);
                    }
                    $rankAssignments[(int) $rank] = true;

                    $placementPoints = (int) $placementTable[(int) $rank];
                    $killPoints = (int) $kills * (int) $configuration->kill_point_value;
                    $competition->roundScores()->updateOrCreate(
                        ['team_id' => $teamId, 'round_number' => $roundNumber],
                        [
                            'placement_rank' => (int) $rank,
                            'kill_count' => (int) $kills,
                            'placement_points' => $placementPoints,
                            'kill_points' => $killPoints,
                            'total_round_points' => $placementPoints + $killPoints,
                        ]
                    );
                }
            }

            if (! $round) {
                $round = TournamentRound::create([
                    'tournament_id' => $competition->id,
                    'round_number' => $roundNumber,
                ]);
            }
            if ($round->isFinalized()) {
                $this->assertRoundComplete($competition, $roundNumber, $placementTable, $participants);
            }
        });

        return redirect()->route('organizer.tournaments.points', ['tournament' => $tournament, 'round' => $roundNumber])
            ->with('success', "Hasil ronde {$roundNumber} berhasil disimpan.");
    }

    public function finalizeRound(Request $request, int $tournament, int $roundNumber): RedirectResponse
    {
        abort_unless($roundNumber > 0, 404);
        DB::transaction(function () use ($request, $tournament, $roundNumber) {
            $competition = $this->lockOwnedPointsTournament($request, $tournament);
            $this->assertNotFinished($competition);
            $configuration = $competition->scoringConfig()->lockForUpdate()->first();
            if (! $configuration?->locked_at) {
                throw ValidationException::withMessages(['configuration' => 'Konfirmasi pertandingan pertama dimulai sebelum finalisasi ronde.']);
            }
            $round = TournamentRound::where('tournament_id', $competition->id)
                ->where('round_number', $roundNumber)->lockForUpdate()->first();
            if (! $round) {
                throw ValidationException::withMessages(['round' => 'Ronde belum dibuat. Simpan hasil ronde terlebih dahulu.']);
            }
            $participants = $this->verifiedParticipantIds($competition);
            $this->assertRoundComplete($competition, $roundNumber, $configuration->placement_points, $participants);
            if (! $round->isFinalized()) {
                $round->update(['finalized_at' => now()]);
            }
        });

        return redirect()->route('organizer.tournaments.points', ['tournament' => $tournament, 'round' => $roundNumber])
            ->with('success', "Ronde {$roundNumber} berhasil difinalisasi.");
    }

    private function verifiedParticipantIds(Tournament $competition): array
    {
        return $competition->teams()
            ->whereHas('registration', fn ($query) => $query->where('tournament_id', $competition->id)->where('status', 'verified'))
            ->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    private function assertRoundComplete(Tournament $competition, int $roundNumber, array $placementTable, array $participants): void
    {
        if (! $participants) {
            throw ValidationException::withMessages(['round' => 'Ronde tidak dapat difinalisasi karena belum ada tim terverifikasi.']);
        }
        $scores = $competition->roundScores()->where('round_number', $roundNumber)->get();
        $byTeam = $scores->keyBy(fn ($score) => (int) $score->team_id);
        $missingIds = array_values(array_filter($participants, fn ($id) => ! $byTeam->has($id)));
        if ($missingIds) {
            $names = $competition->teams()->whereIn('id', $missingIds)->orderBy('name')->pluck('name')->all();
            throw ValidationException::withMessages(['round' => 'Finalisasi ditolak. Hasil belum diinput untuk '.count($names).' tim: '.implode(', ', $names).'.']);
        }
        if ($scores->count() !== count($participants)) {
            throw ValidationException::withMessages(['round' => 'Jumlah hasil ronde tidak sesuai dengan jumlah tim terverifikasi.']);
        }

        $ranks = [];
        $count = count($participants);
        foreach ($scores as $score) {
            $rank = $score->placement_rank;
            if ($rank === null || $score->kill_count === null) {
                throw ValidationException::withMessages(['round' => 'Setiap tim wajib memiliki placement dan jumlah kill, termasuk nilai 0 kill yang diinput eksplisit.']);
            }
            if ($rank < 1 || $rank > $count || ! array_key_exists($rank, $placementTable)) {
                throw ValidationException::withMessages(['round' => "Placement harus berada dalam rentang 1 sampai {$count} untuk {$count} tim peserta."]);
            }
            if (isset($ranks[$rank])) {
                throw ValidationException::withMessages(['round' => "Placement {$rank} digunakan lebih dari satu tim."]);
            }
            $ranks[$rank] = true;
        }
    }

    private function assertNotFinished(Tournament $competition): void
    {
        abort_unless($competition->status !== Tournament::STATUS_FINISHED, 422, 'Turnamen finished terkunci. Buka kembali turnamen sebelum mengubah hasil ronde.');
    }

    private function ownedPointsTournament(Request $request, int $id): Tournament
    {
        $competition = Tournament::where('organizer_id', $request->user()->id)
            ->with('game')
            ->findOrFail($id);
        abort_unless($competition->game?->isPoints(), 404);

        return $competition;
    }

    private function lockOwnedPointsTournament(Request $request, int $id): Tournament
    {
        $competition = Tournament::where('organizer_id', $request->user()->id)
            ->whereKey($id)
            ->with('game')
            ->lockForUpdate()
            ->firstOrFail();
        abort_unless($competition->game?->isPoints(), 404);

        return $competition;
    }
}
