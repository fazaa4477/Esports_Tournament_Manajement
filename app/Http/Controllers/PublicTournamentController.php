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

        $latestAnnouncements = Announcement::whereNotNull('published_at')
            ->with(['tournament', 'organizer'])
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.home', compact('games', 'featuredTournaments', 'latestAnnouncements'));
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

        if ($request->filled('status')) {
            $status = $request->string('status');
            $query->where('status', $status);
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
        $tournament = Tournament::where('slug', $slug)->with(['game', 'roundScores.team'])->firstOrFail();
        abort_unless($tournament->game?->scoring_type === 'points', 404);
        $standings = $tournament->roundScores->groupBy('team_id')->map(function ($rounds) {
            return [
                'team' => $rounds->first()->team,
                'placement_points' => $rounds->sum('placement_points'),
                'kill_points' => $rounds->sum('kill_points'),
                'total_points' => $rounds->sum('total_round_points'),
            ];
        })->sortByDesc('total_points')->values();
        return view('public.tournaments.standings', compact('tournament', 'standings'));
    }

    public function bracket(string $slug): View
    {
        $tournament = Tournament::where('slug', $slug)->with(['game', 'matches' => fn ($query) => $query->orderBy('round_name')->orderBy('match_number')->with(['teamA','teamB','winner','teamASourceMatch','teamBSourceMatch'])])->firstOrFail();
        abort_unless($tournament->game?->scoring_type === 'bracket', 404);
        return view('public.tournaments.bracket', compact('tournament'));
    }
}
