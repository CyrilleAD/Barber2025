<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAvailabilityRequest;
use App\Http\Requests\UpdateAvailabilityRequest;
use App\Models\Availability;
use App\Services\AvailabilityService;
use Illuminate\Http\Request;

/**
 * Contrôleur pour la gestion des disponibilités
 * CRUD complet avec génération par plage horaire
 */
class AvailabilityController extends Controller
{
    /**
     * Service pour la logique métier
     */
    protected AvailabilityService $availabilityService;

    /**
     * Constructor
     */
    public function __construct(AvailabilityService $availabilityService)
    {
        $this->availabilityService = $availabilityService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Availability::query()->with('reservation.user');

        // Filtre par date
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        // Filtre par statut (libre/réservé)
        if ($request->filled('status')) {
            if ($request->status === 'available') {
                $query->where('is_booked', false);
            } elseif ($request->status === 'booked') {
                $query->where('is_booked', true);
            }
        }

        // Filtres rapides (aujourd'hui, cette semaine, ce mois)
        if ($request->filled('period')) {
            switch ($request->period) {
                case 'today':
                    $query->whereDate('date', now()->toDateString());
                    break;
                case 'week':
                    $query->whereBetween('date', [
                        now()->startOfWeek()->toDateString(),
                        now()->endOfWeek()->toDateString()
                    ]);
                    break;
                case 'month':
                    $query->whereYear('date', now()->year)
                          ->whereMonth('date', now()->month);
                    break;
            }
        }

        // Afficher seulement les créneaux futurs par défaut
        if (!$request->filled('show_past')) {
            $query->where('date', '>=', now()->toDateString());
        }

        // Tri par date puis heure
        $query->orderBy('date', 'asc')
              ->orderBy('start_time', 'asc');

        // Pagination
        $availabilities = $query->paginate(20)->withQueryString();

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
        // Générer les créneaux selon les paramètres
        $slots = $this->availabilityService->generateSlots(
            $request->start_date,
            $request->end_date,
            $request->start_time,
            $request->end_time,
            $request->days_of_week,
            $request->break_start,
            $request->break_end
        );

        // Vérifier qu'il y a des créneaux à créer
        if (empty($slots)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('warning', 'Aucun créneau à créer. Tous les créneaux existent déjà pour cette période.');
        }

        // Créer les créneaux
        $count = $this->availabilityService->createSlots($slots);

        return redirect()
            ->route('admin.availabilities.index')
            ->with('success', "{$count} créneau(x) créé(s) avec succès pour la période du {$request->start_date} au {$request->end_date}.");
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
        // Vérifier si le créneau peut être modifié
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
        // Vérifier si le créneau peut être modifié
        if (!$this->availabilityService->canModify($availability)) {
            return redirect()
                ->route('admin.availabilities.index')
                ->with('error', 'Impossible de modifier ce créneau : il est déjà réservé.');
        }

        // Calculer automatiquement end_time
        $endTime = $this->availabilityService->calculateEndTime($request->start_time);

        // Mettre à jour
        $availability->update([
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $endTime,
        ]);

        return redirect()
            ->route('admin.availabilities.index')
            ->with('success', 'Créneau modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Availability $availability)
    {
        // Vérifier si le créneau peut être supprimé
        if (!$this->availabilityService->canDelete($availability)) {
            $clientName = $availability->reservation?->user?->full_name ?? 'un client';

            return redirect()
                ->back()
                ->with('error', "Impossible de supprimer ce créneau : il est réservé par {$clientName}.");
        }

        // Supprimer
        $availability->delete();

        return redirect()
            ->route('admin.availabilities.index')
            ->with('success', 'Créneau supprimé avec succès.');
    }
}
