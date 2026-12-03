<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OrganizerDashboardKpiTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;
    private User $otherOrganizer;
    private Game $game;
    private int $captainNumber = 0;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->organizer = User::create(['name'=>'KPI Organizer','email'=>'kpi-organizer@example.test','password'=>'password','role'=>'organizer']);
        $this->otherOrganizer = User::create(['name'=>'Other KPI Organizer','email'=>'other-kpi-organizer@example.test','password'=>'password','role'=>'organizer']);
        $this->game = Game::create(['name'=>'Valorant','slug'=>'kpi-valorant','scoring_type'=>'bracket','team_size'=>5]);
    }

    private function tournament(User $owner, string $slug, string $status, $startDate, array $overrides = []): Tournament
    {
        return Tournament::create(array_merge([
            'organizer_id'=>$owner->id,'game_id'=>$this->game->id,'title'=>str_replace('-', ' ', ucwords($slug, '-')),
            'slug'=>$slug,'description'=>'KPI test tournament','entry_fee'=>100,'prize_pool'=>1000,
            'max_slots'=>10,'remaining_slots'=>10,'start_date'=>$startDate,'status'=>$status,
            'closed_by_capacity'=>false,'closed_by_schedule'=>false,'core_players_per_team'=>5,'max_substitutes_per_team'=>2,
            'open_registration_at'=>now()->subDay(),'close_registration_at'=>now()->addDay(),
        ], $overrides));
    }

    private function registration(Tournament $tournament, string $status, string $invoice): Registration
    {
        $number = ++$this->captainNumber;
        $captain = User::create([
            'name'=>'KPI Captain '.$number,'email'=>'kpi-captain-'.$number.'@example.test','password'=>'password','role'=>'captain',
        ]);
        $team = Team::create([
            'captain_id'=>$captain->id,'tournament_id'=>$tournament->id,'name'=>'KPI Team '.$number,
            'tag'=>'K'.$number,'contact_phone'=>'08123456789','roster'=>'Player One',
        ]);

        return Registration::create([
            'team_id'=>$team->id,'tournament_id'=>$tournament->id,'invoice_code'=>$invoice,
            'amount_paid'=>100,'status'=>$status,'verified_at'=>$status === 'verified' ? now()->subHour() : null,
        ]);
    }

    private function assertKpi($response, string $label, int $value): void
    {
        $pattern = '/'.preg_quote($label, '/').'<\/span>\s*<span[^>]*>\s*'.preg_quote((string) $value, '/').'\s*<\/span>/s';
        $this->assertMatchesRegularExpression($pattern, $response->getContent());
    }

    public function test_pending_payment_kpi_counts_only_pending_verifications_currently_allowed_for_owner(): void
    {
        $start = now()->startOfSecond();
        $this->travelTo($start);
        $open = $this->tournament($this->organizer,'kpi-open-future','open',now()->addDay());
        $capacityClosed = $this->tournament($this->organizer,'kpi-capacity-future','closed',now()->addDay(),['closed_by_capacity'=>true]);
        $manualClosed = $this->tournament($this->organizer,'kpi-manual-future','closed',now()->addDay());
        $past = $this->tournament($this->organizer,'kpi-ongoing-past','ongoing',now()->subSecond());
        $atStart = $this->tournament($this->organizer,'kpi-open-at-start','open',$start);
        $foreign = $this->tournament($this->otherOrganizer,'kpi-foreign-future','open',now()->addDay());

        $this->registration($open,'pending','KPI-OPEN-PENDING');
        $this->registration($capacityClosed,'pending','KPI-CAPACITY-PENDING');
        $this->registration($manualClosed,'pending','KPI-MANUAL-PENDING');
        $this->registration($past,'pending','KPI-PAST-PENDING');
        $this->registration($atStart,'pending','KPI-AT-START-PENDING');
        $this->registration($foreign,'pending','KPI-FOREIGN-PENDING');

        $response = $this->actingAs($this->organizer)->get(route('organizer.dashboard'))->assertOk();
        $this->assertKpi($response,'Pending Invoice',3);
        $response->assertSee('KPI-OPEN-PENDING')->assertSee('KPI-CAPACITY-PENDING')->assertSee('KPI-MANUAL-PENDING')->assertDontSee('KPI-FOREIGN-PENDING');
    }

    public function test_other_dashboard_kpis_keep_their_defined_status_and_ownership_scopes(): void
    {
        $open = $this->tournament($this->organizer,'kpi-metrics-open','open',now()->addDay());
        $ongoing = $this->tournament($this->organizer,'kpi-metrics-ongoing','ongoing',now()->subHour());
        $closed = $this->tournament($this->organizer,'kpi-metrics-closed','closed',now()->addDay());
        $finished = $this->tournament($this->organizer,'kpi-metrics-finished','finished',now()->subDay());
        $foreign = $this->tournament($this->otherOrganizer,'kpi-metrics-foreign','open',now()->addDay());
        $ongoingOpenRegistration = $this->tournament($this->organizer,'kpi-metrics-ongoing-open','ongoing',now()->subHour(),[
            'registration_status'=>'open',
        ]);
        $finishedOpenRegistration = $this->tournament($this->organizer,'kpi-metrics-finished-open','finished',now()->subDay(),[
            'registration_status'=>'open',
        ]);
        $foreignOngoing = $this->tournament($this->otherOrganizer,'kpi-metrics-foreign-ongoing','ongoing',now()->subHour());

        $this->registration($open,'verified','KPI-OWN-VERIFIED-OPEN');
        $this->registration($finished,'verified','KPI-OWN-VERIFIED-FINISHED');
        $this->registration($foreign,'verified','KPI-FOREIGN-VERIFIED');
        $this->registration($closed,'expired','KPI-OWN-EXPIRED');

        $response = $this->actingAs($this->organizer)->get(route('organizer.dashboard'))->assertOk();
        $this->assertKpi($response,'Total Turnamen',6);
        $this->assertKpi($response,'Turnamen Aktif',3);
        $this->assertKpi($response,'Pending Invoice',0);
        $this->assertKpi($response,'Tim Terverifikasi',2);
        $response->assertSee('Kpi Metrics Open')->assertSee('Kpi Metrics Ongoing')
            ->assertSee('KPI-OWN-VERIFIED-FINISHED')->assertDontSee('Kpi Metrics Foreign')->assertDontSee('KPI-FOREIGN-VERIFIED');
    }

    public function test_approve_and_reject_remove_items_from_pending_payment_kpi(): void
    {
        $tournament = $this->tournament($this->organizer,'kpi-status-transitions','open',now()->addDay(),[
            'max_slots'=>10,'remaining_slots'=>8,
        ]);
        $approved = $this->registration($tournament,'pending','KPI-TO-APPROVE');
        $rejected = $this->registration($tournament,'pending','KPI-TO-REJECT');

        $response = $this->actingAs($this->organizer)->get(route('organizer.dashboard'))->assertOk();
        $this->assertKpi($response,'Pending Invoice',2);

        $this->actingAs($this->organizer)->post(route('organizer.registrations.approve',$approved))->assertRedirect();
        $response = $this->actingAs($this->organizer)->get(route('organizer.dashboard'))->assertOk();
        $this->assertKpi($response,'Pending Invoice',1);
        $this->assertKpi($response,'Tim Terverifikasi',1);

        $this->actingAs($this->organizer)->post(route('organizer.registrations.reject',$rejected),['reason'=>'Bukti tidak valid'])->assertRedirect();
        $response = $this->actingAs($this->organizer)->get(route('organizer.dashboard'))->assertOk();
        $this->assertKpi($response,'Pending Invoice',0);
        $this->assertSame('verified',$approved->fresh()->status);
        $this->assertSame('rejected',$rejected->fresh()->status);
    }

    public function test_latest_lists_are_limited_to_five_newest_records_owned_by_current_organizer(): void
    {
        $ownedTournaments = [];
        $ownedRegistrations = [];
        for ($index=1; $index<=6; $index++) {
            $tournament = $this->tournament($this->organizer,'kpi-latest-'.$index,'open',now()->addDays(3));
            $timestamp = now()->subDays(7-$index);
            $tournament->forceFill(['created_at'=>$timestamp,'updated_at'=>$timestamp])->saveQuietly();
            $registration = $this->registration($tournament,'pending','KPI-LATEST-INVOICE-'.$index);
            $registration->forceFill(['created_at'=>$timestamp,'updated_at'=>$timestamp])->saveQuietly();
            $ownedTournaments[] = $tournament;
            $ownedRegistrations[] = $registration;
        }

        $foreignTournament = $this->tournament($this->otherOrganizer,'kpi-latest-foreign','open',now()->addDays(3));
        $foreignTournament->forceFill(['created_at'=>now()->addDay(),'updated_at'=>now()->addDay()])->saveQuietly();
        $foreignRegistration = $this->registration($foreignTournament,'pending','KPI-LATEST-FOREIGN-INVOICE');
        $foreignRegistration->forceFill(['created_at'=>now()->addDay(),'updated_at'=>now()->addDay()])->saveQuietly();

        $response = $this->actingAs($this->organizer)->get(route('organizer.dashboard'))->assertOk();
        $response->assertSee('Kpi Latest 6')->assertSee('Kpi Latest 2')->assertDontSee('Kpi Latest 1')
            ->assertSee('KPI-LATEST-INVOICE-6')->assertSee('KPI-LATEST-INVOICE-2')->assertDontSee('KPI-LATEST-INVOICE-1')
            ->assertDontSee('Kpi Latest Foreign')->assertDontSee('KPI-LATEST-FOREIGN-INVOICE');
    }
}
