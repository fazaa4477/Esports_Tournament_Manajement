<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $invalid = DB::table('tournaments as t')
            ->leftJoin('games as g', 'g.id', '=', 't.game_id')
            ->where(function ($query) {
                $query->whereNull('g.id')
                    ->orWhereNull('g.team_size')
                    ->orWhere('g.team_size', '<', 1)
                    ->orWhereNull('t.created_at')
                    ->orWhereNull('t.start_date')
                    ->orWhereColumn('t.start_date', '<', 't.created_at');
            })
            ->select('t.id', 't.title', 't.game_id', 'g.team_size', 't.created_at', 't.start_date')
            ->orderBy('t.id')
            ->get();

        if ($invalid->isNotEmpty()) {
            $records = $invalid->map(fn ($row) => sprintf(
                'id=%s title=%s game_id=%s team_size=%s created_at=%s start_date=%s',
                $row->id,
                json_encode($row->title, JSON_UNESCAPED_UNICODE),
                $row->game_id ?? 'NULL',
                $row->team_size ?? 'NULL',
                $row->created_at ?? 'NULL',
                $row->start_date ?? 'NULL',
            ))->implode('; ');

            throw new RuntimeException(
                'Migration dihentikan sebelum perubahan schema/data. Data turnamen lama tidak dapat dipakai untuk backfill aman '
                .'(game tanpa team_size valid, tanggal NULL, atau start_date sebelum created_at). Periksa record: '.$records
            );
        }

        Schema::table('tournaments', function (Blueprint $table) {
            $table->unsignedInteger('core_players_per_team')->default(1);
            $table->unsignedInteger('max_substitutes_per_team')->default(0);
            $table->dateTime('open_registration_at')->nullable();
            $table->dateTime('close_registration_at')->nullable();
            $table->boolean('closed_by_schedule')->default(false);
        });

        // Preflight above guarantees these values are usable; no synthetic dates/defaults are substituted.
        DB::statement('UPDATE tournaments AS t INNER JOIN games AS g ON g.id = t.game_id SET t.core_players_per_team = g.team_size, t.open_registration_at = t.created_at, t.close_registration_at = t.start_date');

        Schema::create('team_players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('nickname');
            $table->string('role', 80);
            $table->enum('player_type', ['starter', 'reserve']);
            $table->timestamps();
            $table->index(['team_id', 'player_type']);
        });
    }

    public function down(): void
    {
        if (DB::table('team_players')->exists()) {
            throw new RuntimeException('Rollback dibatalkan: roster pemain telah tersimpan. Ekspor/arsipkan data roster secara eksplisit sebelum rollback.');
        }
        if (DB::table('tournaments')->exists()) {
            throw new RuntimeException('Rollback dibatalkan: pengaturan roster dan jadwal pendaftaran turnamen sudah tersimpan. Arsipkan dan tinjau data tersebut secara eksplisit sebelum rollback.');
        }

        Schema::dropIfExists('team_players');
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn(['core_players_per_team', 'max_substitutes_per_team', 'open_registration_at', 'close_registration_at', 'closed_by_schedule']);
        });
    }
};
