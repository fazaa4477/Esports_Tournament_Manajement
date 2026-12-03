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

class StageFiveVerificationLockTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;
    private User $captain;
    private Game $game;
    private Tournament $tournament;
    private int $registrationNumber = 0;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->organizer = User::create(['name' => 'Organizer', 'email' => 'stage5-organizer@example.test', 'password' => 'password', 'role' => 'organizer']);
        $this->captain = User::create(['name' => 'Captain', 'email' => 'stage5-captain@example.test', 'password' => 'password', 'role' => 'captain']);
        $this->game = Game::create(['name' => 'Valorant', 'slug' => 'stage5-valorant', 'scoring_type' => 'bracket', 'team_size' => 5]);
        $this->tournament = Tournament::create([
            'organizer_id' => $this->organizer->id, 'game_id' => $this->game->id, 'title' => 'Stage Five Cup', 'slug' => 'stage-five-cup',
            'description' => 'Tournament test', 'entry_fee' => 100, 'prize_pool' => 1000,
            'max_slots' => 4, 'remaining_slots' => 3, 'start_date' => now()->addDay(), 'status' => 'open',
            'closed_by_capacity' => false, 'closed_by_schedule' => false, 'core_players_per_team' => 5, 'max_substitutes_per_team' => 2,
            'open_registration_at' => now()->subDay(), 'close_registration_at' => now()->addHours(12),
        ]);
    }

    private function registration(string $status = 'pending'): Registration
    {
        $number = ++$this->registrationNumber;
        $captain = User::create([
            'name' => 'Captain ' . $number, 'email' => 'stage5-captain-' . $number . '@example.test',
            'password' => 'password', 'role' => 'captain',
        ]);
        $team = Team::create([
            'captain_id' => $captain->id, 'tournament_id' => $this->tournament->id,
            'name' => 'Stage Five Team ' . $number, 'tag' => 'S' . $number, 'contact_phone' => '08123456789', 'roster' => 'Player One',
        ]);

        return Registration::create([
            'team_id' => $team->id, 'tournament_id' => $this->tournament->id,
            'invoice_code' => 'S5-' . $number, 'amount_paid' => 100, 'status' => $status,
            'verified_at' => $status === 'verified' ? now()->subHour() : null,
        ]);
    }

    public function test_pending_approval_and_rejection_are_allowed_before_start(): void
    {
        $approved = $this->registration('pending');
        $rejected = $this->registration('pending');

        $this->actingAs($this->organizer)->post(route('organizer.registrations.approve', $approved))->assertRedirect();
        $this->actingAs($this->organizer)->post(route('organizer.registrations.reject', $rejected), ['reason' => 'Bukti tidak valid'])->assertRedirect();

        $this->assertSame('verified', $approved->fresh()->status);
        $this->assertSame('rejected', $rejected->fresh()->status);
    }

    public function test_cancel_verification_is_allowed_before_start_and_unpaid_has_no_action(): void
    {
        $verified = $this->registration('verified');
        $unpaid = $this->registration('unpaid');

        $this->actingAs($this->organizer)->get(route('organizer.payments'))->assertOk()
            ->assertSee('Batalkan Verifikasi')->assertDontSee('Setujui');
        $this->actingAs($this->organizer)->post(route('organizer.registrations.cancel-verification', $verified))->assertRedirect();
        $this->actingAs($this->organizer)->post(route('organizer.registrations.approve', $unpaid))->assertStatus(422);
        $this->assertSame('pending', $verified->fresh()->status);
    }

    public function test_all_verification_endpoints_are_locked_at_and_after_start_without_side_effects(): void
    {
        $start = now()->startOfSecond();
        $this->tournament->update(['start_date' => $start, 'status' => 'open']);
        $this->travelTo($start);

        foreach (['pending', 'pending', 'verified'] as $index => $status) {
            $registration = $this->registration($status);
            $verifiedAt = $registration->verified_at;
            $logCount = RegistrationLog::count();
            $remainingSlots = $this->tournament->fresh()->remaining_slots;
            $route = match ($index) {
                0 => route('organizer.registrations.approve', $registration),
                1 => route('organizer.registrations.reject', $registration),
                default => route('organizer.registrations.cancel-verification', $registration),
            };
            $payload = $index === 1 ? ['reason' => 'Bukti tidak valid'] : [];

            $this->actingAs($this->organizer)->post($route, $payload)->assertStatus(422)
                ->assertSee('Verifikasi pembayaran telah dikunci karena turnamen sudah dimulai.');
            $this->assertSame($status, $registration->fresh()->status);
            $this->assertEquals($verifiedAt, $registration->fresh()->verified_at);
            $this->assertSame($remainingSlots, $this->tournament->fresh()->remaining_slots);
            $this->assertSame($logCount, RegistrationLog::count());
        }

        $this->travelTo($start->copy()->addMinute());
        $later = $this->registration('pending');
        $this->actingAs($this->organizer)->post(route('organizer.registrations.approve', $later))->assertStatus(422);
        $this->assertSame('pending', $later->fresh()->status);
        Notification::assertNothingSent();
    }

    public function test_reschedule_and_reopen_uses_new_database_start_time_and_finished_cannot_reopen(): void
    {
        $registration = $this->registration('pending');
        $oldStart = now()->subMinute();
        $this->tournament->update(['start_date' => $oldStart, 'status' => 'ongoing']);
        $this->actingAs($this->organizer)->post(route('organizer.registrations.approve', $registration))->assertStatus(422);

        $newStart = now()->addDays(3)->startOfSecond();
        $payload = [
            'title' => $this->tournament->title, 'game_id' => $this->game->id, 'description' => 'Tournament test',
            'entry_fee' => 100, 'prize_pool' => 1000, 'max_slots' => 4, 'core_players_per_team' => 5,
            'max_substitutes_per_team' => 2, 'start_date' => $newStart->format('Y-m-d H:i:s'),
            'open_registration_at' => now()->subDay()->format('Y-m-d H:i:s'),
            'close_registration_at' => now()->addDays(2)->format('Y-m-d H:i:s'), 'status' => 'open', 'payment_notes' => '',
        ];
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update', $this->tournament), $payload)->assertRedirect();
        $this->assertSame('upcoming', $this->tournament->fresh()->status);
        $this->actingAs($this->organizer)->get(route('organizer.tournaments.show', $this->tournament))
            ->assertOk()->assertSee('Verifikasi Pembayaran Aktif Kembali');
        $this->actingAs($this->organizer)->post(route('organizer.registrations.approve', $registration))->assertRedirect();
        $this->assertSame('verified', $registration->fresh()->status);

        $this->tournament->update(['status' => 'finished']);
        $payload['status'] = 'open';
        $this->actingAs($this->organizer)->put(route('organizer.tournaments.update', $this->tournament), $payload)
            ->assertSessionHasErrors('status');
        $this->assertSame('finished', $this->tournament->fresh()->status);
    }

    public function test_ongoing_and_finished_tournaments_cannot_verify_even_before_start_date(): void
    {
        $registration = $this->registration('pending');
        foreach (['ongoing', 'finished'] as $status) {
            $this->tournament->update(['status' => $status, 'start_date' => now()->addDay()]);
            $this->actingAs($this->organizer)->post(route('organizer.registrations.approve', $registration))->assertStatus(422);
            $this->assertSame('pending', $registration->fresh()->status);
        }
    }
}
