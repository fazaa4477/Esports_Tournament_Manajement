<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Game;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTournamentController extends Controller
{
    public function home(): View
    {
        $games = Game::all();

        $featuredTournaments = Tournament::with(['game', 'organizer'])
            ->latest('start_date')
            ->take(6)
            ->get();

        $publishedAnnouncementCount = Announcement::whereNotNull('published_at')->count();
        $latestAnnouncements = Announcement::whereNotNull('published_at')
            ->with(['tournament', 'organizer'])
            ->latest('published_at')
            ->take(1)
            ->get();

        return view('public.home', compact('games', 'featuredTournaments', 'latestAnnouncements', 'publishedAnnouncementCount'));
    }

    public function announcements(): View
    {
        $announcements = Announcement::whereNotNull('published_at')
            ->with(['tournament', 'organizer'])
            ->latest('published_at')
            ->paginate(12);

        return view('public.announcements.index', compact('announcements'));
    }

    public function announcement(Announcement $announcement): View
    {
        abort_unless($announcement->isPublished(), 404);
        $announcement->load(['tournament', 'organizer']);

        return view('public.announcements.show', compact('announcement'));
    }

    public function index(Request $request): View
    {
        $games = Game::all();

        $query = Tournament::with(['game', 'organizer']);

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->filled('game')) {
            $gameSlug = $request->string('game');
            $query->whereHas('game', fn ($q) => $q->where('slug', $gameSlug));
        }

        if ($request->filled('registration_status')) {
            $query->where('registration_status', $request->string('registration_status'));
        }
        if ($request->filled('competition_status')) {
            $query->where('status', $request->string('competition_status'));
        }

        $tournaments = $query->latest('created_at')->paginate(9)->withQueryString();

        return view('public.tournaments.index', compact('games', 'tournaments'));
    }

    public function show(string $slug): View
    {
        $tournament = Tournament::where('slug', $slug)
            ->with([
                'game',
                'organizer',
                'teams' => fn ($q) => $q->whereHas('registration', fn ($r) => $r->whereIn('status', ['unpaid','pending','verified']))->with('registration'),
                'announcements' => fn ($q) => $q->whereNotNull('published_at')->latest('published_at'),
            ])
            ->firstOrFail();

        return view('public.tournaments.show', compact('tournament'));
    }

    public function standings(string $slug): View
    {
        $tournament = Tournament::where('slug', $slug)->with('game')->firstOrFail();
        abort_unless($tournament->game?->scoring_type === 'points', 404);

        $finalizedRounds = $tournament->competitionRounds()->whereNotNull('finalized_at')->pluck('round_number');
        $teams = $tournament->teams()
            ->whereHas('registration', fn ($query) => $query
                ->where('tournament_id', $tournament->id)
                ->where('status', 'verified'))
            ->with(['roundScores' => fn ($query) => $query
                ->where('tournament_id', $tournament->id)
                ->whereIn('round_number', $finalizedRounds)
                ->orderBy('round_number')])
            ->orderBy('id')
            ->get();

        $roundNumbers = $teams->flatMap(fn ($team) => $team->roundScores->pluck('round_number'))
            ->unique()->sort()->values();
        $latestRound = (int) $roundNumbers->last();
        $winPoints = $tournament->game->win_placement_points;
        $winLabel = $tournament->game->slug === 'free-fire' ? 'Booyah' : 'WWCD';

        $standings = $teams->map(function ($team) use ($latestRound, $winPoints) {
            $scoresByRound = $team->roundScores->keyBy('round_number');
            $roundDetails = $team->roundScores->mapWithKeys(function ($score) {
                return [$score->round_number => [
                    'placement_rank' => $score->placement_rank,
                    'placement_points' => (int) $score->placement_points,
                    'kill_count' => $score->kill_count,
                    'kill_points' => (int) $score->kill_points,
                    'total_points' => (int) $score->placement_points + (int) $score->kill_points,
                ]];
            });

            return [
                'team' => $team,
                'placement_points' => $team->roundScores->sum('placement_points'),
                'kill_points' => $team->roundScores->sum('kill_points'),
                'total_points' => $team->roundScores->sum('placement_points') + $team->roundScores->sum('kill_points'),
                'win_count' => $winPoints === null ? 0 : $team->roundScores->where('placement_points', (int) $winPoints)->count(),
                'latest_round_placement_points' => (int) ($scoresByRound->get($latestRound)?->placement_points ?? 0),
                'rounds' => $roundDetails,
            ];
        })->sort(function (array $a, array $b) {
            return ($b['total_points'] <=> $a['total_points'])
                ?: ($b['win_count'] <=> $a['win_count'])
                ?: ($b['kill_points'] <=> $a['kill_points'])
                ?: ($b['latest_round_placement_points'] <=> $a['latest_round_placement_points']);
        })->values();

        $previous = null;
        $rank = 0;
        foreach ($standings as $index => $score) {
            $criteria = [$score['total_points'], $score['win_count'], $score['kill_points'], $score['latest_round_placement_points']];
            if ($criteria !== $previous) $rank = $index + 1;
            $score['rank'] = $rank;
            $standings[$index] = $score;
            $previous = $criteria;
        }

        return view('public.tournaments.standings', compact('tournament', 'standings', 'roundNumbers', 'winLabel'));
    }

    public function bracket(string $slug): View
    {
        $tournament = Tournament::where('slug', $slug)->with(['game', 'matches' => fn ($query) => $query->orderBy('id')->with(['teamA','teamB','winner','teamASourceMatch','teamBSourceMatch'])])->firstOrFail();
        abort_unless($tournament->game?->scoring_type === 'bracket', 404);
        return view('public.tournaments.bracket', compact('tournament'));
    }
}
