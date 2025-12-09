<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder pour créer un compte coiffeur de test
 */
class BarberSeeder extends Seeder
{
    /**
     * Exécuter le seeder
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'barber@test.com'],
            [
                'name' => 'Maître Barbier',
                'email' => 'barber@test.com',
                'phone' => '+33612345678',
                'password' => Hash::make('password'),
                'role' => 'coiffeur',
                'secret_code' => '1234',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Compte coiffeur créé avec succès!');
        $this->command->info('Email: barber@test.com');
        $this->command->info('Password: password');
        $this->command->info('Code secret: 1234');
    }
}
