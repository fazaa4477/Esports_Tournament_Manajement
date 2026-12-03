<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class PointsSystemMigrationSafetyTest extends TestCase
{
    private string $originalConnection;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalConnection = config('database.default');
        config(['database.connections.points_migration_test' => ['driver'=>'sqlite','database'=>':memory:','prefix'=>'','foreign_key_constraints'=>true]]);
        DB::purge('points_migration_test');
        DB::setDefaultConnection('points_migration_test');
        $this->makeLegacySchema();
    }

    protected function tearDown(): void
    {
        DB::disconnect('points_migration_test');
        DB::purge('points_migration_test');
        DB::setDefaultConnection($this->originalConnection);
        parent::tearDown();
    }

    private function makeLegacySchema(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id(); $table->string('slug'); $table->string('scoring_type'); $table->unsignedInteger('win_placement_points')->nullable();
        });
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('game_id');
        });
        Schema::create('round_scores', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('tournament_id'); $table->unsignedBigInteger('team_id');
            $table->unsignedInteger('round_number'); $table->unsignedInteger('placement_points')->default(0);
            $table->unsignedInteger('kill_points')->default(0); $table->unsignedInteger('total_round_points')->default(0);
            $table->timestamps(); $table->unique(['tournament_id','team_id','round_number']);
        });
        DB::table('games')->insert([
            ['id'=>1,'slug'=>'free-fire','scoring_type'=>'points','win_placement_points'=>12],
            ['id'=>2,'slug'=>'pubg-mobile','scoring_type'=>'points','win_placement_points'=>10],
            ['id'=>3,'slug'=>'valorant','scoring_type'=>'bracket','win_placement_points'=>null],
        ]);
        DB::table('tournaments')->insert([['id'=>10,'game_id'=>1],['id'=>20,'game_id'=>2],['id'=>30,'game_id'=>3]]);
    }

    private function migration(): object
    {
        return require database_path('migrations/2026_12_02_000001_create_tournament_scoring_configs_and_round_inputs.php');
    }

    public function test_fresh_schema_backfill_is_limited_and_repeatable_without_changing_existing_configuration(): void
    {
        DB::table('round_scores')->insert([
            ['tournament_id'=>10,'team_id'=>101,'round_number'=>1,'placement_points'=>12,'kill_points'=>2,'total_round_points'=>14,'created_at'=>now(),'updated_at'=>now()],
            ['tournament_id'=>20,'team_id'=>201,'round_number'=>1,'placement_points'=>10,'kill_points'=>1,'total_round_points'=>11,'created_at'=>now(),'updated_at'=>now()],
            ['tournament_id'=>30,'team_id'=>301,'round_number'=>1,'placement_points'=>0,'kill_points'=>0,'total_round_points'=>0,'created_at'=>now(),'updated_at'=>now()],
        ]);
        $migration = $this->migration();
        $migration->up();
        $migration->up();

        $this->assertDatabaseHas('tournament_scoring_configs',['tournament_id'=>10,'kill_point_value'=>1]);
        $this->assertNotNull(DB::table('tournament_scoring_configs')->where('tournament_id',10)->value('locked_at'));
        $this->assertDatabaseHas('tournament_scoring_configs',['tournament_id'=>20]);
        $this->assertDatabaseMissing('tournament_scoring_configs',['tournament_id'=>30]);
        $this->assertDatabaseHas('round_scores',['tournament_id'=>10,'team_id'=>101,'placement_points'=>12,'kill_points'=>2]);
        $this->assertDatabaseHas('tournament_rounds',['tournament_id'=>10,'round_number'=>1,'finalized_at'=>null]);
        $this->assertDatabaseHas('tournament_rounds',['tournament_id'=>20,'round_number'=>1,'finalized_at'=>null]);
        $this->assertDatabaseMissing('tournament_rounds',['tournament_id'=>30,'round_number'=>1]);
        $this->assertSame(2, DB::table('tournament_rounds')->count());
        $this->assertSame(2, DB::table('tournament_scoring_configs')->count());
    }

    public function test_partial_columns_and_existing_organizer_configuration_are_recovered_without_overwrite(): void
    {
        Schema::create('tournament_scoring_configs', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('tournament_id'); $table->json('placement_points');
            $table->unsignedInteger('kill_point_value')->default(1); $table->timestamp('locked_at')->nullable(); $table->timestamps();
        });
        Schema::table('round_scores', function (Blueprint $table) { $table->unsignedInteger('placement_rank')->nullable(); });
        DB::table('tournament_scoring_configs')->insert([
            'tournament_id'=>10,'placement_points'=>json_encode([1=>77]),'kill_point_value'=>5,'locked_at'=>null,'created_at'=>now(),'updated_at'=>now(),
        ]);
        $migration = $this->migration();
        $migration->up();
        $migration->up();

        $this->assertTrue(Schema::hasColumn('round_scores','placement_rank'));
        $this->assertTrue(Schema::hasColumn('round_scores','kill_count'));
        $this->assertSame(5, (int) DB::table('tournament_scoring_configs')->where('tournament_id',10)->value('kill_point_value'));
        $this->assertSame(json_encode([1=>77]), DB::table('tournament_scoring_configs')->where('tournament_id',10)->value('placement_points'));
    }

    public function test_rollback_refuses_to_remove_used_scoring_data(): void
    {
        $migration = $this->migration();
        $migration->up();
        DB::table('round_scores')->insert([
            'tournament_id'=>10,'team_id'=>101,'round_number'=>1,'placement_points'=>12,'kill_points'=>2,'total_round_points'=>14,
            'placement_rank'=>1,'kill_count'=>2,'created_at'=>now(),'updated_at'=>now(),
        ]);

        try {
            $migration->down();
            $this->fail('Rollback seharusnya menolak menghapus hasil scoring yang telah digunakan.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Rollback dihentikan', $exception->getMessage());
        }
        $this->assertDatabaseHas('round_scores',['tournament_id'=>10,'team_id'=>101,'placement_rank'=>1,'kill_count'=>2]);
    }

    public function test_rollback_refuses_to_drop_empty_schema_with_ambiguous_ownership(): void
    {
        DB::table('tournaments')->delete();
        $migration = $this->migration();
        $migration->up();

        try {
            $migration->down();
            $this->fail('Rollback harus mempertahankan schema kosong yang mungkin telah ada sebelum migration.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('kepemilikan', $exception->getMessage());
        }

        $this->assertTrue(Schema::hasTable('tournament_rounds'));
        $this->assertTrue(Schema::hasTable('tournament_scoring_configs'));
        $this->assertTrue(Schema::hasColumn('round_scores','placement_rank'));
        $this->assertTrue(Schema::hasColumn('round_scores','kill_count'));
    }
}
