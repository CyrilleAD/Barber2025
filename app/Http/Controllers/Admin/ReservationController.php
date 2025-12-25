<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\AdminReservationService;
use Illuminate\Http\Request;

/**
 * Contrôleur admin pour la gestion des réservations
 */
class ReservationController extends Controller
{
    /**
     * Constructor avec injection du service
     */
    public function __construct(
        private AdminReservationService $reservationService
    ) {
    }
    /**
     * Liste de toutes les réservations
     */
    public function index(Request $request)
    {
        $reservations = $this->reservationService->getFilteredReservations(
            $request->input('status'),
            $request->input('date'),
            $request->input('search')
        );

        return view('admin.reservations.index', compact('reservations'));
    }

    /**
     * Afficher les détails d'une réservation
     */
    public function show(Reservation $reservation)
    {
        $reservation = $this->reservationService->getReservationDetails($reservation);
        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Confirmer une réservation
     */
    public function confirm(Reservation $reservation)
    {
        $result = $this->reservationService->confirmReservation($reservation);

        return redirect()->back()->with($result['type'], $result['message']);
    }

    /**
     * Annuler une réservation
     */
    public function cancel(Request $request, Reservation $reservation)
    {
        $cancellationMessage = $request->input('cancellation_message', '');
        $result = $this->reservationService->cancelReservation($reservation, $cancellationMessage);

        return redirect()->back()->with($result['type'], $result['message']);
    }

    /**
     * Supprimer une réservation
     */
    public function destroy(Reservation $reservation)
    {
        $result = $this->reservationService->deleteReservation($reservation);

        return redirect()
            ->route('admin.reservations.index')
            ->with($result['type'], $result['message']);
    }
}
