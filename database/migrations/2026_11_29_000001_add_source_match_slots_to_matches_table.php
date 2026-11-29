<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->foreignId('team_a_source_match_id')->nullable()->after('team_a_id')->constrained('matches')->nullOnDelete();
            $table->foreignId('team_b_source_match_id')->nullable()->after('team_b_id')->constrained('matches')->nullOnDelete();
        });
    }

    public function down(): void
    {
        $hasTeamASource = Schema::hasColumn('matches', 'team_a_source_match_id');
        $hasTeamBSource = Schema::hasColumn('matches', 'team_b_source_match_id');

        if (($hasTeamASource || $hasTeamBSource) && DB::table('matches')->where(function ($query) use ($hasTeamASource, $hasTeamBSource) {
            if ($hasTeamASource) $query->whereNotNull('team_a_source_match_id');
            if ($hasTeamBSource) {
                $hasTeamASource
                    ? $query->orWhereNotNull('team_b_source_match_id')
                    : $query->whereNotNull('team_b_source_match_id');
            }
        })->exists()) {
            throw new RuntimeException('Rollback dibatalkan: relasi sumber bracket masih digunakan. Kosongkan relasi sumber secara eksplisit sebelum rollback.');
        }

        Schema::table('matches', function (Blueprint $table) use ($hasTeamASource, $hasTeamBSource) {
            if ($hasTeamASource) $table->dropConstrainedForeignId('team_a_source_match_id');
            if ($hasTeamBSource) $table->dropConstrainedForeignId('team_b_source_match_id');
        });
    }
};
