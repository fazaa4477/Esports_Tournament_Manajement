<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FrontendRedesignRenderTest extends TestCase
{
    use DatabaseTransactions;

    public function test_captain_can_render_all_captain_portal_pages(): void
    {
        $captain = User::create([
            'name' => 'Captain Gamer',
            'email' => 'captain.gamer@mytournament.test',
            'phone' => '081299998888',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_CAPTAIN,
        ]);

        $this->actingAs($captain)->get(route('captain.teams'))->assertOk()->assertSee('Tim & Pendaftaran Turnamen');
        $this->actingAs($captain)->get(route('captain.payments'))->assertOk()->assertSee('Status Pembayaran & Invoice');
        $this->actingAs($captain)->get(route('captain.history'))->assertOk()->assertSee('Riwayat Turnamen & Kompetisi');
        $this->actingAs($captain)->get(route('captain.announcements'))->assertOk()->assertSee('Pengumuman Penyelenggara');
    }

    public function test_organizer_can_render_all_organizer_panel_pages(): void
    {
        $organizer = User::create([
            'name' => 'Organizer Pro',
            'email' => 'organizer.pro@mytournament.test',
            'phone' => '081277776666',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ORGANIZER,
        ]);

        $this->actingAs($organizer)->get(route('organizer.dashboard'))->assertOk()->assertSee('Dashboard Overview');
        $this->actingAs($organizer)->get(route('organizer.tournaments'))->assertOk()->assertSee('Manajemen Turnamen Saya');
        $this->actingAs($organizer)->get(route('organizer.payments'))->assertOk()->assertSee('Verifikasi Pembayaran Manual');
        $this->actingAs($organizer)->get(route('organizer.matches'))->assertOk()->assertSee('Manajemen Pertandingan');
        $this->actingAs($organizer)->get(route('organizer.standings'))->assertOk()->assertSee('Visualisasi Bracket & Klasemen');
        $this->actingAs($organizer)->get(route('organizer.announcements'))->assertOk()->assertSee('Kelola Pengumuman Turnamen');
        $this->actingAs($organizer)->get(route('organizer.reports'))->assertOk()->assertSee('Export Data Laporan CSV');
    }
}
