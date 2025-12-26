<?php

namespace App\Formatters;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Carbon\Carbon;

/**
 * Formatter pour les événements du calendrier FullCalendar
 * Convertit les réservations en format compatible avec FullCalendar
 */
class CalendarEventFormatter
{
    /**
     * Formate une réservation en événement FullCalendar
     */
    public static function format(Reservation $reservation): array
    {
        $availability = $reservation->availability;
        $startDateTime = Carbon::parse($availability->date->format('Y-m-d') . ' ' . $availability->start_time);
        $endDateTime = Carbon::parse($availability->date->format('Y-m-d') . ' ' . $availability->end_time);

        $status = ReservationStatus::from($reservation->status);
        $colors = $status->colors();

        return [
            'id' => $reservation->id,
            'title' => $status->icon() . ' ' . $reservation->user->full_name,
            'start' => $startDateTime->toIso8601String(),
            'end' => $endDateTime->toIso8601String(),
            'backgroundColor' => $colors['bg'],
            'borderColor' => $colors['border'],
            'textColor' => $colors['text'],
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
     * Formate une collection de réservations
     */
    public static function formatCollection($reservations): array
    {
        return $reservations->map(fn($reservation) => self::format($reservation))->toArray();
    }
}
