<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Tournament;
use App\Models\User;
use App\Services\RegistrationWorkflow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TournamentStatusSeparationTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;
    private User $captain;
    private Game $game;
    private Tournament $tournament;

    protected function setUp(): void
    {
        parent::setUp();
        $this->organizer = User::create(['name'=>'Status Organizer','email'=>'status-organizer@example.test','password'=>'password','role'=>'organizer']);
        $this->captain = User::create(['name'=>'Status Captain','email'=>'status-captain@example.test','password'=>'password','role'=>'captain']);
        $this->game = Game::create(['name'=>'Valorant','slug'=>'status-valorant','scoring_type'=>'bracket','team_size'=>5]);
        $this->tournament = Tournament::create([
            'organizer_id'=>$this->organizer->id,'game_id'=>$this->game->id,'title'=>'Status Cup','slug'=>'status-cup',
            'description'=>'Status independence','entry_fee'=>0,'prize_pool'=>0,'max_slots'=>4,'remaining_slots'=>4,
            'start_date'=>now()->addDays(3),'status'=>'upcoming','registration_status'=>'open',
            'closed_by_capacity'=>false,'closed_by_schedule'=>false,'core_players_per_team'=>5,'max_substitutes_per_team'=>0,
            'open_registration_at'=>now()->subDay(),'close_registration_at'=>now()->addDays(2),
        ]);
    }

    private function payload(array $changes = []): array
    {
        return array_merge([
            'title'=>$this->tournament->title,'game_id'=>$this->game->id,'description'=>'Status independence',
            'entry_fee'=>0,'prize_pool'=>0,'max_slots'=>4,'core_players_per_team'=>5,'max_substitutes_per_team'=>0,
            'start_date'=>now()->addDays(3)->format('Y-m-d H:i:s'),
            'open_registration_at'=>now()->subDay()->format('Y-m-d H:i:s'),
            'close_registration_at'=>now()->addDays(2)->format('Y-m-d H:i:s'),
            'status'=>'upcoming','registration_status'=>'open','payment_notes'=>'',
        ], $changes);
    }

    public function test_open_registration_accepts_a_valid_registration_and_keeps_competition_upcoming(): void
    {
        $registration = app(RegistrationWorkflow::class)->register($this->captain, $this->tournament, [
            'name'=>'Status Team','tag'=>'ST','contact_phone'=>'08123456789','roster'=>'Player One',
        ]);

        $this->assertSame('unpaid', $registration->status);
        $this->assertSame('upcoming', $this->tournament->fresh()->status);
        $this->assertSame('open', $this->tournament->fresh()->registration_status);
    }

    public function test_closed_registration_is_rejected_by_backend_without_changing_competition_status(): void
    {
        $this->tournament->update(['registration_status'=>'closed']);
        try {
            app(RegistrationWorkflow::class)->register($this->captain, $this->tournament, [
                'name'=>'Status Team','tag'=>'ST','contact_phone'=>'08123456789','roster'=>'Player One',
            ]);
            $this->fail('Pendaftaran baru semestinya ditolak saat registration_status closed.');
        } catch (\Illuminate\Validation\ValidationException $exception) {
            $this->assertArrayHasKey('tournament', $exception->errors());
        }

        $this->assertSame('upcoming', $this->tournament->fresh()->status);
        $this->assertSame('closed', $this->tournament->fresh()->registration_status);
        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_organizer_can_change_each_status_independently_and_ongoing_requires_reached_start(): void
    {
        $closedRegistration = $this->payload(['registration_status'=>'closed']);
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament), $closedRegistration)->assertRedirect();
        $this->assertSame('upcoming', $this->tournament->fresh()->status);
        $this->assertSame('closed', $this->tournament->fresh()->registration_status);

        $futureOngoing = $this->payload(['status'=>'ongoing','registration_status'=>'open']);
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament), $futureOngoing)->assertSessionHasErrors('status');

        $pastStart = now()->subMinute()->format('Y-m-d H:i:s');
        $ongoingOpenRegistration = $this->payload([
            'status'=>'ongoing','registration_status'=>'open','start_date'=>$pastStart,
        ]);
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament), $ongoingOpenRegistration)->assertRedirect();
        $this->assertSame('ongoing', $this->tournament->fresh()->status);
        $this->assertSame('open', $this->tournament->fresh()->registration_status);
    }

    public function test_public_detail_displays_both_statuses(): void
    {
        $this->tournament->update(['registration_status'=>'closed']);
        $this->get(route('tournaments.show',$this->tournament->slug))
            ->assertOk()->assertSee('Kompetisi: Upcoming')->assertSee('Pendaftaran: Closed');
    }
}
