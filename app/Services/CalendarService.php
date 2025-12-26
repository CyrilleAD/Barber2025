<?php

namespace App\Services;

use App\Formatters\CalendarEventFormatter;
use App\Repositories\ReservationRepository;
use Carbon\Carbon;

/**
 * Service pour la gestion du calendrier admin
 * Logique métier pour l'affichage des événements
 */
class CalendarService
{
    /**
     * Constructor avec injection des dépendances
     */
    public function __construct(
        private ReservationRepository $reservationRepository
    ) {
    }

    /**
     * Récupère les événements formatés pour FullCalendar
     */
    public function getCalendarEvents(string $start, string $end): array
    {
        // Récupérer toutes les réservations dans la plage de dates
        $reservations = $this->reservationRepository->getByDateRange(
            Carbon::parse($start)->format('Y-m-d'),
            Carbon::parse($end)->format('Y-m-d')
        );

        // Formatter les événements pour FullCalendar via le formatter dédié
        return CalendarEventFormatter::formatCollection($reservations);
    }
}
