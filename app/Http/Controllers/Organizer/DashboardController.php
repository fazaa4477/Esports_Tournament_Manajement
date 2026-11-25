<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\MatchModel;
use App\Models\Registration;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalTournaments = Tournament::where('organizer_id', $user->id)->count();
        $activeTournaments = Tournament::where('organizer_id', $user->id)
            ->whereIn('status', ['open', 'ongoing'])
            ->count();

        $pendingPayments = Registration::whereHas('tournament', fn ($q) => $q->where('organizer_id', $user->id))
            ->where('status', 'pending')
            ->count();

        $verifiedTeams = Registration::whereHas('tournament', fn ($q) => $q->where('organizer_id', $user->id))
            ->where('status', 'verified')
            ->count();

        $recentTournaments = Tournament::where('organizer_id', $user->id)
            ->with('game')
            ->latest()
            ->take(5)
            ->get();

        $recentRegistrations = Registration::whereHas('tournament', fn ($q) => $q->where('organizer_id', $user->id))
            ->with(['team', 'tournament'])
            ->latest()
            ->take(5)
            ->get();

        return view('organizer.dashboard', compact(
            'user',
            'totalTournaments',
            'activeTournaments',
            'pendingPayments',
            'verifiedTeams',
            'recentTournaments',
            'recentRegistrations'
        ));
    }

    public function tournaments(Request $request): View
    {
        $user = $request->user();
        $tournaments = Tournament::where('organizer_id', $user->id)
            ->with('game')
            ->latest()
            ->paginate(10);

        return view('organizer.tournaments', compact('user', 'tournaments'));
    }

    public function payments(Request $request): View
    {
        $user = $request->user();
        $registrations = Registration::whereHas('tournament', fn ($q) => $q->where('organizer_id', $user->id))
            ->with(['team', 'tournament'])
            ->latest()
            ->paginate(15);

        return view('organizer.payments', compact('user', 'registrations'));
    }

    public function matches(Request $request): View
    {
        $user = $request->user();
        $matches = MatchModel::whereHas('tournament', fn ($q) => $q->where('organizer_id', $user->id))
            ->with(['tournament.game', 'teamA', 'teamB', 'winner'])
            ->latest()
            ->paginate(15);

        return view('organizer.matches', compact('user', 'matches'));
    }

    public function standings(Request $request): View
    {
        $user = $request->user();
        $tournaments = Tournament::where('organizer_id', $user->id)
            ->with('game')
            ->latest()
            ->get();

        return view('organizer.standings', compact('user', 'tournaments'));
    }

    public function announcements(Request $request): View
    {
        $user = $request->user();
        $announcements = Announcement::where('organizer_id', $user->id)
            ->with('tournament')
            ->latest()
            ->paginate(10);

        return view('organizer.announcements', compact('user', 'announcements'));
    }

    public function reports(Request $request): View
    {
        $user = $request->user();
        $tournaments = Tournament::where('organizer_id', $user->id)->get();

        return view('organizer.reports', compact('user', 'tournaments'));
    }
}
