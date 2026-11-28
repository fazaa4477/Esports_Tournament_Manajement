<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->updateStatusEnum(addExpired: true);

        Schema::table('registrations', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('slot_released_at')->nullable();
        });

        Schema::table('tournaments', function (Blueprint $table) {
            $table->boolean('closed_by_capacity')->default(false);
        });

        Schema::table('teams', function (Blueprint $table) {
            // MySQL may rely on the leftmost captain_id column of the composite
            // unique index for its foreign key, so preserve that support first.
            $table->index('captain_id');
            $table->dropUnique('teams_captain_id_tournament_id_unique');
        });
    }

    public function down(): void
    {
        if (DB::table('registrations')->where('status', 'expired')->exists()) {
            throw new \RuntimeException('Rollback dibatalkan: masih ada registrasi expired. Arsipkan/ubah status tersebut secara eksplisit sebelum rollback.');
        }
        if (DB::table('teams')->select('captain_id', 'tournament_id')->groupBy('captain_id', 'tournament_id')->havingRaw('COUNT(*) > 1')->exists()) {
            throw new \RuntimeException('Rollback dibatalkan: ada tim hasil pendaftaran ulang. Constraint unik tidak dapat dipulihkan tanpa menghapus riwayat.');
        }
        $this->updateStatusEnum(addExpired: false);
        Schema::table('teams', function (Blueprint $table) {
            $table->unique(['captain_id', 'tournament_id']);
            $table->dropIndex('teams_captain_id_index');
        });
        Schema::table('tournaments', fn (Blueprint $table) => $table->dropColumn('closed_by_capacity'));
        Schema::table('registrations', fn (Blueprint $table) => $table->dropColumn(['expires_at', 'slot_released_at']));
    }

    private function updateStatusEnum(bool $addExpired): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $column = DB::selectOne("SHOW COLUMNS FROM `registrations` WHERE Field = 'status'");
        if (! $column || ! str_starts_with(strtolower($column->Type), 'enum(')) {
            throw new RuntimeException('Definisi registrations.status bukan ENUM seperti yang diharapkan; migration dihentikan tanpa mengubah data.');
        }

        preg_match_all("/'((?:[^'\\\\]|\\\\.)*)'/", $column->Type, $matches);
        $values = array_map(fn ($value) => stripcslashes($value), $matches[1]);
        if ($addExpired && ! in_array('expired', $values, true)) {
            $values[] = 'expired';
        } elseif (! $addExpired) {
            $values = array_values(array_filter($values, fn ($value) => $value !== 'expired'));
        }

        $enum = implode(',', array_map(fn ($value) => DB::getPdo()->quote($value), $values));
        $nullable = strtoupper($column->Null) === 'YES' ? 'NULL' : 'NOT NULL';
        $default = $column->Default === null ? '' : ' DEFAULT '.DB::getPdo()->quote($column->Default);
        DB::statement("ALTER TABLE `registrations` MODIFY `status` ENUM({$enum}) {$nullable}{$default}");
    }
};
