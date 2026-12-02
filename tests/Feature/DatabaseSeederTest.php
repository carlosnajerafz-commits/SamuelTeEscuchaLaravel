<?php

namespace Tests\Feature;

use App\Models\Empleado;
use Database\Seeders\DatabaseSeeder;
use Tests\LegacyDatabaseTestCase;

class DatabaseSeederTest extends LegacyDatabaseTestCase
{
    public function test_seeded_administrator_can_log_in_to_the_panel(): void
    {
        config(['app.admin' => ['name' => 'Admin', 'username' => 'admin', 'password' => 'secreto123']]);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame('Admin', Empleado::where('usuario', 'admin')->sole()->nombre_completo);
        $this->post(route('login.store'), ['usuario' => 'admin', 'password' => 'secreto123'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_seeder_updates_existing_administrator_without_duplicating(): void
    {
        config(['app.admin' => ['name' => 'Admin', 'username' => 'admin', 'password' => 'primera']]);
        $this->seed(DatabaseSeeder::class);

        config(['app.admin.password' => 'segunda']);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, Empleado::count());
        $this->post(route('login.store'), ['usuario' => 'admin', 'password' => 'segunda'])->assertRedirect(route('dashboard'));
    }

    public function test_seeder_skips_administrator_when_credentials_are_missing(): void
    {
        config(['app.admin' => ['name' => 'Admin', 'username' => null, 'password' => null]]);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, Empleado::count());
    }
}
