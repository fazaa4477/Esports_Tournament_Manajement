<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class TournamentStatusMigrationTest extends TestCase
{
    private string $originalConnection;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalConnection = config('database.default');
        config(['database.connections.status_migration_test'=>['driver'=>'sqlite','database'=>':memory:','prefix'=>'','foreign_key_constraints'=>true]]);
        DB::purge('status_migration_test');
        DB::setDefaultConnection('status_migration_test');
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->enum('status',['open','closed','ongoing','finished'])->default('open');
        });
        DB::table('tournaments')->insert([
            ['id'=>1,'status'=>'open'],['id'=>2,'status'=>'closed'],['id'=>3,'status'=>'ongoing'],['id'=>4,'status'=>'finished'],
        ]);
    }

    protected function tearDown(): void
    {
        DB::disconnect('status_migration_test');
        DB::purge('status_migration_test');
        DB::setDefaultConnection($this->originalConnection);
        parent::tearDown();
    }

    private function migration(): object
    {
        return require database_path('migrations/2026_12_02_000002_split_tournament_registration_and_competition_status.php');
    }

    public function test_legacy_status_mapping_is_correct_and_up_is_repeatable(): void
    {
        $migration = $this->migration();
        $migration->up();
        $migration->up();

        $this->assertDatabaseHas('tournaments',['id'=>1,'status'=>'upcoming','registration_status'=>'open']);
        $this->assertDatabaseHas('tournaments',['id'=>2,'status'=>'upcoming','registration_status'=>'closed']);
        $this->assertDatabaseHas('tournaments',['id'=>3,'status'=>'ongoing','registration_status'=>'closed']);
        $this->assertDatabaseHas('tournaments',['id'=>4,'status'=>'finished','registration_status'=>'closed']);
    }

    public function test_up_rejects_empty_or_unknown_status_before_schema_changes(): void
    {
        DB::statement('PRAGMA ignore_check_constraints = ON');
        DB::table('tournaments')->where('id',1)->update(['status'=>'']);

        try {
            $this->migration()->up();
            $this->fail('Migration harus menolak status kosong sebelum mengubah schema.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('tournaments.status', $exception->getMessage());
        }

        $this->assertFalse(Schema::hasColumn('tournaments','registration_status'));
        $this->assertSame('', DB::table('tournaments')->where('id',1)->value('status'));

        DB::table('tournaments')->where('id',1)->update(['status'=>'not-a-status']);
        try {
            $this->migration()->up();
            $this->fail('Migration harus menolak status tidak dikenal sebelum mengubah schema.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('tournaments.status', $exception->getMessage());
        }
        $this->assertFalse(Schema::hasColumn('tournaments','registration_status'));
    }

    public function test_up_rejects_null_status_and_invalid_existing_registration_status(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->enum('status',['open','closed','ongoing','finished'])->nullable()->default('open')->change();
        });
        DB::table('tournaments')->where('id',1)->update(['status'=>null]);

        try {
            $this->migration()->up();
            $this->fail('Migration harus menolak status NULL sebelum mengubah schema.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('tournaments.status', $exception->getMessage());
        }
        $this->assertFalse(Schema::hasColumn('tournaments','registration_status'));

        DB::table('tournaments')->where('id',1)->update(['status'=>'open']);
        Schema::table('tournaments', function (Blueprint $table) {
            $table->string('registration_status')->nullable();
        });
        DB::table('tournaments')->where('id',1)->update(['registration_status'=>null]);

        try {
            $this->migration()->up();
            $this->fail('Migration harus menolak registration_status NULL sebelum pemetaan.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('tournaments.registration_status', $exception->getMessage());
        }
        $this->assertSame('open', DB::table('tournaments')->where('id',1)->value('status'));

        DB::table('tournaments')->where('id',1)->update(['registration_status'=>'not-a-status']);
        try {
            $this->migration()->up();
            $this->fail('Migration harus menolak registration_status yang tidak dikenal.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('tournaments.registration_status', $exception->getMessage());
        }
    }

    public function test_down_restores_representable_legacy_status_values_without_losing_state(): void
    {
        $migration = $this->migration();
        $migration->up();
        $migration->down();

        $this->assertDatabaseHas('tournaments',['id'=>1,'status'=>'open']);
        $this->assertDatabaseHas('tournaments',['id'=>2,'status'=>'closed']);
        $this->assertDatabaseHas('tournaments',['id'=>3,'status'=>'ongoing']);
        $this->assertDatabaseHas('tournaments',['id'=>4,'status'=>'finished']);
        $this->assertFalse(Schema::hasColumn('tournaments','registration_status'));
    }

    public function test_down_refuses_unrepresentable_open_registration_on_ongoing_competition(): void
    {
        $migration = $this->migration();
        $migration->up();
        DB::table('tournaments')->where('id',3)->update(['registration_status'=>'open']);

        try {
            $migration->down();
            $this->fail('Rollback harus menolak status yang tidak dapat direpresentasikan oleh enum lama.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('tidak dapat direpresentasikan', $exception->getMessage());
        }
        $this->assertDatabaseHas('tournaments',['id'=>3,'status'=>'ongoing','registration_status'=>'open']);
    }

    public function test_down_rejects_invalid_registration_status_before_schema_or_data_changes(): void
    {
        $migration = $this->migration();
        $migration->up();
        DB::statement('PRAGMA ignore_check_constraints = ON');
        DB::table('tournaments')->where('id',1)->update(['registration_status'=>'']);

        try {
            $migration->down();
            $this->fail('Rollback harus menolak registration_status kosong.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('tournaments.registration_status', $exception->getMessage());
        }
        $this->assertTrue(Schema::hasColumn('tournaments','registration_status'));
        $this->assertSame('upcoming', DB::table('tournaments')->where('id',1)->value('status'));

        DB::table('tournaments')->where('id',1)->update(['registration_status'=>'closed','status'=>'not-a-status']);
        try {
            $migration->down();
            $this->fail('Rollback harus menolak status kompetisi yang tidak dikenal.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('tournaments.status', $exception->getMessage());
        }
        $this->assertTrue(Schema::hasColumn('tournaments','registration_status'));
    }
}
