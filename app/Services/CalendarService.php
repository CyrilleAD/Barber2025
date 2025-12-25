<?php

namespace App\Services;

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

        // Formatter les événements pour FullCalendar
        return $reservations->map(function ($reservation) {
            return $this->formatReservationAsEvent($reservation);
        })->toArray();
    }

    /**
     * Formate une réservation en événement FullCalendar
     */
    private function formatReservationAsEvent($reservation): array
    {
        $availability = $reservation->availability;
        $startDateTime = Carbon::parse($availability->date->format('Y-m-d') . ' ' . $availability->start_time);
        $endDateTime = Carbon::parse($availability->date->format('Y-m-d') . ' ' . $availability->end_time);

        $color = $this->getColorByStatus($reservation->status);
        $icon = $this->getIconByStatus($reservation->status);

        return [
            'id' => $reservation->id,
            'title' => $icon . ' ' . $reservation->user->full_name,
            'start' => $startDateTime->toIso8601String(),
            'end' => $endDateTime->toIso8601String(),
            'backgroundColor' => $color['bg'],
            'borderColor' => $color['border'],
            'textColor' => $color['text'],
            'extendedProps' => [
                'status' => $reservation->status,
                'phone' => $reservation->user->phone,
                'email' => $reservation->user->email,
                'note' => $reservation->note,
                'reservationId' => $reservation->id,
            ],
            'url' => route('admin.reservations.show', $reservation->id),
        ];
    }

    /**
     * Récupère la couleur selon le statut
     */
    private function getColorByStatus(string $status): array
    {
        $colors = [
            'pending' => ['bg' => '#FEF3C7', 'border' => '#F59E0B', 'text' => '#92400E'],
            'confirmed' => ['bg' => '#D1FAE5', 'border' => '#10B981', 'text' => '#065F46'],
            'cancelled' => ['bg' => '#FEE2E2', 'border' => '#EF4444', 'text' => '#991B1B'],
        ];

        return $colors[$status] ?? $colors['pending'];
    }

    /**
     * Récupère l'icône selon le statut
     */
    private function getIconByStatus(string $status): string
    {
        $icons = [
            'pending' => '⏳',
            'confirmed' => '✓',
            'cancelled' => '✗',
        ];

        return $icons[$status] ?? '';
    }
}
