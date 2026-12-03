<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Registration;
use App\Models\Tournament;
use App\Services\PointsScoring;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class TournamentController extends Controller
{
    private function owned(Request $request, int $id): Tournament
    {
        return Tournament::where('organizer_id', $request->user()->id)->findOrFail($id);
    }

    public function create(): View { return view('organizer.tournament-form', ['tournament'=>new Tournament, 'games'=>Game::orderBy('name')->get(), 'canFinish'=>false]); }
    public function show(Request $request, int $id): View { return view('organizer.tournament-show', ['tournament'=>$this->owned($request,$id)->load(['game','teams.captain','teams.players','teams.registration'])]); }
    public function edit(Request $request, int $id, PointsScoring $scoring): View
    {
        $tournament = $this->owned($request, $id);
        $tournament->load('game', 'scoringConfig');
        $canFinish = $tournament->game?->isPoints()
            ? $scoring->pointsTournamentCanFinish($tournament)
            : ($tournament->matches()->exists()
                && ! $tournament->matches()->where('status', '!=', \App\Models\MatchModel::STATUS_COMPLETED)->exists());

        return view('organizer.tournament-form', ['tournament'=>$tournament, 'games'=>Game::orderBy('name')->get(), 'canFinish'=>$canFinish]);
    }

    public function store(Request $request, PointsScoring $scoring): RedirectResponse
    {
        $data=$this->validated($request, false);
        if ($data['status'] === Tournament::STATUS_ONGOING && now()->lt($data['start_date'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'Status ongoing hanya dapat dipilih saat waktu mulai turnamen telah tercapai.']);
        }
        if ($data['status'] === Tournament::STATUS_UPCOMING && now()->gte($data['start_date'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'Status upcoming hanya dapat dipilih sebelum waktu mulai turnamen.']);
        }
        if ($data['status'] === Tournament::STATUS_FINISHED) {
            throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'Turnamen belum memiliki pertandingan selesai dan tidak dapat ditandai finished.']);
        }
        unset($data['manual_close']);
        $data['organizer_id']=$request->user()->id; $data['slug']=$this->slug($data['title']);
        $data['remaining_slots']=$data['max_slots'];
        $data['closed_by_capacity']=false;
        $data['closed_by_schedule']=false;
        if ($data['registration_status'] === Tournament::REGISTRATION_OPEN && now()->lt($data['open_registration_at'])) {
            $data['registration_status']=Tournament::REGISTRATION_CLOSED;
            $data['closed_by_schedule']=true;
        } elseif ($data['registration_status'] === Tournament::REGISTRATION_OPEN && now()->gte($data['close_registration_at'])) {
            $data['registration_status']=Tournament::REGISTRATION_CLOSED;
            $data['closed_by_schedule']=true;
        }
        $uploadedMedia = [];
        try {
            $t = DB::transaction(function () use ($request, $data, &$uploadedMedia, $scoring) {
                foreach (['poster'=>'poster_path','qris'=>'qris_path'] as $input=>$field) {
                    if (! $request->hasFile($input)) continue;
                    $disk = $input === 'poster' ? 'public' : 'local';
                    $path = $request->file($input)->store('tournaments', $disk);
                    if (! is_string($path) || $path === '') throw new \RuntimeException('File media turnamen gagal disimpan.');
                    $uploadedMedia[] = ['disk'=>$disk, 'path'=>$path];
                    $data[$field] = $path;
                }
                unset($data['poster'], $data['qris']);

                $tournament = Tournament::create($data);
                $tournament->load('game');
                if ($tournament->game?->isPoints()) {
                    $scoring->ensureConfiguration($tournament);
                }

                return $tournament;
            });
        } catch (Throwable $exception) {
            $this->deleteUnreferencedMedia($uploadedMedia);
            throw $exception;
        }

        return redirect()->route('organizer.tournaments.show',$t->id)->with('success','Turnamen berhasil dibuat.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->owned($request,$id);
        $data=$this->validated($request, true);
        $manualClose=(bool)($data['manual_close']??false);
        unset($data['manual_close']);
        $uploadedMedia = [];
        try {
            [$t, $verificationReopened, $replacedMedia]=DB::transaction(function () use ($request,$id,$data,$manualClose,&$uploadedMedia) {
            $t=$this->owned($request,$id);
            $t=Tournament::whereKey($t->id)->lockForUpdate()->firstOrFail();
            if ((int) $data['game_id'] !== (int) $t->game_id
                && ($t->scoringConfig()->whereNotNull('locked_at')->exists() || $t->roundScores()->exists())) {
                throw \Illuminate\Validation\ValidationException::withMessages(['game_id'=>'Game tidak dapat diganti setelah konfigurasi scoring dikunci atau hasil ronde tersimpan.']);
            }
            $reserved=$t->max_slots-$t->remaining_slots;
            if($data['max_slots']<$reserved) throw \Illuminate\Validation\ValidationException::withMessages(['max_slots'=>'Maksimal slot tidak boleh kurang dari slot yang sudah terisi atau dicadangkan.']);
            if ($t->status === Tournament::STATUS_FINISHED && $data['status'] !== Tournament::STATUS_FINISHED) {
                throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'Turnamen yang sudah selesai tidak dapat dibuka kembali melalui perubahan status biasa.']);
            }
            if ($data['status'] === Tournament::STATUS_FINISHED && $t->status !== Tournament::STATUS_FINISHED) {
                $matches = $t->matches()->lockForUpdate()->get(['id', 'status']);
                $t->loadMissing(['game', 'scoringConfig']);
                if ($t->game?->isPoints()) {
                    app(PointsScoring::class)->assertPointsTournamentCanFinish($t);
                } elseif ($matches->isEmpty() || $matches->contains(fn ($match) => $match->status !== \App\Models\MatchModel::STATUS_COMPLETED)) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'Turnamen hanya dapat ditandai finished setelah seluruh pertandingan selesai.']);
                }
            }
            $previousStartDate = $t->start_date;
            $previouslyStarted = $previousStartDate && now()->greaterThanOrEqualTo($previousStartDate);
            $requestedStartDate = \Illuminate\Support\Carbon::parse($data['start_date']);
            $rescheduledOngoingTournament = $t->status === Tournament::STATUS_ONGOING
                && $previousStartDate
                && ! $requestedStartDate->equalTo($previousStartDate)
                && now()->lt($requestedStartDate);

            if ($data['status'] === Tournament::STATUS_ONGOING && now()->lt($requestedStartDate)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'Status ongoing hanya dapat dipilih saat waktu mulai turnamen telah tercapai.']);
            }

            if ($data['status'] === Tournament::STATUS_UPCOMING && now()->greaterThanOrEqualTo($requestedStartDate)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['start_date'=>'Status upcoming memerlukan jadwal mulai di masa mendatang.']);
            }

            $data['remaining_slots']=$data['max_slots']-$reserved;
            $withinWindow=now()->gte($data['open_registration_at']) && now()->lt($data['close_registration_at']);
            $registrationStatus = $data['registration_status'];
            if ($registrationStatus === Tournament::REGISTRATION_CLOSED) {
                if ($manualClose || $t->registration_status !== Tournament::REGISTRATION_CLOSED
                    || (! $t->closed_by_capacity && ! $t->closed_by_schedule)) {
                    $data['closed_by_capacity']=false;
                    $data['closed_by_schedule']=false;
                } else {
                    $data['closed_by_capacity']=$t->closed_by_capacity;
                    $data['closed_by_schedule']=$t->closed_by_schedule;
                }
            } elseif (! $withinWindow) {
                $data['registration_status']=Tournament::REGISTRATION_CLOSED;
                $data['closed_by_schedule']=true;
            } elseif ($data['remaining_slots'] < 1) {
                $data['registration_status']=Tournament::REGISTRATION_CLOSED;
                $data['closed_by_capacity']=true;
            } else {
                $data['closed_by_capacity']=false;
                $data['closed_by_schedule']=false;
            }

            if ($rescheduledOngoingTournament && $data['status'] === Tournament::STATUS_ONGOING) {
                throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'Set kompetisi menjadi upcoming setelah jadwal dipindahkan ke waktu mendatang.']);
            }

            $replacedMedia = [];
            foreach (['poster'=>'poster_path','qris'=>'qris_path'] as $input=>$field) {
                if (! $request->hasFile($input)) continue;
                $disk = $input === 'poster' ? 'public' : 'local';
                $oldPath = $t->{$field};
                $path = $request->file($input)->store('tournaments', $disk);
                if (! is_string($path) || $path === '') throw new \RuntimeException('File media turnamen gagal disimpan.');
                $uploadedMedia[] = ['disk'=>$disk, 'path'=>$path];
                $data[$field] = $path;
                if ($oldPath) $replacedMedia[] = ['disk'=>$disk, 'path'=>$oldPath];
            }
            unset($data['poster'], $data['qris']);
            $t->update($data);
            $verificationReopened = $previouslyStarted
                && $t->status === Tournament::STATUS_UPCOMING
                && $t->start_date
                && now()->lt($t->start_date);
            return [$t, $verificationReopened, $replacedMedia];
            });
        } catch (Throwable $exception) {
            $this->deleteUnreferencedMedia($uploadedMedia);
            throw $exception;
        }

        $this->deleteUnreferencedMedia($replacedMedia);
        $redirect=redirect()->route('organizer.tournaments.show',$t->id)->with('success','Turnamen diperbarui.');
        return $verificationReopened
            ? $redirect->with('verification_reopened', true)
            : $redirect;
    }

    public function destroy(Request $request,int $id): RedirectResponse
    {
        [$deleted, $mediaToDelete]=DB::transaction(function () use ($request,$id): array {
            $t=Tournament::where('organizer_id',$request->user()->id)
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Tournament is the serialization point also used by registration flows.
            // Never let cascading foreign keys erase participant or competition history.
            $hasActivity=$t->registrations()->exists()
                || $t->teams()->exists()
                || $t->matches()->exists()
                || $t->roundScores()->exists()
                || $t->announcements()->exists()
                || DB::table('registration_logs')
                    ->join('registrations','registrations.id','=','registration_logs.registration_id')
                    ->where('registrations.tournament_id',$t->id)
                    ->exists()
                || DB::table('notifications')
                    ->where('data->tournament_id',(string)$t->id)
                    ->orWhere('data->tournament',$t->title)
                    ->exists();

            if ($hasActivity) return [false, []];

            $mediaToDelete = array_values(array_filter([
                $t->poster_path ? ['disk'=>'public','path'=>$t->poster_path] : null,
                $t->qris_path ? ['disk'=>'local','path'=>$t->qris_path] : null,
            ]));
            $t->delete();
            return [true, $mediaToDelete];
        });

        if (! $deleted) {
            return back()->withErrors(['tournament'=>'Turnamen tidak dapat dihapus karena sudah memiliki riwayat pendaftaran atau aktivitas peserta. Anda dapat menutup pendaftaran melalui pengelolaan turnamen.']);
        }

        $this->deleteUnreferencedMedia($mediaToDelete);
        return redirect()->route('organizer.tournaments')->with('success','Turnamen dihapus.');
    }

    /** Remove only safe relative media paths that no database record still references. */
    private function deleteUnreferencedMedia(array $media): void
    {
        foreach ($media as $file) {
            $path = $file['path'] ?? null;
            $diskName = $file['disk'] ?? null;
            if (! is_string($path) || ! $this->isSafeMediaPath($path) || ! in_array($diskName, ['public', 'local'], true)) continue;

            $referenced = Tournament::where('poster_path', $path)
                ->orWhere('qris_path', $path)
                ->exists()
                || Registration::where('proof_path', $path)->exists();

            if (! $referenced) Storage::disk($diskName)->delete($path);
        }
    }

    private function isSafeMediaPath(string $path): bool
    {
        if ($path === '' || preg_match('/^[A-Za-z]:/', $path) || preg_match('/[\x00-\x1F\x7F]/', $path)
            || str_contains($path, '\\') || str_starts_with($path, '/') || str_starts_with($path, '//')) return false;

        $segments = explode('/', $path);
        return ! in_array('..', $segments, true) && ! in_array('.', $segments, true) && ! in_array('', $segments, true);
    }

    public function reopen(Request $request, int $id): RedirectResponse
    {
        DB::transaction(function () use ($request, $id) {
            $tournament = Tournament::where('organizer_id', $request->user()->id)
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();
            abort_unless($tournament->status === Tournament::STATUS_FINISHED, 422, 'Hanya turnamen finished yang dapat dibuka kembali.');

            $tournament->update(['status'=>Tournament::STATUS_ONGOING]);
        });

        return redirect()->route('organizer.tournaments.show', $id)->with('success','Turnamen dibuka kembali dengan status ongoing.');
    }

    private function validated(Request $request, bool $editing): array
    {
        if (! $request->exists('registration_status')) {
            $legacyStatus = $request->input('status');
            if (in_array($legacyStatus, ['open', 'closed'], true)) {
                $request->merge(['status'=>Tournament::STATUS_UPCOMING, 'registration_status'=>$legacyStatus]);
            } else {
                $registrationStatus = Tournament::REGISTRATION_CLOSED;
                if ($editing && $request->route('id')) {
                    $registrationStatus = $this->owned($request, (int) $request->route('id'))->registration_status
                        ?? Tournament::REGISTRATION_CLOSED;
                }
                $request->merge(['registration_status'=>$registrationStatus]);
            }
        }

        return $request->validate([
            'title'=>['required','string','max:255'], 'game_id'=>['required','exists:games,id'],
            'description'=>['required','string','max:10000'],'entry_fee'=>['required','numeric','min:0'], 'prize_pool'=>['required','numeric','min:0'],
            'max_slots'=>['required','integer','min:1','max:10000'],'core_players_per_team'=>['required','integer','min:1','max:100'],
            'max_substitutes_per_team'=>['required','integer','min:0','max:100'],
            'start_date'=>$editing?['required','date']:['required','date','after:now'], 'open_registration_at'=>['required','date','before:close_registration_at'],
            'close_registration_at'=>['required','date','after:open_registration_at'],
            'status'=>['required',Rule::in(['upcoming','ongoing','finished'])],
            'registration_status'=>['required',Rule::in(['open','closed'])], 'manual_close'=>['sometimes','boolean'], 'payment_notes'=>['nullable','string','max:5000'],
            'poster'=>[$editing?'nullable':'required','image','mimes:jpg,jpeg,png,webp','max:5120'],
            'qris'=>[$editing?'nullable':'required','image','mimes:jpg,jpeg,png,webp','max:5120'],
        ]);
    }
    private function slug(string $title): string { $base=Str::slug($title); $slug=$base; $i=2; while(Tournament::where('slug',$slug)->exists()) $slug=$base.'-'.$i++; return $slug; }
}
