<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const LEGACY_ENUM = "'open','closed','ongoing','finished'";
    private const TRANSITION_ENUM = "'open','closed','upcoming','ongoing','finished'";
    private const COMPETITION_ENUM = "'upcoming','ongoing','finished'";

    public function up(): void
    {
        if (! Schema::hasTable('tournaments') || ! Schema::hasColumn('tournaments', 'status')) {
            throw new RuntimeException('Pemisahan status dihentikan: tabel tournaments atau kolom status tidak ditemukan.');
        }

        $hasRegistrationStatus = Schema::hasColumn('tournaments', 'registration_status');
        $this->assertAllowedValues(
            'status',
            $hasRegistrationStatus
                ? ['open', 'closed', 'upcoming', 'ongoing', 'finished']
                : ['open', 'closed', 'ongoing', 'finished']
        );
        if ($hasRegistrationStatus) {
            $this->assertAllowedValues('registration_status', ['open', 'closed']);
        }

        if (! $hasRegistrationStatus) {
            Schema::table('tournaments', function (Blueprint $table) {
                $table->enum('registration_status', ['open', 'closed'])->default('closed')->after('status');
            });
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tournaments MODIFY status ENUM(".self::TRANSITION_ENUM.") NOT NULL DEFAULT 'upcoming'");
        } elseif (DB::getDriverName() === 'sqlite') {
            Schema::table('tournaments', function (Blueprint $table) {
                $table->enum('status', ['open', 'closed', 'upcoming', 'ongoing', 'finished'])
                    ->default('upcoming')->change();
            });
        }

        // Legacy open/closed values remain the source of truth until they are mapped to upcoming.
        DB::table('tournaments')->where('status', 'open')->update(['registration_status' => 'open']);
        DB::table('tournaments')->where('status', 'closed')->update(['registration_status' => 'closed']);
        DB::table('tournaments')->whereIn('status', ['open', 'closed'])->update(['status' => 'upcoming']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tournaments MODIFY registration_status ENUM('open','closed') NOT NULL DEFAULT 'closed'");
            DB::statement("ALTER TABLE tournaments MODIFY status ENUM(".self::COMPETITION_ENUM.") NOT NULL DEFAULT 'upcoming'");
        } elseif (DB::getDriverName() === 'sqlite') {
            Schema::table('tournaments', function (Blueprint $table) {
                $table->enum('registration_status', ['open', 'closed'])->default('closed')->change();
                $table->enum('status', ['upcoming', 'ongoing', 'finished'])->default('upcoming')->change();
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('tournaments', 'registration_status')) return;

        $this->assertAllowedValues('status', ['open', 'closed', 'upcoming', 'ongoing', 'finished']);
        $this->assertAllowedValues('registration_status', ['open', 'closed']);

        if (DB::table('tournaments')->whereIn('status', ['open', 'closed'])->exists()) {
            throw new RuntimeException('Rollback status dihentikan: status lama masih ada sehingga migration tampaknya parsial. Selesaikan up() sebelum rollback.');
        }

        if (DB::table('tournaments')->where('registration_status', 'open')->whereIn('status', ['ongoing', 'finished'])->exists()) {
            throw new RuntimeException('Rollback status dihentikan: ada pendaftaran open pada kompetisi ongoing/finished yang tidak dapat direpresentasikan tanpa kehilangan status independen. Tutup atau ekspor status tersebut secara manual terlebih dahulu.');
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tournaments MODIFY status ENUM(".self::TRANSITION_ENUM.") NOT NULL DEFAULT 'upcoming'");
        } elseif (DB::getDriverName() === 'sqlite') {
            Schema::table('tournaments', function (Blueprint $table) {
                $table->enum('status', ['open', 'closed', 'upcoming', 'ongoing', 'finished'])
                    ->default('upcoming')->change();
            });
        }
        DB::table('tournaments')->where('status', 'upcoming')->update([
            'status' => DB::raw("CASE WHEN registration_status = 'open' THEN 'open' ELSE 'closed' END"),
        ]);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tournaments MODIFY status ENUM(".self::LEGACY_ENUM.") NOT NULL DEFAULT 'open'");
        } elseif (DB::getDriverName() === 'sqlite') {
            Schema::table('tournaments', function (Blueprint $table) {
                $table->enum('status', ['open', 'closed', 'ongoing', 'finished'])->default('open')->change();
            });
        }

        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn('registration_status');
        });
    }

    private function assertAllowedValues(string $column, array $allowed): void
    {
        $invalid = DB::table('tournaments')
            ->whereNull($column)
            ->orWhereNotIn($column, $allowed)
            ->exists();

        if ($invalid) {
            throw new RuntimeException("Pemisahan status dihentikan: kolom tournaments.{$column} mengandung NULL, nilai kosong, atau nilai yang tidak dikenal. Periksa dan perbaiki record secara manual sebelum melanjutkan.");
        }
    }
};
