<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Registration;
use App\Models\RegistrationLog;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OrganizerTournamentStatusTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;
    private Game $game;
    private Tournament $tournament;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->organizer = User::create(['name'=>'Stage Six Organizer','email'=>'stage6-organizer@example.test','password'=>'password','role'=>'organizer']);
        $this->game = Game::create(['name'=>'Valorant','slug'=>'stage6-valorant','scoring_type'=>'bracket','team_size'=>5]);
        $this->tournament = Tournament::create([
            'organizer_id'=>$this->organizer->id,'game_id'=>$this->game->id,'title'=>'Stage Six Cup','slug'=>'stage-six-cup',
            'description'=>'Status transition test','entry_fee'=>100,'prize_pool'=>1000,'max_slots'=>4,'remaining_slots'=>3,
            'start_date'=>now()->addDay(),'status'=>'open','closed_by_capacity'=>false,'closed_by_schedule'=>false,
            'core_players_per_team'=>5,'max_substitutes_per_team'=>2,
            'open_registration_at'=>now()->subDay(),'close_registration_at'=>now()->addDays(2),
        ]);
    }

    private function updatePayload(string $startDate, string $status): array
    {
        return [
            'title'=>$this->tournament->title,'game_id'=>$this->game->id,'description'=>'Status transition test',
            'entry_fee'=>100,'prize_pool'=>1000,'max_slots'=>4,'core_players_per_team'=>5,'max_substitutes_per_team'=>2,
            'start_date'=>$startDate,'open_registration_at'=>now()->subDay()->format('Y-m-d H:i:s'),
            'close_registration_at'=>now()->addDays(2)->format('Y-m-d H:i:s'),'status'=>$status,'payment_notes'=>'',
        ];
    }

    public function test_organizer_cannot_set_ongoing_before_start_and_direct_update_is_rejected(): void
    {
        $originalStart = $this->tournament->fresh()->start_date->startOfSecond();
        $start = now()->addHour()->startOfSecond();
        $payload = $this->updatePayload($start->format('Y-m-d H:i:s'), 'ongoing');

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),$payload)
            ->assertSessionHasErrors('status');

        $this->assertSame('upcoming',$this->tournament->fresh()->status);
        $this->assertEquals($originalStart,$this->tournament->fresh()->start_date->startOfSecond());
    }

    public function test_organizer_can_set_ongoing_exactly_at_start_time(): void
    {
        $start = now()->addHour()->startOfSecond();
        $this->tournament->update(['start_date'=>$start]);
        $this->travelTo($start);

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),
            $this->updatePayload($start->format('Y-m-d H:i:s'),'ongoing'))->assertRedirect();

        $this->assertSame('ongoing',$this->tournament->fresh()->status);
    }

    public function test_organizer_can_set_ongoing_after_start_time(): void
    {
        $start = now()->subMinute()->startOfSecond();
        $this->tournament->update(['start_date'=>$start]);
        $this->travelTo($start->copy()->addMinute());

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),
            $this->updatePayload($start->format('Y-m-d H:i:s'),'ongoing'))->assertRedirect();

        $this->assertSame('ongoing',$this->tournament->fresh()->status);
    }

    public function test_rescheduling_ongoing_tournament_to_future_reopens_only_tournament_status_and_preserves_registration_history(): void
    {
        $captain = User::create(['name'=>'Stage Six Captain','email'=>'stage6-captain@example.test','password'=>'password','role'=>'captain']);
        $team = Team::create([
            'captain_id'=>$captain->id,'tournament_id'=>$this->tournament->id,'name'=>'Stage Six Team','tag'=>'S6',
            'contact_phone'=>'08123456789','roster'=>'Player One',
        ]);
        $verifiedAt = now()->subHours(2)->startOfSecond();
        $registration = Registration::create([
            'team_id'=>$team->id,'tournament_id'=>$this->tournament->id,'invoice_code'=>'S6-PENDING-001',
            'amount_paid'=>100,'status'=>'pending','verified_at'=>$verifiedAt,
        ]);
        $log = RegistrationLog::create([
            'registration_id'=>$registration->id,'user_id'=>$captain->id,'old_status'=>'unpaid','new_status'=>'pending','note'=>'Audit history row',
        ]);
        $oldStart = now()->subHour()->startOfSecond();
        $this->tournament->update(['start_date'=>$oldStart,'status'=>'ongoing']);
        $newStart = now()->addDays(3)->startOfSecond();

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),
            $this->updatePayload($newStart->format('Y-m-d H:i:s'),'upcoming'))->assertRedirect();

        $this->assertSame('upcoming',$this->tournament->fresh()->status);
        $this->assertSame('open',$this->tournament->fresh()->registration_status);
        $this->assertEquals($newStart,$this->tournament->fresh()->start_date->startOfSecond());
        $this->assertSame(3,$this->tournament->fresh()->remaining_slots);
        $this->assertSame('pending',$registration->fresh()->status);
        $this->assertEquals($verifiedAt,$registration->fresh()->verified_at);
        $this->assertSame($log->id,$registration->fresh()->logs()->sole()->id);
        $this->assertSame(0,$captain->notifications()->count());
        Notification::assertNothingSent();
    }

    public function test_rescheduled_future_tournament_cannot_be_directly_marked_ongoing(): void
    {
        $oldStart = now()->subHour()->startOfSecond();
        $this->tournament->update(['start_date'=>$oldStart,'status'=>'open']);
        $newStart = now()->addDays(3)->startOfSecond();

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),
            $this->updatePayload($newStart->format('Y-m-d H:i:s'),'ongoing'))->assertSessionHasErrors('status');

        $this->assertSame('upcoming',$this->tournament->fresh()->status);
        $this->assertEquals($oldStart,$this->tournament->fresh()->start_date->startOfSecond());
    }
}
