<?php

namespace App\Http\Controllers\Captain;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Registration;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CaptainPortalController extends Controller
{
    public function teams(Request $request): View
    {
        $captainId = $request->user()->id;

        $teams = Team::where('captain_id', $captainId)
            ->with(['tournament.game', 'registration'])
            ->latest()
            ->get();

        return view('captain.teams', compact('teams'));
    }

    public function payments(Request $request): View
    {
        $captainId = $request->user()->id;

        $registrations = Registration::whereHas('team', fn ($q) => $q->where('captain_id', $captainId))
            ->with(['team', 'tournament.game', 'tournament.organizer'])
            ->latest()
            ->get();

        return view('captain.payments', compact('registrations'));
    }

    public function history(Request $request): View
    {
        $captainId = $request->user()->id;

        $history = Team::where('captain_id', $captainId)
            ->with(['tournament.game', 'registration'])
            ->latest()
            ->get();

        return view('captain.history', compact('history'));
    }

    public function announcements(Request $request): View
    {
        $captainId = $request->user()->id;

        // Get tournament IDs the captain has joined
        $tournamentIds = Team::where('captain_id', $captainId)->pluck('tournament_id');

        $announcements = Announcement::whereNotNull('published_at')
            ->where(function ($query) use ($tournamentIds) {
                if ($tournamentIds->isNotEmpty()) {
                    $query->whereIn('tournament_id', $tournamentIds);
                }
            })
            ->with(['tournament.game', 'organizer'])
            ->latest('published_at')
            ->get();

        return view('captain.announcements', compact('announcements'));
    }
}
