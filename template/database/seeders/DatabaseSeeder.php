<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder principal: crea datos iniciales para desarrollo/testing.
 *
 * Usuario de prueba:
 * - Email: test@example.com
 * - Password: password
 *
 * Esto permite probar autenticación inmediatamente después del bootstrap.
 */
final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario de prueba para autenticación
        $this->seedTestUser();
    }

    private function seedTestUser(): void
    {
        // Verificamos si ya existe el usuario para no duplicarlo
        $exists = \App\Models\User::where('email', 'test@example.com')->exists();
        
        if (!$exists) {
            \App\Models\User::create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => Hash::make('password'),
            ]);
            
            $this->command->info('Usuario de prueba creado: test@example.com / password');
        } else {
            $this->command->info('Usuario de prueba ya existe: test@example.com');
        }
    }
}

