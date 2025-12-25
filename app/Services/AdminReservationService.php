<?php

namespace App\Services;

use App\Models\Reservation;
use App\Repositories\AvailabilityRepository;
use App\Repositories\ReservationRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

/**
 * Service pour la gestion admin des réservations
 * Logique métier pour l'interface d'administration
 */
class AdminReservationService
{
    /**
     * Constructor avec injection des dépendances
     */
    public function __construct(
        private ReservationRepository $reservationRepository,
        private AvailabilityRepository $availabilityRepository,
        private NotificationService $notificationService,
        private GoogleCalendarService $calendarService
    ) {
    }

    /**
     * Récupère toutes les réservations avec filtres et pagination
     */
    public function getFilteredReservations(
        ?string $status = null,
        ?string $date = null,
        ?string $search = null,
        int $perPage = 15
    ): LengthAwarePaginator {
        return $this->reservationRepository->getAllWithFilters($status, $date, $search, $perPage);
    }

    /**
     * Récupère les détails d'une réservation
     */
    public function getReservationDetails(Reservation $reservation): Reservation
    {
        $reservation->load(['user', 'availability']);
        return $reservation;
    }

    /**
     * Confirme une réservation
     */
    public function confirmReservation(Reservation $reservation): array
    {
        // Vérifier si déjà confirmée
        if ($reservation->status === 'confirmed') {
            return [
                'success' => false,
                'type' => 'warning',
                'message' => 'Cette réservation est déjà confirmée.',
            ];
        }

        // Vérifier si annulée
        if ($reservation->status === 'cancelled') {
            return [
                'success' => false,
                'type' => 'error',
                'message' => 'Impossible de confirmer une réservation annulée.',
            ];
        }

        // Mettre à jour le statut
        $this->reservationRepository->updateStatus($reservation, 'confirmed');

        // Créer l'événement Google Calendar
        $this->createGoogleCalendarEvent($reservation);

        // Envoyer les notifications au client
        $this->sendConfirmationNotification($reservation);

        return [
            'success' => true,
            'type' => 'success',
            'message' => 'Réservation confirmée avec succès. Le client a été notifié.',
        ];
    }

    /**
     * Annule une réservation
     */
    public function cancelReservation(Reservation $reservation, string $cancellationMessage = ''): array
    {
        // Vérifier si déjà annulée
        if ($reservation->status === 'cancelled') {
            return [
                'success' => false,
                'type' => 'warning',
                'message' => 'Cette réservation est déjà annulée.',
            ];
        }

        // Supprimer l'événement Google Calendar si existant
        $this->deleteGoogleCalendarEvent($reservation);

        // Annuler la réservation
        $this->reservationRepository->updateStatus($reservation, 'cancelled');
        $this->reservationRepository->updateGoogleEventId($reservation, null);

        // Libérer le créneau
        $this->availabilityRepository->markAsAvailable($reservation->availability);

        // Envoyer les notifications au client
        $this->sendCancellationNotification($reservation, $cancellationMessage);

        return [
            'success' => true,
            'type' => 'success',
            'message' => 'Réservation annulée, créneau libéré et client notifié.',
        ];
    }

    /**
     * Supprime une réservation
     */
    public function deleteReservation(Reservation $reservation): array
    {
        // Supprimer l'événement Google Calendar si existant
        $this->deleteGoogleCalendarEvent($reservation);

        // Libérer le créneau si la réservation n'était pas annulée
        if ($reservation->status !== 'cancelled') {
            $this->availabilityRepository->markAsAvailable($reservation->availability);
        }

        // Supprimer la réservation
        $this->reservationRepository->delete($reservation);

        return [
            'success' => true,
            'type' => 'success',
            'message' => 'Réservation supprimée avec succès.',
        ];
    }

    /**
     * Crée un événement Google Calendar pour la réservation
     */
    private function createGoogleCalendarEvent(Reservation $reservation): void
    {
        try {
            $eventId = $this->calendarService->createEvent($reservation);
            if ($eventId) {
                $this->reservationRepository->updateGoogleEventId($reservation, $eventId);
                Log::info('Google Calendar event created for reservation', [
                    'reservation_id' => $reservation->id,
                    'event_id' => $eventId,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de l\'événement Google Calendar', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Supprime un événement Google Calendar
     */
    private function deleteGoogleCalendarEvent(Reservation $reservation): void
    {
        if (!$reservation->google_event_id) {
            return;
        }

        try {
            $this->calendarService->deleteEvent($reservation->google_event_id);
            Log::info('Google Calendar event deleted for reservation', [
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

    /**
     * Envoie la notification de confirmation au client
     */
    private function sendConfirmationNotification(Reservation $reservation): void
    {
        try {
            $this->notificationService->notifyClientBookingConfirmed($reservation);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi des notifications de confirmation', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Envoie la notification d'annulation au client
     */
    private function sendCancellationNotification(Reservation $reservation, string $message): void
    {
        try {
            $this->notificationService->notifyClientBookingCancelled($reservation, $message);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi des notifications d\'annulation', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
