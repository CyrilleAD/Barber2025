<?php

namespace App\Repositories;

use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository pour l'accès aux données des réservations
 * Responsable uniquement des requêtes à la base de données
 */
class ReservationRepository
{
    /**
     * Récupère une réservation avec ses relations
     */
    public function findWithRelations(int $id): ?Reservation
    {
        return Reservation::with(['user', 'availability'])->find($id);
    }

    /**
     * Récupère les réservations dans une plage de dates
     */
    public function getByDateRange(string $startDate, string $endDate): Collection
    {
        return Reservation::with(['user', 'availability'])
            ->whereHas('availability', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
            })
            ->get();
    }

    /**
     * Récupère toutes les réservations avec filtres et pagination
     */
    public function getAllWithFilters(
        ?string $status = null,
        ?string $date = null,
        ?string $search = null,
        int $perPage = 15
    ): LengthAwarePaginator {
        $query = Reservation::with(['user', 'availability']);

        // Filtre par statut
        if ($status) {
            $query->where('status', $status);
        }

        // Filtre par date
        if ($date) {
            $query->whereHas('availability', function ($q) use ($date) {
                $q->where('date', $date);
            });
        }

        // Recherche par nom, téléphone ou email
        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Tri par date décroissante
        $query->join('availabilities', 'reservations.availability_id', '=', 'availabilities.id')
              ->orderBy('availabilities.date', 'desc')
              ->orderBy('availabilities.start_time', 'desc')
              ->select('reservations.*');

        return $query->paginate($perPage);
    }

    /**
     * Compte les réservations d'un utilisateur créées aujourd'hui
     */
    public function countTodayByUserId(int $userId): int
    {
        return Reservation::where('user_id', $userId)
            ->whereDate('created_at', Carbon::today())
            ->count();
    }

    /**
     * Récupère le nombre de réservations pour aujourd'hui
     */
    public function countTodayReservations(): int
    {
        return Reservation::whereHas('availability', function ($query) {
            $query->where('date', Carbon::today());
        })->count();
    }

    /**
     * Crée une réservation
     */
    public function create(int $availabilityId, int $userId, ?string $note = null): Reservation
    {
        return Reservation::create([
            'user_id' => $userId,
            'availability_id' => $availabilityId,
            'status' => 'pending',
            'note' => $note,
        ]);
    }

    /**
     * Met à jour le statut d'une réservation
     */
    public function updateStatus(Reservation $reservation, string $status): bool
    {
        return $reservation->update(['status' => $status]);
    }

    /**
     * Met à jour l'ID de l'événement Google Calendar
     */
    public function updateGoogleEventId(Reservation $reservation, ?string $eventId): bool
    {
        return $reservation->update(['google_event_id' => $eventId]);
    }

    /**
     * Supprime une réservation
     */
    public function delete(Reservation $reservation): bool
    {
        return $reservation->delete();
    }
}
