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
        $workflow = app(\App\Services\RegistrationWorkflow::class);
        $workflow->syncRegistrationWindows();
        $workflow->expireDue();
        $captainId = $request->user()->id;

        $registrations = Registration::whereHas('team', fn ($q) => $q->where('captain_id', $captainId))
            ->with(['team', 'tournament.game', 'tournament.organizer'])
            ->when($request->filled('registration'), fn ($q) => $q->whereKey($request->integer('registration')))
            ->latest()
            ->get();

        return view('captain.payments', compact('registrations'));
    }

    public function history(Request $request): View
    {
        $captainId = $request->user()->id;

        $history = Registration::whereHas('team', fn ($q) => $q->where('captain_id',$captainId))
            ->with(['team','tournament.game'])
            ->latest()
            ->get();

        return view('captain.history', compact('history'));
    }

    public function announcements(Request $request): View
    {
        $captainId = $request->user()->id;

        // Announcements are relevant only while the Captain has an active registration.
        $tournamentIds = Registration::whereHas('team', fn ($query) => $query->where('captain_id', $captainId))
            ->whereIn('status', [Registration::STATUS_UNPAID, Registration::STATUS_PENDING, Registration::STATUS_VERIFIED])
            ->distinct()
            ->pluck('tournament_id');

        $announcements = Announcement::whereNotNull('published_at')
            ->whereIn('tournament_id', $tournamentIds)
            ->with(['tournament.game', 'organizer'])
            ->latest('published_at')
            ->get();

        return view('captain.announcements', compact('announcements'));
    }
}
