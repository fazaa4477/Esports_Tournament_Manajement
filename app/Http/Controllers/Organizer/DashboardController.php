<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\MatchModel;
use App\Models\Registration;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use App\Models\RegistrationLog;
use App\Notifications\TournamentUpdateNotification;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function notifications(Request $request): View { return view('shared.notifications',['items'=>$request->user()->notifications()->orderByDesc('created_at')->orderByDesc('id')->paginate(15),'role'=>'organizer']); }
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalTournaments = Tournament::where('organizer_id', $user->id)->count();
        $activeTournaments = Tournament::where('organizer_id', $user->id)
            ->where(function ($query) {
                $query->where('registration_status', Tournament::REGISTRATION_OPEN)
                    ->orWhere('status', Tournament::STATUS_ONGOING);
            })
            ->where('status', '!=', Tournament::STATUS_FINISHED)
            ->count();

        $pendingPayments = Registration::where('status', 'pending')
            ->whereHas('tournament', function ($query) use ($user) {
                $query->where('organizer_id', $user->id)
                    ->where('status', Tournament::STATUS_UPCOMING)
                    ->where('start_date', '>', now());
            })
            ->count();

        $verifiedTeams = Registration::whereHas('tournament', fn ($q) => $q->where('organizer_id', $user->id))
            ->where('status', 'verified')
            ->count();

        $recentTournaments = Tournament::where('organizer_id', $user->id)
            ->with('game')
            ->orderByDesc('created_at')->orderByDesc('id')
            ->take(5)
            ->get();

        $recentRegistrations = Registration::whereHas('tournament', fn ($q) => $q->where('organizer_id', $user->id))
            ->with(['team', 'tournament'])
            ->orderByDesc('created_at')->orderByDesc('id')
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
            ->whereIn('status', ['pending','verified','rejected'])
            ->with(['team', 'tournament'])
            ->when($request->filled('registration'), fn ($q) => $q->whereKey($request->integer('registration')))
            ->latest()
            ->paginate(15);

        return view('organizer.payments', compact('user', 'registrations'));
    }

    public function approve(Request $request, Registration $registration): RedirectResponse
    {
        return $this->decide($request,$registration,true);
    }

    public function reject(Request $request, Registration $registration): RedirectResponse
    {
        $request->validate(['reason'=>['required','string','max:1000']]);
        return $this->decide($request,$registration,false,$request->input('reason'));
    }

    public function cancelVerification(Request $request, Registration $registration): RedirectResponse
    {
        DB::transaction(function () use ($request, $registration) {
            $reg = Registration::whereKey($registration->id)->lockForUpdate()->firstOrFail();
            $tournament = Tournament::whereKey($reg->tournament_id)->lockForUpdate()->firstOrFail();
            abort_unless($tournament->organizer_id === $request->user()->id, 404);
            $this->ensureVerificationWindowIsOpen($tournament);
            abort_unless($reg->status === 'verified', 422, 'Hanya pembayaran terverifikasi yang dapat dibatalkan.');
            $reg->update(['status' => 'pending', 'verified_at' => null]);
            RegistrationLog::create(['registration_id'=>$reg->id,'user_id'=>$request->user()->id,'old_status'=>'verified','new_status'=>'pending','note'=>'Verifikasi pembayaran dibatalkan oleh Organizer']);
            $reg->team->captain->notify(new TournamentUpdateNotification('verification_cancelled', $reg));
        });
        return back()->with('success','Verifikasi dibatalkan; status kembali menunggu verifikasi.');
    }

    private function decide(Request $request, Registration $registration, bool $approve, ?string $reason=null): RedirectResponse
    {
        DB::transaction(function () use ($request,$registration,$approve,$reason) {
            $reg=Registration::whereKey($registration->id)->lockForUpdate()->firstOrFail();
            $t=Tournament::whereKey($reg->tournament_id)->lockForUpdate()->firstOrFail();
            abort_unless($t->organizer_id===$request->user()->id,404);
            $this->ensureVerificationWindowIsOpen($t);
            abort_unless($reg->status==='pending',422,'Status registrasi tidak lagi menunggu verifikasi.');
            $old=$reg->status;
            if($approve){$reg->update(['status'=>'verified','verified_at'=>now()]);}
            else {
                app(\App\Services\RegistrationWorkflow::class)->releaseSlot($t,$reg);
                $reg->update(['status'=>'rejected','rejection_note'=>$reason]);
            }
            RegistrationLog::create(['registration_id'=>$reg->id,'user_id'=>$request->user()->id,'old_status'=>$old,'new_status'=>$approve?'verified':'rejected','note'=>$reason]);
            $reg->team->captain->notify(new TournamentUpdateNotification($approve?'approved':'rejected',$reg,$reason));
        });
        return back()->with('success',$approve?'Pembayaran disetujui.':'Pembayaran ditolak; slot dikembalikan satu kali.');
    }

    private function ensureVerificationWindowIsOpen(Tournament $tournament): void
    {
        abort_if(
            $tournament->start_date && now()->greaterThanOrEqualTo($tournament->start_date),
            422,
            'Verifikasi pembayaran telah dikunci karena turnamen sudah dimulai.'
        );

        abort_unless(
            $tournament->status === Tournament::STATUS_UPCOMING,
            422,
            'Verifikasi pembayaran hanya tersedia sebelum kompetisi dimulai.'
        );
    }

    public function openNotification(Request $request,string $notification): RedirectResponse
    {
        $item=$request->user()->notifications()->whereKey($notification)->firstOrFail(); $item->markAsRead();
        return redirect($item->data['url'] ?? route('organizer.payments'));
    }

    public function matches(Request $request): View
    {
        $user = $request->user();
        $tournaments = Tournament::where('organizer_id', $user->id)
            ->whereHas('game', fn ($query) => $query->where('scoring_type', 'bracket'))
            ->with('game')
            ->latest()
            ->get();

        $selectedId = $request->integer('tournament_id');
        $tournament = $selectedId
            ? $tournaments->firstWhere('id', $selectedId)
            : null;

        if ($selectedId && ! $tournament) abort(404);

        $allMatches = $tournament
            ? $tournament->matches()
                ->with(['teamA', 'teamB', 'winner', 'teamASourceMatch', 'teamBSourceMatch'])
                ->orderBy('id')
                ->get()
                ->sortBy('match_number')
            : collect();

        $matches = $allMatches->groupBy('round_name');

        $teams = $tournament?->teams()->orderBy('name')->get() ?? collect();

        return view('organizer.matches', compact('user', 'tournaments', 'tournament', 'matches', 'allMatches', 'teams'));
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
