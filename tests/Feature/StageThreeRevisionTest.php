<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Announcement;
use App\Models\MatchModel;
use App\Models\Registration;
use App\Models\RegistrationLog;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use App\Notifications\TournamentUpdateNotification;
use App\Services\RegistrationWorkflow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class StageThreeRevisionTest extends TestCase
{
    use RefreshDatabase;

    private User $captain;
    private User $organizer;
    private User $otherOrganizer;
    private Game $game;
    private Tournament $tournament;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->captain = User::create(['name'=>'Captain','email'=>'captain-rev@example.test','password'=>'password','role'=>'captain']);
        $this->organizer = User::create(['name'=>'Organizer','email'=>'organizer-rev@example.test','password'=>'password','role'=>'organizer']);
        $this->otherOrganizer = User::create(['name'=>'Other Organizer','email'=>'other-organizer-rev@example.test','password'=>'password','role'=>'organizer']);
        $this->game = Game::create(['name'=>'Valorant','slug'=>'valorant-rev','scoring_type'=>'bracket','team_size'=>2]);
        $this->tournament = Tournament::create([
            'organizer_id'=>$this->organizer->id,'game_id'=>$this->game->id,'title'=>'Revision Cup','slug'=>'revision-cup',
            'description'=>'Turnamen pengujian','entry_fee'=>10000,'prize_pool'=>100000,'max_slots'=>4,'remaining_slots'=>4,
            'start_date'=>now()->addDays(3),'status'=>'open','closed_by_capacity'=>false,
            'core_players_per_team'=>2,'max_substitutes_per_team'=>1,
            'open_registration_at'=>now()->subDay(),'close_registration_at'=>now()->addDay(),
        ]);
    }

    private function playerInput(int $starters = 2, int $reserves = 0): array
    {
        $players=[];
        for ($i=0; $i<$starters; $i++) $players[]=['name'=>"Starter $i",'nickname'=>"S$i",'role'=>'Flex','type'=>'starter'];
        for ($i=0; $i<$reserves; $i++) $players[]=['name'=>"Reserve $i",'nickname'=>"R$i",'role'=>'Sub','type'=>'reserve'];
        return ['name'=>'Roster Team','tag'=>'RT','contact_phone'=>'0812345678','players'=>$players];
    }

    private function register(): Registration
    {
        return app(RegistrationWorkflow::class)->register($this->captain,$this->tournament,$this->playerInput());
    }

    private function proofImage(): UploadedFile
    {
        $png=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/2ioAAAAASUVORK5CYII=');
        return UploadedFile::fake()->createWithContent('proof.png',$png);
    }

    public function test_registration_form_persists_exact_starters_and_optional_reserve(): void
    {
        $this->actingAs($this->captain)->get(route('tournaments.register.form',$this->tournament))->assertOk()->assertSee('Pemain Inti 1')->assertSee('Pemain Cadangan');
        $this->actingAs($this->captain)->post(route('tournaments.register',$this->tournament),$this->playerInput(2,1))->assertRedirect(route('captain.payments'));
        $team=Team::firstOrFail();
        $this->assertSame(2,$team->players()->where('player_type','starter')->count());
        $this->assertSame(1,$team->players()->where('player_type','reserve')->count());
        $this->assertSame(3,$this->tournament->fresh()->remaining_slots);
        $this->actingAs($this->organizer)->get(route('organizer.tournaments.show',$this->tournament))->assertOk()->assertSee('Starter 0')->assertSee('Reserve 0');
    }

    public function test_registration_rejects_wrong_starter_count_and_excess_reserves(): void
    {
        $this->actingAs($this->captain)->post(route('tournaments.register',$this->tournament),$this->playerInput(1))->assertSessionHasErrors('players');
        $this->actingAs($this->captain)->post(route('tournaments.register',$this->tournament),$this->playerInput(2,2))->assertSessionHasErrors('players');
        $this->assertSame(0,Team::count());
        $this->assertSame(4,$this->tournament->fresh()->remaining_slots);
    }

    public function test_locked_registration_rechecks_player_limits_after_concurrent_organizer_update(): void
    {
        $this->tournament->update(['core_players_per_team'=>3,'max_substitutes_per_team'=>0]);
        try {
            app(RegistrationWorkflow::class)->register($this->captain,$this->tournament,$this->playerInput(2,1));
            $this->fail('Roster dari batas konfigurasi lama seharusnya ditolak.');
        } catch (\Illuminate\Validation\ValidationException $exception) {
            $this->assertArrayHasKey('players',$exception->errors());
        }
        $this->assertSame(0,Team::count());
        $this->assertSame(4,$this->tournament->fresh()->remaining_slots);
    }

    public function test_registration_is_denied_before_and_at_closed_registration_time(): void
    {
        $this->tournament->update(['open_registration_at'=>now()->addMinute()]);
        $this->actingAs($this->captain)->post(route('tournaments.register',$this->tournament),$this->playerInput())->assertSessionHasErrors('tournament');
        $this->tournament->update(['open_registration_at'=>now()->subDay(),'close_registration_at'=>now()]);
        $this->actingAs($this->captain)->post(route('tournaments.register',$this->tournament),$this->playerInput())->assertSessionHasErrors('tournament');
        $this->assertSame(4,$this->tournament->fresh()->remaining_slots);
    }

    public function test_expiry_on_exact_deadline_runs_once_and_notifies_captain(): void
    {
        $registration=$this->register();
        $registration->update(['expires_at'=>now()]);
        $this->assertSame(1,app(RegistrationWorkflow::class)->expireDue());
        $this->assertSame(0,app(RegistrationWorkflow::class)->expireDue());
        $this->assertSame('expired',$registration->fresh()->status);
        $this->assertSame(4,$this->tournament->fresh()->remaining_slots);
        Notification::assertSentTo($this->captain,TournamentUpdateNotification::class);
    }

    public function test_expired_upload_is_rejected_and_registration_is_expired(): void
    {
        $registration=$this->register();
        $registration->update(['expires_at'=>now()->subSecond()]);
        Storage::fake('local');
        $this->actingAs($this->captain)->post(route('captain.registrations.proof',$registration),['proof'=>$this->proofImage()])->assertStatus(422);
        $this->assertSame('expired',$registration->fresh()->status);
        $this->assertSame(4,$this->tournament->fresh()->remaining_slots);
    }

    public function test_organizer_can_cancel_verification_without_releasing_slot_and_cannot_after_start(): void
    {
        $registration=$this->register();
        $registration->update(['status'=>'verified','verified_at'=>now()]);
        $this->actingAs($this->organizer)->post(route('organizer.registrations.cancel-verification',$registration))->assertRedirect();
        $this->assertSame('pending',$registration->fresh()->status);
        $this->assertNull($registration->fresh()->verified_at);
        $this->assertSame(3,$this->tournament->fresh()->remaining_slots);
        $this->assertDatabaseHas('registration_logs',['registration_id'=>$registration->id,'old_status'=>'verified','new_status'=>'pending']);
        Notification::assertSentTo($this->captain,TournamentUpdateNotification::class);
        $this->tournament->update(['status'=>'ongoing']);
        $registration->update(['status'=>'verified']);
        $this->actingAs($this->organizer)->post(route('organizer.registrations.cancel-verification',$registration))->assertStatus(422);
    }

    public function test_only_owner_can_view_payment_proof_and_denial_keeps_captain_signed_in(): void
    {
        Storage::fake('local');
        $registration=$this->register();
        $registration->update(['proof_path'=>'payment-proofs/secure.png']);
        Storage::disk('local')->put('payment-proofs/secure.png','proof-data');
        $this->actingAs($this->captain)->get(route('captain.registrations.proof.show',$registration))->assertOk();
        $this->actingAs($this->otherOrganizer)->get(route('organizer.registrations.proof',$registration))->assertNotFound();
        $this->assertAuthenticatedAs($this->otherOrganizer);
        $this->actingAs($this->organizer)->get(route('organizer.registrations.proof',$registration))->assertOk();
        $other=User::create(['name'=>'Another Captain','email'=>'another-captain-rev@example.test','password'=>'password','role'=>'captain']);
        $this->actingAs($other)->get(route('captain.registrations.proof.show',$registration))->assertNotFound();
        $this->assertAuthenticatedAs($other);
    }

    public function test_captain_can_view_only_qris_for_a_tournament_they_registered_in(): void
    {
        Storage::fake('local');
        $this->register();
        Storage::disk('local')->put('tournaments/qris.png','qris-data');
        $this->tournament->update(['qris_path'=>'tournaments/qris.png']);
        $this->actingAs($this->captain)->get(route('captain.tournaments.qris',$this->tournament))->assertOk();
        $other=User::create(['name'=>'No Registration','email'=>'no-reg-rev@example.test','password'=>'password','role'=>'captain']);
        $this->actingAs($other)->get(route('captain.tournaments.qris',$this->tournament))->assertNotFound();
    }

    public function test_legacy_public_payment_media_can_be_copied_then_removed_after_verification(): void
    {
        Storage::fake('public'); Storage::fake('local');
        $registration=$this->register();
        $registration->update(['proof_path'=>'payment-proofs/legacy-proof.png']);
        $this->tournament->update(['qris_path'=>'tournaments/legacy-qris.png']);
        Storage::disk('public')->put('payment-proofs/legacy-proof.png','proof-content');
        Storage::disk('public')->put('payment-proofs/unreferenced.png','orphan-proof-content');
        Storage::disk('public')->put('tournaments/legacy-qris.png','qris-content');

        $this->artisan('payments:secure-legacy-media')->assertSuccessful();
        Storage::disk('local')->assertExists('payment-proofs/legacy-proof.png');
        Storage::disk('public')->assertExists('payment-proofs/legacy-proof.png');
        Storage::disk('public')->assertExists('payment-proofs/unreferenced.png');
        $this->artisan('payments:secure-legacy-media',['--delete-public'=>true])->assertSuccessful();
        Storage::disk('public')->assertMissing('payment-proofs/legacy-proof.png');
        Storage::disk('public')->assertMissing('payment-proofs/unreferenced.png');
        Storage::disk('public')->assertMissing('tournaments/legacy-qris.png');
        Storage::disk('local')->assertExists('tournaments/legacy-qris.png');
        $this->artisan('payments:secure-legacy-media',['--delete-public'=>true])->assertSuccessful();
    }

    public function test_legacy_media_command_fails_for_missing_file_and_preserves_other_public_files(): void
    {
        Storage::fake('public'); Storage::fake('local');
        $registration=$this->register();
        $registration->update(['proof_path'=>'payment-proofs/missing.png']);
        Storage::disk('public')->put('payment-proofs/valid.png','valid-content');
        $this->artisan('payments:secure-legacy-media',['--delete-public'=>true])
            ->assertExitCode(1)
            ->expectsOutputToContain('Tidak ditemukan di kedua disk: 1');
        Storage::disk('public')->assertExists('payment-proofs/valid.png');
        Storage::disk('local')->assertExists('payment-proofs/valid.png');
    }

    public function test_legacy_media_command_hash_checks_private_only_files(): void
    {
        Storage::fake('public'); Storage::fake('local');
        $registration=$this->register();
        $registration->update(['proof_path'=>'payment-proofs/already-private.png']);
        Storage::disk('local')->put('payment-proofs/already-private.png','private-proof');
        $this->artisan('payments:secure-legacy-media')->assertSuccessful()->expectsOutputToContain('Dilewati (sudah privat/cocok): 1');
        Storage::disk('local')->assertExists('payment-proofs/already-private.png');
        Storage::disk('public')->assertMissing('payment-proofs/already-private.png');
    }

    public function test_shared_poster_payment_path_is_repointed_privately_without_deleting_poster(): void
    {
        Storage::fake('public'); Storage::fake('local');
        $registration=$this->register();
        $shared='tournaments/shared.png';
        $registration->update(['proof_path'=>$shared]);
        $this->tournament->update(['poster_path'=>$shared,'qris_path'=>$shared]);
        $second=Tournament::create([
            'organizer_id'=>$this->organizer->id,'game_id'=>$this->game->id,'title'=>'Second Legacy Cup','slug'=>'second-legacy-cup',
            'description'=>'Legacy','entry_fee'=>0,'prize_pool'=>0,'max_slots'=>2,'remaining_slots'=>2,
            'start_date'=>now()->addDays(3),'status'=>'open','qris_path'=>'tournaments/separate-qris.png',
            'core_players_per_team'=>2,'max_substitutes_per_team'=>0,
            'open_registration_at'=>now()->subDay(),'close_registration_at'=>now()->addDay(),
        ]);
        Storage::disk('public')->put($shared,'poster-and-payment');
        Storage::disk('public')->put('tournaments/separate-qris.png','separate-qris');

        $this->artisan('payments:secure-legacy-media',['--delete-public'=>true])->assertExitCode(1);
        $privatePath=$registration->fresh()->proof_path;
        $this->assertNotSame($shared,$privatePath);
        $this->assertSame($privatePath,$this->tournament->fresh()->qris_path);
        $this->assertSame($shared,$this->tournament->fresh()->poster_path);
        $this->assertStringStartsWith('payment-media/legacy/',$privatePath);
        Storage::disk('local')->assertExists($privatePath);
        Storage::disk('public')->assertExists($shared);
        // The path conflict prevents deletion of any public copies on this run.
        Storage::disk('public')->assertExists('tournaments/separate-qris.png');

        $this->artisan('payments:secure-legacy-media',['--delete-public'=>true])->assertSuccessful();
        Storage::disk('public')->assertExists($shared);
        Storage::disk('public')->assertMissing('tournaments/separate-qris.png');
        $this->assertSame('tournaments/separate-qris.png',$second->fresh()->qris_path);
    }

    public function test_legacy_media_hash_mismatch_is_failure_and_never_deletes_source(): void
    {
        Storage::fake('public'); Storage::fake('local');
        $registration=$this->register();
        $registration->update(['proof_path'=>'payment-proofs/hash-conflict.png']);
        Storage::disk('public')->put('payment-proofs/hash-conflict.png','public-version');
        Storage::disk('local')->put('payment-proofs/hash-conflict.png','different-private-version');
        $this->artisan('payments:secure-legacy-media',['--delete-public'=>true])->assertExitCode(1);
        Storage::disk('public')->assertExists('payment-proofs/hash-conflict.png');
        Storage::disk('local')->assertExists('payment-proofs/hash-conflict.png');
    }

    public function test_legacy_media_copy_failure_leaves_public_source_untouched(): void
    {
        Storage::fake('public'); Storage::fake('local');
        $registration=$this->register();
        $registration->update(['proof_path'=>'payment-proofs/copy-fail.png']);
        Storage::disk('public')->put('payment-proofs/copy-fail.png','source-content');
        Storage::disk('local')->put('payment-proofs','a-file-blocking-directory-creation');
        $this->artisan('payments:secure-legacy-media',['--delete-public'=>true])->assertExitCode(1);
        Storage::disk('public')->assertExists('payment-proofs/copy-fail.png');
    }

    public function test_reject_requires_a_reason_and_releases_slot_once(): void
    {
        Storage::fake('local');
        $registration=$this->register();
        $this->actingAs($this->captain)->post(route('captain.registrations.proof',$registration),['proof'=>$this->proofImage()])->assertRedirect();
        $this->actingAs($this->organizer)->post(route('organizer.registrations.reject',$registration),[])->assertSessionHasErrors('reason');
        $this->actingAs($this->organizer)->post(route('organizer.registrations.reject',$registration),['reason'=>'Bukti tidak valid'])->assertRedirect();
        $this->assertSame('rejected',$registration->fresh()->status);
        $this->assertSame(4,$this->tournament->fresh()->remaining_slots);
        $this->assertSame(1,$registration->fresh()->logs()->where('new_status','rejected')->count());
    }

    public function test_schedule_closes_tournament_without_reopening_it_on_slot_release(): void
    {
        $registration=$this->register();
        $this->tournament->update(['close_registration_at'=>now()->subSecond()]);
        app(RegistrationWorkflow::class)->syncRegistrationWindows();
        $this->assertSame('closed',$this->tournament->fresh()->status);
        $this->assertTrue($this->tournament->fresh()->closed_by_schedule);
        $registration->update(['expires_at'=>now()->subSecond()]);
        app(RegistrationWorkflow::class)->expireDue();
        $this->assertSame('closed',$this->tournament->fresh()->status);
        $this->assertTrue($this->tournament->fresh()->closed_by_schedule);
    }

    public function test_scheduler_opens_inside_registration_window_but_preserves_manual_closure(): void
    {
        $this->tournament->update([
            'status'=>'closed','closed_by_schedule'=>true,'closed_by_capacity'=>false,
            'open_registration_at'=>now()->addHour(),'close_registration_at'=>now()->addHours(2),
        ]);
        $this->travel(1)->hours();
        app(RegistrationWorkflow::class)->syncRegistrationWindows();
        $this->assertSame('open',$this->tournament->fresh()->status);
        $this->assertFalse($this->tournament->fresh()->closed_by_schedule);

        $this->tournament->fresh()->update(['status'=>'closed','closed_by_schedule'=>false,'closed_by_capacity'=>false]);
        app(RegistrationWorkflow::class)->syncRegistrationWindows();
        $this->assertSame('closed',$this->tournament->fresh()->status);
        $this->assertFalse($this->tournament->fresh()->closed_by_schedule);
    }

    public function test_public_standings_and_bracket_are_separate_and_type_scoped(): void
    {
        $this->get(route('tournaments.show',$this->tournament->slug))->assertOk()->assertSee('Lihat Live Bracket')->assertDontSee('Bagan Pertandingan (Single Elimination)')->assertDontSee('Bagan Pertandingan Belum Dibuat');
        $this->get(route('tournaments.bracket',$this->tournament->slug))->assertOk();
        $this->get(route('tournaments.standings',$this->tournament->slug))->assertNotFound();
        $points=Game::create(['name'=>'Free Fire','slug'=>'free-fire-rev','scoring_type'=>'points','team_size'=>4]);
        $pointsTournament=Tournament::create([
            'organizer_id'=>$this->organizer->id,'game_id'=>$points->id,'title'=>'Points Cup','slug'=>'points-cup',
            'description'=>'Points','entry_fee'=>0,'prize_pool'=>500,'max_slots'=>4,'remaining_slots'=>4,
            'start_date'=>now()->addDays(3),'status'=>'open','core_players_per_team'=>4,'max_substitutes_per_team'=>0,
            'open_registration_at'=>now()->subDay(),'close_registration_at'=>now()->addDay(),
        ]);
        $scoreCaptain=User::create(['name'=>'Scorer','email'=>'scorer-rev@example.test','password'=>'password','role'=>'captain']);
        $team=Team::create(['captain_id'=>$scoreCaptain->id,'tournament_id'=>$pointsTournament->id,'name'=>'Scoring Team','tag'=>'ST','contact_phone'=>'0800','roster'=>'Legacy']);
        $pointsTournament->roundScores()->create(['team_id'=>$team->id,'round_number'=>1,'placement_points'=>10,'kill_points'=>5,'total_round_points'=>15]);
        $pointsTournament->roundScores()->create(['team_id'=>$team->id,'round_number'=>2,'placement_points'=>8,'kill_points'=>7,'total_round_points'=>15]);
        $this->get(route('tournaments.show',$pointsTournament->slug))->assertOk()->assertSee('Lihat Live Standings')->assertDontSee('Informasi Kompetisi');
        $this->get(route('tournaments.standings',$pointsTournament->slug))->assertOk()->assertSee('Scoring Team')->assertSee('30');
    }

    public function test_organizer_form_renders_and_creation_requires_uploads_and_registration_settings(): void
    {
        Storage::fake('public'); Storage::fake('local');
        $this->actingAs($this->organizer)->get(route('organizer.tournaments.create'))->assertOk()->assertSee('Open Registration')->assertSee('Pemain inti per tim');
        $poster=$this->proofImage(); $poster->name='poster.png';
        $qris=$this->proofImage(); $qris->name='qris.png';
        $payload=[
            'title'=>'Scheduled Cup','game_id'=>$this->game->id,'description'=>'Required description','entry_fee'=>5000,'prize_pool'=>100000,
            'max_slots'=>8,'core_players_per_team'=>5,'max_substitutes_per_team'=>2,
            'start_date'=>now()->addDays(5)->format('Y-m-d H:i:s'),'open_registration_at'=>now()->addHour()->format('Y-m-d H:i:s'),
            'close_registration_at'=>now()->addDays(2)->format('Y-m-d H:i:s'),'status'=>'open','payment_notes'=>'',
            'poster'=>$poster,'qris'=>$qris,
        ];
        $this->actingAs($this->organizer)->post(route('organizer.tournaments.store'),$payload)->assertRedirect();
        $created=Tournament::where('slug','scheduled-cup')->firstOrFail();
        $this->assertSame(5,$created->core_players_per_team);
        $this->assertSame(2,$created->max_substitutes_per_team);
        $this->assertSame('closed',$created->status);
        $this->assertTrue($created->closed_by_schedule);
        Storage::disk('local')->assertExists($created->qris_path);
    }

    public function test_organizer_cannot_reduce_capacity_below_reserved_teams_and_recomputes_remaining_slots(): void
    {
        app(RegistrationWorkflow::class)->register($this->captain,$this->tournament,$this->playerInput());
        $second=User::create(['name'=>'Second Captain','email'=>'second-captain-rev@example.test','password'=>'password','role'=>'captain']);
        app(RegistrationWorkflow::class)->register($second,$this->tournament,$this->playerInput());
        $payload=[
            'title'=>$this->tournament->title,'game_id'=>$this->game->id,'description'=>$this->tournament->description,
            'entry_fee'=>10000,'prize_pool'=>100000,'max_slots'=>1,'core_players_per_team'=>2,'max_substitutes_per_team'=>1,
            'start_date'=>now()->addDays(3)->format('Y-m-d H:i:s'),'open_registration_at'=>now()->subDay()->format('Y-m-d H:i:s'),
            'close_registration_at'=>now()->addDay()->format('Y-m-d H:i:s'),'status'=>'open','payment_notes'=>'',
        ];
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),$payload)->assertSessionHasErrors('max_slots');
        $payload['max_slots']=5;
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),$payload)->assertRedirect();
        $this->assertSame(3,$this->tournament->fresh()->remaining_slots);
    }

    public function test_editing_a_scheduled_closed_tournament_preserves_its_scheduled_opening(): void
    {
        $this->tournament->update([
            'title'=>'Scheduled Cup','status'=>'closed','closed_by_schedule'=>true,
            'open_registration_at'=>now()->addHour(),'close_registration_at'=>now()->addDays(2),
        ]);
        $payload=[
            'title'=>'Scheduled Cup','game_id'=>$this->game->id,'description'=>'Turnamen pengujian yang diperbarui',
            'entry_fee'=>10000,'prize_pool'=>100000,'max_slots'=>4,'core_players_per_team'=>2,'max_substitutes_per_team'=>1,
            'start_date'=>now()->addDays(3)->format('Y-m-d H:i:s'),'open_registration_at'=>now()->addHour()->format('Y-m-d H:i:s'),
            'close_registration_at'=>now()->addDays(2)->format('Y-m-d H:i:s'),'status'=>'closed','payment_notes'=>'',
        ];
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),$payload)->assertRedirect();
        $this->assertTrue($this->tournament->fresh()->closed_by_schedule);
        $this->travel(1)->hours();
        app(RegistrationWorkflow::class)->syncRegistrationWindows();
        $this->assertSame('open',$this->tournament->fresh()->status);
    }

    public function test_manual_close_selected_during_edit_is_not_reopened_by_returned_slot(): void
    {
        $registration=$this->register();
        $payload=[
            'title'=>$this->tournament->title,'game_id'=>$this->game->id,'description'=>$this->tournament->description,
            'entry_fee'=>10000,'prize_pool'=>100000,'max_slots'=>4,'core_players_per_team'=>2,'max_substitutes_per_team'=>1,
            'start_date'=>now()->addDays(3)->format('Y-m-d H:i:s'),'open_registration_at'=>now()->subDay()->format('Y-m-d H:i:s'),
            'close_registration_at'=>now()->addDay()->format('Y-m-d H:i:s'),'status'=>'closed','manual_close'=>1,'payment_notes'=>'',
        ];
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update',$this->tournament),$payload)->assertRedirect();
        $registration->update(['expires_at'=>now()->subSecond()]);
        app(RegistrationWorkflow::class)->expireDue();
        $this->assertSame('closed',$this->tournament->fresh()->status);
        $this->assertFalse($this->tournament->fresh()->closed_by_capacity);
    }

    public function test_open_payment_page_expires_registration_before_rendering_current_status(): void
    {
        $registration=$this->register();
        $registration->update(['expires_at'=>now()->subSecond()]);
        $this->actingAs($this->captain)->get(route('captain.payments',['registration'=>$registration->id]))->assertOk()->assertSee('Kedaluwarsa')->assertSee('Waktu pembayaran telah habis')->assertDontSee('Unggah Bukti Pembayaran');
        $this->assertSame('expired',$registration->fresh()->status);
    }

    public function test_notification_panel_has_unread_badge_and_correct_registration_link(): void
    {
        $registration=$this->register();
        $this->captain->notifications()->create([
            'id'=>(string) Str::uuid(), 'type'=>TournamentUpdateNotification::class,
            'data'=>['event'=>'expired','registration_id'=>$registration->id,'invoice_code'=>$registration->invoice_code,'tournament'=>$this->tournament->title,'url'=>route('captain.payments',['registration'=>$registration->id])],
        ]);
        $this->actingAs($this->captain)->get(route('home'))->assertOk()
            ->assertSee('notifications')
            ->assertSee('1 belum dibaca')
            ->assertSee(route('captain.notifications.open',$this->captain->notifications()->first()->id))
            ->assertSee('aria-expanded="false"',false)
            ->assertSee('aria-hidden="true"',false)
            ->assertSee('display:none',false)
            ->assertSee('transform:translateX(100%)',false);
        $url=$this->captain->notifications()->first()->data['url'];
        $this->assertStringContainsString('registration='.$registration->id,$url);
        $notification=$this->captain->notifications()->first();
        $this->actingAs($this->captain)->get(route('captain.notifications.open',$notification->id))->assertRedirect($url);
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_notification_drawer_starts_closed_for_organizer_layout(): void
    {
        $this->actingAs($this->organizer)->get(route('organizer.dashboard'))
            ->assertOk()
            ->assertSee('data-notification-overlay',false)
            ->assertSee('aria-expanded="false"',false)
            ->assertSee('display:none',false)
            ->assertSee('transform:translateX(100%)',false);
    }

    public function test_organizer_can_delete_only_an_empty_tournament(): void
    {
        $this->actingAs($this->organizer)->delete(route('organizer.tournaments.destroy',$this->tournament))
            ->assertRedirect(route('organizer.tournaments'))
            ->assertSessionHas('success','Turnamen dihapus.');
        $this->assertDatabaseMissing('tournaments',['id'=>$this->tournament->id]);
    }

    public function test_tournament_with_any_registration_history_cannot_be_deleted(): void
    {
        $registration=$this->register();

        foreach (['unpaid','pending','verified','rejected','expired'] as $status) {
            $registration->update(['status'=>$status,'proof_path'=>$status==='unpaid'?null:'payment-proofs/'.$status.'.png']);
            $this->actingAs($this->organizer)->delete(route('organizer.tournaments.destroy',$this->tournament))
                ->assertSessionHasErrors('tournament');
            $this->assertDatabaseHas('registrations',['id'=>$registration->id,'status'=>$status]);
            $this->assertDatabaseHas('tournaments',['id'=>$this->tournament->id]);
        }
    }

    public function test_match_announcement_and_activity_notifications_block_tournament_deletion(): void
    {
        MatchModel::create(['tournament_id'=>$this->tournament->id,'round_name'=>'Final']);
        $this->actingAs($this->organizer)->delete(route('organizer.tournaments.destroy',$this->tournament))->assertSessionHasErrors('tournament');

        MatchModel::query()->delete();
        Announcement::create(['tournament_id'=>$this->tournament->id,'organizer_id'=>$this->organizer->id,'title'=>'Info','content'=>'Tournament update']);
        $this->actingAs($this->organizer)->delete(route('organizer.tournaments.destroy',$this->tournament))->assertSessionHasErrors('tournament');

        Announcement::query()->delete();
        $this->organizer->notifications()->create([
            'id'=>(string) Str::uuid(), 'type'=>TournamentUpdateNotification::class,
            'data'=>['event'=>'announcement','tournament_id'=>$this->tournament->id,'tournament'=>$this->tournament->title],
        ]);
        $this->actingAs($this->organizer)->delete(route('organizer.tournaments.destroy',$this->tournament))->assertSessionHasErrors('tournament');
        $this->assertDatabaseHas('tournaments',['id'=>$this->tournament->id]);
    }

    public function test_other_organizer_cannot_delete_tournament_by_direct_url(): void
    {
        $this->actingAs($this->otherOrganizer)->delete(route('organizer.tournaments.destroy',$this->tournament))->assertNotFound();
        $this->assertDatabaseHas('tournaments',['id'=>$this->tournament->id]);
    }

    public function test_organizer_ownership_proof_and_edit_are_scoped(): void
    {
        $this->actingAs($this->otherOrganizer)->get(route('organizer.tournaments.edit',$this->tournament))->assertNotFound();
        $this->actingAs($this->otherOrganizer)->get(route('organizer.tournaments.show',$this->tournament))->assertNotFound();
    }
}
