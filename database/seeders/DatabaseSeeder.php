<?php

namespace Database\Seeders;

use App\Models\Empleado;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedAdministrator();
    }

    /**
     * Create or update the administrator employee from the ADMIN_* environment variables.
     */
    private function seedAdministrator(): void
    {
        $username = config('app.admin.username');
        $password = config('app.admin.password');

        if (blank($username) || blank($password)) {
            $this->command?->warn('ADMIN_USERNAME o ADMIN_PASSWORD no estan definidos; no se creo el administrador.');

            return;
        }

        Empleado::firstOrNew(['usuario' => trim($username)])
            ->forceFill([
                'nombre_completo' => config('app.admin.name'),
                'password_hash' => Hash::make($password),
            ])
            ->save();
    }
}
