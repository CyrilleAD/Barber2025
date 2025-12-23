<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Services\ReservationService;
use Illuminate\Http\Request;

/**
 * Contrôleur pour l'interface publique de réservation
 * Pas d'authentification requise
 */
class BookingController extends Controller
{
    /**
     * Service de réservation
     */
    protected ReservationService $reservationService;

    /**
     * Constructor
     */
    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    /**
     * Page d'accueil publique
     */
    public function index()
    {
        // Récupérer quelques statistiques
        $stats = $this->reservationService->getQuickStats();

        return view('booking.index', compact('stats'));
    }

    /**
     * Liste des dates avec disponibilités (calendrier)
     */
    public function availabilities()
    {
        // Récupérer les dates disponibles pour les 30 prochains jours
        $dates = $this->reservationService->getAvailableDates(30);

        if (empty($dates)) {
            return view('booking.availabilities', [
                'dates' => [],
                'message' => 'Aucune disponibilité pour le moment. Veuillez réessayer plus tard.',
            ]);
        }

        return view('booking.availabilities', compact('dates'));
    }

    /**
     * Afficher les créneaux pour une date donnée
     *
     * @param string $date Format: Y-m-d
     */
    public function selectDate(string $date)
    {
        // Valider le format de la date
        try {
            $dateObj = \Carbon\Carbon::createFromFormat('Y-m-d', $date);
        } catch (\Exception $e) {
            return redirect()
                ->route('booking.availabilities')
                ->with('error', 'Format de date invalide.');
        }

        // Vérifier que c'est une date future ou aujourd'hui
        if ($dateObj->startOfDay()->lt(\Carbon\Carbon::today())) {
            return redirect()
                ->route('booking.availabilities')
                ->with('error', 'Impossible de réserver un créneau passé.');
        }

        // Récupérer les créneaux pour cette date (groupés par période)
        $slots = $this->reservationService->getSlotsForDate($date);

        if ($slots->isEmpty()) {
            return redirect()
                ->route('booking.availabilities')
                ->with('warning', 'Aucun créneau disponible pour cette date.');
        }

        return view('booking.select-date', [
            'date' => $date,
            'formatted_date' => $dateObj->locale('fr')->isoFormat('dddd D MMMM YYYY'),
            'slots' => $slots,
        ]);
    }

    /**
     * Traiter la réservation
     */
    public function storeReservation(StoreReservationRequest $request)
    {
        try {
            // Vérifier la limite anti-spam (max 3 réservations/jour par téléphone)
            $count = $this->reservationService->countReservationsTodayByPhone($request->phone);
            if ($count >= 3) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Vous avez atteint la limite de réservations pour aujourd\'hui. Contactez-nous par téléphone si besoin.');
            }

            // Vérifier que le créneau est toujours disponible
            if (!$this->reservationService->isAvailabilityStillAvailable($request->availability_id)) {
                return redirect()
                    ->route('booking.availabilities')
                    ->with('error', 'Désolé, ce créneau vient d\'être réservé par quelqu\'un d\'autre. Veuillez en choisir un autre.');
            }

            // Trouver ou créer l'utilisateur
            $user = $this->reservationService->findOrCreateUser(
                $request->full_name,
                $request->phone,
                $request->email
            );

            // Créer la réservation (avec transaction DB + lock)
            $reservation = $this->reservationService->createReservation(
                $request->availability_id,
                $user->id,
                $request->note
            );

            // Rediriger vers la page de confirmation
            return redirect()
                ->route('booking.confirmation', $reservation->id)
                ->with('success', 'Votre réservation a été enregistrée avec succès !');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Page de confirmation après réservation
     *
     * @param int $reservationId
     */
    public function confirmation(int $reservationId)
    {
        $reservation = $this->reservationService->getReservationDetails($reservationId);

        if (!$reservation) {
            return redirect()
                ->route('home')
                ->with('error', 'Réservation introuvable.');
        }

        return view('booking.confirmation', compact('reservation'));
    }
}
