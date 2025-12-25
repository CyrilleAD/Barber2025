<?php

namespace App\Repositories;

use App\Models\Availability;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository pour l'accès aux données des disponibilités
 * Responsable uniquement des requêtes à la base de données
 */
class AvailabilityRepository
{
    /**
     * Récupère une disponibilité par ID
     */
    public function find(int $id): ?Availability
    {
        return Availability::find($id);
    }

    /**
     * Récupère une disponibilité avec lock pessimiste pour éviter les race conditions
     */
    public function findForUpdate(int $id, bool $onlyAvailable = true): ?Availability
    {
        $query = Availability::where('id', $id);

        if ($onlyAvailable) {
            $query->where('is_booked', false);
        }

        return $query->lockForUpdate()->first();
    }

    /**
     * Récupère toutes les disponibilités libres entre deux dates
     */
    public function getAvailableBetweenDates(Carbon $startDate, Carbon $endDate): Collection
    {
        return Availability::where('is_booked', false)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Récupère les disponibilités libres pour une date donnée
     */
    public function getAvailableForDate(string $date): Collection
    {
        return Availability::where('date', $date)
            ->where('is_booked', false)
            ->where('date', '>=', Carbon::today())
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Compte le nombre de créneaux disponibles à partir d'aujourd'hui
     */
    public function countAvailableFromToday(): int
    {
        return Availability::where('is_booked', false)
            ->where('date', '>=', Carbon::today())
            ->count();
    }

    /**
     * Récupère le prochain créneau disponible
     */
    public function getNextAvailable(): ?Availability
    {
        return Availability::where('is_booked', false)
            ->where('date', '>=', Carbon::today())
            ->orderBy('date')
            ->orderBy('start_time')
            ->first();
    }

    /**
     * Marque une disponibilité comme réservée
     */
    public function markAsBooked(Availability $availability): bool
    {
        return $availability->update(['is_booked' => true]);
    }

    /**
     * Libère une disponibilité (marque comme disponible)
     */
    public function markAsAvailable(Availability $availability): bool
    {
        return $availability->update(['is_booked' => false]);
    }

    /**
     * Vérifie si une disponibilité est libre et future
     */
    public function isAvailableAndFuture(int $availabilityId): bool
    {
        $availability = $this->find($availabilityId);

        if (!$availability) {
            return false;
        }

        return !$availability->is_booked && $availability->date >= Carbon::today();
    }

    /**
     * Récupère toutes les disponibilités avec filtres et pagination
     */
    public function getAllWithFilters(
        ?string $date = null,
        ?string $status = null,
        ?string $period = null,
        bool $showPast = false,
        int $perPage = 20
    ): \Illuminate\Contracts\Pagination\LengthAwarePaginator {
        $query = Availability::query()->with('reservation.user');

        // Filtre par date
        if ($date) {
            $query->whereDate('date', $date);
        }

        // Filtre par statut (libre/réservé)
        if ($status) {
            if ($status === 'available') {
                $query->where('is_booked', false);
            } elseif ($status === 'booked') {
                $query->where('is_booked', true);
            }
        }

        // Filtres rapides (aujourd'hui, cette semaine, ce mois)
        if ($period) {
            switch ($period) {
                case 'today':
                    $query->whereDate('date', Carbon::now()->toDateString());
                    break;
                case 'week':
                    $query->whereBetween('date', [
                        Carbon::now()->startOfWeek()->toDateString(),
                        Carbon::now()->endOfWeek()->toDateString()
                    ]);
                    break;
                case 'month':
                    $query->whereYear('date', Carbon::now()->year)
                          ->whereMonth('date', Carbon::now()->month);
                    break;
            }
        }

        // Afficher seulement les créneaux futurs par défaut
        if (!$showPast) {
            $query->where('date', '>=', Carbon::now()->toDateString());
        }

        // Tri par date puis heure
        $query->orderBy('date', 'asc')
              ->orderBy('start_time', 'asc');

        return $query->paginate($perPage)->withQueryString();
    }
}
