<?php

namespace App\Services;

use App\Mail\NewBookingNotification;
use App\Mail\BookingConfirmation;
use App\Mail\BookingCancellationNotification;
use App\Models\Reservation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    protected SmsService $smsService;
    protected string $barberEmail;
    protected string $barberPhone;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
        $this->barberEmail = 'jeanjj030@gmail.com';
        $this->barberPhone = '+18199790498';
    }

    /**
     * Envoie des notifications au barbier lors d'une nouvelle réservation
     * Pour l'instant: EMAIL SEULEMENT (pas de SMS)
     */
    public function notifyBarberNewBooking(Reservation $reservation): void
    {
        $reservation->load(['user', 'availability']);

        // Envoyer email au barbier
        try {
            Mail::to($this->barberEmail)
                ->send(new NewBookingNotification($reservation));

            Log::info('Email de nouvelle réservation envoyé au barbier', [
                'reservation_id' => $reservation->id,
                'to' => $this->barberEmail,
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi de l\'email au barbier', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }

        // SMS désactivé temporairement
        // Pour réactiver, décommenter le code ci-dessous
        /*
        try {
            $message = sprintf(
                "Nouvelle réservation !\n\nClient: %s\nTél: %s\nDate: %s\nHeure: %s\n\nConfirmez sur votre tableau de bord.",
                $reservation->user->full_name,
                $reservation->user->phone,
                $reservation->availability->date->locale('fr')->isoFormat('D MMM YYYY'),
                substr($reservation->availability->start_time, 0, 5)
            );

            $this->smsService->send($this->barberPhone, $message);

            Log::info('SMS de nouvelle réservation envoyé au barbier', [
                'reservation_id' => $reservation->id,
                'to' => $this->barberPhone,
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi du SMS au barbier', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }
        */
    }

    /**
     * Envoie des notifications au client lors de la confirmation de sa réservation
     * Pour l'instant: EMAIL SEULEMENT (pas de SMS)
     */
    public function notifyClientBookingConfirmed(Reservation $reservation): void
    {
        $reservation->load(['user', 'availability']);

        // Envoyer email au client si disponible
        if ($reservation->user->email) {
            try {
                Mail::to($reservation->user->email)
                    ->send(new BookingConfirmation($reservation));

                Log::info('Email de confirmation envoyé au client', [
                    'reservation_id' => $reservation->id,
                    'to' => $reservation->user->email,
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'envoi de l\'email au client', [
                    'reservation_id' => $reservation->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // SMS désactivé temporairement
        // Pour réactiver, décommenter le code ci-dessous
        /*
        try {
            $message = sprintf(
                "Votre rendez-vous est confirmé !\n\nDate: %s\nHeure: %s\n\nMerci de votre confiance.\nBarber2025",
                $reservation->availability->date->locale('fr')->isoFormat('D MMMM YYYY'),
                substr($reservation->availability->start_time, 0, 5)
            );

            $this->smsService->send($reservation->user->phone, $message);

            Log::info('SMS de confirmation envoyé au client', [
                'reservation_id' => $reservation->id,
                'to' => $reservation->user->phone,
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi du SMS au client', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }
        */
    }

    /**
     * Envoie des notifications au client lors de l'annulation de sa réservation
     * Email + SMS avec message personnalisé du barbier
     */
    public function notifyClientBookingCancelled(Reservation $reservation, string $cancellationMessage = ''): void
    {
        $reservation->load(['user', 'availability']);

        // Envoyer email au client si disponible
        if ($reservation->user->email) {
            try {
                Mail::to($reservation->user->email)
                    ->send(new BookingCancellationNotification($reservation, $cancellationMessage));

                Log::info('Email d\'annulation envoyé au client', [
                    'reservation_id' => $reservation->id,
                    'to' => $reservation->user->email,
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'envoi de l\'email d\'annulation au client', [
                    'reservation_id' => $reservation->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Envoyer SMS au client
        try {
            $smsMessage = sprintf(
                "Votre rendez-vous du %s à %s a été annulé.\n\n%s\n\nPour reprendre RDV: %s",
                $reservation->availability->date->locale('fr')->isoFormat('D MMM'),
                substr($reservation->availability->start_time, 0, 5),
                $cancellationMessage ?: 'Contactez-nous pour plus d\'informations.',
                route('booking.availabilities')
            );

            $this->smsService->send($reservation->user->phone, $smsMessage);

            Log::info('SMS d\'annulation envoyé au client', [
                'reservation_id' => $reservation->id,
                'to' => $reservation->user->phone,
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi du SMS d\'annulation au client', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
