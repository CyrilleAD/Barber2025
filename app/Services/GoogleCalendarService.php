<?php

namespace App\Services;

use App\Models\GoogleToken;
use App\Models\Reservation;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class GoogleCalendarService
{
    protected Client $client;
    protected ?Calendar $service = null;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(config('services.google.redirect_uri'));
        $this->client->addScope(Calendar::CALENDAR);
        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');
    }

    /**
     * Get the authorization URL for OAuth flow
     */
    public function getAuthUrl(): string
    {
        return $this->client->createAuthUrl();
    }

    /**
     * Exchange authorization code for tokens and store them
     */
    public function authenticate(string $code): bool
    {
        try {
            $token = $this->client->fetchAccessTokenWithAuthCode($code);

            if (isset($token['error'])) {
                Log::error('Google OAuth error', ['error' => $token['error']]);
                return false;
            }

            $this->storeToken($token);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to authenticate with Google', [
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Store the token in database
     */
    protected function storeToken(array $token): void
    {
        GoogleToken::updateOrCreate(
            ['service' => 'calendar'],
            [
                'access_token' => $token['access_token'],
                'refresh_token' => $token['refresh_token'] ?? null,
                'expires_in' => $token['expires_in'] ?? null,
                'expires_at' => isset($token['expires_in'])
                    ? Carbon::now()->addSeconds($token['expires_in'])
                    : null,
            ]
        );
    }

    /**
     * Load stored token and refresh if needed
     */
    protected function loadToken(): bool
    {
        $tokenRecord = GoogleToken::getToken('calendar');

        if (!$tokenRecord) {
            return false;
        }

        $token = [
            'access_token' => $tokenRecord->access_token,
            'refresh_token' => $tokenRecord->refresh_token,
            'expires_in' => $tokenRecord->expires_in,
            'created' => $tokenRecord->expires_at
                ? $tokenRecord->expires_at->subSeconds($tokenRecord->expires_in ?? 3600)->timestamp
                : time(),
        ];

        $this->client->setAccessToken($token);

        // Refresh token if expired
        if ($this->client->isAccessTokenExpired() && $tokenRecord->refresh_token) {
            try {
                $newToken = $this->client->fetchAccessTokenWithRefreshToken($tokenRecord->refresh_token);

                if (isset($newToken['error'])) {
                    Log::error('Failed to refresh Google token', ['error' => $newToken['error']]);
                    return false;
                }

                $this->storeToken($newToken);
            } catch (\Exception $e) {
                Log::error('Failed to refresh Google token', [
                    'error' => $e->getMessage(),
                ]);
                return false;
            }
        }

        return true;
    }

    /**
     * Get the Calendar service instance
     */
    protected function getService(): ?Calendar
    {
        if (!$this->loadToken()) {
            return null;
        }

        if (!$this->service) {
            $this->service = new Calendar($this->client);
        }

        return $this->service;
    }

    /**
     * Check if the service is authenticated
     */
    public function isAuthenticated(): bool
    {
        return GoogleToken::getToken('calendar') !== null;
    }

    /**
     * Create a calendar event for a reservation
     */
    public function createEvent(Reservation $reservation): ?string
    {
        $service = $this->getService();

        if (!$service) {
            Log::warning('Google Calendar not authenticated, skipping event creation');
            return null;
        }

        try {
            $reservation->load(['user', 'availability']);

            $event = new Event();
            $event->setSummary("Rendez-vous - {$reservation->user->full_name}");

            // Description with client info and admin link
            $description = "Client: {$reservation->user->full_name}\n";
            $description .= "Téléphone: {$reservation->user->phone}\n";

            if ($reservation->user->email) {
                $description .= "Email: {$reservation->user->email}\n";
            }

            if ($reservation->note) {
                $description .= "\nNotes:\n{$reservation->note}\n";
            }

            $adminUrl = route('admin.reservations.show', $reservation->id);
            $description .= "\nVoir la réservation: {$adminUrl}";

            $event->setDescription($description);

            // Set start and end times
            $availability = $reservation->availability;
            $startDateTime = Carbon::parse($availability->date->format('Y-m-d') . ' ' . $availability->start_time, 'America/Toronto');
            $endDateTime = Carbon::parse($availability->date->format('Y-m-d') . ' ' . $availability->end_time, 'America/Toronto');

            $start = new EventDateTime();
            $start->setDateTime($startDateTime->toRfc3339String());
            $start->setTimeZone('America/Toronto');
            $event->setStart($start);

            $end = new EventDateTime();
            $end->setDateTime($endDateTime->toRfc3339String());
            $end->setTimeZone('America/Toronto');
            $event->setEnd($end);

            // Add client phone as attendee (optional, can be commented out)
            // $attendee = new \Google\Service\Calendar\EventAttendee();
            // $attendee->setEmail($reservation->user->email);
            // $event->setAttendees([$attendee]);

            $createdEvent = $service->events->insert('primary', $event);

            Log::info('Google Calendar event created', [
                'reservation_id' => $reservation->id,
                'event_id' => $createdEvent->getId(),
            ]);

            return $createdEvent->getId();
        } catch (\Exception $e) {
            Log::error('Failed to create Google Calendar event', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Delete a calendar event
     */
    public function deleteEvent(string $eventId): bool
    {
        $service = $this->getService();

        if (!$service) {
            Log::warning('Google Calendar not authenticated, skipping event deletion');
            return false;
        }

        try {
            $service->events->delete('primary', $eventId);

            Log::info('Google Calendar event deleted', [
                'event_id' => $eventId,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to delete Google Calendar event', [
                'event_id' => $eventId,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Update a calendar event
     */
    public function updateEvent(Reservation $reservation): bool
    {
        if (!$reservation->google_event_id) {
            return false;
        }

        $service = $this->getService();

        if (!$service) {
            Log::warning('Google Calendar not authenticated, skipping event update');
            return false;
        }

        try {
            // Delete old event and create new one (simpler approach)
            $this->deleteEvent($reservation->google_event_id);
            $newEventId = $this->createEvent($reservation);

            if ($newEventId) {
                $reservation->update(['google_event_id' => $newEventId]);
                return true;
            }

            return false;
        } catch (\Exception $e) {
            Log::error('Failed to update Google Calendar event', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Disconnect Google Calendar (remove tokens)
     */
    public function disconnect(): bool
    {
        try {
            GoogleToken::where('service', 'calendar')->delete();

            Log::info('Google Calendar disconnected');

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to disconnect Google Calendar', [
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
