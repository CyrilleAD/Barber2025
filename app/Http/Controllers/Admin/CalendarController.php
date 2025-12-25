<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CalendarService;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    /**
     * Constructor avec injection du service
     */
    public function __construct(
        private CalendarService $calendarService
    ) {
    }
    /**
     * Afficher la page du calendrier
     */
    public function index()
    {
        return view('admin.calendar.index');
    }

    /**
     * API pour récupérer les événements du calendrier
     */
    public function events(Request $request)
    {
        $events = $this->calendarService->getCalendarEvents(
            $request->get('start'),
            $request->get('end')
        );

        return response()->json($events);
    }
}
