<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CalendarController extends Controller
{
    /**
     * Afficher la page du calendrier
     */
    public function index()
    {
        return view('admin.calendar.index');
    }

    /**
     * API pour récupérer les événements du calendrier
     */
    public function events(Request $request)
    {
        $start = $request->get('start');
        $end = $request->get('end');

        // Récupérer toutes les réservations dans la plage de dates
        $reservations = Reservation::with(['user', 'availability'])
            ->whereHas('availability', function ($query) use ($start, $end) {
                $query->whereBetween('date', [
                    Carbon::parse($start)->format('Y-m-d'),
                    Carbon::parse($end)->format('Y-m-d')
                ]);
            })
            ->get();

        // Formatter les événements pour FullCalendar
        $events = $reservations->map(function ($reservation) {
            $availability = $reservation->availability;
            $startDateTime = Carbon::parse($availability->date->format('Y-m-d') . ' ' . $availability->start_time);
            $endDateTime = Carbon::parse($availability->date->format('Y-m-d') . ' ' . $availability->end_time);

            // Couleurs selon le statut
            $colors = [
                'pending' => ['bg' => '#FEF3C7', 'border' => '#F59E0B', 'text' => '#92400E'], // Jaune
                'confirmed' => ['bg' => '#D1FAE5', 'border' => '#10B981', 'text' => '#065F46'], // Vert
                'cancelled' => ['bg' => '#FEE2E2', 'border' => '#EF4444', 'text' => '#991B1B'], // Rouge
            ];

            $color = $colors[$reservation->status] ?? $colors['pending'];

            // Icônes selon le statut
            $icons = [
                'pending' => '⏳',
                'confirmed' => '✓',
                'cancelled' => '✗',
            ];

            $icon = $icons[$reservation->status] ?? '';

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
        });

        return response()->json($events);
    }
}
