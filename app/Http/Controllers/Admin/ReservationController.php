<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\NotificationService;
use App\Services\GoogleCalendarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Contrôleur admin pour la gestion des réservations
 */
class ReservationController extends Controller
{
    /**
     * Liste de toutes les réservations
     */
    public function index(Request $request)
    {
        $query = Reservation::with(['user', 'availability']);

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereHas('availability', function ($q) use ($request) {
                $q->where('date', $request->date);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Tri par date décroissante (les plus récents en premier)
        $query->join('availabilities', 'reservations.availability_id', '=', 'availabilities.id')
              ->orderBy('availabilities.date', 'desc')
              ->orderBy('availabilities.start_time', 'desc')
              ->select('reservations.*');

        $reservations = $query->paginate(15);

        return view('admin.reservations.index', compact('reservations'));
    }

    /**
     * Afficher les détails d'une réservation
     */
    public function show(Reservation $reservation)
    {
        $reservation->load(['user', 'availability']);
        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Confirmer une réservation
     */
    public function confirm(Reservation $reservation, NotificationService $notificationService, GoogleCalendarService $calendarService)
    {
        if ($reservation->status === 'confirmed') {
            return redirect()
                ->back()
                ->with('warning', 'Cette réservation est déjà confirmée.');
        }

        if ($reservation->status === 'cancelled') {
            return redirect()
                ->back()
                ->with('error', 'Impossible de confirmer une réservation annulée.');
        }

        $reservation->update(['status' => 'confirmed']);

        // Créer l'événement Google Calendar
        try {
            $eventId = $calendarService->createEvent($reservation);
            if ($eventId) {
                $reservation->update(['google_event_id' => $eventId]);
                Log::info('Google Calendar event created for reservation', [
                    'reservation_id' => $reservation->id,
                    'event_id' => $eventId,
                ]);
            }
        } catch (\Exception $e) {
            // Logger l'erreur mais ne pas bloquer la confirmation
            Log::error('Erreur lors de la création de l\'événement Google Calendar', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }

        // Envoyer les notifications au client
        try {
            $notificationService->notifyClientBookingConfirmed($reservation);
        } catch (\Exception $e) {
            // Logger l'erreur mais ne pas bloquer la confirmation
            Log::error('Erreur lors de l\'envoi des notifications de confirmation', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Réservation confirmée avec succès. Le client a été notifié.');
    }

    /**
     * Annuler une réservation
     */
    public function cancel(Request $request, Reservation $reservation, NotificationService $notificationService, GoogleCalendarService $calendarService)
    {
        if ($reservation->status === 'cancelled') {
            return redirect()
                ->back()
                ->with('warning', 'Cette réservation est déjà annulée.');
        }

        // Récupérer le message d'annulation
        $cancellationMessage = $request->input('cancellation_message', '');

        // Supprimer l'événement Google Calendar si existant
        if ($reservation->google_event_id) {
            try {
                $calendarService->deleteEvent($reservation->google_event_id);
                Log::info('Google Calendar event deleted for cancelled reservation', [
                    'reservation_id' => $reservation->id,
                    'event_id' => $reservation->google_event_id,
                ]);
            } catch (\Exception $e) {
                // Logger l'erreur mais ne pas bloquer l'annulation
                Log::error('Erreur lors de la suppression de l\'événement Google Calendar', [
                    'reservation_id' => $reservation->id,
                    'event_id' => $reservation->google_event_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Annuler la réservation
        $reservation->update(['status' => 'cancelled', 'google_event_id' => null]);

        // Libérer le créneau
        $reservation->availability->update(['is_booked' => false]);

        // Envoyer les notifications au client avec le message personnalisé
        try {
            $notificationService->notifyClientBookingCancelled($reservation, $cancellationMessage);
        } catch (\Exception $e) {
            // Logger l'erreur mais ne pas bloquer l'annulation
            Log::error('Erreur lors de l\'envoi des notifications d\'annulation', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Réservation annulée, créneau libéré et client notifié.');
    }

    /**
     * Supprimer une réservation
     */
    public function destroy(Reservation $reservation, GoogleCalendarService $calendarService)
    {
        // Supprimer l'événement Google Calendar si existant
        if ($reservation->google_event_id) {
            try {
                $calendarService->deleteEvent($reservation->google_event_id);
                Log::info('Google Calendar event deleted for deleted reservation', [
                    'reservation_id' => $reservation->id,
                    'event_id' => $reservation->google_event_id,
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de la suppression de l\'événement Google Calendar', [
                    'reservation_id' => $reservation->id,
                    'event_id' => $reservation->google_event_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Libérer le créneau si la réservation n'était pas annulée
        if ($reservation->status !== 'cancelled') {
            $reservation->availability->update(['is_booked' => false]);
        }

        $reservation->delete();

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Réservation supprimée avec succès.');
    }
}
