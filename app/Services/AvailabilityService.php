<?php

namespace App\Services;

use App\Models\Availability;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Service pour la gestion des disponibilités
 * Centralise la logique métier des créneaux de 45 minutes
 */
class AvailabilityService
{
    /**
     * Durée fixe d'un créneau en minutes
     */
    const SLOT_DURATION = 45;

    /**
     * Génère tous les créneaux pour une période donnée
     *
     * @param string $startDate Format: Y-m-d
     * @param string $endDate Format: Y-m-d
     * @param string $startTime Format: H:i
     * @param string $endTime Format: H:i
     * @param array $daysOfWeek [0=Dimanche, 1=Lundi, ..., 6=Samedi]
     * @param string|null $breakStart Format: H:i
     * @param string|null $breakEnd Format: H:i
     * @return array Tableau de créneaux à créer
     */
    public function generateSlots(
        string $startDate,
        string $endDate,
        string $startTime,
        string $endTime,
        array $daysOfWeek,
        ?string $breakStart = null,
        ?string $breakEnd = null
    ): array {
        $slots = [];
        $currentDate = Carbon::parse($startDate);
        $endDateCarbon = Carbon::parse($endDate);

        // Parcourir toutes les dates de la période
        while ($currentDate->lte($endDateCarbon)) {
            // Vérifier si le jour de la semaine est sélectionné
            // 0 = Dimanche, 1 = Lundi, etc.
            if (in_array($currentDate->dayOfWeek, $daysOfWeek)) {
                // Générer les créneaux pour cette date
                $daySlots = $this->generateSlotsForDay(
                    $currentDate->toDateString(),
                    $startTime,
                    $endTime,
                    $breakStart,
                    $breakEnd
                );

                $slots = array_merge($slots, $daySlots);
            }

            // Passer au jour suivant
            $currentDate->addDay();
        }

        // Filtrer les créneaux qui existent déjà en base
        return $this->filterExistingSlots($slots);
    }

    /**
     * Génère les créneaux pour une journée donnée
     *
     * @param string $date Format: Y-m-d
     * @param string $startTime Format: H:i
     * @param string $endTime Format: H:i
     * @param string|null $breakStart Format: H:i
     * @param string|null $breakEnd Format: H:i
     * @return array
     */
    private function generateSlotsForDay(
        string $date,
        string $startTime,
        string $endTime,
        ?string $breakStart = null,
        ?string $breakEnd = null
    ): array {
        $slots = [];
        $currentTime = Carbon::parse($date . ' ' . $startTime);
        $endTimeCarbon = Carbon::parse($date . ' ' . $endTime);

        while ($currentTime->lt($endTimeCarbon)) {
            $slotEndTime = $currentTime->copy()->addMinutes(self::SLOT_DURATION);

            // Vérifier que le créneau ne dépasse pas l'heure de fin
            if ($slotEndTime->lte($endTimeCarbon)) {
                // Vérifier si le créneau ne chevauche pas la pause déjeuner
                if (!$this->isInBreakTime($currentTime, $slotEndTime, $breakStart, $breakEnd, $date)) {
                    $slots[] = [
                        'date' => $date,
                        'start_time' => $currentTime->format('H:i:s'),
                        'end_time' => $slotEndTime->format('H:i:s'),
                        'is_booked' => false,
                    ];
                }
            }

            // Passer au créneau suivant (45 minutes)
            $currentTime->addMinutes(self::SLOT_DURATION);
        }

        return $slots;
    }

    /**
     * Vérifie si un créneau chevauche la pause déjeuner
     *
     * @param Carbon $slotStart
     * @param Carbon $slotEnd
     * @param string|null $breakStart
     * @param string|null $breakEnd
     * @param string $date
     * @return bool
     */
    private function isInBreakTime(
        Carbon $slotStart,
        Carbon $slotEnd,
        ?string $breakStart,
        ?string $breakEnd,
        string $date
    ): bool {
        // Si pas de pause définie, retourner false
        if (!$breakStart || !$breakEnd) {
            return false;
        }

        $breakStartCarbon = Carbon::parse($date . ' ' . $breakStart);
        $breakEndCarbon = Carbon::parse($date . ' ' . $breakEnd);

        // Vérifier si le créneau chevauche la pause
        // Un créneau chevauche si:
        // - Il commence avant la fin de la pause ET
        // - Il se termine après le début de la pause
        return $slotStart->lt($breakEndCarbon) && $slotEnd->gt($breakStartCarbon);
    }

    /**
     * Filtre les créneaux qui existent déjà en base de données
     *
     * @param array $slots
     * @return array
     */
    private function filterExistingSlots(array $slots): array
    {
        $filtered = [];

        foreach ($slots as $slot) {
            // Vérifier si le créneau existe déjà
            $exists = Availability::where('date', $slot['date'])
                ->where('start_time', $slot['start_time'])
                ->exists();

            if (!$exists) {
                $filtered[] = $slot;
            }
        }

        return $filtered;
    }

    /**
     * Calcule l'heure de fin à partir de l'heure de début
     *
     * @param string $startTime Format: H:i
     * @return string Format: H:i:s
     */
    public function calculateEndTime(string $startTime): string
    {
        return Carbon::parse($startTime)
            ->addMinutes(self::SLOT_DURATION)
            ->format('H:i:s');
    }

    /**
     * Vérifie si une disponibilité peut être modifiée
     *
     * @param Availability $availability
     * @return bool
     */
    public function canModify(Availability $availability): bool
    {
        return !$availability->is_booked;
    }

    /**
     * Vérifie si une disponibilité peut être supprimée
     *
     * @param Availability $availability
     * @return bool
     */
    public function canDelete(Availability $availability): bool
    {
        return !$availability->is_booked;
    }

    /**
     * Compte combien de créneaux seront créés (estimation)
     *
     * @param string $startDate
     * @param string $endDate
     * @param string $startTime
     * @param string $endTime
     * @param array $daysOfWeek
     * @param string|null $breakStart
     * @param string|null $breakEnd
     * @return int
     */
    public function estimateSlotsCount(
        string $startDate,
        string $endDate,
        string $startTime,
        string $endTime,
        array $daysOfWeek,
        ?string $breakStart = null,
        ?string $breakEnd = null
    ): int {
        $slots = $this->generateSlots(
            $startDate,
            $endDate,
            $startTime,
            $endTime,
            $daysOfWeek,
            $breakStart,
            $breakEnd
        );

        return count($slots);
    }

    /**
     * Crée les créneaux en masse
     *
     * @param array $slots
     * @return int Nombre de créneaux créés
     */
    public function createSlots(array $slots): int
    {
        if (empty($slots)) {
            return 0;
        }

        // Insertion en masse pour performance
        Availability::insert($slots);

        return count($slots);
    }
}
