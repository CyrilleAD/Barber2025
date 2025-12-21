<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Contrôleur admin pour la gestion des clients
 */
class ClientController extends Controller
{
    /**
     * Liste de tous les clients
     */
    public function index(Request $request)
    {
        $query = User::withCount('reservations');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Tri
        $sortBy = $request->get('sort', 'created_at');
        $sortDir = $request->get('dir', 'desc');

        if (in_array($sortBy, ['full_name', 'phone', 'email', 'created_at'])) {
            $query->orderBy($sortBy, $sortDir);
        }

        $clients = $query->paginate(20);

        return view('admin.clients.index', compact('clients'));
    }

    /**
     * Afficher les détails d'un client
     */
    public function show(User $client)
    {
        $client->load(['reservations.availability']);

        // Trier les réservations par date
        $reservations = $client->reservations()
            ->with('availability')
            ->join('availabilities', 'reservations.availability_id', '=', 'availabilities.id')
            ->orderBy('availabilities.date', 'desc')
            ->orderBy('availabilities.start_time', 'desc')
            ->select('reservations.*')
            ->get();

        return view('admin.clients.show', compact('client', 'reservations'));
    }

    /**
     * Supprimer un client
     */
    public function destroy(User $client)
    {
        // Vérifier s'il a des réservations actives
        $activeReservations = $client->reservations()
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        if ($activeReservations > 0) {
            return redirect()
                ->back()
                ->with('error', "Impossible de supprimer ce client : il a {$activeReservations} réservation(s) active(s).");
        }

        $name = $client->full_name;
        $client->delete();

        return redirect()
            ->route('admin.clients.index')
            ->with('success', "Client {$name} supprimé avec succès.");
    }
}
