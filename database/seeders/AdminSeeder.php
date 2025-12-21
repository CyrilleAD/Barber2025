<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder pour créer le compte administrateur par défaut
 */
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('password123'), // À CHANGER en production !
        ]);

        $this->command->info('✓ Admin créé : username=admin, password=password123');
        $this->command->warn('⚠️  IMPORTANT: Changez ce mot de passe en production !');
    }
}
