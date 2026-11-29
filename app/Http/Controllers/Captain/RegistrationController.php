<?php

namespace App\Http\Controllers\Captain;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Tournament;
use App\Models\RegistrationLog;
use App\Models\User;
use App\Notifications\TournamentUpdateNotification;
use App\Services\RegistrationWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(Tournament $tournament): View
    {
        $tournament->load('game');
        return view('captain.registration-create', compact('tournament'));
    }

    public function notifications(Request $request): View { return view('shared.notifications',['items'=>$request->user()->notifications()->orderByDesc('created_at')->orderByDesc('id')->paginate(15),'role'=>'captain']); }
    public function openNotification(Request $request, string $notification): RedirectResponse
    {
        $item = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        $item->markAsRead();
        return redirect($item->data['url'] ?? route('captain.payments'));
    }
    public function store(Request $request, Tournament $tournament, RegistrationWorkflow $workflow): RedirectResponse
    {
        abort_unless($request->user()->isCaptain(), 403);
        $data = $request->validate([
            'name' => ['required','string','max:255'], 'tag' => ['required','string','max:20'],
            'contact_phone' => ['required','string','max:20'],
            'players' => ['required','array','min:1'],
            'players.*.name' => ['required','string','max:255'],
            'players.*.nickname' => ['required','string','max:100'],
            'players.*.role' => ['required','string','max:80'],
            'players.*.type' => ['required','in:starter,reserve'],
        ]);
        $players = collect($data['players']);
        if ($players->where('type', 'starter')->count() !== $tournament->core_players_per_team) {
            return back()->withInput()->withErrors(['players' => 'Jumlah pemain inti harus tepat '.$tournament->core_players_per_team.' orang.']);
        }
        if ($players->where('type', 'reserve')->count() > $tournament->max_substitutes_per_team) {
            return back()->withInput()->withErrors(['players' => 'Jumlah pemain cadangan melebihi batas turnamen.']);
        }
        $reg = $workflow->register($request->user(), $tournament, $data);
        return redirect()->route('captain.payments')->with('success', 'Tim terdaftar. Selesaikan pembayaran dalam satu jam.');
    }

    public function proof(Request $request, Registration $registration): RedirectResponse
    {
        abort_unless($registration->team()->where('captain_id', $request->user()->id)->exists(), 404);
        app(RegistrationWorkflow::class)->syncRegistrationWindows();
        app(RegistrationWorkflow::class)->expireDue();
        $data = $request->validate(['proof' => ['required','image','mimes:jpg,jpeg,png,webp','max:5120']]);
        $path = null;
        try {
        DB::transaction(function () use ($registration, $request, $data, &$path) {
            $reg = Registration::whereKey($registration->id)->lockForUpdate()->firstOrFail();
            if ($reg->status !== 'unpaid' || ! $reg->expires_at || $reg->expires_at->lte(now())) abort(422, 'Batas waktu pembayaran telah berakhir.');
            $path = $data['proof']->store('payment-proofs', 'local');
            $reg->update(['proof_path' => $path, 'status' => 'pending', 'expires_at' => null]);
            RegistrationLog::create(['registration_id'=>$reg->id,'user_id'=>$request->user()->id,'old_status'=>'unpaid','new_status'=>'pending','note'=>'Bukti pembayaran diunggah']);
            $reg->tournament->organizer->notify(new TournamentUpdateNotification('proof_uploaded', $reg));
            return $reg;
        });
        } catch (Throwable $exception) {
            if ($path && ! Registration::where('proof_path',$path)->exists()) Storage::disk('local')->delete($path);
            throw $exception;
        }
        return back()->with('success', 'Bukti pembayaran berhasil dikirim untuk diverifikasi.');
    }

    public function checkExpiry(Request $request, Registration $registration, RegistrationWorkflow $workflow): RedirectResponse
    {
        abort_unless($registration->team()->where('captain_id', $request->user()->id)->exists(), 404);
        $workflow->syncRegistrationWindows();
        $workflow->expireDue();
        return back();
    }

}
