<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\MatchModel;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TournamentBracketManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;
    private User $otherOrganizer;
    private Game $bracketGame;
    private Game $pointsGame;
    private Tournament $tournament;
    private Team $teamA;
    private Team $teamB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::create(['name'=>'Bracket Organizer','email'=>'bracket-owner@example.test','password'=>'password','role'=>'organizer']);
        $this->otherOrganizer = User::create(['name'=>'Other Bracket Organizer','email'=>'bracket-other@example.test','password'=>'password','role'=>'organizer']);
        $this->bracketGame = Game::create(['name'=>'Bracket Game','slug'=>'bracket-game-test','scoring_type'=>'bracket','team_size'=>2]);
        $this->pointsGame = Game::create(['name'=>'Points Game','slug'=>'points-game-test','scoring_type'=>'points','team_size'=>4]);
        $this->tournament = $this->makeTournament($this->organizer, $this->bracketGame, 'bracket-tournament-test');
        $this->teamA = $this->makeTeam($this->tournament, 'Bracket Team A', 'bracket-a@example.test');
        $this->teamB = $this->makeTeam($this->tournament, 'Bracket Team B', 'bracket-b@example.test');
    }

    private function makeTournament(User $owner, Game $game, string $slug): Tournament
    {
        return Tournament::create([
            'organizer_id'=>$owner->id,'game_id'=>$game->id,'title'=>ucwords(str_replace('-', ' ', $slug)),'slug'=>$slug,
            'description'=>'Bracket test','entry_fee'=>0,'prize_pool'=>0,'max_slots'=>8,'remaining_slots'=>8,
            'start_date'=>now()->addDays(5),'status'=>'ongoing','closed_by_capacity'=>false,'closed_by_schedule'=>false,
            'core_players_per_team'=>$game->team_size,'max_substitutes_per_team'=>0,
            'open_registration_at'=>now()->subDay(),'close_registration_at'=>now()->addDays(4),
        ]);
    }

    private function makeTeam(Tournament $tournament, string $name, string $email): Team
    {
        $captain = User::create(['name'=>$name.' Captain','email'=>$email,'password'=>'password','role'=>'captain']);
        return Team::create([
            'captain_id'=>$captain->id,'tournament_id'=>$tournament->id,'name'=>$name,
            'tag'=>strtoupper(substr(md5($email), 0, 3)),'contact_phone'=>'08123456789','roster'=>'Player One',
        ]);
    }

    private function fixturePayload(array $overrides = []): array
    {
        return array_merge([
            'round_name'=>'Quarterfinal','match_number'=>1,'scheduled_at'=>now()->addDay()->format('Y-m-d H:i:s'),
            'team_a_id'=>$this->teamA->id,'team_b_id'=>$this->teamB->id,
            'team_a_source_match_id'=>null,'team_b_source_match_id'=>null,
            'score_a'=>0,'score_b'=>0,
        ], $overrides);
    }

    private function createFixture(array $overrides = []): MatchModel
    {
        $this->actingAs($this->organizer)->post(route('organizer.tournaments.matches.store', $this->tournament), $this->fixturePayload($overrides))
            ->assertRedirect();
        return MatchModel::latest('id')->firstOrFail();
    }

    public function test_only_owner_can_create_match_and_non_bracket_tournament_is_rejected(): void
    {
        $this->actingAs($this->otherOrganizer)
            ->post(route('organizer.tournaments.matches.store', $this->tournament), $this->fixturePayload())
            ->assertNotFound();
        $this->assertDatabaseCount('matches', 0);

        $fixture = $this->createFixture();
        $this->actingAs($this->otherOrganizer)
            ->put(route('organizer.tournaments.matches.update', [$this->tournament, $fixture]), ['score_a'=>4])
            ->assertNotFound();
        $this->actingAs($this->otherOrganizer)
            ->post(route('organizer.tournaments.matches.complete', [$this->tournament, $fixture]), ['score_a'=>2,'score_b'=>1])
            ->assertNotFound();
        $this->assertSame(MatchModel::STATUS_SCHEDULED, $fixture->fresh()->status);

        $pointsTournament = $this->makeTournament($this->organizer, $this->pointsGame, 'points-tournament-test');
        $this->actingAs($this->organizer)
            ->post(route('organizer.tournaments.matches.store', $pointsTournament), $this->fixturePayload())
            ->assertStatus(422);
        $this->assertDatabaseCount('matches', 1);
    }

    public function test_match_creation_validates_tournament_teams_and_distinct_participants(): void
    {
        $foreignTournament = $this->makeTournament($this->otherOrganizer, $this->bracketGame, 'foreign-bracket-test');
        $foreignTeam = $this->makeTeam($foreignTournament, 'Foreign Team', 'bracket-foreign@example.test');

        $this->actingAs($this->organizer)->post(route('organizer.tournaments.matches.store', $this->tournament),
            $this->fixturePayload(['team_b_id'=>$this->teamA->id]))->assertSessionHasErrors('team_b_id');
        $this->actingAs($this->organizer)->post(route('organizer.tournaments.matches.store', $this->tournament),
            $this->fixturePayload(['team_b_id'=>$foreignTeam->id]))->assertSessionHasErrors('team_b_id');

        $this->assertDatabaseCount('matches', 0);
    }

    public function test_future_match_can_have_empty_source_slot_and_shows_waiting_winner_placeholder(): void
    {
        $source = $this->createFixture();
        $next = $this->createFixture([
            'round_name'=>'Semifinal','match_number'=>1,'team_a_id'=>null,'team_b_id'=>$this->teamA->id,
            'team_a_source_match_id'=>$source->id,
        ]);

        $this->assertNull($next->team_a_id);
        $this->get(route('tournaments.bracket', $this->tournament->slug))
            ->assertOk()->assertSee('Menunggu Pemenang Quarterfinal Match 1');
    }

    public function test_source_must_be_in_same_tournament_and_source_graph_cannot_cycle(): void
    {
        $source = $this->createFixture();
        $next = $this->createFixture([
            'round_name'=>'Semifinal','team_a_id'=>null,'team_b_id'=>null,'team_a_source_match_id'=>$source->id,
        ]);

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.matches.update', [$this->tournament, $source]),
            $this->fixturePayload(['team_a_source_match_id'=>$next->id,'team_b_source_match_id'=>null]))
            ->assertSessionHasErrors('match');

        $foreignTournament = $this->makeTournament($this->otherOrganizer, $this->bracketGame, 'other-bracket-test');
        $foreignTeamA = $this->makeTeam($foreignTournament, 'Foreign Team A', 'bracket-foreign-a@example.test');
        $foreignTeamB = $this->makeTeam($foreignTournament, 'Foreign Team B', 'bracket-foreign-b@example.test');
        $foreignSource = $this->actingAs($this->otherOrganizer)->post(
            route('organizer.tournaments.matches.store', $foreignTournament),
            $this->fixturePayload(['team_a_id'=>$foreignTeamA->id,'team_b_id'=>$foreignTeamB->id])
        )->assertRedirect();
        $foreignMatch = MatchModel::latest('id')->firstOrFail();

        $this->actingAs($this->organizer)->post(route('organizer.tournaments.matches.store', $this->tournament),
            $this->fixturePayload(['team_a_source_match_id'=>$foreignMatch->id]))->assertSessionHasErrors('match');
    }

    public function test_match_can_be_completed_only_with_valid_non_tied_score_and_winner_is_derived(): void
    {
        $fixture = $this->createFixture();

        $this->actingAs($this->organizer)->post(route('organizer.tournaments.matches.complete', [$this->tournament, $fixture]),
            ['score_a'=>2,'score_b'=>2])->assertStatus(422);
        $this->assertSame(MatchModel::STATUS_SCHEDULED, $fixture->fresh()->status);
        $this->assertNull($fixture->fresh()->winner_team_id);

        $this->actingAs($this->organizer)->post(route('organizer.tournaments.matches.complete', [$this->tournament, $fixture]),
            ['score_a'=>3,'score_b'=>1])->assertRedirect();
        $this->assertSame(MatchModel::STATUS_COMPLETED, $fixture->fresh()->status);
        $this->assertSame($this->teamA->id, $fixture->fresh()->winner_team_id);
    }

    public function test_completed_result_can_be_corrected_until_used_in_a_following_fixture(): void
    {
        $source = $this->createFixture();
        $this->actingAs($this->organizer)->post(route('organizer.tournaments.matches.complete', [$this->tournament, $source]),
            ['score_a'=>3,'score_b'=>1])->assertRedirect();

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.matches.update', [$this->tournament, $source]),
            ['score_a'=>1,'score_b'=>4])->assertRedirect();
        $this->assertSame($this->teamB->id, $source->fresh()->winner_team_id);

        $next = $this->createFixture([
            'round_name'=>'Semifinal','team_a_id'=>$this->teamB->id,'team_b_id'=>null,
            'team_a_source_match_id'=>$source->id,
        ]);
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.matches.update', [$this->tournament, $source]),
            ['score_a'=>5,'score_b'=>1])->assertSessionHasErrors('score');
        $this->assertSame($this->teamB->id, $source->fresh()->winner_team_id);

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.matches.update', [$this->tournament, $next]),
            ['team_a_id'=>null])->assertRedirect();
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.matches.update', [$this->tournament, $source]),
            ['score_a'=>5,'score_b'=>1])->assertRedirect();
        $this->assertSame($this->teamA->id, $source->fresh()->winner_team_id);
    }

    public function test_source_completion_rejects_conflicting_downstream_slot_without_mutating_fixture(): void
    {
        $source = $this->createFixture();
        $this->createFixture([
            'round_name'=>'Semifinal','team_a_id'=>$this->teamB->id,'team_b_id'=>null,
            'team_a_source_match_id'=>$source->id,
        ]);

        $this->actingAs($this->organizer)->post(route('organizer.tournaments.matches.complete', [$this->tournament, $source]),
            ['score_a'=>2,'score_b'=>1])->assertSessionHasErrors('match');

        $this->assertSame(MatchModel::STATUS_SCHEDULED, $source->fresh()->status);
        $this->assertNull($source->fresh()->winner_team_id);
    }
}
