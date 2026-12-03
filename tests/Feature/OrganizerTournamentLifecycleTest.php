<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\MatchModel;
use App\Models\Registration;
use App\Models\RegistrationLog;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class OrganizerTournamentLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;
    private Game $game;
    private Tournament $tournament;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        Storage::fake('public');
        Storage::fake('local');
        $this->organizer = User::create(['name'=>'Lifecycle Organizer','email'=>'lifecycle-organizer@example.test','password'=>'password','role'=>'organizer']);
        $this->game = Game::create(['name'=>'Valorant','slug'=>'lifecycle-valorant','scoring_type'=>'bracket','team_size'=>5]);
        $this->tournament = Tournament::create([
            'organizer_id'=>$this->organizer->id,'game_id'=>$this->game->id,'title'=>'Lifecycle Cup','slug'=>'lifecycle-cup',
            'description'=>'Lifecycle test','entry_fee'=>100,'prize_pool'=>1000,'max_slots'=>4,'remaining_slots'=>4,
            'start_date'=>now()->addDays(3),'status'=>'open','closed_by_capacity'=>false,'closed_by_schedule'=>false,
            'core_players_per_team'=>5,'max_substitutes_per_team'=>2,
            'open_registration_at'=>now()->subDay(),'close_registration_at'=>now()->addDays(2),
        ]);
    }

    private function updatePayload(array $overrides = []): array
    {
        return array_merge([
            'title'=>$this->tournament->title,'game_id'=>$this->game->id,'description'=>'Lifecycle test',
            'entry_fee'=>100,'prize_pool'=>1000,'max_slots'=>4,'core_players_per_team'=>5,'max_substitutes_per_team'=>2,
            'start_date'=>now()->addDays(3)->format('Y-m-d H:i:s'),
            'open_registration_at'=>now()->subDay()->format('Y-m-d H:i:s'),
            'close_registration_at'=>now()->addDays(2)->format('Y-m-d H:i:s'),
            'status'=>'open','payment_notes'=>'',
        ], $overrides);
    }

    private function createPayload(string $title = 'New Lifecycle Cup'): array
    {
        return [
            'title'=>$title,'game_id'=>$this->game->id,'description'=>'New tournament',
            'entry_fee'=>100,'prize_pool'=>1000,'max_slots'=>4,'core_players_per_team'=>5,'max_substitutes_per_team'=>2,
            'start_date'=>now()->addDays(4)->format('Y-m-d H:i:s'),
            'open_registration_at'=>now()->subDay()->format('Y-m-d H:i:s'),
            'close_registration_at'=>now()->addDays(3)->format('Y-m-d H:i:s'),
            'status'=>'open','payment_notes'=>'','poster'=>$this->imageUpload('poster.png'),
            'qris'=>$this->imageUpload('qris.png'),
        ];
    }

    private function imageUpload(string $name): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/2ioAAAAASUVORK5CYII=');
        return UploadedFile::fake()->createWithContent($name, $png);
    }

    private function setMedia(Tournament $tournament, string $poster = 'tournaments/old-poster.jpg', string $qris = 'tournaments/old-qris.jpg'): void
    {
        Storage::disk('public')->put($poster, 'poster-content');
        Storage::disk('local')->put($qris, 'qris-content');
        $tournament->update(['poster_path'=>$poster,'qris_path'=>$qris]);
    }

    public function test_create_failure_cleans_uploaded_files_after_database_transaction_rolls_back(): void
    {
        Tournament::created(function (Tournament $tournament): void {
            if ($tournament->title === 'Exploding Create Cup') throw new RuntimeException('Simulated database write failure.');
        });

        $this->actingAs($this->organizer)->post(route('organizer.tournaments.store'),$this->createPayload('Exploding Create Cup'))
            ->assertStatus(500);

        $this->assertSame([],Storage::disk('public')->allFiles('tournaments'));
        $this->assertSame([],Storage::disk('local')->allFiles('tournaments'));
        $this->assertDatabaseMissing('tournaments',['slug'=>'exploding-create-cup']);
    }

    public function test_update_success_deletes_replaced_media_after_commit(): void
    {
        $this->setMedia($this->tournament);
        $oldPoster = $this->tournament->poster_path;
        $oldQris = $this->tournament->qris_path;
        $payload = $this->updatePayload([
            'poster'=>$this->imageUpload('new-poster.png'),
            'qris'=>$this->imageUpload('new-qris.png'),
        ]);

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),$payload)->assertRedirect();

        $this->assertNotSame($oldPoster,$this->tournament->fresh()->poster_path);
        $this->assertNotSame($oldQris,$this->tournament->fresh()->qris_path);
        Storage::disk('public')->assertMissing($oldPoster);
        Storage::disk('local')->assertMissing($oldQris);
        Storage::disk('public')->assertExists($this->tournament->fresh()->poster_path);
        Storage::disk('local')->assertExists($this->tournament->fresh()->qris_path);
    }

    public function test_update_failure_keeps_old_media_and_cleans_new_uploads(): void
    {
        $this->setMedia($this->tournament);
        $oldPoster = $this->tournament->poster_path;
        $oldQris = $this->tournament->qris_path;
        Tournament::updated(function (): void { throw new RuntimeException('Simulated database update failure.'); });

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),$this->updatePayload([
            'poster'=>$this->imageUpload('replacement-poster.png'),
            'qris'=>$this->imageUpload('replacement-qris.png'),
        ]))->assertStatus(500);

        $this->assertSame($oldPoster,$this->tournament->fresh()->poster_path);
        $this->assertSame($oldQris,$this->tournament->fresh()->qris_path);
        Storage::disk('public')->assertExists($oldPoster);
        Storage::disk('local')->assertExists($oldQris);
        $this->assertSame([$oldPoster],Storage::disk('public')->allFiles('tournaments'));
        $this->assertSame([$oldQris],Storage::disk('local')->allFiles('tournaments'));
    }

    public function test_update_without_replacement_preserves_both_media_files(): void
    {
        $this->setMedia($this->tournament);
        $poster = $this->tournament->poster_path;
        $qris = $this->tournament->qris_path;

        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),$this->updatePayload())->assertRedirect();

        $this->assertSame($poster,$this->tournament->fresh()->poster_path);
        $this->assertSame($qris,$this->tournament->fresh()->qris_path);
        Storage::disk('public')->assertExists($poster);
        Storage::disk('local')->assertExists($qris);
    }

    public function test_delete_success_cleans_only_unreferenced_tournament_media(): void
    {
        $this->setMedia($this->tournament);
        $other = Tournament::create([
            'organizer_id'=>$this->organizer->id,'game_id'=>$this->game->id,'title'=>'Shared Media Cup','slug'=>'shared-media-cup',
            'description'=>'Shared file test','entry_fee'=>0,'prize_pool'=>0,'max_slots'=>2,'remaining_slots'=>2,
            'start_date'=>now()->addDays(4),'status'=>'open','poster_path'=>$this->tournament->poster_path,
            'core_players_per_team'=>5,'max_substitutes_per_team'=>0,
            'open_registration_at'=>now()->subDay(),'close_registration_at'=>now()->addDays(2),
        ]);
        $poster = $this->tournament->poster_path;
        $qris = $this->tournament->qris_path;

        $this->actingAs($this->organizer)->delete(route('organizer.tournaments.destroy',$this->tournament))->assertRedirect();

        $this->assertDatabaseMissing('tournaments',['id'=>$this->tournament->id]);
        $this->assertDatabaseHas('tournaments',['id'=>$other->id,'poster_path'=>$poster]);
        Storage::disk('public')->assertExists($poster);
        Storage::disk('local')->assertMissing($qris);
    }

    public function test_delete_failure_keeps_database_record_and_all_media(): void
    {
        $this->setMedia($this->tournament);
        $poster = $this->tournament->poster_path;
        $qris = $this->tournament->qris_path;
        Tournament::deleted(function (): void { throw new RuntimeException('Simulated database delete failure.'); });

        $this->actingAs($this->organizer)->delete(route('organizer.tournaments.destroy',$this->tournament))->assertStatus(500);

        $this->assertDatabaseHas('tournaments',['id'=>$this->tournament->id]);
        Storage::disk('public')->assertExists($poster);
        Storage::disk('local')->assertExists($qris);
    }

    public function test_finished_requires_at_least_one_match_and_every_match_completed(): void
    {
        $this->actingAs($this->organizer)->post(route('organizer.tournaments.store'),array_merge(
            $this->createPayload('Premature Finished Cup'), ['status'=>'finished']
        ))->assertSessionHasErrors('status');
        $this->assertDatabaseMissing('tournaments',['slug'=>'premature-finished-cup']);

        $payload = $this->updatePayload(['status'=>'finished']);
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),$payload)
            ->assertSessionHasErrors('status');

        $match = MatchModel::create(['tournament_id'=>$this->tournament->id,'round_name'=>'Final','status'=>'scheduled']);
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),$payload)
            ->assertSessionHasErrors('status');
        $this->assertSame('upcoming',$this->tournament->fresh()->status);

        $match->update(['status'=>MatchModel::STATUS_COMPLETED]);
        $this->actingAs($this->organizer)->get(route('organizer.tournaments.edit',$this->tournament))
            ->assertOk()->assertSee('value="finished"', false);
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),$payload)->assertRedirect();
        $this->assertSame('finished',$this->tournament->fresh()->status);
    }

    public function test_reopen_action_is_owner_only_and_changes_only_tournament_status(): void
    {
        $captain = User::create(['name'=>'History Captain','email'=>'history-captain@example.test','password'=>'password','role'=>'captain']);
        $team = Team::create(['captain_id'=>$captain->id,'tournament_id'=>$this->tournament->id,'name'=>'History Team','tag'=>'HT','contact_phone'=>'08123456789','roster'=>'Player']);
        $verifiedAt = now()->subHour()->startOfSecond();
        $registration = Registration::create([
            'team_id'=>$team->id,'tournament_id'=>$this->tournament->id,'invoice_code'=>'LIFE-REOPEN-1','amount_paid'=>100,
            'status'=>'verified','verified_at'=>$verifiedAt,'slot_released_at'=>null,
        ]);
        $log = RegistrationLog::create(['registration_id'=>$registration->id,'user_id'=>$captain->id,'new_status'=>'verified','note'=>'Keep this history']);
        $this->actingAs($this->organizer)->post(route('organizer.tournaments.reopen',$this->tournament))->assertStatus(422);
        $this->assertSame('upcoming',$this->tournament->fresh()->status);
        $this->tournament->update(['status'=>'finished']);
        $remainingSlots = $this->tournament->remaining_slots;

        $other = User::create(['name'=>'Other Organizer','email'=>'other-lifecycle-organizer@example.test','password'=>'password','role'=>'organizer']);
        $this->actingAs($other)->post(route('organizer.tournaments.reopen',$this->tournament))->assertNotFound();
        $this->assertSame('finished',$this->tournament->fresh()->status);

        $this->actingAs($this->organizer)->get(route('organizer.tournaments.show',$this->tournament))
            ->assertOk()->assertSee('Buka Kembali Turnamen');
        $this->actingAs($this->organizer)->post(route('organizer.tournaments.reopen',$this->tournament))->assertRedirect();

        $this->assertSame('ongoing',$this->tournament->fresh()->status);
        $this->assertSame($remainingSlots,$this->tournament->fresh()->remaining_slots);
        $this->assertSame('verified',$registration->fresh()->status);
        $this->assertEquals($verifiedAt,$registration->fresh()->verified_at);
        $this->assertSame($log->id,$registration->fresh()->logs()->sole()->id);
        $this->assertSame(0,$captain->notifications()->count());
        Notification::assertNothingSent();
    }
}
