<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OrganizerSeeder extends Seeder
{
    /**
     * Seeder khusus untuk membuat akun Organizer untuk kebutuhan pengujian lokal.
     * Seeder ini sengaja TIDAK dipanggil di DatabaseSeeder.php agar tidak otomatis
     * berjalan di production.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'organizer@mytournament.test'],
            [
                'name' => 'Organizer MyTournament',
                'phone' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ORGANIZER,
            ]
        );
    }
}
