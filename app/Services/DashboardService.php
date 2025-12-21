<?php

namespace App\Services;

use App\Models\Availability;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Service pour les statistiques et données du dashboard admin
 */
class DashboardService
{
    /**
     * Récupère les KPIs (indicateurs clés de performance)
     *
     * @return array
     */
    public function getKPIs(): array
    {
        return [
            'available_slots' => $this->countAvailableSlots(),
            'today_reservations' => $this->countTodayReservations(),
            'pending_reservations' => $this->countPendingReservations(),
            'total_clients' => $this->countTotalClients(),
        ];
    }

    /**
     * Compte les créneaux disponibles (futurs et libres)
     */
    private function countAvailableSlots(): int
    {
        return Availability::where('is_booked', false)
            ->where('date', '>=', Carbon::today())
            ->count();
    }

    /**
     * Compte les réservations d'aujourd'hui
     */
    private function countTodayReservations(): int
    {
        return Reservation::whereHas('availability', function ($query) {
            $query->where('date', Carbon::today());
        })->count();
    }

    /**
     * Compte les réservations en attente de confirmation
     */
    private function countPendingReservations(): int
    {
        return Reservation::where('status', 'pending')
            ->whereHas('availability', function ($query) {
                $query->where('date', '>=', Carbon::today());
            })
            ->count();
    }

    /**
     * Compte le nombre total de clients
     */
    private function countTotalClients(): int
    {
        return User::count();
    }

    /**
     * Récupère les réservations d'aujourd'hui avec détails
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTodayReservations()
    {
        return Reservation::with(['user', 'availability'])
            ->whereHas('availability', function ($query) {
                $query->where('date', Carbon::today());
            })
            ->join('availabilities', 'reservations.availability_id', '=', 'availabilities.id')
            ->orderBy('availabilities.start_time')
            ->select('reservations.*')
            ->get();
    }

    /**
     * Récupère les prochaines réservations (7 jours)
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUpcomingReservations(int $limit = 10)
    {
        return Reservation::with(['user', 'availability'])
            ->whereHas('availability', function ($query) {
                $query->where('date', '>=', Carbon::today())
                      ->where('date', '<=', Carbon::today()->addDays(7));
            })
            ->join('availabilities', 'reservations.availability_id', '=', 'availabilities.id')
            ->orderBy('availabilities.date')
            ->orderBy('availabilities.start_time')
            ->select('reservations.*')
            ->limit($limit)
            ->get();
    }

    /**
     * Statistiques des 7 derniers jours (pour graphique)
     *
     * @return array
     */
    public function getWeeklyStats(): array
    {
        $stats = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $count = Reservation::whereHas('availability', function ($query) use ($date) {
                $query->where('date', $date);
            })->count();

            $confirmed = Reservation::where('status', 'confirmed')
                ->whereHas('availability', function ($query) use ($date) {
                    $query->where('date', $date);
                })->count();

            $stats[] = [
                'date' => $date->format('Y-m-d'),
                'day_short' => $date->locale('fr')->isoFormat('ddd'),
                'day_full' => $date->locale('fr')->isoFormat('dddd'),
                'total' => $count,
                'confirmed' => $confirmed,
            ];
        }

        return $stats;
    }

    /**
     * Statistiques mensuelles
     *
     * @return array
     */
    public function getMonthlyStats(): array
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $totalReservations = Reservation::whereHas('availability', function ($query) use ($startOfMonth, $endOfMonth) {
            $query->whereBetween('date', [$startOfMonth, $endOfMonth]);
        })->count();

        $confirmedReservations = Reservation::where('status', 'confirmed')
            ->whereHas('availability', function ($query) use ($startOfMonth, $endOfMonth) {
                $query->whereBetween('date', [$startOfMonth, $endOfMonth]);
            })->count();

        $cancelledReservations = Reservation::where('status', 'cancelled')
            ->whereHas('availability', function ($query) use ($startOfMonth, $endOfMonth) {
                $query->whereBetween('date', [$startOfMonth, $endOfMonth]);
            })->count();

        $confirmationRate = $totalReservations > 0
            ? round(($confirmedReservations / $totalReservations) * 100, 1)
            : 0;

        return [
            'total' => $totalReservations,
            'confirmed' => $confirmedReservations,
            'cancelled' => $cancelledReservations,
            'pending' => $totalReservations - $confirmedReservations - $cancelledReservations,
            'confirmation_rate' => $confirmationRate,
        ];
    }

    /**
     * Heures les plus populaires (statistiques globales)
     *
     * @return array
     */
    public function getPopularHours(): array
    {
        $hours = Reservation::join('availabilities', 'reservations.availability_id', '=', 'availabilities.id')
            ->select(
                DB::raw('HOUR(availabilities.start_time) as hour'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('hour')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'hour' => str_pad($item->hour, 2, '0', STR_PAD_LEFT) . ':00',
                    'count' => $item->count,
                ];
            })
            ->toArray();

        return $hours;
    }

    /**
     * Clients les plus fidèles (top 5)
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTopClients(int $limit = 5)
    {
        return User::withCount('reservations')
            ->orderBy('reservations_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Taux de remplissage pour une période donnée
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return float
     */
    public function getOccupancyRate(Carbon $startDate, Carbon $endDate): float
    {
        $totalSlots = Availability::whereBetween('date', [$startDate, $endDate])->count();

        if ($totalSlots === 0) {
            return 0;
        }

        $bookedSlots = Availability::whereBetween('date', [$startDate, $endDate])
            ->where('is_booked', true)
            ->count();

        return round(($bookedSlots / $totalSlots) * 100, 1);
    }

    /**
     * Répartition des réservations par statut (pour graphique camembert)
     *
     * @return array
     */
    public function getReservationsByStatus(): array
    {
        $pending = Reservation::where('status', 'pending')->count();
        $confirmed = Reservation::where('status', 'confirmed')->count();
        $cancelled = Reservation::where('status', 'cancelled')->count();

        return [
            'pending' => $pending,
            'confirmed' => $confirmed,
            'cancelled' => $cancelled,
        ];
    }
}
