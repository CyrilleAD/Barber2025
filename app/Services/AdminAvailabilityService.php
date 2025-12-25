<?php

namespace App\Services;

use App\Models\Availability;
use App\Repositories\AvailabilityRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Service pour la gestion admin des disponibilités
 * Logique métier pour l'interface d'administration
 */
class AdminAvailabilityService
{
    /**
     * Constructor avec injection des dépendances
     */
    public function __construct(
        private AvailabilityRepository $availabilityRepository,
        private AvailabilityService $availabilityService
    ) {
    }

    /**
     * Récupère les disponibilités avec filtres et pagination
     */
    public function getFilteredAvailabilities(
        ?string $date = null,
        ?string $status = null,
        ?string $period = null,
        bool $showPast = false,
        int $perPage = 20
    ): LengthAwarePaginator {
        return $this->availabilityRepository->getAllWithFilters(
            $date,
            $status,
            $period,
            $showPast,
            $perPage
        );
    }

    /**
     * Génère et crée les créneaux
     */
    public function generateAndCreateSlots(
        string $startDate,
        string $endDate,
        string $startTime,
        string $endTime,
        array $daysOfWeek,
        ?string $breakStart = null,
        ?string $breakEnd = null
    ): array {
        // Générer les créneaux
        $slots = $this->availabilityService->generateSlots(
            $startDate,
            $endDate,
            $startTime,
            $endTime,
            $daysOfWeek,
            $breakStart,
            $breakEnd
        );

        // Vérifier qu'il y a des créneaux à créer
        if (empty($slots)) {
            return [
                'success' => false,
                'type' => 'warning',
                'message' => 'Aucun créneau à créer. Tous les créneaux existent déjà pour cette période.',
            ];
        }

        // Créer les créneaux
        $count = $this->availabilityService->createSlots($slots);

        return [
            'success' => true,
            'type' => 'success',
            'message' => "{$count} créneau(x) créé(s) avec succès pour la période du {$startDate} au {$endDate}.",
            'count' => $count,
        ];
    }

    /**
     * Met à jour une disponibilité
     */
    public function updateAvailability(Availability $availability, string $date, string $startTime): array
    {
        // Vérifier si le créneau peut être modifié
        if (!$this->availabilityService->canModify($availability)) {
            return [
                'success' => false,
                'type' => 'error',
                'message' => 'Impossible de modifier ce créneau : il est déjà réservé.',
            ];
        }

        // Calculer automatiquement end_time
        $endTime = $this->availabilityService->calculateEndTime($startTime);

        // Mettre à jour
        $availability->update([
            'date' => $date,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]);

        return [
            'success' => true,
            'type' => 'success',
            'message' => 'Créneau modifié avec succès.',
        ];
    }

    /**
     * Supprime une disponibilité
     */
    public function deleteAvailability(Availability $availability): array
    {
        // Vérifier si le créneau peut être supprimé
        if (!$this->availabilityService->canDelete($availability)) {
            $clientName = $availability->reservation?->user?->full_name ?? 'un client';

            return [
                'success' => false,
                'type' => 'error',
                'message' => "Impossible de supprimer ce créneau : il est réservé par {$clientName}.",
            ];
        }

        // Supprimer
        $availability->delete();

        return [
            'success' => true,
            'type' => 'success',
            'message' => 'Créneau supprimé avec succès.',
        ];
    }

    /**
     * Vérifie si une disponibilité peut être modifiée
     */
    public function canModify(Availability $availability): bool
    {
        return $this->availabilityService->canModify($availability);
    }
}
