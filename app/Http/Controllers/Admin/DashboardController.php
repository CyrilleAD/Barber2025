<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;

/**
 * Contrôleur du dashboard admin
 * Affiche les statistiques et vue d'ensemble
 */
class DashboardController extends Controller
{
    /**
     * Service de dashboard
     */
    protected DashboardService $dashboardService;

    /**
     * Constructor
     */
    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Affiche le tableau de bord admin
     */
    public function index()
    {
        // KPIs (Indicateurs clés)
        $kpis = $this->dashboardService->getKPIs();

        // Réservations d'aujourd'hui
        $todayReservations = $this->dashboardService->getTodayReservations();

        // Prochaines réservations (7 jours)
        $upcomingReservations = $this->dashboardService->getUpcomingReservations(10);

        // Statistiques hebdomadaires (pour graphique)
        $weeklyStats = $this->dashboardService->getWeeklyStats();

        // Statistiques mensuelles
        $monthlyStats = $this->dashboardService->getMonthlyStats();

        // Heures les plus populaires
        $popularHours = $this->dashboardService->getPopularHours();

        // Clients les plus fidèles
        $topClients = $this->dashboardService->getTopClients(5);

        // Répartition par statut
        $statusStats = $this->dashboardService->getReservationsByStatus();

        return view('admin.dashboard', compact(
            'kpis',
            'todayReservations',
            'upcomingReservations',
            'weeklyStats',
            'monthlyStats',
            'popularHours',
            'topClients',
            'statusStats'
        ));
    }
}
