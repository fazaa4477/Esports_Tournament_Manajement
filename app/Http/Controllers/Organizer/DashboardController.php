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
    public function notifications(Request $request): View { return view('shared.notifications',['items'=>$request->user()->notifications()->latest()->paginate(15),'role'=>'organizer']); }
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
            abort_unless($reg->status === 'verified', 422, 'Hanya pembayaran terverifikasi yang dapat dibatalkan.');
            abort_if(in_array($tournament->status, ['ongoing','finished'], true), 422, 'Verifikasi tidak dapat dibatalkan setelah turnamen dimulai.');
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

    public function openNotification(Request $request,string $notification): RedirectResponse
    {
        $item=$request->user()->notifications()->whereKey($notification)->firstOrFail(); $item->markAsRead();
        return redirect($item->data['url'] ?? route('organizer.payments'));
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
