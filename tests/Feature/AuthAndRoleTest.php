<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_home_tournaments_and_auth_pages_render_without_error(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('MyTournament');

        $this->get(route('tournaments.index'))
            ->assertOk()
            ->assertSee('Katalog Turnamen Esports');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('MyTournament');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('MyTournament');
    }

    public function test_public_user_can_register_as_captain_and_redirects_to_home(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Captain Test',
            'email' => 'captain.test@mytournament.test',
            'phone' => '081234567899',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'organizer', // attempt to spoof role
        ]);

        $response->assertRedirect(route('home'));

        $user = User::where('email', 'captain.test@mytournament.test')->first();
        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_CAPTAIN, $user->role);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_captain_login_redirects_to_home_and_blocks_organizer_route(): void
    {
        $captain = User::create([
            'name' => 'Captain Login',
            'email' => 'captain.login@mytournament.test',
            'phone' => '081200001111',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_CAPTAIN,
        ]);

        $this->post(route('login.post'), [
            'email' => 'captain.login@mytournament.test',
            'password' => 'secret123',
        ])->assertRedirect(route('home'));

        $this->get(route('captain.teams'))
            ->assertOk()
            ->assertSee('Captain Login');

        $this->get(route('captain.payments'))
            ->assertOk();

        $this->get(route('organizer.dashboard'))
            ->assertForbidden();

        $this->get(route('login'))->assertRedirect(route('home'));
        $this->get(route('register'))->assertRedirect(route('home'));
    }

    public function test_organizer_login_redirects_to_organizer_dashboard_and_blocks_captain_route(): void
    {
        $organizer = User::create([
            'name' => 'Organizer Login',
            'email' => 'organizer.login@mytournament.test',
            'phone' => '081200002222',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_ORGANIZER,
        ]);

        $this->post(route('login.post'), [
            'email' => 'organizer.login@mytournament.test',
            'password' => 'secret123',
        ])->assertRedirect(route('organizer.dashboard'));

        $this->get(route('organizer.dashboard'))
            ->assertOk()
            ->assertSee('Organizer Login');

        $this->get(route('captain.teams'))
            ->assertForbidden();

        $this->get(route('login'))->assertRedirect(route('organizer.dashboard'));
    }

    public function test_logout_terminates_session_and_protects_routes(): void
    {
        $captain = User::create([
            'name' => 'Captain Logout',
            'email' => 'captain.logout@mytournament.test',
            'phone' => '081200003333',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_CAPTAIN,
        ]);

        $this->actingAs($captain)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();

        $this->get(route('captain.teams'))->assertRedirect(route('login'));
        $this->get(route('organizer.dashboard'))->assertRedirect(route('login'));
    }
}
