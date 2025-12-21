<?php

namespace Database\Seeders;

use App\Services\AvailabilityService;
use Illuminate\Database\Seeder;

class AvailabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $service = new AvailabilityService();

        // Générer des créneaux pour la semaine prochaine
        // Du lundi au samedi, de 09:00 à 18:00, avec pause déjeuner 12:00-14:00
        $startDate = now()->addDays(1)->toDateString();
        $endDate = now()->addDays(7)->toDateString();

        $slots = $service->generateSlots(
            startDate: $startDate,
            endDate: $endDate,
            startTime: '09:00',
            endTime: '18:00',
            daysOfWeek: [1, 2, 3, 4, 5, 6], // Lundi à Samedi
            breakStart: '12:00',
            breakEnd: '14:00'
        );

        $count = $service->createSlots($slots);

        $this->command->info("✓ {$count} créneaux de disponibilité créés pour la semaine prochaine");
        $this->command->info("  Période: {$startDate} au {$endDate}");
        $this->command->info("  Horaires: 09:00-12:00 et 14:00-18:00");
    }
}
