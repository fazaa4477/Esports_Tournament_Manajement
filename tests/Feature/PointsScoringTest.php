<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Registration;
use App\Models\RoundScore;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentScoringConfig;
use App\Models\TournamentRound;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PointsScoringTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;
    private User $otherOrganizer;
    private Game $freeFire;
    private Game $pubg;
    private Game $bracket;
    private Tournament $freeFireTournament;
    private Team $teamA;
    private Team $teamB;

    protected function setUp(): void
    {
        parent::setUp();
        $this->organizer = User::create(['name'=>'Points Organizer','email'=>'points-owner@example.test','password'=>'password','role'=>'organizer']);
        $this->otherOrganizer = User::create(['name'=>'Other Points Organizer','email'=>'points-other@example.test','password'=>'password','role'=>'organizer']);
        $this->freeFire = Game::create(['name'=>'Free Fire','slug'=>'free-fire','scoring_type'=>'points','win_placement_points'=>12,'team_size'=>4]);
        $this->pubg = Game::create(['name'=>'PUBG Mobile','slug'=>'pubg-mobile','scoring_type'=>'points','win_placement_points'=>10,'team_size'=>4]);
        $this->bracket = Game::create(['name'=>'Valorant','slug'=>'valorant-points-test','scoring_type'=>'bracket','win_placement_points'=>null,'team_size'=>5]);
        $this->freeFireTournament = $this->makeTournament($this->organizer, $this->freeFire, 'free-fire-points-test');
        $this->teamA = $this->makeVerifiedTeam($this->freeFireTournament, 'Alpha', 'alpha-points@example.test');
        $this->teamB = $this->makeVerifiedTeam($this->freeFireTournament, 'Bravo', 'bravo-points@example.test');
    }

    private function makeTournament(User $owner, Game $game, string $slug): Tournament
    {
        return Tournament::create([
            'organizer_id'=>$owner->id,'game_id'=>$game->id,'title'=>ucwords(str_replace('-', ' ', $slug)),'slug'=>$slug,
            'description'=>'Points test','entry_fee'=>0,'prize_pool'=>0,'max_slots'=>16,'remaining_slots'=>16,
            'start_date'=>now()->addDays(5),'status'=>'open','closed_by_capacity'=>false,'closed_by_schedule'=>false,
            'core_players_per_team'=>$game->team_size,'max_substitutes_per_team'=>0,
            'open_registration_at'=>now()->subDay(),'close_registration_at'=>now()->addDays(4),
        ]);
    }

    private function makeVerifiedTeam(Tournament $tournament, string $name, string $email): Team
    {
        $captain = User::create(['name'=>$name.' Captain','email'=>$email,'password'=>'password','role'=>'captain']);
        $team = Team::create([
            'captain_id'=>$captain->id,'tournament_id'=>$tournament->id,'name'=>$name,
            'tag'=>strtoupper(substr(md5($email), 0, 3)),'contact_phone'=>'08123456789','roster'=>'Player One',
        ]);
        Registration::create([
            'team_id'=>$team->id,'tournament_id'=>$tournament->id,'invoice_code'=>strtoupper(substr(md5($email), 0, 12)),
            'amount_paid'=>0,'status'=>'verified','verified_at'=>now(),
        ]);
        return $team;
    }

    private function pointsRoute(string $suffix, Tournament $tournament): string
    {
        return route('organizer.tournaments.points'.($suffix ? '.'.$suffix : ''), $tournament->id);
    }

    private function lockPointsConfig(Tournament $tournament): void
    {
        TournamentScoringConfig::create([
            'tournament_id'=>$tournament->id,
            'placement_points'=>config($tournament->game->slug === 'pubg-mobile' ? 'points.pubg-mobile.placement_points' : 'points.free-fire.placement_points'),
            'kill_point_value'=>1,'locked_at'=>now(),
        ]);
    }

    public function test_default_free_fire_and_pubg_configuration_is_available_per_tournament(): void
    {
        $pubgTournament = $this->makeTournament($this->organizer, $this->pubg, 'pubg-default-points-test');

        $this->actingAs($this->organizer)->get($this->pointsRoute('', $this->freeFireTournament))
            ->assertOk()->assertSee('name="placement_points[1]" value="12"', false)
            ->assertSee('name="placement_points[2]" value="9"', false)->assertSee('name="kill_point_value" value="1"', false);
        $this->actingAs($this->organizer)->get($this->pointsRoute('', $pubgTournament))
            ->assertOk()->assertSee('name="placement_points[1]" value="10"', false)
            ->assertSee('name="placement_points[2]" value="6"', false)->assertSee('name="placement_points[16]"', false);

        $this->assertDatabaseCount('tournament_scoring_configs', 0);
    }

    public function test_owner_can_update_configuration_but_other_organizer_and_bracket_game_are_rejected(): void
    {
        $data = ['placement_points'=>config('points.free-fire.placement_points'),'kill_point_value'=>2];
        $this->actingAs($this->organizer)->put($this->pointsRoute('configuration', $this->freeFireTournament), $data)->assertRedirect();
        $this->assertDatabaseHas('tournament_scoring_configs', ['tournament_id'=>$this->freeFireTournament->id,'kill_point_value'=>2]);

        $invalid = $data;
        $invalid['placement_points'][1] = 11;
        $this->actingAs($this->organizer)->put($this->pointsRoute('configuration', $this->freeFireTournament), $invalid)
            ->assertSessionHasErrors('placement_points.1');

        $this->actingAs($this->otherOrganizer)->put($this->pointsRoute('configuration', $this->freeFireTournament), $data)->assertNotFound();
        $this->actingAs($this->otherOrganizer)->put(route('organizer.tournaments.points.rounds.save', [$this->freeFireTournament->id, 1]), [
            'scores'=>[['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>1]],
        ])->assertNotFound();
        $bracketTournament = $this->makeTournament($this->organizer, $this->bracket, 'bracket-points-not-allowed');
        $this->actingAs($this->organizer)->get($this->pointsRoute('', $bracketTournament))->assertNotFound();
    }

    public function test_first_match_lock_is_persisted_and_backend_blocks_later_configuration_changes(): void
    {
        $this->actingAs($this->organizer)->post($this->pointsRoute('lock', $this->freeFireTournament))->assertRedirect();
        $config = TournamentScoringConfig::where('tournament_id', $this->freeFireTournament->id)->firstOrFail();
        $this->assertNotNull($config->locked_at);

        $this->actingAs($this->organizer)
            ->put($this->pointsRoute('configuration', $this->freeFireTournament), [
                'placement_points'=>config('points.free-fire.placement_points'),'kill_point_value'=>3,
            ])->assertStatus(422);
        $this->assertSame(1, $config->fresh()->kill_point_value);
        $this->actingAs($this->organizer)->get($this->pointsRoute('', $this->freeFireTournament))->assertSee('Terkunci sejak');
    }

    public function test_round_scores_are_calculated_server_side_and_allow_editing_after_config_lock(): void
    {
        TournamentScoringConfig::create([
            'tournament_id'=>$this->freeFireTournament->id,
            'placement_points'=>config('points.free-fire.placement_points'),
            'kill_point_value'=>2,'locked_at'=>now(),
        ]);
        $payload = ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>5],
            ['team_id'=>$this->teamB->id,'placement_rank'=>2,'kill_count'=>3],
        ], 'placement_points'=>['1'=>999], 'kill_points'=>['1'=>999], 'total_round_points'=>9999];
        $this->actingAs($this->organizer)
            ->put(route('organizer.tournaments.points.rounds.save', [$this->freeFireTournament->id, 1]), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('round_scores', [
            'tournament_id'=>$this->freeFireTournament->id,'team_id'=>$this->teamA->id,'round_number'=>1,
            'placement_rank'=>1,'kill_count'=>5,'placement_points'=>12,'kill_points'=>10,'total_round_points'=>22,
        ]);
        $this->assertDatabaseHas('round_scores', [
            'tournament_id'=>$this->freeFireTournament->id,'team_id'=>$this->teamB->id,'round_number'=>1,
            'placement_rank'=>2,'kill_count'=>3,'placement_points'=>9,'kill_points'=>6,'total_round_points'=>15,
        ]);

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.points.rounds.save', [$this->freeFireTournament->id, 1]), [
            'scores'=>[
                ['team_id'=>$this->teamA->id,'placement_rank'=>3,'kill_count'=>2],
                ['team_id'=>$this->teamB->id,'placement_rank'=>null,'kill_count'=>null],
            ],
        ])->assertRedirect();
        $this->assertDatabaseHas('round_scores', ['team_id'=>$this->teamA->id,'round_number'=>1,'placement_points'=>8,'kill_points'=>4,'total_round_points'=>12]);
        $this->assertDatabaseHas('round_scores', [
            'team_id'=>$this->teamB->id,'round_number'=>1,'placement_rank'=>2,'kill_count'=>3,
            'placement_points'=>9,'kill_points'=>6,'total_round_points'=>15,
        ]);
    }

    public function test_round_input_rejects_unverified_foreign_teams_and_duplicate_placement_without_partial_writes(): void
    {
        $this->lockPointsConfig($this->freeFireTournament);
        $foreignTournament = $this->makeTournament($this->otherOrganizer, $this->freeFire, 'foreign-score-cup');
        $foreignTeam = $this->makeVerifiedTeam($foreignTournament, 'Foreign', 'foreign-points@example.test');
        $url = route('organizer.tournaments.points.rounds.save', [$this->freeFireTournament->id, 1]);

        $this->actingAs($this->organizer)->put($url, ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>1],
            ['team_id'=>$foreignTeam->id,'placement_rank'=>2,'kill_count'=>1],
        ]])->assertSessionHasErrors('scores');
        $this->assertDatabaseCount('round_scores', 0);

        $this->actingAs($this->organizer)->put($url, ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>1],
            ['team_id'=>$this->teamB->id,'placement_rank'=>1,'kill_count'=>2],
        ]])->assertSessionHasErrors('scores');
        $this->assertDatabaseCount('round_scores', 0);
    }

    public function test_negative_kills_and_out_of_range_placement_are_rejected(): void
    {
        $this->lockPointsConfig($this->freeFireTournament);
        $url = route('organizer.tournaments.points.rounds.save', [$this->freeFireTournament->id, 1]);
        $this->actingAs($this->organizer)->put($url, ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>-1],
        ]])->assertSessionHasErrors('scores.0.kill_count');
        $this->actingAs($this->organizer)->put($url, ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>13,'kill_count'=>0],
        ]])->assertSessionHasErrors('scores');
        $this->assertDatabaseCount('round_scores', 0);
    }

    public function test_round_results_are_rejected_until_organizer_confirms_first_match_started(): void
    {
        $this->actingAs($this->organizer)
            ->put(route('organizer.tournaments.points.rounds.save', [$this->freeFireTournament->id, 1]), [
                'scores'=>[['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>1]],
            ])->assertSessionHasErrors('configuration');
        $this->assertDatabaseCount('round_scores', 0);
    }

    public function test_public_standings_include_unscored_verified_teams_and_count_free_fire_booyah(): void
    {
        TournamentRound::create(['tournament_id'=>$this->freeFireTournament->id,'round_number'=>1,'finalized_at'=>now()]);
        RoundScore::create([
            'tournament_id'=>$this->freeFireTournament->id,'team_id'=>$this->teamA->id,'round_number'=>1,
            'placement_rank'=>1,'kill_count'=>3,'placement_points'=>12,'kill_points'=>3,'total_round_points'=>15,
        ]);

        $this->get(route('tournaments.standings', $this->freeFireTournament->slug))
            ->assertOk()->assertSee('Booyah')->assertSee('Alpha')->assertSee('Bravo')
            ->assertSee('12')->assertSee('Ronde 1')->assertSee('Belum ada hasil');
    }

    public function test_pubg_wwcd_and_standings_tie_break_use_win_count_kills_then_latest_round_placement(): void
    {
        $pubgTournament = $this->makeTournament($this->organizer, $this->pubg, 'pubg-tiebreak-points');
        $a = $this->makeVerifiedTeam($pubgTournament, 'Team A', 'tie-a@example.test');
        $b = $this->makeVerifiedTeam($pubgTournament, 'Team B', 'tie-b@example.test');
        $c = $this->makeVerifiedTeam($pubgTournament, 'Team C', 'tie-c@example.test');
        $d = $this->makeVerifiedTeam($pubgTournament, 'Team D', 'tie-d@example.test');
        $e = $this->makeVerifiedTeam($pubgTournament, 'Team E', 'tie-e@example.test');

        // All teams have equal totals. E wins on WWCD, B on kills, and C on latest-round placement over D.
        $rows = [
            [$a, 1, 4, 4, 6, 6, 10], [$a, 2, 4, 4, 6, 6, 10],
            [$b, 1, 3, 3, 7, 7, 10], [$b, 2, 2, 2, 8, 8, 10],
            [$c, 1, 3, 5, 5, 5, 10], [$c, 2, 2, 8, 2, 2, 10],
            [$d, 1, 3, 6, 4, 4, 10], [$d, 2, 2, 7, 3, 3, 10],
            [$e, 1, 1, 10, 0, 0, 10], [$e, 2, 1, 10, 0, 0, 10],
        ];
        foreach ($rows as [$team, $round, $rank, $placement, $kills, $killPoints, $total]) {
            RoundScore::create([
                'tournament_id'=>$pubgTournament->id,'team_id'=>$team->id,'round_number'=>$round,
                'placement_rank'=>$rank,'kill_count'=>$kills,'placement_points'=>$placement,
                'kill_points'=>$killPoints,'total_round_points'=>$total,
            ]);
        }
        TournamentRound::create(['tournament_id'=>$pubgTournament->id,'round_number'=>1,'finalized_at'=>now()]);
        TournamentRound::create(['tournament_id'=>$pubgTournament->id,'round_number'=>2,'finalized_at'=>now()]);

        $response = $this->get(route('tournaments.standings', $pubgTournament->slug))->assertOk()->assertSee('WWCD');
        $content = $response->getContent();
        $this->assertLessThan(strpos($content, 'Team B'), strpos($content, 'Team E'));
        $this->assertLessThan(strpos($content, 'Team A'), strpos($content, 'Team B'));
        $this->assertLessThan(strpos($content, 'Team D'), strpos($content, 'Team C'));
    }

    public function test_non_verified_teams_are_not_public_standings_participants_and_bracket_route_stays_separate(): void
    {
        $pending = $this->makeUnverifiedTeam($this->freeFireTournament, 'Pending', 'pending-points@example.test');
        RoundScore::create([
            'tournament_id'=>$this->freeFireTournament->id,'team_id'=>$pending->id,'round_number'=>1,
            'placement_rank'=>1,'kill_count'=>1,'placement_points'=>12,'kill_points'=>1,'total_round_points'=>13,
        ]);
        $this->get(route('tournaments.standings', $this->freeFireTournament->slug))->assertOk()->assertDontSee('Pending');
        $this->get(route('tournaments.bracket', $this->freeFireTournament->slug))->assertNotFound();
    }

    public function test_round_finalization_requires_complete_unique_valid_results_and_accepts_explicit_zero_kills(): void
    {
        $this->lockPointsConfig($this->freeFireTournament);
        $save = route('organizer.tournaments.points.rounds.save', [$this->freeFireTournament->id, 1]);
        $finalize = route('organizer.tournaments.points.rounds.finalize', [$this->freeFireTournament->id, 1]);

        $this->actingAs($this->organizer)->put($save, ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>0],
        ]])->assertRedirect();
        $this->actingAs($this->organizer)->post($finalize)->assertSessionHasErrors('round');
        $this->assertNull(TournamentRound::where('tournament_id',$this->freeFireTournament->id)->first()->finalized_at);

        $this->actingAs($this->organizer)->put($save, ['scores'=>[
            ['team_id'=>$this->teamB->id,'placement_rank'=>1,'kill_count'=>2],
        ]])->assertRedirect();
        $this->actingAs($this->organizer)->post($finalize)->assertSessionHasErrors('round');

        $this->actingAs($this->organizer)->put($save, ['scores'=>[
            ['team_id'=>$this->teamB->id,'placement_rank'=>3,'kill_count'=>0],
        ]])->assertRedirect();
        $this->actingAs($this->organizer)->post($finalize)->assertSessionHasErrors('round');

        $this->actingAs($this->organizer)->put($save, ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>0],
            ['team_id'=>$this->teamB->id,'placement_rank'=>2,'kill_count'=>0],
        ]])->assertRedirect();
        $this->actingAs($this->organizer)->post($finalize)->assertRedirect();
        $this->assertNotNull(TournamentRound::where('tournament_id',$this->freeFireTournament->id)->where('round_number',1)->firstOrFail()->finalized_at);
        $this->assertDatabaseHas('round_scores',['team_id'=>$this->teamA->id,'round_number'=>1,'kill_count'=>0]);
    }

    public function test_pending_team_is_not_required_for_round_finalization(): void
    {
        $this->makeUnverifiedTeam($this->freeFireTournament, 'Pending Participant', 'pending-finalize@example.test');
        $this->lockPointsConfig($this->freeFireTournament);
        $url = route('organizer.tournaments.points.rounds.save', [$this->freeFireTournament->id, 1]);
        $this->actingAs($this->organizer)->put($url, ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>0],
            ['team_id'=>$this->teamB->id,'placement_rank'=>2,'kill_count'=>1],
        ]])->assertRedirect();
        $this->actingAs($this->organizer)->post(route('organizer.tournaments.points.rounds.finalize', [$this->freeFireTournament->id, 1]))->assertRedirect();
        $this->assertDatabaseCount('round_scores', 2);
    }

    public function test_finalized_round_correction_requires_confirmation_and_preserves_unchanged_team(): void
    {
        $this->lockPointsConfig($this->freeFireTournament);
        $url = route('organizer.tournaments.points.rounds.save', [$this->freeFireTournament->id, 1]);
        $payload = ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>1],
            ['team_id'=>$this->teamB->id,'placement_rank'=>2,'kill_count'=>2],
        ]];
        $this->actingAs($this->organizer)->put($url, $payload)->assertRedirect();
        $this->actingAs($this->organizer)->post(route('organizer.tournaments.points.rounds.finalize', [$this->freeFireTournament->id, 1]))->assertRedirect();

        $this->actingAs($this->organizer)->put($url, ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>2,'kill_count'=>0],
        ]])->assertSessionHasErrors('confirm_correction');
        $this->assertDatabaseHas('round_scores',['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>1]);

        $this->actingAs($this->organizer)->put($url, ['confirm_correction'=>'1','scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>2,'kill_count'=>0],
        ]])->assertSessionHasErrors('round');
        $this->assertDatabaseHas('round_scores',['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>1]);

        $this->actingAs($this->organizer)->put($url, ['confirm_correction'=>'1','scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>3],
        ]])->assertRedirect();
        $this->assertDatabaseHas('round_scores',['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>3,'placement_points'=>12,'total_round_points'=>15]);
        $this->assertDatabaseHas('round_scores',['team_id'=>$this->teamB->id,'placement_rank'=>2,'kill_count'=>2,'placement_points'=>9,'total_round_points'=>11]);
    }

    public function test_finished_points_tournament_blocks_score_changes_until_reopened_without_erasing_results(): void
    {
        $this->lockPointsConfig($this->freeFireTournament);
        $url = route('organizer.tournaments.points.rounds.save', [$this->freeFireTournament->id, 1]);
        $payload = ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>1],
            ['team_id'=>$this->teamB->id,'placement_rank'=>2,'kill_count'=>2],
        ]];
        $this->actingAs($this->organizer)->put($url, $payload)->assertRedirect();
        $this->actingAs($this->organizer)->post(route('organizer.tournaments.points.rounds.finalize', [$this->freeFireTournament->id, 1]))->assertRedirect();
        $scoreId = RoundScore::where('team_id',$this->teamA->id)->value('id');
        $this->freeFireTournament->update(['status'=>'finished']);

        $this->actingAs($this->organizer)->put($url, ['confirm_correction'=>'1','scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>2,'kill_count'=>0],
        ]])->assertStatus(422);
        $this->assertDatabaseHas('round_scores',['id'=>$scoreId,'placement_rank'=>1,'kill_count'=>1]);

        $this->actingAs($this->organizer)->post(route('organizer.tournaments.reopen',$this->freeFireTournament))->assertRedirect();
        $this->assertDatabaseHas('round_scores',['id'=>$scoreId,'placement_rank'=>1,'kill_count'=>1]);
        $this->actingAs($this->organizer)->put($url, ['confirm_correction'=>'1','scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>3],
        ]])->assertRedirect();
        $this->assertDatabaseHas('round_scores',['id'=>$scoreId,'placement_rank'=>1,'kill_count'=>3,'total_round_points'=>15]);
        $this->get(route('tournaments.standings', $this->freeFireTournament->slug))
            ->assertOk()->assertSee('Ronde 1')->assertSee('15');
    }

    public function test_points_tournament_requires_finalized_rounds_before_finished_and_then_can_finish(): void
    {
        $url = route('organizer.tournaments.update', $this->freeFireTournament->id);
        $payload = [
            'title'=>$this->freeFireTournament->title,'game_id'=>$this->freeFire->id,'description'=>'Points test',
            'entry_fee'=>0,'prize_pool'=>0,'max_slots'=>16,'core_players_per_team'=>4,'max_substitutes_per_team'=>0,
            'start_date'=>now()->addDays(5)->format('Y-m-d H:i:s'),
            'open_registration_at'=>now()->subDay()->format('Y-m-d H:i:s'),
            'close_registration_at'=>now()->addDays(4)->format('Y-m-d H:i:s'),
            'status'=>'finished','payment_notes'=>'',
        ];
        $this->actingAs($this->organizer)->put($url, $payload)->assertSessionHasErrors('status');

        $this->lockPointsConfig($this->freeFireTournament);
        $scoreUrl = route('organizer.tournaments.points.rounds.save', [$this->freeFireTournament->id, 1]);
        $this->actingAs($this->organizer)->put($scoreUrl, ['scores'=>[
            ['team_id'=>$this->teamA->id,'placement_rank'=>1,'kill_count'=>0],
            ['team_id'=>$this->teamB->id,'placement_rank'=>2,'kill_count'=>0],
        ]])->assertRedirect();
        $this->actingAs($this->organizer)->put($url, $payload)->assertSessionHasErrors('status');

        $this->actingAs($this->organizer)->post(route('organizer.tournaments.points.rounds.finalize', [$this->freeFireTournament->id, 1]))->assertRedirect();
        $this->actingAs($this->organizer)->get(route('organizer.tournaments.edit', $this->freeFireTournament))->assertOk()->assertSee('value="finished"', false);
        $this->actingAs($this->organizer)->put($url, $payload)->assertRedirect();
        $this->assertSame('finished', $this->freeFireTournament->fresh()->status);
    }

    private function makeUnverifiedTeam(Tournament $tournament, string $name, string $email): Team
    {
        $captain = User::create(['name'=>$name.' Captain','email'=>$email,'password'=>'password','role'=>'captain']);
        $team = Team::create([
            'captain_id'=>$captain->id,'tournament_id'=>$tournament->id,'name'=>$name,
            'tag'=>strtoupper(substr(md5($email), 0, 3)),'contact_phone'=>'08123456789','roster'=>'Player One',
        ]);
        Registration::create([
            'team_id'=>$team->id,'tournament_id'=>$tournament->id,'invoice_code'=>strtoupper(substr(md5($email), 0, 12)),
            'amount_paid'=>0,'status'=>'pending',
        ]);
        return $team;
    }
}
