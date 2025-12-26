<?php

namespace App\Services;

use App\DTOs\AvailableDateDTO;
use App\DTOs\TimeSlotDTO;
use App\Formatters\DateFormatter;
use App\Helpers\PhoneHelper;
use App\Models\Reservation;
use App\Models\User;
use App\Repositories\AvailabilityRepository;
use App\Repositories\ReservationRepository;
use App\Repositories\UserRepository;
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
     * Constructor avec injection des repositories
     */
    public function __construct(
        private ReservationRepository $reservationRepository,
        private AvailabilityRepository $availabilityRepository,
        private UserRepository $userRepository
    ) {
    }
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

        // Récupérer toutes les disponibilités futures et libres via le repository
        $availabilities = $this->availabilityRepository
            ->getAvailableBetweenDates($startDate, $endDate)
            ->groupBy(function ($item) {
                return $item->date->format('Y-m-d');
            });

        $dates = [];
        foreach ($availabilities as $date => $slots) {
            $dates[] = AvailableDateDTO::fromDateAndSlots($date, $slots)->toArray();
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
        return $this->availabilityRepository
            ->getAvailableForDate($date)
            ->map(fn($slot) => TimeSlotDTO::fromAvailability($slot)->toArray())
            ->groupBy('period');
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
        // Nettoyer le numéro de téléphone via le helper
        $cleanPhone = PhoneHelper::clean($phone);

        // Chercher par téléphone via le repository
        $user = $this->userRepository->findByPhone($cleanPhone);

        if ($user) {
            // Mettre à jour les infos si elles ont changé
            $this->userRepository->update($user, $fullName, $email);
            return $user;
        }

        // Créer un nouveau user via le repository
        return $this->userRepository->create($fullName, $cleanPhone, $email);
    }

    /**
     * Vérifie si un créneau est toujours disponible
     *
     * @param int $availabilityId
     * @return bool
     */
    public function isAvailabilityStillAvailable(int $availabilityId): bool
    {
        return $this->availabilityRepository->isAvailableAndFuture($availabilityId);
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
            // Lock pessimiste sur la ligne availability via le repository
            $availability = $this->availabilityRepository->findForUpdate($availabilityId, true);

            // Vérifier disponibilité
            if (!$availability) {
                throw new \Exception('Ce créneau n\'est plus disponible. Veuillez en choisir un autre.');
            }

            // Vérifier que c'est futur
            if ($availability->date < Carbon::today()) {
                throw new \Exception('Impossible de réserver un créneau passé.');
            }

            // Créer la réservation via le repository
            $reservation = $this->reservationRepository->create($availabilityId, $userId, $note);

            // Marquer la disponibilité comme réservée via le repository
            $this->availabilityRepository->markAsBooked($availability);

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
        $cleanPhone = PhoneHelper::clean($phone);

        $user = $this->userRepository->findByPhone($cleanPhone);

        if (!$user) {
            return 0;
        }

        return $this->reservationRepository->countTodayByUserId($user->id);
    }

    /**
     * Récupère les détails d'une réservation avec toutes les relations
     *
     * @param int $reservationId
     * @return Reservation|null
     */
    public function getReservationDetails(int $reservationId): ?Reservation
    {
        return $this->reservationRepository->findWithRelations($reservationId);
    }

    /**
     * Récupère les statistiques rapides pour affichage
     *
     * @return array
     */
    public function getQuickStats(): array
    {
        $totalAvailable = $this->availabilityRepository->countAvailableFromToday();
        $nextAvailable = $this->availabilityRepository->getNextAvailable();
        $todayReservations = $this->reservationRepository->countTodayReservations();

        return [
            'available_slots' => $totalAvailable,
            'next_available_date' => $nextAvailable ?
                DateFormatter::toShortFrench($nextAvailable->date) :
                'Aucune',
            'today_reservations' => $todayReservations,
        ];
    }
}
