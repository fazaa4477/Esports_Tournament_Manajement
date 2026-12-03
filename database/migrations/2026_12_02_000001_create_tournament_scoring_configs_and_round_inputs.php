<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('games') || ! Schema::hasTable('tournaments') || ! Schema::hasTable('round_scores')) {
            throw new RuntimeException('Migration Points System dihentikan: tabel games, tournaments, dan round_scores harus tersedia terlebih dahulu.');
        }
        $defaults = config('points');
        $games = DB::table('games')
            ->where('scoring_type', 'points')
            ->whereIn('slug', ['free-fire', 'pubg-mobile'])
            ->get(['id', 'slug', 'win_placement_points']);

        foreach ($games as $game) {
            if (! isset($defaults[$game->slug]['placement_points'][1])
                || (int) $game->win_placement_points !== (int) $defaults[$game->slug]['placement_points'][1]) {
                throw new RuntimeException("Migration Points System dihentikan: win_placement_points untuk game {$game->slug} tidak cocok dengan default rank pertama.");
            }
        }

        if (! Schema::hasTable('tournament_scoring_configs')) {
            Schema::create('tournament_scoring_configs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tournament_id')->unique()->constrained('tournaments')->cascadeOnDelete();
                $table->json('placement_points');
                $table->unsignedInteger('kill_point_value')->default(1);
                $table->timestamp('locked_at')->nullable();
                $table->timestamps();
            });
        } else {
            $this->assertColumns('tournament_scoring_configs', ['id', 'tournament_id', 'placement_points', 'kill_point_value', 'locked_at', 'created_at', 'updated_at']);
            $this->ensureIndex('tournament_scoring_configs', ['tournament_id'], true, 'tournament_scoring_configs_tournament_id_unique');
            $this->ensureForeignKey('tournament_scoring_configs', 'tournament_id', 'tournaments', 'tournament_scoring_configs_tournament_id_foreign');
        }

        foreach (['placement_rank', 'kill_count'] as $column) {
            if (! Schema::hasColumn('round_scores', $column)) {
                Schema::table('round_scores', function (Blueprint $table) use ($column) {
                    $table->unsignedInteger($column)->nullable();
                });
            }
        }

        if (! Schema::hasTable('tournament_rounds')) {
            Schema::create('tournament_rounds', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tournament_id')->constrained('tournaments')->cascadeOnDelete();
                $table->unsignedInteger('round_number');
                $table->timestamp('finalized_at')->nullable();
                $table->timestamps();
                $table->unique(['tournament_id', 'round_number'], 'tournament_rounds_tournament_round_unique');
            });
        } else {
            $this->assertColumns('tournament_rounds', ['id', 'tournament_id', 'round_number', 'finalized_at', 'created_at', 'updated_at']);
            $duplicate = DB::table('tournament_rounds')->select('tournament_id', 'round_number')->groupBy('tournament_id', 'round_number')->havingRaw('COUNT(*) > 1')->exists();
            if ($duplicate) {
                throw new RuntimeException('Migration Points System dihentikan: tournament_rounds memiliki pasangan tournament_id/round_number duplikat; rapikan secara manual sebelum melanjutkan.');
            }
            $this->ensureIndex('tournament_rounds', ['tournament_id', 'round_number'], true, 'tournament_rounds_tournament_round_unique');
            $this->ensureForeignKey('tournament_rounds', 'tournament_id', 'tournaments', 'tournament_rounds_tournament_id_foreign');
        }

        foreach ($games as $game) {
            foreach (DB::table('tournaments')->where('game_id', $game->id)->get(['id']) as $tournament) {
                $hasRoundResults = DB::table('round_scores')->where('tournament_id', $tournament->id)->exists();
                DB::table('tournament_scoring_configs')->insertOrIgnore([
                    'tournament_id' => $tournament->id,
                    'placement_points' => json_encode($defaults[$game->slug]['placement_points'], JSON_THROW_ON_ERROR),
                    'kill_point_value' => $defaults[$game->slug]['kill_point_value'],
                    'locked_at' => $hasRoundResults ? now() : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                if ($hasRoundResults) {
                    DB::table('tournament_scoring_configs')
                        ->where('tournament_id', $tournament->id)
                        ->whereNull('locked_at')
                        ->update(['locked_at' => now(), 'updated_at' => now()]);
                }
            }
        }

        // Recover draft-round records only for supported Points tournaments if a previous partial run stopped here.
        DB::table('round_scores')
            ->join('tournaments as tournament', 'tournament.id', '=', 'round_scores.tournament_id')
            ->join('games as game', 'game.id', '=', 'tournament.game_id')
            ->where('game.scoring_type', 'points')
            ->whereIn('game.slug', ['free-fire', 'pubg-mobile'])
            ->select('round_scores.tournament_id', 'round_scores.round_number')
            ->distinct()
            ->orderBy('round_scores.tournament_id')
            ->orderBy('round_scores.round_number')
            ->chunk(500, function ($scores) {
            foreach ($scores as $score) {
                DB::table('tournament_rounds')->insertOrIgnore([
                    'tournament_id' => $score->tournament_id,
                    'round_number' => $score->round_number,
                    'finalized_at' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    private function assertColumns(string $table, array $required): void
    {
        $missing = array_values(array_filter($required, fn ($column) => ! Schema::hasColumn($table, $column)));
        if ($missing) {
            throw new RuntimeException("Migration Points System dihentikan: tabel {$table} sudah ada tetapi kolom berikut tidak lengkap: ".implode(', ', $missing).'. Jangan hapus tabel; pulihkan schema secara manual lalu jalankan ulang.');
        }
    }

    private function ensureIndex(string $table, array $columns, bool $unique, string $name): void
    {
        $exists = collect(Schema::getIndexes($table))->contains(function (array $index) use ($columns, $unique) {
            return array_values($index['columns'] ?? []) === $columns && (bool) ($index['unique'] ?? false) === $unique;
        });
        if ($exists) return;

        if ($unique) {
            $duplicates = DB::table($table)->select($columns)->groupBy($columns)->havingRaw('COUNT(*) > 1')->exists();
            if ($duplicates) {
                throw new RuntimeException("Migration Points System dihentikan: tabel {$table} memiliki data duplikat yang mencegah index unik {$name}. Perbaiki data secara manual tanpa menghapus histori.");
            }
        }
        Schema::table($table, function (Blueprint $blueprint) use ($columns, $unique, $name) {
            $unique ? $blueprint->unique($columns, $name) : $blueprint->index($columns, $name);
        });
    }

    private function ensureForeignKey(string $table, string $column, string $foreignTable, string $name): void
    {
        $exists = collect(Schema::getForeignKeys($table))->contains(fn (array $key) =>
            ($key['columns'] ?? []) === [$column] && ($key['foreign_table'] ?? null) === $foreignTable
        );
        if ($exists) return;

        $orphans = DB::table($table)->leftJoin($foreignTable, "{$foreignTable}.id", '=', "{$table}.{$column}")
            ->whereNull("{$foreignTable}.id")->exists();
        if ($orphans) {
            throw new RuntimeException("Migration Points System dihentikan: tabel {$table} memiliki {$column} tanpa pasangan di {$foreignTable}. Periksa dan pulihkan data secara manual.");
        }
        Schema::table($table, function (Blueprint $blueprint) use ($column, $foreignTable, $name) {
            $blueprint->foreign($column, $name)->references('id')->on($foreignTable)->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('round_scores')
            && ((Schema::hasColumn('round_scores', 'placement_rank') && DB::table('round_scores')->whereNotNull('placement_rank')->exists())
                || (Schema::hasColumn('round_scores', 'kill_count') && DB::table('round_scores')->whereNotNull('kill_count')->exists()))) {
            throw new RuntimeException('Rollback dihentikan: hasil ronde memiliki placement_rank/kill_count. Ekspor atau hapus data Points System secara terencana terlebih dahulu.');
        }

        if (Schema::hasTable('tournament_rounds') && DB::table('tournament_rounds')->exists()) {
            throw new RuntimeException('Rollback dihentikan: data ronde sudah digunakan. Hapus atau ekspor data ronde secara terencana sebelum rollback.');
        }

        if (Schema::hasTable('tournament_rounds')) {
            throw new RuntimeException('Rollback dihentikan: tournament_rounds kosong tetapi kepemilikan tabel tidak dapat dipastikan. Tabel dipertahankan untuk mencegah penghapusan schema yang mungkin sudah ada sebelum migration.');
        }

        if (Schema::hasTable('tournament_scoring_configs') && DB::table('tournament_scoring_configs')->exists()) {
            throw new RuntimeException('Rollback dihentikan: konfigurasi scoring turnamen masih tersimpan. Ekspor atau hapus konfigurasi secara terencana terlebih dahulu.');
        }

        if (Schema::hasTable('tournament_scoring_configs')) {
            throw new RuntimeException('Rollback dihentikan: tournament_scoring_configs kosong tetapi kepemilikan tabel tidak dapat dipastikan. Tabel dipertahankan untuk mencegah penghapusan schema yang mungkin sudah ada sebelum migration.');
        }

        $columnsToDrop = array_values(array_filter(['placement_rank', 'kill_count'], fn ($column) => Schema::hasColumn('round_scores', $column)));
        if ($columnsToDrop) {
            throw new RuntimeException('Rollback dihentikan: kolom placement_rank/kill_count ada tetapi kepemilikan kolom tidak dapat dipastikan. Kolom dipertahankan agar schema yang mungkin sudah ada sebelum migration tidak terhapus.');
        }
    }
};
