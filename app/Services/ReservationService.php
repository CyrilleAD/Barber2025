<?php

namespace App\Services;

use App\Models\Availability;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Service pour la gestion des réservations
 * Logique métier pour l'interface publique
 */
class ReservationService
{
    /**
     * Récupère les dates qui ont au moins un créneau disponible
     *
     * @param int $daysAhead Nombre de jours à afficher (défaut: 30)
     * @return array Dates groupées avec nombre de créneaux disponibles
     */
    public function getAvailableDates(int $daysAhead = 30): array
    {
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays($daysAhead);

        // Récupérer toutes les disponibilités futures et libres
        $availabilities = Availability::where('is_booked', false)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get()
            ->groupBy(function ($item) {
                return $item->date->format('Y-m-d');
            });

        $dates = [];
        foreach ($availabilities as $date => $slots) {
            $dates[] = [
                'date' => $date,
                'formatted_date' => Carbon::parse($date)->locale('fr')->isoFormat('D MMMM YYYY'),
                'day_name' => Carbon::parse($date)->locale('fr')->isoFormat('dddd'),
                'available_slots' => $slots->count(),
            ];
        }

        return $dates;
    }

    /**
     * Récupère tous les créneaux disponibles pour une date donnée
     *
     * @param string $date Format: Y-m-d
     * @return \Illuminate\Support\Collection
     */
    public function getSlotsForDate(string $date)
    {
        return Availability::where('date', $date)
            ->where('is_booked', false)
            ->where('date', '>=', Carbon::today())
            ->orderBy('start_time')
            ->get()
            ->map(function ($slot) {
                return [
                    'id' => $slot->id,
                    'start_time' => substr($slot->start_time, 0, 5),
                    'end_time' => substr($slot->end_time, 0, 5),
                    'period' => $this->determinePeriod($slot->start_time),
                ];
            })
            ->groupBy('period');
    }

    /**
     * Détermine la période (matin/après-midi) pour un créneau
     *
     * @param string $time
     * @return string
     */
    private function determinePeriod(string $time): string
    {
        $hour = (int) substr($time, 0, 2);
        return $hour < 12 ? 'morning' : 'afternoon';
    }

    /**
     * Trouve un utilisateur existant ou en crée un nouveau
     *
     * @param string $fullName
     * @param string $phone
     * @param string|null $email
     * @return User
     */
    public function findOrCreateUser(string $fullName, string $phone, ?string $email = null): User
    {
        // Nettoyer le numéro de téléphone
        $cleanPhone = $this->cleanPhoneNumber($phone);

        // Chercher par téléphone
        $user = User::where('phone', $cleanPhone)->first();

        if ($user) {
            // Mettre à jour les infos si elles ont changé
            $user->update([
                'full_name' => $fullName,
                'email' => $email,
            ]);

            return $user;
        }

        // Créer un nouveau user
        return User::create([
            'full_name' => $fullName,
            'phone' => $cleanPhone,
            'email' => $email,
        ]);
    }

    /**
     * Nettoie un numéro de téléphone et ajoute le code pays pour le Canada (+1)
     *
     * @param string $phone
     * @return string
     */
    private function cleanPhoneNumber(string $phone): string
    {
        // Enlever tous les caractères sauf chiffres et +
        $cleaned = preg_replace('/[^0-9+]/', '', $phone);

        // Si le numéro commence déjà par +, le retourner tel quel
        if (substr($cleaned, 0, 1) === '+') {
            return $cleaned;
        }

        // Si le numéro commence par 1 et a 11 chiffres, ajouter +
        if (substr($cleaned, 0, 1) === '1' && strlen($cleaned) === 11) {
            return '+' . $cleaned;
        }

        // Si le numéro a 10 chiffres (format Québec/Canada sans code pays), ajouter +1
        if (strlen($cleaned) === 10) {
            return '+1' . $cleaned;
        }

        // Sinon, retourner tel quel
        return $cleaned;
    }

    /**
     * Vérifie si un créneau est toujours disponible
     *
     * @param int $availabilityId
     * @return bool
     */
    public function isAvailabilityStillAvailable(int $availabilityId): bool
    {
        $availability = Availability::find($availabilityId);

        if (!$availability) {
            return false;
        }

        // Vérifier que c'est libre et futur
        return !$availability->is_booked &&
               $availability->date >= Carbon::today();
    }

    /**
     * Crée une réservation avec protection race condition
     *
     * @param int $availabilityId
     * @param int $userId
     * @param string|null $note
     * @return Reservation
     * @throws \Exception
     */
    public function createReservation(int $availabilityId, int $userId, ?string $note = null): Reservation
    {
        $reservation = DB::transaction(function () use ($availabilityId, $userId, $note) {
            // Lock pessimiste sur la ligne availability
            $availability = Availability::where('id', $availabilityId)
                ->where('is_booked', false)
                ->lockForUpdate()
                ->first();

            // Vérifier disponibilité
            if (!$availability) {
                throw new \Exception('Ce créneau n\'est plus disponible. Veuillez en choisir un autre.');
            }

            // Vérifier que c'est futur
            if ($availability->date < Carbon::today()) {
                throw new \Exception('Impossible de réserver un créneau passé.');
            }

            // Créer la réservation
            $reservation = Reservation::create([
                'user_id' => $userId,
                'availability_id' => $availabilityId,
                'status' => 'pending', // En attente de confirmation admin
                'note' => $note,
            ]);

            // Marquer la disponibilité comme réservée
            $availability->update(['is_booked' => true]);

            return $reservation;
        });

        // Envoyer les notifications au barbier
        try {
            $notificationService = app(NotificationService::class);
            $notificationService->notifyBarberNewBooking($reservation);
        } catch (\Exception $e) {
            // Logger l'erreur mais ne pas bloquer la réservation
            Log::error('Erreur lors de l\'envoi des notifications de nouvelle réservation', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }

        return $reservation;
    }

    /**
     * Vérifie combien de réservations un téléphone a fait aujourd'hui
     * Protection anti-spam
     *
     * @param string $phone
     * @return int
     */
    public function countReservationsTodayByPhone(string $phone): int
    {
        $cleanPhone = $this->cleanPhoneNumber($phone);

        $user = User::where('phone', $cleanPhone)->first();

        if (!$user) {
            return 0;
        }

        return Reservation::where('user_id', $user->id)
            ->whereDate('created_at', Carbon::today())
            ->count();
    }

    /**
     * Récupère les détails d'une réservation avec toutes les relations
     *
     * @param int $reservationId
     * @return Reservation|null
     */
    public function getReservationDetails(int $reservationId): ?Reservation
    {
        return Reservation::with(['user', 'availability'])
            ->find($reservationId);
    }

    /**
     * Récupère les statistiques rapides pour affichage
     *
     * @return array
     */
    public function getQuickStats(): array
    {
        $totalAvailable = Availability::where('is_booked', false)
            ->where('date', '>=', Carbon::today())
            ->count();

        $nextAvailable = Availability::where('is_booked', false)
            ->where('date', '>=', Carbon::today())
            ->orderBy('date')
            ->orderBy('start_time')
            ->first();

        $todayReservations = Reservation::whereHas('availability', function ($query) {
            $query->where('date', Carbon::today());
        })->count();

        return [
            'available_slots' => $totalAvailable,
            'next_available_date' => $nextAvailable ?
                $nextAvailable->date->locale('fr')->isoFormat('D MMMM YYYY') :
                'Aucune',
            'today_reservations' => $todayReservations,
        ];
    }
}
