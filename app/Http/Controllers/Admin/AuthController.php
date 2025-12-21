<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Contrôleur pour l'authentification Admin
 * Gère le login et logout des administrateurs
 */
class AuthController extends Controller
{
    /**
     * Affiche le formulaire de login admin
     */
    public function showLoginForm()
    {
        // Si déjà connecté, rediriger vers le dashboard
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Traite la tentative de connexion
     */
    public function login(Request $request)
    {
        // Validation des données
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Tentative d'authentification avec le guard admin
        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            // Régénérer la session pour sécurité
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Connexion réussie !');
        }

        // Échec de l'authentification
        throw ValidationException::withMessages([
            'username' => 'Identifiants incorrects.',
        ]);
    }

    /**
     * Déconnexion de l'admin
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Vous êtes déconnecté.');
    }
}
