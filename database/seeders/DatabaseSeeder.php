<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeder principal - Lance tous les seeders nécessaires
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
        ]);

        $this->command->info('✅ Base de données initialisée avec succès !');
    }
}
