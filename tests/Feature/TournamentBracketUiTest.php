<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\MatchModel;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TournamentBracketUiTest extends TestCase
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

        $this->organizer = User::create(['name'=>'Bracket UI Organizer','email'=>'bracket-ui-owner@example.test','password'=>'password','role'=>'organizer']);
        $this->otherOrganizer = User::create(['name'=>'Other UI Organizer','email'=>'bracket-ui-other@example.test','password'=>'password','role'=>'organizer']);
        $this->bracketGame = Game::create(['name'=>'Valorant','slug'=>'bracket-ui-valorant','scoring_type'=>'bracket','team_size'=>5]);
        $this->pointsGame = Game::create(['name'=>'Free Fire','slug'=>'bracket-ui-free-fire','scoring_type'=>'points','team_size'=>4,'win_placement_points'=>12]);
        $this->tournament = $this->makeTournament($this->organizer, $this->bracketGame, 'bracket-ui-cup');
        $this->teamA = $this->makeTeam($this->tournament, 'UI Team Alpha', 'bracket-ui-alpha@example.test');
        $this->teamB = $this->makeTeam($this->tournament, 'UI Team Bravo', 'bracket-ui-bravo@example.test');
    }

    private function makeTournament(User $owner, Game $game, string $slug): Tournament
    {
        return Tournament::create([
            'organizer_id'=>$owner->id,'game_id'=>$game->id,'title'=>ucwords(str_replace('-', ' ', $slug)),'slug'=>$slug,
            'description'=>'Bracket UI feature test','entry_fee'=>0,'prize_pool'=>0,'max_slots'=>8,'remaining_slots'=>8,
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

    private function match(Tournament $tournament, string $round, int $number, array $overrides = []): MatchModel
    {
        return MatchModel::create(array_merge([
            'tournament_id'=>$tournament->id,'round_name'=>$round,'match_number'=>$number,
            'team_a_id'=>$this->teamA->id,'team_b_id'=>$this->teamB->id,
            'score_a'=>0,'score_b'=>0,'status'=>'scheduled',
        ], $overrides));
    }

    public function test_organizer_bracket_page_shows_all_owned_matches_and_forms_without_foreign_data(): void
    {
        $source = $this->match($this->tournament, 'Quarter Final', 1);
        $this->match($this->tournament, 'Semi Final', 1, ['team_a_id'=>null,'team_a_source_match_id'=>$source->id]);

        $foreignTournament = $this->makeTournament($this->otherOrganizer, $this->bracketGame, 'foreign-bracket-ui-cup');
        $foreignTeamA = $this->makeTeam($foreignTournament, 'Private Alpha', 'bracket-ui-private-a@example.test');
        $foreignTeamB = $this->makeTeam($foreignTournament, 'Private Bravo', 'bracket-ui-private-b@example.test');
        $this->match($foreignTournament, 'Final', 1, ['team_a_id'=>$foreignTeamA->id,'team_b_id'=>$foreignTeamB->id]);

        $response = $this->actingAs($this->organizer)
            ->get(route('organizer.matches', ['tournament_id'=>$this->tournament->id]))
            ->assertOk()
            ->assertSee('Quarter Final')
            ->assertSee('Semi Final')
            ->assertSee('UI Team Alpha')
            ->assertSee('Menunggu Pemenang Quarter Final Match 1')
            ->assertSee('Buat pertandingan')
            ->assertSee('Selesaikan pertandingan')
            ->assertDontSee('Private Alpha')
            ->assertDontSee('Foreign Bracket Ui Cup');

        $response->assertSee(route('organizer.tournaments.matches.store', $this->tournament->id), false);
        $response->assertSee('name="team_a_source_match_id"', false);
        $response->assertSee('name="team_b_source_match_id"', false);
    }

    public function test_organizer_cannot_select_another_organizers_tournament_for_bracket_management(): void
    {
        $foreignTournament = $this->makeTournament($this->otherOrganizer, $this->bracketGame, 'private-bracket-ui');

        $this->actingAs($this->organizer)
            ->get(route('organizer.matches', ['tournament_id'=>$foreignTournament->id]))
            ->assertNotFound();
    }

    public function test_scheduled_and_completed_match_forms_follow_backend_edit_rules(): void
    {
        $scheduled = $this->match($this->tournament, 'Semi Final', 1);
        $completed = $this->match($this->tournament, 'Quarter Final', 1, [
            'score_a'=>2,'score_b'=>1,'status'=>'completed','winner_team_id'=>$this->teamA->id,
        ]);

        $response = $this->actingAs($this->organizer)
            ->get(route('organizer.matches', ['tournament_id'=>$this->tournament->id]))
            ->assertOk()
            ->assertSee('Edit pertandingan / skor')
            ->assertSee('Koreksi skor')
            ->assertSee('Pemenang: UI Team Alpha')
            ->assertSee('name="score_a"', false)
            ->assertSee('name="scheduled_at"', false)
            ->assertSee(route('organizer.tournaments.matches.complete', [$this->tournament->id, $scheduled->id]), false)
            ->assertSee(route('organizer.tournaments.matches.update', [$this->tournament->id, $completed->id]), false);

        $this->assertSame('completed', $completed->fresh()->status);
    }

    public function test_public_live_bracket_groups_database_matches_and_shows_scores_winner_status_and_source_placeholder(): void
    {
        $source = $this->match($this->tournament, 'Quarter Final', 1, [
            'score_a'=>3,'score_b'=>1,'status'=>'completed','winner_team_id'=>$this->teamA->id,
        ]);
        $this->match($this->tournament, 'Semi Final', 1, [
            'team_a_id'=>null,'team_a_source_match_id'=>$source->id,'team_b_id'=>$this->teamB->id,
        ]);

        $this->get(route('tournaments.bracket', $this->tournament->slug))
            ->assertOk()
            ->assertSee('Quarter Final')
            ->assertSee('Semi Final')
            ->assertSee('UI Team Alpha')
            ->assertSee('UI Team Bravo')
            ->assertSee('3')
            ->assertSee('1')
            ->assertSee('Pemenang')
            ->assertSee('completed')
            ->assertSee('scheduled')
            ->assertSee('Menunggu Pemenang Quarter Final Match 1');
    }

    public function test_points_tournament_uses_live_standings_link_and_cannot_open_bracket(): void
    {
        $pointsTournament = $this->makeTournament($this->organizer, $this->pointsGame, 'free-fire-points-cup');

        $this->get(route('tournaments.bracket', $pointsTournament->slug))->assertNotFound();
        $this->get(route('tournaments.show', $pointsTournament->slug))
            ->assertOk()
            ->assertSee('Lihat Live Standings')
            ->assertDontSee('Lihat Live Bracket');
        $this->get(route('tournaments.standings', $pointsTournament->slug))->assertOk();
    }
}
