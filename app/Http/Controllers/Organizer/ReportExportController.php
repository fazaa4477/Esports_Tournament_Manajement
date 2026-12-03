<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\MatchModel;
use App\Models\Registration;
use App\Models\RoundScore;
use App\Models\Tournament;
use App\Models\TournamentRound;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    public function registrations(Request $request, int $tournament): StreamedResponse
    {
        $event = $this->tournament($request, $tournament);
        $rows = Registration::where('tournament_id', $event->id)->with(['team.captain', 'team.players'])->orderBy('created_at')->get();

        return $this->csv($event, 'pendaftaran', ['No.', 'Nama Turnamen', 'Game', 'Nama Tim', 'Team Tag', 'Nama Captain', 'Email Captain', 'Nomor WhatsApp Captain', 'Tanggal Pendaftaran', 'Status Pendaftaran', 'Status Pembayaran', 'Jumlah Pemain', 'Roster Pemain'], function ($write) use ($rows, $event) {
            foreach ($rows as $index => $registration) {
                $team = $registration->team;
                $players = $team?->players ?? collect();
                $roster = $players->map(fn ($player) => $player->nickname ?: $player->name)->filter()->implode('; ');
                if ($roster === '' && is_string($team?->roster)) {
                    $legacyRoster = preg_split('/[\r\n,;]+/', $team->roster) ?: [];
                    $roster = implode('; ', array_filter(array_map('trim', $legacyRoster)));
                }
                $playerCount = $players->count() ?: ($roster === '' ? 0 : count(explode('; ', $roster)));
                $captain = $team?->captain;
                $write([$index + 1, $event->title, $event->game?->name, $team?->name, $team?->tag, $captain?->name, $captain?->email, $team?->contact_phone, $registration->created_at?->format('Y-m-d H:i:s'), in_array($registration->status, ['unpaid','pending','verified'], true) ? 'Aktif' : 'Tidak aktif', $registration->status, $playerCount, $roster]);
            }
        });
    }

    public function payments(Request $request, int $tournament): StreamedResponse
    {
        $event = $this->tournament($request, $tournament);
        $rows = Registration::where('tournament_id', $event->id)->with(['team.captain', 'logs' => fn ($query) => $query->with('user')->orderBy('created_at')])->orderBy('created_at')->get();

        return $this->csv($event, 'pembayaran', ['No.', 'Nama Turnamen', 'Nama Tim', 'Team Tag', 'Nama Captain', 'Kode Invoice', 'Nominal Pembayaran', 'Status Pembayaran', 'Tanggal Unggah Bukti Pembayaran', 'Tanggal Verifikasi', 'Nama Organizer / Petugas Verifikasi'], function ($write) use ($rows, $event) {
            foreach ($rows as $index => $registration) {
                $pendingLog = $registration->logs->sortByDesc('created_at')->firstWhere('new_status', 'pending');
                $decisionLog = $registration->logs->sortByDesc('created_at')->first(fn ($log) => in_array($log->new_status, ['verified', 'rejected'], true));
                $write([$index + 1, $event->title, $registration->team?->name, $registration->team?->tag, $registration->team?->captain?->name, $registration->invoice_code, $registration->amount_paid, $registration->status, $pendingLog?->created_at?->format('Y-m-d H:i:s'), $registration->verified_at?->format('Y-m-d H:i:s'), $decisionLog?->user?->name]);
            }
        });
    }

    public function matches(Request $request, int $tournament): StreamedResponse
    {
        $event = $this->tournament($request, $tournament);

        if ($event->game?->scoring_type === 'points') {
            $finalized = TournamentRound::where('tournament_id', $event->id)->whereNotNull('finalized_at')->pluck('round_number');
            $rows = RoundScore::where('tournament_id', $event->id)->whereIn('round_number', $finalized)->with('team')->orderBy('round_number')->orderBy('team_id')->get();

            return $this->csv($event, 'pertandingan', ['No.', 'Nama Turnamen', 'Ronde', 'Nama Tim', 'Placement/Posisi', 'Kill', 'Placement Points', 'Kill Points', 'Total Poin'], function ($write) use ($rows, $event) {
                foreach ($rows as $index => $score) $write([$index + 1, $event->title, $score->round_number, $score->team?->name, $score->placement_rank, $score->kill_count, $score->placement_points, $score->kill_points, $score->total_round_points]);
            });
        }

        $rows = MatchModel::where('tournament_id', $event->id)->with(['teamA', 'teamB', 'winner', 'teamASourceMatch', 'teamBSourceMatch'])->orderBy('round_name')->orderBy('match_number')->get();

        return $this->csv($event, 'pertandingan', ['No.', 'Nama Turnamen', 'Babak/Round', 'Nomor Pertandingan', 'Tim A', 'Skor Tim A', 'Tim B', 'Skor Tim B', 'Pemenang', 'Status Pertandingan', 'Jadwal Pertandingan'], function ($write) use ($rows, $event) {
            foreach ($rows as $index => $match) $write([$index + 1, $event->title, $match->round_name, $match->match_number, $match->teamA?->name ?? $this->sourcePlaceholder($match->teamASourceMatch), $match->score_a, $match->teamB?->name ?? $this->sourcePlaceholder($match->teamBSourceMatch), $match->score_b, $match->winner?->name, $match->status, $match->scheduled_at?->format('Y-m-d H:i:s')]);
        });
    }

    public function standings(Request $request, int $tournament): StreamedResponse
    {
        $event = $this->tournament($request, $tournament);
        $teams = $event->teams()->whereHas('registration', fn ($query) => $query->where('status', 'verified'))->with('roundScores')->orderBy('id')->get();

        if ($event->game?->scoring_type === 'points') {
            $finalized = TournamentRound::where('tournament_id', $event->id)->whereNotNull('finalized_at')->pluck('round_number');
            $teams->load(['roundScores' => fn ($query) => $query->where('tournament_id', $event->id)->whereIn('round_number', $finalized)]);
            $winPoints = $event->game?->win_placement_points;
            $latestRound = (int) $finalized->max();
            $standings = $teams->map(function ($team) use ($winPoints, $latestRound) {
                $scores = $team->roundScores;
                return ['team' => $team, 'placement' => $scores->sum('placement_points'), 'kills' => $scores->sum('kill_points'), 'total' => $scores->sum('placement_points') + $scores->sum('kill_points'), 'wins' => $winPoints === null ? 0 : $scores->where('placement_points', (int) $winPoints)->count(), 'latest' => (int) ($scores->firstWhere('round_number', $latestRound)?->placement_points ?? 0)];
            })->sort(fn ($a, $b) => ($b['total'] <=> $a['total']) ?: ($b['wins'] <=> $a['wins']) ?: ($b['kills'] <=> $a['kills']) ?: ($b['latest'] <=> $a['latest']))->values();

            return $this->csv($event, 'klasemen', ['No. Peringkat', 'Nama Turnamen', 'Nama Tim', 'Total Placement Points', 'Total Kill Points', 'Total Poin', $event->game?->slug === 'free-fire' ? 'Booyah' : 'WWCD'], function ($write) use ($standings, $event) {
                $rank = 0; $previous = null;
                foreach ($standings as $index => $row) {
                    $criteria = [$row['total'], $row['wins'], $row['kills'], $row['latest']];
                    if ($criteria !== $previous) $rank = $index + 1;
                    $write([$rank, $event->title, $row['team']->name, $row['placement'], $row['kills'], $row['total'], $row['wins']]);
                    $previous = $criteria;
                }
            });
        }

        $completed = MatchModel::where('tournament_id', $event->id)->where('status', MatchModel::STATUS_COMPLETED)->get();
        $standings = $teams->map(function ($team) use ($completed) {
            $played = $completed->filter(fn ($match) => (int) $match->team_a_id === (int) $team->id || (int) $match->team_b_id === (int) $team->id);
            $wins = $played->where('winner_team_id', $team->id)->count();
            return ['team' => $team, 'played' => $played->count(), 'wins' => $wins, 'losses' => $played->count() - $wins, 'score' => $played->sum(fn ($match) => ((int) $match->team_a_id === (int) $team->id ? (int) $match->score_a : 0) + ((int) $match->team_b_id === (int) $team->id ? (int) $match->score_b : 0))];
        })->sort(fn ($a, $b) => $b['wins'] <=> $a['wins'])->values();

        return $this->csv($event, 'klasemen', ['No. Peringkat', 'Nama Turnamen', 'Nama Tim', 'Jumlah Pertandingan', 'Menang', 'Kalah', 'Total Skor', 'Status/Hasil Kompetisi'], function ($write) use ($standings, $event) {
            $rank = 0; $previousWins = null;
            foreach ($standings as $index => $row) {
                if ($previousWins !== $row['wins']) $rank = $index + 1;
                $write([$rank, $event->title, $row['team']->name, $row['played'], $row['wins'], $row['losses'], $row['score'], $event->status]);
                $previousWins = $row['wins'];
            }
        });
    }

    private function tournament(Request $request, int $id): Tournament
    {
        return Tournament::where('organizer_id', $request->user()->id)->with('game')->findOrFail($id);
    }

    private function csv(Tournament $tournament, string $type, array $headers, callable $rows): StreamedResponse
    {
        $filename = 'laporan-'.$type.'-'.Str::slug($tournament->title).'.csv';
        return response()->streamDownload(function () use ($headers, $rows) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, $headers);
            $rows(fn (array $row) => fputcsv($output, $row));
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function sourcePlaceholder(?MatchModel $source): string
    {
        return $source ? 'Menunggu Pemenang '.$source->round_name.' Match '.$source->match_number : '';
    }
}
