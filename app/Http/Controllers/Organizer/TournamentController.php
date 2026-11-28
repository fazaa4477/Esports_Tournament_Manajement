<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class TournamentController extends Controller
{
    private function owned(Request $request, int $id): Tournament
    {
        return Tournament::where('organizer_id', $request->user()->id)->findOrFail($id);
    }

    public function create(): View { return view('organizer.tournament-form', ['tournament'=>new Tournament, 'games'=>Game::orderBy('name')->get()]); }
    public function show(Request $request, int $id): View { return view('organizer.tournament-show', ['tournament'=>$this->owned($request,$id)->load(['game','teams.captain','teams.players','teams.registration'])]); }
    public function edit(Request $request, int $id): View { return view('organizer.tournament-form', ['tournament'=>$this->owned($request,$id), 'games'=>Game::orderBy('name')->get()]); }

    public function store(Request $request): RedirectResponse
    {
        $data=$this->validated($request, false);
        $data['organizer_id']=$request->user()->id; $data['slug']=$this->slug($data['title']);
        $data['remaining_slots']=$data['max_slots'];
        $data['closed_by_capacity']=false; $data['closed_by_schedule']=false;
        if ($data['status']==='open' && (now()->lt($data['open_registration_at']) || now()->gte($data['close_registration_at']))) { $data['status']='closed'; $data['closed_by_schedule']=true; }
        unset($data['manual_close']);
        foreach(['poster'=>'poster_path','qris'=>'qris_path'] as $input=>$field) if($request->hasFile($input)) $data[$field]=$request->file($input)->store('tournaments',$input==='poster'?'public':'local');
        unset($data['poster'],$data['qris']);
        $t=Tournament::create($data);
        return redirect()->route('organizer.tournaments.show',$t->id)->with('success','Turnamen berhasil dibuat.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->owned($request,$id);
        $data=$this->validated($request, true);
        $manualClose=(bool)($data['manual_close']??false);
        unset($data['manual_close']);
        foreach(['poster'=>'poster_path','qris'=>'qris_path'] as $input=>$field) if($request->hasFile($input)) $data[$field]=$request->file($input)->store('tournaments',$input==='poster'?'public':'local');
        unset($data['poster'],$data['qris']);
        $t=DB::transaction(function () use ($request,$id,$data,$manualClose) {
            $t=$this->owned($request,$id);
            $t=Tournament::whereKey($t->id)->lockForUpdate()->firstOrFail();
            $reserved=$t->max_slots-$t->remaining_slots;
            if($data['max_slots']<$reserved) throw \Illuminate\Validation\ValidationException::withMessages(['max_slots'=>'Maksimal slot tidak boleh kurang dari slot yang sudah terisi atau dicadangkan.']);
            $data['remaining_slots']=$data['max_slots']-$reserved;
            $withinWindow=now()->gte($data['open_registration_at']) && now()->lt($data['close_registration_at']);
            $sameClosedStatus=$t->status===Tournament::STATUS_CLOSED && $data['status']===Tournament::STATUS_CLOSED;
            $wasManualClosed=$sameClosedStatus && ! $t->closed_by_capacity && ! $t->closed_by_schedule && ! $manualClose;

            if (in_array($data['status'],[Tournament::STATUS_ONGOING,Tournament::STATUS_FINISHED],true)) {
                $data['closed_by_capacity']=false; $data['closed_by_schedule']=false;
            } elseif ($wasManualClosed || ($data['status']===Tournament::STATUS_CLOSED && $manualClose)) {
                $data['status']=Tournament::STATUS_CLOSED;
                $data['closed_by_capacity']=false; $data['closed_by_schedule']=false;
            } elseif (! $withinWindow) {
                $data['status']=Tournament::STATUS_CLOSED;
                $data['closed_by_capacity']=$data['remaining_slots']===0 && $t->closed_by_capacity;
                $data['closed_by_schedule']=true;
            } elseif ($data['remaining_slots']===0) {
                $data['status']='closed';
                $data['closed_by_capacity']=true;
                $data['closed_by_schedule']=false;
            } elseif ($t->closed_by_schedule || $t->closed_by_capacity || $data['status']===Tournament::STATUS_OPEN) {
                $data['status']=Tournament::STATUS_OPEN;
                $data['closed_by_capacity']=false; $data['closed_by_schedule']=false;
            } else {
                $data['status']=Tournament::STATUS_CLOSED;
                $data['closed_by_capacity']=false; $data['closed_by_schedule']=false;
            }
            $t->update($data);
            return $t;
        });
        return redirect()->route('organizer.tournaments.show',$t->id)->with('success','Turnamen diperbarui.');
    }

    public function destroy(Request $request,int $id): RedirectResponse
    {
        $deleted=DB::transaction(function () use ($request,$id): bool {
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

            if ($hasActivity) return false;

            $t->delete();
            return true;
        });

        if (! $deleted) {
            return back()->withErrors(['tournament'=>'Turnamen tidak dapat dihapus karena sudah memiliki riwayat pendaftaran atau aktivitas peserta. Silakan tutup atau batalkan turnamen jika diperlukan.']);
        }

        return redirect()->route('organizer.tournaments')->with('success','Turnamen dihapus.');
    }

    private function validated(Request $request, bool $editing): array
    {
        return $request->validate([
            'title'=>['required','string','max:255'], 'game_id'=>['required','exists:games,id'],
            'description'=>['required','string','max:10000'],'entry_fee'=>['required','numeric','min:0'], 'prize_pool'=>['required','numeric','min:0'],
            'max_slots'=>['required','integer','min:1','max:10000'],'core_players_per_team'=>['required','integer','min:1','max:100'],
            'max_substitutes_per_team'=>['required','integer','min:0','max:100'],
            'start_date'=>['required','date','after:now'], 'open_registration_at'=>['required','date','before:close_registration_at'],
            'close_registration_at'=>['required','date','after:open_registration_at'],
            'manual_close'=>['sometimes','boolean'],
            'status'=>['required',Rule::in(['open','closed','ongoing','finished'])], 'payment_notes'=>['nullable','string','max:5000'],
            'poster'=>[$editing?'nullable':'required','image','mimes:jpg,jpeg,png,webp','max:5120'],
            'qris'=>[$editing?'nullable':'required','image','mimes:jpg,jpeg,png,webp','max:5120'],
        ]);
    }
    private function slug(string $title): string { $base=Str::slug($title); $slug=$base; $i=2; while(Tournament::where('slug',$slug)->exists()) $slug=$base.'-'.$i++; return $slug; }
}
