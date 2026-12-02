<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FreshInstallationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string}>
     */
    public static function legacyTables(): array
    {
        return collect(['empleados', 'apoyos', 'codigos_postales', 'eventos_comedor', 'quejas', 'citas', 'registros_apoyos', 'registros_comedor', 'bloqueos_cita'])
            ->mapWithKeys(fn (string $table) => [$table => [$table]])
            ->all();
    }

    #[DataProvider('legacyTables')]
    public function test_migrations_create_the_same_columns_as_the_original_system(string $table): void
    {
        config(['database.connections.legacy' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true]]);
        DB::connection('legacy')->unprepared(file_get_contents(base_path('tests/Fixtures/legacy-schema.sql')));

        $this->assertEqualsCanonicalizing(
            Schema::connection('legacy')->getColumnListing($table),
            Schema::getColumnListing($table),
        );
    }

    public function test_administrator_can_log_in_after_migrating_and_seeding_an_empty_database(): void
    {
        config(['app.admin' => ['name' => 'Admin', 'username' => 'admin', 'password' => 'secreto123']]);

        $this->seed(DatabaseSeeder::class);

        $this->post(route('login.store'), ['usuario' => 'admin', 'password' => 'secreto123'])->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_public_forms_load_on_a_fresh_database(): void
    {
        foreach (array_keys(config('samuel.modules')) as $module) {
            $this->get(route('solicitudes.create', $module))->assertOk();
        }
    }
}
