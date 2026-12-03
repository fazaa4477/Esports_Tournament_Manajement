<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use App\Services\RegistrationWorkflow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StageThreeRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private User $captain;
    private User $organizer;
    private Game $game;
    private Tournament $tournament;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->captain=User::create(['name'=>'Captain','email'=>'c@example.test','password'=>'password','role'=>'captain']);
        $this->organizer=User::create(['name'=>'Organizer','email'=>'o@example.test','password'=>'password','role'=>'organizer']);
        $this->game=Game::create(['name'=>'Valorant','slug'=>'valorant','scoring_type'=>'bracket','team_size'=>5]);
        $this->tournament=Tournament::create([
            'organizer_id'=>$this->organizer->id,'game_id'=>$this->game->id,'title'=>'Cup','slug'=>'cup',
            'entry_fee'=>100,'prize_pool'=>1000,'max_slots'=>2,'remaining_slots'=>2,
            'start_date'=>now()->addDays(3),'status'=>'open','closed_by_capacity'=>false,
        ]);
    }

    private function register(): Registration
    {
        return app(RegistrationWorkflow::class)->register($this->captain,$this->tournament,['name'=>'Team','tag'=>'TM','contact_phone'=>'08123','roster'=>'One, Two']);
    }

    public function test_registration_reserves_slot_and_prevents_second_active_registration(): void
    {
        $reg=$this->register();
        $this->assertSame(1,$this->tournament->fresh()->remaining_slots);
        $this->assertSame('unpaid',$reg->status);
        $this->assertEquals(3600,$reg->created_at->diffInSeconds($reg->expires_at));
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $this->register();
    }

    public function test_expired_and_rejected_attempts_can_be_retried_without_erasing_history(): void
    {
        $first=$this->register();
        $first->update(['expires_at'=>now()->subMinute()]);
        app(RegistrationWorkflow::class)->expireDue();
        $second=$this->register();
        $this->assertNotSame($first->team_id,$second->team_id);
        $this->assertSame(2,Registration::count());
        $this->assertSame(1,$this->tournament->fresh()->remaining_slots);
        $this->assertSame('expired',$first->fresh()->status);
    }

    public function test_captain_can_register_again_after_rejection_and_history_remains(): void
    {
        $first=$this->register();
        $first->update(['status'=>'rejected','slot_released_at'=>now()]);
        $this->tournament->update(['remaining_slots'=>2]);
        $second=$this->register();
        $this->assertNotSame($first->id,$second->id);
        $this->assertSame(2,Registration::whereHas('team',fn($q)=>$q->where('captain_id',$this->captain->id))->count());
    }

    public function test_expiry_releases_slot_once_and_preserves_manual_closure(): void
    {
        $reg=$this->register();
        $reg->update(['expires_at'=>now()->subMinute()]);
        $this->assertSame(1,app(RegistrationWorkflow::class)->expireDue());
        $this->assertSame(0,app(RegistrationWorkflow::class)->expireDue());
        $this->assertSame(2,$this->tournament->fresh()->remaining_slots);
        $this->assertSame('expired',$reg->fresh()->status);
        Notification::assertSentTo($this->captain,\App\Notifications\TournamentUpdateNotification::class);
    }

    public function test_manual_closed_tournament_does_not_reopen_when_slot_is_released(): void
    {
        $reg=$this->register();
        $t=$this->tournament->fresh(); $t->update(['status'=>'closed','closed_by_capacity'=>false]);
        $reg->update(['expires_at'=>now()->subMinute()]);
        app(RegistrationWorkflow::class)->expireDue();
        $this->assertSame('closed',$t->fresh()->registration_status);
        $this->assertSame('upcoming',$t->fresh()->status);
    }

    public function test_upload_after_deadline_is_rejected(): void
    {
        $reg=$this->register(); $reg->update(['expires_at'=>now()->subSecond()]);
        $this->actingAs($this->captain)->post(route('captain.registrations.proof',$reg),['proof'=>$this->proofImage()])->assertStatus(422);
        $this->assertSame('expired',$reg->fresh()->status);
    }

    public function test_rejection_releases_slot_and_approval_keeps_slot_reserved(): void
    {
        Storage::fake('local');
        $reg=$this->register();
        $this->actingAs($this->captain)->post(route('captain.registrations.proof',$reg),['proof'=>$this->proofImage()]);
        $this->actingAs($this->organizer)->post(route('organizer.registrations.approve',$reg))->assertRedirect();
        $this->assertSame(1,$this->tournament->fresh()->remaining_slots);
        Notification::assertSentTo($this->captain,\App\Notifications\TournamentUpdateNotification::class);
        $captain2=User::create(['name'=>'Captain 2','email'=>'c3@example.test','password'=>'password','role'=>'captain']);
        $reg2=app(RegistrationWorkflow::class)->register($captain2,$this->tournament,['name'=>'Team 2','tag'=>'T2','contact_phone'=>'08123','roster'=>'One']);
        $this->actingAs($captain2)->post(route('captain.registrations.proof',$reg2),['proof'=>$this->proofImage()]);
        $this->actingAs($this->organizer)->post(route('organizer.registrations.reject',$reg2),['reason'=>'Bukti tidak sesuai'])->assertRedirect();
        $this->assertSame(1,$this->tournament->fresh()->remaining_slots);
    }

    public function test_organizer_cannot_edit_another_organizers_tournament(): void
    {
        $other=User::create(['name'=>'Other','email'=>'other@example.test','password'=>'password','role'=>'organizer']);
        $this->actingAs($other)->get(route('organizer.tournaments.edit',$this->tournament->id))->assertNotFound();
    }

    public function test_captain_upload_moves_registration_to_pending_and_notifies_owner(): void
    {
        Storage::fake('local');
        $reg=$this->register();
        $this->actingAs($this->captain)->post(route('captain.registrations.proof',$reg),['proof'=>$this->proofImage()])->assertRedirect();
        $this->assertSame('pending',$reg->fresh()->status);
        $this->assertNull($reg->fresh()->expires_at);
        Notification::assertSentTo($this->organizer,\App\Notifications\TournamentUpdateNotification::class);
    }

    public function test_captain_cannot_upload_payment_proof_for_another_captains_registration(): void
    {
        $reg=$this->register();
        $other=User::create(['name'=>'Other Captain','email'=>'c2@example.test','password'=>'password','role'=>'captain']);
        $this->actingAs($other)->post(route('captain.registrations.proof',$reg),['proof'=>$this->proofImage()])->assertNotFound();
    }

    public function test_captain_payment_history_is_scoped_to_their_own_registrations(): void
    {
        $mine=$this->register();
        $other=User::create(['name'=>'Other Captain','email'=>'c4@example.test','password'=>'password','role'=>'captain']);
        $theirs=app(RegistrationWorkflow::class)->register($other,$this->tournament,['name'=>'Other Team','tag'=>'OT','contact_phone'=>'08123','roster'=>'One']);
        $this->actingAs($this->captain)->get(route('captain.payments'))->assertOk()->assertSee($mine->invoice_code)->assertDontSee($theirs->invoice_code);
    }

    private function proofImage(): UploadedFile
    {
        $png=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/2ioAAAAASUVORK5CYII=');
        return UploadedFile::fake()->createWithContent('proof.png',$png);
    }
}
