<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Availability;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Contrôleur du dashboard admin
 * Affiche les statistiques et vue d'ensemble
 */
class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord admin
     */
    public function index()
    {
        // Statistiques du jour
        $today = now()->toDateString();

        // Compter les disponibilités du jour
        $todayAvailabilities = Availability::whereDate('date', $today)->count();
        $todayBooked = Availability::whereDate('date', $today)
            ->where('is_booked', true)
            ->count();

        // Réservations en attente
        $pendingReservations = Reservation::where('status', 'pending')->count();

        // Total clients
        $totalClients = User::count();

        // Prochaines réservations confirmées (5 prochaines)
        $upcomingReservations = Reservation::with(['user', 'availability'])
            ->where('status', 'confirmed')
            ->whereHas('availability', function ($query) {
                $query->where('date', '>=', now()->toDateString());
            })
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'todayAvailabilities',
            'todayBooked',
            'pendingReservations',
            'totalClients',
            'upcomingReservations'
        ));
    }
}
