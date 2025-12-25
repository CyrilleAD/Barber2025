<?php

namespace App\Http\Controllers;

use App\Services\GoogleCalendarService;
use Illuminate\Http\Request;

class GoogleCalendarController extends Controller
{
    protected GoogleCalendarService $calendarService;

    public function __construct(GoogleCalendarService $calendarService)
    {
        $this->calendarService = $calendarService;
    }

    /**
     * Show Google Calendar connection status
     */
    public function index()
    {
        $isConnected = $this->calendarService->isAuthenticated();

        return view('admin.google-calendar.index', [
            'isConnected' => $isConnected,
        ]);
    }

    /**
     * Redirect to Google OAuth page
     */
    public function connect()
    {
        $authUrl = $this->calendarService->getAuthUrl();
        return redirect($authUrl);
    }

    /**
     * Handle OAuth callback from Google
     */
    public function callback(Request $request)
    {
        $code = $request->get('code');

        if (!$code) {
            return redirect()
                ->route('admin.google-calendar.index')
                ->with('error', 'Erreur lors de la connexion à Google Calendar.');
        }

        $success = $this->calendarService->authenticate($code);

        if ($success) {
            return redirect()
                ->route('admin.google-calendar.index')
                ->with('success', 'Google Calendar connecté avec succès !');
        }

        return redirect()
            ->route('admin.google-calendar.index')
            ->with('error', 'Échec de la connexion à Google Calendar.');
    }

    /**
     * Disconnect Google Calendar
     */
    public function disconnect()
    {
        $this->calendarService->disconnect();

        return redirect()
            ->route('admin.google-calendar.index')
            ->with('success', 'Google Calendar déconnecté.');
    }
}
