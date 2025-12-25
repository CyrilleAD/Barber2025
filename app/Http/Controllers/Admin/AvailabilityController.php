<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAvailabilityRequest;
use App\Http\Requests\UpdateAvailabilityRequest;
use App\Models\Availability;
use App\Services\AdminAvailabilityService;
use Illuminate\Http\Request;

/**
 * Contrôleur pour la gestion des disponibilités
 * CRUD complet avec génération par plage horaire
 */
class AvailabilityController extends Controller
{
    /**
     * Constructor avec injection du service
     */
    public function __construct(
        private AdminAvailabilityService $availabilityService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $availabilities = $this->availabilityService->getFilteredAvailabilities(
            $request->input('date'),
            $request->input('status'),
            $request->input('period'),
            $request->filled('show_past')
        );

        return view('admin.availabilities.index', compact('availabilities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.availabilities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAvailabilityRequest $request)
    {
        $result = $this->availabilityService->generateAndCreateSlots(
            $request->start_date,
            $request->end_date,
            $request->start_time,
            $request->end_time,
            $request->days_of_week,
            $request->break_start,
            $request->break_end
        );

        if (!$result['success']) {
            return redirect()->back()->withInput()->with($result['type'], $result['message']);
        }

        return redirect()
            ->route('admin.availabilities.index')
            ->with($result['type'], $result['message']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Availability $availability)
    {
        $availability->load('reservation.user');
        return view('admin.availabilities.show', compact('availability'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Availability $availability)
    {
        if (!$this->availabilityService->canModify($availability)) {
            return redirect()
                ->route('admin.availabilities.index')
                ->with('error', 'Impossible de modifier ce créneau : il est déjà réservé.');
        }

        return view('admin.availabilities.edit', compact('availability'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAvailabilityRequest $request, Availability $availability)
    {
        $result = $this->availabilityService->updateAvailability(
            $availability,
            $request->date,
            $request->start_time
        );

        return redirect()
            ->route('admin.availabilities.index')
            ->with($result['type'], $result['message']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Availability $availability)
    {
        $result = $this->availabilityService->deleteAvailability($availability);

        return redirect()
            ->route('admin.availabilities.index')
            ->with($result['type'], $result['message']);
    }
}
