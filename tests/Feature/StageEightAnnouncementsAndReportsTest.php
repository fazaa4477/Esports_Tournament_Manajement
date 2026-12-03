<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Game;
use App\Models\MatchModel;
use App\Models\Registration;
use App\Models\RoundScore;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentRound;
use App\Models\User;
use App\Notifications\AnnouncementPublishedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class StageEightAnnouncementsAndReportsTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;
    private User $otherOrganizer;
    private User $captain;
    private User $unrelatedCaptain;
    private Game $bracketGame;
    private Game $pointsGame;
    private Tournament $bracketTournament;
    private Tournament $pointsTournament;
    private Team $team;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->organizer = User::create(['name'=>'Stage 8 Organizer','email'=>'stage8-owner@example.test','password'=>'password','role'=>'organizer']);
        $this->otherOrganizer = User::create(['name'=>'Other Organizer','email'=>'stage8-other@example.test','password'=>'password','role'=>'organizer']);
        $this->captain = User::create(['name'=>'Relevant Captain','email'=>'stage8-captain@example.test','password'=>'password','role'=>'captain']);
        $this->unrelatedCaptain = User::create(['name'=>'Unrelated Captain','email'=>'stage8-unrelated@example.test','password'=>'password','role'=>'captain']);
        $this->bracketGame = Game::create(['name'=>'Valorant','slug'=>'stage8-valorant','scoring_type'=>'bracket','team_size'=>5]);
        $this->pointsGame = Game::create(['name'=>'Free Fire','slug'=>'free-fire','scoring_type'=>'points','win_placement_points'=>12,'team_size'=>4]);
        $this->bracketTournament = $this->makeTournament($this->bracketGame, 'Stage Eight Bracket');
        $this->pointsTournament = $this->makeTournament($this->pointsGame, 'Stage Eight Points');
        $this->team = $this->makeTeam($this->bracketTournament, $this->captain, 'Alpha');
    }

    private function makeTournament(Game $game, string $title, ?User $owner = null): Tournament
    {
        $owner ??= $this->organizer;
        return Tournament::create([
            'organizer_id'=>$owner->id,'game_id'=>$game->id,'title'=>$title,'slug'=>strtolower(str_replace(' ','-',$title)),
            'description'=>'Stage 8 test','entry_fee'=>100,'prize_pool'=>1000,'max_slots'=>8,'remaining_slots'=>7,
            'start_date'=>now()->addDays(5),'status'=>'upcoming','registration_status'=>'open','closed_by_capacity'=>false,'closed_by_schedule'=>false,
            'core_players_per_team'=>$game->team_size,'max_substitutes_per_team'=>0,
            'open_registration_at'=>now()->subDay(),'close_registration_at'=>now()->addDays(4),
        ]);
    }

    private function makeTeam(Tournament $tournament, User $captain, string $name): Team
    {
        $team = Team::create(['captain_id'=>$captain->id,'tournament_id'=>$tournament->id,'name'=>$name,'tag'=>strtoupper(substr($name,0,3)),'contact_phone'=>'08123456789','roster'=>'Player One']);
        Registration::create(['team_id'=>$team->id,'tournament_id'=>$tournament->id,'invoice_code'=>strtoupper(substr(md5($name.$tournament->id),0,12)),'amount_paid'=>100,'status'=>'verified','verified_at'=>now()]);
        return $team;
    }

    public function test_draft_is_private_and_publishing_notifies_only_relevant_captains_once(): void
    {
        $this->actingAs($this->organizer)->post(route('organizer.announcements.store'), [
            'tournament_id'=>$this->bracketTournament->id,'title'=>'Schedule update','content'=>'The final starts at 18:00','publication_status'=>'draft',
        ])->assertRedirect(route('organizer.announcements'));

        $announcement = Announcement::firstOrFail();
        $this->get(route('announcements.show', $announcement))->assertNotFound();
        $this->get(route('announcements.index'))->assertDontSee('Schedule update');
        Notification::assertNothingSent();

        $this->actingAs($this->organizer)->put(route('organizer.announcements.update', $announcement), [
            'tournament_id'=>$this->bracketTournament->id,'title'=>'Schedule update','content'=>'The final starts at 18:00','publication_status'=>'published',
        ])->assertRedirect(route('organizer.announcements'));

        $this->get(route('announcements.show', $announcement))->assertOk()->assertSee('Schedule update');
        Notification::assertSentTo($this->captain, AnnouncementPublishedNotification::class, function (AnnouncementPublishedNotification $notification) use ($announcement): bool {
            return $notification->toArray($this->captain)['url'] === route('announcements.show', $announcement);
        });
        Notification::assertNotSentTo($this->unrelatedCaptain, AnnouncementPublishedNotification::class);

        $this->actingAs($this->organizer)->put(route('organizer.announcements.update', $announcement), [
            'tournament_id'=>$this->bracketTournament->id,'title'=>'Schedule update edited','content'=>'Updated content','publication_status'=>'published',
        ])->assertRedirect();
        Notification::assertSentToTimes($this->captain, AnnouncementPublishedNotification::class, 1);
    }

    public function test_organizer_cannot_edit_or_delete_another_organizers_announcement(): void
    {
        $otherTournament = $this->makeTournament($this->bracketGame, 'Other Cup', $this->otherOrganizer);
        $announcement = Announcement::create(['tournament_id'=>$otherTournament->id,'organizer_id'=>$this->otherOrganizer->id,'title'=>'Private','content'=>'Private body','published_at'=>null]);

        $this->actingAs($this->organizer)->get(route('organizer.announcements.edit', $announcement))->assertNotFound();
        $this->actingAs($this->organizer)->put(route('organizer.announcements.update', $announcement), [
            'tournament_id'=>$this->bracketTournament->id,'title'=>'Attack','content'=>'Attack','publication_status'=>'published',
        ])->assertNotFound();
        $this->actingAs($this->organizer)->delete(route('organizer.announcements.destroy', $announcement))->assertNotFound();
        $this->assertDatabaseHas('announcements', ['id'=>$announcement->id,'title'=>'Private']);
    }

    public function test_home_banner_uses_published_count_and_latest_announcement(): void
    {
        Announcement::create(['tournament_id'=>$this->bracketTournament->id,'organizer_id'=>$this->organizer->id,'title'=>'Older published','content'=>'Old','published_at'=>now()->subDay()]);
        Announcement::create(['tournament_id'=>$this->bracketTournament->id,'organizer_id'=>$this->organizer->id,'title'=>'Latest published','content'=>'Newest','published_at'=>now()]);
        Announcement::create(['tournament_id'=>$this->bracketTournament->id,'organizer_id'=>$this->organizer->id,'title'=>'Hidden draft','content'=>'Draft','published_at'=>null]);

        $this->get(route('home'))->assertOk()->assertSee('Latest published')->assertSee('2')->assertDontSee('Hidden draft');
        $this->actingAs($this->unrelatedCaptain)->get(route('captain.announcements'))->assertDontSee('Latest published');
    }

    public function test_four_csv_reports_export_matching_game_formats_and_are_owner_scoped(): void
    {
        MatchModel::create(['tournament_id'=>$this->bracketTournament->id,'round_name'=>'Final','match_number'=>1,'team_a_id'=>$this->team->id,'team_b_id'=>null,'score_a'=>2,'score_b'=>0,'winner_team_id'=>$this->team->id,'status'=>'completed']);
        $pointsTeam = $this->makeTeam($this->pointsTournament, $this->unrelatedCaptain, 'Bravo');
        TournamentRound::create(['tournament_id'=>$this->pointsTournament->id,'round_number'=>1,'finalized_at'=>now()]);
        RoundScore::create(['tournament_id'=>$this->pointsTournament->id,'team_id'=>$pointsTeam->id,'round_number'=>1,'placement_rank'=>1,'kill_count'=>3,'placement_points'=>12,'kill_points'=>3,'total_round_points'=>15]);

        $this->actingAs($this->organizer);
        $registrationCsv = $this->get(route('organizer.reports.registrations', $this->bracketTournament))->assertOk()->streamedContent();
        $paymentCsv = $this->get(route('organizer.reports.payments', $this->bracketTournament))->assertOk()->streamedContent();
        $matchesCsv = $this->get(route('organizer.reports.matches', $this->bracketTournament))->assertOk()->streamedContent();
        $pointsCsv = $this->get(route('organizer.reports.matches', $this->pointsTournament))->assertOk()->streamedContent();
        $standingsCsv = $this->get(route('organizer.reports.standings', $this->pointsTournament))->assertOk()->streamedContent();
        $bracketStandingsCsv = $this->get(route('organizer.reports.standings', $this->bracketTournament))->assertOk()->streamedContent();

        $this->assertStringContainsString('Nama Captain', $registrationCsv);
        $this->assertStringContainsString('Kode Invoice', $paymentCsv);
        $this->assertStringContainsString('Babak/Round', $matchesCsv);
        $this->assertStringContainsString('Placement/Posisi', $pointsCsv);
        $this->assertStringContainsString('Total Placement Points', $standingsCsv);
        $this->assertStringContainsString('Jumlah Pertandingan', $bracketStandingsCsv);
        $this->assertStringNotContainsString('proof_path', strtolower($paymentCsv));

        $otherTournament = $this->makeTournament($this->bracketGame, 'Foreign Cup', $this->otherOrganizer);
        $this->get(route('organizer.reports.registrations', $otherTournament))->assertNotFound();
    }

    public function test_csv_with_no_rows_still_contains_a_valid_header(): void
    {
        $emptyTournament = $this->makeTournament($this->bracketGame, 'Empty Tournament');

        $csv = $this->actingAs($this->organizer)
            ->get(route('organizer.reports.matches', $emptyTournament))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('Nama Turnamen', $csv);
        $this->assertStringContainsString('Babak/Round', $csv);
    }
}
